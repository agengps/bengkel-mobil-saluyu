<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Service;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::all();
        return view('admin.services.index', compact('services'));
    }

    public function create()
    {
        return view('admin.services.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_price' => 'required|numeric',
            'is_active' => 'required|in:0,1',

        ]);
            Service::create($request->only([
                'name',
                'description',
                'start_price',
                'is_active'
         ]));


        return redirect()->route('admin.services.index')
            ->with('success', 'Layanan berhasil ditambahkan');
    }

    public function edit(Service $service)
    {
        return view('admin.services.edit', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_price' => 'required|numeric',
            'is_active' => 'required|in:0,1',

        ]);

        $service->update($request->all());

        return redirect()->route('admin.services.index')
            ->with('success', 'Layanan berhasil diupdate');
    }

    public function destroy(Service $service)
    {
        $service->delete();

        return redirect()->route('admin.services.index')
            ->with('success', 'Layanan berhasil dihapus');
    }
    public function __construct()
    {
        $this->middleware(['auth', 'is_admin']);
    }
}
