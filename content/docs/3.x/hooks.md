---
slug: hooks
version: 3.x
title: 'Hooks'
description: 'Run code when your bot starts, restarts, or shuts down.'
priority: 2
group: Advanced
---

## Introduction

Hooks allow you to run code at specific points, such as when your bot has started or is about to shut down.

## Registering Hooks

To register a hook, use the `registerHook` method in your `BotServiceProvider`. For example, you may set your bot's activity once it is connected to Discord:

```php
use Discord\Parts\User\Activity;
use Laracord\Bot\Hook;
use Laracord\Laracord;

/**
 * Configure the bot instance.
 */
public function bot(Laracord $bot): Laracord
{
    return $bot->registerHook(Hook::AFTER_BOOT, function (Laracord $bot) {
        $activity = $bot->discord()->factory(Activity::class, [
            'type' => Activity::TYPE_WATCHING,
            'name' => 'over the server',
        ]);

        $bot->discord()->updatePresence($activity);
    });
}
```

You may register as many hooks as you would like. They are called in the order they were registered.

## Available Hooks

| Hook | Description |
| --- | --- |
| `BEFORE_BOOT` | Your bot is about to connect to Discord. |
| `AFTER_BOOT` | Your bot has started. |
| `BEFORE_SHUTDOWN` | Your bot is about to shut down. |
| `BEFORE_RESTART` | Your bot is about to restart. |
| `AFTER_RESTART` | Your bot has restarted. |
| `AFTER_COMMANDS_REGISTERED` | The chat commands are ready. |
| `AFTER_APPLICATION_COMMANDS_REGISTERED` | The slash commands and context menus are ready. |
| `AFTER_EVENTS_REGISTERED` | The events are ready. |
| `AFTER_TASKS_REGISTERED` | The tasks are ready. |
| `AFTER_INTERACTIONS_REGISTERED` | The interactions are ready. |
| `AFTER_HTTP_SERVER_START` | The HTTP server has started. |
| `BEFORE_HTTP_SERVER_STOP` | The HTTP server is about to stop. |
