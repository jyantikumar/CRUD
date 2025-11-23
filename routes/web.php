<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\storiesInfo; // Make sure this line exists
use App\Http\Controllers\nameController; // Assuming this is also correct


Route::get('/',function(){
    return view('menu');
});

Route::post('/newStory',[storiesInfo::class,'store']); 
Route::get('/ReadingList', [storiesInfo::class, 'index'])->name('reading.list');
Route::get('/StoryDetails/{id}', [storiesInfo::class, 'show'])->name('story.show');
Route::get('/StoryDetails/{id}/edit', [storiesInfo::class, 'edit'])->name('story.edit');
Route::put('/StoryDetails/{id}', [storiesInfo::class, 'update'])->name('story.update');
Route::patch('/StoryDetails/{id}/links', [storiesInfo::class, 'updateLinks'])->name('story.update.links');