<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use App\Models\Sparepart;

class SparepartController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'is_admin']);
    }

    public function index()
    {
        $spareparts = Sparepart::orderBy('sort_order', 'asc')->get();
        return view('admin.spareparts.index', compact('spareparts'));
    }

    public function create()
    {
        return view('admin.spareparts.create');
    }

    public function store(Request $request)
    {
        $request->merge([
             'price' => preg_replace('/[^0-9]/', '', $request->price)
         ]);
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'is_active'   => 'required|boolean',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $lastOrder = Sparepart::max('sort_order') ?? 0;

        $data = [
            'name'        => $request->name,
            'description' => $request->description,
            'price'       => $request->price,
            'stock'       => $request->stock,
            'is_active'   => $request->boolean('is_active'),
            'sort_order'  => $lastOrder + 1,
        ];

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')
                ->store('spareparts', 'public');
        }

        Sparepart::create($data);

        return redirect()
            ->route('admin.spareparts.index')
            ->with('success', 'Sparepart berhasil ditambahkan');
    }

    public function edit(Sparepart $sparepart)
    {
        return view('admin.spareparts.edit', compact('sparepart'));
    }

    public function update(Request $request, Sparepart $sparepart)
    {
         $request->merge([
            'price' => preg_replace('/[^0-9]/', '', $request->price)
         ]);
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'is_active'   => 'required|boolean',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = [
            'name'        => $request->name,
            'description' => $request->description,
            'price'       => $request->price,
            'stock'       => $request->stock,
            'is_active'   => $request->boolean('is_active'),
        ];

        if ($request->hasFile('image')) {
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

    public function destroy(Sparepart $sparepart)
    {
        if ($sparepart->image && Storage::disk('public')->exists($sparepart->image)) {
            Storage::disk('public')->delete($sparepart->image);
        }

        $sparepart->delete();

        DB::transaction(function () {
            $items = Sparepart::orderBy('sort_order')->get();

            foreach ($items as $index => $item) {
                $item->sort_order = $index + 1;
                $item->save();
            }
        });

        return back()->with('success', 'Sparepart berhasil dihapus');
    }

    public function moveUp(Sparepart $sparepart)
    {
        DB::transaction(function () use ($sparepart) {
            $above = Sparepart::where('sort_order', '<', $sparepart->sort_order)
                ->orderBy('sort_order', 'desc')
                ->first();

            if ($above) {
                [$sparepart->sort_order, $above->sort_order] =
                [$above->sort_order, $sparepart->sort_order];
                $sparepart->save();
                $above->save();
            }
        });

        return back();
    }

    public function moveDown(Sparepart $sparepart)
    {
        DB::transaction(function () use ($sparepart) {
            $below = Sparepart::where('sort_order', '>', $sparepart->sort_order)
                ->orderBy('sort_order', 'asc')
                ->first();

            if ($below) {
                [$sparepart->sort_order, $below->sort_order] =
                [$below->sort_order, $sparepart->sort_order];
                $sparepart->save();
                $below->save();
            }
        });

        return back();
    }

    public function toggle(Sparepart $sparepart)
    {
        $sparepart->update([
            'is_active' => !$sparepart->is_active
        ]);

        return back()->with('success', 'Status sparepart diperbarui');
    }
}