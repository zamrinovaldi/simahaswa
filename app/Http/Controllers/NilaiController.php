<?php

namespace App\Http\Controllers;

use App\Models\Nilai;
use App\Models\Mahasiswa;
use App\Models\Matakuliah;
use Illuminate\Http\Request;

class NilaiController extends Controller
{
    public function index()
    {
        $nilais = Nilai::with(['mahasiswa', 'matakuliah'])->get();
        return view('nilai.index', compact('nilais'));
    }

    public function create()
    {
        $mahasiswas = Mahasiswa::where('status', 'Aktif')->get();
        $matakuliahs = Matakuliah::all();
        return view('nilai.create', compact('mahasiswas', 'matakuliahs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'mahasiswa_id' => 'required',
            'matakuliah_id' => 'required',
            'nilai_angka' => 'required|numeric|min:0|max:100',
        ]);

        $nilai_angka = $request->nilai_angka;
        
        // Tentukan Nilai Huruf
        if ($nilai_angka >= 85) {
            $nilai_huruf = 'A';
        } elseif ($nilai_angka >= 70) {
            $nilai_huruf = 'B';
        } elseif ($nilai_angka >= 55) {
            $nilai_huruf = 'C';
        } elseif ($nilai_angka >= 40) {
            $nilai_huruf = 'D';
        } else {
            $nilai_huruf = 'E';
        }

        Nilai::create([
            'mahasiswa_id' => $request->mahasiswa_id,
            'matakuliah_id' => $request->matakuliah_id,
            'nilai_angka' => $nilai_angka,
            'nilai_huruf' => $nilai_huruf,
        ]);

        return redirect()->route('nilai.index')->with('success', 'Data Nilai berhasil ditambahkan.');
    }

    public function edit(Nilai $nilai)
    {
        $mahasiswas = Mahasiswa::where('status', 'Aktif')->get();
        $matakuliahs = Matakuliah::all();
        return view('nilai.edit', compact('nilai', 'mahasiswas', 'matakuliahs'));
    }

    public function update(Request $request, Nilai $nilai)
    {
        $request->validate([
            'mahasiswa_id' => 'required',
            'matakuliah_id' => 'required',
            'nilai_angka' => 'required|numeric|min:0|max:100',
        ]);

        $nilai_angka = $request->nilai_angka;
        
        // Tentukan Nilai Huruf
        if ($nilai_angka >= 85) {
            $nilai_huruf = 'A';
        } elseif ($nilai_angka >= 70) {
            $nilai_huruf = 'B';
        } elseif ($nilai_angka >= 55) {
            $nilai_huruf = 'C';
        } elseif ($nilai_angka >= 40) {
            $nilai_huruf = 'D';
        } else {
            $nilai_huruf = 'E';
        }

        $nilai->update([
            'mahasiswa_id' => $request->mahasiswa_id,
            'matakuliah_id' => $request->matakuliah_id,
            'nilai_angka' => $nilai_angka,
            'nilai_huruf' => $nilai_huruf,
        ]);

        return redirect()->route('nilai.index')->with('success', 'Data Nilai berhasil diubah.');
    }

    public function destroy(Nilai $nilai)
    {
        $nilai->delete();
        return redirect()->route('nilai.index')->with('success', 'Data Nilai berhasil dihapus.');
    }
}
