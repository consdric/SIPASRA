<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\Master\BuildingRequest;
use App\Models\Building;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BuildingController extends Controller
{
    public function index(Request $request): View
    {
        if (! $request->user()->can('master.view')) {
            abort(403, 'Anda tidak memiliki hak akses ke modul data master.');
        }

        $buildings = Building::withCount('rooms')
            ->when($request->search, fn ($q, $s) => $q->where('name', 'like', "%{$s}%")->orWhere('code', 'like', "%{$s}%"))
            ->orderBy('name')
            ->paginate(10);

        return view('pages.master.buildings.index', compact('buildings'));
    }

    public function store(BuildingRequest $request): RedirectResponse
    {
        Building::create($request->validated());

        return back()->with('success', 'Gedung berhasil ditambahkan.');
    }

    public function update(BuildingRequest $request, Building $building): RedirectResponse
    {
        $building->update($request->validated());

        return back()->with('success', 'Data gedung berhasil diperbarui.');
    }

    public function destroy(Request $request, Building $building): RedirectResponse
    {
        abort_unless($request->user()->can('master.delete'), 403, 'Anda tidak memiliki hak akses untuk menghapus data master.');

        if ($building->rooms()->exists()) {
            return back()->with('error', 'Gedung tidak dapat dihapus karena masih memiliki ruangan terhubung.');
        }

        $building->delete();

        return back()->with('success', 'Gedung berhasil dihapus.');
    }
}
