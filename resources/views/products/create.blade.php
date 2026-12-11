@extends('layouts.app')

@section('title', 'Add Product | GameStop Stockroom')
@section('heading', 'Add Product')

@section('content')

<div class="page-toolbar">
    <div>
        <h2>New Product</h2>
        <p>Add a product to your stockroom inventory.</p>
    </div>
</div>

<div class="panel form-panel">
    <form action="{{ route('products.store') }}" method="POST">
        @csrf
        @include('products._form')
    </form>
</div>

@endsection
