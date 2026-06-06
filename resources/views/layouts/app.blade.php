<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield("title") - Recetas</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background-color: #f4f6f8;
            color: #263238;
            font-family: Arial, Helvetica, sans-serif;
            min-height: 100vh;
        }

        .navbar {
            background-color: #2f5d50;
            color: #fff;
            padding: 16px 24px;
        }

        .navbar-content {
            align-items: center;
            display: flex;
            justify-content: space-between;
            margin: 0 auto;
            max-width: 1100px;
        }

        .brand {
            color: #fff;
            font-size: 24px;
            font-weight: 700;
            text-decoration: none;
        }

        .nav-links {
            display: flex;
            gap: 16px;
        }

        .nav-links a {
            color: #e8f5f0;
            font-size: 14px;
            text-decoration: none;
        }

        .nav-links a:hover {
            text-decoration: underline;
        }

        .container {
            margin: 0 auto;
            max-width: 1100px;
            padding: 32px 24px;
        }

        .page-header {
            margin-bottom: 24px;
        }

        .page-header h1 {
            color: #1f3d35;
            font-size: 32px;
            margin-bottom: 8px;
        }

        .page-header p {
            color: #667085;
            line-height: 1.5;
        }

        .grid {
            display: grid;
            gap: 24px;
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .card {
            background: #fff;
            border: 1px solid #dde3e8;
            border-radius: 8px;
            padding: 24px;
        }

        .card h2 {
            border-bottom: 2px solid #2f5d50;
            color: #2f5d50;
            font-size: 22px;
            margin-bottom: 16px;
            padding-bottom: 10px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            border-collapse: collapse;
            margin-bottom: 12px;
            width: 100%;
        }

        th {
            background-color: #2f5d50;
            color: #fff;
            font-weight: 700;
            text-align: left;
        }

        th,
        td {
            border-bottom: 1px solid #e5e7eb;
            padding: 12px;
        }

        tbody tr:hover {
            background-color: #f7faf9;
        }

        .badge {
            background-color: #dfeee9;
            border-radius: 4px;
            color: #225043;
            display: inline-block;
            font-size: 13px;
            font-weight: 700;
            padding: 4px 8px;
        }

        .empty-message,
        .muted {
            color: #667085;
        }

        .empty-message {
            background-color: #f9fafb;
            border-radius: 6px;
            padding: 16px;
            text-align: center;
        }

        .summary {
            color: #667085;
            font-size: 14px;
        }

        .chef-list {
            display: grid;
            gap: 16px;
        }

        .chef-item {
            background-color: #fff;
            border: 1px solid #dde3e8;
            border-left: 5px solid #2f5d50;
            border-radius: 8px;
            padding: 20px;
        }

        .chef-name {
            color: #1f3d35;
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .recipe-list {
            display: grid;
            gap: 10px;
            margin-top: 16px;
        }

        .recipe-item {
            background-color: #f9fafb;
            border-radius: 6px;
            padding: 12px;
        }

        .recipe-title {
            font-weight: 700;
            margin-bottom: 8px;
        }

        .recipe-meta {
            align-items: center;
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .totals {
            background-color: #fff;
            border: 1px solid #dde3e8;
            border-radius: 8px;
            margin-top: 24px;
            padding: 20px;
        }

        @media (max-width: 760px) {
            .navbar-content,
            .nav-links {
                align-items: flex-start;
                flex-direction: column;
            }

            .grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="navbar-content">
            <a class="brand" href="{{ url('/') }}">Recetas</a>
            <div class="nav-links">
                <a href="{{ url('/') }}">Registros</a>
                <a href="{{ url('/chefs-recetas') }}">Chefs y recetas</a>
                <a href="{{ url('/recipes') }}">Catálogo</a>
            </div>
        </div>
    </nav>

    <main class="container">
        @yield("content")
    </main>
</body>
</html>
