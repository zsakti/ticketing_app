<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TipePembayaran;
use Illuminate\Http\Request;

class TipePembayaranController extends Controller
{
    public function index()
    {
        $tipePembayaran = TipePembayaran::orderBy('id', 'desc')->get();
        return view('admin.tipe_pembayaran.index', compact('tipePembayaran'));
    }

    // ✅ CREATE (DITAMBAHKAN)
    public function create()
    {
        return view('admin.tipe_pembayaran.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_tipe_pembayaran' => 'required|string|max:100'
        ]);

        TipePembayaran::create($validated);

        return redirect()->back()
            ->with('success', 'Tipe pembayaran berhasil ditambahkan');
    }

    public function update(Request $request, TipePembayaran $tipePembayaran)
    {
        $validated = $request->validate([
            'nama_tipe_pembayaran' => 'required|string|max:100'
        ]);

        $tipePembayaran->update($validated);

        return redirect()->back()
            ->with('success', 'Tipe pembayaran berhasil diperbarui');
    }

    public function destroy(TipePembayaran $tipePembayaran)
    {
        $tipePembayaran->delete();

        return redirect()->back()
            ->with('success', 'Tipe pembayaran berhasil dihapus');
    }
}

