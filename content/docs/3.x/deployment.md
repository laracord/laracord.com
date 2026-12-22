---
slug: deployment
version: 3.x
title: 'Deployment'
description: 'Build your bot and run it on a server.'
priority: 4
group: 'Getting Started'
---

## Introduction

When you are ready to run your bot on a server, you may bundle it into a single file that includes your code, its dependencies, and Laravel. The server only needs PHP, so there is no need to install Composer or copy your source code.

## Building Your Bot

To build your bot, run the `bot:build` command:

```shell
php laracord bot:build
```

Your bot will be available at `builds/laracord`. To give the file a different name, pass it to the command:

```shell
php laracord bot:build my-bot
```

Your `.env` file and database are never included in the build.

### Versions

The version of a build is the latest Git tag of your bot. If your bot does not have any tags, you may provide a version using the `--build-version` option:

```shell
php laracord bot:build --build-version=1.2.0
```

To see the version of a build, use the `--version` option:

```shell
php my-bot --version
```

## Running Your Bot

Copy the build to your server and create a `.env` file next to it. Your server must be running PHP 8.3 or greater:

```ini title=.env
APP_NAME="My Bot"
APP_ENV=production
APP_KEY=base64:...

DISCORD_TOKEN=your-token
```

Then, start your bot by running the file:

```shell
php my-bot
```

The database, logs, and any files stored by your bot are created in the same directory. To update your bot, stop it, replace the file, and start it again. Your database is migrated automatically.

You may also use the build to run console commands, such as `php my-bot bot:admin`.

### Keeping Your Bot Running

Your bot should be started when your server boots and restarted if it ever exits. On Linux, you may use [Supervisor](http://supervisord.org) to do this. The following configuration is typically stored at `/etc/supervisor/conf.d/my-bot.conf`:

```ini title=/etc/supervisor/conf.d/my-bot.conf
[program:my-bot]
command=php /home/bot/my-bot
directory=/home/bot
user=bot
autostart=true
autorestart=true
stopwaitsecs=30
stdout_logfile=/dev/null
redirect_stderr=true
```

Once you have created the file, you may start your bot using the following commands:

```shell
sudo supervisorctl reread

sudo supervisorctl update

sudo supervisorctl start my-bot
```

## Pterodactyl

If you use [Pterodactyl](https://pterodactyl.io) to manage your servers, you may run your bot using the official [Laracord egg](https://github.com/laracord/egg). After importing the egg and creating a server, upload your build and `.env` file and start the server. If your build is not named `laracord`, update the **Laracord Binary** variable of the server.

![A bot running in Pterodactyl](/images/pterodactyl.png)
