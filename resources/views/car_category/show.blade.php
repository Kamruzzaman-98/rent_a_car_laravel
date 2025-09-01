@extends('layouts.master')

@section('page')
<div class="container">
    <div class="card shadow text-dark">
        <div class="card-header" style="background-color: #27548A;">
            <h4 class="mb-0" style="color: white;">Car Category Details</h4>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" style="color: #000000;">
                    <tbody>
                        <tr>
                            <th style="width: 30%;">Category ID</th>
                            <td>{{ $carCategory->id }}</td>
                        </tr>
                        <tr>
                            <th>Category Name</th>
                            <td>{{ $carCategory->name }}</td>
                        </tr>
                        <tr>
                            <th>Description</th>
                            <td>{{ $carCategory->description }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <a href="{{ route('car-categories.index') }}" class="btn" style="background-color: #27548A; color: white;">Back to List</a>
        </div>
    </div>
</div>
@endsection
