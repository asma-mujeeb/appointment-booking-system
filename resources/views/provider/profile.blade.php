@extends('layouts.app')
@section('title', 'My Profile')
@section('page-title', '👤 My Profile')

@section('content')
<div class="grid-2">
  <div class="card">
    <div class="card-header"><div class="card-title">Edit Profile</div></div>
    <div class="card-body">
      <form method="POST" action="{{ route('provider.profile.update') }}" enctype="multipart/form-data">
        @csrf
        <div style="text-align:center;margin-bottom:24px;">
          <img src="{{ auth()->user()->photoUrl() }}" id="photoPreview" style="width:90px;height:90px;border-radius:50%;object-fit:cover;margin-bottom:12px;">
          <div>
            <label class="btn btn-ghost btn-sm" style="cursor:pointer;">
              <i class="fas fa-camera"></i> Change Photo
              <input type="file" name="photo" style="display:none;" accept="image/*" onchange="previewPhoto(this)">
            </label>
          </div>
        </div>

        <div class="grid-2">
          <div class="form-group">
            <label class="form-label">Full Name</label>
            <input type="text" name="name" class="form-control" value="{{ auth()->user()->name }}" required>
          </div>
          <div class="form-group">
            <label class="form-label">Phone</label>
            <input type="text" name="phone" class="form-control" value="{{ auth()->user()->phone }}">
          </div>
        </div>

        <div class="grid-2">
          <div class="form-group">
            <label class="form-label">Category</label>
            <select name="category" class="form-control" required>
              <option value="doctor" {{ ($provider->category??'') === 'doctor' ? 'selected' : '' }}>🏥 Doctor</option>
              <option value="salon" {{ ($provider->category??'') === 'salon' ? 'selected' : '' }}>💇 Salon/Stylist</option>
              <option value="consultant" {{ ($provider->category??'') === 'consultant' ? 'selected' : '' }}>👔 Consultant</option>
              <option value="general" {{ ($provider->category??'') === 'general' ? 'selected' : '' }}>📋 General</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Specialization</label>
            <input type="text" name="specialization" class="form-control" value="{{ $provider->specialization ?? '' }}" required>
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">Bio / About</label>
          <textarea name="bio" class="form-control" rows="4" placeholder="Tell patients about your experience...">{{ $provider->bio ?? '' }}</textarea>
        </div>

        <div class="grid-2">
          <div class="form-group">
            <label class="form-label">Consultation Fee ($)</label>
            <input type="number" name="fee" class="form-control" min="0" step="0.01" value="{{ $provider->fee ?? 0 }}" required>
          </div>
          <div class="form-group">
            <label class="form-label">Slot Duration (min)</label>
            <input type="number" name="consultation_duration" class="form-control" min="5" step="5" value="{{ $provider->consultation_duration ?? 30 }}" required>
          </div>
          <div class="form-group">
            <label class="form-label">Years of Experience</label>
            <input type="number" name="experience_years" class="form-control" min="0" value="{{ $provider->experience_years ?? 0 }}" required>
          </div>
          <div class="form-group">
            <label class="form-label">Address</label>
            <input type="text" name="address" class="form-control" value="{{ $provider->address ?? '' }}">
          </div>
        </div>

        <button type="submit" class="btn btn-accent btn-block">
          <i class="fas fa-save"></i> Save Profile
        </button>
      </form>
    </div>
  </div>

  <div>
    @if($provider && $provider->is_approved)
    <div class="card mb-4" style="background:linear-gradient(135deg,#0f4c75,#1abc9c);color:white;">
      <div class="card-body">
        <div style="font-size:32px;margin-bottom:8px;">✅</div>
        <h3 style="color:white;">Approved Provider</h3>
        <p style="opacity:0.8;font-size:14px;">Your profile is live and customers can book appointments with you.</p>
      </div>
    </div>
    @else
    <div class="card mb-4" style="border:2px solid var(--warning);">
      <div class="card-body">
        <div style="font-size:32px;margin-bottom:8px;">⏳</div>
        <h3>Pending Approval</h3>
        <p style="color:var(--text-muted);font-size:14px;">An admin will review your profile and approve it. Complete your profile to speed up the process.</p>
      </div>
    </div>
    @endif

    <div class="card">
      <div class="card-header"><div class="card-title">📊 Profile Stats</div></div>
      <div class="card-body">
        <div style="display:flex;flex-direction:column;gap:12px;">
          <div style="display:flex;justify-content:space-between;align-items:center;padding:10px;background:#f7fafc;border-radius:8px;">
            <span style="font-size:14px;">Profile Completeness</span>
            @php $completion = collect([$provider->specialization??null,$provider->bio??null,$provider->fee??null,$provider->address??null,auth()->user()->phone])->filter()->count() * 20; @endphp
            <span style="font-weight:700;color:var(--accent);">{{ $completion }}%</span>
          </div>
          <div style="background:#e2e8f0;border-radius:4px;height:6px;">
            <div style="background:var(--accent);border-radius:4px;height:6px;width:{{ $completion }}%;transition:width 0.5s;"></div>
          </div>
          <div style="display:flex;justify-content:space-between;font-size:13px;color:var(--text-muted);">
            <span>Total Services: {{ $provider?->services()->count() ?? 0 }}</span>
            <span>Total Slots: {{ $provider?->availabilitySlots()->count() ?? 0 }}</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
function previewPhoto(input) {
  if (input.files && input.files[0]) {
    const reader = new FileReader();
    reader.onload = (e) => document.getElementById('photoPreview').src = e.target.result;
    reader.readAsDataURL(input.files[0]);
  }
}
</script>
@endpush
