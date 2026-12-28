@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Dashboard</h1>
        <a href="{{ route('home') }}" class="btn btn-outline-primary btn-sm">View Public Menu</a>
    </div>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h5 class="card-title text-muted">Food Categories</h5>
                    <p class="display-5 fw-bold mb-3">{{ $categoriesCount }}</p>
                    <a href="{{ route('categories.index') }}" class="btn btn-primary">Manage Categories</a>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h5 class="card-title text-muted">Available Meals</h5>
                    <p class="display-5 fw-bold mb-3">{{ $mealsCount }}</p>
                    <a href="{{ route('meals.index') }}" class="btn btn-success">Manage Meals</a>
                </div>
            </div>
        </div>
    </div>
@endsection
