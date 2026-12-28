@extends('layouts.admin')

@section('title', 'Manage Meals')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Restaurant Meals</h1>
        <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary btn-sm">Manage Categories</a>
    </div>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white fw-semibold">Add New Meal</div>
        <div class="card-body">
            @if ($categories->isEmpty())
                <div class="alert alert-warning mb-0">
                    Please <a href="{{ route('categories.index') }}" class="alert-link">add at least one category</a> before creating meals.
                </div>
            @else
                <form action="{{ route('meals.store') }}" method="POST" class="row g-3 align-items-end">
                    @csrf
                    <div class="col-md-4">
                        <label for="category_id" class="form-label">Category</label>
                        <select
                            id="category_id"
                            name="category_id"
                            class="form-select @error('category_id') is-invalid @enderror"
                            required
                        >
                            <option value="">-- Select Category --</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="name" class="form-label">Meal Name</label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name') }}"
                            placeholder="e.g. Grilled Chicken"
                            required
                        >
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-2">
                        <label for="price" class="form-label">Price ($)</label>
                        <input
                            type="number"
                            step="0.01"
                            min="0"
                            id="price"
                            name="price"
                            class="form-control @error('price') is-invalid @enderror"
                            value="{{ old('price') }}"
                            placeholder="0.00"
                            required
                        >
                        @error('price')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-2">
                        <button type="submit" class="btn btn-success w-100">Add Meal</button>
                    </div>
                </form>
            @endif
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white fw-semibold">All Meals</div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 80px;">#</th>
                            <th>Meal Name</th>
                            <th>Category</th>
                            <th style="width: 140px;">Price</th>
                            <th style="width: 140px;" class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($meals as $meal)
                            <tr>
                                <td>{{ $meal->id }}</td>
                                <td class="fw-medium">{{ $meal->name }}</td>
                                <td>
                                    <span class="badge bg-info text-dark">{{ $meal->category->name }}</span>
                                </td>
                                <td>${{ number_format($meal->price, 2) }}</td>
                                <td class="text-end">
                                    <form
                                        action="{{ route('meals.destroy', $meal) }}"
                                        method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Are you sure you want to delete this meal?');"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    No meals found. Add your first meal above.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
