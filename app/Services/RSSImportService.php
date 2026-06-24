<?php

namespace App\Services;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Support\Str;

/**
 * Service to handle News Import from RSS feed sources.
 */
class RSSImportService
{
    /**
     * Fetch and Parse RSS Feed.
     */
    public function importFromUrl($url, $categoryId)
    {
        try {
            $rss = simplexml_load_file($url);
            $items = [];
            
            foreach ($rss->channel->item as $item) {
                // Auto-create or fetch category?
                $article = Article::firstOrCreate([
                    'slug' => Str::slug($item->title)
                ], [
                    'category_id' => $categoryId,
                    'author_id' => 1, // System User
                    'title' => (string) $item->title,
                    'content' => (string) $item->description,
                    'status' => 'draft', // Requires Manual Review
                    'published_at' => now(),
                ]);
                
                $items[] = $article;
            }
            
            return $items;
        } catch (\Exception $e) {
            \Log::error("RSS Import Error: " . $e->getMessage());
            return [];
        }
    }
}
