@extends('layouts.app')
@section('title', 'All Appointments')
@section('page-title', '📅 All Appointments')

@section('content')
{{-- Filter --}}
<div class="card mb-4">
  <div class="card-body" style="display:flex;gap:12px;flex-wrap:wrap;align-items:center;">
    <form method="GET" style="display:flex;gap:10px;flex-wrap:wrap;">
      <select name="status" class="form-control" style="width:180px;">
        <option value="">All Statuses</option>
        @foreach(['pending','approved','rejected','cancelled','rescheduled','completed'] as $s)
          <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
        @endforeach
      </select>
      <input type="date" name="date" class="form-control" value="{{ request('date') }}" style="width:180px;">
      <button type="submit" class="btn btn-primary">Filter</button>
      <a href="{{ route('admin.appointments') }}" class="btn btn-ghost">Reset</a>
    </form>
  </div>
</div>

{{-- Table --}}
<div class="card">
  <div class="card-header">
    <div class="card-title">Appointments <span class="badge badge-primary">{{ $appointments->total() }}</span></div>
  </div>
  <div class="card-body p-0">
    <div class="table-container">
      <table>
        <thead>
          <tr>
            <th>Customer</th>
            <th>Provider</th>
            <th>Service</th>
            <th>Date & Time</th>
            <th>Status</th>
            <th>Booked</th>
          </tr>
        </thead>
        <tbody>
          @forelse($appointments as $appt)
          <tr>
            <td>
              <div style="font-weight:600;">{{ $appt->customer->name }}</div>
              <div style="font-size:12px;color:var(--text-muted);">{{ $appt->customer->email }}</div>
            </td>
            <td>{{ $appt->provider->user->name }}</td>
            <td>{{ $appt->service->name ?? '—' }}</td>
            <td>
              <div>{{ $appt->date->format('M d, Y') }}</div>
              <div style="font-size:12px;color:var(--text-muted);">
                {{ substr($appt->start_time, 0, 5) }} – {{ substr($appt->end_time, 0, 5) }}
              </div>
            </td>
            <td>
              <span class="badge badge-{{ str_replace('badge-', '', $appt->statusBadgeClass()) }}">
                {{ $appt->statusIcon() }} {{ ucfirst($appt->status) }}
              </span>
            </td>
            <td style="font-size:12px;color:var(--text-muted);">{{ $appt->created_at->format('M d, Y') }}</td>
          </tr>
          @empty
          <tr>
            <td colspan="6" style="text-align:center;color:var(--text-muted);padding:32px;">No appointments found.</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
  @if($appointments->hasPages())
  <div class="card-body" style="display:flex;justify-content:center;">
    {{ $appointments->withQueryString()->links() }}
  </div>
  @endif
</div>
@endsection
