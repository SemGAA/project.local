<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    public function index()
    {
        // Для админа показываем все посты, для пользователя - только свои
        if (Auth::user()->is_admin) {
            $posts = Post::with(['author', 'category'])->latest()->get();
        } else {
            $posts = Post::with(['author', 'category'])
                        ->where('author_id', Auth::id())
                        ->latest()
                        ->get();
        }
        
        return view('dashboard.posts.index', compact('posts'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('dashboard.posts.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'summary' => ['nullable', 'string'],
            'category_id' => ['required', 'exists:categories,id'],
            'featured_image' => ['nullable', 'url'],
            'is_published' => ['sometimes', 'boolean'],
        ]);

        $validated['author_id'] = Auth::id();
        $validated['is_published'] = $request->boolean('is_published');
        $validated['published_at'] = $request->boolean('is_published') ? now() : null;

        Post::create($validated);

        session()->flash('ok', 'Пост успешно создан');
        return redirect()->route('dashboard.posts.index');
    }

    public function edit(Post $post)
    {
        // Проверяем права доступа
        if (!$post->belongsToUser(Auth::user()) && !Auth::user()->is_admin) {
            session()->flash('alert', 'У вас нет прав для редактирования этого поста');
            return back();
        }

        $categories = Category::all();
        return view('dashboard.posts.edit', compact('post', 'categories'));
    }

    public function update(Request $request, Post $post)
    {
        // Проверяем права доступа
        if (!$post->belongsToUser(Auth::user()) && !Auth::user()->is_admin) {
            session()->flash('alert', 'У вас нет прав для редактирования этого поста');
            return back();
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'summary' => ['nullable', 'string'],
            'category_id' => ['required', 'exists:categories,id'],
            'featured_image' => ['nullable', 'url'],
            'is_published' => ['sometimes', 'boolean'],
        ]);

        $validated['is_published'] = $request->boolean('is_published');
        if ($request->boolean('is_published') && !$post->is_published) {
            $validated['published_at'] = now();
        }

        $post->update($validated);

        session()->flash('ok', 'Пост успешно обновлен');
        return redirect()->route('dashboard.posts.index');
    }

    public function destroy(Post $post)
    {
        // Проверяем права доступа
        if (!$post->belongsToUser(Auth::user()) && !Auth::user()->is_admin) {
            session()->flash('alert', 'У вас нет прав для удаления этого поста');
            return back();
        }

        $post->delete();
        session()->flash('ok', 'Пост успешно удален');
        return redirect()->route('dashboard.posts.index');
    }
}