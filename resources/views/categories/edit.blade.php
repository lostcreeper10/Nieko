@extends('layouts.app')

@section('title', 'Edit Category')

@section('page-title', 'Edit Category')

@section('content')

<div class="form-container">

    <form action="{{ route('categories.update', $category->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <input type="text"
                   name="cat_name"
                   class="form-control"
                   value="{{ old('cat_name', $category->cat_name) }}"
                   placeholder="Category Name">

            @error('cat_name')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <select class="form-control" name="cat_color">
                <option value="">-- Select Color --</option>
                <optgroup label="Reds">
                    <option value="red" {{ $category->cat_color == 'red' ? 'selected' : '' }}>Red</option>
                    <option value="darkred" {{ $category->cat_color == 'darkred' ? 'selected' : '' }}>Dark Red</option>
                    <option value="lightred" {{ $category->cat_color == 'lightred' ? 'selected' : '' }}>Light Red</option>
                    <option value="crimson" {{ $category->cat_color == 'crimson' ? 'selected' : '' }}>Crimson</option>
                    <option value="firebrick" {{ $category->cat_color == 'firebrick' ? 'selected' : '' }}>Firebrick</option>
                    <option value="maroon" {{ $category->cat_color == 'maroon' ? 'selected' : '' }}>Maroon</option>
                    <option value="coral" {{ $category->cat_color == 'coral' ? 'selected' : '' }}>Coral</option>
                    <option value="tomato" {{ $category->cat_color == 'tomato' ? 'selected' : '' }}>Tomato</option>
                    <option value="salmon" {{ $category->cat_color == 'salmon' ? 'selected' : '' }}>Salmon</option>
                    <option value="pink" {{ $category->cat_color == 'pink' ? 'selected' : '' }}>Pink</option>
                </optgroup>
                <optgroup label="Blues">
                    <option value="blue" {{ $category->cat_color == 'blue' ? 'selected' : '' }}>Blue</option>
                    <option value="darkblue" {{ $category->cat_color == 'darkblue' ? 'selected' : '' }}>Dark Blue</option>
                    <option value="lightblue" {{ $category->cat_color == 'lightblue' ? 'selected' : '' }}>Light Blue</option>
                    <option value="skyblue" {{ $category->cat_color == 'skyblue' ? 'selected' : '' }}>Sky Blue</option>
                    <option value="navy" {{ $category->cat_color == 'navy' ? 'selected' : '' }}>Navy</option>
                    <option value="royalblue" {{ $category->cat_color == 'royalblue' ? 'selected' : '' }}>Royal Blue</option>
                    <option value="steelblue" {{ $category->cat_color == 'steelblue' ? 'selected' : '' }}>Steel Blue</option>
                    <option value="cyan" {{ $category->cat_color == 'cyan' ? 'selected' : '' }}>Cyan</option>
                    <option value="turquoise" {{ $category->cat_color == 'turquoise' ? 'selected' : '' }}>Turquoise</option>
                </optgroup>
                <optgroup label="Greens">
                    <option value="green" {{ $category->cat_color == 'green' ? 'selected' : '' }}>Green</option>
                    <option value="darkgreen" {{ $category->cat_color == 'darkgreen' ? 'selected' : '' }}>Dark Green</option>
                    <option value="lightgreen" {{ $category->cat_color == 'lightgreen' ? 'selected' : '' }}>Light Green</option>
                    <option value="lime" {{ $category->cat_color == 'lime' ? 'selected' : '' }}>Lime</option>
                    <option value="forestgreen" {{ $category->cat_color == 'forestgreen' ? 'selected' : '' }}>Forest Green</option>
                    <option value="seagreen" {{ $category->cat_color == 'seagreen' ? 'selected' : '' }}>Sea Green</option>
                    <option value="olive" {{ $category->cat_color == 'olive' ? 'selected' : '' }}>Olive</option>
                    <option value="mint" {{ $category->cat_color == 'mint' ? 'selected' : '' }}>Mint</option>
                </optgroup>
                <optgroup label="Yellows">
                    <option value="yellow" {{ $category->cat_color == 'yellow' ? 'selected' : '' }}>Yellow</option>
                    <option value="gold" {{ $category->cat_color == 'gold' ? 'selected' : '' }}>Gold</option>
                    <option value="lightyellow" {{ $category->cat_color == 'lightyellow' ? 'selected' : '' }}>Light Yellow</option>
                    <option value="khaki" {{ $category->cat_color == 'khaki' ? 'selected' : '' }}>Khaki</option>
                    <option value="amber" {{ $category->cat_color == 'amber' ? 'selected' : '' }}>Amber</option>
                </optgroup>
                <optgroup label="Oranges">
                    <option value="orange" {{ $category->cat_color == 'orange' ? 'selected' : '' }}>Orange</option>
                    <option value="darkorange" {{ $category->cat_color == 'darkorange' ? 'selected' : '' }}>Dark Orange</option>
                    <option value="orangered" {{ $category->cat_color == 'orangered' ? 'selected' : '' }}>Orange Red</option>
                    <option value="peach" {{ $category->cat_color == 'peach' ? 'selected' : '' }}>Peach</option>
                </optgroup>
                <optgroup label="Purples">
                    <option value="purple" {{ $category->cat_color == 'purple' ? 'selected' : '' }}>Purple</option>
                    <option value="violet" {{ $category->cat_color == 'violet' ? 'selected' : '' }}>Violet</option>
                    <option value="indigo" {{ $category->cat_color == 'indigo' ? 'selected' : '' }}>Indigo</option>
                    <option value="lavender" {{ $category->cat_color == 'lavender' ? 'selected' : '' }}>Lavender</option>
                    <option value="plum" {{ $category->cat_color == 'plum' ? 'selected' : '' }}>Plum</option>
                </optgroup>
                <optgroup label="Neutrals">
                    <option value="black" {{ $category->cat_color == 'black' ? 'selected' : '' }}>Black</option>
                    <option value="white" {{ $category->cat_color == 'white' ? 'selected' : '' }}>White</option>
                    <option value="gray" {{ $category->cat_color == 'gray' ? 'selected' : '' }}>Gray</option>
                    <option value="darkgray" {{ $category->cat_color == 'darkgray' ? 'selected' : '' }}>Dark Gray</option>
                    <option value="lightgray" {{ $category->cat_color == 'lightgray' ? 'selected' : '' }}>Light Gray</option>
                    <option value="silver" {{ $category->cat_color == 'silver' ? 'selected' : '' }}>Silver</option>
                </optgroup>
            </select>

            @error('cat_color')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <button class="btn btn-primary">Update Category</button>

        <a href="{{ route('categories.index') }}" class="btn btn-secondary ms-2">Cancel</a>

    </form>

</div>

@endsection