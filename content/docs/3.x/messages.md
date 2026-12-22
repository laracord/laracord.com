---
slug: messages
version: 3.x
title: 'Messages'
description: 'Build and send messages with embeds, files, buttons, select menus, and polls.'
priority: 1
group: 'Digging Deeper'
---

## Introduction

Laracord allows you to build and send messages using the `message` method. By default, the message is sent as an embed that includes your bot's name and avatar:

```php
$this
    ->message('Hello world!')
    ->reply($message);
```

![A message sent by a bot](/images/simple-message.png)

The `message` method is available in your commands, context menus, events, and tasks. Anywhere else, you may use the `Laracord` facade:

```php
use Laracord\Facades\Laracord;

Laracord::message('Hello world!')
    ->send('123456789012345678');
```

## Sending Messages

### Replying

To reply to a message or an [interaction](/docs/3.x/interactions), use the `reply` method:

```php
$this
    ->message('Hello!')
    ->reply($message);
```

### Channels

The `send` method sends a message to a channel or thread. You may pass its ID, the channel itself, or a message that was sent in it:

```php
$this
    ->message('Hello!')
    ->send('123456789012345678');
```

### Direct Messages

To send a direct message, pass a user to the `sendTo` method:

```php
$this
    ->message('Hello!')
    ->sendTo($message->author);
```

You may also pass the ID of a user if your bot has already seen them. Otherwise, fetch the user first:

```php
use Discord\Parts\User\User;

$this
    ->discord()
    ->users
    ->fetch('123456789012345678')
    ->then(fn (User $user) => $this->message('Hello!')->sendTo($user));
```

### Editing Messages

The `edit` method replaces the contents of a message that was sent by your bot. When it is given an interaction, the message that the interaction came from is edited:

```php
$this
    ->message('The poll has ended.')
    ->edit($interaction);
```

If you are not sure whether the message was sent by your bot, use the `editOrReply` method.

