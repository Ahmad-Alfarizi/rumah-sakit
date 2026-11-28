<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Article;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::published()->latest('published_at')->paginate(9);

        return view('public.articles.index', compact('articles'));
    }

    public function show(Article $article)
    {
        abort_unless($article->status === 'published', 404);

        return view('public.articles.show', compact('article'));
    }
}
