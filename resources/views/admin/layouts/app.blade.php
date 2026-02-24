<!DOCTYPE html>
<html>
<head>
    <title>@yield('title','Admin')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        body {
            margin:0;
            font-family: Inter, system-ui, sans-serif;
            background:#f5f7fb;
            color:#111827;
        }

        .admin-wrapper {
            display:flex;
            min-height:100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width:240px;
            background:linear-gradient(180deg,#020617,#020617);
            color:white;
            padding:20px;
        }

        .sidebar h2 {
            margin:0 0 24px;
            font-size:22px;
        }

        .sidebar a {
            display:flex;
            align-items:center;
            gap:10px;
            padding:12px 14px;
            color:#cbd5f5;
            text-decoration:none;
            border-radius:10px;
            margin-bottom:6px;
            font-weight:500;
        }

        .sidebar a.active,
        .sidebar a:hover {
            background:#2563eb;
            color:white;
        }

        .sidebar .spacer {
            margin:24px 0;
            border-top:1px solid #1e293b;
        }

        /* CONTENT */
        .content {
            flex:1;
            padding:32px;
        }

        .card {
            background:white;
            border-radius:16px;
            padding:24px;
            box-shadow:0 10px 25px rgba(0,0,0,.06);
        }

        h1 {
            margin-top:0;
            font-size:28px;
        }

        /* TABLE */
        table {
            width:100%;
            border-collapse:collapse;
        }

        th {
            text-align:left;
            padding:14px;
            background:#f8fafc;
            font-size:14px;
        }

        td {
            padding:14px;
            border-top:1px solid #e5e7eb;
        }

        /* BUTTONS */
        .btn {
            padding:8px 14px;
            border-radius:8px;
            font-size:14px;
            border:none;
            cursor:pointer;
        }

        .btn-primary { background:#2563eb;color:white; }
        .btn-danger { background:#dc2626;color:white; }
        .btn-success { background:#16a34a;color:white; }
        .btn-muted { background:#e5e7eb;color:#111827; }

        /* FORM */
        .form-grid {
            display:grid;
            grid-template-columns:repeat(2,1fr);
            gap:16px;
        }

        .form-group {
            display:flex;
            flex-direction:column;
            gap:6px;
        }

        label {
            font-size:14px;
            font-weight:600;
        }

        input, select {
            padding:10px 12px;
            border-radius:8px;
            border:1px solid #d1d5db;
            font-size:14px;
        }
    </style>
</head>
<body>

<div class="admin-wrapper">
    @include('admin.partials.sidebar')

    <main class="content">
        @yield('content')
    </main>
</div>

@yield('scripts')
</body>
</html>
