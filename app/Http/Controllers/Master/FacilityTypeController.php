<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\Master\FacilityTypeRequest;
use App\Models\FacilityType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FacilityTypeController extends Controller
{
    public function index(Request $request): View
    {
        if (! $request->user()->can('master.view')) {
            abort(403, 'Anda tidak memiliki hak akses ke modul data master.');
        }
        $facilityTypes = FacilityType::withCount('tickets')
            ->when($request->search, fn ($q, $s) => $q->where('name', 'like', "%{$s}%")->orWhere('code', 'like', "%{$s}%"))
            ->orderBy('name')
            ->paginate(10);

        return view('pages.master.facility-types.index', compact('facilityTypes'));
    }

    public function store(FacilityTypeRequest $request): RedirectResponse
    {
        FacilityType::create($request->validated());

        return back()->with('success', 'Jenis fasilitas berhasil ditambahkan.');
    }

    public function update(FacilityTypeRequest $request, FacilityType $facilityType): RedirectResponse
    {
        $facilityType->update($request->validated());

        return back()->with('success', 'Data jenis fasilitas berhasil diperbarui.');
    }

    public function destroy(Request $request, FacilityType $facilityType): RedirectResponse
    {
        abort_unless($request->user()->can('master.delete'), 403, 'Anda tidak memiliki hak akses untuk menghapus data master.');

        if ($facilityType->tickets()->exists()) {
            return back()->with('error', 'Jenis fasilitas tidak dapat dihapus karena telah memiliki riwayat tiket.');
        }

        $facilityType->delete();

        return back()->with('success', 'Jenis fasilitas berhasil dihapus.');
    }
}
