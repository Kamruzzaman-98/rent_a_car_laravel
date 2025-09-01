@extends('layouts.master')

@section('page')
<div class="container">
    <!-- Card for Car Categories Listing -->
    <div class="card shadow text-white">
        <div class="card-header" style="background-color: #27548A;">
            <h4 class="mb-0" style="color: white;">Car Categories</h4>
        </div>
        <div class="card-body">
            <!-- Action Button -->
            <div class="d-flex justify-content-between align-items-center mb-3">
                <a href="{{ route('car-categories.create') }}" class="btn" style="background-color: #27548A; color: white;">Add Category</a>
            </div>

            <!-- Car Categories Table -->
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle" style="color: #222831;">
                    <thead style="color: #000000;">
                        <tr>
                            <th>Category ID</th>
                            <th>Category</th>
                            <th>Description</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($carCategories as $cat)
                        <tr>
                            <td>{{ $cat->id }}</td>
                            <td>{{ $cat->name }}</td>
                            <td>{{ $cat->description }}</td>
                            <td>
                                <a href="{{ route('car-categories.show', $cat->id) }}" class="btn btn-sm" style="background-color: #27548A; color: white;">Show</a>
                                <a href="{{ route('car-categories.edit', $cat->id) }}" class="btn btn-sm btn-warning text-white">Edit</a>
                                <form action="{{ route('car-categories.destroy', $cat->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this category?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">No categories found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
