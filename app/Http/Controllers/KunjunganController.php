<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Siswa;
use App\Models\Obat;
use Illuminate\Http\Request;

class KunjunganController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;
        $tanggal = $request->tanggal;

        $kunjungans = Kunjungan::with(['siswa', 'obat'])
            ->when($search, function ($q) use ($search) {
                $q->where('keluhan', 'like', "%$search%")
                  ->orWhereHas('siswa', fn($s) => $s->where('nama', 'like', "%$search%"));
            })
            ->when($tanggal, fn($q) => $q->whereDate('tanggal_kunjungan', $tanggal))
            ->latest('tanggal_kunjungan')
            ->get();

        return view('kunjungan.index', compact('kunjungans', 'search', 'tanggal'));
    }

    public function create()
    {
        $siswas = Siswa::orderBy('nama')->get();
        $obats = Obat::where('jumlah_stok', '>', 0)->orderBy('nama_obat')->get();
        return view('kunjungan.create', compact('siswas', 'obats'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'obat_id' => 'required|exists:obat,id',
            'tanggal_kunjungan' => 'required|date',
            'keluhan' => 'required|string',
            'jumlah_obat' => 'required|integer|min:1',
        ]);

        $obat = Obat::findOrFail($validated['obat_id']);
        if ($obat->jumlah_stok < $validated['jumlah_obat']) {
            return back()->withErrors(['jumlah_obat' => 'Stok obat tidak mencukupi (Sisa: ' . $obat->jumlah_stok . ').'])->withInput();
        }

        $obat->decrement('jumlah_stok', $validated['jumlah_obat']);
        Kunjungan::create($validated);

        return redirect()->route('kunjungan.index')->with('success', 'Data kunjungan berhasil dicatat.');
    }

    public function show(Kunjungan $kunjungan)
    {
        $kunjungan->load(['siswa', 'obat']);
        return view('kunjungan.show', compact('kunjungan'));
    }

    public function edit(Kunjungan $kunjungan)
    {
        $siswas = Siswa::orderBy('nama')->get();
        $obats = Obat::orderBy('nama_obat')->get();
        return view('kunjungan.edit', compact('kunjungan', 'siswas', 'obats'));
    }

    public function update(Request $request, Kunjungan $kunjungan)
    {
        $validated = $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'obat_id' => 'required|exists:obat,id',
            'tanggal_kunjungan' => 'required|date',
            'keluhan' => 'required|string',
            'jumlah_obat' => 'required|integer|min:1',
        ]);

        $kunjungan->obat->increment('jumlah_stok', $kunjungan->jumlah_obat);

        $obatBaru = Obat::findOrFail($validated['obat_id']);
        if ($obatBaru->jumlah_stok < $validated['jumlah_obat']) {
            $kunjungan->obat->decrement('jumlah_stok', $kunjungan->jumlah_obat);
            return back()->withErrors(['jumlah_obat' => 'Stok obat tidak mencukupi.'])->withInput();
        }

        $obatBaru->decrement('jumlah_stok', $validated['jumlah_obat']);
        $kunjungan->update($validated);

        return redirect()->route('kunjungan.index')->with('success', 'Data kunjungan berhasil diperbarui.');
    }

    public function destroy(Kunjungan $kunjungan)
    {
        $kunjungan->obat->increment('jumlah_stok', $kunjungan->jumlah_obat);
        $kunjungan->delete();
        return redirect()->route('kunjungan.index')->with('success', 'Data kunjungan berhasil dihapus.');
    }

   public function exportExcel()
    {
        $kunjungans = Kunjungan::with(['siswa', 'obat'])->latest('tanggal_kunjungan')->get();

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="laporan-kunjungan-uks.csv"',
        ];

        $callback = function () use ($kunjungans) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($file, ['No', 'Tanggal Kunjungan', 'Nama Siswa', 'Kelas', 'Jurusan', 'Keluhan', 'Obat', 'Jumlah', 'Satuan'], ';');

            foreach ($kunjungans as $index => $k) {
                fputcsv($file, [
                    $index + 1,
                    $k->tanggal_kunjungan,
                    $k->siswa->nama,
                    $k->siswa->kelas,
                    $k->siswa->jurusan,
                    $k->keluhan,
                    $k->obat->nama_obat,
                    $k->jumlah_obat,
                    $k->obat->satuan,
                ], ';');
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportPdf()
    {
        $kunjungans = Kunjungan::with(['siswa', 'obat'])->latest('tanggal_kunjungan')->get();
        $isPdf = true;
        return view('kunjungan.export', compact('kunjungans', 'isPdf'));
    }
}