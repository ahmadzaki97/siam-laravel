<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Mahasiswa;
use App\Models\ProgramStudi;
use Barryvdh\DomPDF\Facade\Pdf;

class MahasiswaController extends Controller
{
    /**
     * Menampilkan halaman Data Mahasiswa
     * dengan fitur Searching, Filtering, dan Pagination.
     */
    public function index(Request $request)
    {
        // Query awal: mengambil data mahasiswa beserta relasi program studi
        $query = Mahasiswa::with('programStudi');

        // 1. Searching berdasarkan NIM atau Nama
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nim', 'like', '%' . $search . '%')
                  ->orWhere('nama', 'like', '%' . $search . '%');
            });
        }

        // 2. Filtering berdasarkan Program Studi
        if ($request->filled('program_studi_id')) {
            $query->where(
                'program_studi_id',
                $request->program_studi_id
            );
        }

        // 3. Pagination: 2 data setiap halaman untuk pengujian
        $mahasiswa = $query->orderBy('nama', 'asc')
                           ->paginate(2)
                           ->withQueryString();

        // Mengambil daftar Program Studi untuk dropdown filter
        $programStudi = ProgramStudi::orderBy('nama_prodi')->get();

        // Mengirim data ke halaman View
        return view('mahasiswa.index', compact(
            'mahasiswa',
            'programStudi'
        ));
    }

    /**
     * Menampilkan Form Tambah Mahasiswa.
     */
    public function create()
    {
        $programStudi = ProgramStudi::all();

        return view('mahasiswa.tambah', compact('programStudi'));
    }

    /**
     * Menyimpan Data Mahasiswa ke Database.
     */
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'nim' => 'required|unique:mahasiswa,nim',
            'nama' => 'required|string|max:100',
            'jenis_kelamin' => 'required',
            'email' => 'required|email|unique:mahasiswa,email',
            'alamat' => 'required',
            'program_studi_id' => 'required|exists:program_studi,id',
        ]);

        // Menyimpan data menggunakan Eloquent ORM
        Mahasiswa::create([
            'nim' => $request->nim,
            'nama' => $request->nama,
            'jenis_kelamin' => $request->jenis_kelamin,
            'email' => $request->email,
            'alamat' => $request->alamat,
            'program_studi_id' => $request->program_studi_id,
        ]);

        return redirect('/mahasiswa')
            ->with('success', 'Data mahasiswa berhasil disimpan.');
    }

    /**
     * Menampilkan Form Edit Mahasiswa.
     */
    public function edit($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);

        $programStudi = ProgramStudi::all();

        return view('mahasiswa.edit', compact(
            'mahasiswa',
            'programStudi'
        ));
    }

    /**
     * Memperbarui Data Mahasiswa.
     */
    public function update(Request $request, $id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);

        // Validasi input
        $validated = $request->validate([
            'nim' => [
                'required',
                Rule::unique('mahasiswa', 'nim')->ignore($mahasiswa->id),
            ],
            'nama' => 'required|string|max:100',
            'jenis_kelamin' => 'required',
            'email' => [
                'required',
                'email',
                Rule::unique('mahasiswa', 'email')->ignore($mahasiswa->id),
            ],
            'alamat' => 'required',
            'program_studi_id' => 'required|exists:program_studi,id',
        ]);

        // Memperbarui data
        $mahasiswa->update($validated);

        return redirect('/mahasiswa')
            ->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    /**
     * Menghapus Data Mahasiswa.
     */
    public function destroy($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);

        $mahasiswa->delete();

        return redirect('/mahasiswa')
            ->with('success', 'Data mahasiswa berhasil dihapus.');
    }

        /**
     * Export PDF berdasarkan pencarian dan filtering.
     */
    public function exportFiltered(Request $request)
    {
        // Query awal data mahasiswa
        $query = Mahasiswa::with('programStudi');

        // Pencarian berdasarkan NIM atau Nama
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nim', 'like', '%' . $search . '%')
                  ->orWhere('nama', 'like', '%' . $search . '%');
            });
        }

        // Filtering berdasarkan Program Studi
        if ($request->filled('program_studi_id')) {
            $query->where(
                'program_studi_id',
                $request->program_studi_id
            );
        }

        // Mengambil seluruh hasil pencarian dan filtering
        $mahasiswa = $query->orderBy('nama', 'asc')->get();

        // Membuat dokumen PDF
        $pdf = Pdf::loadView('mahasiswa.pdf', compact('mahasiswa'));

        // Menampilkan PDF di browser
        return $pdf->stream('data-mahasiswa-filter.pdf');
    }

    /**
     * Export seluruh data mahasiswa.
     */
    public function exportAll()
    {
        // Mengambil seluruh data mahasiswa
        $mahasiswa = Mahasiswa::with('programStudi')
            ->orderBy('nama', 'asc')
            ->get();

        // Membuat dokumen PDF
        $pdf = Pdf::loadView('mahasiswa.pdf', compact('mahasiswa'));

        // Menampilkan PDF di browser
        return $pdf->stream('seluruh-data-mahasiswa.pdf');
    }
}
