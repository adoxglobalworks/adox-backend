
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In — {{ config('app.name', 'Adox Global') }} Admin Portal</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #f6f7fb 0%, #eef2ff 50%, #f5f3ff 100%);
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            color: #0c1222;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            width: 100%;
            max-width: 400px;
            background: #ffffff;
            border: 1px solid #e8ebf2;
            border-radius: 12px;
            box-shadow: 0 12px 32px rgba(17, 24, 52, 0.08);
        }

        .brand-logo {
            display: block;
            width: auto;
            max-width: 180px;
            max-height: 150px;
            margin: 0 auto;
        }

        .btn-navy {
            background: linear-gradient(90deg, #3067ff 0%, #7968e8 100%);
            border: none;
            color: #ffffff;
        }

        .btn-navy:hover,
        .btn-navy:focus {
            background: linear-gradient(90deg, #2054e2 0%, #6552e0 100%);
            color: #ffffff;
        }

        .text-navy {
            color: #0c1222;
        }

        .text-gold {
            color: #3067ff;
        }

        .border-gold {
            border-color: #3067ff !important;
        }

        .form-control:focus {
            border-color: #3067ff;
            box-shadow: 0 0 0 0.25rem rgba(48, 103, 255, 0.15);
        }

        .form-check-input:checked {
            background-color: #3067ff;
            border-color: #3067ff;
        }

        .forgot-link {
            color: #3067ff;
            transition: color 0.15s ease-in-out;
        }

        .forgot-link:hover {
            color: #2054e2;
        }
    </style>
</head>

<body>

<div class="container d-flex justify-content-center align-items-center min-vh-100 py-5">
    <div class="login-card p-4 p-md-5">

        <!-- Logo Section -->
        <div class="text-center">
            <img
                src="{{ asset('assets-admin/logo_colour.png') }}"
                alt="{{ config('app.name', 'Adox Global') }}"
                class="brand-logo mb-2"
            >
        </div>

        <!-- Session Status Alert -->
        @if (session('status'))
            <div class="alert alert-success py-2 px-3 mb-4 small d-flex align-items-center" role="alert">
                <i class="bi bi-check-circle-fill me-2 text-success"></i>
                <div>{{ session('status') }}</div>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" id="loginForm">
            @csrf

            <!-- Email Address -->
            <div class="mb-3">
                <label for="email" class="form-label small fw-semibold text-secondary">
                    Email Address
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="email"
                    placeholder="name@adox.in"
                    class="form-control form-control-sm @error('email') is-invalid @enderror"
                >

                @error('email')
                    <div class="invalid-feedback small mt-1">
                        <i class="bi bi-exclamation-circle-fill me-1"></i>
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <!-- Password -->
            <div class="mb-3">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <label for="password" class="form-label small fw-semibold text-secondary mb-0">
                        Password
                    </label>

                    @if (Route::has('password.request'))
                        <a
                            href="{{ route('password.request') }}"
                            class="text-decoration-none forgot-link small"
                            style="font-size: 0.8rem;"
                        >
                            Forgot password?
                        </a>
                    @endif
                </div>

                <div class="input-group input-group-sm">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="••••••••"
                        class="form-control @error('password') is-invalid @enderror"
                    >

                    <button
                        class="btn btn-outline-secondary border-start-0"
                        type="button"
                        id="togglePasswordBtn"
                        style="border-color: #dee2e6; background-color: #fff;"
                    >
                        <i class="bi bi-eye-slash" id="togglePasswordIcon"></i>
                    </button>

                    @error('password')
                        <div class="invalid-feedback small mt-1 w-100">
                            <i class="bi bi-exclamation-circle-fill me-1"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>
            </div>

            <!-- Remember Me -->
            <div class="form-check mb-4">
                <input
                    class="form-check-input"
                    type="checkbox"
                    name="remember"
                    id="remember"
                >

                <label
                    class="form-check-label text-secondary small"
                    style="user-select: none;"
                    for="remember"
                >
                    Keep me signed in
                </label>
            </div>

            <!-- Submit Button -->
            <button
                type="submit"
                class="btn btn-navy btn-sm w-100 py-2 fw-semibold d-flex align-items-center justify-content-center gap-2"
                id="submitBtn"
            >
                <span
                    class="spinner-border spinner-border-sm d-none"
                    id="submitSpinner"
                    role="status"
                    aria-hidden="true"
                ></span>

                <span id="submitBtnText">Sign In</span>
            </button>
        </form>

        <!-- Footer -->
        <div
            class="text-center mt-4 pt-3 border-top"
            style="border-top: 1px solid #dee2e6 !important;"
        >
            <p
                class="text-muted small mb-0"
                style="font-size: 0.72rem;"
            >
                © {{ date('Y') }} Adox Global Pvt Ltd. All rights reserved.
            </p>
        </div>

    </div>
</div>

<script>
    // Show/hide password
    const togglePasswordBtn = document.getElementById('togglePasswordBtn');
    const passwordInput = document.getElementById('password');
    const togglePasswordIcon = document.getElementById('togglePasswordIcon');

    togglePasswordBtn.addEventListener('click', function () {
        const type = passwordInput.getAttribute('type') === 'password'
            ? 'text'
            : 'password';

        passwordInput.setAttribute('type', type);

        if (type === 'text') {
            togglePasswordIcon.classList.remove('bi-eye-slash');
            togglePasswordIcon.classList.add('bi-eye');
        } else {
            togglePasswordIcon.classList.remove('bi-eye');
            togglePasswordIcon.classList.add('bi-eye-slash');
        }
    });

    // Form submission spinner
    document.getElementById('loginForm').addEventListener('submit', function () {
        const submitBtn = document.getElementById('submitBtn');
        const submitSpinner = document.getElementById('submitSpinner');
        const submitBtnText = document.getElementById('submitBtnText');

        submitBtn.disabled = true;
        submitSpinner.classList.remove('d-none');
        submitBtnText.textContent = 'Signing in...';
    });
</script>

</body>
</html>

