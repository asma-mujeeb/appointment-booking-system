@extends('layouts.app')
@section('title', 'Find Providers')
@section('page-title', '🔍 Find Providers')

@section('content')
{{-- Search/Filter --}}
<div class="card mb-4">
  <div class="card-body">
    <form method="GET" action="{{ route('customer.browse') }}" style="display:flex;gap:12px;flex-wrap:wrap;">
      <input type="text" name="search" class="form-control" placeholder="Search by name or specialization..." value="{{ request('search') }}" style="flex:1;min-width:200px;">
      <select name="category" class="form-control" style="max-width:200px;">
        <option value="">All Categories</option>
        <option value="doctor" {{ request('category')==='doctor' ? 'selected' : '' }}>🏥 Doctor</option>
        <option value="salon" {{ request('category')==='salon' ? 'selected' : '' }}>💇 Salon</option>
        <option value="consultant" {{ request('category')==='consultant' ? 'selected' : '' }}>👔 Consultant</option>
      </select>
      <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Search</button>
      @if(request('search') || request('category'))
        <a href="{{ route('customer.browse') }}" class="btn btn-ghost">Clear</a>
      @endif
    </form>
  </div>
</div>

{{-- Results count --}}
<div style="margin-bottom:16px;color:var(--text-muted);font-size:14px;">
  Showing <strong style="color:var(--text-dark);">{{ $providers->total() }}</strong> provider{{ $providers->total() !== 1 ? 's' : '' }}
</div>

{{-- Provider Grid --}}
<div class="provider-grid">
  @forelse($providers as $provider)
  <div class="provider-card">
    <div class="provider-card-header">
      <img src="{{ $provider->photoUrl() }}" class="provider-avatar" alt="{{ $provider->user->name }}">
      <div style="position:relative;z-index:1;">
        <div class="provider-name">{{ $provider->user->name }}</div>
        <div class="provider-spec">{{ $provider->specialization }}</div>
        <div style="margin-top:4px;">
          <span style="background:rgba(26,188,156,0.25);color:#a7f3d0;padding:2px 8px;border-radius:20px;font-size:11px;font-weight:600;">
            {{ ucfirst($provider->category) }}
          </span>
        </div>
      </div>
    </div>
    <div class="provider-card-body">
      <div class="provider-meta">
        <span class="provider-meta-item"><i class="fas fa-star" style="color:#f39c12;"></i> {{ number_format($provider->averageRating(), 1) }} ({{ $provider->reviewCount() }})</span>
        <span class="provider-meta-item"><i class="fas fa-briefcase"></i> {{ $provider->experience_years }}y exp</span>
        <span class="provider-meta-item"><i class="fas fa-clock"></i> {{ $provider->consultation_duration }}min</span>
      </div>
      @if($provider->bio)
      <p style="font-size:13px;color:var(--text-muted);margin-top:10px;line-height:1.6;">{{ Str::limit($provider->bio, 80) }}</p>
      @endif
      <div style="display:flex;align-items:center;justify-content:space-between;margin-top:14px;">
        <div style="font-size:20px;font-weight:800;color:var(--primary);">${{ number_format($provider->fee, 0) }}<span style="font-size:13px;font-weight:400;color:var(--text-muted);">/visit</span></div>
        <a href="{{ route('customer.provider.show', $provider) }}" class="btn btn-accent btn-sm">
          <i class="fas fa-calendar-plus"></i> Book Now
        </a>
      </div>
    </div>
  </div>
  @empty
  <div style="grid-column:1/-1;text-align:center;padding:60px;color:var(--text-muted);">
    <div style="font-size:56px;margin-bottom:16px;">🔍</div>
    <h3>No providers found</h3>
    <p>Try adjusting your search criteria.</p>
  </div>
  @endforelse
</div>

{{-- Pagination --}}
<div style="margin-top:28px;">
  {{ $providers->links() }}
</div>
@endsection
