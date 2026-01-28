@extends('layouts.app')

@section('title', 'Edit Post - ModernBlog')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="d-flex align-items-center mb-4">
                <a href="{{ route('home') }}" class="btn btn-outline-primary rounded-pill me-3 px-4">
                    &larr; Cancel
                </a>
                <h2 class="fw-bold mb-0">Edit Your Story</h2>
            </div>

            <div class="glass-card p-5">
                <form action="/edit-post/{{ $post->id }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="title" class="form-label small fw-semibold text-muted text-uppercase">Title</label>
                        <input type="text" name="title" id="title" class="form-control form-control-lg border-0 rounded-3"
                            value="{{ old('title', $post->title) }}" placeholder="Enter post title" required>
                        @error('title') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="mb-5">
                        <label for="body" class="form-label small fw-semibold text-muted text-uppercase">Content</label>
                        <textarea name="body" id="body" class="form-control border-0 rounded-3" rows="8"
                            placeholder="Write your post..." required>{{ old('body', $post->body) }}</textarea>
                        @error('body') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary px-5 py-3 shadow-sm">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection