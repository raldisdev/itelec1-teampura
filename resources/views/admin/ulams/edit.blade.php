@extends('layouts.app')
@section('title', 'Edit ulam')
@section('content')
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <h2>Edit Ulam</h2>

    @if ($errors->any())
        <div class="errors">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.ulams.update', $ulam) }}">
        @csrf
        @method('PUT')
        @include('admin.ulams._fields')
        <p>
            <button type="submit">Update ulam</button>
            <a href="{{ route('admin.ulams.index') }}">Cancel</a>
        </p>
    </form>
@endsection
