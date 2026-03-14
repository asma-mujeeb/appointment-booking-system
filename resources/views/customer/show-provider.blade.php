@extends('layouts.app')
@section('title', 'Book with ' . $provider->user->name)
@section('page-title', '📅 Book Appointment')

@section('content')
<div style="display:grid;grid-template-columns:1fr 360px;gap:24px;align-items:start;">

  {{-- Left: Provider Info + Calendar --}}
  <div>
    {{-- Provider Card --}}
    <div class="card mb-4">
      <div class="card-body" style="display:flex;gap:20px;align-items:flex-start;">
        <img src="{{ $provider->photoUrl() }}" style="width:80px;height:80px;border-radius:20px;object-fit:cover;flex-shrink:0;">
        <div style="flex:1;">
          <h2 style="font-size:22px;">{{ $provider->user->name }}</h2>
          <div style="color:var(--text-muted);margin-bottom:8px;">{{ $provider->specialization }} · {{ ucfirst($provider->category) }}</div>
          @if($provider->bio)<p style="font-size:14px;color:var(--text-muted);line-height:1.6;">{{ $provider->bio }}</p>@endif
          <div style="display:flex;gap:16px;margin-top:12px;flex-wrap:wrap;">
            <span style="font-size:14px;"><i class="fas fa-star" style="color:#f39c12;"></i> {{ number_format($provider->averageRating(), 1) }} ({{ $provider->reviewCount() }} reviews)</span>
            <span style="font-size:14px;"><i class="fas fa-briefcase" style="color:var(--accent);"></i> {{ $provider->experience_years }} years</span>
            <span style="font-size:14px;"><i class="fas fa-clock" style="color:var(--primary);"></i> {{ $provider->consultation_duration }} min</span>
            @if($provider->address)<span style="font-size:14px;"><i class="fas fa-map-marker-alt" style="color:var(--danger);"></i> {{ $provider->address }}</span>@endif
          </div>
        </div>
        <div style="text-align:right;flex-shrink:0;">
          <div style="font-size:28px;font-weight:800;color:var(--primary);">${{ number_format($provider->fee,0) }}</div>
          <div style="font-size:13px;color:var(--text-muted);">per visit</div>
        </div>
      </div>
    </div>

    {{-- Step 1: Pick Service --}}
    <div class="card mb-4">
      <div class="card-header"><div class="card-title">1️⃣ Choose a Service</div></div>
      <div class="card-body">
        @if($services->isEmpty())
          <p class="text-muted">This provider has no services listed yet.</p>
        @else
        <div style="display:grid;gap:10px;" id="serviceList">
          @foreach($services as $svc)
          <label style="cursor:pointer;">
            <input type="radio" name="service_select" value="{{ $svc->id }}" style="display:none;" onchange="selectService({{ $svc->id }})">
            <div class="service-option" id="svc-{{ $svc->id }}" style="border:2px solid #e2e8f0;border-radius:12px;padding:14px 18px;display:flex;align-items:center;justify-content:space-between;transition:all 0.2s;">
              <div>
                <div style="font-weight:700;">{{ $svc->name }}</div>
                @if($svc->description)<div style="font-size:13px;color:var(--text-muted);">{{ $svc->description }}</div>@endif
                <div style="font-size:13px;color:var(--accent);margin-top:4px;font-weight:600;">⏱ {{ $svc->duration_minutes }} minutes</div>
              </div>
              <div style="font-size:18px;font-weight:800;color:var(--primary);">${{ number_format($svc->price,0) }}</div>
            </div>
          </label>
          @endforeach
        </div>
        @endif
      </div>
    </div>

    {{-- Step 2: Pick Date --}}
    <div class="card mb-4">
      <div class="card-header"><div class="card-title">2️⃣ Pick a Date</div></div>
      <div class="card-body">
        <div style="display:flex;gap:8px;flex-wrap:wrap;" id="dateList">
          @php $dates = $slots->keys()->sort(); @endphp
          @if($dates->isEmpty())
            <p class="text-muted">No available dates in the next 30 days.</p>
          @endif
          @foreach($dates as $date)
          @php $d = \Carbon\Carbon::parse($date); @endphp
          <button type="button" class="date-btn" data-date="{{ $date }}"
            style="border:2px solid #e2e8f0;border-radius:12px;padding:12px 16px;background:white;cursor:pointer;text-align:center;transition:all 0.2s;min-width:70px;"
            onclick="pickDate('{{ $date }}')">
            <div style="font-size:11px;font-weight:700;color:var(--text-muted);text-transform:uppercase;">{{ $d->format('D') }}</div>
            <div style="font-size:22px;font-weight:800;color:var(--primary);">{{ $d->format('j') }}</div>
            <div style="font-size:11px;color:var(--text-muted);">{{ $d->format('M') }}</div>
          </button>
          @endforeach
        </div>
      </div>
    </div>

    {{-- Step 3: Pick Slot (dynamic) --}}
    <div class="card mb-4" id="slotSection" style="display:none;">
      <div class="card-header">
        <div class="card-title">3️⃣ Choose a Time Slot</div>
        <div id="selectedDateLabel" style="font-size:14px;color:var(--text-muted);"></div>
      </div>
      <div class="card-body">
        <div class="slot-grid" id="slotGrid">
          <div style="text-align:center;color:var(--text-muted);padding:20px;grid-column:1/-1;">Loading slots...</div>
        </div>
      </div>
    </div>
  </div>

  {{-- Right: Booking Form / Summary --}}
  <div style="position:sticky;top:80px;">
    <div class="card" id="bookingPanel">
      <div class="card-header"><div class="card-title">📋 Booking Summary</div></div>
      <div class="card-body">
        <div id="summaryEmpty" style="text-align:center;color:var(--text-muted);padding:20px;">
          <div style="font-size:40px;margin-bottom:12px;">📅</div>
          <p>Select a service, date, and time slot to continue.</p>
        </div>

        <form method="POST" action="{{ route('customer.appointments.store') }}" id="bookingForm" style="display:none;">
          @csrf
          <input type="hidden" name="slot_id" id="slotInput">
          <input type="hidden" name="service_id" id="serviceInput">

          <div id="summaryDetails" style="margin-bottom:16px;">
            <div style="background:#f0f9ff;border-radius:10px;padding:16px;margin-bottom:12px;">
              <div style="font-size:13px;color:var(--text-muted);margin-bottom:4px;">Provider</div>
              <div style="font-weight:700;">{{ $provider->user->name }}</div>
            </div>
            <div style="background:#f0fff4;border-radius:10px;padding:16px;margin-bottom:12px;">
              <div style="font-size:13px;color:var(--text-muted);margin-bottom:4px;">Service</div>
              <div style="font-weight:700;" id="summaryService">—</div>
            </div>
            <div style="background:#fffbeb;border-radius:10px;padding:16px;margin-bottom:12px;">
              <div style="font-size:13px;color:var(--text-muted);margin-bottom:4px;">Date & Time</div>
              <div style="font-weight:700;" id="summarySlot">—</div>
            </div>
          </div>

          <div class="form-group">
            <label class="form-label">Notes <span style="color:var(--text-muted);font-weight:400;">(optional)</span></label>
            <textarea name="notes" class="form-control" rows="3" placeholder="Any special requests or medical history..."></textarea>
          </div>

          <button type="submit" class="btn btn-accent btn-block btn-lg" id="confirmBtn">
            <i class="fas fa-calendar-check"></i> Confirm Booking
          </button>
          <p style="font-size:12px;color:var(--text-muted);text-align:center;margin-top:10px;">
            You'll receive a confirmation email. Booking requires provider approval.
          </p>
        </form>
      </div>
    </div>
  </div>
