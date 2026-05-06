<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\product;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $category = Category::all();
        $products = product::with('category')->get();
        return view('product', compact('products', 'category'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'product_name' => 'required |string|max:255',
            'category_id' => 'required|exists:categories,category_id',
            'product_price' => 'required|numeric',
            'product_stock' => 'required|numeric',
            'product_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($request->hasFile('product_image')) {
            $imagePath = $request->file('product_image')->store('products', 'public');
            $validatedData['product_image'] = $imagePath;
        }

        product::create($validatedData);
        return redirect()->route('products')->with('success', 'Product berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $product = product::findOrFail($id);

        $validatedData = $request->validate([
            'product_name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,category_id',
            'product_price' => 'required|numeric',
            'product_stock' => 'required|numeric',
            'product_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($request->hasFile('product_image')) {
            if ($product->product_image) {
                $existingImage = preg_replace('#^(?:/)?storage/#', '', $product->product_image);
                if (Storage::disk('public')->exists($existingImage)) {
                    Storage::disk('public')->delete($existingImage);
                }
            }
            $imagePath = $request->file('product_image')->store('products', 'public');
            $validatedData['product_image'] = $imagePath;
        }
        $product->update($validatedData);

        return redirect()->route('products')->with('success', 'Product berhasil diupdate.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $product = product::findOrFail($id);
        if ($product->product_image) {
            $storedImage = preg_replace('#^(?:/)?storage/#', '', $product->product_image);
            if (Storage::disk('public')->exists($storedImage)) {
                Storage::disk('public')->delete($storedImage);
            }
        }
        $product->delete();
        return redirect()->route('products')->with('success', 'Product berhasil dihapus.');
    }
}
