<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $popularProducts = Product::where('status', true)
                                  ->orderBy('rating', 'desc')
                                  ->take(8)
                                  ->get();
                                  
        return view('frontend.home', compact('popularProducts'));
    }

    public function about()
    {
        return view('frontend.about');
    }
}
