<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KasirController extends Controller
{
    /**
     * Display the kasir transaction page.
     */
    public function transaksi()
    {
        $barangs = Barang::with('kategori')->get();
        $kategoris = Kategori::all();

        return view('kasir.transaksi', compact('barangs', 'kategoris'));
    }


}
