<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirm Password — {{ config('app.name') }}</title>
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
        <div style="font-size:2rem; margin-bottom:0.4rem;"><i class="bi bi-shield-check"></i></div>
        <h5 class="mb-0 fw-bold">Confirm Password</h5>
        <p class="mb-0 small" style="opacity:0.7;">{{ config('app.name') }}</p>
    </div>
    <div class="card-body p-4">
        <p class="text-muted small mb-3">
            This is a secure area. Please confirm your password before continuing.
        </p>
        <form method="POST" action="{{ route('password.confirm') }}">
            @csrf
            <div class="mb-4">
                <label for="password" class="form-label fw-semibold">Password</label>
                <input id="password" type="password"
                       class="form-control @error('password') is-invalid @enderror"
                       name="password" required autocomplete="current-password"
                       placeholder="••••••••">
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="d-grid">
                <button type="submit" class="btn btn-admin">
                    <i class="bi bi-check-lg me-1"></i> Confirm
                </button>
            </div>
        </form>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
