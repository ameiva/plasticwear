<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // 1) List products for admin table
    public function index()
    {
        $products = Product::latest()->get();
        return view('plasticwear.admin.products.index', compact('products'));
    }

    // 2) Show create form
    public function create()
    {
        return view('plasticwear.admin.products.create');
    }

    // 3) Store new product
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'image'       => 'required|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        $imagePath = $request->file('image')->store('products', 'public');

        Product::create([
            'name'        => $request->name,
            'description' => $request->description,
            'price'       => $request->price,
            'image'       => $imagePath,
            'is_default'  => false // Produk baru bukan default
        ]);

        return redirect()->route('plasticwear.admin.products.index')
                         ->with('success', 'Produk berhasil ditambahkan!');
    }

    // 4) Edit form
    public function edit(Product $product)
    {
        return view('plasticwear.admin.products.edit', compact('product'));
    }

    // 5) Update product (bisa edit semua termasuk default)
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        $updateData = [
            'name'        => $request->name,
            'description' => $request->description,
            'price'       => $request->price,
        ];

        if ($request->hasFile('image')) {
            // Jangan hapus gambar default
            if ($product->image && !$product->is_default && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }
            $newPath = $request->file('image')->store('products', 'public');
            $updateData['image'] = $newPath;
        }

        $product->update($updateData);

        return redirect()->route('plasticwear.admin.products.index')
                         ->with('success', 'Produk berhasil diperbarui!');
    }

    // 6) Delete product
    public function destroy(Product $product)
    {
        // Jangan hapus produk default (optional, bisa dihapus juga jika ingin)
        // if ($product->is_default) {
        //     return back()->with('error', 'Tidak bisa menghapus produk default!');
        // }
        
        // Hapus gambar hanya jika bukan default
        if ($product->image && !$product->is_default && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }
        
        $product->delete();

        return back()->with('success', 'Produk berhasil dihapus!');
    }

    // 7) Show products for user (public) - SELALU dari database
   public function showUserProducts()
{
    $products = Product::latest()->get();
    
    // DEBUG: Log data
    \Log::info('=== PRODUCT CONTROLLER DEBUG ===');
    \Log::info('Total products: ' . $products->count());
    foreach ($products as $product) {
        \Log::info("Product: {$product->name} | Price: {$product->price} | Image: {$product->image}");
    }
    
    return view('plasticwear.product', compact('products'));
}

    // 8) Reset to default products (optional: route untuk reset)
    public function resetToDefault()
    {
        // Hapus semua produk yang bukan default
        Product::where('is_default', false)->delete();
        
        // Jalankan seeder untuk menambahkan default products jika ada yang hilang
        $seeder = new \Database\Seeders\ProductsSeeder();
        $seeder->run();
        
        return redirect()->route('plasticwear.admin.products.index')
                         ->with('success', 'Produk berhasil direset ke default!');
    }
}