---
slug: livewire
version: 3.x
title: 'Livewire'
description: 'Create a page that sends messages as your bot using Livewire.'
priority: 1
group: 'Examples'
---

## Introduction

[Livewire](https://livewire.laravel.com) allows you to create interactive pages using PHP instead of JavaScript. Since your bot's [HTTP server](/docs/3.x/http-server) runs in the same process as your bot, your components have access to everything that your bot knows.

In this example, you will create a page that allows your bot's admins to send a message to any channel in a server.

## Installation

First, install Livewire using Composer:

```shell
composer require livewire/livewire
```

Then, create a layout for your pages:

```shell
php laracord livewire:layout
```

The layout will be placed at `resources/views/layouts/app.blade.php`. Since your bot does not include Vite, replace the `@vite` line with a link to [Tailwind CSS](https://tailwindcss.com):

```blade
<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
```

## Creating the Component

To create the component, use the `make:livewire` command:

```shell
php laracord make:livewire SendMessage --class
```

This creates a class and a view. Add the following code to the class, which is located at `app/Livewire/SendMessage.php`, and replace the ID with the ID of your server:

```php title=app/Livewire/SendMessage.php
<?php

namespace App\Livewire;

use Discord\Parts\Channel\Channel;
use Illuminate\Contracts\View\View;
use Laracord\HasLaracord;
use Livewire\Attributes\Validate;
use Livewire\Component;

class SendMessage extends Component
{
    use HasLaracord;

    /**
     * The ID of the channel.
     */
    #[Validate('required')]
    public string $channel = '';

    /**
     * The message to send.
     */
    #[Validate('required|max:2000')]
    public string $content = '';

    /**
     * Send the message.
     */
    public function send(): void
    {
        $this->validate();

        $this
            ->message($this->content)
            ->send($this->channel);

        $this->reset('content');

        session()->flash('status', 'Your message has been sent.');
    }

    /**
     * Render the component.
     */
    public function render(): View
    {
        $server = $this->discord()->guilds->get('id', '123456789012345678');

        return view('livewire.send-message', [
            'channels' => $server->channels->filter(
                fn (Channel $channel) => $channel->type === Channel::TYPE_GUILD_TEXT
            ),
        ]);
    }
}
```

The `HasLaracord` trait provides the same `message`, `discord`, `bot`, and `logger` methods that you use in your commands.

Next, add the form to the view, which is located at `resources/views/livewire/send-message.blade.php`:

```blade title=resources/views/livewire/send-message.blade.php
<form wire:submit="send" class="mx-auto grid max-w-xl gap-4 p-8">
    <h1 class="text-2xl font-bold">Send a Message</h1>

    <select wire:model="channel" class="rounded-lg border p-3">
        <option value="">Select a channel...</option>

        @foreach ($channels as $item)
            <option value="{{ $item->id }}">#{{ $item->name }}</option>
        @endforeach
    </select>

    @error('channel')
        <p class="text-sm text-red-600">{{ $message }}</p>
    @enderror

    <textarea
        wire:model="content"
        rows="5"
        placeholder="What would you like to say?"
        class="rounded-lg border p-3"
    ></textarea>

    @error('content')
        <p class="text-sm text-red-600">{{ $message }}</p>
    @enderror

    <button class="rounded-lg bg-indigo-600 p-3 text-white">Send</button>

    @session('status')
        <p class="text-sm text-green-600">{{ $value }}</p>
    @endsession
</form>
```

## Creating the Route

Finally, add a route for the component to your `BotServiceProvider`. The `admin` middleware requires your admins to log in using Discord, so you should set up [authentication](/docs/3.x/authentication) first:

```php title=app/Providers/BotServiceProvider.php
use App\Livewire\SendMessage;
use Illuminate\Routing\Router;

return $bot
    ->withLogin(redirect: '/message')
    ->withRoutes(function (Router $router) {
        $router
            ->get('/message', SendMessage::class)
            ->middleware(['web', 'admin']);
    });
```

After starting your bot, visit `http://localhost:8080/message` to send your first message:

![The send message page](/images/livewire-message.png)
