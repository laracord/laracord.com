---
slug: components
version: 3.x
title: 'Components'
description: 'Build message layouts using containers, sections, galleries, and collapsibles.'
priority: 2
group: 'Digging Deeper'
---

## Introduction

Embeds always use the same layout. Components allow you to build your own by placing text, images, and buttons wherever you want them.

To build a message using components, use the `withComponents` method:

```php
use Laracord\Discord\Components;

$this
    ->message()
    ->withComponents(fn (Components $components) => $components
        ->text('## Pizza Night')
        ->text('Join us this Friday at 8 PM.')
        ->separator()
        ->button('Join', route: 'join', style: 'success')
        ->button('View Menu', 'https://laracord.com')
    )
    ->reply($message);
```

Components are shown in the order that you add them.

> #### Warning
>
> A message that uses components cannot contain an embed, a body, a poll, or stickers.

## Containers

Your components are placed inside of a container, which is the box that surrounds them. You may set its color using the same methods as [an embed](/docs/3.x/messages#content-colors):

```php
$components
    ->success()
    ->text('Your order is on its way!');

$components
    ->color('#e5392a')
    ->text('Your order is on its way!');
```

To split a message into multiple boxes, use the `container` method. Everything that follows is added to the new container:

```php
$components
    ->container('#e5392a')
    ->text('The first container.')
    ->container('#3498db', spoiler: true)
    ->text('The second container is hidden until it is clicked.');
```

## Text

The `text` method supports [Markdown](https://support.discord.com/hc/en-us/articles/210298617), including headings and lists:

```php
$components
    ->text('# Pizza')
    ->text("- Cheese\n- Mushrooms\n- Olives");
```

Users and roles that are mentioned in the text are notified.

## Sections

Sections display text next to an image or a button. A section may contain up to three texts:

```php
$components
    ->section()
    ->text('## Alice')
    ->text('Level 12')
    ->thumbnail('https://laracord.com/images/logo-full.png')

    ->section()
    ->text('You have a new message.')
    ->button('Read', route: 'read');
```

The section ends once its image or button is added.

You may change the size of the image to `small`, `medium`, or `large`:

```php
->thumbnail('https://laracord.com/images/logo-full.png', size: 'small')
```

## Buttons

The `button` method accepts the same arguments as [buttons on a message](/docs/3.x/messages#content-buttons). Up to five buttons are placed next to each other before a new row is started. To start a new row yourself, use the `row` method:

```php
$components
    ->text('How was the pizza?')
    ->button('Great', route: 'rate:great')
    ->button('Bad', route: 'rate:bad')
    ->row()
    ->button('I did not have any', route: 'rate:none', style: 'secondary');
```

## Select Menus

The `select` method accepts the same arguments as [select menus on a message](/docs/3.x/messages#content-select-menus):

```php
$components
    ->text('What would you like to eat?')
    ->select(['Pizza', 'Tacos', 'Sushi'], route: 'order');
```

## Overflow Menus

An overflow menu is a small button that opens a list of actions. Actions may open a link or use an [interaction route](/docs/3.x/interactions#content-interaction-routes):

```php
$components
    ->section()
    ->text('Order #1024')
    ->overflow([
        'View Receipt' => 'https://laracord.com',
        ['Order Again', 'route' => 'reorder', 'emoji' => '🍕'],
        ['Cancel', 'route' => 'cancel', 'style' => 'danger'],
    ]);
```

To group your actions, use the name of the group as the key:

```php
->overflow([
    'Order' => [
        ['Order Again', 'route' => 'reorder'],
        ['Cancel', 'route' => 'cancel', 'style' => 'danger'],
    ],
    'Support' => [
        ['Report a Problem', 'route' => 'report'],
    ],
])
```

## Collapsibles

Collapsibles hide components until their label is clicked. Collapsibles that follow each other are shown as a single list:

```php
$components
    ->text('## Frequently Asked Questions')
    ->collapsible('When are you open?', fn (Components $components) => $components
        ->text('Every day from 11 AM to 10 PM.')
    )
    ->collapsible('Do you deliver?', fn (Components $components) => $components
        ->text('Yes! Delivery is free for orders over $20.')
        ->button('Order Now', route: 'order')
    );
```

Use the `description` argument to show text below the label, and the `expanded` argument to open the collapsible by default:

```php
->collapsible('Allergies', $callback, description: 'Please read.', expanded: true)
```

## Separators

The `separator` method adds a line between your components. You may hide the line to only add space, or make the space larger:

```php
->separator()

->separator(divider: false, large: true)
```

## Galleries

A gallery displays up to 10 images or videos in a grid:

```php
$components->gallery([
    'https://laracord.com/images/social.png',
    'https://laracord.com/images/laracord-cli.png',
]);
```

## Files

To display a file, [attach it](/docs/3.x/messages#content-files) to your message and use its name in your components:

```php
$this
    ->message()
    ->file($report, 'report.csv')
    ->filePath(resource_path('images/chart.png'))
    ->withComponents(fn (Components $components) => $components
        ->gallery(['chart.png'])
        ->file('report.csv')
    )
    ->reply($message);
```

## Reusing Components

If you use the same components in multiple messages, you may build them ahead of time using the `Components` class:

```php
$footer = Components::make()
    ->text('Thank you for using Laracord!')
    ->button('Support', 'https://laracord.com');

$this
    ->message()
    ->withComponents(fn (Components $components) => $components
        ->text('Your order is on its way!')
    )
    ->withComponents($footer)
    ->reply($message);
```
