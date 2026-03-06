<?php

use App\Http\Controllers\PostController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

// Login helper for testing
Route::post('/login', function (Request $request) {
    $user = User::where('email', $request->email)->first();
    if (!$user || !Hash::check($request->password, $user->password)) {
        return response()->json(['message' => 'Invalid credentials'], 401);
    }
    return response()->json(['token' => $user->createToken('api')->plainTextToken]);
});

// Authenticated users — view post
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/posts/{post}', [PostController::class, 'show']);
});

// Admin only — update & delete
Route::middleware(['auth:sanctum', 'role:admin'])->prefix('admin')->group(function () {
    Route::put('/posts/{post}',    [PostController::class, 'update']);
    Route::delete('/posts/{post}', [PostController::class, 'destroy']);
});