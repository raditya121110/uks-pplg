@extends('layouts.app')

@section('content')
<h1>Tambah Data Siswa</h1>
<form action="{{ route('siswa.store') }}" method="POST">
    @csrf
    <p>Nama:<br><input type="text" name="nama" value="{{ old('nama') }}" required></p>
    <p>Kelas:<br><input type="text" name="kelas" value="{{ old('kelas') }}" required></p>
    <p>Jurusan:<br><input type="text" name="jurusan" value="{{ old('jurusan') }}" required></p>
    <p>Jenis Kelamin:<br>
        <select name="jenis_kelamin" required>
            <option value="L">Laki-laki</option>
            <option value="P">Perempuan</option>
        </select>
    </p>
    <p>No HP:<br><input type="text" name="no_hp" value="{{ old('no_hp') }}" required></p>
    <button type="submit">Simpan</button>
    <a href="{{ route('siswa.index') }}">Kembali</a>
</form>
@endsection