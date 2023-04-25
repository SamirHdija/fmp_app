<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\StudentController;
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

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');


 

Route::post('/import', [StudentController::class, 'store'])->name('import');

   

Route::get('/admin/import', function () {
    return view('students.importCsv'); 
}); 

/* Route::post('/import', function(Request $request) {
    Excel::import(new MyImport, $request->file('file'));
    return redirect()->back()->with('success', 'CSV file imported successfully.');
})->name('students.import');
 */
 

Route::get('/admin/students', [StudentController::class, 'index'])->name('students.index')->middleware('admin');
Route::get('/students/{id}/edit', [StudentController::class, 'edit'])->name('students.edit')->middleware('admin');
Route::put('/students/{id}/update', [StudentController::class, 'update'])->name('students.update')->middleware('admin');
Route::get('/students/{id}/profiel', [StudentController::class, 'show'])->name('students.show')->middleware('admin');

Route::post('/admin/import', [StudentController::class, 'store'])->name('admin');