<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\userController;


Route::get('/', [userController::class, 'Allblogs'])->name('home');
Route::get('/register', [userController::class, 'registerPage'])->name('register');
Route::post('/register', [userController::class, 'createUser'])->name('register.create');
Route::get('/login', [userController::class, 'loginPage'])->name('login');
Route::post('/login', [userController::class, 'login'])->name('login.submit');
Route::get('/dashboard', [userController::class, 'dashboard'])->name('dashboard')->middleware('auth');
Route::post('/postblog/{id}', [userController::class, 'postBlog'])->name('makeBlog')->middleware('auth');
Route::get('/dashboard/createblog/{id}',[userController::class,'newBlog'])->name("createblog")->middleware("auth");
Route::get('/fullcontent/{id}',[userController::class,'specailBlog']);