<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register – BookEase</title>
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<div class="auth-page">
  <div class="auth-hero">
    <div style="font-size:64px;margin-bottom:24px;">✨</div>
    <h2>Join BookEase Today</h2>
    <p>Create your account and start booking appointments with top professionals — or list yourself as a provider.</p>
    <div style="margin-top:32px;display:flex;flex-direction:column;gap:12px;text-align:left;max-width:300px;">
      <div style="background:rgba(255,255,255,0.1);padding:14px 18px;border-radius:10px;display:flex;align-items:center;gap:12px;">
        <span style="font-size:24px;">👤</span>
        <div><div style="font-weight:700;color:white;">Customer</div><div style="font-size:12px;opacity:0.65;">Book appointments anytime</div></div>
      </div>
      <div style="background:rgba(26,188,156,0.2);border:1px solid rgba(26,188,156,0.4);padding:14px 18px;border-radius:10px;display:flex;align-items:center;gap:12px;">
        <span style="font-size:24px;">🏥</span>
        <div><div style="font-weight:700;color:white;">Provider</div><div style="font-size:12px;opacity:0.65;">Manage clients & schedule</div></div>
      </div>
    </div>
  </div>

  <div class="auth-form-area">
    <div class="auth-form-card fade-in-up">
      <div class="auth-logo">
        <div class="logo-icon">🏥</div>
        <h1>BookEase</h1>
      </div>
      <div class="auth-title">Create Account</div>
      <p class="auth-subtitle">Already registered? <a href="{{ route('login') }}">Sign in here</a></p>

      @if ($errors->any())
        <div class="alert alert-danger">
          @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
        </div>
      @endif

      <form method="POST" action="{{ route('register') }}">
        @csrf

        {{-- Role Selector --}}
        <div class="form-group">
          <label class="form-label">I am a</label>
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
            <label id="role-customer" style="cursor:pointer;">
              <input type="radio" name="role" value="customer" {{ old('role','customer')==='customer' ? 'checked' : '' }} style="display:none;" onchange="updateRole(this)">
              <div class="role-card {{ old('role','customer')==='customer' ? 'selected' : '' }}" style="border:2px solid #e2e8f0;border-radius:10px;padding:14px;text-align:center;transition:all 0.2s;">
                <div style="font-size:28px;">👤</div>
                <div style="font-weight:700;font-size:14px;">Customer</div>
                <div style="font-size:11px;color:var(--text-muted);">Book appointments</div>
              </div>
            </label>
            <label id="role-provider" style="cursor:pointer;">
              <input type="radio" name="role" value="provider" {{ old('role')==='provider' ? 'checked' : '' }} style="display:none;" onchange="updateRole(this)">
              <div class="role-card {{ old('role')==='provider' ? 'selected' : '' }}" style="border:2px solid #e2e8f0;border-radius:10px;padding:14px;text-align:center;transition:all 0.2s;">
                <div style="font-size:28px;">🏥</div>
                <div style="font-weight:700;font-size:14px;">Provider</div>
                <div style="font-size:11px;color:var(--text-muted);">Manage schedule</div>
              </div>
            </label>
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">Full Name</label>
          <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Dr. John Smith" required>
        </div>
        <div class="form-group">
          <label class="form-label">Email Address</label>
          <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="you@example.com" required>
        </div>
        <div class="form-group">
          <label class="form-label">Phone Number <span style="color:var(--text-muted);font-weight:400;">(optional)</span></label>
          <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="+1 234 567 8901">
        </div>
        <div class="grid-2">
          <div class="form-group">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Min 8 chars" required>
          </div>
          <div class="form-group">
            <label class="form-label">Confirm Password</label>
            <input type="password" name="password_confirmation" class="form-control" placeholder="Repeat password" required>
          </div>
        </div>

        <button type="submit" class="btn btn-accent btn-block btn-lg">
          <i class="fas fa-user-plus"></i> Create Account
        </button>
      </form>
    </div>
  </div>
</div>

<style>
.role-card.selected { border-color: var(--accent) !important; background: rgba(26,188,156,0.08); }
</style>
<script>
function updateRole(radio) {
  document.querySelectorAll('.role-card').forEach(c => c.classList.remove('selected'));
  radio.closest('label').querySelector('.role-card').classList.add('selected');
}
document.querySelectorAll('input[name="role"]').forEach(r => {
  if (r.checked) updateRole(r);
});
</script>
</body>
</html>
