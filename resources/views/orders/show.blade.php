@extends('layouts.app')

@section('title', 'Order ' . $order->reference_number)

@section('content')
    <h2>Order Status</h2>

    <p><strong>Reference number:</strong> {{ $order->reference_number }}</p>
    <p><strong>Status:</strong> {{ $order->status }}</p>
    <p><strong>Name:</strong> {{ $order->customer_name }}</p>
    <p><strong>Contact number:</strong> {{ $order->contact_number }}</p>
    <p><strong>Pickup time:</strong> {{ $order->pickup_time->format('M d, Y h:i A') }}</p>

    <table border="1" cellpadding="6">
        <thead>
            <tr>
                <th>Ulam</th>
                <th>Category</th>
                <th>Servings</th>
                <th>Unit price</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($order->items as $item)
                <tr>
                    <td>{{ $item->ulam->name }}</td>
                    <td>{{ $item->ulam->category->name }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>PHP {{ number_format($item->unit_price, 2) }}</td>
                    <td>PHP {{ number_format($item->quantity * $item->unit_price, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p>
        <strong>Total:</strong>
        PHP {{ number_format(
            $order->items->sum(fn ($i) => $i->quantity * $i->unit_price), 2) }}
    </p>

    <p><a href="{{ route('orders.create') }}">Place another order</a></p>
@endsection
