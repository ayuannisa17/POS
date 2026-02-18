<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function category($category) {
        return view('product', compact('category'));
    }
}
