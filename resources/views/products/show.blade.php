@extends('layouts.app')

@section('title', 'Product Details | GameStop Stockroom')
@section('heading', 'Product Details')

@section('content')

<div class="page-toolbar">
    <div>
        <h2>{{ $product->name }}</h2>
        <p>Product information and stock details.</p>
    </div>

    <a href="{{ route('products.edit', $product) }}" class="btn btn-primary">
        Edit Product
    </a>
</div>

<div class="panel details-panel">
    <div class="details-header">
        <div class="product-symbol">G</div>
        <div>
            <h2>{{ $product->name }}</h2>
            <span>{{ $product->sku }}</span>
        </div>
    </div>

    <div class="details-grid">
        <div><span>Category</span><strong>{{ $product->category }}</strong></div>
        <div><span>Platform</span><strong>{{ $product->platform ?? 'N/A' }}</strong></div>
        <div><span>Condition</span><strong>{{ $product->condition }}</strong></div>
        <div><span>Price</span><strong>${{ number_format($product->price, 2) }}</strong></div>
        <div><span>Quantity</span><strong>{{ $product->quantity }}</strong></div>
        <div><span>Minimum Stock</span><strong>{{ $product->minimum_stock }}</strong></div>
        <div><span>Product Type</span><strong>{{ $product->is_preowned ? 'Pre-owned' : 'New' }}</strong></div>
        <div>
            <span>Stock Status</span>
            <strong>{{ $product->isLowStock() ? 'Low Stock' : 'In Stock' }}</strong>
        </div>
    </div>

    <div class="form-actions">
        <a href="{{ route('products.index') }}" class="btn btn-secondary">
            Back to Inventory
        </a>
    </div>
</div>

@endsection
