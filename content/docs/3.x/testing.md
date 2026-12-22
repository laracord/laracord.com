---
slug: testing
version: 3.x
title: 'Testing'
description: 'Test your bot without connecting to Discord.'
priority: 9
group: 'Advanced'
---

## Introduction

Laracord allows you to test your bot without a token or a server. Your tests use your bot like a member of your server would and then check how it responded. Nothing is ever sent to Discord:

```php title=tests/Feature/PingCommandTest.php
<?php

namespace Tests\Feature;

use Tests\TestCase;

class PingCommandTest extends TestCase
{
    public function test_the_bot_replies_to_a_ping(): void
    {
        $this->say('!ping')->assertMessageSent('Ping? Pong!');
    }
}
```

Your tests are Laravel [feature tests](https://laravel.com/docs/testing), so everything that Laravel provides is also available, such as [faking requests](https://laravel.com/docs/http-client#testing) to an API.

## Creating Tests

To create a test, use the `make:test` command:

```shell
php laracord make:test PizzaCommandTest
```

The test will be placed in your bot's `tests/Feature` directory.

## Running Tests

To run your tests, use the `test` command:

```shell
php laracord test
```

You may run a single test using the `--filter` option:

```shell
php laracord test --filter=PizzaCommandTest
```

## Commands

### Chat Commands

The `say` method sends a message to your bot. The message does not have to be a command:

```php
$this->say('!pizza')->assertMessageSent('Would you like to order a pizza?');
```

### Slash Commands

To use a slash command, pass its name and options to the `slash` method:

```php
$this->slash('roll', ['sides' => 20])->assertMessageSent('You rolled a');
```

If the command has subcommands, include them in the name:

```php
$this
    ->slash('ticket open', ['topic' => 'Billing'])
    ->assertMessageSent('Your ticket about Billing was opened.');
```

To test the suggestions of an option, use the `autocomplete` method:

```php
$this
    ->autocomplete('ticket open', ['topic' => ''])
    ->assertSuggested(['Billing', 'Support']);
```

### Context Menus

The `menu` method uses a context menu on a message or a user:

```php
$this->menu('Report Message', 'Buy my course!');

$this->menu('View Avatar', ['username' => 'alice']);
```

## Components

### Buttons and Select Menus

To click a button on a message that your bot sent, pass its label to the `click` method:

```php
$this
    ->say('!pizza')
    ->click('Yes')
    ->assertMessageSent('Your pizza is on its way!', ephemeral: true);
```

For select menus, pass the placeholder and the values to select to the `select` method:

```php
$this->select('Select your toppings...', ['Cheese', 'Olives']);
```

### Modals

To fill out the last modal that was shown, pass its [values](/docs/3.x/interactions#content-values) to the `submit` method:

```php
$this
    ->slash('pizza')
    ->assertModalShown('Order Pizza')
    ->submit(['name' => 'Alice', 'size' => 'Large'])
    ->assertMessageSent('Thank you, Alice!', ephemeral: true);
```

## Events and Tasks

To test an event, use the `receive` method. You may include any data that is sent by Discord:

```php
use Discord\WebSockets\Event;

$this
    ->inChannel('123456789012345678')
    ->receive(Event::GUILD_MEMBER_ADD)
    ->assertMessageSent('Welcome to the server');
```

To test a task, use the `runTask` method:

```php
use App\Tasks\WaterReminder;

$this
    ->inChannel('123456789012345678')
    ->runTask(WaterReminder::class)
    ->assertMessageSent('Do not forget to drink some water!');
```

Your tests use a server that only has one channel. If your bot sends a message to a certain channel, you should pass its ID to the `inChannel` method first.

## Users and Servers

By default, your bot is used by a regular member of a server. You may change the user, the server, or send your bot a direct message instead:

```php
$this->asUser(['id' => '5', 'username' => 'alice']);

$this->inGuild(['id' => '10', 'name' => 'Pizza Club']);

$this->inDirectMessages();
```

To give the user every permission, make them the owner of the server:

```php
$this
    ->inGuild(['id' => '10', 'owner_id' => '5'])
    ->asUser('5')
    ->say('!ban');
```

## Database

If your bot uses its database, add Laravel's `RefreshDatabase` trait to your test. Your tests use a separate database, so your data is not affected:

```php
use Illuminate\Foundation\Testing\RefreshDatabase;

class WorkCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_users_can_earn_coins(): void
    {
        $this->asUser('5')->say('!work');

        $this->assertDatabaseHas('users', ['discord_id' => '5']);
    }
}
```

## HTTP Server

You may test your routes using Laravel's [HTTP tests](https://laravel.com/docs/http-tests). To log in as a user, use the `actingAs` method:

```php
$user = User::create(['discord_id' => '5', 'username' => 'alice']);

$this->get('/dashboard')->assertRedirect('/login');

$this->actingAs($user)->get('/dashboard')->assertSee('alice');
```

## Available Assertions

| Method | Description |
| --- | --- |
| `assertMessageSent($text)` | A message containing the text was sent. |
| `assertMessageNotSent($text)` | A message containing the text was not sent. |
| `assertMessageEdited($text)` | A message was edited to contain the text. |
| `assertMessageCount($count)` | The number of messages that were sent. |
| `assertNothingSent()` | No messages or modals were sent. |
| `assertModalShown($title)` | A modal was shown. |
| `assertSuggested($choices)` | The choices were suggested. |
| `assertRequestSent($request)` | A request was sent to Discord. |
| `assertRequestNotSent($request)` | A request was not sent to Discord. |

The text may be anywhere in the message, including its title, fields, and buttons. To check whether only the user is able to see a message, use the `ephemeral` argument:

```php
$this->assertMessageSent('Thank you!', ephemeral: true);
```

You may also pass a closure that receives the message as it was sent to Discord:

```php
$this->assertMessageSent(
    fn (array $message) => count($message['embeds'][0]['fields']) === 3
);
```

### Requests

Not everything that your bot does is a message. For example, you may check that a member was banned:

```php
$this->assertRequestSent('PUT guilds/*/bans/5');
```

If your bot retrieves something from Discord, provide the response using the `fakeResponse` method:

```php
$this->fakeResponse('GET users/5', ['id' => '5', 'username' => 'alice']);
```
