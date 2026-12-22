---
slug: context-menus
version: 3.x
title: 'Context Menus'
description: 'Add your own actions to the menu shown when right-clicking a user or message.'
priority: 3
group: Usage
---

## Introduction

Context menus are shown under **Apps** when a user right-clicks a message or another user. They are a good fit for actions that involve something already on the screen, such as reporting a message.

## Generating Context Menus

To create a new context menu, use the `make:menu` command:

```shell
php laracord make:menu ReportMenu
```

The context menu will be placed in your bot's `app/Menus` directory, where it is registered automatically:

```php title=app/Menus/ReportMenu.php
<?php

namespace App\Menus;

use Discord\Parts\Channel\Message;
use Discord\Parts\Interactions\Interaction;
use Discord\Parts\User\User;
use Laracord\Commands\ContextMenu;

class ReportMenu extends ContextMenu
{
    /**
     * The context menu name.
     *
     * @var string
     */
    protected $name = 'Report Message';

    /**
     * The context menu type.
     */
    protected string|int $type = 'message';

    /**
     * Handle the context menu interaction.
     */
    public function handle(Interaction $interaction, Message|User|null $target): void
    {
        $this
            ->message($target->content)
            ->title("Message from {$target->author->username}")
            ->send('123456789012345678');

        $this
            ->message('Thank you for your report.')
            ->reply($interaction, ephemeral: true);
    }
}
```

The `$target` is the message or user that was right-clicked. Like [commands](/docs/3.x/commands#content-dependency-injection), the `handle` method may type-hint any other dependencies that it needs.

### User Menus

To show the context menu when right-clicking a user instead of a message, change its `type` property to `user`:

```php
/**
 * The context menu type.
 */
protected string|int $type = 'user';
```

## Restricting Context Menus

Context menus support the same options as [slash commands](/docs/3.x/slash-commands#content-restricting-slash-commands), such as the `admin` and `permissions` properties and the `authorize` method.
