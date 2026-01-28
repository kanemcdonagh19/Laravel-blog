<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    public function index()
    {
        $allPosts = Post::with('user')->latest()->get();
        $userPosts = [];

        if (Auth::check()) {
            $userPosts = Auth::user()->posts()->latest()->get();
        }

        return view('home', [
            'allPosts' => $allPosts,
            'userPosts' => $userPosts,
            'name' => optional(Auth::user())->name
        ]);
    }

    public function show(Post $post)
    {
        return view('posts.show', ['post' => $post->load('user')]);
    }

    public function createPost(Request $request)
    {
        $inputs = $request->validate([
            "title" => "required",
            "body" => "required",
        ]);

        $inputs['title'] = strip_tags($inputs['title']);
        $inputs['body'] = strip_tags($inputs['body']);

        Auth::user()->posts()->create($inputs);

        return redirect('/')->with('success', 'Post created successfully!');
    }

    public function showEditScreen(Post $post)
    {
        if (Auth::user()->id !== $post->user_id) {
            return redirect('/')->with('error', 'Unauthorized action!');
        }
        return view('edit-post', ['post' => $post]);
    }

    public function actuallyUpdatePost(Post $post, Request $request)
    {
        if (Auth::user()->id !== $post->user_id) {
            return redirect('/')->with('error', 'Unauthorized action!');
        }
        $inputs = $request->validate([
            'title' => 'required',
            'body' => 'required'
        ]);

        $inputs['title'] = strip_tags($inputs['title']);
        $inputs['body'] = strip_tags($inputs['body']);

        $post->update($inputs);
        return redirect('/')->with('success', 'Post updated successfully!');
    }

    public function deletePost(Post $post)
    {
        if (Auth::user()->id === $post->user_id) {
            $post->delete();
            return redirect('/')->with('success', 'Post deleted successfully!');
        }
        return redirect('/')->with('error', 'Unauthorized action!');
    }
}
