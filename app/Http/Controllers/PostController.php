<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PostController extends Controller
{
    public function index(Request $request): Response
    {
        if ($request->user()->can('view-all-posts')) {
            $posts = Post::with('user')
                ->latest()
                ->get();

            return Inertia::render('posts/Index', [
                'posts' => $posts,
            ]);
        }

        $posts = Post::with('user')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return Inertia::render('posts/Index', [
            'posts' => $posts,
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('posts/Create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
        ]);

        $request->user()->posts()->create($validated);

        return redirect()->route('posts.index');
    }

    public function edit(Request $request, Post $post): Response
    {
        if($request->user()->cannot('update-all-posts') && $post->user->id !== $request->user()->id) {
            abort(403);
        }
        return Inertia::render('posts/Edit', [
            'post' => $post,
        ]);
    }

    public function update(Request $request, Post $post): RedirectResponse
    {
        if($request->user()->cannot('update-all-posts') && $post->user->id !== $request->user()->id) {
            abort(403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
        ]);

        $post->update($validated);

        return redirect()->route('posts.index');
    }

    public function destroy(Request $request, Post $post): RedirectResponse
    {
        if($request->user()->cannot('update-all-posts') && $post->user->id !== $request->user()->id) {
            abort(403);
        }

        $post->delete();

        return redirect()->route('posts.index');
    }
}
