<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog Posts</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">



<div class="container py-5">
    @auth
    <!-- authenticated -->

    <h1 style="text-align: center;">Hello {{ $name }}</h1>
    <div class="text-center mb-4">
        <p class="fw-semibold text-success">🎉 Congrats! You are logged in.</p>
        <form action="/logout" method="POST" class="d-inline">
            @csrf
            <button class="btn btn-outline-danger btn-sm">Logout</button>
        </form>
    </div>

    <!-- Create Post Section -->
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Create New Post</h4>
        </div>
        <div class="card-body">
            <form action="/create-post" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="title" class="form-label">Title</label>
                    <input type="text" name="title" class="form-control" placeholder="Enter post title" required>
                </div>
                <div class="mb-3">
                    <label for="body" class="form-label">Content</label>
                    <textarea name="body" class="form-control" rows="4" placeholder="Write your post..." required></textarea>
                </div>
                <button class="btn btn-success w-100">Save Post</button>
            </form>
        </div>
    </div>

    <!-- All Posts Section -->
    <div class="card shadow-sm">
        <div class="card-header bg-secondary text-white">
            <h4 class="mb-0">All Posts</h4>
        </div>
        <div class="card-body">
            @foreach ($posts as $post)
            <div class="border rounded p-3 mb-3 bg-white shadow-sm">
                <h5 class="fw-bold">{{ $post['title'] }}</h5>
                <p>{{ $post['body'] }}</p>
                <div class="d-flex justify-content-between">
                    <a href="/edit-post/{{ $post->id }}" class="btn btn-sm btn-outline-primary">Edit</a>
                    <form action="/delete-post/{{ $post->id }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger">Delete</button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    @else
    <!-- non authenticated -->

    <!-- Registration -->
    <h1 style="text-align: center;" class="mb-2">Welcome to Kane's Demo blogs </h1>

    <div class="row justify-content-center">
        <div class="col-md-5 mb-4">
            <div class="card shadow-sm border-primary">
                <div class="card-header bg-primary text-white text-center">
                    <h4 class="mb-0">Register</h4>
                </div>
                <div class="card-body">
                    <form action="/register" method="POST">
                        @csrf
                        <div class="mb-3">
                            <input type="text" name="name" class="form-control" placeholder="Name" required>
                        </div>
                        <div class="mb-3">
                            <input type="email" name="email" class="form-control" placeholder="Email" required>
                        </div>
                        <div class="mb-3">
                            <input type="password" name="password" class="form-control" placeholder="Password" required>
                        </div>
                        <button class="btn btn-success w-100">Register</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Login -->
        <div class="col-md-5 mb-4">
            <div class="card shadow-sm border-secondary">
                <div class="card-header bg-secondary text-white text-center">
                    <h4 class="mb-0">Login</h4>
                </div>
                <div class="card-body">
                    <form action="/login" method="POST">
                        @csrf
                        <div class="mb-3">
                            <input type="text" name="loginName" class="form-control" placeholder="Name" required>
                        </div>
                        <div class="mb-3">
                            <input type="password" name="loginPassword" class="form-control" placeholder="Password" required>
                        </div>
                        <button class="btn btn-primary w-100">Log In</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @endauth
</div>
</body>
</html>
