---
slug: tasks
version: 3.x
title: 'Tasks'
description: 'Run code in the background while your bot is connected to Discord.'
priority: 5
group: Usage
---

## Introduction

Tasks run repeatedly in the background for as long as your bot is connected to Discord. You may use them to post updates, send reminders, or change your bot's status.

## Generating Tasks

To create a new task, use the `make:task` command:

```shell
php laracord make:task UpdateStatus
```

The task will be placed in your bot's `app/Tasks` directory, where it is registered automatically. For example, the following task shows how many servers your bot is in and is updated every five minutes:

```php title=app/Tasks/UpdateStatus.php
<?php

namespace App\Tasks;

use Discord\Parts\User\Activity;
use Laracord\Tasks\Task;

class UpdateStatus extends Task
{
    /**
     * The task interval.
     */
    protected int $interval = 300;

    /**
     * Determine if the task handler should execute during boot.
     */
    protected bool $eager = true;

    /**
     * Handle the task.
     */
    public function handle(): void
    {
        $servers = $this->discord()->guilds->count();

        $this->discord()->updatePresence(new Activity($this->discord(), [
            'name' => "{$servers} servers",
            'type' => Activity::TYPE_WATCHING,
        ]));
    }
}
```

The `interval` property determines how many seconds to wait between each run. Tasks run for the first time after their interval has passed, unless their `eager` property is `true`.

Like [commands](/docs/3.x/commands#content-dependency-injection), the `handle` method may type-hint any dependencies that it needs.

### Sending Messages

Since a task does not have a message to reply to, you should pass the ID of a channel to the `send` method:

```php
$this
    ->message('Do not forget to drink some water!')
    ->send('123456789012345678');
```

### Long-Running Tasks

Tasks run in the same process as your bot, so your bot is not able to respond to anyone while a task is busy, such as when it processes a large file. Waiting for a response from the [HTTP client](/docs/3.x/http-client) does not hold up your bot.

## Stopping Tasks

A task may stop itself using the `stop` method. It will not run again until your bot is restarted:

```php
if ($this->isFinished()) {
    $this->stop();

    return;
}
```

To prevent a task from running at all, set its `enabled` property to `false`:

```php
/**
 * Determine if the task is enabled.
 */
protected bool $enabled = false;
```

## Tasks and Shards

If your bot uses [shards](/docs/3.x/sharding), every shard runs its own copy of your tasks. To only run a task once, set its `shard` property to `0`:

```php
/**
 * The shard to run the task on.
 */
protected ?int $shard = 0;
```
