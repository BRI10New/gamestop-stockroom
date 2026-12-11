@extends('layouts.app')

@section('title', 'Inventory | GameStop Stockroom')
@section('heading', 'Inventory Management')

@section('content')

<div class="page-toolbar">
    <div>
        <h2>Product Inventory</h2>
        <p>Manage your products, stock levels and pricing.</p>
    </div>

    <a href="{{ route('products.create') }}" class="btn btn-primary">
        + Add Product
    </a>
</div>

<div class="panel">
    <div class="panel-header">
        <div>
            <h3>All Products</h3>
            <p>{{ $products->total() }} registered products</p>
        </div>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Product</th>
                    <th>SKU</th>
                    <th>Category</th>
                    <th>Condition</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td>
                            <strong>{{ $product->name }}</strong>
                            <small>{{ $product->platform ?? 'No platform' }}</small>
                        </td>
                        <td>{{ $product->sku }}</td>
                        <td>{{ $product->category }}</td>
                        <td>{{ $product->condition }}</td>
                        <td>${{ number_format($product->price, 2) }}</td>
                        <td>{{ $product->quantity }}</td>
                        <td>
                            @if($product->isLowStock())
                                <span class="badge warning">Low Stock</span>
                            @else
                                <span class="badge good">In Stock</span>
                            @endif
                        </td>
                        <td>
                            <div class="table-actions">
                                <a href="{{ route('products.show', $product) }}">View</a>
                                <a href="{{ route('products.edit', $product) }}">Edit</a>

                                <form action="{{ route('products.destroy', $product) }}"
                                      method="POST"
                                      onsubmit="return confirm('Delete this product?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="delete-link">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="empty-table">
                            No products found. Add your first product to get started.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $products->links() }}
    </div>
</div>

@endsection
