@extends('layouts.app')
@section('title', 'My Dashboard')
@section('page-title', '🏠 My Dashboard')

@section('content')
<div class="stats-grid">
  <div class="stat-card" style="--stat-color:#0f4c75;">
    <div class="stat-icon"><i class="fas fa-calendar-alt"></i></div>
    <div><div class="stat-value">{{ $stats['total'] }}</div><div class="stat-label">Total Bookings</div></div>
  </div>
  <div class="stat-card" style="--stat-color:#f39c12;">
    <div class="stat-icon"><i class="fas fa-hourglass-half"></i></div>
    <div><div class="stat-value">{{ $stats['pending'] }}</div><div class="stat-label">Pending</div></div>
  </div>
  <div class="stat-card" style="--stat-color:#27ae60;">
    <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
    <div><div class="stat-value">{{ $stats['approved'] }}</div><div class="stat-label">Confirmed</div></div>
  </div>
  <div class="stat-card" style="--stat-color:#9b59b6;">
    <div class="stat-icon"><i class="fas fa-star"></i></div>
    <div><div class="stat-value">{{ $stats['completed'] }}</div><div class="stat-label">Completed</div></div>
  </div>
</div>

<div class="grid-2 mb-4">
  {{-- Upcoming --}}
  <div class="card">
    <div class="card-header">
      <div class="card-title">📅 Upcoming Appointments</div>
      <a href="{{ route('customer.history') }}" class="btn btn-ghost btn-sm">View All →</a>
    </div>
    <div class="card-body" style="padding:0 24px 16px;">
      @forelse($upcoming as $appt)
      <div style="padding:14px 0;border-bottom:1px solid #f0f4f8;">
        <div style="display:flex;align-items:center;justify-content:space-between;">
          <div style="display:flex;align-items:center;gap:10px;">
            <img src="{{ $appt->provider->photoUrl() }}" style="width:40px;height:40px;border-radius:50%;object-fit:cover;">
            <div>
              <div style="font-weight:700;font-size:14px;">{{ $appt->provider->user->name }}</div>
              <div style="font-size:12px;color:var(--text-muted);">{{ $appt->service->name }}</div>
              <div style="font-size:12px;color:var(--accent);font-weight:600;">
                <i class="fas fa-calendar-alt"></i> {{ $appt->date->format('M d, Y') }} &nbsp;
                <i class="fas fa-clock"></i> {{ substr($appt->start_time,0,5) }}
              </div>
            </div>
          </div>
          <div style="display:flex;flex-direction:column;gap:6px;align-items:flex-end;">
            <span class="badge {{ $appt->statusBadgeClass() }}">{{ $appt->statusIcon() }} {{ ucfirst($appt->status) }}</span>
            @if(in_array($appt->status, ['pending','approved']))
            <form method="POST" action="{{ route('customer.appointments.cancel', $appt) }}" onsubmit="return confirm('Cancel this appointment?')">
              @csrf
              <button type="submit" class="btn btn-danger btn-sm">Cancel</button>
            </form>
            @endif
            @if($appt->status === 'approved')
            <a href="{{ route('customer.appointments.ics', $appt) }}" class="btn btn-ghost btn-sm"><i class="fas fa-calendar-plus"></i> Add to Calendar</a>
            @endif
          </div>
        </div>
      </div>
      @empty
      <div style="text-align:center;padding:32px;color:var(--text-muted);">
        <div style="font-size:40px;margin-bottom:12px;">📅</div>
        <p>No upcoming appointments</p>
        <a href="{{ route('customer.browse') }}" class="btn btn-accent btn-sm mt-3">Book Now</a>
      </div>
      @endforelse
    </div>
  </div>

  {{-- Recent History --}}
  <div class="card">
    <div class="card-header">
      <div class="card-title">📂 Recent History</div>
      <a href="{{ route('customer.history') }}" class="btn btn-ghost btn-sm">View All →</a>
    </div>
    <div class="card-body" style="padding:0 24px 16px;">
      @forelse($recentHistory as $appt)
      <div style="padding:12px 0;border-bottom:1px solid #f0f4f8;display:flex;align-items:center;justify-content:space-between;">
        <div>
          <div style="font-weight:600;font-size:14px;">{{ $appt->provider->user->name }}</div>
          <div style="font-size:12px;color:var(--text-muted);">{{ $appt->service->name }} · {{ $appt->date->format('M d, Y') }}</div>
        </div>
        <span class="badge {{ $appt->statusBadgeClass() }}">{{ $appt->statusIcon() }} {{ ucfirst($appt->status) }}</span>
      </div>
      @empty
      <p style="text-align:center;color:var(--text-muted);padding:32px;">No past appointments yet.</p>
      @endforelse
    </div>
  </div>
</div>

{{-- CTA --}}
<div class="card" style="background:var(--sidebar-bg);color:white;">
  <div class="card-body" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:16px;">
    <div>
      <h3 style="color:white;font-size:20px;">Ready to book your next appointment?</h3>
      <p style="color:rgba(255,255,255,0.7);">Browse our top-rated doctors, stylists, and consultants.</p>
    </div>
    <a href="{{ route('customer.browse') }}" class="btn btn-accent btn-lg">
      <i class="fas fa-search"></i> Find Providers
    </a>
  </div>
</div>
@endsection
