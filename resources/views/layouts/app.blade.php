<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Product Management System')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
    body {
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        background-color: #f0fdf4;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    main {
        flex: 1;
    }

    h2 {
        font-weight: 600;
        margin-bottom: 20px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        background: white;
    }

    .table th {
        background: #ecfdf5;
        padding: 14px 18px;
        text-align: left;
        font-size: 12px;
        font-weight: 600;
        color: #065f46;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .table td {
        padding: 16px 18px;
        font-size: 14px;
        border-top: 1px solid #d1fae5;
    }

    .table tr:hover {
        background-color: #ecfdf5;
    }

    .form-container {
        max-width: 420px;
        margin: 0 auto;
        padding: 35px;
        border-radius: 14px;
        background: #ffffff;
        border: 1px solid #bbf7d0;
        box-shadow: 0 10px 25px rgba(0,0,0,0.05);
    }

    .form-control,
    .form-select {
        width: 100%;
        border-radius: 8px;
        padding: 10px 12px;
        border: 1px solid #86efac;
        font-size: 14px;
        margin-bottom: 10px;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #16a34a;
        box-shadow: none;
    }

    .error-box {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #991b1b;
        padding: 10px;
        border-radius: 8px;
        font-size: 13px;
        margin-bottom: 15px;
    }

    .error-text {
        color: #dc2626;
        font-size: 12px;
        margin-top: -6px;
        margin-bottom: 8px;
    }

    .category-name {
        font-weight: 500;
        color: #065f46;
    }

    .category-color,
    .category-badge {
        display: inline-block;
        padding: 5px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
        text-transform: capitalize;
        color: #fff;
        background: #16a34a;
    }

    .list-group-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-radius: 10px;
        margin-bottom: 10px;
        border: 1px solid #bbf7d0;
        background: #fff;
        padding: 12px 15px;
        transition: 0.2s;
    }

    .list-group-item:hover {
        background: #ecfdf5;
        transform: translateY(-1px);
    }

    .page-title {
        font-size: 26px;
        font-weight: 600;
        color: #065f46;
    }

    .table-card {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.04);
        overflow: hidden;
        border: 1px solid #bbf7d0;
    }

    .product-name {
        font-weight: 500;
        color: #065f46;
    }

    .btn {
        border-radius: 10px;
        padding: 8px 14px;
    }

    .btn-primary {
        background: #16a34a;
        border: none;
        border-radius: 10px;
        padding: 8px 14px;
        font-weight: 500;
        color: #ffffff;
        text-decoration: none;
    }

    .btn-primary:hover {
        background: #15803d;
    }

    .btn-secondary {
        background: #065f46;
        border: none;
        border-radius: 10px;
        padding: 8px 14px;
        color: #ffffff;
        text-decoration: none;
    }

    .btn-secondary:hover {
        background: #064e3b;
    }

    .action-link {
        font-size: 13px;
        margin-left: 14px;
        text-decoration: none;
        color: #065f46;
        transition: 0.2s;
        background: none;
        border: none;
        cursor: pointer;
    }

    .action-link:hover {
        color: #16a34a;
    }

    .action-link.delete {
        color: #dc2626;
    }

    .custom-header {
        background-color: #065f46;
        padding: 1rem 0;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .custom-header .navbar-brand {
        color: #ffffff;
    }

    .custom-header .nav-link {
        font-size: 14px;
        font-weight: 500;
        color: #bbf7d0;
    }

    .custom-header .nav-link:hover,
    .custom-header .nav-link.active {
        color: #ffffff;
    }

    .custom-header .nav-link.active::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 1.2rem;
        right: 1.2rem;
        height: 3px;
        background-color: #22c55e;
        border-radius: 10px;
    }

    footer {
        margin-top: auto;
    }
</style>
</head>

<body>

    @include('common.header')

    <main class="container mt-4">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>@yield('page-title')</h2>
            @yield('actions')
        </div>

        @yield('content')
    </main>

    @include('common.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>