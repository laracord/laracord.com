---
slug: slash-commands
version: 3.x
title: 'Slash Commands'
description: 'Create Discord slash commands with options, subcommands, and autocomplete.'
priority: 2
group: Usage
---

## Introduction

Slash commands are suggested by Discord when a user types `/` in a server that your bot is in. Discord shows their description, asks for their options, and makes sure that the values are valid before your bot receives them.

When your bot boots, its slash commands are created, updated, and deleted on Discord to match the ones in your code.

> [!WARNING]
> Slash commands that were not created by your bot's code are deleted. You should never start Laracord using the token of another bot that has slash commands.

## Generating Slash Commands

To create a new slash command, use the `make:slash-command` command:

```shell
php laracord make:slash-command RollCommand
```

The command will be placed in your bot's `app/SlashCommands` directory, where it is registered automatically:

```php title=app/SlashCommands/RollCommand.php
<?php

namespace App\SlashCommands;

use Discord\Parts\Interactions\Command\Option;
use Discord\Parts\Interactions\Interaction;
use Laracord\Commands\SlashCommand;

class RollCommand extends SlashCommand
{
    /**
     * The command name.
     *
     * @var string
     */
    protected $name = 'roll';

    /**
     * The command description.
     *
     * @var string
     */
    protected $description = 'Roll the dice.';

    /**
     * The command options.
     *
     * @var array
     */
    protected $options = [
        [
            'name' => 'sides',
            'description' => 'The number of sides.',
            'type' => Option::INTEGER,
        ],
    ];

    /**
     * Handle the slash command.
     */
    public function handle(Interaction $interaction): void
    {
        $roll = rand(1, $this->value('sides', 6));

        $this
            ->message("You rolled a {$roll}!")
            ->reply($interaction);
    }
}
```

