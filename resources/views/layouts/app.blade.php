<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'BookEase') – BookEase</title>
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
@stack('styles')
</head>
<body>
<div class="app-layout">

  {{-- Sidebar --}}
  <aside class="sidebar" id="sidebar">
    <div class="sidebar-logo">
      <div class="logo-icon">🏥</div>
      <div>
        <div class="logo-text">BookEase</div>
        <div class="logo-sub">{{ ucfirst(auth()->user()->role) }} Panel</div>
      </div>
    </div>

    <nav class="sidebar-nav">
      @if(auth()->user()->isAdmin())
        <div class="nav-section-label">Overview</div>
        <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
          <span class="nav-icon"><i class="fas fa-chart-pie"></i></span> Dashboard
        </a>
        <div class="nav-section-label">Management</div>
        <a href="{{ route('admin.users') }}" class="nav-item {{ request()->routeIs('admin.users') ? 'active' : '' }}">
          <span class="nav-icon"><i class="fas fa-users"></i></span> Users
        </a>
        <a href="{{ route('admin.providers') }}" class="nav-item {{ request()->routeIs('admin.providers') ? 'active' : '' }}">
          <span class="nav-icon"><i class="fas fa-user-md"></i></span> Providers
        </a>
        <a href="{{ route('admin.appointments') }}" class="nav-item {{ request()->routeIs('admin.appointments') ? 'active' : '' }}">
          <span class="nav-icon"><i class="fas fa-calendar-check"></i></span> Appointments
        </a>

      @elseif(auth()->user()->isProvider())
        <div class="nav-section-label">Overview</div>
        <a href="{{ route('provider.dashboard') }}" class="nav-item {{ request()->routeIs('provider.dashboard') ? 'active' : '' }}">
          <span class="nav-icon"><i class="fas fa-chart-line"></i></span> Dashboard
        </a>
        <div class="nav-section-label">Manage</div>
        <a href="{{ route('provider.profile.edit') }}" class="nav-item {{ request()->routeIs('provider.profile*') ? 'active' : '' }}">
          <span class="nav-icon"><i class="fas fa-user-circle"></i></span> My Profile
        </a>
        <a href="{{ route('provider.availability') }}" class="nav-item {{ request()->routeIs('provider.availability') ? 'active' : '' }}">
          <span class="nav-icon"><i class="fas fa-clock"></i></span> Availability
        </a>
        <a href="{{ route('provider.services') }}" class="nav-item {{ request()->routeIs('provider.services') ? 'active' : '' }}">
          <span class="nav-icon"><i class="fas fa-briefcase-medical"></i></span> Services
        </a>
        <a href="{{ route('provider.appointments') }}" class="nav-item {{ request()->routeIs('provider.appointments') ? 'active' : '' }}">
          <span class="nav-icon"><i class="fas fa-calendar-alt"></i></span> Appointments
        </a>

      @elseif(auth()->user()->isCustomer())
        <div class="nav-section-label">Overview</div>
        <a href="{{ route('customer.dashboard') }}" class="nav-item {{ request()->routeIs('customer.dashboard') ? 'active' : '' }}">
          <span class="nav-icon"><i class="fas fa-home"></i></span> Dashboard
        </a>
        <div class="nav-section-label">Booking</div>
        <a href="{{ route('customer.browse') }}" class="nav-item {{ request()->routeIs('customer.browse') ? 'active' : '' }}">
          <span class="nav-icon"><i class="fas fa-search"></i></span> Find Providers
        </a>
        <a href="{{ route('customer.history') }}" class="nav-item {{ request()->routeIs('customer.history') ? 'active' : '' }}">
          <span class="nav-icon"><i class="fas fa-history"></i></span> My Bookings
        </a>
      @endif
    </nav>

    <div class="sidebar-footer">
      <div class="sidebar-user">
        <img src="{{ auth()->user()->photoUrl() }}" alt="{{ auth()->user()->name }}">
        <div class="sidebar-user-info">
          <div class="name">{{ Str::limit(auth()->user()->name, 18) }}</div>
          <div class="role">{{ ucfirst(auth()->user()->role) }}</div>
        </div>
      </div>
      <form method="POST" action="{{ route('logout') }}" style="margin-top:10px;">
        @csrf
        <button type="submit" class="btn btn-ghost btn-sm w-full" style="justify-content:center;">
          <i class="fas fa-sign-out-alt"></i> Logout
        </button>
      </form>
    </div>
  </aside>

  {{-- Main Content --}}
  <div class="main-content">
    <div class="top-bar">
      <div class="d-flex align-center gap-2">
        <button class="btn btn-ghost btn-sm" id="sidebarToggle" style="display:none;">
          <i class="fas fa-bars"></i>
        </button>
        <span class="page-title">@yield('page-title', 'Dashboard')</span>
      </div>
      <div class="d-flex align-center gap-2">
        <span style="font-size:13px;color:var(--text-muted);">{{ now()->format('D, M j Y') }}</span>
      </div>
    </div>

    <div class="content-area fade-in-up">
      @if(session('success'))
        <div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
      @endif
      @if(session('error'))
        <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>
      @endif
      @if(session('info'))
        <div class="alert alert-info"><i class="fas fa-info-circle"></i> {{ session('info') }}</div>
      @endif
      @if($errors->any())
        <div class="alert alert-danger">
          <i class="fas fa-exclamation-triangle"></i>
          <div>@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>
        </div>
      @endif

      @yield('content')
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const toggle = document.getElementById('sidebarToggle');
  const sidebar = document.getElementById('sidebar');
  if (window.innerWidth <= 1024 && toggle) {
    toggle.style.display = 'flex';
    toggle.addEventListener('click', () => sidebar.classList.toggle('open'));
  }
  setTimeout(() => {
    document.querySelectorAll('.alert').forEach(a => {
      a.style.transition = 'opacity 0.5s';
      a.style.opacity = '0';
      setTimeout(() => a.remove(), 500);
    });
  }, 5000);
});
</script>
@stack('scripts')
</body>
</html>
