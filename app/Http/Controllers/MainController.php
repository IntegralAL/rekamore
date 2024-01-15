<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MainController extends Controller
{
    // Главная страница публичной части
    public function index() {
        return view('index');
    }
}
