<?php

Route::get('/posts/{post}', …);   // will catch /posts/create too
Route::get('/posts/create', …);   // will never open
