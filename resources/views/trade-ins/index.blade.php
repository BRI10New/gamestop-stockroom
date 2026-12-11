@extends('layouts.app')

@section('title', 'Trade-Ins | GameStop Stockroom')
@section('heading', 'Trade-In Management')

@section('content')

<div class="page-toolbar">
    <div>
        <h2>Trade-In History</h2>
        <p>Review products received through customer trade-ins.</p>
    </div>

    <a href="{{ route('trade-ins.create') }}" class="btn btn-primary">
        + Record Trade-In
    </a>
</div>

<div class="panel">
    <div class="panel-header">
        <div>
            <h3>All Transactions</h3>
            <p>{{ $tradeIns->total() }} recorded transactions</p>
        </div>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Transaction</th>
                    <th>Product</th>
                    <th>SKU</th>
                    <th>Quantity</th>
                    <th>Condition</th>
                    <th>Credit Amount</th>
                    <th>Date</th>
                </tr>
            </thead>

            <tbody>
                @forelse($tradeIns as $tradeIn)
                    <tr>
                        <td>#{{ $tradeIn->id }}</td>
                        <td><strong>{{ $tradeIn->product->name }}</strong></td>
                        <td>{{ $tradeIn->product->sku }}</td>
                        <td>{{ $tradeIn->quantity }}</td>
                        <td>{{ $tradeIn->condition }}</td>
                        <td>${{ number_format($tradeIn->credit_amount, 2) }}</td>
                        <td>{{ $tradeIn->created_at->format('M d, Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty-table">
                            No trade-in transactions have been recorded.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $tradeIns->links() }}
    </div>
</div>

@endsection
