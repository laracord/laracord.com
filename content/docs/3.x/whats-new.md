---
slug: whats-new
version: 3.x
title: "What's New"
description: 'The new features and improvements in Laracord 3.'
priority: 1
group: 'Prologue'
---

Laracord 3 is our biggest release yet. Nearly every part of the framework has been rewritten, and your bot is now a full Laravel 13 application.

For a complete list of changes, check out the [release notes](https://github.com/laracord/framework/releases) on GitHub. If you are upgrading an existing bot, please read the [upgrade guide](/docs/3.x/upgrade).

## Laravel 13

Previous versions of Laracord were built with Laravel Zero, which only includes part of Laravel. Laracord 3 is built directly on Laravel 13, so features like task scheduling, queues, mail, authentication, and package discovery work the same way they do in any other Laravel application.

Laracord 3 requires PHP 8.3 or greater.

## Bot Configuration

The `Bot` class has been replaced by the `bot` method of your application's `BotServiceProvider`. Commands, plugins, hooks, routes, and middleware are all registered using the same fluent methods:

```php title=app/Providers/BotServiceProvider.php
/**
 * Configure the bot instance.
 */
public function bot(Laracord $bot): Laracord
{
    return $bot
        ->plugins([
            new MusicPlugin,
        ])
        ->registerCommands([
            HelpCommand::class,
        ])
        ->registerHook(Hook::AFTER_BOOT, function (Laracord $bot) {
            $bot->getLogger()->info('Hello world!');
        })
        ->withRoutes(function (Router $router) {
            $router->get('/', fn () => 'Hello world!');
        });
}
```

For more information, check out the [configuration](/docs/3.x/configuration), [plugins](/docs/3.x/plugins), and [hooks](/docs/3.x/hooks) documentation.

## Shard Manager

Discord requires your bot to use shards once it is in 2,500 servers. Laracord can now start and manage them for you:

```shell
php laracord --shards=auto
```

Each shard runs in its own process and only knows about its own servers. The `Shard` facade allows you to run code on every shard and collect the results. For example, you may count the members of every server your bot is in:

```php
use Laracord\Facades\Shard;
use Laracord\Laracord;

$members = Shard::run(function (Laracord $bot) {
    return collect($bot->discord()->guilds)->sum('member_count');
})->sum();
```

For more information, check out the [sharding documentation](/docs/3.x/sharding).

## Components

Messages may now be built using Discord's newer components, such as containers, sections, galleries, collapsibles, and overflow menus:

```php
use Laracord\Discord\Components;

$this
    ->message()
    ->withComponents(fn (Components $components) => $components
        ->container('#e5392a')
        ->section()
        ->text('## Laracord')
        ->text('Create Discord bots with Laravel.')
        ->thumbnail('https://laracord.com/images/social.png')
        ->separator()
        ->button('Documentation', 'https://laracord.com/docs')
    )
    ->reply($message);
```

For more information, check out the [components documentation](/docs/3.x/components).

## Modals

In addition to text inputs, modals now support select menus, radio buttons, checkboxes, file uploads, and color pickers. The submitted values are passed to your callback:

```php
$this
    ->modal('Feedback')
    ->radio('How are we doing?', [
        'Great' => 'great',
        'Not great' => 'bad',
    ], key: 'rating')
    ->paragraph('Anything else?', key: 'comments')
    ->upload('Screenshot', types: ['image'])
    ->submit(function ($interaction, $components, $values) {
        $this
            ->message("You rated us: {$values['rating']}")
            ->reply($interaction, ephemeral: true);
    })
    ->show($interaction);
```

For more information, check out the [interactions documentation](/docs/3.x/interactions).

## Discord Login

If your bot has a website, users may now log in using their Discord account. All you need is the `withLogin` method and Laravel's `auth` middleware:

```php
return $bot
    ->withLogin(redirect: '/dashboard')
    ->withRoutes(function (Router $router) {
        $router
            ->get('/dashboard', DashboardController::class)
            ->middleware(['web', 'auth']);
    });
```

For more information, check out the [authentication documentation](/docs/3.x/authentication).

## HTTP Server

The HTTP server now supports form submissions and file uploads, and serves the static files in your `public` directory.

For more information, check out the [HTTP server documentation](/docs/3.x/http-server).

## Testing

Laracord now includes a fake Discord connection, allowing you to test your bot without a token. You may send messages, run slash commands, click buttons, and submit modals, then make assertions about how your bot responded:

```php
public function test_the_bot_replies_to_a_ping(): void
{
    $this->say('!ping')->assertMessageSent('Ping? Pong!');
}
```

New applications already include PHPUnit and an example test. For more information, check out the [testing documentation](/docs/3.x/testing).
