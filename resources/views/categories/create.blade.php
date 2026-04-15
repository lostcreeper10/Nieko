
@extends('layouts.app')

@section('title', 'Add Category')

@section('page-title', 'Add Category')

@section('content')

<div class="form-container">

    <form method="POST" action="{{ route('categories.store') }}">
        @csrf

        <div class="mb-3">
            <input class="form-control"
                   type="text"
                   name="cat_name"
                   placeholder="Category Name"
                   value="{{ old('cat_name') }}">

            @error('cat_name')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <select class="form-control" name="cat_color">
                <option value="">-- Select Color --</option>
                <optgroup label="Reds">
                    <option value="red">Red</option>
                    <option value="darkred">Dark Red</option>
                    <option value="lightred">Light Red</option>
                    <option value="crimson">Crimson</option>
                    <option value="firebrick">Firebrick</option>
                    <option value="maroon">Maroon</option>
                    <option value="coral">Coral</option>
                    <option value="tomato">Tomato</option>
                    <option value="salmon">Salmon</option>
                    <option value="pink">Pink</option>
                </optgroup>
                <optgroup label="Blues">
                    <option value="blue">Blue</option>
                    <option value="darkblue">Dark Blue</option>
                    <option value="lightblue">Light Blue</option>
                    <option value="skyblue">Sky Blue</option>
                    <option value="navy">Navy</option>
                    <option value="royalblue">Royal Blue</option>
                    <option value="steelblue">Steel Blue</option>
                    <option value="cyan">Cyan</option>
                    <option value="turquoise">Turquoise</option>
                </optgroup>
                <optgroup label="Greens">
                    <option value="green">Green</option>
                    <option value="darkgreen">Dark Green</option>
                    <option value="lightgreen">Light Green</option>
                    <option value="lime">Lime</option>
                    <option value="forestgreen">Forest Green</option>
                    <option value="seagreen">Sea Green</option>
                    <option value="olive">Olive</option>
                    <option value="mint">Mint</option>
                </optgroup>
                <optgroup label="Yellows">
                    <option value="yellow">Yellow</option>
                    <option value="gold">Gold</option>
                    <option value="lightyellow">Light Yellow</option>
                    <option value="khaki">Khaki</option>
                    <option value="amber">Amber</option>
                </optgroup>
                <optgroup label="Oranges">
                    <option value="orange">Orange</option>
                    <option value="darkorange">Dark Orange</option>
                    <option value="orangered">Orange Red</option>
                    <option value="peach">Peach</option>
                </optgroup>
                <optgroup label="Purples">
                    <option value="purple">Purple</option>
                    <option value="violet">Violet</option>
                    <option value="indigo">Indigo</option>
                    <option value="lavender">Lavender</option>
                    <option value="plum">Plum</option>
                </optgroup>
                <optgroup label="Neutrals">
                    <option value="black">Black</option>
                    <option value="white">White</option>
                    <option value="gray">Gray</option>
                    <option value="darkgray">Dark Gray</option>
                    <option value="lightgray">Light Gray</option>
                    <option value="silver">Silver</option>
                </optgroup>
            </select>

            @error('cat_color')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <button class="btn btn-primary w-100 mt-2">Save Category</button>
    </form>

</div>

@endsection