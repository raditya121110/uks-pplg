@extends('layouts.app')

@section('content')
<h1>Data Kunjungan UKS</h1>
<p>
    <a href="{{ route('kunjungan.create') }}">+ Tambah Data</a> |
    <a href="{{ route('kunjungan.excel') }}">Export Excel</a> |
    <a href="{{ route('kunjungan.pdf') }}" target="_blank">Export PDF</a>
</p>

<form method="GET">
    <input type="text" name="search" value="{{ $search }}" placeholder="Cari siswa / keluhan">
    <input type="date" name="tanggal" value="{{ $tanggal }}">
    <button type="submit">Filter</button>
    @if($search || $tanggal)<a href="{{ route('kunjungan.index') }}">Reset</a>@endif
</form>
<br>

<table border="1" cellpadding="6">
    <tr>
        <th>No</th>
        <th>Tanggal</th>
        <th>Siswa</th>
        <th>Kelas</th>
        <th>Keluhan</th>
        <th>Obat</th>
        <th>Aksi</th>
    </tr>
    @forelse($kunjungans as $k)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $k->tanggal_kunjungan }}</td>
        <td>{{ $k->siswa->nama }}</td>
        <td>{{ $k->siswa->kelas }}</td>
        <td>{{ $k->keluhan }}</td>
        <td>{{ $k->obat->nama_obat }} ({{ $k->jumlah_obat }} {{ $k->obat->satuan }})</td>
        <td>|
            <a href="{{ route('kunjungan.edit', $k) }}">Edit</a> |
            <form action="{{ route('kunjungan.destroy', $k) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus data?')">
                @csrf @method('DELETE')
                <button type="submit">Hapus</button>
            </form>
        </td>
    </tr>
    @empty
    <tr><td colspan="7">Data kosong.</td></tr>
    @endforelse
</table>
@endsection