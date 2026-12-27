<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Two-Factor Authentication — {{ config('app.name', 'Adox Global') }} Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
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
            padding: 16px;
        }
        .challenge-card {
            width: 100%;
            max-width: 420px;
            background: #ffffff;
            border: 1px solid #e8ebf2;
            border-radius: 12px;
            box-shadow: 0 12px 32px rgba(17, 24, 52, 0.08);
        }
        .btn-adox {
            background: linear-gradient(90deg, #3067ff 0%, #7968e8 100%);
            border: none;
            color: #fff;
        }
        .btn-adox:hover {
            background: linear-gradient(90deg, #2054e2 0%, #6552e0 100%);
            color: #fff;
        }
        .form-control:focus {
            border-color: #3067ff;
            box-shadow: 0 0 0 0.25rem rgba(48, 103, 255, 0.15);
        }
    </style>
</head>
<body>
    <div class="challenge-card p-4">
        <div class="text-center mb-4">
            <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3"
                 style="width:56px;height:56px;background:rgba(48,103,255,0.1);color:#3067ff;">
                <i class="bi bi-shield-lock fs-3"></i>
            </div>
            <h4 class="fw-bold mb-1">Two-Factor Verification</h4>
            <p class="text-muted small mb-0" id="challengeSubtitle">
                Enter the 6-digit code from Google Authenticator.
            </p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger py-2 small">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('two-factor.challenge.store') }}">
            @csrf

            <div id="totpGroup" class="mb-3">
                <label for="code" class="form-label small fw-semibold">Authentication Code</label>
                <input type="text"
                       id="code"
                       name="code"
                       inputmode="numeric"
                       autocomplete="one-time-code"
                       maxlength="6"
                       class="form-control form-control-lg text-center fw-bold"
                       style="letter-spacing: 0.3em;"
                       placeholder="000000"
                       autofocus>
            </div>

            <div id="recoveryGroup" class="mb-3 d-none">
                <label for="recovery_code" class="form-label small fw-semibold">Recovery Code</label>
                <input type="text"
                       id="recovery_code"
                       name="recovery_code"
                       class="form-control form-control-lg text-center font-monospace"
                       placeholder="XXXXX-XXXXX">
            </div>

            <button type="submit" class="btn btn-adox w-100 py-2 fw-semibold">
                Verify &amp; Sign In
            </button>
        </form>

        <div class="text-center mt-3">
            <button type="button" class="btn btn-link btn-sm text-decoration-none" id="toggleRecovery" style="color:#3067ff;">
                Use a recovery code instead
            </button>
        </div>

        <div class="text-center mt-2">
            <a href="{{ route('login') }}" class="small text-muted text-decoration-none">
                &larr; Back to login
            </a>
        </div>
    </div>

    <script>
        const toggleBtn = document.getElementById('toggleRecovery');
        const totpGroup = document.getElementById('totpGroup');
        const recoveryGroup = document.getElementById('recoveryGroup');
        const subtitle = document.getElementById('challengeSubtitle');
        const codeInput = document.getElementById('code');
        const recoveryInput = document.getElementById('recovery_code');
        let usingRecovery = false;

        toggleBtn.addEventListener('click', () => {
            usingRecovery = !usingRecovery;
            if (usingRecovery) {
                totpGroup.classList.add('d-none');
                recoveryGroup.classList.remove('d-none');
                codeInput.value = '';
                recoveryInput.focus();
                subtitle.textContent = 'Enter one of your single-use recovery codes.';
                toggleBtn.textContent = 'Use Google Authenticator code instead';
            } else {
                recoveryGroup.classList.add('d-none');
                totpGroup.classList.remove('d-none');
                recoveryInput.value = '';
                codeInput.focus();
                subtitle.textContent = 'Enter the 6-digit code from Google Authenticator.';
                toggleBtn.textContent = 'Use a recovery code instead';
            }
        });
    </script>
</body>
</html>
