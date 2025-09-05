<?php

use App\Http\Controllers\Demo\DemoController;
use Illuminate\Support\Facades\Route;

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
})->name('home');

Route::get('about', [DemoController::class, 'index'])->name('demo.about.page');
Route::get('contact', [DemoController::class, 'contact'])->name('demo.contact.page');

//Route::controller(DemoController::class)->group(function () {
//    Route::get('about','index')->name('demo.index');
//    Route::get('contact', 'contact')->name('demo.contact.index');
//});

