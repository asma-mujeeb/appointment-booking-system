@extends('layouts.app')
@section('title', 'My Services')
@section('page-title', '💼 My Services')

@section('content')
<div style="display:grid;grid-template-columns:1fr 360px;gap:24px;align-items:start;">

  {{-- Services List --}}
  <div class="card">
    <div class="card-header">
      <div class="card-title">Services Offered <span class="badge badge-primary">{{ $services->count() }}</span></div>
    </div>
    <div class="card-body p-0">
      @if($services->isEmpty())
        <div style="text-align:center;padding:40px;color:var(--text-muted);">
          <div style="font-size:40px;margin-bottom:12px;">💼</div>
          <p>No services added yet. Add your first service!</p>
        </div>
      @else
        <div class="table-container">
          <table>
            <thead>
              <tr>
                <th>Service Name</th>
                <th>Duration</th>
                <th>Price</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              @foreach($services as $svc)
              <tr>
                <td>
                  <div style="font-weight:700;">{{ $svc->name }}</div>
                  @if($svc->description)
                    <div style="font-size:12px;color:var(--text-muted);">{{ Str::limit($svc->description, 80) }}</div>
                  @endif
                </td>
                <td>{{ $svc->duration_minutes }} min</td>
                <td style="font-weight:700;color:var(--primary);">${{ number_format($svc->price, 0) }}</td>
                <td>
                  <form method="POST" action="{{ route('provider.services.delete', $svc) }}"
                        onsubmit="return confirm('Delete service: {{ addslashes($svc->name) }}?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i> Remove</button>
                  </form>
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @endif
    </div>
  </div>

  {{-- Add Service Form --}}
  <div style="position:sticky;top:80px;">
    <div class="card">
      <div class="card-header"><div class="card-title">➕ Add New Service</div></div>
      <div class="card-body">
        <form method="POST" action="{{ route('provider.services.store') }}">
          @csrf
          <div class="form-group">
            <label class="form-label">Service Name <span style="color:var(--danger);">*</span></label>
            <input type="text" name="name" class="form-control" placeholder="e.g. General Consultation"
                   value="{{ old('name') }}" required>
          </div>
          <div class="form-group">
            <label class="form-label">Description <span style="color:var(--text-muted);font-weight:400;">(optional)</span></label>
            <textarea name="description" class="form-control" rows="2"
                      placeholder="Brief description of the service">{{ old('description') }}</textarea>
          </div>
          <div class="form-group">
            <label class="form-label">Duration (minutes) <span style="color:var(--danger);">*</span></label>
            <input type="number" name="duration_minutes" class="form-control" min="5" step="5"
                   value="{{ old('duration_minutes', 30) }}" required>
          </div>
          <div class="form-group">
            <label class="form-label">Price ($) <span style="color:var(--danger);">*</span></label>
            <input type="number" name="price" class="form-control" min="0" step="0.01"
                   value="{{ old('price', 0) }}" required>
          </div>
          <button type="submit" class="btn btn-accent btn-block">
            <i class="fas fa-plus-circle"></i> Add Service
          </button>
        </form>
      </div>
    </div>
  </div>

</div>
@endsection
