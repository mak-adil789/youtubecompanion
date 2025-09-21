<?php

use App\Http\Controllers\CommentController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\VideoController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->group(function () {
    // User info
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // Video routes
    Route::get('/videos', [VideoController::class, 'apiIndex']);
    Route::get('/videos/{video}', [VideoController::class, 'apiShow']);
    Route::put('/videos/{video}', [VideoController::class, 'apiUpdate']);

    // Comment routes
    Route::get('/videos/{video}/comments', [CommentController::class, 'apiIndex']);
    Route::post('/videos/{video}/comments', [CommentController::class, 'apiStore']);
    Route::post('/comments/{comment}/replies', [CommentController::class, 'apiReply']);
    Route::delete('/comments/{comment}', [CommentController::class, 'apiDestroy']);

    // Note routes
    Route::get('/videos/{video}/notes', [NoteController::class, 'apiIndex']);
    Route::post('/videos/{video}/notes', [NoteController::class, 'apiStore']);
    Route::put('/notes/{note}', [NoteController::class, 'apiUpdate']);
    Route::delete('/notes/{note}', [NoteController::class, 'apiDestroy']);
});
