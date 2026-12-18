<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Informasi Inventaris & Permintaan Barang')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --app-bg: #f8fafc;
            --sidebar-bg: linear-gradient(180deg, #0f172a 0%, #1e293b 100%);
            --accent: #4f46e5;
            --accent-hover: #4338ca;
            --card-border: #e2e8f0;
        }
        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background-color: var(--app-bg);
            color: #0f172a;
            min-height: 100vh;
        }
        .sidebar {
            width: 268px;
            min-height: 100vh;
            background: var(--sidebar-bg);
            color: #cbd5e1;
            border-right: 1px solid rgba(255, 255, 255, 0.06);
        }
        .sidebar .brand-box {
            padding: 0.5rem 0.65rem;
            border-radius: 0.75rem;
            transition: background 0.15s ease;
        }
        .sidebar .brand-box:hover {
            background: rgba(255, 255, 255, 0.05);
        }
        .sidebar .brand-icon {
            width: 38px;
            height: 38px;
            border-radius: 0.65rem;
            background: linear-gradient(135deg, #6366f1 0%, #3b82f6 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 1.15rem;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.35);
        }
        .sidebar .nav-link {
            color: #94a3b8;
            border-radius: 0.6rem;
            padding: 0.58rem 0.85rem;
            margin-bottom: 0.2rem;
            font-size: 0.88rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.65rem;
            transition: all 0.15s ease;
        }
        .sidebar .nav-link i {
            font-size: 1rem;
            opacity: 0.85;
        }
        .sidebar .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.07);
            color: #f8fafc;
        }
        .sidebar .nav-link.active {
            background: linear-gradient(90deg, rgba(99, 102, 241, 0.22) 0%, rgba(79, 70, 229, 0.12) 100%);
            color: #ffffff;
            box-shadow: inset 3px 0 0 #6366f1;
        }
        .sidebar .nav-link.active i {
            color: #818cf8;
            opacity: 1;
        }
        .sidebar .nav-section {
            font-size: 0.68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #64748b;
            padding: 1rem 0.85rem 0.35rem;
        }
        .user-card {
            background: rgba(15, 23, 42, 0.55);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 0.75rem;
            padding: 0.75rem;
        }
        .avatar-circle {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg, #4f46e5, #06b6d4);
            color: #fff;
            font-weight: 700;
            font-size: 0.8rem;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .content-wrapper {
            flex: 1;
            min-width: 0;
        }
        .topbar {
            position: sticky;
            top: 0;
            z-index: 1020;
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--card-border);
        }
        .card {
            border: 1px solid var(--card-border) !important;
            border-radius: 0.85rem;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04) !important;
        }
        .card-header {
            border-bottom: 1px solid var(--card-border);
            padding: 0.9rem 1.25rem;
            border-top-left-radius: 0.85rem !important;
            border-top-right-radius: 0.85rem !important;
        }
        .stat-card {
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.06) !important;
        }
        .stat-icon {
            width: 46px;
            height: 46px;
            border-radius: 0.75rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
        }
        .table thead th {
            font-size: 0.73rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
            background-color: #f8fafc;
            border-bottom: 1px solid var(--card-border);
            padding: 0.8rem 1rem;
        }
        .table tbody td {
            padding: 0.85rem 1rem;
            vertical-align: middle;
            border-bottom-color: #f1f5f9;
        }
        .btn-primary {
            background-color: var(--accent);
            border-color: var(--accent);
        }
        .btn-primary:hover, .btn-primary:focus {
            background-color: var(--accent-hover);
            border-color: var(--accent-hover);
        }
        .badge {
            font-weight: 600;
            padding: 0.38em 0.72em;
            border-radius: 999px;
        }
        .form-control, .form-select {
            border-color: #cbd5e1;
            border-radius: 0.55rem;
        }
        .form-control:focus, .form-select:focus {
            border-color: #818cf8;
            box-shadow: 0 0 0 0.2rem rgba(79, 70, 229, 0.15);
        }
        @media (max-width: 991.98px) {
            .sidebar {
                display: none !important;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="d-flex">
        @auth
        @php
            $initials = collect(explode(' ', auth()->user()->name))
                ->filter()
                ->take(2)
                ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
                ->implode('');
        @endphp

        {{-- Desktop Sidebar --}}
        <aside class="sidebar d-none d-lg-flex flex-column p-3 flex-shrink-0">
            @include('layouts.partials.sidebar-content', ['initials' => $initials])
        </aside>

        {{-- Mobile Offcanvas Sidebar --}}
        <div class="offcanvas offcanvas-start text-bg-dark" tabindex="-1" id="mobileSidebar" style="width: 268px; background: #0f172a;">
            <div class="offcanvas-body d-flex flex-column p-3">
                @include('layouts.partials.sidebar-content', ['initials' => $initials])
            </div>
        </div>
        @endauth

        <div class="content-wrapper d-flex flex-column">
            @auth
            <header class="topbar px-4 py-3 d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-3">
                    <button class="btn btn-outline-secondary btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar">
                        <i class="bi bi-list fs-5"></i>
                    </button>
                    <div>
                        <h5 class="mb-0 fw-bold text-dark">@yield('page-title', 'Dashboard')</h5>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-primary-subtle text-primary-emphasis border border-primary-subtle d-none d-sm-inline-flex align-items-center gap-1">
                        <i class="bi bi-shield-check"></i> {{ auth()->user()->roleLabel() }}
                    </span>
                    <span class="badge bg-light text-secondary border">
                        <i class="bi bi-calendar3 me-1"></i> {{ now()->format('d M Y') }}
                    </span>
                </div>
            </header>
            @endauth

            <main class="p-4">
                @if(session('success'))
                    <div class="alert alert-success border-0 shadow-sm alert-dismissible fade show d-flex align-items-center" role="alert">
                        <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                        <div>{{ session('success') }}</div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger border-0 shadow-sm alert-dismissible fade show d-flex align-items-center" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                        <div>{{ session('error') }}</div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger border-0 shadow-sm alert-dismissible fade show" role="alert">
                        <div class="fw-semibold mb-1"><i class="bi bi-x-octagon-fill me-1"></i> Terjadi kesalahan validasi:</div>
                        <ul class="mb-0 small">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
