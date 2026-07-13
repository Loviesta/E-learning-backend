<?php

namespace App\Http\Controllers;

use App\Models\SecurityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class SecurityLogController extends Controller
{
    // Mengambil semua log untuk AdminDashboard
    public function index()
    {
        try {
            // Kita ambil data dari DB, jika tabel kosong atau belum dimigrate dia akan melempar error ke catch
            $logs = SecurityLog::latest()->get();
            
            return response()->json([
                'success' => true,
                'data' => $logs
            ]);
        } catch (\Exception $e) {
            // Jika database bermasalah, kirim balik array kosong dulu agar React tidak crash bawa HTML
            return response()->json([
                'success' => false,
                'message' => 'Database error: ' . $e->getMessage(),
                'data' => [] 
            ], 500);
        }
    }

    // Menyimpan log baru dari ReaderView
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'userId' => 'required|string',
                'userName' => 'required|string',
                'userRole' => 'required|string',
                'action' => 'required|string',
                'bookId' => 'required|string',
                'bookTitle' => 'required|string',
                'details' => 'required|string',
                'severity' => 'required|string',
            ]);

            $log = SecurityLog::create([
                'user_id' => $validated['userId'],
                'user_name' => $validated['userName'],
                'user_role' => $validated['userRole'],
                'action' => $validated['action'],
                'book_id' => $validated['bookId'],
                'book_title' => $validated['bookTitle'],
                'details' => $validated['details'],
                'severity' => $validated['severity'],
                'ip_address' => $request->ip() ?? '192.168.1.105'
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Log berhasil diamankan ke database MySQL',
                'data' => $log
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan log: ' . $e->getMessage()
            ], 500);
        }
    }
}