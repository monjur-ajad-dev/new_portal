<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class SeoController extends Controller
{
    /**
     * Provide robots.txt content
     */
    public function robots()
    {
        return response("User-agent: *\nAllow: /\nSitemap: " . url('/sitemap.xml'), 200)
            ->header('Content-Type', 'text/plain');
    }

    /**
     * Get dynamic SEO meta data for a single news article
     */
    public function getMetaData($slug)
    {
        $article = Article::where('slug', $slug)->first();
        
        if (!$article) return response()->json(['success' => false]);

        return response()->json([
            'success' => true,
            'data' => [
                'title' => $article->title . ' | News Portal',
                'description' => $article->excerpt ?? Str::limit(strip_tags($article->content), 160),
                'og_image' => $article->featured_image ?? url('/default-news.jpg'),
                'og_type' => 'article',
                'canonical' => url('/news/' . $article->slug),
            ]
        ]);
    }
}
