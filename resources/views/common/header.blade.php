<nav class="navbar navbar-expand-lg navbar-dark custom-header">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ url('/') }}">
           Nieko Product Management
        </a>


        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('products*') ? 'active' : '' }}" 
                       href="{{ route('products.index') }}">Products</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('categories*') ? 'active' : '' }}" 
                       href="{{ route('categories.index') }}">Categories</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
