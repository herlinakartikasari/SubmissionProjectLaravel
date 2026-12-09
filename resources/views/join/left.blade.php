
@extends('layouts.app')

@section('judul', 'Left Join: Seluruh Anggota dan Peminjaman')

@section('isi')
<table border="1" cellpadding="10">
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Tanggal Pinjam</th>
    </tr>

    @foreach ($data as $row)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $row->nama }}</td>
        <td>{{ $row->tanggal_pinjam ?? 'Belum meminjam' }}</td>
    </tr>
    @endforeach
</table>
@endsection
