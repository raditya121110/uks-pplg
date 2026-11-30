@extends('layouts.app')

@section('content')
<h1>Edit Data Siswa</h1>
<form action="{{ route('siswa.update', $siswa) }}" method="POST">
    @csrf @method('PUT')
    <p>Nama:<br><input type="text" name="nama" value="{{ old('nama', $siswa->nama) }}" required></p>
    <p>Kelas:<br><input type="text" name="kelas" value="{{ old('kelas', $siswa->kelas) }}" required></p>
    <p>Jurusan:<br><input type="text" name="jurusan" value="{{ old('jurusan', $siswa->jurusan) }}" required></p>
    <p>Jenis Kelamin:<br>
        <select name="jenis_kelamin" required>
            <option value="L" {{ $siswa->jenis_kelamin == 'L' ? 'selected' : '' }}>Laki-laki</option>
            <option value="P" {{ $siswa->jenis_kelamin == 'P' ? 'selected' : '' }}>Perempuan</option>
        </select>
    </p>
    <p>No HP:<br><input type="text" name="no_hp" value="{{ old('no_hp', $siswa->no_hp) }}" required></p>
    <button type="submit">Update</button>
    <a href="{{ route('siswa.index') }}">Kembali</a>
</form>
@endsection