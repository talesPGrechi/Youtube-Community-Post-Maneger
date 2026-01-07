<?php

use App\Http\Controllers\ChannelController;
use App\Http\Controllers\PostController;
use App\Models\Channel;
use App\Models\Post;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http;


Route::get('/', function() { 
    return view('home', ['channelCount' => Channel::count(),'postsCount' => Post::count() ]);
})->name('home');

Route::get('/channelList', [ChannelController::class, 'index'])->name('channelList');
Route::post('/channelAdd', [ChannelController::class, 'create'])->name('channelAdd');
Route::post('/channelDelete/{channel}', [ChannelController::class, 'destroy'])->name('channelDelete');

Route::get('/postList', [PostController::class,'index'])->name('postList');
Route::get('/channelLatestPosts/{channelID}', [PostController::class,'channelLatestPosts'])->name('channelLatestPosts');
