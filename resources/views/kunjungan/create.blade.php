@extends('layouts.app')

@section('content')
<h1>Tambah Data Kunjungan</h1>
<form action="{{ route('kunjungan.store') }}" method="POST">
    @csrf
    <p>Siswa:<br>
        <select name="siswa_id" required>
            <option value="">-- Pilih Siswa --</option>
            @foreach($siswas as $s)
                <option value="{{ $s->id }}">{{ $s->nama }} ({{ $s->kelas }})</option>
            @endforeach
        </select>
    </p>
    <p>Tanggal Kunjungan:<br><input type="date" name="tanggal_kunjungan" value="{{ date('Y-m-d') }}" required></p>
    <p>Keluhan:<br><textarea name="keluhan" rows="3" required>{{ old('keluhan') }}</textarea></p>
    <p>Obat:<br>
        <select name="obat_id" required>
            <option value="">-- Pilih Obat --</option>
            @foreach($obats as $o)
                <option value="{{ $o->id }}">{{ $o->nama_obat }} (Stok: {{ $o->jumlah_stok }} {{ $o->satuan }})</option>
            @endforeach
        </select>
    </p>
    <p>Jumlah Obat:<br><input type="number" name="jumlah_obat" value="1" min="1" required></p>
    <button type="submit">Simpan</button>
    <a href="{{ route('kunjungan.index') }}">Kembali</a>
</form>
@endsection