</div>

{{-- Reviews Section --}}
@if($reviews->isNotEmpty())
<div class="card mt-4">
  <div class="card-header">
    <div class="card-title">⭐ Customer Reviews ({{ $reviews->count() }})</div>
  </div>
  <div class="card-body">
    @foreach($reviews as $review)
    <div style="border-bottom:1px solid #e2e8f0;padding-bottom:16px;margin-bottom:16px;">
      <div style="display:flex;gap:12px;align-items:flex-start;">
        <img src="{{ $review->customer->photoUrl() }}" style="width:40px;height:40px;border-radius:50%;object-fit:cover;flex-shrink:0;">
        <div style="flex:1;">
          <div style="display:flex;gap:8px;align-items:center;margin-bottom:4px;">
            <div style="font-weight:600;">{{ $review->customer->name }}</div>
            <div style="color:#f39c12;">
              @for($i = 1; $i <= 5; $i++)
                <i class="fas fa-star" style="color:{{ $i <= $review->rating ? '#f39c12' : '#e2e8f0' }};"></i>
              @endfor
            </div>
            <div style="font-size:12px;color:var(--text-muted);">{{ $review->created_at->diffForHumans() }}</div>
          </div>
          @if($review->comment)
          <p style="font-size:14px;color:var(--text-dark);line-height:1.5;">{{ $review->comment }}</p>
          @endif
        </div>
      </div>
    </div>
    @endforeach
  </div>
