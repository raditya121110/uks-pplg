@extends('layouts.app')

@section('content')
<h1>Data Siswa</h1>
<p><a href="{{ route('siswa.create') }}">+ Tambah Data</a></p>

<form method="GET">
    <input type="text" name="search" value="{{ $search }}" placeholder="Cari Nama / Kelas / Jurusan">
    <button type="submit">Cari</button>
    @if($search)<a href="{{ route('siswa.index') }}">Reset</a>@endif
</form>
<br>

<table border="1" cellpadding="6">
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Kelas</th>
        <th>Jurusan</th>
        <th>L/P</th>
        <th>No HP</th>
        <th>Aksi</th>
    </tr>
    @forelse($siswas as $s)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $s->nama }}</td>
        <td>{{ $s->kelas }}</td>
        <td>{{ $s->jurusan }}</td>
        <td>{{ $s->jenis_kelamin }}</td>
        <td>{{ $s->no_hp }}</td>
        <td>
            <a href="{{ route('siswa.edit', $s) }}">Edit</a> |
            <form action="{{ route('siswa.destroy', $s) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus data?')">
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