<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();
        // Check if admin to show management view or landing view
        if (auth()->user()->role === 'admin') {
            return view('admin.products', compact('products'));
        }
        return view('products.index', compact('products'));
    }

    public function show($id)
    {
        $product = Product::findOrFail($id);
        return view('products.show', compact('product'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'category' => 'required|string',
            'location' => 'required|string',
            'quantity' => 'required|integer|min:0',
            'total_quantity' => 'required|integer|min:1',
            'condition' => 'required|string',
            'status' => 'required|string',
        ]);

        Product::create($request->all());

        return redirect()->back()->with('success', 'Data inventaris berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string',
            'category' => 'required|string',
            'location' => 'required|string',
            'quantity' => 'required|integer|min:0',
            'total_quantity' => 'required|integer|min:1',
            'condition' => 'required|string',
        ]);

        $product = Product::findOrFail($id);
        $product->update($request->all());

        return redirect()->back()->with('success', 'Data inventaris berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->back()->with('success', 'Data inventaris berhasil dihapus.');
    }
}
