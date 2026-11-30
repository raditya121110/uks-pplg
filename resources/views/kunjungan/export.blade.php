<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Kunjungan UKS</title>
</head>
<body @if(isset($isPdf)) onload="window.print()" @endif>
    <h2>Laporan Data Kunjungan UKS</h2>
    <table border="1" cellpadding="6" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Nama Siswa</th>
                <th>Kelas</th>
                <th>Keluhan</th>
                <th>Obat</th>
                <th>Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @foreach($kunjungans as $k)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $k->tanggal_kunjungan }}</td>
                <td>{{ $k->siswa->nama }}</td>
                <td>{{ $k->siswa->kelas }}</td>
                <td>{{ $k->keluhan }}</td>
                <td>{{ $k->obat->nama_obat }}</td>
                <td>{{ $k->jumlah_obat }} {{ $k->obat->satuan }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>