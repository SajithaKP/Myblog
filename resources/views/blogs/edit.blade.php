<!DOCTYPE html>
<html>
<head>
    <title>Edit Blog</title>
</head>
<body>
    <h1>Edit Blog</h1>
    @if($errors->any())
        <ul>
            @foreach($errors->all() as $error)
                <li style="color:red;">{{ $error }}</li>
            @endforeach
        </ul>
    @endif
    <form action="{{ route('blogs.update', $blog) }}" method="POST">
        @csrf
        @method('PATCH')

        <label for="title">Title:</label>
        <input type="text" name="title" id="title" value="{{ $blog->title }}" required>
        <br>

        <label for="content">Content:</label>
        <textarea name="content" id="content" rows="5" required>{{ $blog->content }}</textarea>
        <br>

        <button type="submit">Update Blog</button>
    </form>
    <a href="{{ route('dashboard') }}">Back to Dashboard</a>
</body>
</html>
