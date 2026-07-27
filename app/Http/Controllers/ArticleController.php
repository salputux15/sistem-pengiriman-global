<?php
namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $category = $request->get('category');
        
        $articles = Article::published()
            ->when($search, fn($q) => $q->where('title', 'like', "%{$search}%"))
            ->when($category, fn($q) => $q->where('category', $category))
            ->orderBy('published_at', 'desc')
            ->paginate(12);
            
        $categories = Article::published()->select('category')->distinct()->pluck('category');
            
        return view('articles.index', compact('articles', 'search', 'category', 'categories'));
    }

    public function show($slug)
    {
        $article = Article::where('slug', $slug)->published()->firstOrFail();
        
        $related = Article::published()
            ->where('category', $article->category)
            ->where('id', '!=', $article->id)
            ->inRandomOrder()
            ->take(3)
            ->get();
            
        return view('articles.show', compact('article', 'related'));
    }
}
