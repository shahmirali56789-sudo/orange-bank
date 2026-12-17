<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>@yield('title', 'Admin') — Orange Bank Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="{{ asset('css/orange.css') }}">
</head>
<body>
<div class="dash-wrap">
    <aside class="sidebar" style="background: #171717; color: white;">
        <div class="sidebar-logo" style="color: white;"><span class="logo-dot"></span> Admin Panel</div>
        <ul class="menu">
            <li><a href="{{ route('admin.dashboard') }}" style="color: white;"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
            <li><a href="{{ route('admin.deposits.index') }}" style="color: white;"><i class="fas fa-arrow-down"></i> Deposits</a></li>
            <li><a href="{{ route('admin.withdrawals.index') }}" style="color: white;"><i class="fas fa-arrow-up"></i> Withdrawals</a></li>
            <li>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" style="all:unset;cursor:pointer;color:#ef4444;display:flex;align-items:center;gap:10px;margin-top:20px;">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </button>
                </form>
            </li>
        </ul>
    </aside>

    <main class="main">
        <div class="topbar">
            <h1>@yield('page_title', 'Admin Dashboard')</h1>
            <div class="avatar" style="background: #333;">A</div>
        </div>

        @if(session('success'))
            <div style="background:#d1fae5;color:#065f46;padding:14px;border-radius:10px;margin-bottom:20px;">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div style="background:#fee2e2;color:#991b1b;padding:14px;border-radius:10px;margin-bottom:20px;">{{ session('error') }}</div>
        @endif

        @yield('content')
    </main>
</div>
</body>
</html>