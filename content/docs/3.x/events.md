---
slug: events
version: 3.x
title: 'Events'
description: 'Listen for Discord events, such as when a member joins your server.'
priority: 4
group: Usage
---

## Introduction

Discord lets your bot know when something happens, such as when a member joins a server or a message is deleted. You may respond to these events using event classes.

## Generating Events

To create a new event, use the `make:event` command:

```shell
php laracord make:event WelcomeMember
```

You will be asked which Discord event to listen for:

![Selecting a Discord event](/images/make-event.png)

The event will be placed in your bot's `app/Events` directory, where it is registered automatically. The `handle` method already includes the parameters of the event you selected:

```php title=app/Events/WelcomeMember.php
<?php

namespace App\Events;

use Discord\Discord;
use Discord\Parts\Guild\Member\Member;
use Discord\WebSockets\Event as Events;
use Laracord\Events\Event;

class WelcomeMember extends Event
{
    /**
     * The event handler.
     *
     * @var string
     */
    protected $handler = Events::GUILD_MEMBER_ADD;

    /**
     * Handle the event.
     */
    public function handle(Member $member, Discord $discord): void
    {
        $this
            ->message("Welcome to the server, {$member}!")
            ->send('123456789012345678');
    }
}
```

You may find a description of every event in the [DiscordPHP documentation](https://discord-php.github.io/DiscordPHP/#events).

> [!NOTE]
> Your bot only receives the events that are included in its [intents](/docs/3.x/configuration#content-intents).

### Message Events

Your bot also receives an event for the messages that it sends. When listening for messages, you should ignore the ones sent by bots so that your bot does not respond to itself:

```php
public function handle(Message $message, Discord $discord): void
{
    if ($message->author->bot) {
        return;
    }

    // ...
}
```

## Queueing Work

If an event needs to do something slow, you may dispatch a [queued job](https://laravel.com/docs/queues) from its `handle` method:

```php
public function handle(Member $member, Discord $discord): void
{
    SendWelcomeEmail::dispatch($member->id);
}
```

You should pass simple values to the job, such as an ID or a name, instead of Discord objects.

Jobs are stored in your database by default. Before using them, create the `jobs` table and start a queue worker:

```shell
php laracord make:queue-table
php laracord migrate
php laracord queue:work
```

## Disabling Events

You may disable an event by setting its `enabled` property to `false`:

```php
/**
 * Determine if the event is enabled.
 *
 * @var bool
 */
protected $enabled = false;
```
