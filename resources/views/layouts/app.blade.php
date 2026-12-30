<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'NCC Cadet Management System') - National Cadet Corps</title>
    
    <!-- Google Fonts: Inter & Rajdhani for Military feel -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Rajdhani:wght@600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5.3.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --ncc-red: #d32f2f;
            --ncc-deep-blue: #0d2b45;
            --ncc-light-blue: #0288d1;
            --ncc-gold: #f5a623;
            --ncc-dark: #121820;
            --ncc-bg: #f4f6f9;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--ncc-bg);
            color: #2c3e50;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .heading-font {
            font-family: 'Rajdhani', sans-serif;
            letter-spacing: 0.5px;
        }

        /* NCC Tricolor Top Ribbon (Army Red, Navy Deep Blue, Airforce Light Blue) */
        .ncc-ribbon {
            height: 6px;
            background: linear-gradient(90deg, 
                #d32f2f 0%, #d32f2f 33.33%, 
                #0d2b45 33.33%, #0d2b45 66.66%, 
                #0288d1 66.66%, #0288d1 100%);
        }

        /* Navbar Styling */
        .navbar-ncc {
            background: linear-gradient(135deg, #0d2b45 0%, #15395b 100%);
            border-bottom: 2px solid rgba(245, 166, 35, 0.4);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .navbar-brand-badge {
            background-color: var(--ncc-gold);
            color: #0d2b45;
            font-weight: 700;
            font-size: 0.75rem;
            padding: 3px 8px;
            border-radius: 4px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Wing Badges */
        .badge-army {
            background-color: #2e7d32;
            color: #ffffff;
            font-weight: 600;
        }
        .badge-navy {
            background-color: #0d2b45;
            color: #ffffff;
            font-weight: 600;
        }
        .badge-airforce {
            background-color: #0288d1;
            color: #ffffff;
            font-weight: 600;
        }

        /* Cards & Components */
        .stat-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.04);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            overflow: hidden;
            position: relative;
        }
        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 18px rgba(0,0,0,0.08);
        }
        .stat-card .stat-icon {
            font-size: 2.2rem;
            opacity: 0.85;
        }

        .card-custom {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 14px rgba(0,0,0,0.05);
            background: #ffffff;
        }

        .table-custom th {
            background-color: #f8fafc;
            color: #475569;
            font-weight: 600;
            font-size: 0.82rem;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            border-top: none;
            padding: 12px 14px;
        }
        .table-custom td {
            vertical-align: middle;
            padding: 12px 14px;
            font-size: 0.92rem;
        }

        .avatar-img {
            width: 44px;
            height: 44px;
            object-fit: cover;
            border-radius: 50%;
            border: 2px solid #e2e8f0;
        }

        .avatar-lg {
            width: 90px;
            height: 90px;
            object-fit: cover;
            border-radius: 50%;
            border: 3px solid var(--ncc-gold);
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
        }

        /* Buttons */
        .btn-ncc-primary {
            background: linear-gradient(135deg, #0d2b45 0%, #1a446c 100%);
            border: none;
            color: #ffffff;
            font-weight: 500;
        }
        .btn-ncc-primary:hover {
            background: linear-gradient(135deg, #0a2034 0%, #143554 100%);
            color: #ffffff;
        }

        .btn-ncc-gold {
            background: linear-gradient(135deg, #f5a623 0%, #e09419 100%);
            border: none;
            color: #0d2b45;
            font-weight: 600;
        }
        .btn-ncc-gold:hover {
            background: linear-gradient(135deg, #e09419 0%, #c98212 100%);
            color: #0d2b45;
        }

        /* Footer */
        footer {
            margin-top: auto;
            background-color: #0a1926;
            color: #94a3b8;
            font-size: 0.88rem;
            border-top: 1px solid rgba(255,255,255,0.08);
        }
    </style>
    @yield('styles')
</head>
<body>

    <!-- NCC Tri-color Ribbon -->
    <div class="ncc-ribbon"></div>

    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-ncc sticky-top">
        <div class="container-fluid px-lg-5">
            @php
                $brandUrl = auth()->check()
                    ? (auth()->user()->isAdmin() ? route('cadets.index') : route('user.portal'))
                    : route('login');
            @endphp
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ $brandUrl }}">
                <img src="{{ asset('images/ncc-logo.png') }}" alt="NCC Emblem" style="height: 46px; width: auto; object-fit: contain;">
                <div>
                    <div class="fw-bold fs-5 heading-font text-white mb-0 lh-1">NATIONAL CADET CORPS</div>
                    <small class="text-warning text-opacity-75" style="font-size: 0.72rem; letter-spacing: 1px;">
                        एकता और अनुशासन | UNITY AND DISCIPLINE
                    </small>
                </div>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nccNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="nccNavbar">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-2">
                    @auth
                        @if (auth()->user()->isAdmin())
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('cadets.index') ? 'active text-warning fw-semibold' : '' }}" href="{{ route('cadets.index') }}">
                                    <i class="bi bi-people-fill me-1"></i> Cadet Directory
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('cadets.create') ? 'active text-warning fw-semibold' : '' }}" href="{{ route('cadets.create') }}">
                                    <i class="bi bi-person-plus-fill me-1"></i> Enroll Cadet
                                </a>
                            </li>
                        @else
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('user.portal') ? 'active text-warning fw-semibold' : '' }}" href="{{ route('user.portal') }}">
                                    <i class="bi bi-person-badge-fill me-1"></i> My Profile
                                </a>
                            </li>
                        @endif

                        <li class="nav-item ms-lg-2 d-flex align-items-center gap-2">
                            <span class="navbar-brand-badge">
                                <i class="bi {{ auth()->user()->isAdmin() ? 'bi-shield-lock-fill' : 'bi-person-fill' }} me-1"></i>
                                {{ auth()->user()->isAdmin() ? 'Admin' : 'Cadet' }}: {{ auth()->user()->name }}
                            </span>
                        </li>

                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-outline-warning btn-sm px-3 fw-semibold">
                                    <i class="bi bi-box-arrow-right me-1"></i> Logout
                                </button>
                            </form>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Container -->
    <main class="container-fluid px-lg-5 py-4">
        <!-- Flash Messages -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show d-flex align-items-center shadow-sm rounded-3 mb-4" role="alert">
                <i class="bi bi-check-circle-fill fs-5 me-2 text-success"></i>
                <div class="flex-grow-1 fw-medium">{{ session('success') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center shadow-sm rounded-3 mb-4" role="alert">
                <i class="bi bi-exclamation-triangle-fill fs-5 me-2 text-danger"></i>
                <div class="flex-grow-1 fw-medium">{{ session('error') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="py-3 mt-5">
        <div class="container text-center">
            <p class="mb-1 text-white-50">
                &copy; {{ date('Y') }} <strong class="text-white">National Cadet Corps (NCC)</strong> &mdash; Cadet Management Portal
            </p>
            <small class="text-secondary">
                एकता और अनुशासन &bull; Unity and Discipline &bull; Battalion Record System
            </small>
        </div>
    </footer>

    <!-- Bootstrap 5 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>
