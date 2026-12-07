@extends('layouts.app')

@section('title', 'Place an Order')

@section('content')
    <h2>Place a Pickup Order</h2>

    @if (session('last_order_reference'))
        <p>
            Your last order:
            <a href="{{ route('orders.show',
                    ['order' => session('last_order_reference')]) }}">
                {{ session('last_order_reference') }}
            </a>
        </p>
    @endif

    @if ($errors->any())
        <div class="errors">
            <p>Please fix the following:</p>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('orders.store') }}">
        @csrf

        <p>
            <label for="customer_name">Your name</label><br>
            <input type="text" id="customer_name" name="customer_name"
                   value="{{ old('customer_name') }}">
        </p>

        <p>
            <label for="contact_number">Contact number</label><br>
            <input type="text" id="contact_number" name="contact_number"
                   value="{{ old('contact_number') }}">
        </p>

        <p>
            <label for="pickup_time">Pickup time</label><br>
            <input type="datetime-local" id="pickup_time" name="pickup_time"
                   value="{{ old('pickup_time') }}">
        </p>

        <p>
            <label for="ulam_id">Ulam</label><br>
            <select id="ulam_id" name="ulam_id">
                <option value="">-- choose an ulam --</option>
                @foreach ($ulams as $ulam)
                    <option value="{{ $ulam->id }}" @selected(old('ulam_id') == $ulam->id)>
                        {{ $ulam->name }}
                        - PHP {{ number_format($ulam->price, 2) }}
                        ({{ $ulam->servings_left }} left)
                    </option>
                @endforeach
            </select>
        </p>

        <p>
            <label for="quantity">Servings</label><br>
            <input type="number" id="quantity" name="quantity"
                   value="{{ old('quantity', 1) }}">
        </p>

        <button type="submit">Place order</button>
    </form>
@endsection
