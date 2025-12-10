<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProductsComments;
class ProductCommentsController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'name'       => 'required|string|max:100',
            'email'      => 'required|email|max:100',
            'phone'      => 'nullable|string|max:20',
            'detail'     => 'required|string|max:1000',
        ]);

        ProductsComments::create([
            'products_id' => $validated['product_id'], 
            'name'        => $validated['name'],
            'email'       => $validated['email'],
            'phone'       => $validated['phone'] ?? null,
            'detail'      => $validated['detail'],
            'status'      => 'pending',
        ]);

        return back()->with('success', 'Bình luận của bạn đã được gửi!');
    }


    public function index()
    {
        $items = ProductsComments::with('product')->paginate(10);
        return view('admin.comments.products.index', compact('items'));
    }

    public function detail($id)
    {
        $item = ProductsComments::with('product')->findOrFail($id);
        return view('admin.comments.products.detail', compact('item'));
    }
}
