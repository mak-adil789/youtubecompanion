<?php

namespace App\Http\Controllers;

use App\Models\EventLog;
use App\Models\Note;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NoteController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Store a newly created note in storage.
     */
    public function store(Request $request, Video $video)
    {
        $validated = $request->validate([
            'content' => 'required|string',
        ]);

        $note = Note::create([
            'user_id' => Auth::id(),
            'video_id' => $video->id,
            'content' => $validated['content'],
        ]);

        // Log the event
        EventLog::create([
            'user_id' => Auth::id(),
            'event_type' => 'note_create',
            'resource_type' => 'note',
            'resource_id' => $note->id,
            'data' => ['message' => 'Note created', 'video_id' => $video->id],
        ]);

        if ($request->expectsJson()) {
            return response()->json($note);
        }

        return redirect()->route('videos.show', $video->youtube_id)
            ->with('success', 'Note added successfully');
    }

    /**
     * Update the specified note in storage.
     */
    public function update(Request $request, Note $note)
    {
        $this->authorize('update', $note);

        $validated = $request->validate([
            'content' => 'required|string',
        ]);

        $note->update([
            'content' => $validated['content'],
        ]);

        // Log the event
        EventLog::create([
            'user_id' => Auth::id(),
            'event_type' => 'note_update',
            'resource_type' => 'note',
            'resource_id' => $note->id,
            'data' => ['message' => 'Note updated', 'video_id' => $note->video_id],
        ]);

        if ($request->expectsJson()) {
            return response()->json($note);
        }

        return redirect()->route('videos.show', $note->video->youtube_id)
            ->with('success', 'Note updated successfully');
    }

    /**
     * Remove the specified note from storage.
     */
    public function destroy(Note $note)
    {
        $this->authorize('delete', $note);

        $videoId = $note->video->youtube_id;
        $noteId = $note->id;

        $note->delete();

        // Log the event
        EventLog::create([
            'user_id' => Auth::id(),
            'event_type' => 'note_delete',
            'resource_type' => 'note',
            'resource_id' => $noteId,
            'data' => ['message' => 'Note deleted'],
        ]);

        if (request()->expectsJson()) {
            return response()->json(['success' => true]);
        }

        return redirect()->route('videos.show', $videoId)
            ->with('success', 'Note deleted successfully');
    }

    /**
     * API endpoint to get notes for a video.
     */
    public function apiIndex(Video $video)
    {
        $notes = $video->notes()->where('user_id', Auth::id())->get();
        return response()->json($notes);
    }

    /**
     * API endpoint to store a note.
     */
    public function apiStore(Request $request, Video $video)
    {
        return $this->store($request, $video);
    }

    /**
     * API endpoint to update a note.
     */
    public function apiUpdate(Request $request, Note $note)
    {
        return $this->update($request, $note);
    }

    /**
     * API endpoint to delete a note.
     */
    public function apiDestroy(Note $note)
    {
        return $this->destroy($note);
    }
}
