<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Ulam;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function create()
    {
        $ulams = Ulam::where('is_available', true)->orderBy('name')->get();

        return view('orders.create', ['ulams' => $ulams]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_name'  => ['required', 'string', 'max:100'],
            'contact_number' => ['required', 'string', 'max:20'],
            'pickup_time'    => ['required', 'date', 'after:now'],
            'ulam_id'        => ['required', 'exists:ulams,id'],
            'quantity'       => ['required', 'integer', 'min:1', 'max:100'],
        ]);

        $order = DB::transaction(function () use ($data) {
            // Lock this ulam row so two customers cannot take the same last serving.
            $ulam = Ulam::lockForUpdate()->findOrFail($data['ulam_id']);

            if (! $ulam->is_available || $ulam->servings_left < $data['quantity']) {
                throw ValidationException::withMessages([
                    'quantity' => "Not enough servings. Only {$ulam->servings_left} left.",
                ]);
            }

            $order = Order::create([
                'reference_number' => 'ORD-' . strtoupper(Str::random(6)),
                'customer_name'    => $data['customer_name'],
                'contact_number'   => $data['contact_number'],
                'pickup_time'      => $data['pickup_time'],
                'status'           => 'Pending',
            ]);

            $order->items()->create([
                'ulam_id'    => $ulam->id,
                'quantity'   => $data['quantity'],
                'unit_price' => $ulam->price,
            ]);

            $ulam->decrement('servings_left', $data['quantity']);

            return $order;
        });

        session(['last_order_reference' => $order->reference_number]);

        return redirect()
            ->route('orders.show', ['order' => $order->reference_number])
            ->with('success',
                "Order placed! Your reference number is {$order->reference_number}.");
    }

    public function show(Order $order)
    {
        $order->load('items.ulam.category');

        return view('orders.show', ['order' => $order]);
    }
}
