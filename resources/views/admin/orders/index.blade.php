@extends('layouts.app')
@section('title', 'Admin: Orders')
@section('content')
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <h2>Admin: Manage Orders</h2>

    <p class="admin-links">
        <a href="{{ route('admin.ulams.index') }}">Manage ulam</a>
    </p>

    @if ($errors->any())
        <div class="errors">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Reference</th>
                    <th>Customer</th>
                    <th>Pickup time</th>
                    <th>Items</th>
                    <th>Status</th>
                    <th>Change status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                    <tr>
                        <td>
                            <a href="{{ url('/orders/' . $order->reference_number) }}">{{ $order->reference_number }}</a>
                        </td>
                        <td>{{ $order->customer_name }}</td>
                        <td>{{ $order->pickup_time->format('M d, Y g:i A') }}</td>
                        <td>
                            @foreach ($order->items as $item)
                                {{ $item->ulam->name ?? 'Unknown ulam' }} x {{ $item->quantity }}<br>
                            @endforeach
                        </td>
                        <td>
                            <span class="badge badge-{{ strtolower($order->status) }}">{{ $order->status }}</span>
                        </td>
                        <td>
                            <form method="POST" action="{{ route('admin.orders.status', ['order' => $order->id]) }}">
                                @csrf
                                @method('PATCH')
                                <select name="status">
                                    @foreach ($statuses as $status)
                                        <option value="{{ $status }}" @selected($order->status === $status)>{{ $status }}</option>
                                    @endforeach
                                </select>
                                <button type="submit">Update</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">No orders yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