Buttons and select menus are kept when they are not part of the new message. To remove them, [load the message](#content-loading-messages) first.

### Loading Messages

To change part of an existing message, load it using the `from` method. Everything else stays the same:

```php
$this
    ->message()
    ->from($interaction)
    ->content('The poll has ended.')
    ->clearButtons()
    ->edit($interaction);
```

You may also use the `from` method to send a copy of a message. Polls and attached files are not included:

```php
$this
    ->message()
    ->from($message)
    ->send('123456789012345678');
```

### Sent Messages

Messages are sent in the background. To do something with a message once it is sent, use the `then` method:

```php
use Discord\Parts\Channel\Message;

$this
    ->message('Do you like pizza?')
    ->send('123456789012345678')
    ->then(fn (Message $message) => $message->react('🍕'));
```

## Embeds

### Title

You may give the embed a title. When a URL is provided, the title becomes a link:

```php
$this
    ->message('Laracord 3 is here!')
    ->title('New Release')
    ->url('https://laracord.com')
    ->reply($message);
```

### Colors

Embeds are green by default. You may use one of the included colors or provide your own:

```php
$this->message('Something went wrong.')->error();

$this->message('Are you sure?')->warning();

$this->message('Did you know?')->info();

$this->message('Hello!')->color('#e5392a');
```

### Fields

Fields display a value along with its name. Discord shows up to three of them next to each other:

```php
$this
    ->message()
    ->title('Alice')
    ->field('Level', 12)
    ->field('Coins', 340)
    ->field('Bio', 'I like turtles.', inline: false)
    ->reply($message);
```

You may add multiple fields at once using the `fields` method:

```php
->fields([
    'Level' => 12,
    'Coins' => 340,
])
```

To only show a field in some cases, use the `hidden` argument:

```php
->field('Coins', $user->coins, hidden: $user->coins === 0)
```

The `codeField` method displays its value as a block of code:

```php
->codeField('Response', '{"status": "ok"}', language: 'json')
```

### Images

The `image` method shows a large image at the bottom of the embed, while `thumbnail` shows a small image in its corner:

```php
$this
    ->message('Look at this!')
    ->image('https://laracord.com/images/social.png')
    ->thumbnail('https://laracord.com/images/logo-full.png')
    ->reply($message);
```

To use an image that is not available online, [attach it](#content-files) and provide its name instead of a URL.

### Author

The name and avatar of your bot are shown as the author of the embed. You may change the author or remove it completely:

```php
$this
    ->message('Hello!')
    ->authorName($message->author->username)
    ->authorIcon($message->author->avatar)
    ->authorUrl('https://laracord.com');

$this
    ->message('Hello!')
    ->clearAuthor();
```

### Footer

The footer may contain text, an icon, and a timestamp. Discord displays the timestamp in the timezone of each user:

```php
$this
    ->message('The server will restart soon.')
    ->footerText('Server Status')
    ->footerIcon('https://laracord.com/images/logo-full.png')
    ->timestamp(now()->addHour());
```

If you do not provide a timestamp, the current time is used.

### Multiple Embeds

A message may contain up to 10 embeds. To add another one, use the `withEmbed` method:

```php
$this
    ->message('This is the first embed.')
    ->withEmbed($this->message('This is the second embed.'))
    ->reply($message);
```

## Plain Text

To send a message without an embed, use the `body` method:

```php
$this
    ->message()
    ->body('Hello world!')
    ->reply($message);
```

When a message has both, the body is shown above the embed. Since Discord does not notify users who are mentioned inside of an embed, you should place your mentions in the body:

```php
$this
    ->message('The event is starting!')
    ->body('@everyone')
    ->send('123456789012345678');
```

## Dates

Discord is able to show a date in the timezone of each user. To include one in your message, use the `toDiscord` method:

```php
$date = now()->addHours(2);

$this
    ->message("The event starts {$date->toDiscord()}.")
    ->reply($message);
```

This is shown as "in 2 hours". To use another [format](https://discord.com/developers/docs/reference#message-formatting-timestamp-styles), such as the full date and time, provide its letter:

```php
$date->toDiscord('F');
```

## Files

You may attach a file to a message by providing its contents and name:

```php
$this
    ->message('Here is your report.')
    ->file($report, 'report.csv')
    ->reply($message);
```

The `file` method also accepts a URL or the name of a file in your bot's `storage` directory. To attach a file from anywhere else, use the `filePath` method:

```php
->file('report.csv')

->file('https://laracord.com/images/social.png')

->filePath(resource_path('images/welcome.png'))
```

Once a file is attached, you may use its name to display it as an image:

```php
$this
    ->message('Welcome!')
    ->filePath(resource_path('images/welcome.png'))
    ->image('welcome.png')
    ->reply($message);
```

## Buttons

Buttons are shown below the message. To create a button that opens a link, provide a label and a URL:

```php
$this
    ->message('Check out our website!')
    ->button('Visit Website', 'https://laracord.com')
    ->reply($message);
```

To run code when the button is clicked, use the `route` argument to send the click to one of your [interaction routes](/docs/3.x/interactions#content-interaction-routes):

```php
$this
    ->message('Would you like to join?')
    ->button('Join', route: 'join', style: 'success')
    ->button('No thanks', route: 'decline', style: 'secondary')
    ->reply($message);
```

The available styles are `primary`, `secondary`, `success`, and `danger`.

### Emoji

You may add an emoji to a button. For an emoji from your server, provide its name and ID:

```php
->button('Order', route: 'order', emoji: '🍕')

->button('Star', route: 'star', emoji: ':laracord:123456789012345678')
```

### Disabling Buttons

Buttons may be disabled or hidden using the `disabled` and `hidden` arguments:

```php
->button('Join', route: 'join', disabled: $event->isFull())

->button('Delete', route: 'delete', hidden: ! $user->is_admin)
```

### Closures

For a button that only needs to work for a moment, you may use a closure instead of a route:

```php
use Discord\Parts\Interactions\Interaction;

$this
    ->message('Knock knock.')
    ->button('Who is there?', fn (Interaction $interaction) => $this
        ->message('Laracord!')
        ->reply($interaction)
    )
    ->reply($message);
```

> [!WARNING]
> Closures stop working once your bot is restarted. You should use a route for any button that needs to last.

## Select Menus

Select menus allow a user to choose from a list of options:

```php
$this
    ->message('What would you like to eat?')
    ->select(['Pizza', 'Tacos'], route: 'order', placeholder: 'Select a food...')
    ->reply($message);
```

Like buttons, select menus use an [interaction route](/docs/3.x/interactions#content-select-menus) or a closure.

If the value should be different from the label, use the label as the key. An option may also have a description and an emoji:

```php
->select([
    'Pizza' => 'pizza',
    'Tacos' => 'tacos',
], route: 'order')

->select([
    'pizza' => [
        'label' => 'Pizza',
        'description' => 'With extra cheese.',
        'emoji' => '🍕',
    ],
    'tacos' => [
        'label' => 'Tacos',
        'description' => 'Only on Tuesdays.',
        'emoji' => '🌮',
    ],
], route: 'order')
```

### Multiple Values

To allow more than one option to be selected, use the `minValues` and `maxValues` arguments. Options may be selected in advance using the `defaults` argument:

```php
->select(
    ['Cheese', 'Mushrooms', 'Olives'],
    route: 'toppings',
    minValues: 0,
    maxValues: 3,
    defaults: ['Cheese'],
)
```

### Users, Roles, and Channels

Discord is able to provide the options for you. The available types are `user`, `role`, `mentionable`, and `channel`:

```php
->select(type: 'user', route: 'assign', placeholder: 'Select a user...')
```

## Polls

To send a poll, provide a question and its answers. An answer may use an emoji as its key:

```php
$this
    ->message()
    ->poll('What should we eat?', [
        '🍕' => 'Pizza',
        '🌮' => 'Tacos',
        '🍣' => 'Sushi',
    ])
    ->reply($message);
```

Polls end after 24 hours. You may change the number of hours or allow multiple answers:

```php
->poll('What should we eat?', ['Pizza', 'Tacos'], duration: 48, multiselect: true)
```

## Stickers

You may send up to three stickers from the server by providing their IDs:

```php
$this
    ->message()
    ->sticker('123456789012345678')
    ->reply($message);
```

## Webhooks

Webhooks allow you to send a message using a different name and avatar:

```php
$this
    ->message('Beep boop.')
    ->username('Robot')
    ->avatar('https://laracord.com/images/logo-full.png')
    ->webhook()
    ->send('123456789012345678');
```

Laracord creates a webhook in the channel the first time and reuses it from then on. Your bot needs the **Manage Webhooks** permission.

To use a webhook that you created in the channel yourself, provide its URL:

```php
->webhook('https://discord.com/api/webhooks/...')
```

## Components

For more control over the layout of your messages, check out the [components documentation](/docs/3.x/components).
