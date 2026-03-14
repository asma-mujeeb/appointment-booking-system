<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login – BookEase</title>
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<div class="auth-page">
  <div class="auth-hero">
    <div style="font-size:64px;margin-bottom:24px;">🏥</div>
    <h2>Welcome Back to BookEase</h2>
    <p>Your trusted platform for scheduling appointments with top-rated doctors, stylists, and consultants.</p>
    <div style="display:flex;gap:24px;margin-top:40px;flex-wrap:wrap;justify-content:center;">
      <div style="background:rgba(255,255,255,0.1);padding:16px 24px;border-radius:12px;text-align:center;">
        <div style="font-size:24px;font-weight:800;color:var(--accent);">10k+</div>
        <div style="font-size:13px;opacity:0.7;">Appointments</div>
      </div>
      <div style="background:rgba(255,255,255,0.1);padding:16px 24px;border-radius:12px;text-align:center;">
        <div style="font-size:24px;font-weight:800;color:var(--accent);">99%</div>
        <div style="font-size:13px;opacity:0.7;">Satisfaction</div>
      </div>
    </div>
  </div>

  <div class="auth-form-area">
    <div class="auth-form-card fade-in-up">
      <div class="auth-logo">
        <div class="logo-icon">🏥</div>
        <h1>BookEase</h1>
      </div>
      <div class="auth-title">Sign In</div>
      <p class="auth-subtitle">Don't have an account? <a href="{{ route('register') }}">Create one free</a></p>

      @if ($errors->any())
        <div class="alert alert-danger">
          @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
        </div>
      @endif

      {{-- Demo credentials --}}
      <div style="background:#f0f9ff;border-radius:10px;padding:14px;margin-bottom:20px;font-size:13px;border:1px solid #bae6fd;">
        <div style="font-weight:700;color:#0369a1;margin-bottom:6px;">🔑 Demo Credentials</div>
        <div style="color:#0369a1;">Admin: <strong>admin@bookease.com</strong></div>
        <div style="color:#0369a1;">Doctor: <strong>sarah@bookease.com</strong></div>
        <div style="color:#0369a1;">Customer: <strong>customer@bookease.com</strong></div>
        <div style="color:#6b7280;font-size:12px;margin-top:4px;">All passwords: <strong>password</strong></div>
      </div>

      <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="form-group">
          <label class="form-label">Email Address</label>
          <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="you@example.com" required autofocus>
        </div>
        <div class="form-group">
          <label class="form-label">Password</label>
          <input type="password" name="password" class="form-control" placeholder="••••••••" required>
        </div>
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;font-size:13px;">
          <label style="display:flex;align-items:center;gap:6px;cursor:pointer;">
            <input type="checkbox" name="remember"> Remember me
          </label>
          @if (Route::has('password.request'))
            <a href="{{ route('password.request') }}">Forgot password?</a>
          @endif
        </div>
        <button type="submit" class="btn btn-primary btn-block btn-lg">
          <i class="fas fa-sign-in-alt"></i> Sign In
        </button>
      </form>
    </div>
  </div>
</div>
</body>
</html>
