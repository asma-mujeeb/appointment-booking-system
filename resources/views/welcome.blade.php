<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>BookEase – Modern Appointment Booking</title>
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
{{-- Public Navbar --}}
<nav style="position:fixed;top:0;left:0;right:0;z-index:200;background:rgba(13,33,55,0.95);backdrop-filter:blur(10px);padding:16px 48px;display:flex;align-items:center;justify-content:space-between;">
  <div style="display:flex;align-items:center;gap:12px;">
    <div style="width:40px;height:40px;background:var(--accent);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:18px;">🏥</div>
    <span style="font-size:20px;font-weight:800;color:white;">BookEase</span>
  </div>
  <div style="display:flex;gap:12px;">
    @auth
      <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : (auth()->user()->isProvider() ? route('provider.dashboard') : route('customer.dashboard')) }}" class="btn btn-accent btn-sm">Go to Dashboard</a>
    @else
      <a href="{{ route('login') }}" class="btn btn-outline btn-sm" style="border-color:rgba(255,255,255,0.4);color:white;">Login</a>
      <a href="{{ route('register') }}" class="btn btn-accent btn-sm">Get Started</a>
    @endauth
  </div>
</nav>

{{-- Hero --}}
<section class="hero-section" style="padding-top:80px;">
  <div style="position:relative;z-index:1;max-width:800px;margin:auto;animation:fadeInUp 0.8s ease;">
    <div style="display:inline-flex;align-items:center;gap:8px;background:rgba(26,188,156,0.15);border:1px solid rgba(26,188,156,0.3);padding:6px 16px;border-radius:50px;color:var(--accent);font-size:13px;font-weight:600;margin-bottom:20px;">
      ✨ Trusted by 10,000+ patients & clients
    </div>
    <h1>Book Appointments<br>with <span>Top Professionals</span></h1>
    <p>Connect with doctors, stylists, and consultants instantly. Smart scheduling, zero hassle.</p>
    <div class="hero-btns">
      <a href="{{ route('register') }}" class="btn btn-accent btn-lg">
        <i class="fas fa-calendar-plus"></i> Book Now – It's Free
      </a>
      <a href="{{ route('login') }}" class="btn btn-lg" style="background:rgba(255,255,255,0.15);color:white;border:2px solid rgba(255,255,255,0.3);">
        <i class="fas fa-sign-in-alt"></i> Sign In
      </a>
    </div>
    <div style="display:flex;gap:32px;justify-content:center;margin-top:40px;">
      <div style="text-align:center;color:rgba(255,255,255,0.8);">
        <div style="font-size:32px;font-weight:800;color:var(--accent);">50+</div>
        <div style="font-size:13px;">Specialists</div>
      </div>
      <div style="text-align:center;color:rgba(255,255,255,0.8);">
        <div style="font-size:32px;font-weight:800;color:var(--accent);">10k+</div>
        <div style="font-size:13px;">Appointments</div>
      </div>
      <div style="text-align:center;color:rgba(255,255,255,0.8);">
        <div style="font-size:32px;font-weight:800;color:var(--accent);">4.9★</div>
        <div style="font-size:13px;">Rating</div>
      </div>
    </div>
  </div>
</section>

{{-- Features --}}
<section style="padding:80px 48px;background:white;">
  <div style="max-width:1100px;margin:auto;">
    <div style="text-align:center;margin-bottom:48px;">
      <h2 style="font-size:36px;margin-bottom:12px;">Why Choose <span style="color:var(--accent);">BookEase?</span></h2>
      <a href="{{ route('register') }}" style="text-decoration:none; display:inline-block;">
        <p style="color:var(--text-muted);font-size:16px; transition:color 0.2sease;" onmouseover="this.style.color='var(--accent)'; this.style.textDecoration='underline';" onmouseout="this.style.color='var(--text-muted)'; this.style.textDecoration='none';">Everything you need for seamless appointment management <span>&rarr;</span></p>
      </a>
    </div>
    <div class="features-grid">
      <a href="{{ route('register') }}" style="text-decoration:none;color:inherit;outline:none;" class="feature-card-link">
        <div class="feature-card" style="cursor:pointer;transition:all 0.3s ease;" onmouseover="this.style.transform='translateY(-5px)';" onmouseout="this.style.transform='none';">
          <span class="feature-icon">📅</span>
          <div class="feature-title">Smart Scheduling</div>
          <p class="feature-desc">Real-time availability calendar with instant slot booking and confirmation.</p>
        </div>
      </a>
      <div class="feature-card"><span class="feature-icon">🔒</span><div class="feature-title">Double-Booking Free</div><p class="feature-desc">Advanced conflict prevention ensures each time slot is unique per provider.</p></div>
      <div class="feature-card"><span class="feature-icon">📧</span><div class="feature-title">Email Notifications</div><p class="feature-desc">Automatic emails on booking, approval, rejection, and reminders.</p></div>
      <div class="feature-card"><span class="feature-icon">📊</span><div class="feature-title">Analytics Dashboard</div><p class="feature-desc">Rich insights for admins and providers with performance charts.</p></div>
      <div class="feature-card"><span class="feature-icon">🔄</span><div class="feature-title">Reschedule & Cancel</div><p class="feature-desc">Flexible management — reschedule or cancel anytime with one click.</p></div>
      <div class="feature-card"><span class="feature-icon">📱</span><div class="feature-title">Fully Responsive</div><p class="feature-desc">Beautiful on any device — desktop, tablet, or mobile.</p></div>
    </div>
  </div>
</section>

{{-- CTA --}}
<section style="background:var(--sidebar-bg);padding:80px 48px;text-align:center;">
  <h2 style="color:white;font-size:36px;margin-bottom:16px;">Ready to simplify your bookings?</h2>
  <p style="color:rgba(255,255,255,0.7);font-size:16px;margin-bottom:32px;">Join thousands of professionals and customers who trust BookEase.</p>
  <a href="{{ route('register') }}" class="btn btn-accent btn-lg">Create Free Account <i class="fas fa-arrow-right"></i></a>
</section>

<footer style="background:#0d2137;color:rgba(255,255,255,0.5);text-align:center;padding:24px;">
  &copy; {{ date('Y') }} BookEase – Appointment Booking Platform. Built with ❤️ using Laravel.
</footer>
</body>
</html>
