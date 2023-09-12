<?php

namespace App\Http\Controllers;

use App\Models\pages;
use Illuminate\Http\Request;

class PagesController extends Controller
{
    public function pages(pages $pages) {
       $page = pages::query()->where('slug', $pages->slug)->first();
       print_r($page);
    }
}
