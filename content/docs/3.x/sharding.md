---
slug: sharding
version: 3.x
title: 'Sharding'
description: 'Split your bot into multiple processes once it is in thousands of servers.'
priority: 8
group: 'Advanced'
---

## Introduction

Discord requires bots that are in 2,500 or more servers to use shards. Each shard is a separate process that handles some of your bot's servers. Laracord starts the shards for you and restarts them if they ever crash.

If your bot is in fewer servers, you do not need to use shards.

## Starting Your Shards

To use shards, start your bot using the `--shards` option. When it is set to `auto`, Laracord starts the number of shards that Discord recommends:

```shell
php laracord --shards=auto
```

You may also choose the number of shards yourself:

```shell
php laracord --shards=4
```

To always use shards, set the `DISCORD_SHARDS` variable in your bot's `.env` file instead:

```ini title=.env
DISCORD_SHARDS=auto
```

Discord limits how quickly shards may connect, so your bot will take longer to start.

> [!NOTE]
> Shards are not supported on Windows. You may use [WSL](https://learn.microsoft.com/windows/wsl) instead.

### Restarting

The `restart` [prompt](/docs/3.x/console) restarts your shards one after another, so most of your bot stays online. Unlike a bot without shards, this also loads any changes to your code. If you have added migrations, run the `migrate` command first.

## How Shards Work

Your commands, menus, and events work the same way on every shard, but there are a few things to know:

- A shard only knows about its own servers and their members.
- Direct messages are always received by shard `0`.
- The [HTTP server](/docs/3.x/http-server) and [prompts](/docs/3.x/console) run on shard `0`.
- [Tasks](/docs/3.x/tasks#content-tasks-and-shards) run on every shard unless you choose one.
- Every shard uses the same database, so you should use [MySQL or PostgreSQL](/docs/3.x/database) instead of SQLite.

## Using Other Shards

The `Shard` facade allows you to run code on your other shards and use the result. It also works when your bot does not use shards, so you do not have to check first.

### Every Shard

The `run` method runs a closure on every shard and returns a [collection](https://laravel.com/docs/collections) of the results. For example, you may count the servers your bot is in:

```php
use Laracord\Facades\Shard;
use Laracord\Laracord;

$servers = Shard::run(function (Laracord $bot) {
    return $bot->discord()->guilds->count();
})->sum();
```

### One Shard

To run code on the shard that handles a server, pass the ID of the server to the `forGuild` method:

```php
$name = Shard::forGuild($server)->run(function (Laracord $bot) use ($server) {
    return $bot->discord()->guilds->get('id', $server)?->name;
});
```

If you know the number of the shard, use the `on` method:

```php
Shard::on(0)->run(function (Laracord $bot) use ($channel) {
    $bot->message('Hello from another shard!')->send($channel);
});
```

### Passing Values

The values that you pass to a closure or return from it are copied to the other shard. You should use simple values, such as an ID or a name, instead of Discord objects or `$this`.

### Events

To dispatch a Laravel [event](https://laravel.com/docs/events) on every shard, use the `broadcast` method:

```php
Shard::broadcast(new SettingsUpdated($server));
```

## Available Methods

| Method | Description |
| --- | --- |
| `Shard::run($callback)` | Run a closure on every shard. |
| `Shard::on($shard)->run($callback)` | Run a closure on a shard. |
| `Shard::forGuild($server)->run($callback)` | Run a closure on the shard that handles a server. |
| `Shard::broadcast($event)` | Dispatch an event on every shard. |
| `Shard::id()` | The current shard. |
| `Shard::count()` | The number of shards. |
| `Shard::idFor($server)` | The shard that handles a server. |

## Using Multiple Machines

If your shards do not fit on one machine, you may start each of them yourself:

```shell
php laracord --shard-id=0 --shard-count=2

php laracord --shard-id=1 --shard-count=2
```

Shards that are started this way are not restarted for you and are not able to run code on each other.
