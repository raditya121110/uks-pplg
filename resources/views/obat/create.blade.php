@extends('layouts.app')

@section('content')
<h1>Tambah Data Obat</h1>
<form action="{{ route('obat.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <p>Nama Obat:<br><input type="text" name="nama_obat" value="{{ old('nama_obat') }}" required></p>
    <p>Kategori:<br><input type="text" name="kategori" value="{{ old('kategori') }}" required></p>
    <p>Jumlah Stok:<br><input type="number" name="jumlah_stok" value="{{ old('jumlah_stok', 0) }}" min="0" required></p>
    <p>Satuan:<br><input type="text" name="satuan" value="{{ old('satuan') }}" required></p>
    <p>Tanggal Kadaluarsa:<br><input type="date" name="tanggal_kadaluarsa" value="{{ old('tanggal_kadaluarsa') }}" required></p>
    <p>Foto Obat (Opsional):<br><input type="file" name="foto"></p>
    <button type="submit">Simpan</button>
    <a href="{{ route('obat.index') }}">Kembali</a>
</form>
@endsection