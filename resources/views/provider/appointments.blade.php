@extends('layouts.app')
@section('title', 'My Appointments')
@section('page-title', '📅 Appointment Requests')

@section('content')
{{-- Filter --}}
<div class="card mb-4">
  <div class="card-body">
    <form method="GET" style="display:flex;gap:10px;flex-wrap:wrap;">
      @foreach(['', 'pending', 'approved', 'rejected', 'cancelled'] as $s)
      <a href="{{ route('provider.appointments', $s ? ['status'=>$s] : []) }}" 
         class="btn {{ request('status') === $s || (!request('status') && $s === '') ? 'btn-primary' : 'btn-ghost' }} btn-sm">
        {{ $s ? ucfirst($s) : 'All' }}
      </a>
      @endforeach
    </form>
  </div>
</div>

<div class="card">
  <div class="card-body" style="padding:0;">
    <div class="table-container">
      <table>
        <thead>
          <tr>
            <th>Patient / Client</th><th>Service</th><th>Date & Time</th><th>Status</th><th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($appointments as $appt)
          <tr>
            <td>
              <div style="display:flex;align-items:center;gap:10px;">
                <img src="{{ $appt->customer->photoUrl() }}" style="width:36px;height:36px;border-radius:50%;object-fit:cover;">
                <div>
                  <div style="font-weight:700;">{{ $appt->customer->name }}</div>
                  <div style="font-size:12px;color:var(--text-muted);">{{ $appt->customer->email }}</div>
                  @if($appt->customer->phone)<div style="font-size:12px;color:var(--text-muted);">{{ $appt->customer->phone }}</div>@endif
                </div>
              </div>
            </td>
            <td>
              <div style="font-weight:600;">{{ $appt->service->name }}</div>
              @if($appt->notes)<div style="font-size:12px;color:var(--text-muted);">📝 {{ Str::limit($appt->notes, 40) }}</div>@endif
            </td>
            <td>
              <div style="font-weight:600;">{{ $appt->date->format('M d, Y') }}</div>
              <div style="font-size:13px;color:var(--text-muted);">{{ substr($appt->start_time,0,5) }} – {{ substr($appt->end_time,0,5) }}</div>
            </td>
            <td><span class="badge {{ $appt->statusBadgeClass() }}">{{ $appt->statusIcon() }} {{ ucfirst($appt->status) }}</span></td>
            <td>
              @if($appt->status === 'pending')
              <div style="display:flex;gap:6px;">
                <form method="POST" action="{{ route('provider.appointments.approve', $appt) }}">
                  @csrf
                  <button type="submit" class="btn btn-success btn-sm" title="Approve">✅ Approve</button>
                </form>
                <button type="button" class="btn btn-danger btn-sm" onclick="openRejectModal({{ $appt->id }})">❌ Reject</button>
              </div>
              @elseif($appt->status === 'approved')
              <form method="POST" action="{{ route('provider.appointments.cancel', $appt) }}" onsubmit="return confirm('Cancel this appointment?')">
                @csrf
                <button type="submit" class="btn btn-ghost btn-sm">🚫 Cancel</button>
              </form>
              @else
              <span style="font-size:13px;color:var(--text-muted);">—</span>
              @endif
            </td>
          </tr>
          @empty
          <tr><td colspan="5" style="text-align:center;padding:40px;color:var(--text-muted);">No appointments found.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div style="padding:16px 24px;">{{ $appointments->links() }}</div>
  </div>
</div>

{{-- Reject Modal --}}
<div id="rejectModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.5);z-index:1000;align-items:center;justify-content:center;">
  <div style="background:white;border-radius:16px;padding:32px;max-width:440px;width:90%;box-shadow:var(--shadow-lg);">
    <h3 style="margin-bottom:12px;">Reject Appointment</h3>
    <p style="color:var(--text-muted);font-size:14px;margin-bottom:16px;">Provide a reason (optional) — it will be emailed to the customer.</p>
    <form method="POST" id="rejectForm">
      @csrf
      <textarea name="rejection_reason" class="form-control" rows="3" placeholder="Reason for rejection..."></textarea>
      <div style="display:flex;gap:10px;margin-top:16px;">
        <button type="submit" class="btn btn-danger">Reject Appointment</button>
        <button type="button" class="btn btn-ghost" onclick="closeRejectModal()">Cancel</button>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
function openRejectModal(id) {
  document.getElementById('rejectForm').action = `/provider/appointments/${id}/reject`;
  const modal = document.getElementById('rejectModal');
  modal.style.display = 'flex';
}
function closeRejectModal() {
  document.getElementById('rejectModal').style.display = 'none';
}
</script>
@endpush
