# Laravel Routing: Parameters, Names, Groups and Models 🧭

![Laravel Routing: Parameters, Names, Groups and Models](cover.png)

> Laravel routes in practice: parameters and constraints, named routes, groups, route model binding, resource routes and 404 pages.

📖 Read on the blog: [blog.zimin.dev/laravel-routing-parameters-names-groups](https://blog.zimin.dev/laravel-routing-parameters-names-groups/)

▶️ Live demo: [zimindev.github.io/blog-laravel-routing](https://zimindev.github.io/blog-laravel-routing/)

Hi, friends! A route answers the question "what should be shown at this address". In Laravel it can also check a number, find a record in the database and give the address a name.

```php
<?php
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

Schema::create('posts', function ($table) {
    $table->id();
    $table->string('slug');
    $table->string('title');
});

class Post extends Model
{
    public $timestamps = false;
    protected $guarded = [];
}
Post::create(['slug' => 'hello', 'title' => 'Hello, Laravel!']);

Route::get('/posts/{post:slug}', fn (Post $post) => $post->title)->name('posts.show');
Route::get('/orders/{id}', fn (int $id) => "Order #$id")->whereNumber('id');
Route::get('/search/{word?}', fn (string $word = 'nothing') => "We are looking for $word");

visit('/posts/hello');
visit('/posts/unknown');
visit('/orders/15');
visit('/orders/abc');
visit('/search');

echo "\n", route('posts.show', 'hello'), "\n";
```

We did not write a single query: `{post:slug}` found the record, and for an unknown address Laravel itself answered 404.

## Methods

`routes/web.php`:

```php
Route::get('/posts', [PostController::class, 'index']);
Route::post('/posts', [PostController::class, 'store']);
Route::put('/posts/{post}', [PostController::class, 'update']);
Route::delete('/posts/{post}', [PostController::class, 'destroy']);

Route::view('/about', 'about');              // only a template
Route::redirect('/old', '/new', 301);
```

An HTML form can only do GET and POST. For the rest add `@method('PUT')` inside the form.

## Names instead of addresses

```php
Route::get('/articles/{post}', [PostController::class, 'show'])->name('posts.show');

route('posts.show', $post);                       // the address
route('posts.show', [$post, 'page' => 2]);        // ...?page=2
redirect()->route('posts.show', $post);
```

If tomorrow `/articles` becomes `/blog`, you will change one line. In templates also use only `route()`.

## Groups

```php
Route::middleware('auth')
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
        Route::get('/clients', [ClientController::class, 'index'])->name('clients.index');
    });
// /admin/orders has the name admin.orders.index
```

## Seven routes in one line

```php
Route::resource('posts', PostController::class);
Route::resource('photos', PhotoController::class)->only(['index', 'show']);
Route::apiResource('orders', OrderController::class); // without the form pages
```

## The order matters

```php
Route::get('/posts/{post}', …);   // will catch /posts/create too
Route::get('/posts/create', …);   // will never open
```

Put exact addresses above addresses with parameters, or limit the parameter: `->whereNumber('post')`.

## A model inside a model

```php
Route::get('/users/{user}/posts/{post:slug}', function (User $user, Post $post) {
    return $post;
})->scopeBindings();
```

`scopeBindings` checks that the post belongs to this very user. Otherwise 404.

## Your own 404 page

Create `resources/views/errors/404.blade.php`, and Laravel will use it. For a separate answer to unknown addresses there is `Route::fallback()`.

## What is there on the site

```bash
php artisan route:list
php artisan route:list --path=admin -v
```

Read more: [Routing in the Laravel documentation](https://laravel.com/docs/13.x/routing).

## Code examples

The demo is in `index.html`, `style.css` and `script.js`. It runs a real Laravel application in the browser with [php-wasm](https://github.com/seanmorris/php-wasm) and [blog-laravel-playground](https://github.com/zimindev/blog-laravel-playground). All snippets from the article as separate files:

- [01-intro.php](examples/01-intro.php)
- [02-methods.php](examples/02-methods.php)
- [03-names-instead-of-addresses.php](examples/03-names-instead-of-addresses.php)
- [04-groups.php](examples/04-groups.php)
- [05-seven-routes-in-one-line.php](examples/05-seven-routes-in-one-line.php)
- [06-the-order-matters.php](examples/06-the-order-matters.php)
- [07-a-model-inside-a-model.php](examples/07-a-model-inside-a-model.php)
- [08-what-is-there-on-the-site.sh](examples/08-what-is-there-on-the-site.sh)

---

Author: [Sasha Zimin](https://zimin.dev) · Blog: [blog.zimin.dev](https://blog.zimin.dev)
