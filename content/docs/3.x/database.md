---
slug: database
version: 3.x
title: 'Database'
description: 'Store the data of your bot using migrations and Eloquent models.'
priority: 4
group: 'Digging Deeper'
---

## Introduction

Your bot includes a database, which you may use through Laravel's [migrations](https://laravel.com/docs/migrations) and [Eloquent models](https://laravel.com/docs/eloquent). It works the same way as it does in any Laravel application.

## Configuration

By default, your bot uses a SQLite database. It is created the first time you start your bot and stored in `database/database.sqlite`.

To use MySQL instead, add its credentials to your bot's `.env` file:

```ini title=.env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_DATABASE=laracord
DB_USERNAME=root
DB_PASSWORD=
```

For other databases, check out the [Laravel documentation](https://laravel.com/docs/database). If your bot uses [shards](/docs/3.x/sharding), you should use MySQL or PostgreSQL.

## Migrations

Migrations describe the tables of your database. To create one, use the `make:migration` command:

```shell
php laracord make:migration add_coins_to_users_table
```

The migration will be placed in your bot's `database/migrations` directory:

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->integer('coins')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('coins');
        });
    }
};
```

Your migrations are run each time your bot starts. If you would rather run them yourself, use the `--no-migrate` option:

```shell
php laracord migrate

php laracord bot:boot --no-migrate
```

> [!NOTE]
> Discord IDs are too large for a regular integer column. You should store them as a string.

## The User Model

Your bot includes a `User` model that stores the Discord ID and username of a user, and whether they are an [admin](/docs/3.x/configuration#content-admins). Users are only stored when you create them or when they [log in](/docs/3.x/authentication).

For example, the following command gives coins to the user who sent it:

```php title=app/Commands/WorkCommand.php
<?php

namespace App\Commands;

use App\Models\User;
use Discord\Parts\Channel\Message;
use Laracord\Commands\Command;

class WorkCommand extends Command
{
    /**
     * The command name.
     *
     * @var string
     */
    protected $name = 'work';

    /**
     * The command description.
     *
     * @var string
     */
    protected $description = 'Work to earn some coins.';

    /**
     * Handle the command.
     */
    public function handle(Message $message, array $args): void
    {
        $user = User::updateOrCreate(
            ['discord_id' => $message->author->id],
            ['username' => $message->author->username],
        );

        $user->increment('coins', 10);

        $this
            ->message("You now have {$user->coins} coins.")
            ->reply($message);
    }
}
```

## Creating Models

To create a model along with its migration, use the `make:model` command:

```shell
php laracord make:model Ticket --migration
```

The model will be placed in your bot's `app/Models` directory. To learn more about models and their relationships, check out the [Eloquent documentation](https://laravel.com/docs/eloquent).
