---
slug: commands
version: 3.x
title: 'Commands'
description: 'Learn how to create Discord bot commands with Laracord.'
priority: 1
group: Usage
---

## Introduction

Commands, also known as **chat commands**, are used by sending a message that starts with your bot's [prefix](/docs/3.x/configuration#content-command-prefix), such as `!ping`.

If you would like Discord to suggest your commands to users as they type, you should create [slash commands](/docs/3.x/slash-commands) instead.

## Generating Commands

To create a new command, use the `make:command` command:

```shell
php laracord make:command RollCommand
```

The command will be placed in your bot's `app/Commands` directory, where it is registered automatically:

```php title=app/Commands/RollCommand.php
<?php

namespace App\Commands;

use Discord\Parts\Channel\Message;
use Laracord\Commands\Command;

class RollCommand extends Command
{
    /**
     * The command name.
     *
     * @var string
     */
    protected $name = 'roll';

    /**
     * The command description.
     *
     * @var string
     */
    protected $description = 'Roll the dice.';

    /**
     * Handle the command.
     */
    public function handle(Message $message, array $args): void
    {
        $roll = rand(1, 6);

        $this
            ->message("You rolled a {$roll}!")
            ->reply($message);
    }
}
```

The `handle` method is called when someone sends `!roll`. To learn more about building a response, check out the [messages documentation](/docs/3.x/messages).

### Arguments

Everything a user types after the name of your command is split by spaces and passed to the `handle` method. For example, `!roll 20` provides the following `$args`:

```php
public function handle(Message $message, array $args): void
{
    $sides = (int) ($args[0] ?? 6); // 20

    // ...
}
```

You may describe the arguments using the `usage` property, which is shown by the [help command](#content-the-help-command):

```php
/**
 * The command usage.
 *
 * @var string
 */
protected $usage = '<sides>';
```

### Aliases

You may give your command additional names using the `aliases` property:

```php
/**
 * The command aliases.
 *
 * @var array
 */
protected $aliases = ['dice', 'r'];
```

### Dependency Injection

The `handle` method is called using Laravel's [service container](https://laravel.com/docs/container), so you may type-hint any dependencies that your command needs:

```php
use App\Support\Weather;

public function handle(Message $message, array $args, Weather $weather): void
{
    // ...
}
```

The `$message` and `$args` parameters may be left out when you do not need them, but they should not be renamed.

## Restricting Commands

When a user is not allowed to use a command, your bot does not respond to them by default. If the options below do not cover your needs, you may write your own [middleware](/docs/3.x/middleware).

### Admins

To only allow your bot's [admins](/docs/3.x/installation#content-bot-admins) to use a command, set its `admin` property to `true`:

```php
/**
 * Determines whether the command requires admin permissions.
 *
 * @var bool
 */
protected $admin = true;
```

### Authorization

To decide who is able to use a command yourself, add an `authorize` method to it. It receives the same parameters as the `handle` method:

```php
/**
 * Determine if the user is authorized to use the command.
 */
public function authorize(Message $message): bool
{
    return $message->member->roles->has('123456789012345678');
}
```

To tell the user why they are not allowed to use the command, return a response instead:

```php
use Illuminate\Auth\Access\Response;

public function authorize(Message $message): Response
{
    return $message->member->roles->has('123456789012345678')
        ? Response::allow()
        : Response::deny('You need the Moderator role to use this command.');
}
```

### Servers

To only allow a command to be used in a specific server, set its `guild` property to the ID of the server:

```php
/**
 * The guild the command belongs to.
 *
 * @var string
 */
protected $guild = '123456789012345678';
```

### Direct Messages

Commands may only be used in a server by default. To also allow a command in direct messages, set its `directMessage` property to `true`:

```php
/**
 * Determine whether the command can be used in a direct message.
 */
protected bool $directMessage = true;
```

### Cooldowns

The `cooldown` property determines how many seconds a user has to wait before they are able to use the command again:

```php
/**
 * The command cooldown in seconds.
 *
 * @var int
 */
protected $cooldown = 30;
```

### Disabling Commands

You may disable a command by setting its `enabled` property to `false`. If it depends on something else, such as your configuration, override the `isEnabled` method instead:

```php
/**
 * Determine if the command is enabled.
 */
public function isEnabled(): bool
{
    return filled(config('services.weather.key'));
}
```

## The Help Command

Laracord includes a `!help` command that lists your bot's commands. To hide a command from the list, set its `hidden` property to `true`:

```php
/**
 * Determines whether the command should be displayed in the commands list.
 *
 * @var bool
 */
protected $hidden = true;
```

The title and message of the list may be changed in the `bot` method of your `BotServiceProvider`:

```php title=app/Providers/BotServiceProvider.php
use Laracord\Commands\HelpCommand;

HelpCommand::setTitle('Commands');
HelpCommand::setMessage('Here are my %s commands:');
```

If you would rather create your own help command, remove `HelpCommand` from the `registerCommands` method of your `BotServiceProvider`.
