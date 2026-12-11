<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\TradeIn;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class TradeInController extends Controller
{
    public function index()
    {
        $tradeIns = TradeIn::with('product')
            ->latest()
            ->paginate(10);

        return view('trade-ins.index', compact('tradeIns'));
    }

    public function create()
    {
        $products = Product::orderBy('name')->get();

        return view('trade-ins.create', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'condition' => ['required', Rule::in([
                'Like New', 'Good', 'Acceptable'
            ])],
            'credit_amount' => ['required', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($validated) {
            $product = Product::whereKey($validated['product_id'])
                ->lockForUpdate()
                ->firstOrFail();

            TradeIn::create($validated);

            $product->increment('quantity', $validated['quantity']);
        });

        return redirect()->route('trade-ins.index')
            ->with('success', 'Trade-in recorded and inventory updated.');
    }
}

