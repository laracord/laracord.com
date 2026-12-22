---
slug: middleware
version: 3.x
title: 'Command Middleware'
description: 'Run code before a command is handled or prevent it from being used.'
priority: 3
group: Advanced
---

## Introduction

Middleware runs before a command is handled. It may be used to check who is using the command, prevent it from being used, or run code that is shared between commands.

## Creating Middleware

To create middleware, use the `make:command-middleware` command:

```shell
php laracord make:command-middleware EnsureIsBoosting
```

The middleware will be placed in your bot's `app/Commands/Middleware` directory. For example, the following middleware only allows members who are boosting the server to use a command:

```php title=app/Commands/Middleware/EnsureIsBoosting.php
<?php

namespace App\Commands\Middleware;

use Closure;
use Laracord\Commands\Middleware\Context;
use Laracord\Commands\Middleware\Middleware;
use Laracord\Facades\Laracord;

class EnsureIsBoosting implements Middleware
{
    /**
     * Handle the command.
     *
     * @return mixed
     */
    public function handle(Context $context, Closure $next)
    {
        if (! $context->source->member?->premium_since) {
            Laracord::message('You must be boosting the server.')
                ->error()
                ->reply($context->source, ephemeral: true);

            return;
        }

        return $next($context);
    }
}
```

The command is only handled when the middleware calls `$next`.

### The Context

The context contains the command and the message or interaction that it was used with:

| Property | Description |
| --- | --- |
| `$context->source` | The message or interaction. |
| `$context->command` | The command that is being used. |
| `$context->args` | The arguments of a chat command. |
| `$context->options` | The options of a slash command. |
| `$context->target` | The user or message a context menu was used on. |
| `$context->getUser()` | The user who is using the command. |
| `$context->getGuildId()` | The ID of the server or `null` in a direct message. |
| `$context->isMessage()` | Determine if it is a chat command. |
| `$context->isInteraction()` | Determine if it is an interaction. |

## Using Middleware

To use middleware on a chat command, slash command, or context menu, add it to the `middleware` property:

```php
use App\Commands\Middleware\EnsureIsBoosting;

/**
 * The middleware to be applied to the command.
 */
protected array $middleware = [
    EnsureIsBoosting::class,
];
```

### Global Middleware

To use middleware on every command and interaction, register it in your `BotServiceProvider`:

```php title=app/Providers/BotServiceProvider.php
return $bot->registerCommandMiddleware(EnsureIsBoosting::class);
```

To only use it on [interactions](/docs/3.x/interactions), such as buttons and select menus, use the `registerInteractionMiddleware` method:

```php
return $bot->registerInteractionMiddleware(EnsureIsBoosting::class);
```

## Rate Limiting

Laracord includes middleware that limits how often a user may use a command. For example, the following command may be used five times every ten minutes:

```php
use Laracord\Commands\Middleware\ThrottleCommands;

/**
 * The middleware to be applied to the command.
 */
protected array $middleware = [
    ThrottleCommands::class.':5,10',
];
```

The values after the colon are passed to the constructor of the middleware. You may use this in your own middleware too.
