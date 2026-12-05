<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') | Sri Networks</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/dataTables.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/datatables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="{{ asset('js/datatables.js') }}"></script>
    <script src="{{ asset('js/datatables.mark.min.js') }}"></script>
    <script src="{{ asset('js/admin.js') }}"></script>
    @stack('styles')
</head>
<body>
    <a class="skip-link" href="#main-content">Skip to content</a>
    <header class="app-header">
        <nav class="navbar navbar-expand-lg" aria-label="Main navigation">
            <div class="container-fluid app-shell">
                <a class="navbar-brand" href="{{ (int) session('role') === 2 ? route('dashboard') : route('index') }}" aria-label="Sri Networks home">
                    <span class="brand-mark"><img src="{{ asset('images/srinetworks.jpg') }}" alt=""></span>
                    <span><strong>Sri Networks</strong><small>Operations Portal</small></span>
                </a>
                <div class="d-flex align-items-center gap-2 order-lg-3">
                    <button class="icon-button" id="themeToggle" type="button" aria-label="Switch colour theme" title="Switch theme"><i class="fas fa-moon" aria-hidden="true"></i></button>
                    <div class="dropdown d-none d-sm-block">
                        <button class="profile-button dropdown-toggle" data-bs-toggle="dropdown" type="button" aria-expanded="false">
                            <span class="profile-avatar">{{ strtoupper(substr(session('email', 'A'), 0, 1)) }}</span>
                            <span class="profile-copy"><strong>{{ (int) session('role') === 2 ? 'Administrator' : 'Employee' }}</strong><small>{{ session('email', 'Sri Networks') }}</small></span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                            <li><span class="dropdown-header">Signed in securely</span></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="{{ route('logout') }}"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                        </ul>
                    </div>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
                </div>
                <div class="collapse navbar-collapse" id="mainNavbar">
                    <ul class="navbar-nav mx-lg-auto">
                        @if((int) session('role') === 2)
                            <li class="nav-item"><a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><i class="fas fa-th-large"></i>Dashboard</a></li>
                            <li class="nav-item"><a class="nav-link {{ request()->routeIs('atm.*') ? 'active' : '' }}" href="{{ route('atm.index') }}"><i class="fas fa-exchange-alt"></i>Transactions</a></li>
                            <li class="nav-item"><a class="nav-link {{ request()->routeIs('tnuwwb.*') ? 'active' : '' }}" href="{{ route('tnuwwb.index') }}"><i class="fas fa-file-alt"></i>TNUWWB</a></li>
                        @endif
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('index', 'create', 'edit', 'show') ? 'active' : '' }}" href="{{ route('index') }}"><i class="fas fa-users"></i>Employees</a></li>
                        <li class="nav-item d-sm-none"><a class="nav-link text-danger" href="{{ route('logout') }}"><i class="fas fa-sign-out-alt"></i>Logout</a></li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>
    <main id="main-content" class="app-main">
        <div class="container-fluid app-shell">
            @if (session('flash_success'))
                <div class="alert app-alert alert-success alert-dismissible fade show" role="alert"><i class="fas fa-check-circle" aria-hidden="true"></i><span>{{ session('flash_success') }}</span><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>
            @endif
            @if (session('flash_error'))
                <div class="alert app-alert alert-danger alert-dismissible fade show" role="alert"><i class="fas fa-exclamation-circle" aria-hidden="true"></i><span>{{ session('flash_error') }}</span><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>
            @endif
            @yield('content')
        </div>
    </main>
    <footer class="app-footer">
        <div class="container-fluid app-shell d-flex flex-column flex-sm-row justify-content-between gap-2">
            <span>&copy; {{ date('Y') }} Sri Networks. All rights reserved.</span>
            <span class="footer-status"><i class="fas fa-shield-alt"></i> Secure operations portal</span>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
