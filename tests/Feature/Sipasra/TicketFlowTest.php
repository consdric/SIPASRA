<?php

namespace Tests\Feature\Sipasra;

use App\Models\Ticket;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class TicketFlowTest extends SipasraTestCase
{
    public function test_mahasiswa_dapat_membuat_tiket_dengan_foto(): void
    {
        Storage::fake('public');
        $mhs = $this->userWithRole('Mahasiswa');

        $payload = $this->validTicketPayload() + [
            'attachments' => [UploadedFile::fake()->image('bukti.jpg')],
        ];

        $this->actingAs($mhs)->post('/tickets', $payload)->assertSessionHasNoErrors();

        $ticket = Ticket::firstOrFail();
        $this->assertSame(Ticket::STATUS_PENDING, $ticket->status);
        $this->assertSame($mhs->id, $ticket->user_id);
        $this->assertMatchesRegularExpression('/^SIPASRA-\d{4}-000001$/', $ticket->ticket_number);
        $this->assertCount(1, $ticket->attachments);
        $this->assertCount(1, $ticket->statusHistories);
    }

    public function test_nomor_tiket_bertambah_berurutan(): void
    {
        $mhs = $this->userWithRole('Mahasiswa');
        $this->actingAs($mhs)->post('/tickets', $this->validTicketPayload());
        $this->actingAs($mhs)->post('/tickets', $this->validTicketPayload());

        $this->assertSame(
            ['000001', '000002'],
            Ticket::orderBy('id')->get()->map(fn ($t) => substr($t->ticket_number, -6))->all()
        );
    }

    public function test_validasi_tiket_gagal_jika_data_tidak_lengkap(): void
    {
        $mhs = $this->userWithRole('Mahasiswa');

        $this->actingAs($mhs)->post('/tickets', ['description' => 'pendek'])
            ->assertSessionHasErrors(['building_id', 'room_id', 'facility_type_id', 'description']);
        $this->assertSame(0, Ticket::count());
    }

    public function test_upload_selain_gambar_ditolak(): void
    {
        $mhs = $this->userWithRole('Mahasiswa');
        $payload = $this->validTicketPayload() + [
            'attachments' => [UploadedFile::fake()->create('virus.pdf', 100, 'application/pdf')],
        ];

        $this->actingAs($mhs)->post('/tickets', $payload)->assertSessionHasErrors('attachments.0');
    }

    public function test_alur_lengkap_verifikasi_penugasan_dan_penyelesaian(): void
    {
        $ticket = $this->makeTicket();
        $helpdesk = $this->userWithRole('Helpdesk');
        $teknisi = $this->userWithRole('Teknisi');

        $this->actingAs($helpdesk)
            ->post("/tickets/{$ticket->id}/verify", ['priority' => 'Mendesak'])
            ->assertSessionHasNoErrors();
        $this->assertSame('Mendesak', $ticket->fresh()->priority);

        $this->actingAs($helpdesk)
            ->post("/tickets/{$ticket->id}/assign", ['technician_id' => $teknisi->id, 'notes' => 'Segera'])
            ->assertSessionHasNoErrors();
        $this->assertSame(Ticket::STATUS_PROCESSING, $ticket->fresh()->status);
        $this->assertDatabaseHas('ticket_assignments', ['ticket_id' => $ticket->id, 'technician_id' => $teknisi->id]);

        $this->actingAs($teknisi)
            ->post("/tickets/{$ticket->id}/work-logs", ['notes' => 'AC sudah diservis', 'status' => Ticket::STATUS_COMPLETED])
            ->assertSessionHasNoErrors();

        $ticket->refresh();
        $this->assertSame(Ticket::STATUS_COMPLETED, $ticket->status);
        $this->assertNotNull($ticket->resolved_at);
        $this->assertDatabaseHas('work_logs', ['ticket_id' => $ticket->id, 'technician_id' => $teknisi->id]);
    }

    public function test_penolakan_tiket_wajib_alasan(): void
    {
        $ticket = $this->makeTicket();
        $helpdesk = $this->userWithRole('Helpdesk');

        $this->actingAs($helpdesk)
            ->post("/tickets/{$ticket->id}/status", ['status' => Ticket::STATUS_REJECTED])
            ->assertSessionHasErrors('rejected_reason');

        $this->actingAs($helpdesk)
            ->post("/tickets/{$ticket->id}/status", ['status' => Ticket::STATUS_REJECTED, 'rejected_reason' => 'Laporan ganda'])
            ->assertSessionHasNoErrors();

        $this->assertSame('Laporan ganda', $ticket->fresh()->rejected_reason);
    }

    public function test_status_tidak_valid_ditolak(): void
    {
        $ticket = $this->makeTicket();

        $this->actingAs($this->userWithRole('Helpdesk'))
            ->post("/tickets/{$ticket->id}/status", ['status' => 'Terbang'])
            ->assertSessionHasErrors('status');
    }

    public function test_filter_dan_pencarian_daftar_tiket(): void
    {
        $a = $this->makeTicket();
        $b = $this->makeTicket(null, Ticket::STATUS_COMPLETED);

        $helpdesk = $this->userWithRole('Helpdesk');

        $this->actingAs($helpdesk)->get('/tickets?status=' . urlencode(Ticket::STATUS_COMPLETED))
            ->assertOk()->assertSee($b->ticket_number)->assertDontSee($a->ticket_number);

        $this->actingAs($helpdesk)->get('/tickets?search=' . $a->ticket_number)
            ->assertOk()->assertSee($a->ticket_number)->assertDontSee($b->ticket_number);
    }
}
