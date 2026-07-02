<?php

use App\Http\Controllers\auth\authenticateController;
use App\Http\Controllers\categoryController;
use App\Http\Controllers\dashboardController;
use App\Http\Controllers\etablissementController;
use App\Http\Controllers\typeController;
use App\Http\Controllers\userController;
use App\Http\Controllers\villeController;
use App\Http\Controllers\frontController;
use App\Http\Controllers\restaurantController;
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

Route::middleware('auth')->group(function () {
    Route::resource('userManage',userController::class);
    Route::resource('categorie',categoryController::class);
    Route::resource('ville',villeController::class);
    Route::resource('type',typeController::class);
});
Route::post('login',[authenticateController::class,'authenticate'])->name('login');
Route::get('/',[frontController::class,'index'])->name('accueil');
Route::get('detailsAfricain/{id}', [frontController::class, 'africainDetails'])->name('detailsAfricain');
Route::get('detailsEuropeen/{id}', [frontController::class, 'europeenDetails'])->name('detailsEuropeen');
Route::get('deconnexion',[dashboardController::class,'logout'])->name('loginOut');
Route::get('/manger',[frontController::class,'affichermangerr']);
Route::get('/sedetendre',[frontController::class,'affichersedetendre']);
Route::get('/restaurant',[frontController::class,'afficherrestaurant']);
Route::get('/profiletablissement',[frontController::class,'montrerinfoetablissement'])->name('profile');
Route::get('/profiletablissementeu',[frontController::class,'montrerinfoetablissementeu'])->name('profile');
Route::get('/activityindoor',[frontController::class,'activityindoor']);
Route::get('/search',[frontController::class, 'search'])->name('search');
Route::get('show/{id}',[frontController::class,'showdetails'])->name('show');
Route::get('/africaine',[frontController::class, 'africaine'])->name('africaine');
Route::get('/europeen',[frontController::class, 'europeen'])->name('europeen');
Route::get('/asiatique',[frontController::class, 'asiatique'])->name('asiatique');
Route::get('/restaurantpresentation',[frontController::class,'presentationrestaurant'])->name('presentationrestaurant');
Route::get('register',[authenticateController::class,'register']);
Route::get('dashboard',[dashboardController::class,'index'])->name('dashboard');
Route::post('register',[authenticateController::class,'addUser'])->name('register');
Route::get('login',[authenticateController::class,'login'])->name('seConnecter');


Route::resource('restaurantpresentation',restaurantController::class);
Route::resource('etablissement',etablissementController::class);
Route::get('addAdmin',[userController::class,'addAmin']);
Route::get('/deconnexion', [dashboardController::class, 'deconnexion'])->name('deconnexion');