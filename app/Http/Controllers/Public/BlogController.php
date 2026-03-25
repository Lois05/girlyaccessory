<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\ArticleBlog;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $articles = ArticleBlog::where('est_publie', true)
            ->orderBy('created_at', 'desc')
            ->paginate(9);

        $articlesRecents = ArticleBlog::where('est_publie', true)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Si vous n'avez pas de catégories dédiées au blog, utilisez une collection vide
        $categories = collect();

        return view('front.blog.index', compact('articles', 'articlesRecents', 'categories'));
    }

    public function show($slug)
    {
        $article = ArticleBlog::where('slug', $slug)
            ->where('est_publie', true)
            ->firstOrFail();

        $suggestions = ArticleBlog::where('est_publie', true)
            ->where('id', '!=', $article->id)
            ->inRandomOrder()
            ->limit(3)
            ->get();

        return view('front.blog.show', compact('article', 'suggestions'));
    }
}
