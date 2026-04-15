@extends('layouts.app')

@section('title', 'Edit Product')

@section('page-title', 'Edit Product')

@section('content')

<div class="form-container">

    <form method="POST" action="{{ route('products.update', $product->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <input class="form-control"
                   type="text"
                   name="name"
                   value="{{ old('name', $product->name) }}"
                   placeholder="Product Name">

            @error('name')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <input class="form-control"
                   type="text"
                   name="price"
                   value="{{ old('price', $product->price) }}"
                   placeholder="Price">

            @error('price')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <select class="form-select" name="category_id">
                <option value="">Select Category</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                        {{ $category->cat_name }}
                    </option>
                @endforeach
            </select>

            @error('category_id')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <button class="btn btn-primary w-100 mt-2">
            Update Product
        </button>

    </form>

</div>

@endsection