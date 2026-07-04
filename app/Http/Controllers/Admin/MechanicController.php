<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mechanic;
use Illuminate\Http\Request;

class MechanicController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'is_admin']);
    }

    public function index()
    {
        $mechanics = Mechanic::latest()->get();
        return view('admin.mechanics.index', compact('mechanics'));
    }

    public function create()
    {
        return view('admin.mechanics.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'skill' => 'required|string|max:255',
        ]);

        Mechanic::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'skill' => $request->skill,
            'is_active' => true
        ]);

        return redirect()->route('admin.mechanics.index') ->with('success', 'Mekanik berhasil ditambahkan');
    }

    public function edit(Mechanic $mechanic)
    {
        return view('admin.mechanics.edit', compact('mechanic'));
    }

    public function update(Request $request, Mechanic $mechanic)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'skill' => 'required|string|max:255',
        ]);

        $mechanic->update([
            'name' => $request->name,
            'phone' => $request->phone,
            'skill' => $request->skill,
        ]);

        return redirect()->route('admin.mechanics.index') ->with('success', 'Data mekanik diperbarui');
    }

    public function destroy(Mechanic $mechanic)
    {
        $mechanic->delete();

        return redirect()->route('admin.mechanics.index') ->with('success', 'Mekanik dihapus');
    }

    public function toggle(Mechanic $mechanic)
    {
        $mechanic->update([
            'is_active' => !$mechanic->is_active
        ]);

        return back()->with('success', 'Status mekanik diperbarui');
    }
}