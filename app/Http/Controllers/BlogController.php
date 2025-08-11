<?php
namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    // Display list of blogs 
    public function index()
    {
        $blogs = Blog::all();
        return view('blogs.index', compact('blogs'));
    }

    //  creating a new blog
    public function create()
    {
        return view('blogs.create');
    }

    // Store new blog
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        auth()->user()->blogs()->create($data);

        return redirect()->route('dashboard')->with('success', 'Blog created successfully!');
    }

    // Show a single blog
    public function show(Blog $blog)
    {
        return view('blogs.show', compact('blog'));
    }

    //  edit 
    public function edit(Blog $blog)
    {
        return view('blogs.edit', compact('blog'));
    }

    // Update blog
    public function update(Request $request, Blog $blog)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $blog->update($data);

        return redirect()->route('dashboard')->with('success', 'Blog updated successfully!');
    }

    // Delete blog
    public function destroy(Blog $blog)
    {
        $blog->delete();
        return redirect()->route('dashboard')->with('success', 'Blog deleted successfully!');
    }
     public function test(Blog $blog){

     }

}
