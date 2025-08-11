<!DOCTYPE html>
<html>
<head>
    <title>All Blogs</title>
</head>
<body>
    <h1>All Blogs</h1>
    <ul>
        @foreach ($blogs as $blog)
            <li>
                <strong>{{ $blog->title }}</strong> 
                <a href="{{ route('blogs.show', $blog) }}">View</a>
                <a href="{{ route('blogs.edit', $blog) }}">Edit</a>
                <form action="{{ route('blogs.destroy', $blog) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Are you sure?')">Delete</button>
                </form>
            </li>
        @endforeach
    </ul>
</body>
</html>
