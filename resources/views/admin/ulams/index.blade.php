@extends('layouts.app')
@section('title', 'Admin: Ulam')
@section('content')
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <h2>Admin: Manage Ulam</h2>

    <p class="admin-links">
        <a href="{{ route('admin.ulams.create') }}">+ Add new ulam</a> |
        <a href="{{ route('admin.orders.index') }}">Manage orders</a> |
        <a href="{{ url('/api/catalog') }}">JSON catalog</a>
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
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Servings left</th>
                    <th>Available</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($ulams as $ulam)
                    <tr>
                        <td>{{ $ulam->name }}</td>
                        <td>{{ $ulam->category->name }}</td>
                        <td>₱{{ number_format($ulam->price, 2) }}</td>
                        <td>{{ $ulam->servings_left }}</td>
                        <td>{{ $ulam->is_available ? 'Yes' : 'No' }}</td>
                        <td class="actions">
                            <a href="{{ route('admin.ulams.edit', $ulam) }}">Edit</a>
                            <form method="POST" action="{{ route('admin.ulams.destroy', $ulam) }}"
                                  onsubmit="return confirm('Delete this ulam? This cannot be undone.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">No ulam yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
