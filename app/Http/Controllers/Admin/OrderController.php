<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    // The statuses an order can move through.
    public const STATUSES = ['Pending', 'Ready', 'Completed'];

    // LIST: all orders with their items and a status dropdown.
    public function index()
    {
        $orders = Order::with('items.ulam')->latest()->get();

        return view('admin.orders.index', [
            'orders'   => $orders,
            'statuses' => self::STATUSES,
        ]);
    }

    // UPDATE STATUS: only the three allowed values are accepted.
    public function updateStatus(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(self::STATUSES)],
        ]);

        $order->update(['status' => $data['status']]);

        return redirect()->route('admin.orders.index')
            ->with('success', "Order {$order->reference_number} is now {$data['status']}.");
    }
}
