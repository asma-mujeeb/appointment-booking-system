@extends('layouts.app')
@section('title', 'Provider Dashboard')
@section('page-title', '📊 My Dashboard')

@push('styles')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endpush

@section('content')
@if(!$provider || !$provider->is_approved)
<div class="alert alert-warning" style="margin-bottom:24px;">
  <i class="fas fa-hourglass-half"></i>
  @if(!$provider) Your profile is incomplete. <a href="{{ route('provider.profile.edit') }}" style="font-weight:700;">Complete it now →</a>
  @else Your account is pending admin approval. You'll be able to manage bookings once approved.
  @endif
</div>
@endif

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
    <div><div class="stat-value">{{ $stats['approved'] }}</div><div class="stat-label">Approved</div></div>
  </div>
  <div class="stat-card" style="--stat-color:#1abc9c;">
    <div class="stat-icon"><i class="fas fa-calendar-day"></i></div>
    <div><div class="stat-value">{{ $stats['today'] }}</div><div class="stat-label">Today</div></div>
  </div>
  <div class="stat-card" style="--stat-color:#9b59b6;">
    <div class="stat-icon"><i class="fas fa-dollar-sign"></i></div>
    <div><div class="stat-value">${{ number_format($totalEarnings, 0) }}</div><div class="stat-label">Est. Revenue</div></div>
  </div>
</div>

<div class="grid-2 mb-4">
  <div class="card">
    <div class="card-header"><div class="card-title">📈 Monthly Overview</div></div>
    <div class="card-body"><canvas id="monthlyChart" height="200"></canvas></div>
  </div>
  <div class="card">
    <div class="card-header">
      <div class="card-title">📅 Upcoming Appointments</div>
      <a href="{{ route('provider.appointments') }}" class="btn btn-ghost btn-sm">View All →</a>
    </div>
    <div class="card-body" style="padding:0 24px 16px;">
      @forelse($upcoming as $appt)
      <div style="padding:14px 0;border-bottom:1px solid #f0f4f8;display:flex;align-items:center;justify-content:space-between;">
        <div style="display:flex;align-items:center;gap:10px;">
          <img src="{{ $appt->customer->photoUrl() }}" style="width:38px;height:38px;border-radius:50%;object-fit:cover;">
          <div>
            <div style="font-weight:600;font-size:14px;">{{ $appt->customer->name }}</div>
            <div style="font-size:12px;color:var(--text-muted);">{{ $appt->service->name }}</div>
            <div style="font-size:12px;color:var(--accent);font-weight:600;">{{ $appt->date->format('M d') }} · {{ substr($appt->start_time,0,5) }}</div>
          </div>
        </div>
        <div style="display:flex;flex-direction:column;gap:6px;align-items:flex-end;">
          <span class="badge {{ str_replace('badge-','',$appt->statusBadgeClass()) == 'warning' ? 'badge-warning' : ($appt->status=='approved'?'badge-success':'badge-warning') }}">{{ ucfirst($appt->status) }}</span>
          @if($appt->status === 'pending')
          <div style="display:flex;gap:4px;">
            <form method="POST" action="{{ route('provider.appointments.approve', $appt) }}">
              @csrf
              <button type="submit" class="btn btn-success btn-sm" title="Approve">✅</button>
            </form>
            <form method="POST" action="{{ route('provider.appointments.reject', $appt) }}">
              @csrf
              <button type="submit" class="btn btn-danger btn-sm" title="Reject">❌</button>
            </form>
          </div>
          @endif
        </div>
      </div>
      @empty
      <p style="text-align:center;color:var(--text-muted);padding:24px;">No upcoming appointments.</p>
      @endforelse
    </div>
  </div>
</div>

{{-- Quick Actions --}}
<div class="card">
  <div class="card-header"><div class="card-title">⚡ Quick Actions</div></div>
  <div class="card-body" style="display:flex;gap:12px;flex-wrap:wrap;">
    <a href="{{ route('provider.availability') }}" class="btn btn-primary"><i class="fas fa-clock"></i> Manage Slots</a>
    <a href="{{ route('provider.services') }}" class="btn btn-accent"><i class="fas fa-briefcase-medical"></i> Add Service</a>
    <a href="{{ route('provider.profile.edit') }}" class="btn btn-ghost"><i class="fas fa-edit"></i> Edit Profile</a>
    <a href="{{ route('provider.appointments') }}" class="btn btn-ghost"><i class="fas fa-list"></i> All Appointments</a>
  </div>
</div>
@endsection

@push('scripts')
<script>
const ctx = document.getElementById('monthlyChart').getContext('2d');
new Chart(ctx, {
  type: 'line',
  data: {
    labels: @json($monthlyLabels),
    datasets: [{
      label: 'Appointments',
      data: @json($monthlyData),
      borderColor: '#1abc9c',
      backgroundColor: 'rgba(26,188,156,0.12)',
      fill: true,
      tension: 0.4,
      pointBackgroundColor: '#1abc9c',
      pointRadius: 4,
    }]
  },
  options: {
    responsive: true,
    plugins: { legend: { display: false } },
    scales: { y: { beginAtZero: true, grid: { color: '#f0f4f8' } }, x: { grid: { display: false } } }
  }
});
</script>
@endpush
