<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\demandeDocumentController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\SocialiteController;


use App\Imports\MyImport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;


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












Auth::routes();


Route::get('auth/google', [SocialiteController::class, 'redirectToGoogle'])->name('auth with google');
Route::get('auth/google/callback', [SocialiteController::class, 'handleGoogleCallback']);

/* 
Route::post('login', [LoginController::class], 'login');
Route::post('logout', 'Auth\LoginController@logout')->name('logout'); */
/* return redirect()->route('profile.index'); */

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::group(['middleware' => 'admin'], function () {
    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

    Route::get('/students', [StudentController::class, 'index'])->name('students.index');
    Route::get('/students/{id}/edit', [StudentController::class, 'edit'])->name('students.edit');
    Route::put('/students/{id}/update', [StudentController::class, 'update'])->name('students.update');
    Route::get('/students/{id}/{cne}profiel', [StudentController::class, 'show'])->name('students.show');



    Route::get('/students/{id}/attestationdestage', [StudentController::class, 'getattestationdestage'])->name('students.attestationdestage');
    Route::get('/students/{cne}/relevesdenotes', [StudentController::class, 'getrelevesdenotes'])->name('students.relevesdenotes');
    //notifications
    Route::get('/Attestation-de-stage', [NotificationController::class, 'NotifiAttestatioNStage']);
    //demande.update Attestation
    Route::put('/demande', [NotificationController::class, 'updateAttestationDemande'])->name('demande.update');

    //demande.update Releves
    Route::get('/Releves-de-notes', [NotificationController::class, 'NotifiReleveNotes']);
    Route::put('/demande-RelevetNotes', [NotificationController::class, 'updateReleveteDemande'])->name('demandeRelevetNotes.update');


    Route::get('students/importCsv', function () {
        return view('students.importCsv');
    });
    Route::post('import', [StudentController::class, 'import'])->name('import');
});


Route::group(['middleware' => 'user'], function () {
    Route::get('/profile', [StudentController::class, 'showStudent'])->name('students.index');
    Route::get('/Releve-de-notes', [ModuleController::class, 'showReleveNotes']);

    //demande
    Route::post('demande', [demandeDocumentController::class, 'create'])->name('demande');
    Route::get('/demande-documents', [demandeDocumentController::class, 'index']);


    //Notification
    Route::get('/notifications', [NotificationController::class, 'index']);
});
