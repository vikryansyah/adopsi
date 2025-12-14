<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::where('is_published', true)
            ->with('user')
            ->latest()
            ->paginate(9);

        return view('articles.index', compact('articles'));
    }

    public function show(Article $article)
    {
        if (!$article->is_published && (!Auth::check() || Auth::id() !== $article->user_id)) {
            abort(404);
        }

        $article->load('user');
        return view('articles.show', compact('article'));
    }

    public function create()
    {
        if (!Auth::check() || !Auth::user()->isShelter()) {
            return redirect()->back()->with('error', 'Hanya shelter yang bisa membuat artikel.');
        }

        return view('articles.create');
    }

    public function store(Request $request)
    {
        if (!Auth::user()->isShelter()) {
            return redirect()->back()->with('error', 'Hanya shelter yang bisa membuat artikel.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'is_published' => 'boolean',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('articles', 'public');
        }

        Article::create([
            'user_id' => Auth::id(),
            'title' => $validated['title'],
            'content' => $validated['content'],
            'image' => $imagePath,
            'is_published' => $request->has('is_published'),
        ]);

        return redirect()->route('articles.index')->with('success', 'Artikel berhasil dibuat!');
    }

    public function manage()
    {
        if (!Auth::user()->isShelter()) {
            return redirect()->route('articles.index');
        }

        $articles = Article::where('user_id', Auth::id())->latest()->paginate(10);

        return view('articles.manage', compact('articles'));
    }

    public function edit(Article $article)
    {
        if (Auth::id() !== $article->user_id) {
            abort(403);
        }

        return view('articles.edit', compact('article'));
    }

    public function update(Request $request, Article $article)
    {
        if (Auth::id() !== $article->user_id) {
            abort(403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'is_published' => 'boolean',
        ]);

        if ($request->hasFile('image')) {
            if ($article->image) {
                Storage::disk('public')->delete($article->image);
            }
            $validated['image'] = $request->file('image')->store('articles', 'public');
        }

        $validated['is_published'] = $request->has('is_published');

        $article->update($validated);

        return redirect()->route('articles.manage')->with('success', 'Artikel berhasil diupdate!');
    }

    public function destroy(Article $article)
    {
        if (Auth::id() !== $article->user_id) {
            abort(403);
        }

        if ($article->image) {
            Storage::disk('public')->delete($article->image);
        }

        $article->delete();

        return redirect()->route('articles.manage')->with('success', 'Artikel berhasil dihapus!');
    }
}