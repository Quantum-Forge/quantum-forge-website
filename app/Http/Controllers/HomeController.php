<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Support\Str;

class HomeController extends Controller
{
    public function index()
    {
        $newsArticles = Article::query()
            ->whereNotNull('image_url')
            ->where('image_url', '!=', '')
            ->with('category:id,name')
            ->orderByDesc('published_at')
            ->orderByDesc('created_at')
            ->take(3)
            ->get();

        foreach ($newsArticles as $article) {
            $rawImageUrl = (string) ($article->image_url ?? '');

            if ($rawImageUrl === '') {
                $imageSrc = asset('images/logo.png');
            } elseif (preg_match('#^https?://#i', $rawImageUrl)) {
                $imageSrc = $rawImageUrl;
            } else {
                $imageSrc = asset('storage/' . ltrim($rawImageUrl, '/'));
            }

            $categoryLabel = (string) ($article->category->name ?? '');

            if ($categoryLabel === '') {
                $categoryLabel = 'Uncategorized';
            }

            $article->setAttribute('news_url', route('articles.details', $article->slug));
            $article->setAttribute('news_image_src', $imageSrc);
            $article->setAttribute('news_category_label', $categoryLabel);
            $article->setAttribute('news_title_short', Str::limit((string) ($article->title ?? ''), 48));
            $article->setAttribute('news_published_at', $article->published_at ?: $article->created_at);
        }

        return view('home', compact('newsArticles'));
    }
}
