@extends('layouts.app')

@section('content')
<h1>Dashboard UKS</h1>

<table border="1" cellpadding="8">
    <tr>
        <th>Total Siswa</th>
        <th>Jenis Obat</th>
        <th>Kunjungan Hari Ini</th>
        <th>Total Kunjungan</th>
    </tr>
    <tr>
        <td align="center">{{ $totalSiswa }}</td>
        <td align="center">{{ $totalObat }}</td>
        <td align="center">{{ $kunjunganHariIni }}</td>
        <td align="center">{{ $totalKunjungan }}</td>
    </tr>
</table>

<h3>5 Kunjungan Terbaru</h3>
<table border="1" cellpadding="6">
    <tr>
        <th>Tanggal</th>
        <th>Nama Siswa</th>
        <th>Kelas</th>
        <th>Keluhan</th>
        <th>Obat</th>
    </tr>
    @forelse($kunjunganTerbaru as $k)
    <tr>
        <td>{{ $k->tanggal_kunjungan }}</td>
        <td>{{ $k->siswa->nama }}</td>
        <td>{{ $k->siswa->kelas }}</td>
        <td>{{ $k->keluhan }}</td>
        <td>{{ $k->obat->nama_obat }} ({{ $k->jumlah_obat }} {{ $k->obat->satuan }})</td>
    </tr>
    @empty
    <tr><td colspan="5">Belum ada data.</td></tr>
    @endforelse
</table>
@endsection