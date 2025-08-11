<!DOCTYPE html>
<html>
<head>
    <title>Create Blog</title>
</head>
<body>
    <h1>Create a New Blog</h1>
    @if($errors->any())
        <ul>
            @foreach($errors->all() as $error)
                <li style="color:red;">{{ $error }}</li>
            @endforeach
        </ul>
    @endif
    <form action="{{ route('blogs.store') }}" method="POST">
        @csrf
        <label for="title">Title:</label>
        <input type="text" name="title" id="title" value="{{ old('title') }}" required>
        <br>

        <label for="content">Content:</label>
        <textarea name="content" id="content" rows="5" required>{{ old('content') }}</textarea>
        <br>

        <button type="submit">Create Blog</button>
    </form>
    <a href="{{ route('dashboard') }}">Back to Dashboard</a>
</body>
</html>
