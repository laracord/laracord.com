---
slug: configuration
version: 3.x
title: 'Configuration'
description: 'Configure your bot and everything it registers.'
priority: 2
group: 'Getting Started'
---

## Introduction

Your bot is configured in three places:

- The `.env` file contains the values that are secret or different on each machine, such as your bot's token.
- The `config` directory contains the options for Discord and Laravel.
- The `BotServiceProvider` class contains everything your bot registers, such as plugins, hooks, and routes.

## Environment Variables

The following environment variables are used by Laracord:

| Variable | Description | Default |
| --- | --- | --- |
| `APP_NAME` | The name of your bot. | `Laracord` |
| `APP_ENV` | The environment your bot is running in. | `production` |
| `APP_KEY` | The key used to encrypt cookies and other values. | |
| `APP_TIMEZONE` | The timezone of your bot. | `UTC` |
| `DISCORD_TOKEN` | The token of your bot. | |
| `DISCORD_CLIENT_SECRET` | The secret used to [log in with Discord](/docs/3.x/authentication). | |
| `DISCORD_COMMAND_PREFIX` | The prefix of your commands. | `!` |
| `DISCORD_SHARDS` | The number of [shards](/docs/3.x/sharding) to run. | |
| `HTTP_SERVER` | The address of the [HTTP server](/docs/3.x/http-server). | `:8080` |

Your `.env` file should not be committed to source control.

## The Bot Service Provider

The `bot` method of the `App\Providers\BotServiceProvider` class is called when your bot is created and allows you to configure it:

```php title=app/Providers/BotServiceProvider.php
/**
 * Configure the bot instance.
 */
public function bot(Laracord $bot): Laracord
{
    return $bot
        ->plugins([
            //
        ])
        ->registerCommands([
            HelpCommand::class,
        ])
        ->withRoutes(function (Router $router) {
            //
        })
        ->withMiddleware(function (Middleware $middleware) {
            //
        });
}
```

### Automatic Discovery

The classes in the following directories are registered automatically:

| Directory | Description |
| --- | --- |
| `app/Commands` | [Commands](/docs/3.x/commands) |
| `app/SlashCommands` | [Slash commands](/docs/3.x/slash-commands) |
| `app/Menus` | [Context menus](/docs/3.x/context-menus) |
| `app/Events` | [Events](/docs/3.x/events) |
| `app/Tasks` | [Tasks](/docs/3.x/tasks) |

To discover the commands in another directory, pass its path and namespace to the `discoverCommands` method:

```php
return $bot
    ->discoverCommands(
        in: app_path('Games/Commands'),
        for: 'App\\Games\\Commands',
    );
```

The `discoverSlashCommands`, `discoverContextMenus`, `discoverEvents`, and `discoverTasks` methods work the same way.

### Registering Classes

Classes that are not discovered automatically, such as those provided by a package, may be registered using the following methods:

```php
return $bot
    ->registerCommands([
        HelpCommand::class,
    ])
    ->registerSlashCommands([
        PlaySlashCommand::class,
    ])
    ->registerContextMenus([
        ReportMenu::class,
    ])
    ->registerEvents([
        MemberJoined::class,
    ])
    ->registerTasks([
        UpdateStatus::class,
    ])
    ->registerPrompts([
        ServersPrompt::class,
    ]);
```

Since these are ordinary methods, you may also register a class conditionally:

```php
if (! $this->app->isProduction()) {
    $bot->registerCommand(DebugCommand::class);
}
```

### Hiding Boot Messages

When your bot boots, its commands are listed in the console. If your bot has not joined a server yet, a link to invite it is also shown. You may hide them using the `hideCommands` and `hideInvite` methods:

```php
return $bot
    ->hideCommands()
    ->hideInvite();
```

## Discord Options

The options in this section are located in your bot's `config/discord.php` file.

### Intents

Intents tell Discord which events your bot should receive. By default, your bot uses every intent that does not require approval, along with the `MESSAGE_CONTENT` and `GUILD_MEMBERS` intents.

You may add an intent using the `|` operator. For example, your bot needs the `GUILD_PRESENCES` intent to know which members are online:

```php
'intents' => Intents::getDefaultIntents()
    | Intents::MESSAGE_CONTENT
    | Intents::GUILD_MEMBERS
    | Intents::GUILD_PRESENCES,
```

The `MESSAGE_CONTENT`, `GUILD_MEMBERS`, and `GUILD_PRESENCES` intents must also be enabled on the **Bot** page of your application in the [Discord Developer Portal](https://discord.com/developers/applications).

### Command Prefix

The `prefix` option determines what a message has to start with to run one of your [commands](/docs/3.x/commands). If you would like to use multiple prefixes, you may provide an array. The `@mention` prefix allows users to mention your bot instead:

```php
'prefix' => ['!', '@mention'],
```

### DiscordPHP Options

The `options` array is passed to [DiscordPHP](https://github.com/discord-php/DiscordPHP):

```php
'options' => [
    'loadAllMembers' => true,
    'storeMessages' => false,
    'retrieveBans' => false,
    'disableVoiceClient' => true,
],
```

| Option | Description |
| --- | --- |
| `loadAllMembers` | Load the members of every server when your bot starts. |
| `storeMessages` | Keep the messages your bot receives in memory. |
| `retrieveBans` | Load the bans of every server when your bot starts. |
| `disableVoiceClient` | Disable support for [voice channels](/docs/3.x/voice). |

### Timestamps

The `timestamp` option determines the [format](https://www.php.net/manual/en/datetime.format.php) of the timestamps shown in the console. To hide them, set the option to `false`:

```php
'timestamp' => 'h:i:s A',
```

### Admins

By default, the users with a value of `true` in the `is_admin` column of your `users` table are admins of your bot. If you would rather not use the database, you may list their Discord user IDs instead:

```php
'admins' => [
    '123456789012345678',
],
```

Once the list contains an ID, the `is_admin` column is no longer used.

## Laravel Options

Laravel's own configuration files are not included in your bot to keep things simple, but every option is still available. For example, you may publish the `config/database.php` file to use another database:

```shell
php laracord config:publish database
```

You only need to keep the options you would like to change. Any option that is missing from the file will use its default value.

To learn more about the available options, check out the [Laravel documentation](https://laravel.com/docs/configuration).
