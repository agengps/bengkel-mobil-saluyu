<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Sparepart;

class SparepartController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'is_admin']);
    }

    /**
     * Tampilkan daftar sparepart
     */
    public function index()
    {
        $spareparts = Sparepart::latest()->get();
        return view('admin.spareparts.index', compact('spareparts'));
    }

    /**
     * Form tambah sparepart
     */
    public function create()
    {
        return view('admin.spareparts.create');
    }

    /**
     * Simpan sparepart baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'is_active'   => 'required|in:0,1',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = [
            'name'        => $request->name,
            'description' => $request->description,
            'price'       => $request->price,
            'stock'       => $request->stock,
            'is_active'   => $request->is_active,
        ];

        // Upload gambar
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')
                ->store('spareparts', 'public');
        }

        Sparepart::create($data);

        return redirect()
            ->route('admin.spareparts.index')
            ->with('success', 'Sparepart berhasil ditambahkan');
    }

    /**
     * Form edit sparepart
     */
    public function edit(Sparepart $sparepart)
    {
        return view('admin.spareparts.edit', compact('sparepart'));
    }

    /**
     * Update sparepart
     */
    public function update(Request $request, Sparepart $sparepart)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'is_active'   => 'required|in:0,1',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = [
            'name'        => $request->name,
            'description' => $request->description,
            'price'       => $request->price,
            'stock'       => $request->stock,
            'is_active'   => $request->is_active,
        ];

        // Jika upload gambar baru
        if ($request->hasFile('image')) {

            // hapus gambar lama
            if ($sparepart->image && Storage::disk('public')->exists($sparepart->image)) {
                Storage::disk('public')->delete($sparepart->image);
            }

            $data['image'] = $request->file('image')
                ->store('spareparts', 'public');
        }

        $sparepart->update($data);

        return redirect()
            ->route('admin.spareparts.index')
            ->with('success', 'Sparepart berhasil diperbarui');
    }

    /**
     * Hapus sparepart
     */
    public function destroy(Sparepart $sparepart)
    {
        // Hapus gambar
        if ($sparepart->image && Storage::disk('public')->exists($sparepart->image)) {
            Storage::disk('public')->delete($sparepart->image);
        }

        $sparepart->delete();

        return back()->with('success', 'Sparepart berhasil dihapus');
    }
}
