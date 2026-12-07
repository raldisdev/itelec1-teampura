@extends('layouts.app')
@section('title', 'Home')
@section('content')
    <h2>Welcome, ka-carinderia!</h2>
    <p>A family-run carinderia near campus. Reserve your ulam before it runs out at lunch.</p>
    <p><a href="{{ route('menu') }}">See today's menu</a></p>

    <h3>Popular today</h3>
    <div class="grid">
        @foreach ($featured as $ulam)
            <div class="card">
                <h3>{{ $ulam->name }}</h3>
                <p><small>{{ $ulam->category->name }}</small></p>
                <p class="price">₱{{ number_format($ulam->price, 2) }}</p>
                <p>{{ $ulam->servings_left }} servings left</p>
            </div>
        @endforeach
    </div>
@endsection
