@extends('layouts.app')
@section('title', 'Manage Providers')
@section('page-title', '🏥 Manage Providers')

@section('content')
{{-- Filter --}}
<div class="card mb-4">
  <div class="card-body" style="display:flex;gap:12px;align-items:center;">
    <form method="GET" style="display:flex;gap:10px;flex-wrap:wrap;">
      <select name="status" class="form-control" style="width:180px;">
        <option value="">All Providers</option>
        <option value="pending"  {{ request('status') === 'pending'  ? 'selected' : '' }}>⏳ Pending Approval</option>
        <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>✅ Approved</option>
      </select>
      <button type="submit" class="btn btn-primary">Filter</button>
      <a href="{{ route('admin.providers') }}" class="btn btn-ghost">Reset</a>
    </form>
  </div>
</div>

{{-- Providers Table --}}
<div class="card">
  <div class="card-header">
    <div class="card-title">Providers <span class="badge badge-primary">{{ $providers->total() }}</span></div>
  </div>
  <div class="card-body p-0">
    <div class="table-container">
      <table>
        <thead>
          <tr>
            <th>Provider</th>
            <th>Specialization</th>
            <th>Category</th>
            <th>Fee</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($providers as $provider)
          <tr>
            <td>
              <div style="display:flex;align-items:center;gap:10px;">
                <img src="{{ $provider->user->photoUrl() }}" style="width:40px;height:40px;border-radius:50%;object-fit:cover;">
                <div>
                  <div style="font-weight:700;">{{ $provider->user->name }}</div>
                  <div style="font-size:12px;color:var(--text-muted);">{{ $provider->user->email }}</div>
                </div>
              </div>
            </td>
            <td>{{ $provider->specialization }}</td>
            <td><span class="badge badge-info">{{ ucfirst($provider->category ?? 'general') }}</span></td>
            <td>${{ number_format($provider->fee ?? 0, 0) }}</td>
            <td>
              @if($provider->is_approved)
                <span class="badge badge-success">✅ Approved</span>
              @else
                <span class="badge badge-warning">⏳ Pending</span>
              @endif
            </td>
            <td>
              <div style="display:flex;gap:8px;">
                @if(!$provider->is_approved)
                  <form method="POST" action="{{ route('admin.providers.approve', $provider) }}">
                    @csrf
                    <button class="btn btn-success btn-sm"><i class="fas fa-check"></i> Approve</button>
                  </form>
                @else
                  <form method="POST" action="{{ route('admin.providers.reject', $provider) }}"
                        onsubmit="return confirm('Revoke approval for {{ addslashes($provider->user->name) }}?')">
                    @csrf
                    <button class="btn btn-danger btn-sm"><i class="fas fa-ban"></i> Revoke</button>
                  </form>
                @endif
              </div>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="6" style="text-align:center;color:var(--text-muted);padding:32px;">No providers found.</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
  @if($providers->hasPages())
  <div class="card-body" style="display:flex;justify-content:center;">
    {{ $providers->withQueryString()->links() }}
  </div>
  @endif
</div>
@endsection
