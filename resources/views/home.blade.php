@extends('layouts.app')

@section('title', 'Feed - ModernBlog')

@section('content')

    @auth
        <!-- Authenticated Header -->
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold text-gradient">Welcome back, {{ $name }}!</h2>
            <p class="text-muted">What's on your mind today?</p>
        </div>

        <!-- Create Post Section -->
        <div class="row justify-content-center mb-5">
            <div class="col-md-8">
                <div class="glass-card p-4">
                    <h4 class="fw-bold mb-4">Create New Post</h4>
                    <form action="/create-post" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="title" class="form-label small fw-semibold text-muted text-uppercase">Title</label>
                            <input type="text" name="title" class="form-control form-control-lg border-0 rounded-3"
                                placeholder="A catchy title..." required>
                        </div>
                        <div class="mb-4">
                            <label for="body" class="form-label small fw-semibold text-muted text-uppercase">Your
                                Thoughts</label>
                            <textarea name="body" class="form-control border-0 rounded-3" rows="3"
                                placeholder="What's happening?" required></textarea>
                        </div>
                        <button class="btn btn-primary w-100 py-3 shadow-none">Share Post</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Personal & Global Feed Tabs -->
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <ul class="nav nav-pills mb-4 justify-content-center" id="pills-tab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active px-4 py-2 rounded-pill fw-semibold me-2" id="pills-global-tab"
                            data-bs-toggle="pill" data-bs-target="#pills-global" type="button" role="tab">Global Feed</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link px-4 py-2 rounded-pill fw-semibold" id="pills-user-tab" data-bs-toggle="pill"
                            data-bs-target="#pills-user" type="button" role="tab">My Posts</button>
                    </li>
                </ul>

                <div class="tab-content" id="pills-tabContent">
                    <!-- Global Feed -->
                    <div class="tab-pane fade show active" id="pills-global" role="tabpanel">
                        <div class="row">
                            @forelse ($allPosts as $post)
                                <div class="col-md-6 mb-4">
                                    <div class="glass-card p-4 h-100 d-flex flex-column">
                                        <div class="mb-3 d-flex align-items-center">
                                            <div class="avatar-wrapper me-2">
                                                <img src="{{ $post->user->avatar_url }}" alt="{{ $post->user->name }}"
                                                    class="user-avatar-sm">
                                            </div>
                                            <span class="badge-user small">{{ $post->user->name }}</span>
                                        </div>
                                        <h3 class="h4 fw-bold mb-3">
                                            <a href="{{ route('posts.show', $post) }}" class="post-title">{{ $post->title }}</a>
                                        </h3>
                                        <p class="text-muted flex-grow-1">{{ Str::limit($post->body, 120) }}</p>
                                        <div class="mt-3 text-muted small">
                                            {{ $post->created_at->diffForHumans() }}
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="col-12 text-center py-5">
                                    <p class="text-muted">No posts yet. Be the first to share something!</p>
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <!-- My Posts -->
                    <div class="tab-pane fade" id="pills-user" role="tabpanel">
                        <div class="row">
                            @forelse ($userPosts as $post)
                                <div class="col-md-6 mb-4">
                                    <div class="glass-card p-4 h-100 d-flex flex-column"
                                        style="border-left: 4px solid var(--accent-gold) !important;">
                                        <div class="mb-3 d-flex align-items-center">
                                            <div class="avatar-wrapper me-2">
                                                <img src="{{ $post->user->avatar_url }}" alt="{{ $post->user->name }}"
                                                    class="user-avatar-sm">
                                            </div>
                                            <span class="badge-user small">You</span>
                                        </div>
                                        <h3 class="h4 fw-bold mb-3">
                                            <a href="{{ route('posts.show', $post) }}" class="post-title">{{ $post->title }}</a>
                                        </h3>
                                        <p class="text-muted flex-grow-1">{{ Str::limit($post->body, 120) }}</p>
                                        <div class="d-flex justify-content-between align-items-center mt-3">
                                            <div class="text-muted small">
                                                {{ $post->created_at->diffForHumans() }}
                                            </div>
                                            <div class="d-flex gap-2">
                                                <a href="/edit-post/{{ $post->id }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                                <form action="/delete-post/{{ $post->id }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-sm btn-outline-danger">Delete</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="col-12 text-center py-5">
                                    <p class="text-muted">You haven't posted anything yet.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>

    @else
        <!-- Guest Welcome -->
        <div id="auth" class="row align-items-center py-5">
            <div class="col-lg-6 mb-5 mb-lg-0">
                <h1 class="display-3 fw-bold mb-4">Share Your Story with the World.</h1>
                <p class="lead text-muted mb-5">Join our community of writers and readers. A premium space for modern thoughts
                    and beautiful interactions.</p>
                <div class="d-flex gap-3">
                    <a href="#register" class="btn btn-primary btn-lg px-5">Join Now</a>
                    <a href="#global-feed" class="btn btn-outline-primary btn-lg px-5">Read Posts</a>
                </div>
            </div>

            <div class="col-lg-5 offset-lg-1">
                <div class="glass-card p-4 mb-4" id="login">
                    <h4 class="fw-bold mb-4">Login</h4>
                    <form action="/login" method="POST">
                        @csrf
                        <div class="mb-3">
                            <input type="text" name="loginName" class="form-control form-control-lg border-0 bg-light"
                                placeholder="Name" required>
                        </div>
                        <div class="mb-4">
                            <input type="password" name="loginPassword" class="form-control form-control-lg border-0"
                                placeholder="Password" required>
                        </div>
                        <button class="btn btn-primary w-100 py-3">Log In</button>
                        @if($errors->has('loginName'))
                            <div class="text-danger small mt-2">{{ $errors->first('loginName') }}</div>
                        @endif
                    </form>
                </div>

                <div class="glass-card p-4" id="register">
                    <h4 class="fw-bold mb-4 text-center">New Here? Register</h4>
                    <form action="/register" method="POST">
                        @csrf
                        <div class="mb-3">
                            <input type="text" name="name" class="form-control border-0 bg-light" placeholder="Full Name"
                                value="{{ old('name') }}" required>
                            @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="mb-3">
                            <input type="email" name="email" class="form-control border-0 bg-light" placeholder="Email Address"
                                value="{{ old('email') }}" required>
                            @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="mb-4">
                            <input type="password" name="password" class="form-control border-0" placeholder="Strong Password"
                                required>
                            @error('password') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <button class="btn btn-outline-primary w-100 py-3">Create Account</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Public Feed for Guests -->
        <div id="global-feed" class="py-5">
            <h2 class="fw-bold mb-4 text-center">Recent Stories</h2>
            <div class="row">
                @forelse ($allPosts as $post)
                    <div class="col-md-4 mb-4">
                        <div class="glass-card p-4 h-100 d-flex flex-column">
                            <div class="mb-3 d-flex align-items-center">
                                <div class="avatar-wrapper me-2">
                                    <img src="{{ $post->user->avatar_url }}" alt="{{ $post->user->name }}" class="user-avatar-sm">
                                </div>
                                <span class="badge-user small">{{ $post->user->name }}</span>
                            </div>
                            <h3 class="h4 fw-bold mb-3">
                                <a href="{{ route('posts.show', $post) }}" class="post-title">{{ $post->title }}</a>
                            </h3>
                            <p class="text-muted flex-grow-1">{{ Str::limit($post->body, 100) }}</p>
                            <div class="mt-3 text-muted small">
                                {{ $post->created_at->diffForHumans() }}
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-muted text-center">No posts yet. Start by creating an account!</p>
                @endforelse
            </div>
        </div>
    @endauth

@endsection