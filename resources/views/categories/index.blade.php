@extends('layouts.app')

@section('title', 'Category List')

@section('content')

<div class="page-container">

    <h2>Categories</h2>

    <a class="btn btn-secondary mb-3" href="{{ route('products.index') }}">
        ← Back
    </a>

    <a class="btn btn-primary mb-3 float-end" href="{{ route('categories.create') }}">
        + Add Category
</a>

    <ul class="list-group mt-3">
        @foreach($categories as $category)
    <li class="list-group-item">

        <span class="category-name">
            {{ $category->cat_name }}
        </span>

        <span class="category-color"
              style="background-color: {{ $category->cat_color }}; color: #fff;">
            {{ $category->cat_color }}
        </span>

        {{-- ACTIONS --}}
        <div style="display:flex; gap:10px; align-items:center;">

            <!-- EDIT -->
            <a href="{{ route('categories.edit', $category->id) }}"
               class="action-link">
                Edit
            </a>

            <!-- DELETE -->
            <form action="{{ route('categories.destroy', $category->id) }}"
                  method="POST"
                  onsubmit="return confirm('Are you sure you want to delete this category?')">
                @csrf
                @method('DELETE')

                <button type="submit"
                        class="action-link delete">
                    Delete
                </button>
            </form>

        </div>

    </li>
@endforeach
    </ul>

</div>

@endsection