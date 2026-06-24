<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
    /**
     * Standard response format
     */
    protected function apiResponse($success, $data = [], $message = '', $code = 200)
    {
        return response()->json([
            'success' => $success,
            'data' => $data,
            'message' => $message,
            'errors' => null
        ], $code);
    }

    /**
     * List Articles (Admin version)
     */
    public function index(Request $request)
    {
        $query = Article::with(['category', 'author', 'tags'])->latest();

        // If not 'published' filter requested, return all (for admins)
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $articles = $query->paginate(30);
        
        return $this->apiResponse(true, $articles, 'Articles fetched successfully');
    }

    /**
     * Store Article (Initial stage)
     */
    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'content' => 'required',
            'excerpt' => 'nullable|string|max:500',
        ]);

        $article = Article::create([
            'category_id' => $request->category_id,
            'author_id' => $request->user()->id,
            'title' => $request->title,
            'slug' => \Illuminate\Support\Str::slug($request->title) . '-' . time(),
            'content' => $request->content,
            'excerpt' => $request->excerpt ?? substr(strip_tags($request->content), 0, 160),
            'status' => 'draft',
        ]);

        return $this->apiResponse(true, $article, 'Article created successfully');
    }

    /**
     * Update Article
     */
    public function update(Request $request, Article $article)
    {
        $request->validate([
            'category_id' => 'sometimes|required|exists:categories,id',
            'title' => 'sometimes|required|string|max:255',
            'content' => 'sometimes|required',
            'status' => 'sometimes|required|in:draft,pending,published',
        ]);

        if ($request->has('title')) {
            $request->merge(['slug' => Str::slug($request->title) . '-' . time()]);
        }

        $article->update($request->all());

        return $this->apiResponse(true, $article, 'Article updated successfully');
    }

    /**
     * Delete Article
     */
    public function destroy(Article $article)
    {
        $article->delete();
        return $this->apiResponse(true, [], 'Article deleted successfully');
    }

    /**
     * Submit for Review
     */
    public function submitReview(Article $article)
    {
        $article->update(['status' => 'pending']);
        return $this->apiResponse(true, $article, 'Article submitted for review');
    }

    /**
     * Approve and Publish (requires editor/admin permission)
     */
    public function approve(Article $article, Request $request)
    {
        $article->update([
            'status' => 'published',
            'editor_id' => $request->user()->id,
            'published_at' => now(),
        ]);

        return $this->apiResponse(true, $article, 'Article approved and published');
    }

    /**
     * Details
     */
    public function show($slug)
    {
        $article = Article::with(['category', 'author', 'tags'])->where('slug', $slug)->firstOrFail();
        $article->increment('view_count');
        
        return $this->apiResponse(true, $article, 'Article details fetched');
    }
}
