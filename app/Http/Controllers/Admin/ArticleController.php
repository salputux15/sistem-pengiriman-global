<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $status = $request->get('status');
        $articles = Article::with('user')
            ->when($search, fn($q) => $q->where('title', 'like', "%{$search}%"))
            ->when($status, fn($q) => $q->where('status', $status))
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        return view('admin.articles.index', compact('articles', 'search', 'status'));
    }

    public function create()
    {
        return view('admin.articles.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'   => 'required|string|max:200',
            'content' => 'required|string',
            'category'=> 'required|string',
            'status'  => 'required|in:draft,published',
        ]);

        Article::create([
            'title'        => $request->title,
            'slug'         => Article::generateSlug($request->title),
            'excerpt'      => $request->excerpt ?: Str::limit(strip_tags($request->content), 150),
            'content'      => $request->content,
            'category'     => $request->category,
            'status'       => $request->status,
            'author'       => auth()->user()->name,
            'user_id'      => auth()->id(),
            'published_at' => $request->status === 'published' ? now() : null,
        ]);

        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil ditambahkan.');
    }

    public function edit(Article $article)
    {
        return view('admin.articles.edit', compact('article'));
    }

    public function update(Request $request, Article $article)
    {
        $request->validate([
            'title'   => 'required|string|max:200',
            'content' => 'required|string',
            'category'=> 'required|string',
            'status'  => 'required|in:draft,published',
        ]);

        $wasPublished = $article->status === 'published';

        $article->update([
            'title'        => $request->title,
            'excerpt'      => $request->excerpt ?: Str::limit(strip_tags($request->content), 150),
            'content'      => $request->content,
            'category'     => $request->category,
            'status'       => $request->status,
            'published_at' => ($request->status === 'published' && !$wasPublished) ? now() : $article->published_at,
        ]);

        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Article $article)
    {
        $article->delete();
        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil dihapus.');
    }
}
