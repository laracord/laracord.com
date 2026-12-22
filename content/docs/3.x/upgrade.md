---
slug: upgrade
version: 3.x
title: 'Upgrade Guide'
description: 'Upgrade your bot from Laracord 2.x to 3.x.'
priority: 2
group: 'Prologue'
---

This guide covers upgrading to Laracord 3 from 2.x. We try to document every breaking change, but many of them only affect a small number of bots.

**High impact**

- [Updating Dependencies](#content-updating-dependencies)
- [Application Files](#content-application-files)
- [The Bot Class](#content-the-bot-class)
- [Discord Configuration](#content-discord-configuration)
- [The Bot, Discord, and Console Properties](#content-the-bot-discord-and-console-properties)
- [Console Output](#content-console-output)

**Medium impact**

- [Services](#content-services)
- [Handler Parameters](#content-handler-parameters)
- [Direct Messages](#content-direct-messages)
- [User Helpers](#content-user-helpers)
- [Route Middleware](#content-route-middleware)
- [The User Model](#content-the-user-model)

**Low impact**

- [Cooldown Messages](#content-cooldown-messages)
- [Voice](#content-voice)
- [Retrieving Components](#content-retrieving-components)
- [Hidden Fields](#content-hidden-fields)
- [Tinker](#content-tinker)
- [Building Your Bot](#content-building-your-bot)

## Updating Dependencies

_High impact_

Laracord 3 requires PHP 8.3 or greater. You should update the following dependencies in your bot's `composer.json` file:

```json title=composer.json
"require": {
    "php": "^8.3",
    "laracord/framework": "^3.0"
},
"require-dev": {
    "fakerphp/faker": "^1.23",
    "laravel/pint": "^1.15",
    "mockery/mockery": "^1.6",
    "phpunit/phpunit": "^12.5"
},
```

Then, replace the `scripts` section. This allows Laravel to discover the packages you install:

```json title=composer.json
"scripts": {
    "test": "@php laracord test",
    "post-autoload-dump": [
        "Illuminate\\Foundation\\ComposerScripts::postAutoloadDump",
        "@php laracord package:discover --ansi"
    ],
    "post-root-package-install": [
        "@php -r \"file_exists('.env') || copy('.env.example', '.env');\""
    ],
    "post-create-project-cmd": [
        "@php laracord key:generate --ansi"
    ]
},
```

Before running `composer update`, you should work through the next two sections, as your bot is not able to start until its files have been replaced.

## Application Files

_High impact_

Laracord no longer uses Laravel Zero, so the files that start your bot have changed.

First, replace your `laracord` file with [the latest version](https://github.com/laracord/laracord/blob/main/laracord). Then, replace the contents of your `bootstrap/app.php` file:

```php title=bootstrap/app.php
<?php

use App\Providers\BotServiceProvider;
use Laracord\Application;

return Application::configure(basePath: dirname(__DIR__))
    ->withProviders([
        BotServiceProvider::class,
    ])
    ->create();
```

If your `config/app.php` file lists any other providers in its `providers` array, you should move them to the `withProviders` method. Once you have, remove the `version` and `providers` options from the file.

Finally, delete your bot's `box.json` file and add `/storage` to its `.gitignore` file.

## The Bot Class

_High impact_

The `app/Bot.php` file has been replaced by the `bot` method of your bot's service provider. Replace the contents of `app/Providers/BotServiceProvider.php` with the following:

```php title=app/Providers/BotServiceProvider.php
<?php

namespace App\Providers;

use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Routing\Router;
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
            ])
            ->withRoutes(function (Router $router) {
                //
            })
            ->withMiddleware(function (Middleware $middleware) {
                //
            });
    }
}
```

Then, move everything in your `Bot` class to its new location and delete the `app/Bot.php` file:

| Laracord 2.x | Laracord 3.x |
| --- | --- |
| `routes()` | `withRoutes(fn (Router $router) => ...)` |
| `middleware()` | `$middleware->append([...])` in `withMiddleware` |
| `prependMiddleware()` | `$middleware->prepend([...])` in `withMiddleware` |
| `beforeBoot()` | `registerHook(Hook::BEFORE_BOOT, fn (Laracord $bot) => ...)` |
| `afterBoot()` | `registerHook(Hook::AFTER_BOOT, fn (Laracord $bot) => ...)` |
| `$showCommands = false` | `hideCommands()` |
| `$showInvite = false` | `hideInvite()` |

You are now ready to update your dependencies:

```shell
composer update
```

Finally, Laravel uses an application key to encrypt cookies and other sensitive values. Add an empty `APP_KEY` variable to your bot's `.env` file:

```ini title=.env
APP_KEY=
```

Then, generate the key using the `key:generate` command:

```shell
php laracord key:generate
```

## Discord Configuration

_High impact_

The `description`, `commands`, `menus`, `services`, and `events` options have been removed from the `config/discord.php` file. The classes in your bot's `app` directory are still discovered automatically. Any other classes should be registered in your `BotServiceProvider`:

```php title=app/Providers/BotServiceProvider.php
return $bot
    ->registerCommands([
        HelpCommand::class,
    ])
    ->registerContextMenus([
        ReportMenu::class,
    ])
    ->registerTasks([
        CleanupTask::class,
    ])
    ->registerEvents([
        MemberJoined::class,
    ]);
```

You should also update the `options` array. These options reduce the memory used by your bot and disable voice support, which most bots do not need:

```php
'options' => [
    'loadAllMembers' => true,
    'storeMessages' => false,
    'retrieveBans' => false,
    'disableVoiceClient' => true,
],
```

If your bot relies on stored messages, such as to show the original content of a deleted message, set `storeMessages` to `true`.

## The Bot, Discord, and Console Properties

_High impact_

The `$bot`, `$discord`, and `$console` properties are no longer set on your commands, menus, events, and tasks. You should use the methods of the same name instead:

```php
$this->discord->guilds; // [code! remove]
$this->discord()->guilds; // [code! add]
```

These classes are also no longer given the bot when they are created. If any of them have a constructor, you should remove its `$bot` parameter and the call to `parent::__construct($bot)`.

## Console Output

_High impact_

The console's `log` method now expects the level of the message as its first argument. In most cases, you should use the `logger` method instead, which also writes the message to your bot's log file:

```php
$this->console()->log('Hello world.'); // [code! remove]
$this->logger()->info('Hello world.'); // [code! add]
```

The same applies to the console's `warn` and `error` methods. While they still exist, their messages are only shown in the console.

## Services

_Medium impact_

Services are now called tasks. Your existing services will continue to work, but the `Service` class is deprecated and will be removed in a future version of Laracord.

You may use the `laracord:upgrade` command to move your services from `app/Services` to `app/Tasks` and update their contents:

```shell
php laracord laracord:upgrade
```

The `make:service` command has been replaced by the `make:task` command.

## Handler Parameters

_Medium impact_

The `handle` method of your commands, slash commands, context menus, and tasks is now called using Laravel's service container. This allows you to type-hint any dependencies you need, but it also means that the names of its parameters matter:

| Class | Parameters |
| --- | --- |
| Commands | `$message`, `$args` |
| Slash commands | `$interaction` |
| Context menus | `$interaction`, `$target` |

If you have renamed any of these parameters, you should change them back to the names above.

## Direct Messages

_Medium impact_

Commands may no longer be used in direct messages by default. To allow this, set the `directMessage` property on your command to `true`:

```php
/**
 * Determine whether the command can be used in a direct message.
 */
protected bool $directMessage = true;
```

## User Helpers

_Medium impact_

The `getUser` and `resolveUser` methods have been removed from commands. Instead of `getUser`, you may use your `User` model to find or create the user:

```php
use App\Models\User;

$user = User::firstOrCreate([
    'discord_id' => $message->author->id,
], [
    'username' => $message->author->username,
]);
```

Instead of `resolveUser`, you may search the users known by your bot:

```php
$user = $this->discord()->users->get('username', 'alice');
```

## Route Middleware

_Medium impact_

The `auth` middleware is now the one included with Laravel, which requires your users to [log in with Discord](/docs/3.x/authentication). To protect a route using an API token, you should use the `auth.token` middleware:

```php
Route::get('/stats', StatsController::class)
    ->middleware('auth'); // [code! remove]
    ->middleware('auth.token'); // [code! add]
```

Routes in the `api` middleware group still require a token. However, the owner of the token is now retrieved using the `$request->user()` method instead of `$request->user`, and the group no longer limits the number of requests. To restore the limit of 60 requests per minute, call the `throttleApi` method in your `BotServiceProvider`:

```php title=app/Providers/BotServiceProvider.php
->withMiddleware(function (Middleware $middleware) {
    $middleware->throttleApi();
})
```

New controllers are now created in the `App\Http\Controllers` namespace. Your existing controllers do not need to be moved.

## The User Model

_Medium impact_

If your users will log in with Discord, your `User` model must extend Laravel's `Authenticatable` class:

```php
use Illuminate\Database\Eloquent\Model; // [code! remove]
use Illuminate\Foundation\Auth\User as Authenticatable; // [code! add]
use Laravel\Sanctum\HasApiTokens;

class User extends Model // [code! remove]
class User extends Authenticatable // [code! add]
{
    use HasApiTokens;
```

## Cooldown Messages

_Low impact_

The `$cooldownMessage` property and `getCooldownMessage` method have been removed.

## Voice

_Low impact_

Voice support is now disabled by default, and Discord requires voice channels to be encrypted. If your bot joins voice channels, follow the [voice documentation](/docs/3.x/voice) to enable it.

## Retrieving Components

_Low impact_

The `getRegisteredCommands`, `getRegisteredContextMenus`, `getRegisteredEvents`, `getRegisteredServices`, and `getRegisteredInteractions` methods have been replaced by `getCommands`, `getContextMenus`, `getEvents`, `getTasks`, and `getInteractions`. Slash commands are now retrieved separately using the `getSlashCommands` method.

## Hidden Fields

_Low impact_

The `condition` argument of the `field` and `codeField` methods has been renamed to `hidden`:

```php
->field('Coins', $coins, condition: $coins === 0) // [code! remove]
->field('Coins', $coins, hidden: $coins === 0) // [code! add]
```

## Tinker

_Low impact_

Tinker is no longer included with Laracord. If you use it, you may install it using Composer:

```shell
composer require laravel/tinker
```

## Building Your Bot

_Low impact_

The `app:build` command is now called `bot:build`, although the previous name still works. If you customized your `box.json` file, please note that the new command does not use it. For more information, check out the [deployment documentation](/docs/3.x/deployment).
