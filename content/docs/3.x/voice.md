---
slug: voice
version: 3.x
title: 'Voice'
description: 'Learn how to join voice channels and play audio.'
priority: 8
group: 'Digging Deeper'
---

## Introduction

Your bot can join voice channels and play audio using [DiscordPHP](https://github.com/discord-php/DiscordPHP-Voice). Since most bots do not need it, voice support is disabled by default.

## Installation

Before enabling voice support, make sure that [FFmpeg](https://ffmpeg.org) and the `ffi` and `sodium` PHP extensions are installed.

Discord also requires voice channels to be encrypted using its [libdave](https://github.com/discord/libdave) library. To download it, run the following command in your bot's directory:

```shell
bash vendor/discord-php-helpers/voice/scripts/setup-libdave.sh
```

The library is placed in the `.cache` directory. Since it is different for each operating system, you should add `/.cache` to your `.gitignore` file and download the library on your server as well. If your server runs a [build](/docs/3.x/deployment), copy the script to it and run it in the same directory.

Finally, set the `disableVoiceClient` option in your `config/discord.php` file to `false`:

```php title=config/discord.php
'options' => [
    // ...
    'disableVoiceClient' => false,
],
```

## Playing Audio

To join a voice channel, use the `joinVoiceChannel` method. Once your bot has joined, the `playFile` method plays an audio file or URL.

For example, the following command joins the user's voice channel, plays a sound, and leaves:

```php title=app/Commands/AirhornCommand.php
<?php

namespace App\Commands;

use Discord\Parts\Channel\Message;
use Illuminate\Support\Facades\Storage;
use Laracord\Commands\Command;

use function React\Async\await;

class AirhornCommand extends Command
{
    /**
     * The command name.
     *
     * @var string
     */
    protected $name = 'airhorn';

    /**
     * The command description.
     *
     * @var string
     */
    protected $description = 'Play an airhorn.';

    /**
     * Handle the command.
     */
    public function handle(Message $message, array $args): void
    {
        $channel = $message->member?->getVoiceChannel();

        if (! $channel) {
            $this
                ->message('You need to join a voice channel first.')
                ->reply($message);

            return;
        }

        $voice = await($this->discord()->joinVoiceChannel($channel));

        try {
            await($voice->playFile(Storage::path('airhorn.mp3')));
        } finally {
            $voice->close();
        }
    }
}
```

The `await` function waits for your bot to join the channel and for the sound to finish. Your bot continues to respond to everyone else in the meantime.

## Leaving a Channel

Your bot can only be in one voice channel per server. To stop the audio and leave a server's voice channel, use the `getClient` method:

```php
$this->discord()->voice->getClient($message->guild_id)?->close();
```
