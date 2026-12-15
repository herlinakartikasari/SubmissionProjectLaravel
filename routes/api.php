<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;    
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Response;

Route::get('/Apipenjualan', [PenjualanController::class, 'listData']);