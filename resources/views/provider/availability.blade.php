@extends('layouts.app')
@section('title', 'Manage Availability')
@section('page-title', '🕐 Availability Slots')

@section('content')
<div class="grid-2 mb-4">
  {{-- Add Slot Form --}}
  <div class="card">
    <div class="card-header"><div class="card-title">➕ Add New Slot</div></div>
    <div class="card-body">
      @if(!$provider)
        <div class="alert alert-warning"><i class="fas fa-exclamation-triangle"></i> Please <a href="{{ route('provider.profile.edit') }}">complete your profile</a> first.</div>
      @else
      <form method="POST" action="{{ route('provider.availability.store') }}">
        @csrf
        <div class="form-group">
          <label class="form-label">Date</label>
          <input type="date" name="date" class="form-control" min="{{ date('Y-m-d') }}" required>
        </div>
        <div class="grid-2">
          <div class="form-group">
            <label class="form-label">Start Time</label>
            <input type="time" name="start_time" class="form-control" required>
          </div>
          <div class="form-group">
            <label class="form-label">End Time</label>
            <input type="time" name="end_time" class="form-control" required>
          </div>
        </div>

        {{-- Bulk Generator --}}
        <details style="margin-bottom:16px;">
          <summary style="cursor:pointer;font-weight:600;color:var(--primary);font-size:14px;">⚡ Bulk Generate Slots</summary>
          <div style="margin-top:12px;padding:16px;background:#f7fafc;border-radius:10px;">
            <div class="grid-2">
              <div class="form-group">
                <label class="form-label">From Date</label>
                <input type="date" id="bulk_from" class="form-control" min="{{ date('Y-m-d') }}">
              </div>
              <div class="form-group">
                <label class="form-label">To Date</label>
                <input type="date" id="bulk_to" class="form-control" min="{{ date('Y-m-d') }}">
              </div>
              <div class="form-group">
                <label class="form-label">Start Time</label>
                <input type="time" id="bulk_start" class="form-control" value="09:00">
              </div>
              <div class="form-group">
                <label class="form-label">Interval (min)</label>
                <select id="bulk_interval" class="form-control">
                  <option value="30">30 min</option>
                  <option value="60">60 min</option>
                  <option value="45">45 min</option>
                </select>
              </div>
            </div>
            <div class="form-group">
              <label class="form-label">End Time</label>
              <input type="time" id="bulk_end" class="form-control" value="17:00">
            </div>
            <button type="button" class="btn btn-primary btn-sm" onclick="bulkAdd()">Generate Slots</button>
            <div id="bulkResult" style="margin-top:10px;font-size:13px;color:var(--success);"></div>
          </div>
        </details>

        <button type="submit" class="btn btn-accent btn-block">
          <i class="fas fa-plus"></i> Add Slot
        </button>
      </form>
      @endif
    </div>
  </div>

  {{-- Upcoming Slots List --}}
  <div class="card">
    <div class="card-header"><div class="card-title">📋 Upcoming Slots ({{ $slots->count() }})</div></div>
    <div class="card-body" style="max-height:500px;overflow-y:auto;padding:0 24px 16px;">
      @php $grouped = $slots->groupBy(fn($s) => $s->date->format('Y-m-d')); @endphp
      @forelse($grouped as $date => $daySlots)
      <div style="margin-bottom:16px;">
        <div style="font-weight:700;font-size:13px;color:var(--text-muted);margin-bottom:8px;text-transform:uppercase;letter-spacing:0.5px;">
          {{ \Carbon\Carbon::parse($date)->format('l, M j, Y') }}
        </div>
        <div style="display:flex;flex-wrap:wrap;gap:8px;">
          @foreach($daySlots as $slot)
          <div style="display:flex;align-items:center;gap:6px;background:{{ $slot->is_booked ? '#f8d7da' : '#f0fff4' }};border:1.5px solid {{ $slot->is_booked ? '#e74c3c' : '#1abc9c' }};border-radius:8px;padding:6px 10px;font-size:13px;">
            <span style="font-weight:600;">{{ substr($slot->start_time,0,5) }}</span>
            <span style="color:var(--text-muted);">–</span>
            <span>{{ substr($slot->end_time,0,5) }}</span>
            @if($slot->is_booked)
              <span style="color:#e74c3c;font-size:11px;">🔒 Booked</span>
            @else
              <form method="POST" action="{{ route('provider.availability.delete', $slot) }}" style="margin:0;">
                @csrf @method('DELETE')
                <button type="submit" style="background:none;border:none;cursor:pointer;color:#e74c3c;font-size:14px;padding:0;" title="Delete" onclick="return confirm('Delete this slot?')">✕</button>
              </form>
            @endif
          </div>
          @endforeach
        </div>
      </div>
      @empty
      <div style="text-align:center;padding:32px;color:var(--text-muted);">
        <div style="font-size:40px;margin-bottom:12px;">📭</div>
        <p>No upcoming slots. Add some above!</p>
      </div>
      @endforelse
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
async function bulkAdd() {
  const from = document.getElementById('bulk_from').value;
  const to = document.getElementById('bulk_to').value;
  const start = document.getElementById('bulk_start').value;
  const end = document.getElementById('bulk_end').value;
  const interval = parseInt(document.getElementById('bulk_interval').value);

  if (!from || !to || !start || !end) {
    alert('Fill all bulk fields first.'); return;
  }

  let current = new Date(from + 'T00:00:00');
  const endDate = new Date(to + 'T00:00:00');
  let count = 0;

  while (current <= endDate) {
    if (current.getDay() !== 0) { // skip Sundays
      let slotStart = new Date(current.toISOString().slice(0,10) + 'T' + start + ':00');
      const slotEnd = new Date(current.toISOString().slice(0,10) + 'T' + end + ':00');
      while (slotStart < slotEnd) {
        const next = new Date(slotStart.getTime() + interval * 60000);
        if (next > slotEnd) break;
        await addSlot(current.toISOString().slice(0,10),
          slotStart.toTimeString().slice(0,5), next.toTimeString().slice(0,5));
        count++;
        slotStart = next;
      }
    }
    current.setDate(current.getDate() + 1);
  }
  document.getElementById('bulkResult').textContent = `✅ Generated ${count} slots! Refresh to see them.`;
  setTimeout(() => location.reload(), 2000);
}

async function addSlot(date, start, end) {
  const form = new FormData();
  form.append('date', date);
  form.append('start_time', start);
  form.append('end_time', end);
  form.append('_token', document.querySelector('meta[name="csrf-token"]').content);
  await fetch('{{ route("provider.availability.store") }}', { method:'POST', body: form });
}
</script>
@endpush
