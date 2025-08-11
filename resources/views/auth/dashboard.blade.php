<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h2>Welcome to your Dashboard</h2>
    <p>You are logged in!</p>
    <h3>Your Blogs:</h3>
    @if ($blogs->isEmpty())
        <p>You haven't added any blogs yet.</p>
    @else
        <ul>
            @foreach ($blogs as $blog)
                <li>
                    <strong>{{ $blog->title }}</strong> - {{ $blog->created_at->format('d M Y') }}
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
    @endif

    <a href="{{ route('blogs.create') }}" class="btn btn-primary">Create New Blog</a>

    <a href="#" class="btn btn-danger" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>
</div>
</body>
</html>
