<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Informasi Bank')</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #f4f6f9;
            color: #222;
        }

        nav {
            background: #0f4c81;
            padding: 12px 24px;
            display: flex;
            gap: 18px;
            align-items: center;
            flex-wrap: wrap;
        }

        nav a {
            color: #fff;
            text-decoration: none;
            font-weight: 600;
            padding: 6px 10px;
            border-radius: 6px;
        }

        nav a:hover {
            background: rgba(255, 255, 255, 0.15);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: #fff;
            margin-right: 24px;
        }

        .brand:hover {
            background: transparent;
        }

        .brand img {
            width: 44px;
            height: 44px;
            object-fit: contain;
            background: #fff;
            border-radius: 50%;
            padding: 2px;
        }

        .brand-text {
            display: flex;
            flex-direction: column;
            line-height: 1.1;
        }

        .brand-title {
            font-size: 17px;
            font-weight: 800;
            letter-spacing: 0.5px;
        }

        .brand-sub {
            font-size: 11px;
            opacity: 0.85;
            letter-spacing: 0.3px;
        }

        main {
            max-width: 1100px;
            margin: 24px auto;
            padding: 0 16px;
        }

        h1 {
            margin-top: 0;
            font-size: 26px;
            color: #0f4c81;
        }

        h2 {
            font-size: 20px;
            color: #0f4c81;
            margin-top: 28px;
        }

        .btn,
        button {
            display: inline-block;
            background: #0f4c81;
            color: #fff;
            padding: 8px 14px;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn:hover,
        button:hover {
            background: #0b3a63;
        }

        .btn-danger {
            background: #c0392b;
        }

        .btn-danger:hover {
            background: #992d22;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.08);
            margin-top: 16px;
        }

        th,
        td {
            padding: 10px 12px;
            border-bottom: 1px solid #e5e5e5;
            text-align: left;
            font-size: 14px;
        }

        thead th {
            background: #0f4c81;
            color: #fff;
        }

        tbody tr:hover {
            background: #f0f6ff;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            padding: 10px 14px;
            border-radius: 6px;
            margin: 12px 0;
        }

        form div {
            margin-bottom: 14px;
        }

        label {
            display: block;
            font-weight: 600;
            margin-bottom: 4px;
        }

        input[type="text"],
        input[type="number"],
        select {
            width: 100%;
            max-width: 420px;
            padding: 8px 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
        }

        .action-links a {
            margin-right: 8px;
            color: #0f4c81;
            font-weight: 600;
            text-decoration: none;
        }

        .action-links a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <nav>
        <a href="{{ route('cabang.index') }}" class="brand">
            <img src="{{ asset('logo-umku-new.png') }}" alt="Logo UMKU">
            <span class="brand-text">
                <span class="brand-title">BANK UMKU</span>
                <span class="brand-sub">Sistem Informasi Bank</span>
            </span>
        </a>

        <a href="{{ route('cabang.index') }}">Data Cabang</a>
        <a href="{{ route('nasabah.index') }}">Data Nasabah</a>
    </nav>

    <main>
        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        @yield('content')
    </main>
</body>
</html>