@extends('layouts.app')

@section('title', 'Your Videos')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                <h1 class="text-2xl font-bold mb-4">Your YouTube Videos</h1>

                @if(count($videos) > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach($videos as $video)
                            <div class="border rounded-lg overflow-hidden shadow-sm hover:shadow-md transition-shadow duration-200">
                                <a href="{{ route('videos.show', $video->id) }}">
                                    <img src="{{ $video->getSnippet()->getThumbnails()->getHigh()->getUrl() }}" alt="{{ $video->getSnippet()->getTitle() }}" class="w-full h-48 object-cover">
                                    <div class="p-4">
                                        <h2 class="text-lg font-semibold mb-2 line-clamp-2">{{ $video->getSnippet()->getTitle() }}</h2>
                                        <p class="text-sm text-gray-600 mb-2">
                                            Published: {{ \Carbon\Carbon::parse($video->getSnippet()->getPublishedAt())->format('M d, Y') }}
                                        </p>
                                        <p class="text-sm text-gray-500 line-clamp-3">
                                            {{ $video->getSnippet()->getDescription() }}
                                        </p>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="bg-yellow-50 p-4 rounded-lg">
                        <p class="text-yellow-800">
                            <span class="font-bold">No videos found</span><br>
                            You don't have any videos uploaded to your YouTube channel, or we couldn't fetch them.
                        </p>
                        <p class="mt-2 text-yellow-800">
                            Please make sure you've uploaded at least one video to YouTube and that you've connected your YouTube account.
                        </p>
                        @if(!Auth::user()->youtube_token)
                            <a href="{{ route('auth.youtube') }}" class="mt-2 inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 active:bg-red-800 focus:outline-none focus:border-red-800 focus:ring ring-red-300 disabled:opacity-25 transition ease-in-out duration-150">
                                Connect YouTube Account
                            </a>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
