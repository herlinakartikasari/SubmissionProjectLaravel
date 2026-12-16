<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;    
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Response;

Route::get('/Apipenjualan', [PenjualanController::class, 'listData']);

Route::get('/peminjaman/inner', [PeminjamanController::class, 'apiInner']);

Route::get('/peminjaman/left', [PeminjamanController::class, 'apiLeft']);

Route::get('/peminjaman/right', [PeminjamanController::class, 'apiRight']);

Route::get('/peminjaman/aktif', [PeminjamanController::class, 'apiAktif']);

Route::get('/peminjaman/jumlah', [PeminjamanController::class, 'apiJumlah']);
