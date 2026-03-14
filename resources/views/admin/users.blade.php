@extends('layouts.app')
@section('title', 'Manage Users')
@section('page-title', '👥 Manage Users')

@section('content')
{{-- Search + Filter --}}
<div class="card mb-4">
  <div class="card-body" style="display:flex;gap:12px;align-items:center;flex-wrap:wrap;">
    <form method="GET" style="display:flex;gap:12px;flex:1;flex-wrap:wrap;">
      <input type="text" name="search" class="form-control" placeholder="Search name or email…"
             value="{{ request('search') }}" style="flex:1;min-width:200px;">
      <select name="role" class="form-control" style="width:160px;">
        <option value="">All Roles</option>
        <option value="customer" {{ request('role') === 'customer' ? 'selected' : '' }}>Customer</option>
        <option value="provider" {{ request('role') === 'provider' ? 'selected' : '' }}>Provider</option>
      </select>
      <button type="submit" class="btn btn-primary">🔍 Search</button>
      <a href="{{ route('admin.users') }}" class="btn btn-ghost">Reset</a>
    </form>
  </div>
</div>

{{-- Users Table --}}
<div class="card">
  <div class="card-header">
    <div class="card-title">All Users <span class="badge badge-primary">{{ $users->total() }}</span></div>
  </div>
  <div class="card-body p-0">
    <div class="table-container">
      <table>
        <thead>
          <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Role</th>
            <th>Phone</th>
            <th>Joined</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          @forelse($users as $user)
          <tr>
            <td>
              <div style="display:flex;align-items:center;gap:10px;">
                <img src="{{ $user->photoUrl() }}" style="width:36px;height:36px;border-radius:50%;object-fit:cover;">
                <div style="font-weight:600;">{{ $user->name }}</div>
              </div>
            </td>
            <td style="color:var(--text-muted);">{{ $user->email }}</td>
            <td>
              <span class="badge {{ $user->role === 'provider' ? 'badge-info' : 'badge-success' }}">
                {{ ucfirst($user->role) }}
              </span>
            </td>
            <td>{{ $user->phone ?? '—' }}</td>
            <td>{{ $user->created_at->format('M d, Y') }}</td>
            <td>
              <form method="POST" action="{{ route('admin.users.delete', $user) }}"
                    onsubmit="return confirm('Delete {{ addslashes($user->name) }}? This cannot be undone.')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm">
                  <i class="fas fa-trash"></i> Delete
                </button>
              </form>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="6" style="text-align:center;color:var(--text-muted);padding:32px;">No users found.</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
  @if($users->hasPages())
  <div class="card-body" style="display:flex;justify-content:center;">
    {{ $users->withQueryString()->links() }}
  </div>
  @endif
</div>
@endsection
