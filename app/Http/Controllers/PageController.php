<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home() {
        return view('home');
    }
    public function hello(string $name = 'гость') {
        return view("hello", ['name' => $name]);
    }
    public function show(string $id) {
        return "Страница пользователя  #" . $id;
    }
}
