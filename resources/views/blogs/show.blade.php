<!DOCTYPE html>
<html>
<head>
    <title>{{ $blog->title }}</title>
</head>
<body>
    <h1>{{ $blog->title }}</h1>
    <p>{{ $blog->content }}</p>
    <p><small>Created on: {{ $blog->created_at->format('d M Y') }}</small></p>
    <a href="{{ route('blogs.edit', $blog) }}">Edit Blog</a>
    <form action="{{ route('blogs.destroy', $blog) }}" method="POST" style="display:inline;">
        @csrf
        @method('DELETE')
        <button type="submit" onclick="return confirm('Are you sure?')">Delete Blog</button>
    </form>
    <a href="{{ route('dashboard') }}">Back to Dashboard</a>
</body>
</html>
