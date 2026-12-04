<?php

use App\Http\Resources\UserResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', fn (Request $request): UserResource => new UserResource($request->user()))
    ->middleware(['auth:sanctum', 'cache.headers:private;no_store'])
    ->name('api.user');
