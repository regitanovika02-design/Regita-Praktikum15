<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ArticleController extends Controller
{
    /**
     * Halaman Admin - Daftar Berita
     */
    public function index()
    {
        $articles = Article::with([
            'category',
            'tags',
            'user.profile'
        ])->latest()->get();

        return view('admin.articles.index', compact('articles'));
    }

    /**
     * Form Tambah Berita
     */
    public function create()
    {
        $categories = Category::all();
        $tags = Tag::all();

        return view('admin.articles.create', compact('categories', 'tags'));
    }

    /**
     * Simpan Berita Baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|max:255',
            'content'     => 'required',
            'category_id' => 'required',
            'image'       => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $imageName = null;

        if ($request->hasFile('image')) {
            $image = $request->file('image');

            $imageName = time() . '.' . $image->getClientOriginalExtension();

            $image->storeAs('articles', $imageName, 'public');
        }

        $article = Article::create([
            'title'       => $request->title,
            'slug'        => Str::slug($request->title),
            'content'     => $request->content,
            'category_id' => $request->category_id,
            'user_id'     => auth()->id(),
            'image'       => $imageName,
        ]);

        if ($request->filled('tags')) {
            $article->tags()->attach($request->tags);
        }

        return redirect()
            ->route('articles.index')
            ->with('success', 'Berita berhasil ditambahkan!');
    }

    /**
     * Frontend Detail Berita
     * /berita/{slug}
     */
    public function show($slug)
    {
        $article = Article::with([
            'category',
            'tags',
            'user.profile'
        ])
        ->where('slug', $slug)
        ->firstOrFail();

        return view('berita.show', compact('article'));
    }

    /**
     * Form Edit Berita
     */
    public function edit($id)
    {
        $article = Article::findOrFail($id);

        $categories = Category::all();
        $tags = Tag::all();

        return view(
            'admin.articles.edit',
            compact('article', 'categories', 'tags')
        );
    }

    /**
     * Update Berita
     */
    public function update(Request $request, $id)
    {
        $article = Article::findOrFail($id);

        $request->validate([
            'title'       => 'required|max:255',
            'content'     => 'required',
            'category_id' => 'required',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $article->title = $request->title;
        $article->slug = Str::slug($request->title);
        $article->content = $request->content;
        $article->category_id = $request->category_id;

        if ($request->hasFile('image')) {

            if (
                $article->image &&
                Storage::disk('public')->exists('articles/' . $article->image)
            ) {
                Storage::disk('public')->delete(
                    'articles/' . $article->image
                );
            }

            $image = $request->file('image');

            $imageName = time() . '.' . $image->getClientOriginalExtension();

            $image->storeAs('articles', $imageName, 'public');

            $article->image = $imageName;
        }

        $article->save();

        if ($request->has('tags')) {
            $article->tags()->sync($request->tags);
        } else {
            $article->tags()->sync([]);
        }

        return redirect()
            ->route('articles.index')
            ->with('success', 'Berita berhasil diperbarui!');
    }

    /**
     * Hapus Berita + Hapus File Gambar
     */
    public function destroy($id)
    {
        $article = Article::findOrFail($id);

        if (
            $article->image &&
            Storage::disk('public')->exists('articles/' . $article->image)
        ) {
            Storage::disk('public')->delete(
                'articles/' . $article->image
            );
        }

        $article->delete();

        return redirect()
            ->route('articles.index')
            ->with('success', 'Berita dan file gambar berhasil dihapus.');
    }
}