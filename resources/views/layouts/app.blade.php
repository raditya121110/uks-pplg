<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi UKS</title>
    <style>
        * {
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        body {
            background-color: #f4f6f9;
            color: #1f2937;
            margin: 0;
            padding: 0;
        }
        nav {
            background-color: #facc15;
            padding: 14px 28px;
            color: #1f2937;
            display: flex;
            gap: 16px;
            align-items: center;
            box-shadow: 0 2px 6px rgba(0,0,0,0.08);
        }
        nav a {
            color: #1f2937;
            text-decoration: none;
            font-weight: 600;
            padding: 6px 12px;
            border-radius: 5px;
            transition: background 0.2s;
        }
        nav a:hover {
            background-color: #eab308;
        }
        hr {
            display: none;
        }
        .container {
            max-width: 1050px;
            margin: 28px auto;
            background: #ffffff;
            padding: 24px 28px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
        }
        h1 {
            margin-top: 0;
            font-size: 22px;
            color: #1f2937;
            border-left: 5px solid #facc15;
            border-bottom: 2px solid #fef08a;
            padding: 4px 0 8px 12px;
        }
        h3 {
            margin-top: 24px;
            font-size: 16px;
            color: #1f2937;
        }
        /* Tombol & Link Aksi */
        .container > p > a,
        .container a[href*="create"] {
            display: inline-block;
            background-color: #facc15;
            color: #1f2937 !important;
            padding: 7px 14px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }
        .container > p > a:hover,
        .container a[href*="create"]:hover {
            background-color: #eab308;
        }
        .container a[href*="export-excel"] {
            background-color: #15803d !important;
            color: #ffffff !important;
        }
        .container a[href*="export-pdf"] {
            background-color: #374151 !important;
            color: #ffffff !important;
        }
        td a {
            color: #1f2937;
            background-color: #fef08a;
            padding: 3px 8px;
            border-radius: 4px;
            text-decoration: none;
            font-weight: 600;
            font-size: 13px;
        }
        td a:hover {
            background-color: #facc15;
        }
        /* Tabel */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            font-size: 14px;
        }
        table, th, td {
            border: 1px solid #e2e8f0;
        }
        th {
            background-color: #fef08a;
            color: #1f2937;
            font-weight: 700;
            text-align: left;
            padding: 10px 12px;
        }
        td {
            padding: 9px 12px;
            vertical-align: middle;
        }
        tr:nth-child(even) {
            background-color: #fcfcfd;
        }
        tr:hover {
            background-color: #fefce8;
        }
        /* Form & Input */
        input[type="text"],
        input[type="number"],
        input[type="date"],
        input[type="file"],
        select,
        textarea {
            padding: 8px 10px;
            border: 1px solid #cbd5e1;
            border-radius: 5px;
            font-size: 14px;
            margin-top: 4px;
        }
        form p input[type="text"],
        form p input[type="number"],
        form p input[type="date"],
        form p select,
        form p textarea {
            width: 100%;
            max-width: 480px;
        }
        button {
            background-color: #facc15;
            color: #1f2937;
            border: none;
            padding: 8px 14px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
        }
        button:hover {
            background-color: #eab308;
        }
        td form button {
            background-color: #dc2626;
            color: #ffffff;
            padding: 4px 10px;
            font-size: 13px;
        }
        td form button:hover {
            background-color: #b91c1c;
        }
        /* Alert Notifikasi */
        .alert-success {
            background-color: #dcfce7;
            color: #166534;
            padding: 10px 14px;
            border-radius: 5px;
            border-left: 4px solid #16a34a;
            margin-bottom: 16px;
        }
        .alert-error {
            background-color: #fee2e2;
            color: #991b1b;
            padding: 10px 14px;
            border-radius: 5px;
            border-left: 4px solid #dc2626;
            margin-bottom: 16px;
        }
    </style>
</head>
<body>
    <nav>
        <strong style="margin-right: 12px; font-size: 16px;">🏥 UKS PPLG</strong>
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <a href="{{ route('siswa.index') }}">Data Siswa</a>
        <a href="{{ route('obat.index') }}">Data Obat</a>
        <a href="{{ route('kunjungan.index') }}">Data Kunjungan</a>
    </nav>

    <div class="container">
        @if(session('success'))
            <div class="alert-success"><b>{{ session('success') }}</b></div>
        @endif

        @if($errors->any())
            <div class="alert-error"><b>Error:</b> {{ $errors->first() }}</div>
        @endif

        @yield('content')
    </div>
</body>
</html>