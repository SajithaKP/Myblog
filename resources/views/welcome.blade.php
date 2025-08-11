<!DOCTYPE html>
<html>
<head>
    <title>All Blogs</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h2>All Blogs</h2>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Title</th>
                <th>Author</th>
                <th>Content</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($blogs as $blog)
                <tr>
                    <td>{{ $blog->title }}</td>
                    <td>{{ $blog->user->name }}</td>
                    <td>{{ Str::limit($blog->content, 5) }}</td>
                    <td>{{ $blog->created_at->format('d M Y') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="mt-3">
        <p>Don't have an account? <a href="{{ route('register') }}">Register here</a></p>
    </div>
    <div class="mt-3">
        <a href="{{ route('login') }}" class="btn btn-secondary">Login</a>
    </div>
</div>
</body>
</html>
