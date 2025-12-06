<?php

namespace App\Http\Controllers;

use App\Support\DemoProducts;

class PageController extends Controller
{
    public function home()
    {
        return view('pages.home', [
            'products' => DemoProducts::all(),
            'testCards' => DemoProducts::testCards(),
            'subscription' => DemoProducts::subscription(),
        ]);
    }
}
