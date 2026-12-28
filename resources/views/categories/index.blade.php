@extends('layouts.admin')

@section('title', 'Manage Categories')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Food Categories</h1>
        <a href="{{ route('meals.index') }}" class="btn btn-outline-secondary btn-sm">Go to Meals</a>
    </div>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white fw-semibold">Add New Category</div>
        <div class="card-body">
            <form action="{{ route('categories.store') }}" method="POST" class="row g-3 align-items-end">
                @csrf
                <div class="col-md-9">
                    <label for="name" class="form-label">Category Name</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name') }}"
                        placeholder="e.g. Appetizers, Main Dishes, Desserts"
                        required
                    >
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100">Add Category</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white fw-semibold">All Categories</div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 80px;">#</th>
                            <th>Category Name</th>
                            <th style="width: 150px;">Meals Count</th>
                            <th style="width: 140px;" class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($categories as $category)
                            <tr>
                                <td>{{ $category->id }}</td>
                                <td class="fw-medium">{{ $category->name }}</td>
                                <td>
                                    <span class="badge bg-secondary">{{ $category->meals_count }}</span>
                                </td>
                                <td class="text-end">
                                    <form
                                        action="{{ route('categories.destroy', $category) }}"
                                        method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Are you sure you want to delete this category? All meals in this category will also be deleted.');"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    No categories found. Add your first category above.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
