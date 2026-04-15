@extends('layouts.app')

@section('title', 'Add Product')

@section('page-title', 'Add Product')

@section('content')

<div class="form-container">

    <a class="btn btn-secondary mb-3" href="{{ route('products.index') }}">
        ← Back
    </a>

    <h2>Add Product</h2>

    <form method="POST" action="{{ route('products.store') }}">
        @csrf

        <div class="mb-3">
            <input class="form-control"
                   type="text"
                   name="name"
                   placeholder="Product Name"
                   value="{{ old('name') }}">

            @error('name')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <input class="form-control"
                   type="text"
                   name="price"
                   placeholder="Price"
                   value="{{ old('price') }}">

            @error('price')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <select class="form-select" name="category_id">
                <option value="">Select Category</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ old('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->cat_name }}
                    </option>
                @endforeach
            </select>

            @error('category_id')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <button class="btn btn-primary w-100 mt-2" type="submit">
            Save Product
        </button>
    </form>

</div>

@endsection