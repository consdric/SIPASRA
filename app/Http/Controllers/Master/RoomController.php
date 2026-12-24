<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\Master\RoomRequest;
use App\Models\Building;
use App\Models\Room;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RoomController extends Controller
{
    public function index(Request $request): View
    {
        if (! $request->user()->can('master.view')) {
            abort(403, 'Anda tidak memiliki hak akses ke modul data master.');
        }
        $rooms = Room::with('building')
            ->when($request->building_id, fn ($q, $b) => $q->where('building_id', $b))
            ->when($request->search, fn ($q, $s) => $q->where('name', 'like', "%{$s}%")->orWhere('code', 'like', "%{$s}%"))
            ->orderBy('name')
            ->paginate(10);

        $buildings = Building::orderBy('name')->get();

        return view('pages.master.rooms.index', compact('rooms', 'buildings'));
    }

    public function store(RoomRequest $request): RedirectResponse
    {
        Room::create($request->validated());

        return back()->with('success', 'Ruangan berhasil ditambahkan.');
    }

    public function update(RoomRequest $request, Room $room): RedirectResponse
    {
        $room->update($request->validated());

        return back()->with('success', 'Data ruangan berhasil diperbarui.');
    }

    public function destroy(Request $request, Room $room): RedirectResponse
    {
        abort_unless($request->user()->can('master.delete'), 403, 'Anda tidak memiliki hak akses untuk menghapus data master.');

        if ($room->tickets()->exists()) {
            return back()->with('error', 'Ruangan tidak dapat dihapus karena telah memiliki riwayat tiket.');
        }

        $room->delete();

        return back()->with('success', 'Ruangan berhasil dihapus.');
    }

    /**
     * Get rooms by building for dependent dropdown (Sequence Diagram #2 & FR-09a).
     */
    public function getByBuilding(Building $building): \Illuminate\Http\JsonResponse
    {
        $rooms = $building->rooms()->orderBy('name')->get(['id', 'building_id', 'code', 'name', 'floor']);

        return response()->json($rooms);
    }
}
