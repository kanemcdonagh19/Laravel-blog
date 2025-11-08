<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    public function createPost(Request $request)
    {
        $inputs = $request->validate([
            "title" => "required",
            "body" => "required",
        ]);

        $inputs['title'] = strip_tags($inputs['title']);
        $inputs['body'] = strip_tags($inputs['body']);
        $inputs['user_id'] = Auth::id();
        Post::create($inputs);
        return redirect('/');
    }


    public function showEditScreen(Post $post)
    {
        if (Auth::user()->id !== $post->user_id) {
            return redirect('/');
        }
        return view('edit-post', ['post' => $post]);
    }

    public function actuallyUpdatePost(Post $post, Request $request)
    {
        if (Auth::user()->id !== $post->user_id) {
            return redirect('/');
        }
        $inputs = $request->validate([
            'title' => 'required',
            'body' => 'required'
        ]);

        $inputs['title'] = strip_tags($inputs['title']);
        $inputs['body'] = strip_tags($inputs['body']);

        $post->update($inputs);
        return redirect('/');
    }

    public function deletePost(Post $post)
    {
        if (Auth::user()->id === $post->user_id) {
            $post->delete();
        }
        return redirect('/');
    }
}
