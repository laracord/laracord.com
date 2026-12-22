---
slug: interactions
version: 3.x
title: 'Interactions'
description: 'Respond to buttons, select menus, and modals.'
priority: 3
group: 'Digging Deeper'
---

## Introduction

Discord sends your bot an interaction when a user runs a slash command, opens a context menu, clicks a button, selects an option, or submits a modal. The interaction includes who it came from and allows you to respond to them:

```php
$interaction->user;
$interaction->guild;
$interaction->channel;
$interaction->message;
```

## Responding to Interactions

To respond to an interaction, pass it to the `reply` method of a [message](/docs/3.x/messages). If only the user should see the response, make it ephemeral:

```php
$this
    ->message('Your order has been placed.')
    ->reply($interaction, ephemeral: true);
```

When a button or select menu is used, you may edit the message that it belongs to instead:

```php
$this
    ->message('Your order has been placed.')
    ->edit($interaction);
```

If there is nothing to show, use the `acknowledge` method to let Discord know that you received the interaction:

```php
$interaction->acknowledge();
```

### Delayed Responses

An interaction fails if your bot does not respond within three seconds. When you need more time, such as when waiting on an API, let the user know that your bot is working on it and send the response once it is ready:

```php
use Illuminate\Support\Facades\Http;

$interaction
    ->acknowledgeWithResponse(ephemeral: true)
    ->then(function () use ($interaction) {
        $response = Http::get('https://api.example.com/report');

        $interaction->updateOriginalResponse(
            $this->message($response->body())->build()
        );
    });
```

## Interaction Routes

Interaction routes determine what happens when a button or select menu is used. They are defined in the `interactions` method of your commands, slash commands, and context menus:

```php title=app/Commands/PizzaCommand.php
<?php

namespace App\Commands;

use Discord\Parts\Channel\Message;
use Discord\Parts\Interactions\Interaction;
use Laracord\Commands\Command;

class PizzaCommand extends Command
{
    /**
     * The command name.
     *
     * @var string
     */
    protected $name = 'pizza';

    /**
     * The command description.
     *
     * @var string
     */
    protected $description = 'Order a pizza.';

    /**
     * Handle the command.
     */
    public function handle(Message $message, array $args): void
    {
        $this
            ->message('Would you like to order a pizza?')
            ->button('Yes', route: 'order', style: 'success')
            ->button('No', route: 'cancel', style: 'secondary')
            ->reply($message);
    }

    /**
     * The command interaction routes.
     */
    public function interactions(): array
    {
        return [
            'order' => fn (Interaction $interaction) => $this
                ->message('Your pizza is on its way!')
                ->reply($interaction, ephemeral: true),

            'cancel' => fn (Interaction $interaction) => $this
                ->message('Maybe next time.')
                ->edit($interaction),
        ];
    }
}
```

Routes keep working after your bot is restarted, even for messages that were sent before.

> [!NOTE]
> Anyone who is able to see a button may click it. If a button is meant for a specific user, compare the ID of `$interaction->user` before doing anything.

### Route Parameters

To pass a value to your route, add it to the name of the route using a colon:

```php
->button('Delete', route: "delete:{$order->id}")
```

Then, define the parameter in your route. Parameters that end with a question mark are optional:

```php
'delete:{id}' => fn (Interaction $interaction, string $id) => $this->delete($id),

'list:{page?}' => fn (Interaction $interaction, int $page = 1) => $this->list($page),
```

> [!NOTE]
> Discord limits the name of a route to 100 characters, including its parameters and the name of the command.

### Select Menus

The selected values are available on the interaction as an array:

```php
'order' => fn (Interaction $interaction) => $this
    ->message("You ordered {$interaction->data->values[0]}.")
    ->reply($interaction),
```

If the select menu contains users, roles, or channels, the values are their IDs.

### Routes in Other Classes

Routes belong to the command that defines them. To use them in a message that is sent from somewhere else, such as an [event](/docs/3.x/events) or a [task](/docs/3.x/tasks), include the name of the command:

```php
$this
    ->message('It is Friday. Would you like a pizza?')
    ->button('Yes', route: 'pizza@order')
    ->send('123456789012345678');
```

The routes of a [subcommand](/docs/3.x/slash-commands#content-subcommands) also include the name of its command, such as `ticket.open@cancel`.

## Modals

Modals are forms that open on top of Discord. You may show one in response to a slash command, context menu, button, or select menu:

```php
use Discord\Parts\Interactions\Interaction;
use Illuminate\Support\Collection;

$this
    ->modal('Order Pizza')
    ->text('Name', required: true)
    ->select('Size', ['Small', 'Medium', 'Large'], required: true)
    ->paragraph('Notes', placeholder: 'Is there anything we should know?')
    ->submit(function (Interaction $interaction, $components, Collection $values) {
        $this
            ->message("Thank you, {$values['name']}!")
            ->reply($interaction, ephemeral: true);
    })
    ->show($interaction);
```

> [!WARNING]
> A modal must be the first response to an interaction. It cannot be shown after replying to or acknowledging it.

### Inputs

A modal may contain up to five inputs:

| Method | Value |
| --- | --- |
| `text` | A single line of text |
| `paragraph` | Multiple lines of text |
| `select` | An array of the selected options |
| `radio` | The selected option |
| `checkboxes` | An array of the selected options |
| `checkbox` | `true` or `false` |
| `upload` | An array of file IDs |
| `color` | The color as a number |

Inputs are optional unless their `required` argument is `true`. You may also use the `description` argument to explain what an input is for:

```php
$this
    ->modal('Feedback')
    ->radio('How was the pizza?', ['Great', 'Bad'], key: 'rating', required: true)
    ->checkboxes('What did you like?', ['Crust', 'Cheese', 'Sauce'], key: 'likes')
    ->upload('Photo', types: ['image'], description: 'We would love to see it!')
    ->checkbox('You may contact me', key: 'contact')
```

Select menus support the same [types](/docs/3.x/messages#content-users-roles-and-channels) as messages. Any other options supported by Discord may be set using the `options` argument. For example, you may only allow text channels to be selected:

```php
use Discord\Parts\Channel\Channel;

$this
    ->modal('Announcement')
    ->select('Channel', type: 'channel', options: [
        'channel_types' => [Channel::TYPE_GUILD_TEXT],
    ])
```

To add text between your inputs, use the `content` method. It also counts towards the limit of five.

### Values

The values are named after the label of their input in camel case. For example, the value of `Favorite Food` is available as `favoriteFood`. For longer labels, you should choose a name using the `key` argument:

```php
->text('What is your favorite food?', key: 'food')
```

Files are provided as an ID, which you may use to retrieve the file from the interaction:

```php
$photo = $interaction->data->resolved->attachments->get('id', $values['photo'][0]);

$photo->url;
```

### Modals in Other Classes

The `modal` method is available in your commands, slash commands, and context menus. To use it in another class, add the `HasModal` trait:

```php
use Laracord\Discord\Concerns\HasModal;
```
