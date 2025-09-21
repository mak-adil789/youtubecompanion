@extends('layouts.app')

@section('title', $video->title)

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                <div class="flex justify-between items-start mb-4">
                    <h1 class="text-2xl font-bold">{{ $video->title }}</h1>
                    <a href="{{ route('videos.edit', $video) }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150">
                        Edit Video
                    </a>
                </div>

                <div class="aspect-w-16 aspect-h-9 mb-6">
                    <iframe src="https://www.youtube.com/embed/{{ $video->youtube_id }}" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen class="w-full h-full"></iframe>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="md:col-span-2">
                        <div class="mb-6">
                            <h2 class="text-xl font-bold mb-2">Description</h2>
                            <div class="bg-gray-50 p-4 rounded whitespace-pre-line">{{ $video->description }}</div>
                        </div>

                        <div class="mb-6">
                            <h2 class="text-xl font-bold mb-2">Comments</h2>

                            <form action="{{ route('comments.store', $video) }}" method="POST" class="mb-4">
                                @csrf
                                <div class="mb-2">
                                    <label for="content" class="block text-sm font-medium text-gray-700">Add a comment</label>
                                    <textarea name="content" id="content" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" required>{{ old('content') }}</textarea>
                                </div>
                                <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-800 focus:outline-none focus:border-blue-800 focus:ring ring-blue-300 disabled:opacity-25 transition ease-in-out duration-150">
                                    Post Comment
                                </button>
                            </form>

                            @if(count($comments) > 0)
                                <div class="space-y-4">
                                    @foreach($comments as $comment)
                                        <div class="bg-gray-50 p-4 rounded">
                                            <div class="flex justify-between">
                                                <p class="font-semibold">{{ $comment->getSnippet()->getAuthorDisplayName() }}</p>
                                                <p class="text-sm text-gray-500">{{ \Carbon\Carbon::parse($comment->getSnippet()->getPublishedAt())->format('M d, Y') }}</p>
                                            </div>
                                            <p class="mt-2">{{ $comment->getSnippet()->getTextDisplay() }}</p>

                                            <div class="mt-2 flex items-center space-x-2">
                                                <button onclick="toggleReplyForm('{{ $comment->getId() }}')" class="text-sm text-blue-600 hover:text-blue-800">Reply</button>

                                                @if($comment->getSnippet()->getAuthorChannelId()->getValue() == Auth::user()->youtube_channel_id)
                                                    <form action="{{ route('comments.destroy', $comment->getId()) }}" method="POST" class="inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="text-sm text-red-600 hover:text-red-800">Delete</button>
                                                    </form>
                                                @endif
                                            </div>

                                            <div id="reply-form-{{ $comment->getId() }}" class="mt-2 hidden">
                                                <form action="{{ route('comments.reply', $comment->getId()) }}" method="POST">
                                                    @csrf
                                                    <div class="mb-2">
                                                        <textarea name="content" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" required></textarea>
                                                    </div>
                                                    <button type="submit" class="inline-flex items-center px-3 py-1 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-800 focus:outline-none focus:border-blue-800 focus:ring ring-blue-300 disabled:opacity-25 transition ease-in-out duration-150">
                                                        Post Reply
                                                    </button>
                                                </form>
                                            </div>

                                            @if(method_exists($comment->getSnippet(), 'getTotalReplyCount') && $comment->getSnippet()->getTotalReplyCount() > 0)
                                                <div class="mt-4 ml-6 space-y-2">
                                                    @foreach($comment->getReplies()->getComments() as $reply)
                                                        <div class="bg-white p-3 rounded border">
                                                            <div class="flex justify-between">
                                                                <p class="font-semibold">{{ $reply->getSnippet()->getAuthorDisplayName() }}</p>
                                                                <p class="text-sm text-gray-500">{{ \Carbon\Carbon::parse($reply->getSnippet()->getPublishedAt())->format('M d, Y') }}</p>
                                                            </div>
                                                            <p class="mt-1">{{ $reply->getSnippet()->getTextDisplay() }}</p>

                                                            @if($reply->getSnippet()->getAuthorChannelId()->getValue() == Auth::user()->youtube_channel_id)
                                                                <div class="mt-1">
                                                                    <form action="{{ route('comments.destroy', $reply->getId()) }}" method="POST" class="inline">
                                                                        @csrf
                                                                        @method('DELETE')
                                                                        <button type="submit" class="text-sm text-red-600 hover:text-red-800">Delete</button>
                                                                    </form>
                                                                </div>
                                                            @endif
                                                        </div>
                                                    @endforeach
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-gray-500">No comments yet. Be the first to comment!</p>
                            @endif
                        </div>
                    </div>

                    <div>
                        <div class="mb-6">
                            <h2 class="text-xl font-bold mb-2">Video Stats</h2>
                            <div class="bg-gray-50 p-4 rounded">
                                <p><span class="font-semibold">Views:</span> {{ number_format($youtubeVideo->getStatistics()->getViewCount()) }}</p>
                                <p><span class="font-semibold">Likes:</span> {{ number_format($youtubeVideo->getStatistics()->getLikeCount()) }}</p>
                                <p><span class="font-semibold">Comments:</span> {{ number_format($youtubeVideo->getStatistics()->getCommentCount()) }}</p>
                                <p><span class="font-semibold">Published:</span> {{ \Carbon\Carbon::parse($video->published_at)->format('M d, Y') }}</p>
                            </div>
                        </div>

                        <div>
                            <h2 class="text-xl font-bold mb-2">Notes</h2>

                            <form action="{{ route('notes.store', $video) }}" method="POST" class="mb-4">
                                @csrf
                                <div class="mb-2">
                                    <label for="note-content" class="block text-sm font-medium text-gray-700">Add a note</label>
                                    <textarea name="content" id="note-content" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" required>{{ old('content') }}</textarea>
                                </div>
                                <button type="submit" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 active:bg-green-800 focus:outline-none focus:border-green-800 focus:ring ring-green-300 disabled:opacity-25 transition ease-in-out duration-150">
                                    Save Note
                                </button>
                            </form>

                            @if(count($notes) > 0)
                                <div class="space-y-4">
                                    @foreach($notes as $note)
                                        <div class="bg-gray-50 p-4 rounded">
                                            <div class="flex justify-between">
                                                <p class="text-sm text-gray-500">{{ $note->created_at->format('M d, Y') }}</p>
                                                <div class="flex space-x-2">
                                                    <button onclick="toggleEditNoteForm('{{ $note->id }}')" class="text-sm text-blue-600 hover:text-blue-800">Edit</button>
                                                    <form action="{{ route('notes.destroy', $note) }}" method="POST" class="inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="text-sm text-red-600 hover:text-red-800">Delete</button>
                                                    </form>
                                                </div>
                                            </div>
                                            <p class="mt-2" id="note-content-{{ $note->id }}">{{ $note->content }}</p>

                                            <div id="edit-note-form-{{ $note->id }}" class="mt-2 hidden">
                                                <form action="{{ route('notes.update', $note) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="mb-2">
                                                        <textarea name="content" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" required>{{ $note->content }}</textarea>
                                                    </div>
                                                    <button type="submit" class="inline-flex items-center px-3 py-1 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 active:bg-green-800 focus:outline-none focus:border-green-800 focus:ring ring-green-300 disabled:opacity-25 transition ease-in-out duration-150">
                                                        Update Note
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-gray-500">No notes yet. Add a note to keep track of ideas for improving this video.</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function toggleReplyForm(commentId) {
        const form = document.getElementById(`reply-form-${commentId}`);
        form.classList.toggle('hidden');
    }

    function toggleEditNoteForm(noteId) {
        const form = document.getElementById(`edit-note-form-${noteId}`);
        const content = document.getElementById(`note-content-${noteId}`);
        form.classList.toggle('hidden');
        content.classList.toggle('hidden');
    }
</script>
@endsection
