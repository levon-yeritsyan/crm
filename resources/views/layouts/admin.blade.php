<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRM Admin — @yield('title', 'Dashboard')</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: #f1f5f9;
            color: #1e293b;
        }

        .navbar {
            background: #1e293b;
            color: #fff;
            padding: 0 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 56px;
        }

        .navbar .brand { font-weight: 700; font-size: 18px; color: #fff; text-decoration: none; }

        .navbar .nav-links { display: flex; align-items: center; gap: 20px; }

        .navbar a {
            color: #94a3b8;
            text-decoration: none;
            font-size: 14px;
            transition: color 0.2s;
        }

        .navbar a:hover { color: #fff; }

        .navbar .user-info { font-size: 13px; color: #94a3b8; }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 28px 20px;
        }

        .page-title {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 24px;
        }

        .card {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 1px 4px rgba(0,0,0,0.08);
            padding: 24px;
            margin-bottom: 20px;
        }

        .badge {
            display: inline-block;
            padding: 2px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-new        { background: #dbeafe; color: #1d4ed8; }
        .badge-in_progress { background: #fef3c7; color: #92400e; }
        .badge-processed  { background: #d1fae5; color: #065f46; }

        .btn {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            border: none;
            transition: opacity 0.2s;
        }

        .btn:hover { opacity: 0.85; }
        .btn-primary   { background: #6366f1; color: #fff; }
        .btn-secondary { background: #e2e8f0; color: #374151; }
        .btn-danger    { background: #ef4444; color: #fff; }
        .btn-sm        { padding: 5px 12px; font-size: 12px; }

        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th, td { padding: 10px 14px; text-align: left; border-bottom: 1px solid #f1f5f9; }
        th { font-weight: 600; color: #64748b; font-size: 12px; text-transform: uppercase; letter-spacing: 0.05em; }
        tr:hover td { background: #f8fafc; }

        .filter-form {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: flex-end;
            margin-bottom: 20px;
        }

        .filter-form .form-group { display: flex; flex-direction: column; gap: 4px; }

        .filter-form label { font-size: 12px; font-weight: 600; color: #64748b; }

        .filter-form input,
        .filter-form select {
            padding: 7px 10px;
            border: 1.5px solid #e2e8f0;
            border-radius: 6px;
            font-size: 13px;
            outline: none;
        }

        .filter-form input:focus,
        .filter-form select:focus { border-color: #6366f1; }

        .pagination { display: flex; gap: 6px; margin-top: 20px; }
        .pagination a, .pagination span {
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 13px;
            text-decoration: none;
            background: #e2e8f0;
            color: #374151;
        }
        .pagination .active { background: #6366f1; color: #fff; }

        .alert-success {
            background: #d1fae5;
            color: #065f46;
            border: 1px solid #6ee7b7;
            border-radius: 8px;
            padding: 12px 16px;
            margin-bottom: 16px;
            font-size: 14px;
        }

        .detail-row { display: flex; gap: 16px; margin-bottom: 10px; }
        .detail-label { min-width: 130px; font-weight: 600; font-size: 13px; color: #64748b; }
        .detail-value { font-size: 14px; }
    </style>
</head>
<body>
<nav class="navbar">
    <a href="{{ route('admin.tickets.index') }}" class="brand">CRM Admin</a>
    <div class="nav-links">
        <a href="{{ route('admin.tickets.index') }}">Tickets</a>
        <span class="user-info">{{ auth()->user()->name }}</span>
        <form method="POST" action="{{ route('admin.logout') }}" style="margin:0">
            @csrf
            <button type="submit" class="btn btn-secondary btn-sm">Logout</button>
        </form>
    </div>
</nav>

<div class="container">
    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    @yield('content')
</div>
</body>
</html>
