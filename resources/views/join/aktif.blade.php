@extends('layouts.perpus')
@section('judul', 'Filter Relasi (has): Anggota Aktif')
@section('isi')
<table>
    <tr>
        <th>No</th>
        <th>Nama</th>
    </tr>
    @foreach ($data as $row)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $row->nama }}</td>
    </tr>
    @endforeach
</table>
@endsection