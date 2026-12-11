<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::latest()->paginate(10);

        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'sku' => ['required', 'string', 'max:100', 'unique:products,sku'],
            'category' => ['required', Rule::in([
                'Video Game', 'Console', 'Accessory', 'Collectible'
            ])],
            'platform' => ['nullable', 'string', 'max:100'],
            'condition' => ['required', Rule::in([
                'New', 'Like New', 'Good', 'Acceptable'
            ])],
            'price' => ['required', 'numeric', 'min:0'],
            'quantity' => ['required', 'integer', 'min:0'],
            'minimum_stock' => ['required', 'integer', 'min:0'],
            'is_preowned' => ['nullable', 'boolean'],
        ]);

        $validated['is_preowned'] = $request->boolean('is_preowned');

        Product::create($validated);

        return redirect()->route('products.index')
            ->with('success', 'Product added successfully.');
    }

    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'sku' => [
                'required',
                'string',
                'max:100',
                Rule::unique('products', 'sku')->ignore($product->id),
            ],
            'category' => ['required', Rule::in([
                'Video Game', 'Console', 'Accessory', 'Collectible'
            ])],
            'platform' => ['nullable', 'string', 'max:100'],
            'condition' => ['required', Rule::in([
                'New', 'Like New', 'Good', 'Acceptable'
            ])],
            'price' => ['required', 'numeric', 'min:0'],
            'quantity' => ['required', 'integer', 'min:0'],
            'minimum_stock' => ['required', 'integer', 'min:0'],
            'is_preowned' => ['nullable', 'boolean'],
        ]);

        $validated['is_preowned'] = $request->boolean('is_preowned');

        $product->update($validated);

        return redirect()->route('products.index')
            ->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        if ($product->tradeIns()->exists()) {
            return back()->with(
                'error',
                'This product cannot be deleted because it has trade-in records.'
            );
        }

        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Product deleted successfully.');
    }
}
