<?php
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return '<h1>Главная страница</h1>';
})->name('home');

Route::get('/page1', function () {
    return 'Страница 1';
});

Route::get('/user/{id}', function (string $id) {
    return 'Ваш номер: № ' . $id;
})->whereNumber('id');

Route::get('/hello/{name?}', function (string $name = 'гость') {
    return 'Привет, ' . $name . '!';
})->name('hello');

Route::get('/posts/{post}/comments/{comment}', function (string $post, string $comment) {
    return "Номер статьи: {$post}, комментарий: {$comment}";
});

Route::get('/posts/{id}', function (string $id) {
    return 'Просмотр статьи №' . $id;
})->whereNumber('id')->name('posts.show');
