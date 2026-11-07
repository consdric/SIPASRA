<?php

namespace App\Http\Controllers;

use App\Models\Building;
use App\Models\FacilityType;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        addVendors(['amcharts', 'amcharts-maps', 'amcharts-stock']);
        $user = $request->user();

        $data = [
            'user' => $user,
        ];

        if ($user->hasRole('Mahasiswa')) {
            $data['myTotal'] = Ticket::where('user_id', $user->id)->count();
            $data['myPending'] = Ticket::where('user_id', $user->id)->where('status', Ticket::STATUS_PENDING)->count();
            $data['myProcessing'] = Ticket::where('user_id', $user->id)->where('status', Ticket::STATUS_PROCESSING)->count();
            $data['myCompleted'] = Ticket::where('user_id', $user->id)->where('status', Ticket::STATUS_COMPLETED)->count();
            $data['recentTickets'] = Ticket::with(['building', 'room', 'facilityType'])
                ->where('user_id', $user->id)
                ->latest('reported_at')
                ->take(5)
                ->get();
        } elseif ($user->hasRole('Teknisi')) {
            $assignedQuery = Ticket::whereHas('assignments', function ($q) use ($user) {
                $q->where('technician_id', $user->id);
            });

            $data['assignedTotal'] = (clone $assignedQuery)->count();
            $data['assignedProcessing'] = (clone $assignedQuery)->where('status', Ticket::STATUS_PROCESSING)->count();
            $data['assignedCompleted'] = (clone $assignedQuery)->where('status', Ticket::STATUS_COMPLETED)->count();
            $data['recentTickets'] = (clone $assignedQuery)
                ->with(['building', 'room', 'facilityType', 'user'])
                ->latest('reported_at')
                ->take(5)
                ->get();
        } else {
            // Helpdesk, Manajemen, Admin
            $data['totalTickets'] = Ticket::count();
            $data['pendingTickets'] = Ticket::where('status', Ticket::STATUS_PENDING)->count();
            $data['unassignedTickets'] = Ticket::whereDoesntHave('assignments')->where('status', '!=', Ticket::STATUS_REJECTED)->count();
            $data['processingTickets'] = Ticket::where('status', Ticket::STATUS_PROCESSING)->count();
            $data['completedTickets'] = Ticket::where('status', Ticket::STATUS_COMPLETED)->count();
            $data['rejectedTickets'] = Ticket::where('status', Ticket::STATUS_REJECTED)->count();

            // Priority statistics
            $data['urgentTickets'] = Ticket::where('priority', Ticket::PRIORITY_URGENT)->count();
            $data['mediumTickets'] = Ticket::where('priority', Ticket::PRIORITY_MEDIUM)->count();
            $data['lowTickets'] = Ticket::where('priority', Ticket::PRIORITY_LOW)->count();

            $data['recentTickets'] = Ticket::with(['building', 'room', 'facilityType', 'user', 'latestAssignment.technician'])
                ->latest('reported_at')
                ->take(8)
                ->get();

            $data['buildingsCount'] = Building::count();
            $data['facilityCount'] = FacilityType::count();
        }

        return view('pages.dashboards.index', $data);
    }
}
