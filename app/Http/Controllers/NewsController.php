<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Contracts\View\View;

class NewsController extends Controller
{
    public function index(): View
    {
        return view('berita.index', [
            'articles' => Article::query()
                ->where('status', 'published')
                ->where('published_at', '<=', now())
                ->latest('published_at')
                ->paginate(9),
        ]);
    }

    public function show(string $article): View
    {
        $article = Article::query()
            ->where('slug', $article)
            ->where('status', 'published')
            ->where('published_at', '<=', now())
            ->firstOrFail();

        return view('berita.show', compact('article'));
    }
}
