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
