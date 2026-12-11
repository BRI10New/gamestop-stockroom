@extends('layouts.app')

@section('title', 'Edit Product | GameStop Stockroom')
@section('heading', 'Edit Product')

@section('content')

<div class="page-toolbar">
    <div>
        <h2>Update Product</h2>
        <p>Editing: {{ $product->name }}</p>
    </div>
</div>

<div class="panel form-panel">
    <form action="{{ route('products.update', $product) }}" method="POST">
        @csrf
        @method('PUT')
        @include('products._form')
    </form>
</div>

@endsection
