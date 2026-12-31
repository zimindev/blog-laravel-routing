<?php

Route::get('/articles/{post}', [PostController::class, 'show'])->name('posts.show');

route('posts.show', $post);                       // the address
route('posts.show', [$post, 'page' => 2]);        // ...?page=2
redirect()->route('posts.show', $post);
