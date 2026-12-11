@extends('layouts.app')

@section('title', 'Dashboard | GameStop Stockroom')
@section('heading', 'Dashboard')

@section('content')

<div class="welcome-section">
    <div>
        <h2>Welcome to Stockroom</h2>
        <p>Here's what's happening with your inventory today.</p>
    </div>
    <span class="date-label">{{ now()->format('F d, Y') }}</span>
</div>

<div class="stats-grid">

    <div class="stat-card">
        <div class="stat-icon red">▣</div>
        <p>Total Products</p>
        <h2>{{ $totalProducts }}</h2>
        <span>Registered products</span>
    </div>

    <div class="stat-card">
        <div class="stat-icon blue">▤</div>
        <p>Units in Stock</p>
        <h2>{{ number_format($totalInventory) }}</h2>
        <span>Total inventory quantity</span>
    </div>

    <div class="stat-card">
        <div class="stat-icon orange">!</div>
        <p>Low Stock</p>
        <h2>{{ $lowStockProducts->count() }}</h2>
        <span>Products need attention</span>
    </div>

    <div class="stat-card">
        <div class="stat-icon green">⇄</div>
        <p>Trade-Ins</p>
        <h2>{{ $totalTradeIns }}</h2>
        <span>Recorded transactions</span>
    </div>

</div>

<div class="dashboard-grid">

    <div class="panel">
        <div class="panel-header">
            <div>
                <h3>Recent Trade-Ins</h3>
                <p>Latest inventory acquisitions</p>
            </div>
            <a href="{{ route('trade-ins.index') }}" class="text-link">
                View all →
            </a>
        </div>

        @forelse($recentTradeIns as $tradeIn)
            <div class="activity-item">
                <div class="activity-icon">⇄</div>
                <div class="activity-details">
                    <strong>{{ $tradeIn->product->name }}</strong>
                    <span>
                        {{ $tradeIn->quantity }} unit(s) ·
                        {{ $tradeIn->condition }}
                    </span>
                </div>
                <div class="activity-price">
                    ${{ number_format($tradeIn->credit_amount, 2) }}
                </div>
            </div>
        @empty
            <div class="empty-state">
                <p>No trade-ins recorded yet.</p>
            </div>
        @endforelse
    </div>

    <div class="panel">
        <div class="panel-header">
            <div>
                <h3>Stock Alerts</h3>
                <p>Products at or below minimum stock</p>
            </div>
        </div>

        @forelse($lowStockProducts as $product)
            <div class="stock-item">
                <div>
                    <strong>{{ $product->name }}</strong>
                    <span>{{ $product->sku }}</span>
                </div>
                <span class="stock-warning">
                    {{ $product->quantity }} left
                </span>
            </div>
        @empty
            <div class="empty-state">
                <p>All products are sufficiently stocked.</p>
            </div>
        @endforelse
    </div>

</div>

<div class="quick-actions">
    <h3>Quick Actions</h3>
    <div class="action-buttons">
        <a href="{{ route('products.create') }}" class="btn btn-primary">
            + Add Product
        </a>
        <a href="{{ route('trade-ins.create') }}" class="btn btn-secondary">
            + Record Trade-In
        </a>
        <a href="{{ route('products.index') }}" class="btn btn-secondary">
            View Inventory
        </a>
    </div>
</div>

@endsection
