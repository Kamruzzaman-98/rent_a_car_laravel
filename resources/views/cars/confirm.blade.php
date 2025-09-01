@extends('layouts.app')

@section('content')
    <h2>Confirm Delete</h2>

    <p>Are you sure you want to delete this car: <strong>{{ $car->name }}</strong>?</p>

    <form action="{{ route('cars.destroy', $car->id) }}" method="POST">
        @csrf
        @method('DELETE')
        <button type="submit">Yes, Delete</button>
        <a href="{{ route('cars.index') }}">Cancel</a>
    </form>
@endsection
