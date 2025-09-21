<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Video;
use App\Services\YouTubeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    protected YouTubeService $youtubeService;

    public function __construct(YouTubeService $youtubeService)
    {
        $this->youtubeService = $youtubeService;
        $this->middleware('auth');
    }

    /**
     * Store a newly created comment in storage.
     */
    public function store(Request $request, Video $video)
    {
        $validated = $request->validate([
            'content' => 'required|string',
        ]);

        try {
            $comment = $this->youtubeService->addComment($video, $validated['content']);

            if ($request->expectsJson()) {
                return response()->json($comment);
            }

            return redirect()->route('videos.show', $video->youtube_id)
                ->with('success', 'Comment added successfully');
        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json(['error' => $e->getMessage()], 500);
            }

            return redirect()->route('videos.show', $video->youtube_id)
                ->with('error', 'Failed to add comment: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Store a reply to a comment.
     */
    public function reply(Request $request, Comment $comment)
    {
        $validated = $request->validate([
            'content' => 'required|string',
        ]);

        try {
            $reply = $this->youtubeService->replyToComment($comment, $validated['content']);

            if ($request->expectsJson()) {
                return response()->json($reply);
            }

            return redirect()->route('videos.show', $comment->video->youtube_id)
                ->with('success', 'Reply added successfully');
        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json(['error' => $e->getMessage()], 500);
            }

            return redirect()->route('videos.show', $comment->video->youtube_id)
                ->with('error', 'Failed to add reply: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified comment from storage.
     */
    public function destroy(Comment $comment)
    {
        try {
            $videoId = $comment->video->youtube_id;
            $this->youtubeService->deleteComment($comment);

            if (request()->expectsJson()) {
                return response()->json(['success' => true]);
            }

            return redirect()->route('videos.show', $videoId)
                ->with('success', 'Comment deleted successfully');
        } catch (\Exception $e) {
            if (request()->expectsJson()) {
                return response()->json(['error' => $e->getMessage()], 500);
            }

            return redirect()->route('videos.show', $comment->video->youtube_id)
                ->with('error', 'Failed to delete comment: ' . $e->getMessage());
        }
    }

    /**
     * API endpoint to get comments for a video.
     */
    public function apiIndex(Video $video)
    {
        try {
            $comments = $video->comments()->with('replies')->whereNull('parent_id')->get();
            return response()->json($comments);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * API endpoint to add a comment to a video.
     */
    public function apiStore(Request $request, Video $video)
    {
        return $this->store($request, $video);
    }

    /**
     * API endpoint to reply to a comment.
     */
    public function apiReply(Request $request, Comment $comment)
    {
        return $this->reply($request, $comment);
    }

    /**
     * API endpoint to delete a comment.
     */
    public function apiDestroy(Comment $comment)
    {
        return $this->destroy($comment);
    }
}
