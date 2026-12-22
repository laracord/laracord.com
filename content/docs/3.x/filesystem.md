---
slug: filesystem
version: 3.x
title: 'Filesystem'
description: 'Store and retrieve files.'
priority: 6
group: 'Digging Deeper'
---

## Introduction

Your bot may store files using Laravel's `Storage` facade. By default, they are placed in your bot's `storage` directory.

## Storing Files

To store a file, provide its path and contents to the `put` method:

```php
use Illuminate\Support\Facades\Storage;

Storage::put('reports/today.csv', $report);
```

You may use the `get`, `exists`, and `delete` methods to work with the file later:

```php
if (Storage::exists('reports/today.csv')) {
    $report = Storage::get('reports/today.csv');
}

Storage::delete('reports/today.csv');
```

### Attachments

To store the files that are attached to a message, download them using the [HTTP client](/docs/3.x/http-client):

```php
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

foreach ($message->attachments as $attachment) {
    Storage::put(
        "attachments/{$attachment->id}/{$attachment->filename}",
        Http::get($attachment->url)->body()
    );
}
```

## Sending Files

To send a stored file, [attach it](/docs/3.x/messages#content-files) to a message using its full path:

```php
$this
    ->message('Here is your report.')
    ->filePath(Storage::path('reports/today.csv'))
    ->reply($message);
```

## Project Files

Files that belong to your bot, such as images or a list of questions, should be placed in your bot's `resources` directory. You may read them using the `File` facade:

```php
use Illuminate\Support\Facades\File;

$questions = File::json(resource_path('questions.json'));
```

> #### Note
>
> Once your bot is [built](/docs/3.x/deployment), the files in your project can no longer be changed. Anything that your bot writes to should be in its storage.

## Configuration

To store your files somewhere else, such as Amazon S3, set the `FILESYSTEM_DISK` variable in your bot's `.env` file. To learn more about the available options, check out the [Laravel documentation](https://laravel.com/docs/filesystem).
