
@extends('layouts.app')

@section('judul', 'Jumlah Peminjaman Setiap Anggota')

@section('isi')
<table border="1" cellpadding="10">
    <tr>
        <th>No</th>
        <th>Nama Anggota</th>
        <th>Jumlah Peminjaman</th>
    </tr>

    @foreach ($data as $row)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $row->nama }}</td>
        <td>{{ $row->peminjaman_count }}</td>
    </tr>
    @endforeach
</table>
@endsection
