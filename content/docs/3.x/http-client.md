---
slug: http-client
version: 3.x
title: 'HTTP Client'
description: 'Send requests to other services without interrupting your bot.'
priority: 7
group: 'Digging Deeper'
---

## Introduction

Your bot may communicate with other services using [Laravel's HTTP client](https://laravel.com/docs/http-client). It works the same way as it does in any Laravel application.

## Sending Requests

To send a request, use the `Http` facade. For example, the following command replies with a random cat fact:

```php title=app/Commands/CatFactCommand.php
<?php

namespace App\Commands;

use Discord\Parts\Channel\Message;
use Illuminate\Support\Facades\Http;
use Laracord\Commands\Command;

class CatFactCommand extends Command
{
    /**
     * The command name.
     *
     * @var string
     */
    protected $name = 'catfact';

    /**
     * The command description.
     *
     * @var string
     */
    protected $description = 'Learn something new about cats.';

    /**
     * Handle the command.
     */
    public function handle(Message $message, array $args): void
    {
        $response = Http::get('https://catfact.ninja/fact');

        $this
            ->message($response->json('fact'))
            ->reply($message);
    }
}
```

Your bot continues to respond to everyone else while it waits for the response.

> [!NOTE]
> When sending a request in response to an interaction, you should [delay your response](/docs/3.x/interactions#content-delayed-responses).

### Sending Data

To send data, pass it as the second argument of the `post`, `put`, `patch`, or `delete` method:

```php
Http::post('https://api.example.com/orders', [
    'pizza' => 'Margherita',
]);
```

### Request Options

You may configure the request before it is sent. For example, you may add a token or limit how long to wait for the response:

```php
$response = Http::withToken($token)
    ->timeout(10)
    ->get('https://api.example.com/orders');
```

## Handling Errors

When the service responds with an error, you still receive its response:

```php
if ($response->failed()) {
    // ...
}
```

If the service cannot be reached at all, a `ConnectionException` is thrown and logged. To let the user know, you may catch the exception:

```php
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

try {
    $response = Http::get('https://api.example.com/orders');
} catch (ConnectionException) {
    $this
        ->message('Please try again later.')
        ->error()
        ->reply($message);

    return;
}
```

## Multiple Requests

To send multiple requests at the same time, use the `getAsync` method and wait for all of the responses:

```php
use Illuminate\Support\Facades\Http;

use function React\Async\await;
use function React\Promise\all;

$responses = await(all([
    'cat' => Http::getAsync('https://catfact.ninja/fact'),
    'breeds' => Http::getAsync('https://catfact.ninja/breeds'),
]));

$this
    ->message($responses['cat']->json('fact'))
    ->field('Breeds', $responses['breeds']->json('total'))
    ->reply($message);
```

## Other Packages

Packages that do not use Laravel's HTTP client may hold up your bot until they receive a response. When possible, you should send their requests using the `Http` facade instead.
