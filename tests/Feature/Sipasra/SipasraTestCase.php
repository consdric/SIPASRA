<?php

namespace Tests\Feature\Sipasra;

use App\Models\Building;
use App\Models\FacilityType;
use App\Models\Room;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

abstract class SipasraTestCase extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    protected function userWithRole(string $role): User
    {
        return User::role($role)->firstOrFail();
    }

    protected function makeTicket(?User $owner = null, string $status = Ticket::STATUS_PENDING): Ticket
    {
        $owner ??= $this->userWithRole('Mahasiswa');
        $room = Room::firstOrFail();

        return Ticket::create([
            'ticket_number'    => 'SIPASRA-' . date('Y') . '-' . str_pad((string) (Ticket::withTrashed()->count() + 1), 6, '0', STR_PAD_LEFT),
            'user_id'          => $owner->id,
            'building_id'      => $room->building_id,
            'room_id'          => $room->id,
            'facility_type_id' => FacilityType::firstOrFail()->id,
            'description'      => 'AC di ruangan tidak dingin dan mengeluarkan bunyi.',
            'priority'         => Ticket::PRIORITY_MEDIUM,
            'status'           => $status,
            'reported_at'      => now(),
        ]);
    }

    protected function validTicketPayload(): array
    {
        $room = Room::firstOrFail();

        return [
            'building_id'      => $room->building_id,
            'room_id'          => $room->id,
            'facility_type_id' => FacilityType::firstOrFail()->id,
            'description'      => 'Proyektor tidak menyala saat dipakai kuliah.',
        ];
    }
}
