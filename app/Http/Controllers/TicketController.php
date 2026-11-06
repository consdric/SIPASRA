<?php

namespace App\Http\Controllers;

use App\Http\Requests\Tickets\AssignTechnicianRequest;
use App\Http\Requests\Tickets\StoreTicketRequest;
use App\Http\Requests\Tickets\UpdateTicketStatusRequest;
use App\Http\Requests\Tickets\VerifyTicketRequest;
use App\Models\Building;
use App\Models\FacilityType;
use App\Models\Room;
use App\Models\Ticket;
use App\Models\User;
use App\Services\TicketService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TicketController extends Controller
{
    protected TicketService $ticketService;

    public function __construct(TicketService $ticketService)
    {
        $this->ticketService = $ticketService;
    }

    /**
     * Display a listing of tickets accessible to the current user.
     */
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Ticket::class);

        $user = $request->user();

        $query = Ticket::query()
            ->with(['user', 'building', 'room', 'facilityType', 'latestAssignment.technician'])
            ->accessibleBy($user);

        // Filter by Status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by Priority
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        // Filter by Building
        if ($request->filled('building_id')) {
            $query->where('building_id', $request->building_id);
        }

        // Search by ticket number or description
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('ticket_number', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $tickets = $query->latest('reported_at')->paginate(10)->withQueryString();

        $buildings = Building::orderBy('name')->get();

        return view('pages.tickets.index', compact('tickets', 'buildings'));
    }

    /**
     * Show the form for creating a new ticket.
     */
    public function create(): View
    {
        $this->authorize('create', Ticket::class);

        $buildings = Building::with(['rooms' => fn ($q) => $q->orderBy('name')])->orderBy('name')->get();
        $facilityTypes = FacilityType::orderBy('name')->get();

        return view('pages.tickets.create', compact('buildings', 'facilityTypes'));
    }

    /**
     * Store a newly created ticket.
     */
    public function store(StoreTicketRequest $request): RedirectResponse
    {
        $attachments = $request->file('attachments', []);

        $ticket = $this->ticketService->createTicket(
            $request->validated(),
            $request->user(),
            is_array($attachments) ? $attachments : [$attachments]
        );

        return redirect()->route('tickets.show', $ticket)
            ->with('success', "Tiket pengaduan {$ticket->ticket_number} berhasil dibuat.");
    }

    /**
     * Display the specified ticket.
     */
    public function show(Ticket $ticket): View
    {
        $this->authorize('view', $ticket);

        $ticket->load([
            'user',
            'building',
            'room',
            'facilityType',
            'attachments',
            'statusHistories.user',
            'assignments.technician',
            'assignments.assigner',
            'workLogs.technician',
            'workLogs.attachments',
        ]);

        $technicians = User::role('Teknisi')->orderBy('name')->get();

        return view('pages.tickets.show', compact('ticket', 'technicians'));
    }

    /**
     * Helpdesk verifies the ticket and sets its priority.
     */
    public function verify(VerifyTicketRequest $request, Ticket $ticket): RedirectResponse
    {
        $this->authorize('verify', $ticket);

        $this->ticketService->verifyTicket($ticket, $request->validated(), $request->user());

        return back()->with('success', "Tiket {$ticket->ticket_number} berhasil diverifikasi.");
    }

    /**
     * Helpdesk assigns a technician.
     */
    public function assign(AssignTechnicianRequest $request, Ticket $ticket): RedirectResponse
    {
        $this->authorize('assign', $ticket);

        $this->ticketService->assignTechnician(
            $ticket,
            (int) $request->technician_id,
            $request->user(),
            $request->notes
        );

        return back()->with('success', "Teknisi berhasil ditugaskan untuk tiket {$ticket->ticket_number}.");
    }

    /**
     * Update the ticket status.
     */
    public function updateStatus(UpdateTicketStatusRequest $request, Ticket $ticket): RedirectResponse
    {
        $this->authorize('updateStatus', $ticket);

        $this->ticketService->updateStatus(
            $ticket,
            $request->status,
            $request->user(),
            $request->notes,
            $request->rejected_reason
        );

        return back()->with('success', "Status tiket {$ticket->ticket_number} berhasil diperbarui.");
    }

    /**
     * Remove the specified ticket from storage.
     */
    public function destroy(Ticket $ticket): RedirectResponse
    {
        $this->authorize('delete', $ticket);

        $ticket->delete();

        return redirect()->route('tickets.index')
            ->with('success', "Tiket {$ticket->ticket_number} berhasil dihapus.");
    }
}

