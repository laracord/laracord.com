---
slug: authentication
version: 3.x
title: 'Authentication'
description: 'Allow your users to log in to your website using their Discord account.'
priority: 5
group: 'Advanced'
---

## Introduction

If your bot has a website, such as a dashboard, your users may log in to it using their Discord account. Laracord includes everything you need to do this using the [HTTP server](/docs/3.x/http-server) and Laravel's [authentication](https://laravel.com/docs/authentication).

## Configuration

Open your application in the [Discord Developer Portal](https://discord.com/developers/applications) and go to its **OAuth2** page. Copy the client secret to your bot's `.env` file:

```ini title=.env
DISCORD_CLIENT_SECRET=your-client-secret
```

Then, add the address of your website followed by `/login/callback` to the **Redirects** on the same page:

```text
http://localhost:8080/login/callback
```

The address must match the one you use in your browser. If your bot also has a [domain](/docs/3.x/http-server#content-using-a-domain), add a second redirect for it.

## Enabling Login

To allow users to log in, call the `withLogin` method in your `BotServiceProvider`. Users are sent to the `redirect` path once they have logged in:

```php title=app/Providers/BotServiceProvider.php
return $bot
    ->withLogin(redirect: '/dashboard');
```

This adds the following routes to your bot:

| Route | Name | Description |
| --- | --- | --- |
| `GET /login` | `login` | Sends the user to Discord. |
| `GET /login/callback` | `login.callback` | Logs the user in once they return from Discord. |
| `POST /logout` | `logout` | Logs the user out. |

The first time someone logs in, they are added to your database using your `User` model. Their username is updated each time they log in after that.

## Protecting Routes

To only allow users who are logged in to visit a route, add the `web` and `auth` middleware:

```php
use App\Http\Controllers\DashboardController;
use Illuminate\Routing\Router;

return $bot
    ->withLogin(redirect: '/dashboard')
    ->withRoutes(function (Router $router) {
        $router
            ->get('/dashboard', DashboardController::class)
            ->middleware(['web', 'auth']);
    });
```

Everyone else is sent to Discord to log in and then returned to the page that they tried to visit.

### Admins

To only allow your bot's [admins](/docs/3.x/configuration#content-admins) to visit a route, use the `admin` middleware instead:

```php
$router
    ->get('/admin', AdminController::class)
    ->middleware(['web', 'admin']);
```

## Retrieving the User

You may access the user who is logged in using the `user` method of the request:

```php
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

public function __invoke(Request $request): View
{
    return view('dashboard', [
        'user' => $request->user(),
    ]);
}
```

Since your bot already knows the members of its servers, you may use the Discord ID of the user to find more about them, such as their roles:

```php
use Laracord\Facades\Laracord;

$member = Laracord::discord()
    ->guilds->get('id', '123456789012345678')
    ?->members->get('id', $request->user()->discord_id);

$isModerator = $member?->roles->has('876543210987654321');
```

## Login and Logout Links

In your views, link to the `login` route to log in. Logging out requires a form:

```blade
@auth
    <p>Hello, {{ auth()->user()->username }}!</p>

    <form method="POST" action="{{ route('logout') }}">
        @csrf

        <button>Log out</button>
    </form>
@else
    <a href="{{ route('login') }}">Log in with Discord</a>
@endauth
```
