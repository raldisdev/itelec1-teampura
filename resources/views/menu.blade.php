@extends('layouts.app')
@section('title', 'Menu')
@section('content')
    <h2>Today's Menu</h2>

    <form method="GET" action="{{ route('menu') }}" class="filters">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search ulam (e.g. adobo)">
        <select name="category">
            <option value="">All categories</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        <button type="submit">Filter</button>
        <a href="{{ route('menu') }}">Clear</a>
    </form>

    @if ($errors->any())
        <div class="errors">Please check your search or category.</div>
    @endif

    <div class="grid">
        @forelse ($ulams as $ulam)
            <div class="card">
                <h3>{{ $ulam->name }}</h3>
                <p><small>{{ $ulam->category->name }}</small></p>
                <p>{{ $ulam->description }}</p>
                <p class="price">₱{{ number_format($ulam->price, 2) }}</p>
                @if ($ulam->servings_left > 0 && $ulam->is_available)
                    <p>{{ $ulam->servings_left }} servings left</p>
                @else
                    <p class="sold-out">Sold out</p>
                @endif
            </div>
        @empty
            <p>No ulam matched your search.</p>
        @endforelse
    </div>
@endsection
