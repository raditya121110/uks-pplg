<?php

namespace Database\Seeders;

use App\Models\Siswa;
use App\Models\Obat;
use App\Models\Kunjungan;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $s1 = Siswa::create([
            'nama' => 'Ahmad Fauzan',
            'kelas' => 'XI PPLG 1',
            'jurusan' => 'PPLG',
            'jenis_kelamin' => 'L',
            'no_hp' => '081234567801',
        ]);

        $s2 = Siswa::create([
            'nama' => 'Rizky Pratama',
            'kelas' => 'XI PPLG 2',
            'jurusan' => 'PPLG',
            'jenis_kelamin' => 'L',
            'no_hp' => '081234567802',
        ]);

        $s3 = Siswa::create([
            'nama' => 'Dinda Putri',
            'kelas' => 'XI PPLG 1',
            'jurusan' => 'PPLG',
            'jenis_kelamin' => 'P',
            'no_hp' => '081234567803',
        ]);

        $o1 = Obat::create([
            'nama_obat' => 'Paracetamol',
            'kategori' => 'Obat Demam',
            'jumlah_stok' => 50,
            'satuan' => 'tablet',
            'tanggal_kadaluarsa' => '2027-12-31',
        ]);

        $o2 = Obat::create([
            'nama_obat' => 'Antasida',
            'kategori' => 'Obat Maag',
            'jumlah_stok' => 30,
            'satuan' => 'tablet',
            'tanggal_kadaluarsa' => '2027-10-15',
        ]);

        $o3 = Obat::create([
            'nama_obat' => 'Plester Luka',
            'kategori' => 'Perlengkapan P3K',
            'jumlah_stok' => 100,
            'satuan' => 'pcs',
            'tanggal_kadaluarsa' => '2028-06-30',
        ]);

        Kunjungan::create([
            'siswa_id' => $s1->id,
            'obat_id' => $o1->id,
            'tanggal_kunjungan' => now()->toDateString(),
            'keluhan' => 'Demam dan pusing setelah upacara',
            'jumlah_obat' => 2,
        ]);
    }
}