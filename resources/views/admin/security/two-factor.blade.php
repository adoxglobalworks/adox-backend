@extends('layouts.admin.master')

@section('pageheader')
<div class="row mb-2">
  <div class="col-sm-6">
    <h1 class="m-0 text-dark fw-bold">Two-Factor Authentication</h1>
  </div>
  <div class="col-sm-6">
    <ol class="breadcrumb float-sm-right">
      <li class="breadcrumb-item"><a href="{{ url('admin') }}">Dashboard</a></li>
      <li class="breadcrumb-item active">Two-Factor Auth</li>
    </ol>
  </div>
</div>
@stop

@section('content')
<div class="row">
  <div class="col-lg-8">
    <div class="card card-outline card-primary shadow-sm">
      <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h3 class="card-title font-weight-bold mb-0">
          <i class="fas fa-shield-alt mr-2 text-primary"></i> Google Authenticator (TOTP)
        </h3>
        @if($user->hasTwoFactorEnabled())
          <span class="badge badge-success px-3 py-2">Enabled</span>
        @elseif(!empty($user->two_factor_secret))
          <span class="badge badge-warning px-3 py-2">Pending Confirmation</span>
        @else
          <span class="badge badge-secondary px-3 py-2">Disabled</span>
        @endif
      </div>

      <div class="card-body">
        @if(session('status'))
          <div class="alert alert-info">{{ session('status') }}</div>
        @endif

        @if(!$user->two_factor_secret)
          {{-- State 1: Disabled --}}
          <p class="text-muted">
            Add an extra layer of security to your admin account using Google Authenticator (or any TOTP app such as Authy, 1Password, or Apple Passwords).
          </p>
          <form method="POST" action="{{ route('admin.two-factor.enable') }}">
            @csrf
            <button type="submit" class="btn btn-primary">
              <i class="fas fa-qrcode mr-1"></i> Enable Two-Factor Authentication
            </button>
          </form>

        @elseif(!$user->hasTwoFactorEnabled())
          {{-- State 2: QR Code generated, waiting for confirmation --}}
          <p class="mb-3">
            <strong>Step 1:</strong> Scan this QR code with Google Authenticator.
          </p>
          <div class="p-3 bg-white border rounded d-inline-block mb-3">
            {!! $qrCodeSvg !!}
          </div>
          <p class="small text-muted mb-4">
            Or enter this setup key manually:<br>
            <code class="font-weight-bold" style="font-size: 1rem;">{{ $user->two_factor_secret }}</code>
          </p>

          <p class="mb-2">
            <strong>Step 2:</strong> Enter the 6-digit code shown in the app to confirm and activate 2FA.
          </p>
          <form method="POST" action="{{ route('admin.two-factor.confirm') }}" class="form-inline">
            @csrf
            <input type="text"
                   name="code"
                   inputmode="numeric"
                   maxlength="6"
                   class="form-control mr-2"
                   style="width: 160px; letter-spacing: 0.25em; font-weight: 600;"
                   placeholder="000000"
                   required
                   autofocus>
            <button type="submit" class="btn btn-primary">
              <i class="fas fa-check mr-1"></i> Confirm &amp; Enable
            </button>
          </form>

        @else
          {{-- State 3: Enabled and confirmed --}}
          <div class="alert alert-success">
            <i class="fas fa-check-circle mr-1"></i>
            Two-factor authentication is active (enabled on {{ $user->two_factor_confirmed_at->format('d M Y, h:i A') }}).
          </div>

          <h5 class="font-weight-bold mt-4">Recovery Codes</h5>
          <p class="text-muted small">
            Store these single-use recovery codes securely. Each code can be used once if you lose access to Google Authenticator.
          </p>

          @if(!empty($recoveryCodes))
            <div class="row bg-light border rounded p-3 mb-4">
              @foreach($recoveryCodes as $code)
                <div class="col-6 col-md-3 mb-2">
                  <code class="font-weight-bold">{{ $code }}</code>
                </div>
              @endforeach
            </div>
          @else
            <p class="text-warning small mb-3">All recovery codes have been used. Please regenerate a new set.</p>
          @endif

          <hr>

          <div class="row mt-3">
            <div class="col-md-6 mb-3">
              <h6 class="font-weight-bold">Regenerate Recovery Codes</h6>
              <form method="POST" action="{{ route('admin.two-factor.recovery-codes') }}">
                @csrf
                <div class="input-group input-group-sm">
                  <input type="password" name="password" class="form-control" placeholder="Current password" required>
                  <div class="input-group-append">
                    <button type="submit" class="btn btn-outline-primary">Regenerate</button>
                  </div>
                </div>
              </form>
            </div>

            <div class="col-md-6 mb-3">
              <h6 class="font-weight-bold text-danger">Disable Two-Factor Auth</h6>
              <form method="POST" action="{{ route('admin.two-factor.disable') }}" onsubmit="return confirm('Disable two-factor authentication for your account?');">
                @csrf
                @method('DELETE')
                <div class="input-group input-group-sm">
                  <input type="password" name="password" class="form-control" placeholder="Current password" required>
                  <div class="input-group-append">
                    <button type="submit" class="btn btn-danger">Disable 2FA</button>
                  </div>
                </div>
              </form>
            </div>
          </div>
        @endif
      </div>
    </div>
  </div>
</div>
@stop
