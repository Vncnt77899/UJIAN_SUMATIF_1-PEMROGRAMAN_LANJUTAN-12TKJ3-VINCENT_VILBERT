<?php

use Illuminate\Support\Facades\Route;
// 1. Impor controller Anda di sini
use App\Http\Controllers\StudentController;

Route::get('/', function () {
    // Arahkan halaman utama langsung ke daftar siswa
    return redirect('/students');
});

// 2. Buat route untuk menampilkan daftar semua siswa
Route::get('/students', [StudentController::class, 'index'])->name('students.index');

// 3. Buat route untuk menampilkan detail satu siswa berdasarkan ID
// {studentId} adalah parameter dinamis
Route::get('/students/{studentId}', [StudentController::class, 'show'])->name('students.show');