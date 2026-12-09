<?php

use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Redirect the homepage to the task dashboard.
Route::get('/', function () {
    return redirect()->route('tasks.index');
});

// Register task management routes.
Route::resource('tasks', TaskController::class)
    ->except(['show']);
