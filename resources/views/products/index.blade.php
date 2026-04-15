@extends('layouts.app')

@section('title', 'Products List')

@section('content')

<div class="page-container">
    <div class="header-section">
        <h2 class="page-title">Products</h2>
        <a class="btn-primary" href="{{ route('products.create') }}">
            + Add Product
</a>
    </div>

    <div class="table-card">
        <table class="table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Category</th>
                    <th class="actions">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($products as $product)
                <tr>
                    <td class="product-name">{{ $product->name }}</td>
                    <td>₱ {{ number_format($product->price, 2) }}</td>
                    <td>
                        <span class="category-badge"
                              style="background-color: {{ $product->category->cat_color ?? '#6b7280' }}">
                            {{ $product->category->cat_name }}
                        </span>
                    </td>
                    <td class="actions">
                        <a class="action-link" href="{{ route('products.edit', $product->id) }}">
                            Edit
                        </a>

                        <form action="{{ route('products.destroy', $product->id) }}" 
                              method="POST" 
                              style="display:inline;"
                              onsubmit="return confirm('Remove this product?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="action-link delete">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection