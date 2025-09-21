@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                <h1 class="text-2xl font-bold mb-4">Welcome to YouTube Companion Dashboard</h1>

                <p class="mb-4">This application helps you manage your YouTube videos, comments, and notes.</p>

                @auth
                    @if(Auth::user()->youtube_token)
                        <div class="bg-green-50 p-4 rounded-lg mb-4">
                            <p class="text-green-800">
                                <span class="font-bold">✓ Connected to YouTube</span><br>
                                You can now manage your YouTube videos, comments, and notes.
                            </p>
                            <a href="{{ route('videos.index') }}" class="mt-2 inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 active:bg-red-800 focus:outline-none focus:border-red-800 focus:ring ring-red-300 disabled:opacity-25 transition ease-in-out duration-150">
                                View Your Videos
                            </a>
                        </div>
                    @else
                        <div class="bg-yellow-50 p-4 rounded-lg mb-4">
                            <p class="text-yellow-800">
                                <span class="font-bold">⚠ Not connected to YouTube</span><br>
                                Please connect your YouTube account to manage your videos.
                            </p>
                            <a href="{{ route('auth.youtube') }}" class="mt-2 inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 active:bg-red-800 focus:outline-none focus:border-red-800 focus:ring ring-red-300 disabled:opacity-25 transition ease-in-out duration-150">
                                Connect YouTube Account
                            </a>
                        </div>
                    @endif
                @else
                    <div class="bg-blue-50 p-4 rounded-lg mb-4">
                        <p class="text-blue-800">
                            <span class="font-bold">ℹ Not logged in</span><br>
                            Please log in or register to use this application.
                        </p>
                        <div class="mt-2">
                            <a href="{{ route('login') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150">
                                Log In
                            </a>
                            <a href="{{ route('register') }}" class="ml-2 inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:text-gray-500 focus:outline-none focus:border-blue-300 focus:ring ring-blue-200 active:text-gray-800 active:bg-gray-50 disabled:opacity-25 transition ease-in-out duration-150">
                                Register
                            </a>
                        </div>
                    </div>
                @endauth

                <h2 class="text-xl font-bold mt-6 mb-2">Features</h2>
                <ul class="list-disc pl-5 mb-4">
                    <li>View details about your uploaded YouTube videos</li>
                    <li>Comment on videos and reply to comments</li>
                    <li>Change video titles and descriptions</li>
                    <li>Delete your comments</li>
                    <li>Store notes about videos for future improvements</li>
                </ul>

                <h2 class="text-xl font-bold mt-6 mb-2">Getting Started</h2>
                <ol class="list-decimal pl-5 mb-4">
                    <li>Connect your YouTube account using the button above</li>
                    <li>Navigate to the Videos page to see your uploaded videos</li>
                    <li>Click on a video to view its details, comments, and notes</li>
                    <li>Use the forms to add comments, reply to comments, or add notes</li>
                    <li>Click the Edit button to change a video's title or description</li>
                </ol>
            </div>
        </div>
    </div>
</div>
@endsection
