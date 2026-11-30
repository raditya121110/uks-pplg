@extends('layouts.app')

@section('content')
<h1>Edit Data Obat</h1>
<form action="{{ route('obat.update', $obat) }}" method="POST" enctype="multipart/form-data">
    @csrf @method('PUT')
    <p>Nama Obat:<br><input type="text" name="nama_obat" value="{{ old('nama_obat', $obat->nama_obat) }}" required></p>
    <p>Kategori:<br><input type="text" name="kategori" value="{{ old('kategori', $obat->kategori) }}" required></p>
    <p>Jumlah Stok:<br><input type="number" name="jumlah_stok" value="{{ old('jumlah_stok', $obat->jumlah_stok) }}" min="0" required></p>
    <p>Satuan:<br><input type="text" name="satuan" value="{{ old('satuan', $obat->satuan) }}" required></p>
    <p>Tanggal Kadaluarsa:<br><input type="date" name="tanggal_kadaluarsa" value="{{ old('tanggal_kadaluarsa', $obat->tanggal_kadaluarsa) }}" required></p>
    <p>Ganti Foto Obat (Opsional):<br><input type="file" name="foto"></p>
    <button type="submit">Update</button>
    <a href="{{ route('obat.index') }}">Kembali</a>
</form>
@endsection