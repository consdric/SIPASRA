<?php

namespace Tests\Feature\Sipasra;

use App\Models\Building;
use App\Models\Ticket;

class MasterAndReportTest extends SipasraTestCase
{
    public function test_helpdesk_crud_gedung(): void
    {
        $helpdesk = $this->userWithRole('Helpdesk');

        $this->actingAs($helpdesk)->post('/master/buildings', ['code' => 'GD-Z', 'name' => 'Gedung Z'])
            ->assertSessionHasNoErrors();
        $gedung = Building::where('code', 'GD-Z')->firstOrFail();

        $this->actingAs($helpdesk)->put("/master/buildings/{$gedung->id}", ['code' => 'GD-Z', 'name' => 'Gedung Zeta'])
            ->assertSessionHasNoErrors();
        $this->assertSame('Gedung Zeta', $gedung->fresh()->name);

        $this->actingAs($helpdesk)->delete("/master/buildings/{$gedung->id}");
        $this->assertSoftDeleted($gedung);
    }

    public function test_kode_gedung_harus_unik(): void
    {
        $this->actingAs($this->userWithRole('Helpdesk'))
            ->post('/master/buildings', ['code' => 'GD-A', 'name' => 'Duplikat'])
            ->assertSessionHasErrors('code');
    }

    public function test_gedung_yang_punya_ruangan_tidak_bisa_dihapus(): void
    {
        $gedung = Building::where('code', 'GD-A')->firstOrFail();

        $this->actingAs($this->userWithRole('Helpdesk'))
            ->delete("/master/buildings/{$gedung->id}")->assertSessionHas('error');
        $this->assertDatabaseHas('buildings', ['id' => $gedung->id]);
    }

    public function test_dropdown_ruangan_berdasarkan_gedung(): void
    {
        $gedung = Building::where('code', 'GD-A')->firstOrFail();

        $this->actingAs($this->userWithRole('Mahasiswa'))
            ->getJson("/api/buildings/{$gedung->id}/rooms")
            ->assertOk()->assertJsonFragment(['name' => 'Ruang A101']);
    }

    public function test_laporan_hanya_untuk_helpdesk_dan_manajemen(): void
    {
        $this->actingAs($this->userWithRole('Mahasiswa'))->get('/reports')->assertForbidden();
        $this->actingAs($this->userWithRole('Teknisi'))->get('/reports')->assertForbidden();
        $this->actingAs($this->userWithRole('Helpdesk'))->get('/reports')->assertOk();
        $this->actingAs($this->userWithRole('Manajemen'))->get('/reports')->assertOk();
    }

    public function test_export_excel_menghasilkan_file_xlsx(): void
    {
        $this->makeTicket();

        $response = $this->actingAs($this->userWithRole('Manajemen'))->get('/reports/export/excel');

        $response->assertOk();
        $this->assertStringContainsString('spreadsheetml', $response->headers->get('content-type'));
    }

    public function test_export_excel_ditolak_untuk_mahasiswa(): void
    {
        $this->actingAs($this->userWithRole('Mahasiswa'))->get('/reports/export/excel')->assertForbidden();
    }

    public function test_dashboard_dapat_dibuka_semua_peran(): void
    {
        foreach (['Mahasiswa', 'Helpdesk', 'Teknisi', 'Manajemen', 'Administrator'] as $role) {
            $this->actingAs($this->userWithRole($role))->get('/dashboard')->assertOk();
        }
    }

    public function test_ubah_profil_dan_password(): void
    {
        $user = $this->userWithRole('Mahasiswa');

        $this->actingAs($user)->put('/profile/password', [
            'current_password'      => 'password',
            'password'              => 'PasswordBaru123!',
            'password_confirmation' => 'PasswordBaru123!',
        ])->assertSessionHasNoErrors();

        $this->assertTrue(\Hash::check('PasswordBaru123!', $user->fresh()->password));
    }

    public function test_ubah_password_gagal_jika_password_lama_salah(): void
    {
        $this->actingAs($this->userWithRole('Mahasiswa'))->put('/profile/password', [
            'current_password'      => 'salah',
            'password'              => 'PasswordBaru123!',
            'password_confirmation' => 'PasswordBaru123!',
        ])->assertSessionHasErrors();
    }
}
