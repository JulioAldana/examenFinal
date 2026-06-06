<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Biblioteca')</title>
    <style>
        :root {
            color-scheme: light;
            --bg: #f5f7fb;
            --panel: #ffffff;
            --text: #1f2937;
            --muted: #6b7280;
            --line: #d9e0ea;
            --accent: #0f766e;
            --accent-dark: #115e59;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--text);
            font-family: Arial, Helvetica, sans-serif;
            line-height: 1.5;
        }

        header {
            background: var(--panel);
            border-bottom: 1px solid var(--line);
        }

        .container {
            width: min(1100px, calc(100% - 32px));
            margin: 0 auto;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            min-height: 68px;
        }

        .brand {
            font-size: 22px;
            font-weight: 700;
        }

        nav {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        nav a {
            color: var(--accent-dark);
            border: 1px solid var(--line);
            border-radius: 6px;
            padding: 8px 12px;
            text-decoration: none;
            font-weight: 600;
            background: #fbfdff;
        }

        nav a.active {
            color: #ffffff;
            border-color: var(--accent);
            background: var(--accent);
        }

        main {
            padding: 28px 0 44px;
        }

        .page-title {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 18px;
        }

        h1 {
            margin: 0;
            font-size: 30px;
            line-height: 1.2;
        }

        .summary {
            color: var(--muted);
            margin: 4px 0 0;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 14px;
        }

        .card {
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: 8px;
            padding: 16px;
        }

        .card h2 {
            margin: 0;
            font-size: 19px;
        }

        .meta {
            color: var(--muted);
            font-size: 14px;
            margin-top: 2px;
        }

        ul {
            margin: 14px 0 0;
            padding-left: 20px;
        }

        li + li {
            margin-top: 6px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: 8px;
            overflow: hidden;
        }

        th,
        td {
            padding: 12px 14px;
            border-bottom: 1px solid var(--line);
            text-align: left;
            vertical-align: top;
        }

        th {
            background: #eaf1f8;
            font-size: 13px;
            text-transform: uppercase;
            color: #475569;
        }

        tr:last-child td {
            border-bottom: 0;
        }

        .empty-state {
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: 8px;
            color: var(--muted);
            padding: 18px;
        }

        @media (max-width: 640px) {
            .topbar,
            .page-title {
                align-items: flex-start;
                flex-direction: column;
            }

            table,
            thead,
            tbody,
            th,
            td,
            tr {
                display: block;
            }

            thead {
                display: none;
            }

            tr {
                border-bottom: 1px solid var(--line);
                padding: 10px 0;
            }

            td {
                border-bottom: 0;
                padding: 6px 14px;
            }

            td::before {
                content: attr(data-label);
                display: block;
                color: var(--muted);
                font-size: 12px;
                text-transform: uppercase;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="container topbar">
            <div class="brand">Biblioteca</div>
            <nav aria-label="Principal">
                <a href="{{ route('authors.index') }}" @class(['active' => request()->routeIs('authors.index')])>Autores</a>
                <a href="{{ route('books.index') }}" @class(['active' => request()->routeIs('books.index')])>Libros</a>
            </nav>
        </div>
    </header>

    <main>
        <div class="container">
            @yield('content')
        </div>
    </main>
</body>
</html>
