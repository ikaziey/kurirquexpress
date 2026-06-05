<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Paket;
use App\Models\User;
use App\Models\Retur;
use App\Models\WaLog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LogisticsTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        // Seed default admin user
        $this->admin = User::create([
            'nama' => 'Admin Sumenep',
            'email' => 'admin@kurirqu.com',
            'password' => bcrypt('password'),
            'role' => 'ADMIN_GUDANG',
            'aktif' => true,
        ]);
    }

    public function test_guest_is_redirected_to_login()
    {
        $response = $this->get('/dashboard');
        $response->assertRedirect('/login');
    }

    public function test_admin_can_login()
    {
        $response = $this->post('/login', [
            'email' => 'admin@kurirqu.com',
            'password' => 'password',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($this->admin);
    }

    public function test_admin_can_register_packet_manually()
    {
        $this->actingAs($this->admin);

        $response = $this->post('/pakets', [
            'scan_metode' => 'manual',
            'no_resi' => 'TESTRESI123',
            'ekspedisi' => 'JNE',
            'nilai_cod' => 50000,
            'customer_nama' => 'Budi Test',
            'customer_wa' => '089911223344',
            'customer_kecamatan' => 'Kalianget',
            'customer_alamat' => 'Jl. Kalianget Raya No. 12',
        ]);

        $response->assertRedirect('/dashboard');
        
        // Assert customer was created
        $this->assertDatabaseHas('customers', [
            'no_wa' => '089911223344',
            'nama' => 'Budi Test',
        ]);

        // Assert paket was created with computed local ongkir (Kalianget = Rp 10.000)
        $this->assertDatabaseHas('pakets', [
            'no_resi' => 'TESTRESI123',
            'ongkir_lokal' => 10000,
            'status' => 'DITERIMA',
        ]);

        // Assert WA log was created for primary notification
        $this->assertDatabaseHas('wa_logs', [
            'tipe' => 'notifikasi',
            'status' => 'delivered',
        ]);
    }

    public function test_webhook_customer_replies_forward_choice()
    {
        $customer = Customer::create([
            'nama' => 'Rahma Test',
            'no_wa' => '087811223344',
            'alamat' => 'Jl. Trunojoyo No. 10',
            'kecamatan' => 'Sumenep',
        ]);

        $paket = Paket::create([
            'no_resi' => 'RESIFORWARD123',
            'ekspedisi' => 'JNT',
            'status' => 'DITERIMA',
            'customer_id' => $customer->id,
            'wa_status' => 'delivered',
        ]);

        // Simulate customer replying "1" to webhook
        $response = $this->post('/simulator/webhook', [
            'sender' => '087811223344',
            'message' => '1',
        ]);

        $response->assertOk();
        $response->assertJsonFragment(['status' => true]);

        // Assert paket status updated to SIAP_KIRIM and wa_status updated to replied
        $this->assertEquals('SIAP_KIRIM', $paket->fresh()->status);
        $this->assertEquals('replied', $paket->fresh()->wa_status);

        // Assert inbound and chatbot reply wa_logs were written
        $this->assertDatabaseHas('wa_logs', [
            'paket_id' => $paket->id,
            'tipe' => 'chatbot',
            'pesan' => '1',
            'respons' => '1',
        ]);

        $this->assertDatabaseHas('wa_logs', [
            'paket_id' => $paket->id,
            'tipe' => 'chatbot',
            'status' => 'delivered',
        ]);
    }

    public function test_webhook_customer_replies_return_choice()
    {
        $customer = Customer::create([
            'nama' => 'Zainal Test',
            'no_wa' => '081234567800',
            'alamat' => 'Jl. Gapura No. 10',
            'kecamatan' => 'Gapura',
        ]);

        $paket = Paket::create([
            'no_resi' => 'RESIRETURN123',
            'ekspedisi' => 'SICEPAT',
            'status' => 'DITERIMA',
            'customer_id' => $customer->id,
            'wa_status' => 'delivered',
        ]);

        // Simulate customer replying "2" to webhook
        $response = $this->post('/simulator/webhook', [
            'sender' => '081234567800',
            'message' => '2',
        ]);

        $response->assertOk();

        // Assert paket status updated to RETUR
        $this->assertEquals('RETUR', $paket->fresh()->status);

        // Assert returs record was created
        $this->assertDatabaseHas('returs', [
            'paket_id' => $paket->id,
            'status' => 'MENUNGGU',
            'no_resi_retur' => 'RTN-RESIRETURN123',
        ]);
    }
}
