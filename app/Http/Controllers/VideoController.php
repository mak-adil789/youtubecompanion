<?php

namespace App\Http\Controllers;

use App\Models\EventLog;
use App\Models\Video;
use App\Services\YouTubeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VideoController extends Controller
{
    protected YouTubeService $youtubeService;

    public function __construct(YouTubeService $youtubeService)
    {
        $this->youtubeService = $youtubeService;
        $this->middleware('auth');
    }

    /**
     * Display a listing of the videos.
     */
    public function index()
    {
        try {
            $videos = $this->youtubeService->getVideos();

            // Log the event
            EventLog::create([
                'user_id' => Auth::id(),
                'event_type' => 'videos_view',
                'resource_type' => 'video',
                'data' => ['message' => 'User viewed videos list'],
            ]);

            return view('videos.index', compact('videos'));
        } catch (\Exception $e) {
            return redirect()->route('home')->with('error', 'Failed to fetch videos: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified video.
     */
    public function show(string $id)
    {
        try {
            $youtubeVideo = $this->youtubeService->getVideo($id);

            // Get or create the video in our database
            $video = Video::firstOrCreate(
                ['youtube_id' => $id],
                [
                    'user_id' => Auth::id(),
                    'title' => $youtubeVideo->getSnippet()->getTitle(),
                    'description' => $youtubeVideo->getSnippet()->getDescription(),
                    'published_at' => $youtubeVideo->getSnippet()->getPublishedAt(),
                    'thumbnail_url' => $youtubeVideo->getSnippet()->getThumbnails()->getHigh()->getUrl(),
                ]
            );

            // Get comments for the video
            $comments = $this->youtubeService->getComments($id);

            // Get notes for the video
            $notes = $video->notes;

            // Log the event
            EventLog::create([
                'user_id' => Auth::id(),
                'event_type' => 'video_view',
                'resource_type' => 'video',
                'resource_id' => $video->id,
                'data' => ['message' => 'User viewed video details', 'video_id' => $id],
            ]);

            return view('videos.show', compact('video', 'youtubeVideo', 'comments', 'notes'));
        } catch (\Exception $e) {
            return redirect()->route('videos.index')->with('error', 'Failed to fetch video: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified video.
     */
    public function edit(Video $video)
    {
        return view('videos.edit', compact('video'));
    }

    /**
     * Update the specified video in storage.
     */
    public function update(Request $request, Video $video)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        try {
            $this->youtubeService->updateVideo($video, $validated);
            return redirect()->route('videos.show', $video->youtube_id)
                ->with('success', 'Video updated successfully');
        } catch (\Exception $e) {
            return redirect()->route('videos.edit', $video)
                ->with('error', 'Failed to update video: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * API endpoint to get all videos.
     */
    public function apiIndex()
    {
        try {
            $videos = Auth::user()->videos;
            return response()->json($videos);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * API endpoint to get a specific video.
     */
    public function apiShow(Video $video)
    {
        return response()->json($video);
    }

    /**
     * API endpoint to update a video.
     */
    public function apiUpdate(Request $request, Video $video)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        try {
            $updatedVideo = $this->youtubeService->updateVideo($video, $validated);
            return response()->json($updatedVideo);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
