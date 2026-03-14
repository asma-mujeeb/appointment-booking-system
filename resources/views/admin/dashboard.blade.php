@extends('layouts.app')
@section('title', 'Admin Dashboard')
@section('page-title', '📊 Admin Dashboard')

@push('styles')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endpush

@section('content')
{{-- Stats Row --}}
<div class="stats-grid">
  <div class="stat-card" style="--stat-color:#0f4c75;">
    <div class="stat-icon"><i class="fas fa-users"></i></div>
    <div><div class="stat-value">{{ $totalUsers }}</div><div class="stat-label">Customers</div></div>
  </div>
  <div class="stat-card" style="--stat-color:#1abc9c;">
    <div class="stat-icon"><i class="fas fa-user-md"></i></div>
    <div><div class="stat-value">{{ $totalProviders }}</div><div class="stat-label">Providers</div></div>
  </div>
  <div class="stat-card" style="--stat-color:#f39c12;">
    <div class="stat-icon"><i class="fas fa-hourglass-half"></i></div>
    <div><div class="stat-value">{{ $pendingProviders }}</div><div class="stat-label">Pending Approvals</div></div>
  </div>
  <div class="stat-card" style="--stat-color:#9b59b6;">
    <div class="stat-icon"><i class="fas fa-calendar-check"></i></div>
    <div><div class="stat-value">{{ $totalAppointments }}</div><div class="stat-label">Total Appointments</div></div>
  </div>
  <div class="stat-card" style="--stat-color:#e74c3c;">
    <div class="stat-icon"><i class="fas fa-clock"></i></div>
    <div><div class="stat-value">{{ $pendingAppointments }}</div><div class="stat-label">Pending Bookings</div></div>
  </div>
  <div class="stat-card" style="--stat-color:#27ae60;">
    <div class="stat-icon"><i class="fas fa-calendar-day"></i></div>
    <div><div class="stat-value">{{ $todayAppointments }}</div><div class="stat-label">Today</div></div>
  </div>
</div>

{{-- Charts Row --}}
<div class="grid-2 mb-4">
  <div class="card">
    <div class="card-header"><div class="card-title">📈 Monthly Appointments</div></div>
    <div class="card-body"><canvas id="monthlyChart" height="200"></canvas></div>
  </div>
  <div class="card">
    <div class="card-header"><div class="card-title">🏆 Top Providers</div></div>
    <div class="card-body">
      @foreach($topProviders as $p)
      <div style="display:flex;align-items:center;justify-content:space-between;padding:10px 0;border-bottom:1px solid #f0f4f8;">
        <div style="display:flex;align-items:center;gap:10px;">
          <img src="{{ $p->user->photoUrl() }}" style="width:36px;height:36px;border-radius:50%;object-fit:cover;">
          <div>
            <div style="font-weight:600;font-size:14px;">{{ $p->user->name }}</div>
            <div style="font-size:12px;color:var(--text-muted);">{{ $p->specialization }}</div>
          </div>
        </div>
        <span class="badge badge-primary">{{ $p->appointments_count }} bookings</span>
      </div>
      @endforeach
      @if($topProviders->isEmpty())
        <p class="text-muted" style="text-align:center;padding:20px;">No provider data yet.</p>
      @endif
    </div>
  </div>
</div>

{{-- Recent Appointments --}}
<div class="card">
  <div class="card-header">
    <div class="card-title">🗂 Recent Appointments</div>
    <a href="{{ route('admin.appointments') }}" class="btn btn-ghost btn-sm">View All →</a>
  </div>
  <div class="card-body p-4">
    <div class="table-container">
      <table>
        <thead>
          <tr>
            <th>Customer</th><th>Provider</th><th>Service</th><th>Date & Time</th><th>Status</th>
          </tr>
        </thead>
        <tbody>
          @forelse($recentAppointments as $appt)
          <tr>
            <td>
              <div style="font-weight:600;">{{ $appt->customer->name }}</div>
              <div style="font-size:12px;color:var(--text-muted);">{{ $appt->customer->email }}</div>
            </td>
            <td>{{ $appt->provider->user->name }}</td>
            <td>{{ $appt->service->name }}</td>
            <td>
              <div>{{ $appt->date->format('M d, Y') }}</div>
              <div style="font-size:12px;color:var(--text-muted);">{{ substr($appt->start_time,0,5) }} – {{ substr($appt->end_time,0,5) }}</div>
            </td>
            <td><span class="badge badge-{{ str_replace(['badge-','success','danger','warning','info','secondary','primary'],['','success','danger','warning','info','secondary','primary'],$appt->statusBadgeClass()) }}">{{ $appt->statusIcon() }} {{ ucfirst($appt->status) }}</span></td>
          </tr>
          @empty
          <tr><td colspan="5" style="text-align:center;color:var(--text-muted);padding:24px;">No appointments yet.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
const ctx = document.getElementById('monthlyChart').getContext('2d');
new Chart(ctx, {
  type: 'bar',
  data: {
    labels: @json($monthlyLabels),
    datasets: [{
      label: 'Appointments',
      data: @json($monthlyData),
      backgroundColor: 'rgba(26,188,156,0.7)',
      borderColor: '#1abc9c',
      borderWidth: 2,
      borderRadius: 8,
    }]
  },
  options: {
    responsive: true,
    plugins: { legend: { display: false } },
    scales: {
      y: { beginAtZero: true, grid: { color: '#f0f4f8' } },
      x: { grid: { display: false } }
    }
  }
});
</script>
@endpush
