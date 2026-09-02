<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password — {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background:#f0f2f5; min-height:100vh; display:flex; align-items:center; justify-content:center; }
        .auth-card { max-width:420px; width:100%; border:none; border-radius:16px; box-shadow:0 8px 40px rgba(0,0,0,0.10); background:#fff; }
        .auth-brand { background:linear-gradient(135deg,#1a1a2e 0%,#0f3460 100%); border-radius:16px 16px 0 0; padding:1.5rem; text-align:center; color:#fff; }
        .btn-admin { background:linear-gradient(135deg,#1a1a2e 0%,#0f3460 100%); border:none; color:#fff; font-weight:600; }
        .btn-admin:hover { opacity:0.9; color:#fff; }
        .form-control:focus { border-color:#0f3460; box-shadow:0 0 0 .2rem rgba(15,52,96,.15); }
    </style>
</head>
<body>
<div class="auth-card card">
    <div class="auth-brand">
        <div style="font-size:2rem; margin-bottom:0.4rem;"><i class="bi bi-key-fill"></i></div>
        <h5 class="mb-0 fw-bold">Forgot Password</h5>
        <p class="mb-0 small" style="opacity:0.7;">{{ config('app.name') }}</p>
    </div>
    <div class="card-body p-4">
        <p class="text-muted small mb-3">
            Enter your email address and we'll send you a password reset link.
        </p>

        @if (session('status'))
            <div class="alert alert-success small">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label fw-semibold">Email address</label>
                <input id="email" type="email"
                       class="form-control @error('email') is-invalid @enderror"
                       name="email" value="{{ old('email') }}" required autofocus
                       placeholder="admin@example.com">
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="d-flex justify-content-between align-items-center">
                <a href="{{ route('login') }}" class="text-decoration-none small">← Back to Login</a>
                <button type="submit" class="btn btn-admin px-4">
                    <i class="bi bi-envelope me-1"></i> Send Reset Link
                </button>
            </div>
        </form>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
