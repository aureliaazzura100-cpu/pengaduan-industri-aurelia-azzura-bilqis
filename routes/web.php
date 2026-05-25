<?php

use Illuminate\Http\Request;
use App\Models\Pengaduan;

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/tentang', function () {
    return view('tentang');
});

Route::get('/kontak', function () {
    return view('kontak');
});

Route::get('/pengaduan', function () {
    return view('pengaduan');
});

Route::get('/login', function () {
    return view('login');
});

Route::post('/pengaduan', function (Request $request) {

    Pengaduan::create([
        'nama' => $request->nama,
        'email' => $request->email,
        'keluhan' => $request->keluhan,
    ]);

    return redirect('/pengaduan')->with('success', 'Pengaduan berhasil dikirim!');
});

use App\Http\Controllers\AuthController;

Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);

Route::get('/login', [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/admin', function () {
    return "HALAMAN ADMIN";
});

Route::get('/karyawan', function () {
    return "HALAMAN KARYAWAN";
});

Route::get('/konsumen', function () {
    return "HALAMAN KONSUMEN";
});

Route::get('/admin', function () {
    return view('admin');
});

Route::get('/karyawan', function () {
    return view('karyawan');
});

Route::get('/konsumen', function () {
    return view('konsumen');
});