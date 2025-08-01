<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductPageController extends Controller
{
    public function index()
    {
        $products = Product::where('is_active', true)
                          ->with(['category', 'images'])
                          ->get();

        return view('produk', compact('products'));
    }
}
