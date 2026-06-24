<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    /**
     * Get comments for an article (Public)
     */
    public function index(Article $article)
    {
        $comments = $article->comments()
            ->with('author')
            ->where('status', 'approved')
            ->whereNull('parent_id') // Top level
            ->with('replies.author') // Nested replies
            ->latest()
            ->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $comments
        ]);
    }

    /**
     * Post a comment (Auth required)
     */
    public function store(Request $request, Article $article)
    {
        $request->validate([
            'content' => 'required|string|max:1000',
            'parent_id' => 'nullable|exists:comments,id',
        ]);

        $comment = Comment::create([
            'article_id' => $article->id,
            'user_id' => Auth::id(),
            'parent_id' => $request->parent_id,
            'content' => $request->content,
            'status' => 'pending', // Requires Moderation
        ]);

        return response()->json([
            'success' => true,
            'data' => $comment,
            'message' => 'Comment submitted for moderation'
        ]);
    }

    /**
     * Moderate a comment (Editor/Admin only)
     */
    public function moderate(Comment $comment, Request $request)
    {
        $request->validate(['status' => 'required|in:approved,spam,rejected']);
        $comment->update(['status' => $request->status]);

        return response()->json([
            'success' => true,
            'message' => 'Comment ' . $request->status
        ]);
    }
}
