<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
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

Route::get('/attendance', function () {
    $user = Auth::user();
    $user->attendance_status = '勤務外';

    $formattedDate = now()->locale('ja')->isoFormat('YYYY年M月D日(ddd)');
    $formattedTime = now()->format('H:i');

    return view('user.attendance-register', compact(
        'user',
        'formattedDate',
        'formattedTime'
    ));
})->middleware('auth')->name('attendance');
