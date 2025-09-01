@extends('layouts.app')

@section('content')
    <h2>Confirm Delete</h2>

    <p>Are you sure you want to delete this customer?</p>

    <form action="{{ route('customers.destroy', $customer->id) }}" method="POST">
        @csrf @method('DELETE')
        <button type="submit">Yes, Delete</button>
        <a href="{{ route('customers.index') }}">Cancel</a>
    </form>
@endsection
