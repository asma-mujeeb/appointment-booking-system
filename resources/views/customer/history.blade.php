@extends('layouts.app')
@section('title', 'My Booking History')
@section('page-title', '📋 My Bookings')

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
      <button type="submit" class="btn btn-primary">Filter</button>
      <a href="{{ route('customer.history') }}" class="btn btn-ghost">Reset</a>
    </form>
    <a href="{{ route('customer.browse') }}" class="btn btn-accent btn-sm" style="margin-left:auto;">
      <i class="fas fa-plus"></i> Book New Appointment
    </a>
  </div>
</div>

{{-- Appointments --}}
<div class="card">
  <div class="card-header">
    <div class="card-title">Appointment History <span class="badge badge-primary">{{ $appointments->total() }}</span></div>
  </div>
  <div class="card-body p-0">
    <div class="table-container">
      <table>
        <thead>
          <tr>
            <th>Provider</th>
            <th>Service</th>
            <th>Date & Time</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($appointments as $appt)
          <tr>
            <td>
              <div style="display:flex;align-items:center;gap:10px;">
                <img src="{{ $appt->provider->photoUrl() }}" style="width:36px;height:36px;border-radius:50%;object-fit:cover;">
                <div>
                  <div style="font-weight:700;">{{ $appt->provider->user->name }}</div>
                  <div style="font-size:12px;color:var(--text-muted);">{{ $appt->provider->specialization }}</div>
                </div>
              </div>
            </td>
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
            <td>
              <div style="display:flex;gap:6px;flex-wrap:wrap;">
                {{-- ICS download --}}
                @if($appt->status === 'approved')
                  <a href="{{ route('customer.appointments.ics', $appt) }}" class="btn btn-ghost btn-sm" title="Add to Calendar">
                    <i class="fas fa-calendar-plus"></i>
                  </a>
                @endif
                {{-- Review --}}
                @if($appt->status === 'completed' && !$appt->review)
                  <button class="btn btn-primary btn-sm" onclick="openReviewModal({{ $appt->id }}, '{{ $appt->provider->user->name }}')">
                    <i class="fas fa-star"></i> Review
                  </button>
                @endif
                {{-- Cancel --}}
                @if(in_array($appt->status, ['pending','approved','rescheduled']))
                  <form method="POST" action="{{ route('customer.appointments.cancel', $appt) }}"
                        onsubmit="return confirm('Cancel this appointment?')">
                    @csrf
                    <button class="btn btn-danger btn-sm"><i class="fas fa-times"></i> Cancel</button>
                  </form>
                @endif
              </div>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="5" style="text-align:center;color:var(--text-muted);padding:40px;">
              <div style="font-size:40px;margin-bottom:12px;">📅</div>
              <div>No appointments yet.</div>
              <a href="{{ route('customer.browse') }}" class="btn btn-accent btn-sm" style="margin-top:12px;">Book your first appointment</a>
            </td>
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

{{-- Review Modal --}}
<div id="reviewModal" class="modal" style="display:none;">
  <div class="modal-content" style="max-width:500px;">
    <div class="modal-header">
      <h3>Leave a Review</h3>
      <button onclick="closeReviewModal()" style="background:none;border:none;font-size:20px;cursor:pointer;">&times;</button>
    </div>
    <form method="POST" id="reviewForm">
      @csrf
      <div class="modal-body">
        <p id="reviewProvider"></p>
        <div class="form-group">
          <label class="form-label">Rating</label>
          <div style="display:flex;gap:4px;">
            @for($i = 1; $i <= 5; $i++)
              <input type="radio" name="rating" value="{{ $i }}" id="star{{ $i }}" required>
              <label for="star{{ $i }}" style="cursor:pointer;font-size:24px;color:#e2e8f0;" onmouseover="highlightStars({{ $i }})" onmouseout="resetStars()">
                <i class="fas fa-star"></i>
              </label>
            @endfor
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Comment <span style="color:var(--text-muted);font-weight:400;">(optional)</span></label>
          <textarea name="comment" class="form-control" rows="3" placeholder="Share your experience..."></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" onclick="closeReviewModal()" class="btn btn-ghost">Cancel</button>
        <button type="submit" class="btn btn-primary">Submit Review</button>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
let currentAppointmentId = null;

function openReviewModal(appointmentId, providerName) {
  currentAppointmentId = appointmentId;
  document.getElementById('reviewProvider').textContent = `How was your experience with ${providerName}?`;
  document.getElementById('reviewForm').action = `/customer/appointments/${appointmentId}/review`;
  document.getElementById('reviewModal').style.display = 'flex';
}

function closeReviewModal() {
  document.getElementById('reviewModal').style.display = 'none';
  document.getElementById('reviewForm').reset();
  resetStars();
}

function highlightStars(rating) {
  for (let i = 1; i <= 5; i++) {
    const star = document.querySelector(`label[for="star${i}"] i`);
    star.style.color = i <= rating ? '#f39c12' : '#e2e8f0';
  }
}

function resetStars() {
  const checked = document.querySelector('input[name="rating"]:checked');
  if (checked) {
    highlightStars(checked.value);
  } else {
    for (let i = 1; i <= 5; i++) {
      document.querySelector(`label[for="star${i}"] i`).style.color = '#e2e8f0';
    }
  }
}
</script>
@endpush
