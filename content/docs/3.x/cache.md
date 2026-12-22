---
slug: cache
version: 3.x
title: 'Cache'
description: 'Remember values for a limited time.'
priority: 5
group: 'Digging Deeper'
---

## Introduction

The cache allows you to remember a value so that your bot does not have to calculate or request it again. You may access it using Laravel's `Cache` facade.

Cached values are stored in your bot's `.laracord` directory and are kept when your bot is restarted.

## Storing Values

To store a value, provide its name and how long to remember it:

```php
use Illuminate\Support\Facades\Cache;

Cache::put('motd', 'Have a great day!', now()->addHour());

Cache::forever('motd', 'Have a great day!');
```

The `remember` method retrieves a value or stores the result of the closure when it does not exist yet:

```php
$richest = Cache::remember(
    'richest',
    now()->addMinutes(5),
    fn () => User::orderByDesc('coins')->first()?->username
);
```

## Retrieving Values

The `get` method returns the value or `null` when it does not exist. You may also provide a default value:

```php
$motd = Cache::get('motd');

$motd = Cache::get('motd', 'Hello!');
```

## Removing Values

To remove a value, use the `forget` method:

```php
Cache::forget('motd');
```

You may remove every value using the `cache:clear` command:

```shell
php laracord cache:clear
```

## Configuration

To store the cache somewhere else, such as Redis, set the `CACHE_STORE` variable in your bot's `.env` file. To learn more about the available options, check out the [Laravel documentation](https://laravel.com/docs/cache).
