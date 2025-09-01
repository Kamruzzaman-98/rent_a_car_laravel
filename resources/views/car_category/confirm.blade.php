@extends('layouts.app')

@section('content')
    <h2>Confirm Deletion</h2>

    <p>Are you sure you want to delete the category <strong>{{ $carCategory->name }}</strong>?</p>

    <form action="{{ route('car-categories.destroy', $carCategory->id) }}" method="POST">
        @csrf
        @method('DELETE')

        <button type="submit" onclick="return confirm('Are you sure you want to delete this car category?')">Yes, Delete</button>
        <a href="{{ route('car-categories.index') }}">Cancel</a>
    </form>
@endsection
