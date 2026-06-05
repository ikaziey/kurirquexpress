<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // 1. Create Default Admin User
        $admin = User::create([
            'nama' => 'Admin Sumenep',
            'email' => 'admin@kurirqu.com',
            'password' => bcrypt('password'),
            'role' => 'ADMIN_GUDANG',
            'aktif' => true,
        ]);

        // 2. Create Mock Customers
        $customerA = \App\Models\Customer::create([
            'nama' => 'Ahmad Fauzi',
            'no_wa' => '087811223344',
            'alamat' => 'Jl. Trunojoyo No. 45, RT 02 / RW 01, Kolor',
            'kecamatan' => 'Sumenep',
            'total_paket' => 1,
        ]);

        $customerB = \App\Models\Customer::create([
            'nama' => 'Siti Rahma',
            'no_wa' => '085299887766',
            'alamat' => 'Desa Marengan Daya, RT 05 / RW 02',
            'kecamatan' => 'Kalianget',
            'total_paket' => 1,
        ]);

        $customerC = \App\Models\Customer::create([
            'nama' => 'Budi Santoso',
            'no_wa' => '081234567890',
            'alamat' => 'Dusun Buddagan, Desa Gedungan',
            'kecamatan' => 'Batuan',
            'total_paket' => 1,
        ]);

        // 3. Create Mock Packages (Pakets) and WaLogs

        // Paket A: DITERIMA, waiting reply
        $paketA = \App\Models\Paket::create([
            'no_resi' => 'JP987654321ID',
            'ekspedisi' => 'JNT',
            'nilai_cod' => 150000,
            'status' => 'DITERIMA',
            'customer_id' => $customerA->id,
            'wa_status' => 'delivered',
            'tgl_diterima' => now()->subMinutes(15),
            'scan_metode' => 'kamera',
            'ongkir_lokal' => 5000,
        ]);

        // Outbound Notification for Paket A
        \App\Models\WaLog::create([
            'paket_id' => $paketA->id,
            'customer_id' => $customerA->id,
            'tipe' => 'notifikasi',
            'pesan' => "Halo Kak *{$customerA->nama}*,\n\nPaket Anda dengan nomor resi *{$paketA->no_resi}* ({$paketA->ekspedisi}) telah tiba di gudang *Kurirqu Express Sumenep*.\n\n💵 Nilai COD: Rp 150.000\n📍 Alamat: {$customerA->alamat}, Kec. {$customerA->kecamatan}\n\nSilakan balas chat ini dengan memilih angka:\n👉 *1* - Paket *DITERUSKAN* ke alamat Anda (dikirim oleh kurir lokal kami)\n👉 *2* - Paket *DIRETUR* (dikembalikan ke Seller/pengirim)\n\n_Mohon konfirmasi pilihan Anda segera. Terima kasih!_",
            'status' => 'delivered',
            'message_id' => 'FONNTE-A1B2C3D4',
            'waktu_kirim' => now()->subMinutes(15),
            'waktu_baca' => now()->subMinutes(14),
        ]);

        // Paket B: SIAP_KIRIM, customer chose 1 (forward)
        $paketB = \App\Models\Paket::create([
            'no_resi' => 'SPXID029384756',
            'ekspedisi' => 'SHOPEE_EXPRESS',
            'nilai_cod' => 0,
            'status' => 'SIAP_KIRIM',
            'customer_id' => $customerB->id,
            'wa_status' => 'replied',
            'tgl_diterima' => now()->subHours(1),
            'scan_metode' => 'usb_scanner',
            'ongkir_lokal' => 10000,
        ]);

        // Notification for Paket B
        \App\Models\WaLog::create([
            'paket_id' => $paketB->id,
            'customer_id' => $customerB->id,
            'tipe' => 'notifikasi',
            'pesan' => "Halo Kak *{$customerB->nama}*,\n\nPaket Anda dengan nomor resi *{$paketB->no_resi}* ({$paketB->ekspedisi}) telah tiba di gudang *Kurirqu Express Sumenep*.\n\n💵 Nilai COD: Rp 0\n📍 Alamat: {$customerB->alamat}, Kec. {$customerB->kecamatan}\n\nSilakan balas chat ini dengan memilih angka:\n👉 *1* - Paket *DITERUSKAN* ke alamat Anda\n👉 *2* - Paket *DIRETUR*\n\n_Mohon konfirmasi pilihan Anda segera. Terima kasih!_",
            'status' => 'delivered',
            'message_id' => 'FONNTE-E5F6G7H8',
            'waktu_kirim' => now()->subHours(1),
            'waktu_baca' => now()->subMinutes(58),
        ]);

        // Inbound Reply for Paket B ("1")
        \App\Models\WaLog::create([
            'paket_id' => $paketB->id,
            'customer_id' => $customerB->id,
            'tipe' => 'chatbot',
            'pesan' => '1',
            'status' => 'read',
            'respons' => '1',
            'waktu_kirim' => now()->subMinutes(55),
            'waktu_baca' => now()->subMinutes(55),
        ]);

        // Bot Confirmation for Paket B
        \App\Models\WaLog::create([
            'paket_id' => $paketB->id,
            'customer_id' => $customerB->id,
            'tipe' => 'chatbot',
            'pesan' => "✅ *Konfirmasi Diterima*\n\nTerima kasih Kak. Paket Anda dengan nomor resi *{$paketB->no_resi}* akan segera dimasukkan ke manifest pengiriman kurir lokal kami untuk dikirim ke alamat Anda.\n\n_Estimasi pengiriman 1-2 hari kerja._",
            'status' => 'delivered',
            'message_id' => 'FONNTE-CONFIRM-B',
            'waktu_kirim' => now()->subMinutes(55),
            'waktu_baca' => now()->subMinutes(54),
        ]);

        // Paket C: RETUR, customer chose 2 (return)
        $paketC = \App\Models\Paket::create([
            'no_resi' => 'NLID83748291',
            'ekspedisi' => 'NINJA_EXPRESS',
            'nilai_cod' => 45000,
            'status' => 'RETUR',
            'customer_id' => $customerC->id,
            'wa_status' => 'replied',
            'tgl_diterima' => now()->subHours(3),
            'scan_metode' => 'manual',
            'ongkir_lokal' => 10000,
        ]);

        // Notification for Paket C
        \App\Models\WaLog::create([
            'paket_id' => $paketC->id,
            'customer_id' => $customerC->id,
            'tipe' => 'notifikasi',
            'pesan' => "Halo Kak *{$customerC->nama}*,\n\nPaket Anda dengan nomor resi *{$paketC->no_resi}* ({$paketC->ekspedisi}) telah tiba di gudang *Kurirqu Express Sumenep*.\n\n💵 Nilai COD: Rp 45.000\n📍 Alamat: {$customerC->alamat}, Kec. {$customerC->kecamatan}\n\nSilakan balas chat ini dengan memilih angka:\n👉 *1* - Paket *DITERUSKAN*\n👉 *2* - Paket *DIRETUR*\n\n_Mohon konfirmasi pilihan Anda segera. Terima kasih!_",
            'status' => 'delivered',
            'message_id' => 'FONNTE-I9J0K1L2',
            'waktu_kirim' => now()->subHours(3),
            'waktu_baca' => now()->subHours(2)->subMinutes(55),
        ]);

        // Inbound Reply for Paket C ("2")
        \App\Models\WaLog::create([
            'paket_id' => $paketC->id,
            'customer_id' => $customerC->id,
            'tipe' => 'chatbot',
            'pesan' => '2',
            'status' => 'read',
            'respons' => '2',
            'waktu_kirim' => now()->subHours(2)->subMinutes(50),
            'waktu_baca' => now()->subHours(2)->subMinutes(50),
        ]);

        // Bot Confirmation for Paket C
        \App\Models\WaLog::create([
            'paket_id' => $paketC->id,
            'customer_id' => $customerC->id,
            'tipe' => 'chatbot',
            'pesan' => "↩️ *Konfirmasi Retur Diterima*\n\nBaik Kak, paket Anda dengan nomor resi *{$paketC->no_resi}* akan diproses untuk *DIRETUR* kembali ke ekspedisi asal / seller.\n\n_Label retur telah dicetak dan paket sedang menunggu pengambilan ekspedisi._",
            'status' => 'delivered',
            'message_id' => 'FONNTE-CONFIRM-C',
            'waktu_kirim' => now()->subHours(2)->subMinutes(50),
            'waktu_baca' => now()->subHours(2)->subMinutes(49),
        ]);

        // Create Retur record for Paket C
        \App\Models\Retur::create([
            'paket_id' => $paketC->id,
            'alasan' => 'Dibatalkan/diretur oleh customer via WhatsApp',
            'label_dicetak' => false,
            'tgl_retur' => now()->subHours(2)->subMinutes(50),
            'no_resi_retur' => 'RTN-' . $paketC->no_resi,
            'status' => 'MENUNGGU',
        ]);
    }
}
