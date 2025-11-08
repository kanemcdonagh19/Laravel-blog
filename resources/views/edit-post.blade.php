<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Post</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h3 class="mb-0">Edit Post</h3>
        </div>

        <div class="card-body">
            <form action="/edit-post/{{ $post->id }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="title" class="form-label">Title</label>
                    <input 
                        type="text" 
                        name="title" 
                        id="title" 
                        class="form-control" 
                        value="{{ $post->title }}" 
                        placeholder="Enter post title"
                        required>
                </div>

                <div class="mb-3">
                    <label for="body" class="form-label">Content</label>
                    <textarea 
                        name="body" 
                        id="body" 
                        class="form-control" 
                        rows="5" 
                        placeholder="Write your post..." 
                        required>{{ $post->body }}</textarea>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="/" class="btn btn-outline-secondary">Cancel</a>
                    <button type="submit" class="btn btn-success">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>
