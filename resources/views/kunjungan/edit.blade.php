@extends('layouts.app')

@section('content')
<h1>Edit Data Kunjungan</h1>
<form action="{{ route('kunjungan.update', $kunjungan) }}" method="POST">
    @csrf @method('PUT')
    <p>Siswa:<br>
        <select name="siswa_id" required>
            @foreach($siswas as $s)
                <option value="{{ $s->id }}" {{ $kunjungan->siswa_id == $s->id ? 'selected' : '' }}>
                    {{ $s->nama }} ({{ $s->kelas }})
                </option>
            @endforeach
        </select>
    </p>
    <p>Tanggal Kunjungan:<br><input type="date" name="tanggal_kunjungan" value="{{ $kunjungan->tanggal_kunjungan }}" required></p>
    <p>Keluhan:<br><textarea name="keluhan" rows="3" required>{{ old('keluhan', $kunjungan->keluhan) }}</textarea></p>
    <p>Obat:<br>
        <select name="obat_id" required>
            @foreach($obats as $o)
                <option value="{{ $o->id }}" {{ $kunjungan->obat_id == $o->id ? 'selected' : '' }}>
                    {{ $o->nama_obat }} (Stok: {{ $o->jumlah_stok }} {{ $o->satuan }})
                </option>
            @endforeach
        </select>
    </p>
    <p>Jumlah Obat:<br><input type="number" name="jumlah_obat" value="{{ old('jumlah_obat', $kunjungan->jumlah_obat) }}" min="1" required></p>
    <button type="submit">Update</button>
    <a href="{{ route('kunjungan.index') }}">Kembali</a>
</form>
@endsection