<?php

namespace App\Services;

use App\Models\Comment;
use App\Models\EventLog;
use App\Models\User;
use App\Models\Video;
use Google_Client;
use Google_Service_YouTube;
use Illuminate\Support\Facades\Auth;

class YouTubeService
{
    protected Google_Client $client;
    protected Google_Service_YouTube $youtube;

    public function __construct(Google_Client $client, Google_Service_YouTube $youtube)
    {
        $this->client = $client;
        $this->youtube = $youtube;
    }

    /**
     * Get the authorization URL for YouTube OAuth.
     */
    public function getAuthUrl(): string
    {
        return $this->client->createAuthUrl();
    }

    /**
     * Handle the OAuth callback and save the token to the user.
     */
    public function handleAuthCallback(string $code): User
    {
        $token = $this->client->fetchAccessTokenWithAuthCode($code);
        $this->client->setAccessToken($token);

        $user = Auth::user();
        $user->youtube_token = $token['access_token'];
        $user->youtube_refresh_token = $token['refresh_token'] ?? null;
        $user->youtube_token_expires_at = now()->addSeconds($token['expires_in']);
        $user->save();

        // Log the event
        EventLog::create([
            'user_id' => $user->id,
            'event_type' => 'youtube_auth',
            'resource_type' => 'user',
            'resource_id' => $user->id,
            'data' => ['message' => 'User authenticated with YouTube'],
        ]);

        return $user;
    }

    /**
     * Set the access token for the client.
     */
    public function setAccessToken(User $user): void
    {
        if ($user->youtube_token) {
            $this->client->setAccessToken($user->youtube_token);

            // Check if token is expired and refresh if needed
            if ($this->client->isAccessTokenExpired() && $user->youtube_refresh_token) {
                $token = $this->client->fetchAccessTokenWithRefreshToken($user->youtube_refresh_token);
                $user->youtube_token = $token['access_token'];
                $user->youtube_token_expires_at = now()->addSeconds($token['expires_in']);
                $user->save();
            }
        }
    }

    /**
     * Get videos for the authenticated user.
     */
    public function getVideos(): array
    {
        $this->setAccessToken(Auth::user());

        $response = $this->youtube->videos->listVideos(
            'snippet,contentDetails,statistics',
            ['mine' => true]
        );

        return $response->getItems();
    }

    /**
     * Get a specific video by ID.
     */
    public function getVideo(string $videoId): object
    {
        $this->setAccessToken(Auth::user());

        $response = $this->youtube->videos->listVideos(
            'snippet,contentDetails,statistics',
            ['id' => $videoId]
        );

        return $response->getItems()[0];
    }

    /**
     * Update a video's title and description.
     */
    public function updateVideo(Video $video, array $data): Video
    {
        $this->setAccessToken(Auth::user());

        $youtubeVideo = $this->youtube->videos->listVideos(
            'snippet',
            ['id' => $video->youtube_id]
        )->getItems()[0];

        $snippet = $youtubeVideo->getSnippet();
        $snippet->setTitle($data['title']);
        $snippet->setDescription($data['description']);
        $youtubeVideo->setSnippet($snippet);

        $this->youtube->videos->update('snippet', $youtubeVideo);

        $video->title = $data['title'];
        $video->description = $data['description'];
        $video->save();

        // Log the event
        EventLog::create([
            'user_id' => Auth::id(),
            'event_type' => 'video_update',
            'resource_type' => 'video',
            'resource_id' => $video->id,
            'data' => ['message' => 'Video updated', 'video_id' => $video->youtube_id],
        ]);

        return $video;
    }

    /**
     * Get comments for a video.
     */
    public function getComments(string $videoId): array
    {
        $this->setAccessToken(Auth::user());

        $response = $this->youtube->commentThreads->listCommentThreads(
            'snippet,replies',
            ['videoId' => $videoId]
        );

        return $response->getItems();
    }

    /**
     * Add a comment to a video.
     */
    public function addComment(Video $video, string $content): Comment
    {
        $this->setAccessToken(Auth::user());

        $commentSnippet = new \Google_Service_YouTube_CommentSnippet();
        $commentSnippet->setTextOriginal($content);

        $commentThreadSnippet = new \Google_Service_YouTube_CommentThreadSnippet();
        $commentThreadSnippet->setVideoId($video->youtube_id);
        $commentThreadSnippet->setChannelId('me');
        $commentThreadSnippet->setTopLevelComment($commentSnippet);

        $commentThread = new \Google_Service_YouTube_CommentThread();
        $commentThread->setSnippet($commentThreadSnippet);

        $response = $this->youtube->commentThreads->insert('snippet', $commentThread);

        $comment = Comment::create([
            'user_id' => Auth::id(),
            'video_id' => $video->id,
            'youtube_id' => $response->getId(),
            'content' => $content,
        ]);

        // Log the event
        EventLog::create([
            'user_id' => Auth::id(),
            'event_type' => 'comment_create',
            'resource_type' => 'comment',
            'resource_id' => $comment->id,
            'data' => ['message' => 'Comment created', 'video_id' => $video->youtube_id],
        ]);

        return $comment;
    }

    /**
     * Reply to a comment.
     */
    public function replyToComment(Comment $parentComment, string $content): Comment
    {
        $this->setAccessToken(Auth::user());

        $commentSnippet = new \Google_Service_YouTube_CommentSnippet();
        $commentSnippet->setTextOriginal($content);
        $commentSnippet->setParentId($parentComment->youtube_id);

        $comment = new \Google_Service_YouTube_Comment();
        $comment->setSnippet($commentSnippet);

        $response = $this->youtube->comments->insert('snippet', $comment);

        $reply = Comment::create([
            'user_id' => Auth::id(),
            'video_id' => $parentComment->video_id,
            'youtube_id' => $response->getId(),
            'parent_id' => $parentComment->id,
            'content' => $content,
        ]);

        // Log the event
        EventLog::create([
            'user_id' => Auth::id(),
            'event_type' => 'comment_reply',
            'resource_type' => 'comment',
            'resource_id' => $reply->id,
            'data' => [
                'message' => 'Comment reply created',
                'parent_comment_id' => $parentComment->id,
            ],
        ]);

        return $reply;
    }

    /**
     * Delete a comment.
     */
    public function deleteComment(Comment $comment): bool
    {
        $this->setAccessToken(Auth::user());

        if ($comment->youtube_id) {
            $this->youtube->comments->delete($comment->youtube_id);
        }

        // Log the event
        EventLog::create([
            'user_id' => Auth::id(),
            'event_type' => 'comment_delete',
            'resource_type' => 'comment',
            'resource_id' => $comment->id,
            'data' => ['message' => 'Comment deleted'],
        ]);

        return $comment->delete();
    }
}
