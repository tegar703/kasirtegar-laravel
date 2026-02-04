<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BarangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $barangs = Barang::with('kategori')->latest()->paginate(10);
        return view('admin.barang.index', compact('barangs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kategoris = Kategori::all();
        return view('admin.barang.create', compact('kategoris'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Sanitize harga from formatted string (e.g., 10.000 -> 10000)
        if ($request->filled('harga')) {
            $cleanHarga = preg_replace('/[^0-9]/', '', (string)$request->input('harga'));
            $request->merge(['harga' => $cleanHarga !== '' ? (int)$cleanHarga : 0]);
        }

        $request->validate([
            'nama' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategoris,id',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'status' => 'required|in:tersedia,habis,nonaktif',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'deskripsi' => 'nullable|string'
        ]);

        $data = $request->all();

        if ($request->hasFile('gambar')) {
            $gambar = $request->file('gambar');
            $namaGambar = time() . '.' . $gambar->getClientOriginalExtension();
            $gambar->storeAs('public/barang', $namaGambar);
            $data['gambar'] = $namaGambar;
        }

        // Auto update status based on stock
        if ($data['stok'] > 0 && $data['status'] == 'habis') {
            $data['status'] = 'tersedia';
        } elseif ($data['stok'] <= 0) {
            $data['status'] = 'habis';
        }

        Barang::create($data);

        return redirect()->route('admin.barang.index')
            ->with('success', 'Barang berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Barang $barang)
    {
        return view('admin.barang.show', compact('barang'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Barang $barang)
    {
        $kategoris = Kategori::all();
        return view('admin.barang.edit', compact('barang', 'kategoris'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Barang $barang)
    {
        // Sanitize harga from formatted string
        if ($request->filled('harga')) {
            $cleanHarga = preg_replace('/[^0-9]/', '', (string)$request->input('harga'));
            $request->merge(['harga' => $cleanHarga !== '' ? (int)$cleanHarga : 0]);
        }

        $request->validate([
            'nama' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategoris,id',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'status' => 'required|in:tersedia,habis,nonaktif',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'deskripsi' => 'nullable|string'
        ]);

        $data = $request->all();

        if ($request->hasFile('gambar')) {
            // Hapus gambar lama jika ada
            if ($barang->gambar && Storage::exists('public/barang/' . $barang->gambar)) {
                Storage::delete('public/barang/' . $barang->gambar);
            }

            $gambar = $request->file('gambar');
            $namaGambar = time() . '.' . $gambar->getClientOriginalExtension();
            $gambar->storeAs('public/barang', $namaGambar);
            $gambar->storeAs('public/barang', $namaGambar);
            $data['gambar'] = $namaGambar;
        }

        // Auto update status based on stock
        if ($data['stok'] > 0 && $data['status'] == 'habis') {
            $data['status'] = 'tersedia';
        } elseif ($data['stok'] <= 0) {
            $data['status'] = 'habis';
        }

        $barang->update($data);

        return redirect()->route('admin.barang.index')
            ->with('success', 'Barang berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Barang $barang)
    {
        // Hapus gambar jika ada
        if ($barang->gambar && Storage::exists('public/barang/' . $barang->gambar)) {
            Storage::delete('public/barang/' . $barang->gambar);
        }

        $barang->delete();

        return redirect()->route('admin.barang.index')
            ->with('success', 'Barang berhasil dihapus!');
    }
}
