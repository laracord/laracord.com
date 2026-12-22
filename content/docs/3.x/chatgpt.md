---
slug: chatgpt
version: 3.x
title: 'Chat Bot'
description: 'Create a command that responds using AI and remembers the conversation.'
priority: 2
group: 'Examples'
---

## Introduction

In this example, you will create a `!chat` command that responds using AI and remembers the conversation. It uses Laravel's [AI SDK](https://laravel.com/docs/ai-sdk), which supports OpenAI, Anthropic, Gemini, and other providers.

## Installation

First, install the AI SDK using Composer:

```shell
composer require laravel/ai
```

OpenAI is used by default. Create an [API key](https://platform.openai.com/api-keys) and add it to your bot's `.env` file:

```ini title=.env
OPENAI_API_KEY=your-api-key
```

To use another provider, publish the `config/ai.php` file and change its `default` option:

```shell
php laracord vendor:publish --tag=ai-config
```

## Creating the Agent

An agent describes how the AI should behave. To create one, use the `make:agent` command:

```shell
php laracord make:agent ChatBot
```

The agent will be placed in your bot's `app/Ai/Agents` directory. This example only needs its instructions:

```php title=app/Ai/Agents/ChatBot.php
<?php

namespace App\Ai\Agents;

use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Promptable;

class ChatBot implements Agent
{
    use Promptable;

    /**
     * Get the instructions that the agent should follow.
     */
    public function instructions(): string
    {
        return 'You are a friendly member of a Discord server. Keep your responses short.';
    }
}
```

## Creating the Command

Next, create the command:

```shell
php laracord make:command ChatCommand
```

The command sends the message to the agent along with the last 20 messages of the channel's conversation. The conversation is forgotten once nobody has used the command for five minutes:

```php title=app/Commands/ChatCommand.php
<?php

namespace App\Commands;

use App\Ai\Agents\ChatBot;
use Discord\Parts\Channel\Message;
use Illuminate\Support\Facades\Cache;
use Laracord\Commands\Command;

class ChatCommand extends Command
{
    /**
     * The command name.
     *
     * @var string
     */
    protected $name = 'chat';

    /**
     * The command description.
     *
     * @var string
     */
    protected $description = 'Chat with the bot.';

    /**
     * The command usage.
     *
     * @var string
     */
    protected $usage = '<message>';

    /**
     * Handle the command.
     */
    public function handle(Message $message, array $args, ChatBot $agent): void
    {
        $prompt = implode(' ', $args);

        if (! $prompt) {
            $this
                ->message('What would you like to talk about?')
                ->reply($message);

            return;
        }

        $message->channel->broadcastTyping();

        $key = "chat:{$message->channel->id}";

        $conversation = Cache::get($key, []);

        $response = $agent
            ->withMessages($conversation)
            ->prompt($prompt);

        $conversation[] = ['role' => 'user', 'content' => $prompt];
        $conversation[] = ['role' => 'assistant', 'content' => $response->text];

        Cache::put($key, array_slice($conversation, -20), now()->addMinutes(5));

        $this
            ->message($response->text)
            ->reply($message);
    }
}
```

You may now start your bot and talk to it using `!chat Hello!`. Your bot continues to respond to everyone else while it is waiting for a response.

Since each response costs money, you may also want to add a [cooldown](/docs/3.x/commands#content-cooldowns) or a [rate limit](/docs/3.x/middleware#content-rate-limiting) to the command.
