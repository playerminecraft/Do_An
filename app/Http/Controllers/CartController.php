<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\GuestToken;
use App\Models\Products;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $token = $request->session()->get('guest_token');
        $guest = GuestToken::where('token', $token)->first();
        $cart = $guest ? $guest->cart()->with('items.product')->first() : null;

        return view('pages.cart.index', compact('cart'));
    }

    public function add(Request $request)
    {
        $token = $request->session()->get('guest_token');
        $guestToken = GuestToken::where('token', $token)->first();

        $cart = $guestToken->cart ?? Cart::create(['guest_token_id' => $guestToken->id]);

        $product = Products::with(['category', 'unit'])->findOrFail($request->product_id);

        $cartItem = CartItem::where('cart_id', $cart->id)
                            ->where('product_id', $product->id)
                            ->first();
        if ($cartItem) {
            $cartItem->quantity += $request->quantity ?? 1;
            $cartItem->save();
        } else {
            CartItem::create([
                'cart_id'    => $cart->id,
                'product_id' => $product->id,
                'quantity'   => $request->quantity ?? 1,
                'base_price' => $product->retail_price_unit, 
            ]);
        }

        return redirect()->route('cart.index');
    }

    public function update(Request $request, $id)
    {
        $cartItem = CartItem::findOrFail($id);

        $newQty = (int) $request->quantity;
        if ($newQty <= 0) {
            $cartItem->delete(); // nếu số lượng <= 0 thì xóa khỏi giỏ
        } else {
            $cartItem->quantity = $newQty;
            $cartItem->save();
        }

        return redirect()->route('cart.index');
    }


    public function remove($id)
    {
        CartItem::findOrFail($id)->delete();
        return redirect()->route('cart.index');
    }
}
