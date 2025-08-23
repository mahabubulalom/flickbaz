<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');




Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';


Route::get('/', [HomeController::class, 'home'])->name('home');
Route::get('/user/logout',  [HomeController::class, 'logout'])->middleware(['auth', 'verified'])->name('user.logout');


Route::get('/add/movie', [MovieController::class, 'add_movie'])->middleware(['auth', 'verified'])->name('add.movie');
Route::post('/movies/store', [MovieController::class, 'store'])->middleware(['auth', 'verified'])->name('movie.store');

Route::get('/movie/show/{slug}', [MovieController::class, 'movie_show'])->name('movie.show');
Route::post('/movie/view-count', [MovieController::class, 'countView'])->name('movie.countView');

Route::post('/movie/like', [MovieController::class, 'like'])->name('movie.like');





