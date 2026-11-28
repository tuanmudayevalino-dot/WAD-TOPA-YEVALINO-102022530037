<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Knowledge Base')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --kb-bg-pink: #fdeef5;
            --kb-maroon: #8c1c51;
            --kb-crimson: #e11d48;
            --kb-crimson-hover: #be123c;
            --kb-soft-pink: #fde7f0;
            --kb-form-bg: #fdf2f6;
            --kb-border-pink: #f6d5e3;
        }

        body {
            background-color: var(--kb-bg-pink);
            color: #2d2d35;
            font-family: 'Segoe UI', system-ui, -apple-system, BlinkMacSystemFont, sans-serif;
            min-height: 100vh;
        }

        .kb-container {
            max-width: 1020px;
            margin: 0 auto;
            padding: 0 16px;
        }

        .kb-navbar {
            background-color: #ffffff;
            border-bottom: 1px solid #f4dbe6;
            box-shadow: 0 1px 4px rgba(140, 28, 81, 0.05);
            padding: 10px 0;
        }

        .kb-brand {
            color: var(--kb-maroon);
            font-weight: 700;
            font-size: 1.05rem;
            text-decoration: none;
            white-space: nowrap;
        }

        .kb-brand:hover {
            color: var(--kb-maroon);
        }

        .kb-card {
            background-color: #ffffff;
            border-radius: 10px;
            box-shadow: 0 3px 14px rgba(140, 28, 81, 0.06);
            padding: 20px 28px;
            margin-top: 14px;
            margin-bottom: 40px;
        }

        .kb-page-title {
            color: var(--kb-maroon);
            font-weight: 500;
            font-size: 1.45rem;
            margin: 0;
        }

        .btn-kb-primary {
            background-color: var(--kb-crimson);
            border-color: var(--kb-crimson);
            color: #ffffff;
            font-weight: 500;
            font-size: 0.85rem;
            padding: 7px 16px;
            border-radius: 6px;
        }

        .btn-kb-primary:hover,
        .btn-kb-primary:focus {
            background-color: var(--kb-crimson-hover);
            border-color: var(--kb-crimson-hover);
            color: #ffffff;
        }

        .btn-kb-gray {
            background-color: #6b7280;
            border-color: #6b7280;
            color: #ffffff;
            font-weight: 500;
            font-size: 0.85rem;
            padding: 7px 16px;
            border-radius: 6px;
        }

        .btn-kb-gray:hover,
        .btn-kb-gray:focus {
            background-color: #4b5563;
            border-color: #4b5563;
            color: #ffffff;
        }

        .kb-table-wrapper {
            border: 1px solid #f2dce5;
            border-radius: 6px;
            overflow: hidden;
        }

        .kb-table {
            margin-bottom: 0;
            font-size: 0.875rem;
        }

        .kb-table thead th {
            background-color: var(--kb-soft-pink);
            color: var(--kb-maroon);
            font-weight: 600;
            border-bottom: 1px solid #f2dce5;
            padding: 11px 14px;
            vertical-align: middle;
        }

        .kb-table tbody td {
            padding: 11px 14px;
            vertical-align: middle;
            border-color: #f4e6ec;
            color: #374151;
        }

        .kb-btn-edit {
            background-color: #eab308;
            border-color: #eab308;
            color: #ffffff;
            font-size: 0.78rem;
            font-weight: 500;
            padding: 4px 10px;
            border-radius: 5px;
        }

        .kb-btn-edit:hover {
            background-color: #ca8a04;
            border-color: #ca8a04;
            color: #ffffff;
        }

        .kb-btn-delete {
            background-color: #dc2626;
            border-color: #dc2626;
            color: #ffffff;
            font-size: 0.78rem;
            font-weight: 500;
            padding: 4px 10px;
            border-radius: 5px;
        }

        .kb-btn-delete:hover {
            background-color: #b91c1c;
            border-color: #b91c1c;
            color: #ffffff;
        }

        .kb-form-box {
            background-color: var(--kb-form-bg);
            border: 1px solid var(--kb-border-pink);
            border-radius: 8px;
            padding: 20px 22px;
        }

        .kb-form-box .form-label {
            font-size: 0.84rem;
            font-weight: 500;
            color: #374151;
            margin-bottom: 6px;
        }

        .kb-form-box .form-control,
        .kb-form-box .form-select,
        .kb-filter-bar .form-control,
        .kb-filter-bar .form-select {
            font-size: 0.875rem;
            border-color: #e5d4dc;
            border-radius: 6px;
        }

        .kb-form-box .form-control:focus,
        .kb-form-box .form-select:focus,
        .kb-filter-bar .form-control:focus,
        .kb-filter-bar .form-select:focus {
            border-color: #d97a9e;
            box-shadow: 0 0 0 0.2rem rgba(225, 29, 72, 0.12);
        }
    </style>
</head>
<body>

    <nav class="navbar kb-navbar">
        <div class="kb-container d-flex align-items-center w-100">
            <a class="kb-brand" href="{{ route('artikel-solusi.index') }}">Knowledge Base</a>
        </div>
    </nav>

    <div class="kb-container">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
