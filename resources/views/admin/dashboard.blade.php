@extends('layouts.app')

@section('title', 'Admin Dashboard - ModernBlog')

@section('content')
    <div class="row mb-5">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="display-5 fw-bold text-gradient">⚡ Admin Dashboard</h1>
                <a href="{{ route('home') }}" class="btn btn-outline-primary">Back to Home</a>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-5">
        <div class="col-md-6 mb-4">
            <div class="glass-card p-4">
                <div class="d-flex align-items-center">
                    <div class="me-3" style="font-size: 2.5rem;">👥</div>
                    <div>
                        <h3 class="h2 fw-bold mb-0" style="color: var(--accent-gold);">{{ $users->count() }}</h3>
                        <p class="text-muted mb-0">Total Users</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="glass-card p-4">
                <div class="d-flex align-items-center">
                    <div class="me-3" style="font-size: 2.5rem;">📝</div>
                    <div>
                        <h3 class="h2 fw-bold mb-0" style="color: var(--accent-gold);">{{ $totalPosts }}</h3>
                        <p class="text-muted mb-0">Total Posts</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Users Table -->
    <div class="glass-card p-4">
        <h2 class="h3 fw-bold mb-4">User Management</h2>

        <div class="table-responsive">
            <table class="table table-dark table-hover">
                <thead>
                    <tr>
                        <th>Avatar</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Posts</th>
                        <th>Admin</th>
                        <th>Joined</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                        <tr>
                            <td>
                                <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="user-avatar-sm">
                            </td>
                            <td>
                                <strong>{{ $user->name }}</strong>
                                @if($user->id === auth()->id())
                                    <span class="badge bg-success ms-2">You</span>
                                @endif
                            </td>
                            <td class="text-muted">{{ $user->email }}</td>
                            <td>
                                <span class="badge-user">{{ $user->posts_count }} posts</span>
                            </td>
                            <td>
                                @if($user->is_admin)
                                    <span class="badge bg-warning text-dark">Admin</span>
                                @else
                                    <span class="badge bg-secondary">User</span>
                                @endif
                            </td>
                            <td class="text-muted small">{{ $user->created_at->diffForHumans() }}</td>
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    <!-- Reset Password Button -->
                                    <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal"
                                        data-bs-target="#resetPasswordModal{{ $user->id }}">
                                        🔑 Reset
                                    </button>

                                    <!-- Toggle Admin Button -->
                                    @if($user->id !== auth()->id())
                                        <form action="{{ route('admin.users.toggle-admin', $user) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-warning">
                                                @if($user->is_admin)
                                                    ⬇️ Revoke
                                                @else
                                                    ⬆️ Promote
                                                @endif
                                            </button>
                                        </form>

                                        <!-- Delete User Button -->
                                        <form action="{{ route('admin.users.delete', $user) }}" method="POST" class="d-inline"
                                            onsubmit="return confirm('Are you sure you want to delete {{ $user->name }} and all their posts?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger">
                                                🗑️ Delete
                                            </button>
                                        </form>
                                    @endif
                                </div>

                                <!-- Reset Password Modal -->
                                <div class="modal fade" id="resetPasswordModal{{ $user->id }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content"
                                            style="background: var(--glass-bg); border: 1px solid var(--glass-border);">
                                            <div class="modal-header border-0">
                                                <h5 class="modal-title">Reset Password for {{ $user->name }}</h5>
                                                <button type="button" class="btn-close btn-close-white"
                                                    data-bs-dismiss="modal"></button>
                                            </div>
                                            <form action="{{ route('admin.users.reset-password', $user) }}" method="POST">
                                                @csrf
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label class="form-label">New Password</label>
                                                        <input type="text" name="new_password" class="form-control"
                                                            placeholder="Enter new password (min 6 characters)" required
                                                            minlength="6">
                                                        <small class="text-muted">Note: Passwords are hashed for security. You
                                                            won't be able to view the current password.</small>
                                                    </div>
                                                </div>
                                                <div class="modal-footer border-0">
                                                    <button type="button" class="btn btn-outline-secondary"
                                                        data-bs-dismiss="modal">Cancel</button>
                                                    <button type="submit" class="btn btn-primary">Reset Password</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection