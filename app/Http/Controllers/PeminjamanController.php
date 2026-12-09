<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\Anggota;

class PeminjamanController extends Controller
{
    public function inner()
    {
        $data = Peminjaman::join(
            'anggota',
            'anggota.id',
            '=',
            'peminjaman.anggota_id'
        )
        ->join(
            'buku',
            'buku.id',
            '=',
            'peminjaman.buku_id'
        )
        ->select(
            'anggota.nama',
            'buku.judul',
            'peminjaman.tanggal_pinjam'
        )
        ->get();

        return view('join.inner', compact('data'));
    }
    public function left()
    {
        $data = Anggota::leftJoin(
            'peminjaman',
            'anggota.id',
            '=',
            'peminjaman.anggota_id'
        )
        ->select(
            'anggota.nama',
            'peminjaman.tanggal_pinjam'
        )
        ->get();

        return view('join.left', compact('data'));
    }
    public function relasi()
    {
        $data= Peminjaman::with('anggota', 'buku')->get();
        return view('join.relasi', compact('data'));
    }
    public function aktif()
    {
        $data= Anggota::has('peminjaman')->get();
        return view('join.aktif', compact('data'));
    }
    public function jumlah()
    {
        $data= Anggota::withCount('peminjaman')->get();
        return view('join.jumlah', compact('data'));
    }
}
