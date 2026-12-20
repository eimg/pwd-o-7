<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate(['search' => ['nullable', 'string', 'max:200'], 'category' => ['nullable', 'integer', 'exists:categories,id'], 'mine' => ['nullable', 'in:1']]);
        $search = $filters['search'] ?? '';
        $posts = Post::with(['user', 'category'])->withCount('comments')
            ->when($search !== '', fn ($q) => $q->where(fn ($q) => $q->where('title', 'like', '%'.$search.'%')->orWhere('body', 'like', '%'.$search.'%')))
            ->when($filters['category'] ?? null, fn ($q, $id) => $q->where('category_id', $id))
            ->when($request->boolean('mine'), fn ($q) => $q->where('user_id', $request->user()?->id ?? 0))
            ->latest()->latest('id')->paginate(9)->withQueryString();

        return view('posts.index', ['posts' => $posts, 'categories' => Category::withCount('posts')->orderBy('name')->get()]);
    }

    public function create(): View
    {
        return view('posts.form', ['post' => new Post, 'categories' => Category::orderBy('name')->get()]);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'], 'body' => ['required', 'string', 'max:100000'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'feature_image' => ['required', 'string', 'max:255', 'url:https', 'regex:~^https://picsum\.photos/(?:seed/[a-zA-Z0-9_-]+/)?[0-9]+(?:/[0-9]+)?(?:\?[^\s]*)?$~'],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $post = $request->user()->posts()->create($this->validated($request));

        return to_route('posts.show', $post)->with('status', 'Your story is published.');
    }

    public function show(Post $post): View
    {
        $post->load(['user', 'category']);

        return view('posts.show', ['post' => $post, 'comments' => $post->comments()->with('user')->latest()->paginate(15)]);
    }

    public function edit(Post $post): View
    {
        Gate::authorize('update', $post);

        return view('posts.form', ['post' => $post, 'categories' => Category::orderBy('name')->get()]);
    }

    public function update(Request $request, Post $post): RedirectResponse
    {
        Gate::authorize('update', $post);
        $post->update($this->validated($request));

        return to_route('posts.show', $post)->with('status', 'Story updated.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        Gate::authorize('delete', $post);
        $post->delete();

        return to_route('posts.index')->with('status','Story deleted.');
    }
}
