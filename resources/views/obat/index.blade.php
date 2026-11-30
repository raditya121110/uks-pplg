@extends('layouts.app')

@section('content')
<h1>Data Obat</h1>
<p><a href="{{ route('obat.create') }}">+ Tambah Data</a></p>

<form method="GET">
    <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama / kategori obat">
    <button type="submit">Cari</button>
    @if($search)<a href="{{ route('obat.index') }}">Reset</a>@endif
</form>
<br>

<table border="1" cellpadding="6">
    <tr>
        <th>No</th>
        <th>Foto</th>
        <th>Nama Obat</th>
        <th>Kategori</th>
        <th>Stok</th>
        <th>Satuan</th>
        <th>Kadaluarsa</th>
        <th>Aksi</th>
    </tr>
    @forelse($obats as $o)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>
            @if($o->foto)
                <img src="{{ asset('storage/' . $o->foto) }}" width="50">
            @else
                -
            @endif
        </td>
        <td>{{ $o->nama_obat }}</td>
        <td>{{ $o->kategori }}</td>
        <td>{{ $o->jumlah_stok }}</td>
        <td>{{ $o->satuan }}</td>
        <td>{{ $o->tanggal_kadaluarsa }}</td>
        <td>
            <a href="{{ route('obat.edit', $o) }}">Edit</a> |
            <form action="{{ route('obat.destroy', $o) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus data?')">
                @csrf @method('DELETE')
                <button type="submit">Hapus</button>
            </form>
        </td>
    </tr>
    @empty
    <tr><td colspan="8">Data kosong.</td></tr>
    @endforelse
</table>
@endsection