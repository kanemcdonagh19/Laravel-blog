@extends('layouts.app')

@section('title', $post->title . ' - ModernBlog')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <a href="{{ route('home') }}" class="btn btn-link text-decoration-none mb-4 text-muted">
                &larr; Back to Feed
            </a>

            <article class="glass-card p-5">
                <header class="mb-5">
                    <h1 class="display-4 fw-bold mb-4">{{ $post->title }}</h1>
                    <div class="d-flex align-items-center">
                        <div class="avatar-wrapper me-3">
                            <img src="{{ $post->user->avatar_url }}" alt="{{ $post->user->name }}" class="user-avatar-lg">
                        </div>
                        <div>
                            <div class="badge-user mb-2">
                                {{ $post->user->name }}
                            </div>
                            <div class="text-muted small">
                                Published {{ $post->created_at->diffForHumans() }}
                            </div>
                        </div>
                    </div>
                </header>

                <div class="post-content fs-5 lh-lg" style="color: var(--text-main); opacity: 0.9;">
                    {!! nl2br(e($post->body)) !!}
                </div>

                @auth
                    @if(Auth::id() === $post->user_id)
                        <hr class="my-5 border-0"
                            style="height: 1px; background: linear-gradient(to right, transparent, var(--accent-gold), transparent);">
                        <div class="d-flex gap-3">
                            <a href="/edit-post/{{ $post->id }}" class="btn btn-primary px-4">Edit Post</a>
                            <form action="/delete-post/{{ $post->id }}" method="POST"
                                onsubmit="return confirm('Are you sure you want to delete this post?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-outline-danger rounded-3 px-4">Delete</button>
                            </form>
                        </div>
                    @endif
                @endauth
            </article>
        </div>
    </div>
@endsection