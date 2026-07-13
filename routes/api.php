<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SecurityLogController;

// 1. Endpoint untuk mengambil data buku
Route::get('/books', function () {
    return response()->json([
        'success' => true,
        'data' => [
            [
                'id' => 'book-1',
                'title' => 'Dasar-Dasar Keamanan Jaringan Komputer',
                'author' => 'Iwan Sofyan',
                'category' => 'Informatika',
                'description' => 'Buku ini membahas konsep dasar proteksi jaringan, enkripsi data, firewall, serta pencegahan serangan siber.'
            ],
            [
                'id' => 'book-2',
                'title' => 'Pemrograman Web Modern dengan React & Tailwind',
                'author' => 'Eko Kurniawan',
                'category' => 'Web Development',
                'description' => 'Panduan praktis membangun antarmuka web menggunakan library ReactJS dan utilitas Tailwind CSS v4.'
            ]
        ]
    ]);
});

// 2. Endpoint Utama Log Telemetri (Terhubung Langsung ke Controller & Database)
Route::get('/logs', [SecurityLogController::class, 'index']);
Route::post('/logs', [SecurityLogController::class, 'store']);