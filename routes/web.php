<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\CategoryController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/master-items', [App\Http\Controllers\MasterItemsController::class, 'index']);
Route::get('/master-items/search', [App\Http\Controllers\MasterItemsController::class, 'search']);
Route::get('/master-items/form/{method}/{id?}', [App\Http\Controllers\MasterItemsController::class, 'formView']);
Route::post('/master-items/form/{method}/{id?}', [App\Http\Controllers\MasterItemsController::class, 'formSubmit']);

Route::get('/master-items/view/{kode}', [App\Http\Controllers\MasterItemsController::class, 'singleView']);
Route::get('/master-items/delete/{id}', [App\Http\Controllers\MasterItemsController::class, 'delete']);


/// route menggunakna prefix name untuk di url 
// Route::prefix('category')->name('category.')->group(function () {

//     Route::get('/', [CategoryController::class, 'index'])
//         ->name('index');

//     Route::get('/create', [CategoryController::class, 'create'])
//         ->name('create');

//     Route::post('/', [CategoryController::class, 'store'])
//         ->name('store');

// });

Route::get('/category', [CategoryController::class, 'index'])
    ->name('category.index');

Route::get('/category/create', [CategoryController::class, 'create'])
    ->name('category.create');

Route::get('/category/export/excel', [CategoryController::class, 'exportExcel'])
    ->name('category.export.excel');

Route::post('/category', [CategoryController::class, 'store'])
    ->name('category.store');

Route::get('/category/{category}', [CategoryController::class, 'show'])
    ->name('category.show');

Route::get('/category/{category}/print', [CategoryController::class, 'print'])
    ->name('category.print');

Route::get('/category/{category}/edit', [CategoryController::class, 'edit'])
    ->name('category.edit');

Route::put('/category/{category}', [CategoryController::class, 'update'])
    ->name('category.update');

Route::delete('/category/{category}', [CategoryController::class, 'destroy'])
    ->name('category.destroy');