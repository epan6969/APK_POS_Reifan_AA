<?php

namespace App\Http\Controllers;

use App\Models\Jenis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JenisController extends Controller
{
    /**
     * Tampilkan daftar jenis.
     */
    public function index()
    {
        $jenis = Jenis::when(request('search'), function ($query) {
                $query->where('nama_jenis', 'like', '%' . request('search') . '%');
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('jenis.index', compact('jenis'));
    }

    /**
     * Tampilkan form tambah jenis.
     */
    public function create()
    {
        return view('jenis.create');
    }

    /**
     * Simpan jenis baru ke database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_jenis' => 'required|string|max:255',
        ]);

        Jenis::create([
            'user_id'    => Auth::id(),
            'nama_jenis' => $validated['nama_jenis'],
        ]);

        return redirect()
            ->route('jenis.index')
            ->with('success', 'Jenis berhasil ditambahkan.');
    }

    /**
     * Tampilkan detail jenis (opsional, jarang dipakai untuk data master).
     */
    public function show(Jenis $jenis)
    {
        return view('jenis.show', compact('jenis'));
    }

    /**
     * Tampilkan form edit jenis.
     */
   public function edit(Jenis $jenis)
{
    return view('jenis.edit', compact('jenis'));
}

    /**
     * Update data jenis.
     */
    public function update(Request $request, Jenis $jenis)
    {
        $validated = $request->validate([
            'nama_jenis' => 'required|string|max:255',
        ]);

        $jenis->update([
            'nama_jenis' => $validated['nama_jenis'],
        ]);

        return redirect()
            ->route('jenis.index')
            ->with('success', 'Jenis berhasil diperbarui.');
    }

    /**
     * Hapus data jenis.
     */
public function destroy($id)
{
    try {
        $jenis = Jenis::findOrFail($id);
        $jenis->delete();

        return redirect()->route('jenis.index')
            ->with('success', 'Jenis berhasil dihapus.');
    } catch (\Exception $e) {
        return redirect()->route('jenis.index')
            ->with('error', 'Gagal menghapus jenis: ' . $e->getMessage());
    }
}
}