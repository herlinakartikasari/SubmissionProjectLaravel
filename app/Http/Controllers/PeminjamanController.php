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

    // API 1: INNER JOIN
    public function apiInner()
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
            'peminjaman.id',
            'anggota.nama',
            'buku.judul',
            'peminjaman.tanggal_pinjam'
        )
        ->get();

        return response()->json($data);
    }

    // API 2: LEFT JOIN
    public function apiLeft()
    {
        $data = Anggota::leftJoin(
            'peminjaman',
            'anggota.id',
            '=',
            'peminjaman.anggota_id'
        )
        ->leftJoin(
            'buku',
            'buku.id',
            '=',
            'peminjaman.buku_id'
        )
        ->select(
            'anggota.id',
            'anggota.nama',
            'buku.judul',
            'peminjaman.tanggal_pinjam'
        )
        ->get();

        return response()->json($data);
    }

    // API 3: RIGHT JOIN
    public function apiRight()
    {
        $data = Peminjaman::rightJoin(
            'buku',
            'buku.id',
            '=',
            'peminjaman.buku_id'
        )
        ->leftJoin(
            'anggota',
            'anggota.id',
            '=',
            'peminjaman.anggota_id'
        )
        ->select(
            'buku.id',
            'buku.judul',
            'anggota.nama',
            'peminjaman.tanggal_pinjam'
        )
        ->get();

        return response()->json($data);
    }

    // API 4: DATA ANGGOTA AKTIF
    public function apiAktif()
    {
        $data = Anggota::has('peminjaman')
            ->with('peminjaman.buku')
            ->get();

        return response()->json($data);
    }

    // API 5: JUMLAH PEMINJAMAN
    public function apiJumlah()
    {
        $data = Anggota::withCount('peminjaman')
            ->get();

        return response()->json($data);
    }

}
