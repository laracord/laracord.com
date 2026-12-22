---
slug: installation
version: 3.x
title: 'Installation'
description: 'Create your first Discord bot with Laracord.'
priority: 1
group: 'Getting Started'
---

## Meet Laracord

Laracord is a framework for building Discord bots with [Laravel](https://laravel.com). It connects to Discord using [DiscordPHP](https://github.com/discord-php/DiscordPHP) and gives you a simple place for everything a bot is made of, such as commands, events, and scheduled tasks.

If you have used Laravel before, you already know most of Laracord. Eloquent, the cache, queues, validation, and the rest of the framework are available in every part of your bot. If you are new to Laravel, you can create a working bot by following this page and pick up the rest as you need it.

![A bot booting in the terminal](/images/laracord-cli.png)

## Creating a Bot

### Installing PHP and Composer

Before creating your first bot, make sure that your machine has [PHP](https://www.php.net) 8.3 or greater and [Composer](https://getcomposer.org) installed. If you use macOS or Windows, [Laravel Herd](https://herd.laravel.com) includes both, along with every PHP extension that Laracord needs.

If you installed PHP yourself, make sure the `pdo_sqlite` and `zlib` extensions are enabled. On macOS and Linux, you should also enable the `pcntl` extension, which allows your bot to disconnect from Discord when it is stopped.

### Creating the Application

After you have installed PHP and Composer, you may create a new bot using Composer's `create-project` command:

```shell
composer create-project laracord/laracord my-bot

cd my-bot
```

## Connecting to Discord

### Creating a Discord Application

Every bot belongs to a Discord application. You may create one in the [Discord Developer Portal](https://discord.com/developers/applications).

Once you have created your application, open its **Bot** page and enable the following options under **Privileged Gateway Intents**:

- **Server Members Intent**, which allows your bot to see the members of a server.
- **Message Content Intent**, which allows your bot to read messages and respond to commands such as `!ping`.

Then, click **Reset Token** on the same page and copy the token to your bot's `.env` file:

```ini title=.env
DISCORD_TOKEN=your-token
```

> [!WARNING]
> Anyone with your token is able to control your bot. Never share it or commit it to source control. If it is ever leaked, reset it in the Discord Developer Portal.

### Starting Your Bot

You may start your bot by running the `laracord` file in your bot's directory:

```shell
php laracord
```

Laracord will create a SQLite database, run your migrations, and connect to Discord. If your bot has not joined a server yet, you will also see a link to invite it.

After inviting your bot, send `!ping` in any channel that it can see. Your bot should reply with "Ping? Pong!".

While your bot is running, you may type `help` in your terminal to see the available [console prompts](/docs/3.x/console), such as `restart` and `status`. To stop your bot, type `exit` or press `Ctrl+C`.

## Your First Command

The `!ping` command you just used is located in the `app/Commands` directory. To create your own command, use the `make:command` command:

```shell
php laracord make:command HelloCommand
```

Next, give the command a name and decide how it responds in the `app/Commands/HelloCommand.php` file:

```php title=app/Commands/HelloCommand.php
<?php

namespace App\Commands;

use Discord\Parts\Channel\Message;
use Laracord\Commands\Command;

class HelloCommand extends Command
{
    /**
     * The command name.
     *
     * @var string
     */
    protected $name = 'hello';

    /**
     * The command description.
     *
     * @var string
     */
    protected $description = 'Say hello to the bot.';

    /**
     * Handle the command.
     */
    public function handle(Message $message, array $args): void
    {
        $this
            ->message("Hello, {$message->author->username}!")
            ->reply($message);
    }
}
```

Laracord finds the commands in your `app/Commands` directory automatically, so there is nothing else to register. Stop your bot, start it again, and send `!hello`.

To learn more, check out the documentation on [commands](/docs/3.x/commands) and [slash commands](/docs/3.x/slash-commands).

## Bot Admins

Some commands should only be used by you and the people you trust. You may make a user an admin of your bot by passing their Discord user ID to the `bot:admin` command:

```shell
php laracord bot:admin 123456789012345678
```

To remove their admin privileges, use the `--revoke` option:

```shell
php laracord bot:admin 123456789012345678 --revoke
```

To learn how to restrict a command to admins, check out the [commands documentation](/docs/3.x/commands).

## Existing Laravel Applications

You may also add a bot to an existing Laravel 13 application. Laracord relies on a package that does not have a stable release yet, so you should first allow it in your application's `composer.json` file:

```json title=composer.json
"minimum-stability": "dev",
"prefer-stable": true
```

Then, install the framework using Composer:

```shell
composer require laracord/framework --with-all-dependencies
```

Next, create a service provider at `app/Providers/BotServiceProvider.php`:

```php title=app/Providers/BotServiceProvider.php
<?php

namespace App\Providers;

use Laracord\Commands\HelpCommand;
use Laracord\Laracord;
use Laracord\LaracordServiceProvider;

class BotServiceProvider extends LaracordServiceProvider
{
    /**
     * Configure the bot instance.
     */
    public function bot(Laracord $bot): Laracord
    {
        return $bot
            ->registerCommands([
                HelpCommand::class,
            ]);
    }
}
```

After adding the provider to your `bootstrap/providers.php` file and `DISCORD_TOKEN` to your `.env` file, you may start your bot using Artisan:

```shell
php artisan bot:boot
```

There are a few differences to be aware of:

- Discord classes belong in the `app/Discord` directory. For example, commands are created in `app/Discord/Commands` instead of `app/Commands`.
- To create a Discord command or event, use the `make:discord-command` and `make:discord-event` commands. The `make:command` and `make:event` commands are still the ones provided by Laravel.
- Your bot starts its own [HTTP server](/docs/3.x/http-server), which serves your application's routes on port `8080`. If your application is already available using a web server, set `HTTP_SERVER=false` in your `.env` file.
- To use bot admins or log in with Discord, your `users` table needs the `username`, `discord_id`, and `is_admin` columns.
- Logs and cached files are stored in the `.laracord` directory, which you should add to your `.gitignore` file.
