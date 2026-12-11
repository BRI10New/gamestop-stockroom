<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\TradeIn;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();

        $totalInventory = Product::sum('quantity');

        $lowStockProducts = Product::whereColumn(
            'quantity',
            '<=',
            'minimum_stock'
        )->get();

        $totalTradeIns = TradeIn::count();

        $recentTradeIns = TradeIn::with('product')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalProducts',
            'totalInventory',
            'lowStockProducts',
            'totalTradeIns',
            'recentTradeIns'
        ));
    }
}

