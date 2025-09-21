<?php

namespace Tests\Unit;

use App\Models\Video;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class YouTubeVideoTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that a YouTube video can be created with valid attributes.
     */
    public function test_can_create_youtube_video_with_valid_attributes(): void
    {
        // Arrange
        $user = User::factory()->create();

        $videoData = [
            'user_id' => $user->id,
            'youtube_id' => 'dQw4w9WgXcQ',
            'title' => 'Sample Video Title',
            'description' => 'This is a sample video description',
            'published_at' => '2023-01-01 00:00:00',
            'thumbnail_url' => 'https://example.com/thumbnail.jpg',
        ];

        // Act
        $video = Video::create($videoData);

        // Assert
        $this->assertInstanceOf(Video::class, $video);
        $this->assertEquals('dQw4w9WgXcQ', $video->youtube_id);
        $this->assertEquals('Sample Video Title', $video->title);
        $this->assertEquals('This is a sample video description', $video->description);
        $this->assertEquals('2023-01-01 00:00:00', $video->published_at);
        $this->assertEquals('https://example.com/thumbnail.jpg', $video->thumbnail_url);
    }

    /**
     * Test that a video belongs to a user.
     */
    public function test_video_belongs_to_user(): void
    {
        // Arrange
        $user = User::factory()->create();

        $video = Video::create([
            'user_id' => $user->id,
            'youtube_id' => 'dQw4w9WgXcQ',
            'title' => 'Sample Video Title',
            'description' => 'This is a sample video description',
            'published_at' => '2023-01-01 00:00:00',
            'thumbnail_url' => 'https://example.com/thumbnail.jpg',
        ]);

        // Act & Assert
        $this->assertInstanceOf(User::class, $video->user);
        $this->assertEquals($user->id, $video->user->id);
    }

    /**
     * Test that a video can have comments.
     */
    public function test_video_can_have_comments(): void
    {
        // Arrange
        $user = User::factory()->create();

        $video = Video::create([
            'user_id' => $user->id,
            'youtube_id' => 'dQw4w9WgXcQ',
            'title' => 'Sample Video Title',
            'description' => 'This is a sample video description',
            'published_at' => '2023-01-01 00:00:00',
            'thumbnail_url' => 'https://example.com/thumbnail.jpg',
        ]);

        // Act & Assert
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Collection::class, $video->comments);
    }

    /**
     * Test that a video can have notes.
     */
    public function test_video_can_have_notes(): void
    {
        // Arrange
        $user = User::factory()->create();

        $video = Video::create([
            'user_id' => $user->id,
            'youtube_id' => 'dQw4w9WgXcQ',
            'title' => 'Sample Video Title',
            'description' => 'This is a sample video description',
            'published_at' => '2023-01-01 00:00:00',
            'thumbnail_url' => 'https://example.com/thumbnail.jpg',
        ]);

        // Act & Assert
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Collection::class, $video->notes);
    }
}
