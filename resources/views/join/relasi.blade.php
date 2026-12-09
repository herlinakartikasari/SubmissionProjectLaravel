
@extends('layouts.app')

@section('judul', 'Relasi Eloquent: Anggota dan Buku')

@section('isi')
<table border="1" cellpadding="10">
    <tr>
        <th>No</th>
        <th>Nama Anggota</th>
        <th>Judul Buku</th>
        <th>Tanggal Pinjam</th>
    </tr>

    @foreach ($data as $row)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $row->anggota->nama }}</td>
        <td>{{ $row->buku->judul }}</td>
        <td>{{ $row->tanggal_pinjam }}</td>
    </tr>
    @endforeach
</table>
@endsection