Like [commands](/docs/3.x/commands#content-dependency-injection), the `handle` method may type-hint any dependencies that it needs. The `$interaction` parameter should not be renamed.

### Private Responses

To only show a response to the user who used the command, reply with an ephemeral message:

```php
$this
    ->message('Only you can see this.')
    ->reply($interaction, ephemeral: true);
```

## Options

The `options` property contains the values that a user may provide. Every option needs a name, a description, and a type:

```php
use Discord\Parts\Interactions\Command\Option;

/**
 * The command options.
 *
 * @var array
 */
protected $options = [
    [
        'name' => 'user',
        'description' => 'The user to warn.',
        'type' => Option::USER,
        'required' => true,
    ],
    [
        'name' => 'reason',
        'description' => 'The reason for the warning.',
        'type' => Option::STRING,
        'max_length' => 200,
    ],
];
```

The name of an option may only contain lowercase letters, numbers, and dashes. Required options must come before optional ones.

The following types are available:

| Type | Value |
| --- | --- |
| `Option::STRING` | Text |
| `Option::INTEGER` | A whole number |
| `Option::NUMBER` | Any number |
| `Option::BOOLEAN` | `true` or `false` |
| `Option::USER` | The ID of a user |
| `Option::CHANNEL` | The ID of a channel |
| `Option::ROLE` | The ID of a role |
| `Option::MENTIONABLE` | The ID of a user or role |
| `Option::ATTACHMENT` | The ID of an uploaded file |

Options may also limit their value using the `choices`, `min_value`, `max_value`, `min_length`, `max_length`, and `channel_types` keys described in the [Discord documentation](https://discord.com/developers/docs/interactions/application-commands#application-command-object-application-command-option-structure).

If your options need to be created dynamically, you may return them from the `options` method instead:

```php
/**
 * Set the command options.
 */
public function options(): array
{
    return [
        [
            'name' => 'color',
            'description' => 'Your favorite color.',
            'type' => Option::STRING,
            'choices' => Color::all()->map(fn (Color $color) => [
                'name' => $color->name,
                'value' => $color->hex,
            ])->all(),
        ],
    ];
}
```

### Retrieving Values

You may retrieve the value of an option using the `value` method. If the user did not provide the option, the default value is returned:

```php
$reason = $this->value('reason');

$reason = $this->value('reason', 'No reason given.');
```

To retrieve every value, call the `value` method without a name:

```php
$values = $this->value();
```

Users, channels, roles, and files are provided as an ID. You may use it to retrieve the full object from the interaction:

```php
$user = $interaction->data->resolved->users->get('id', $this->value('user'));

$file = $interaction->data->resolved->attachments->get('id', $this->value('file'));
```

### Subcommands

Subcommands allow a single command to do multiple things, such as `/ticket open` and `/ticket close`. To create a subcommand, use the `--subcommand` option:

```shell
php laracord make:slash-command OpenTicket --subcommand --command=open
```

A subcommand has its own options and is handled the same way as a slash command:

```php title=app/SlashCommands/OpenTicket.php
<?php

namespace App\SlashCommands;

use Discord\Parts\Interactions\Command\Option;
use Discord\Parts\Interactions\Interaction;
use Laracord\Commands\Subcommand;

class OpenTicket extends Subcommand
{
    /**
     * The subcommand name.
     *
     * @var string
     */
    protected $name = 'open';

    /**
     * The subcommand description.
     *
     * @var string
     */
    protected $description = 'Open a ticket.';

    /**
     * The subcommand options.
     *
     * @var array
     */
    protected $options = [
        [
            'name' => 'topic',
            'description' => 'What do you need help with?',
            'type' => Option::STRING,
            'required' => true,
        ],
    ];

    /**
     * Handle the subcommand.
     */
    public function handle(Interaction $interaction): void
    {
        $this
            ->message("Your ticket about {$this->value('topic')} was opened.")
            ->reply($interaction);
    }
}
```

Then, add it to the `subcommands` property of a slash command. The slash command does not need any options or a `handle` method:

```php title=app/SlashCommands/TicketCommand.php
/**
 * The subcommands of the command.
 *
 * @var array
 */
protected $subcommands = [
    OpenTicket::class,
    CloseTicket::class,
];
```

The middleware and restrictions of a slash command apply to all of its subcommands. Subcommands may also have their own middleware, `admin` property, and `authorize` method.

To group your subcommands, such as `/ticket manage close`, give a subcommand its own `subcommands`.

#### Inline Subcommands

Subcommands may also be defined in the `options` property of a slash command:

```php
protected $options = [
    [
        'name' => 'close',
        'description' => 'Close a ticket.',
        'type' => Option::SUB_COMMAND,
        'options' => [
            [
                'name' => 'reason',
                'description' => 'Why is the ticket being closed?',
                'type' => Option::STRING,
            ],
        ],
    ],
];
```

They are handled by the slash command. The `option` method allows you to determine which subcommand was used, while the values of its options are retrieved using "dot" notation:

```php
if ($this->option('close')) {
    $reason = $this->value('close.reason');
}
```

## Autocomplete

Autocomplete suggests values to a user while they are typing. To provide suggestions for an option, return them from the `autocomplete` method:

```php
/**
 * Set the autocomplete choices.
 */
public function autocomplete(): array
{
    return [
        'topic' => ['Billing', 'Support'],
    ];
}
```

If the suggestion should be different from the value you receive, use the suggestion as the key:

```php
'topic' => [
    'Billing questions' => 'billing',
    'Technical support' => 'support',
],
```

To search for suggestions, use a closure. It receives the interaction and what the user has typed so far:

```php
use App\Models\Topic;
use Discord\Parts\Interactions\Interaction;

public function autocomplete(): array
{
    return [
        'topic' => fn (Interaction $interaction, mixed $value) => Topic::query()
            ->where('name', 'like', "%{$value}%")
            ->limit(25)
            ->pluck('name'),
    ];
}
```

The options of an [inline subcommand](#content-inline-subcommands) use "dot" notation, such as `close.reason`.

Autocomplete is available for text and number options, and Discord shows up to 25 suggestions. Since they are only suggestions, users may still enter something else.

## Restricting Slash Commands

Slash commands support the same `admin`, `guild`, `directMessage`, and `enabled` properties as [commands](/docs/3.x/commands#content-restricting-commands), along with the `isEnabled` and `authorize` methods. The `authorize` method may also use the options of the command:

```php
/**
 * Determine if the user is authorized to use the command.
 */
public function authorize(Interaction $interaction): bool
{
    return $this->value('user') !== $interaction->user->id;
}
```

When a user is not allowed to use a slash command, they are told that they do not have permission. To give them a specific reason, return a [response](/docs/3.x/commands#content-authorization) from the `authorize` method. You may change the default response in the `bot` method of your `BotServiceProvider`:

```php title=app/Providers/BotServiceProvider.php
use Discord\Parts\Interactions\Interaction;
use Laracord\Commands\SlashCommand;

SlashCommand::deniedHandler(function (Interaction $interaction) use ($bot) {
    $bot
        ->message('Nice try.')
        ->reply($interaction, ephemeral: true);
});
```

### Permissions

To hide a command from users who do not have certain permissions in a server, use the `permissions` property:

```php
/**
 * The permissions required to use the command.
 *
 * @var array
 */
protected $permissions = ['manage_guild'];
```

A server's admins are able to change who can use the command in their server's settings.

### Age-Restricted Commands

To only allow a command in age-restricted channels, set its `nsfw` property to `true`:

```php
/**
 * Determine if the command is not safe for work.
 */
protected bool $nsfw = true;
```

### Rate Limiting

Slash commands do not support the `cooldown` property. To limit how often a user is able to use a command, add the [rate limiting middleware](/docs/3.x/middleware#content-rate-limiting) to it.