</div>
@endif

@push('scripts')
<script>
const providerId = {{ $provider->id }};
let selectedSlotId = null;
let selectedServiceId = null;
let selectedServiceName = '';

function selectService(id) {
  selectedServiceId = id;
  document.getElementById('serviceInput').value = id;
  document.querySelectorAll('.service-option').forEach(el => {
    el.style.borderColor = '#e2e8f0';
    el.style.background = 'white';
  });
  const el = document.getElementById('svc-' + id);
  el.style.borderColor = 'var(--accent)';
  el.style.background = 'rgba(26,188,156,0.07)';
  selectedServiceName = el.querySelector('.fw-bold')?.textContent || el.querySelector('[style*="font-weight:700"]')?.textContent || '';
  document.getElementById('summaryService').textContent = el.querySelector('div').textContent.trim();
  updateBookingPanel();
}

function pickDate(date) {
  document.querySelectorAll('.date-btn').forEach(b => {
    b.style.borderColor = '#e2e8f0';
    b.style.background = 'white';
    b.style.color = '';
  });
  const btn = document.querySelector(`.date-btn[data-date="${date}"]`);
  btn.style.borderColor = 'var(--accent)';
  btn.style.background = 'var(--accent)';
  btn.style.color = 'white';

  document.getElementById('slotSection').style.display = 'block';
  const dateObj = new Date(date + 'T00:00:00');
  document.getElementById('selectedDateLabel').textContent =
    dateObj.toLocaleDateString('en-US', {weekday:'long', month:'long', day:'numeric'});

  loadSlots(date);
}

async function loadSlots(date) {
  document.getElementById('slotGrid').innerHTML =
    '<div style="grid-column:1/-1;text-align:center;padding:20px;color:var(--text-muted);">Loading...</div>';
  selectedSlotId = null;
  updateBookingPanel();

  try {
    const res = await fetch(`/api/slots?provider_id=${providerId}&date=${date}`, {
      headers: {'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content}
    });
    const data = await res.json();
    renderSlots(data.slots, date);
  } catch(e) {
    document.getElementById('slotGrid').innerHTML =
      '<div style="grid-column:1/-1;text-align:center;padding:20px;color:var(--danger);">Error loading slots.</div>';
  }
}

function renderSlots(slots, date) {
  const grid = document.getElementById('slotGrid');
  if (!slots.length) {
    grid.innerHTML = '<div style="grid-column:1/-1;text-align:center;padding:24px;color:var(--text-muted);">No available slots on this date.</div>';
    return;
  }
  grid.innerHTML = slots.map(s => `
    <button type="button" class="slot-btn" data-slot="${s.id}" data-date="${date}" data-start="${s.start_time}" data-end="${s.end_time}"
      onclick="selectSlot(${s.id}, '${date}', '${s.start_time}', '${s.end_time}')">
      ${s.start_time.slice(0,5)}<br><span style="font-size:11px;opacity:0.7;">to ${s.end_time.slice(0,5)}</span>
    </button>
  `).join('');
}

function selectSlot(id, date, start, end) {
  selectedSlotId = id;
  document.getElementById('slotInput').value = id;
  document.querySelectorAll('.slot-btn').forEach(b => b.classList.remove('selected'));
  document.querySelector(`.slot-btn[data-slot="${id}"]`)?.classList.add('selected');
  const dateObj = new Date(date + 'T00:00:00');
  const dateStr = dateObj.toLocaleDateString('en-US', {weekday:'short', month:'short', day:'numeric'});
  document.getElementById('summarySlot').textContent = `${dateStr} · ${start.slice(0,5)} – ${end.slice(0,5)}`;
  updateBookingPanel();
}

function updateBookingPanel() {
  const ready = selectedSlotId && selectedServiceId;
  document.getElementById('summaryEmpty').style.display = ready ? 'none' : 'block';
  document.getElementById('bookingForm').style.display = ready ? 'block' : 'none';
}
</script>
@endpush
@endsection
