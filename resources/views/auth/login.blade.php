<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sign In - National Cadet Corps Portal</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Rajdhani:wght@600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3.3 CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --ncc-red: #d32f2f;
            --ncc-deep-blue: #0d2b45;
            --ncc-light-blue: #0288d1;
            --ncc-gold: #f5a623;
        }

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            margin: 0;
            display: flex;
            flex-direction: column;
            background: radial-gradient(circle at top right, rgba(2, 136, 209, 0.18), transparent 40%),
                        radial-gradient(circle at bottom left, rgba(211, 47, 47, 0.16), transparent 40%),
                        linear-gradient(135deg, #071929 0%, #0d2b45 55%, #123859 100%);
        }

        .heading-font {
            font-family: 'Rajdhani', sans-serif;
            letter-spacing: 0.6px;
        }

        .ncc-ribbon {
            height: 6px;
            width: 100%;
            background: linear-gradient(90deg,
                #d32f2f 0%, #d32f2f 33.33%,
                #0d2b45 33.33%, #0d2b45 66.66%,
                #0288d1 66.66%, #0288d1 100%);
        }

        .login-wrapper {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 32px 16px;
        }

        .login-card {
            width: 100%;
            max-width: 920px;
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.42);
            background: #ffffff;
        }

        .login-brand-panel {
            background: linear-gradient(160deg, #0a2034 0%, #103252 60%, #16446e 100%);
            color: #ffffff;
            position: relative;
            overflow: hidden;
        }

        .login-brand-panel::after {
            content: '';
            position: absolute;
            width: 260px;
            height: 260px;
            border-radius: 50%;
            background: rgba(245, 166, 35, 0.08);
            bottom: -90px;
            right: -70px;
            pointer-events: none;
        }

        .ncc-emblem-box {
            width: 96px;
            height: 96px;
            background: rgba(255, 255, 255, 0.08);
            border: 2px solid rgba(245, 166, 35, 0.55);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 12px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.25);
        }

        .role-chip {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 10px;
            padding: 12px 14px;
        }

        .form-control:focus {
            border-color: #0d2b45;
            box-shadow: 0 0 0 0.2rem rgba(13, 43, 69, 0.15);
        }

        .btn-ncc-login {
            background: linear-gradient(135deg, #0d2b45 0%, #1a446c 100%);
            border: none;
            color: #ffffff;
            font-weight: 600;
            padding: 11px 20px;
            border-radius: 10px;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }

        .btn-ncc-login:hover {
            background: linear-gradient(135deg, #092034 0%, #143657 100%);
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(13, 43, 69, 0.25);
        }

        .wing-bar {
            height: 4px;
            border-radius: 4px;
            background: linear-gradient(90deg, #d32f2f 0%, #d32f2f 33.33%, #0d2b45 33.33%, #0d2b45 66.66%, #0288d1 66.66%, #0288d1 100%);
        }
    </style>
</head>
<body>
    <div class="ncc-ribbon"></div>

    <div class="login-wrapper">
        <div class="login-card">
            <div class="row g-0">
                <!-- Left Brand Panel -->
                <div class="col-lg-5 login-brand-panel p-4 p-lg-5 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex align-items-center gap-3 mb-4">
                            <div class="ncc-emblem-box flex-shrink-0">
                                <img src="{{ asset('images/ncc-logo.png') }}" alt="NCC Emblem" style="max-height: 70px; width: auto; object-fit: contain;">
                            </div>
                            <div>
                                <div class="heading-font fw-bold fs-4 lh-1 text-white">NATIONAL CADET CORPS</div>
                                <div class="small text-warning mt-1" style="letter-spacing: 0.9px; font-size: 0.72rem;">
                                    एकता और अनुशासन &bull; UNITY &amp; DISCIPLINE
                                </div>
                            </div>
                        </div>

                        <h4 class="heading-font fw-bold text-white mb-2">Cadet Management Portal</h4>
                        <p class="small text-white-50 mb-4">
                            Secure role-based portal for Battalion Administrators and Enrolled NCC Cadets.
                        </p>

                        <div class="d-grid gap-2 position-relative" style="z-index: 1;">
                            <div class="role-chip d-flex align-items-start gap-2">
                                <i class="bi bi-shield-lock-fill text-warning fs-5 mt-1"></i>
                                <div>
                                    <div class="fw-semibold small text-white">Admin Portal</div>
                                    <div class="text-white-50" style="font-size: 0.76rem;">Manage all cadets, create login credentials, export data &amp; issue certificates.</div>
                                </div>
                            </div>
                            <div class="role-chip d-flex align-items-start gap-2">
                                <i class="bi bi-person-badge-fill text-info fs-5 mt-1"></i>
                                <div>
                                    <div class="fw-semibold small text-white">Cadet User Portal</div>
                                    <div class="text-white-50" style="font-size: 0.76rem;">Sign in with your assigned email ID &amp; password to view your profile, ID card &amp; certificate.</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="pt-4 mt-4 border-top border-white border-opacity-10 position-relative" style="z-index: 1;">
                        <div class="wing-bar mb-2" style="width: 90px;"></div>
                        <small class="text-white-50" style="font-size: 0.75rem;">
                            Army &bull; Navy &bull; Air Force Directorate Portal
                        </small>
                    </div>
                </div>

                <!-- Right Login Form Panel -->
                <div class="col-lg-7 p-4 p-lg-5 bg-white d-flex flex-column justify-content-center">
                    <div class="mb-4">
                        <span class="badge bg-warning bg-opacity-25 text-dark fw-semibold px-3 py-1 rounded-pill mb-2">
                            <i class="bi bi-key-fill me-1 text-warning"></i> Authorized Access Only
                        </span>
                        <h3 class="heading-font fw-bold text-dark mb-1">Sign In to Your Account</h3>
                        <p class="text-muted small mb-0">
                            Enter the Email ID and Password provided by your NCC Administrator.
                        </p>
                    </div>

                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show py-2 small d-flex align-items-center" role="alert">
                            <i class="bi bi-check-circle-fill me-2"></i>
                            <div class="flex-grow-1">{{ session('success') }}</div>
                            <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show py-2 small d-flex align-items-center" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            <div class="flex-grow-1">{{ session('error') }}</div>
                            <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form action="{{ route('login.submit') }}" method="POST" novalidate>
                        @csrf

                        <!-- Email ID -->
                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold text-dark small">Login Email ID</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted"><i class="bi bi-envelope-fill"></i></span>
                                <input type="email"
                                       id="email"
                                       name="email"
                                       class="form-control form-control-lg fs-6 @error('email') is-invalid @enderror"
                                       placeholder="Enter your email address"
                                       value="{{ old('email') }}"
                                       autocomplete="username"
                                       autofocus
                                       required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Password -->
                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold text-dark small">Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted"><i class="bi bi-lock-fill"></i></span>
                                <input type="password"
                                       id="password"
                                       name="password"
                                       class="form-control form-control-lg fs-6 @error('password') is-invalid @enderror"
                                       placeholder="Enter your password"
                                       autocomplete="current-password"
                                       required>
                                <button class="btn btn-outline-secondary" type="button" id="togglePassword" title="Show/Hide Password">
                                    <i class="bi bi-eye" id="togglePasswordIcon"></i>
                                </button>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Remember Me -->
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                <label class="form-check-label small text-muted" for="remember">
                                    Keep me signed in
                                </label>
                            </div>
                            <span class="small text-muted">
                                <i class="bi bi-info-circle me-1"></i> Forgot? Contact Admin
                            </span>
                        </div>

                        <button type="submit" class="btn btn-ncc-login w-100 fs-6">
                            <i class="bi bi-box-arrow-in-right me-2"></i> Sign In
                        </button>
                    </form>

                    <div class="mt-4 pt-3 border-top text-center">
                        <small class="text-muted">
                            <i class="bi bi-shield-check text-success me-1"></i>
                            Accounts are issued and managed exclusively by the NCC Administrator.
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const toggleBtn = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const toggleIcon = document.getElementById('togglePasswordIcon');

        toggleBtn.addEventListener('click', function () {
            const isPassword = passwordInput.getAttribute('type') === 'password';
            passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
            toggleIcon.className = isPassword ? 'bi bi-eye-slash' : 'bi bi-eye';
        });
    </script>
</body>
</html>
