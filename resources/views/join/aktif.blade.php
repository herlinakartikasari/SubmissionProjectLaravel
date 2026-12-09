
@extends('layouts.app')

@section('judul', 'Anggota Aktif: Anggota yang Memiliki Peminjaman')

@section('isi')
<table border="1" cellpadding="10">
    <tr>
        <th>No</th>
        <th>Nama Anggota</th>
    </tr>

    @foreach ($data as $row)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $row->nama }}</td>
    </tr>
    @endforeach
</table>
@endsection
