---
slug: http-server
version: 3.x
title: 'HTTP Server'
description: 'Serve web pages and APIs from your bot using Laravel routes.'
priority: 6
group: Usage
---

## Introduction

Your bot includes its own HTTP server, which allows you to add a dashboard, an API, or a webhook using [Laravel routes](https://laravel.com/docs/routing). It runs in the same process as your bot, so your routes have access to everything that your bot knows.

## Configuration

The server is started on port `8080` once your bot has at least one route. You may change its address using the `HTTP_SERVER` variable in your bot's `.env` file:

```ini title=.env
HTTP_SERVER=127.0.0.1:3000
```

If you only provide a port, such as `:3000`, the server is available to anyone who is able to reach your machine. To disable the server, set the variable to `false`.

### Using a Domain

The server does not support HTTPS. To make it available to the public, you should place a web server such as [Nginx](https://nginx.org) or [Caddy](https://caddyserver.com) in front of it. Then, trust its headers in your `BotServiceProvider` so that Laravel generates the correct links:

```php title=app/Providers/BotServiceProvider.php
->withMiddleware(function (Middleware $middleware) {
    $middleware->trustProxies(at: '127.0.0.1');
})
```

## Routes

You may register your routes using the `withRoutes` method of your `BotServiceProvider`:

```php title=app/Providers/BotServiceProvider.php
use App\Http\Controllers\StatsController;
use Illuminate\Routing\Router;

return $bot
    ->withRoutes(function (Router $router) {
        $router->get('/', fn () => 'Hello world!');

        $router
            ->get('/stats', StatsController::class)
            ->middleware('api');
    });
```

Routes do not have any middleware by default. Laravel's middleware groups are available for the most common cases:

| Middleware | Description |
| --- | --- |
| `web` | Enables sessions, cookies, and CSRF protection. |
| `api` | Requires an [API token](#content-api-tokens). |

### Controllers

To create a [controller](https://laravel.com/docs/controllers), use the `make:controller` command:

```shell
php laracord make:controller StatsController --invokable
```

Inside of your controllers, you may access your bot using the `Laracord` facade:

```php title=app/Http/Controllers/StatsController.php
<?php

namespace App\Http\Controllers;

use Laracord\Facades\Laracord;

class StatsController
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(): array
    {
        return [
            'servers' => Laracord::discord()->guilds->count(),
            'commands' => count(Laracord::getCommands()),
        ];
    }
}
```

You may also send a message from a route, such as when receiving a webhook from another service:

```php
Laracord::message($request->input('message'))
    ->send('123456789012345678');
```

### Views

Your routes may return [Blade views](https://laravel.com/docs/blade) from your bot's `resources/views` directory:

```php
$router
    ->get('/', fn () => view('welcome'))
    ->middleware('web');
```

### Static Files

The files in your bot's `public` directory, such as images and stylesheets, are served automatically.

## Protecting Routes

To allow users to log in using their Discord account, check out the [authentication documentation](/docs/3.x/authentication).

### API Tokens

Routes that use the `api` or `auth.token` middleware may only be accessed using an API token. You may generate one for a user by passing their Discord user ID to the `bot:token` command:

```shell
php laracord bot:token 123456789012345678
```

The token should be sent in the `Authorization` header of each request:

```shell
curl http://localhost:8080/stats \
    -H "Authorization: Bearer your-token"
```

To replace or remove a token, use the `--regenerate` and `--revoke` options.

The owner of the token is available using the `user` method of the request:

```php
$request->user()->username;
```

### Admins

To only allow your bot's [admins](/docs/3.x/installation#content-bot-admins) to access a route, add the `admin` middleware:

```php
$router
    ->get('/stats', StatsController::class)
    ->middleware(['api', 'admin']);
```

## Middleware

You may configure the middleware of your routes using the `withMiddleware` method of your `BotServiceProvider`. It works the same way as it does in [any Laravel application](https://laravel.com/docs/middleware):

```php title=app/Providers/BotServiceProvider.php
use App\Http\Middleware\LogRequests;
use Illuminate\Foundation\Configuration\Middleware;

return $bot
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->append(LogRequests::class);

        $middleware->throttleApi();
    });
```

The `throttleApi` method limits the `api` group to 60 requests per minute.
