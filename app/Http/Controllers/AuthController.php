<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\YouTubeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    protected YouTubeService $youtubeService;

    public function __construct(YouTubeService $youtubeService)
    {
        $this->youtubeService = $youtubeService;
        $this->middleware('auth');
    }

    /**
     * Redirect the user to the YouTube authentication page.
     */
    public function redirectToYouTube()
    {
        return redirect($this->youtubeService->getAuthUrl());
    }

    /**
     * Handle the callback from YouTube.
     */
    public function handleYouTubeCallback(Request $request)
    {
        if ($request->has('error')) {
            return redirect()->route('home')->with('error', 'YouTube authentication failed: ' . $request->get('error'));
        }

        if (!$request->has('code')) {
            return redirect()->route('home')->with('error', 'No authorization code provided');
        }

        try {
            $this->youtubeService->handleAuthCallback($request->get('code'));
            return redirect()->route('home')->with('success', 'Successfully authenticated with YouTube');
        } catch (\Exception $e) {
            return redirect()->route('home')->with('error', 'YouTube authentication failed: ' . $e->getMessage());
        }
    }

    /**
     * Logout the user from YouTube.
     */
    public function logout()
    {
        $user = Auth::user();
        $user->youtube_token = null;
        $user->youtube_refresh_token = null;
        $user->youtube_token_expires_at = null;
        $user->save();

        return redirect()->route('home')->with('success', 'Successfully logged out from YouTube');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);
        $credentials = $request->only(['email', 'password']);
        if (Auth::attempt($credentials)) {
            return redirect()->route('home')->with('success', 'Successfully logged in from YouTube');
        }
        return redirect()->route('home')->with('error', 'Invalid credentials');
    }
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required',
        ]);
        try {
            $user = new User();
            $user->name = $request->name;
            $user->email = $request->email;
            $user->password = Hash::make($request->password);
            $user->save();
            Auth::login($user);
            return redirect()->route('home')->with('success', 'Successfully registered with YouTube');
        } catch (\Exception $e) {
            return redirect()->route('home')->with('error', 'Registration failed: ' . $e->getMessage());
        }
    }
}
