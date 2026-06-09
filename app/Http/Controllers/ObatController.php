<?php

namespace App\Http\Controllers;

// Import Model Obat
use App\Models\Obat;

// Import Return Type View & RedirectResponse
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ObatController extends Controller
{
    /**
     * index (Menampilkan semua data obat)
     *
     * @return View
     */
    public function index(): View
    {
        // Ambil data obat terbaru dengan batasan 5 data per halaman
        $obats = Obat::latest()->paginate(5);

        // Kirim data ke halaman view di folder resources/views/obat/index.blade.php
        return view('obat.index', compact('obats'));
    }

    /**
     * create (Menampilkan halaman form tambah obat)
     *
     * @return View
     */
    public function create(): View
    {
        return view('obat.create');
    }

    /**
     * store (Memproses penyimpanan data obat baru ke database)
     *
     * @param  Request $request
     * @return RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        // Validasi inputan form terlebih dahulu
        $request->validate([
            'nama_obat'     => 'required|min:3',
            'jumlah_obat'   => 'required',
            'tanggal_order' => 'required|date',
            'estimasi_tiba' => 'required|date',
            'status'        => 'required|in:Diterima,Diproses,Dikirim',
        ]);

        // Simpan data obat ke database
        Obat::create([
            'nama_obat'     => $request->nama_obat,
            'jumlah_obat'   => $request->jumlah_obat,
            'tanggal_order' => $request->tanggal_order,
            'estimasi_tiba' => $request->estimasi_tiba,
            'status'        => $request->status,
        ]);

        // Alihkan halaman ke index dengan pesan sukses
        return redirect()->route('obat.index')->with(['success' => 'Data Obat Berhasil Disimpan!']);
    }

    /**
     * show (Menampilkan detail satu data obat)
     *
     * @param  string $id
     * @return View
     */
    public function show(string $id): View
    {
        $obat = Obat::findOrFail($id);

        return view('obat.show', compact('obat'));
    }

    /**
     * edit (Menampilkan halaman form edit data obat)
     *
     * @param  string $id
     * @return View
     */
    public function edit(string $id): View
    {
        $obat = Obat::findOrFail($id);

        return view('obat.edit', compact('obat'));
    }

    /**
     * update (Memproses perubahan data obat di database)
     *
     * @param  Request $request
     * @param  string $id
     * @return RedirectResponse
     */
    public function update(Request $request, string $id): RedirectResponse
    {
        // Validasi inputan form edit
        $request->validate([
            'nama_obat'     => 'required|min:3',
            'jumlah_obat'   => 'required',
            'tanggal_order' => 'required|date',
            'estimasi_tiba' => 'required|date',
            'status'        => 'required|in:Diterima,Diproses,Dikirim',
        ]);

        $obat = Obat::findOrFail($id);

        // Update data obat
        $obat->update([
            'nama_obat'     => $request->nama_obat,
            'jumlah_obat'   => $request->jumlah_obat,
            'tanggal_order' => $request->tanggal_order,
            'estimasi_tiba' => $request->estimasi_tiba,
            'status'        => $request->status,
        ]);

        return redirect()->route('obat.index')->with(['success' => 'Data Obat Berhasil Diubah!']);
    }

    /**
     * destroy (Menghapus data obat dari database)
     *
     * @param  string $id
     * @return RedirectResponse
     */
    public function destroy(string $id): RedirectResponse
    {
        $obat = Obat::findOrFail($id);

        // Hapus data obat
        $obat->delete();

        return redirect()->route('obat.index')->with(['success' => 'Data Obat Berhasil Dihapus!']);
    }
}