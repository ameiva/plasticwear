<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Str;

class CartController extends Controller
{
    // Add item to server-side session cart (called by hidden form in product view)
    public function add(Request $request)
    {
        $request->validate([
            'id'    => 'required',
            'name'  => 'required',
            'price' => 'required|numeric',
            'image' => 'nullable|string'
        ]);

        $cart = session()->get('cart', []);

        $cart[] = [
            'id'    => (string) Str::uuid(),
            'prod_id' => $request->id,
            'name'  => $request->name,
            'price' => $request->price,
            'image' => $request->image
        ];

        session(['cart' => $cart]);

        // TIDAK KIRIM FLASH MESSAGE
        return back();
    }

    // Remove item from session cart
    public function remove($id)
    {
        $cart = session()->get('cart', []);
        $cart = array_filter($cart, function ($item) use ($id) {
            return $item['id'] !== $id;
        });
        session(['cart' => array_values($cart)]);
        
        // TIDAK KIRIM FLASH MESSAGE
        return back();
    }

    // Show product view but with showCart = true (cart sidebar visible)
    public function index()
    {
        $products = Product::latest()->get();
        return view('plasticwear.product', [
            'cart' => session('cart', []),
            'showCart' => true,
            'products' => $products
        ]);
    }

    // Product page normal (no sidebar open)
    public function productPage()
    {
        $products = Product::latest()->get();
        return view('plasticwear.product', [
            'cart' => session('cart', []),
            'showCart' => false,
            'products' => $products
        ]);
    }

    // Checkout (clear server cart)
    public function checkout()
    {
        session()->forget('cart');
        
        // TIDAK KIRIM FLASH MESSAGE
        return back();
    }
}