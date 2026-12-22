---
slug: console
version: 3.x
title: 'Console'
description: 'Control your bot from your terminal.'
priority: 7
group: 'Advanced'
---

## Introduction

While your bot is running, you may type a prompt in your terminal to control it. For anything that does not need your bot to be running, you may create a [console command](#content-console-commands).

> #### Note
>
> Windows does not support typing prompts. To use them, run your bot using [WSL](https://learn.microsoft.com/windows/wsl).

## Available Prompts

| Prompt | Description | Aliases |
| --- | --- | --- |
| `help` | Show the available prompts. | `?`, `list` |
| `status` | Show how long your bot has been online and what it has loaded. | |
| `invite` | Show the link used to invite your bot to a server. | |
| `restart` | Reconnect to Discord. | `reboot`, `reconnect` |
| `clear` | Clear the terminal. | `cls` |
| `exit` | Stop your bot. | `quit`, `stop`, `shutdown`, `disconnect` |

The `restart` prompt does not load changes to your code. To do that, stop your bot and start it again.

## Creating Prompts

To create a prompt, use the `make:prompt` command:

```shell
php laracord make:prompt SayPrompt
```

The prompt will be placed in your bot's `app/Console/Prompts` directory. Prompts are Laravel [console commands](https://laravel.com/docs/artisan#writing-commands), so they may have arguments and options. For example, the following prompt sends a message to a channel:

```php
<?php

namespace App\Console\Prompts;

use Laracord\Console\Prompts\Prompt;
use Laracord\Laracord;

class SayPrompt extends Prompt
{
    /**
     * The signature of the prompt.
     *
     * @var string
     */
    protected $signature = 'say {channel} {message*}';

    /**
     * The description of the prompt.
     *
     * @var string
     */
    protected $description = 'Send a message to a channel.';

    /**
     * Handle the prompt.
     */
    public function handle(Laracord $bot): void
    {
        $message = implode(' ', $this->argument('message'));

        $bot->message($message)->send($this->argument('channel'));

        $this->components->info('The message has been sent.');
    }
}
```

Then, register it in your `BotServiceProvider`:

```php
use App\Console\Prompts\SayPrompt;

return $bot
    ->registerPrompts([
        SayPrompt::class,
    ]);
```

You may now use it while your bot is running:

```text
> say 123456789012345678 Hello world!
```

## Console Commands

Console commands are run on their own instead of inside of your bot. To create one, use the `make:console-command` command:

```shell
php laracord make:console-command ResetCoins
```

The command will be placed in your bot's `app/Console/Commands` directory:

```php
<?php

namespace App\Console\Commands;

use App\Models\User;
use Laracord\Console\Commands\Command;

class ResetCoins extends Command
{
    /**
     * The signature of the command.
     *
     * @var string
     */
    protected $signature = 'coins:reset';

    /**
     * The description of the command.
     *
     * @var string
     */
    protected $description = 'Reset the coins of every user.';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        User::query()->update(['coins' => 0]);

        $this->components->info('The coins have been reset.');
    }
}
```

You may run it using the name in its signature:

```shell
php laracord coins:reset
```

Console commands have access to your database but are not connected to Discord.

## Startup Messages

When your bot starts, it shows its commands and, if it is not in a server yet, a link to invite it. To hide them, use the following methods in your `BotServiceProvider`:

```php
return $bot
    ->hideCommands()
    ->hideInvite();
```
