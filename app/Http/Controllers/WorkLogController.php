<?php

namespace App\Http\Controllers;

use App\Http\Requests\Tickets\StoreWorkLogRequest;
use App\Models\Ticket;
use App\Services\TicketService;
use Illuminate\Http\RedirectResponse;

class WorkLogController extends Controller
{
    protected TicketService $ticketService;

    public function __construct(TicketService $ticketService)
    {
        $this->ticketService = $ticketService;
    }

    /**
     * Store a newly created work log for a ticket.
     */
    public function store(StoreWorkLogRequest $request, Ticket $ticket): RedirectResponse
    {
        $this->authorize('updateStatus', $ticket);

        $beforePhotos = $request->file('before_photos', []);
        $afterPhotos  = $request->file('after_photos', []);

        $this->ticketService->addWorkLog(
            $ticket,
            $request->user(),
            $request->notes,
            $request->status,
            is_array($beforePhotos) ? $beforePhotos : [$beforePhotos],
            is_array($afterPhotos) ? $afterPhotos : [$afterPhotos]
        );

        return back()->with('success', 'Log pengerjaan berhasil ditambahkan.');
    }
}

