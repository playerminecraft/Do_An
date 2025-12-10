<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Products;
use App\Models\ProductCategory;

class ProductPageController extends Controller
{
    public function index()
    {   
        $products = Products::with(['category', 'unit'])->paginate(12);
        $categories = ProductCategory::withCount('products')->get(); 
        return view('pages.products.index', compact('products','categories'));
    }

    public function show($id)
    {
        $product = Products::findOrFail($id);
        $categories = ProductCategory::withCount('products')->get(); 
        $relatedProducts = Products::with('category')->where('category_id', $product->category_id)->get();

        return view('pages.products.show', compact('product','categories','relatedProducts'));
    }
}
