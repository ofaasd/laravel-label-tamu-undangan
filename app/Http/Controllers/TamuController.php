<?php

namespace App\Http\Controllers;

use App\Imports\TamuImport;
use App\Models\Tamu;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class TamuController extends Controller
{
    public function __construct()
    {
        if (!app()->runningInConsole()) {
            $path = request()->path();
            if (!session()->has('user') && !in_array($path, ['login', 'logout'])) {
                redirect()->route('login')->send();
            }
        }
    }
    /**
     * Tampilkan daftar tamu.
     */
    public function index(Request $request)
    {
        $query = Tamu::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('nama', 'like', "%{$search}%")
                  ->orWhere('no_induk', 'like', "%{$search}%")
                  ->orWhere('kelas', 'like', "%{$search}%")
                  ->orWhere('alamat', 'like', "%{$search}%");
        }

        $tamus = $query->latest()->paginate(10)->withQueryString();

        return view('tamu.index', compact('tamus'));
    }

    /**
     * Form tambah tamu baru.
     */
    public function create()
    {
        return view('tamu.create');
    }

    /**
     * Impor tamu dari file Excel/CSV.
     */
    public function import(Request $request)
    {
        $validated = $request->validate([
            'excel_file' => 'required|file|mimes:csv,xls,xlsx',
        ], [
            'excel_file.required' => 'File Excel wajib dipilih.',
            'excel_file.mimes' => 'Format file harus .csv, .xls, atau .xlsx.',
        ]);

        $import = new TamuImport();
        Excel::import($import, $validated['excel_file']);

        $message = "Impor selesai: {$import->imported} tamu ditambahkan.";
        if ($import->skipped > 0) {
            $message .= " {$import->skipped} baris dilewati karena nomor induk sudah ada.";
        }

        return redirect()->route('tamu.index')
                         ->with('success', $message);
    }

    /**
     * Simpan tamu baru ke database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'     => 'required|string|max:255',
            'no_induk' => 'nullable|string|max:100|unique:tamus,no_induk',
            'kelas'    => 'nullable|string|max:100',
            'alamat'   => 'nullable|string|max:500',
        ], [
            'nama.required'       => 'Nama wajib diisi.',
            'no_induk.unique'     => 'No. Induk sudah terdaftar.',
        ]);

        Tamu::create($validated);

        return redirect()->route('tamu.index')
                         ->with('success', 'Tamu berhasil ditambahkan.');
    }

    /**
     * Tampilkan detail tamu.
     */
    public function show(Tamu $tamu)
    {
        return view('tamu.show', compact('tamu'));
    }

    /**
     * Form edit tamu.
     */
    public function edit(Tamu $tamu)
    {
        return view('tamu.edit', compact('tamu'));
    }

    /**
     * Update data tamu.
     */
    public function update(Request $request, Tamu $tamu)
    {
        $validated = $request->validate([
            'nama'     => 'required|string|max:255',
            'no_induk' => 'nullable|string|max:100|unique:tamus,no_induk,' . $tamu->id,
            'kelas'    => 'nullable|string|max:100',
            'alamat'   => 'nullable|string|max:500',
        ], [
            'nama.required'   => 'Nama wajib diisi.',
            'no_induk.unique' => 'No. Induk sudah terdaftar.',
        ]);

        $tamu->update($validated);

        return redirect()->route('tamu.index')
                         ->with('success', 'Data tamu berhasil diperbarui.');
    }

    /**
     * Hapus tamu.
     */
    public function destroy(Tamu $tamu)
    {
        $tamu->delete();

        return redirect()->route('tamu.index')
                         ->with('success', 'Tamu berhasil dihapus.');
    }

    /**
     * Export daftar tamu ke PDF (format stiker/label seperti tampilan BKMI).
     */
    public function exportPdf(Request $request)
    {
        $query = Tamu::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('nama', 'like', "%{$search}%")
                  ->orWhere('no_induk', 'like', "%{$search}%")
                  ->orWhere('kelas', 'like', "%{$search}%");
        }

        // Urutkan berdasarkan kelas dan no_induk
        $tamus = $query->orderBy('kelas', 'asc')
                       ->orderBy('id', 'asc')
                       ->get();

        // Custom paper size 33cm x 21.5cm (Legal size)
        $pdf = Pdf::loadView('tamu.pdf', compact('tamus'))
                  ->setPaper([0, 0, 935, 611], 'landscape');

        return $pdf->download('daftar-tamu-bkmi.pdf');
    }
}
