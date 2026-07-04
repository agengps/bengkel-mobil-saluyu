<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Service;
use Illuminate\Support\Facades\DB;

class ServiceController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'is_admin']);
    }

    public function index()
    {
        $services = Service::orderBy('sort_order', 'asc')->get();
        return view('admin.services.index', compact('services'));
    }

    public function create()
    {
        return view('admin.services.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_price' => 'required|numeric|min:0',
            'is_active'   => 'required|boolean',
        ]);

        $lastOrder = Service::max('sort_order') ?? 0;

        Service::create([
            'name'        => $request->name,
            'description' => $request->description,
            'start_price' => str_replace('.', '', $request->start_price),
            'is_active'   => $request->boolean('is_active'),
            'sort_order'  => $lastOrder + 1,
        ]);

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Layanan berhasil ditambahkan');
    }

    public function edit(Service $service)
    {
        return view('admin.services.edit', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_price' => 'required|numeric|min:0',
            'is_active'   => 'required|boolean',
        ]);

        $service->update([
            'name'        => $request->name,
            'description' => $request->description,
           'start_price' => str_replace('.', '', $request->start_price),
            'is_active'   => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Layanan berhasil diupdate');
    }

    public function destroy(Service $service)
    {
        $service->delete();

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Layanan berhasil dihapus');
    }

    public function moveUp(Service $service)
    {
        $previous = Service::where('sort_order', '<', $service->sort_order)
            ->orderBy('sort_order', 'desc')
            ->first();

        if ($previous) {
            DB::transaction(function () use ($service, $previous) {
                $temp = $service->sort_order;
                $service->sort_order = $previous->sort_order;
                $previous->sort_order = $temp;
                $service->save();
                $previous->save();
            });
        }

        return back();
    }

    public function moveDown(Service $service)
    {
        $next = Service::where('sort_order', '>', $service->sort_order)
            ->orderBy('sort_order', 'asc')
            ->first();

        if ($next) {
            DB::transaction(function () use ($service, $next) {
                $temp = $service->sort_order;
                $service->sort_order = $next->sort_order;
                $next->sort_order = $temp;

                $service->save();
                $next->save();
            });
        }

        return back();
    }

    public function toggle(Service $service)
    {
        $service->update([
            'is_active' => !$service->is_active
        ]);

        return back()->with('success', 'Status layanan diperbarui');
    }
}