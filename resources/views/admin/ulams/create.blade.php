@extends('layouts.app')
@section('title', 'Add ulam')
@section('content')
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <h2>Add New Ulam</h2>

    @if ($errors->any())
        <div class="errors">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.ulams.store') }}">
        @csrf
        @include('admin.ulams._fields')
        <p>
            <button type="submit">Save ulam</button>
            <a href="{{ route('admin.ulams.index') }}">Cancel</a>
        </p>
    </form>
@endsection
