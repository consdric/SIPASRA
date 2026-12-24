<?php

namespace Tests\Feature\Sipasra;

use App\Models\Building;
use App\Models\Ticket;
use App\Models\User;
use Database\Seeders\UserSeeder;

class AuthorizationTest extends SipasraTestCase
{
    public function test_mahasiswa_hanya_melihat_tiket_miliknya(): void
    {
        $mhs = $this->userWithRole('Mahasiswa');
        $lain = User::factory()->create();
        $lain->assignRole('Mahasiswa');

        $milik = $this->makeTicket($mhs);
        $orangLain = $this->makeTicket($lain);

        $this->actingAs($mhs)->get('/tickets')->assertOk()
            ->assertSee($milik->ticket_number)->assertDontSee($orangLain->ticket_number);
        $this->actingAs($mhs)->get("/tickets/{$milik->id}")->assertOk();
        $this->actingAs($mhs)->get("/tickets/{$orangLain->id}")->assertForbidden();
    }

    public function test_teknisi_hanya_melihat_tiket_yang_ditugaskan(): void
    {
        $teknisi = $this->userWithRole('Teknisi');
        $ticket = $this->makeTicket();

        $this->actingAs($teknisi)->get("/tickets/{$ticket->id}")->assertForbidden();

        $ticket->assignments()->create([
            'technician_id' => $teknisi->id,
            'assigned_by'   => $this->userWithRole('Helpdesk')->id,
            'assigned_at'   => now(),
        ]);

        $this->actingAs($teknisi)->get("/tickets/{$ticket->id}")->assertOk();
    }

    public function test_mahasiswa_tidak_boleh_verifikasi_tugaskan_atau_ubah_status(): void
    {
        $mhs = $this->userWithRole('Mahasiswa');
        $ticket = $this->makeTicket($mhs);
        $teknisi = $this->userWithRole('Teknisi');

        $this->actingAs($mhs)->post("/tickets/{$ticket->id}/verify", ['priority' => 'Mendesak'])->assertForbidden();
        $this->actingAs($mhs)->post("/tickets/{$ticket->id}/assign", ['technician_id' => $teknisi->id])->assertForbidden();
        $this->actingAs($mhs)->post("/tickets/{$ticket->id}/status", ['status' => Ticket::STATUS_COMPLETED])->assertForbidden();
        $this->actingAs($mhs)->delete("/tickets/{$ticket->id}")->assertForbidden();
    }

    public function test_teknisi_tidak_bisa_ubah_status_tiket_yang_bukan_miliknya(): void
    {
        $ticket = $this->makeTicket();

        $this->actingAs($this->userWithRole('Teknisi'))
            ->post("/tickets/{$ticket->id}/status", ['status' => Ticket::STATUS_COMPLETED])
            ->assertForbidden();
        $this->assertSame(Ticket::STATUS_PENDING, $ticket->fresh()->status);
    }

    public function test_teknisi_dan_manajemen_tidak_bisa_membuat_tiket(): void
    {
        foreach (['Teknisi', 'Manajemen'] as $role) {
            $this->actingAs($this->userWithRole($role))
                ->post('/tickets', $this->validTicketPayload())->assertForbidden();
        }
        $this->assertSame(0, Ticket::count());
    }

    public function test_manajemen_bisa_lihat_semua_tiket_tapi_tidak_bisa_mengubah(): void
    {
        $ticket = $this->makeTicket();
        $mgmt = $this->userWithRole('Manajemen');

        $this->actingAs($mgmt)->get("/tickets/{$ticket->id}")->assertOk();
        $this->actingAs($mgmt)->post("/tickets/{$ticket->id}/verify", ['priority' => 'Rendah'])->assertForbidden();
    }

    public function test_hanya_helpdesk_yang_boleh_hapus_tiket(): void
    {
        $ticket = $this->makeTicket();

        $this->actingAs($this->userWithRole('Helpdesk'))->delete("/tickets/{$ticket->id}")
            ->assertRedirect(route('tickets.index'));
        $this->assertSoftDeleted($ticket);
    }

    public function test_master_data_ditolak_untuk_mahasiswa(): void
    {
        $mhs = $this->userWithRole('Mahasiswa');

        $this->actingAs($mhs)->get('/master/buildings')->assertForbidden();
        $this->actingAs($mhs)->post('/master/buildings', ['code' => 'GD-X', 'name' => 'X'])->assertForbidden();
    }

    /**
     * Temuan keamanan: BuildingController::destroy tidak memeriksa hak akses.
     * Tes ini menggambarkan perilaku YANG SEHARUSNYA (Mahasiswa ditolak).
     */
    public function test_mahasiswa_tidak_boleh_menghapus_gedung(): void
    {
        $gedung = Building::create(['code' => 'GD-KOSONG', 'name' => 'Gedung Kosong']);

        $this->actingAs($this->userWithRole('Mahasiswa'))
            ->delete("/master/buildings/{$gedung->id}")->assertForbidden();
        $this->assertDatabaseHas('buildings', ['id' => $gedung->id]);
    }

    public function test_mahasiswa_tidak_boleh_menghapus_ruangan_dan_jenis_fasilitas(): void
    {
        $mhs = $this->userWithRole('Mahasiswa');
        $room = \App\Models\Room::firstOrFail();
        $facility = \App\Models\FacilityType::firstOrFail();

        $this->actingAs($mhs)->delete("/master/rooms/{$room->id}")->assertForbidden();
        $this->actingAs($mhs)->delete("/master/facility-types/{$facility->id}")->assertForbidden();
    }

    public function test_tamu_dialihkan_ke_login_di_semua_modul(): void
    {
        foreach (['/dashboard', '/tickets', '/reports', '/master/buildings', '/master/rooms', '/profile'] as $url) {
            $this->get($url)->assertRedirect('/login');
        }
    }
}
