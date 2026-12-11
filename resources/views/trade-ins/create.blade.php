@extends('layouts.app')

@section('title', 'Record Trade-In | GameStop Stockroom')
@section('heading', 'Record Trade-In')

@section('content')

<div class="page-toolbar">
    <div>
        <h2>New Trade-In</h2>
        <p>Record a product received from a customer.</p>
    </div>
</div>

<div class="panel form-panel">

    <form action="{{ route('trade-ins.store') }}" method="POST">
        @csrf

        <div class="form-grid">

            <div class="form-group full-width">
                <label for="product_id">Product</label>
                <select name="product_id" id="product_id" required>
                    <option value="">Select a product</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}"
                            @selected(old('product_id') == $product->id)>
                            {{ $product->name }} — {{ $product->sku }}
                        </option>
                    @endforeach
                </select>
                @error('product_id') <span class="field-error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="quantity">Quantity Received</label>
                <input type="number" name="quantity" id="quantity"
                       min="1" value="{{ old('quantity', 1) }}" required>
                @error('quantity') <span class="field-error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="condition">Condition</label>
                <select name="condition" id="condition" required>
                    @foreach(['Like New', 'Good', 'Acceptable'] as $condition)
                        <option value="{{ $condition }}"
                            @selected(old('condition', 'Good') === $condition)>
                            {{ $condition }}
                        </option>
                    @endforeach
                </select>
                @error('condition') <span class="field-error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="credit_amount">Trade-In Credit ($)</label>
                <input type="number" name="credit_amount" id="credit_amount"
                       step="0.01" min="0"
                       value="{{ old('credit_amount') }}" required>
                @error('credit_amount') <span class="field-error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group full-width">
                <label for="notes">Additional Notes</label>
                <textarea name="notes" id="notes" rows="4"
                          placeholder="Optional product or transaction notes...">{{ old('notes') }}</textarea>
                @error('notes') <span class="field-error">{{ $message }}</span> @enderror
            </div>

        </div>

        <div class="form-actions">
            <a href="{{ route('trade-ins.index') }}" class="btn btn-secondary">
                Cancel
            </a>
            <button type="submit" class="btn btn-primary">
                Save Trade-In
            </button>
        </div>

    </form>
</div>

@endsection
