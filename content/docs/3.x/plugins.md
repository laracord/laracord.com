---
slug: plugins
version: 3.x
title: 'Plugins'
description: 'Share commands, events, and other features between your bots.'
priority: 4
group: Advanced
---

## Introduction

Plugins allow you to share commands, events, and other features between your bots or with other people.

## Creating Plugins

To get started, [create a new repository](https://github.com/new?template_owner=laracord&template_name=plugin-skeleton) using the [plugin skeleton](https://github.com/laracord/plugin-skeleton). Then, clone your repository and run the setup script:

```shell
git clone https://github.com/acme/laracord-welcome.git

cd laracord-welcome

php configure.php
```

The script asks for the name of your plugin and installs its dependencies. Your plugin includes an example command and test to help you get started.

### The Plugin Class

A plugin is a class with a `register` method. It has access to everything you may use in your `BotServiceProvider`:

```php title=src/WelcomePlugin.php
<?php

namespace Acme\Welcome;

use Laracord\Contracts\Plugin;
use Laracord\Laracord;

class WelcomePlugin implements Plugin
{
    /**
     * Create a new plugin instance.
     */
    public function __construct(public readonly string $channel)
    {
        //
    }

    /**
     * Register the plugin with the bot.
     */
    public function register(Laracord $bot): void
    {
        $bot->registerEvents([
            WelcomeMember::class,
        ]);
    }
}
```

To access the plugin from one of its classes, use the `getPlugin` method:

```php title=src/WelcomeMember.php
<?php

namespace Acme\Welcome;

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
    public function handle(Member $member): void
    {
        $plugin = $this->bot()->getPlugin(WelcomePlugin::class);

        $this
            ->message("Welcome to the server, {$member}!")
            ->send($plugin->channel);
    }
}
```

## Using Plugins

To use a plugin, register it in your `BotServiceProvider`:

```php title=app/Providers/BotServiceProvider.php
use Acme\Welcome\WelcomePlugin;

return $bot->plugins([
    new WelcomePlugin(channel: '123456789012345678'),
]);
```

## Sharing Plugins

To share your plugin, publish it as a Composer package that requires Laracord:

```json title=composer.json
{
    "name": "acme/laracord-welcome",
    "description": "Welcome new members to your server.",
    "require": {
        "laracord/framework": "^3.0"
    },
    "autoload": {
        "psr-4": {
            "Acme\\Welcome\\": "src/"
        }
    }
}
```

If your plugin includes a configuration file, migrations, or views, you may add a service provider to it. To learn more, check out the [Laravel documentation](https://laravel.com/docs/packages).
