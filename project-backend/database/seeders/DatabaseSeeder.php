<?php

namespace Database\Seeders;

use App\Models\Bantuan;
use App\Models\Customer;
use App\Models\Role;
use App\Models\Ticketing;
use App\Models\Umkm;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Roles
        $adminRole    = Role::create(['id' => '1', 'name' => 'admin']);
        $surveyRole   = Role::create(['id' => '2', 'name' => 'survey']);
        $customerRole = Role::create(['id' => '3', 'name' => 'customer']);

        // Admin user
        $admin = User::create([
            'role_id'  => $adminRole->id,
            'name'     => 'Admin Pusat',
            'email'    => 'admin@umkm.id',
            'password' => bcrypt('password'),
            'phone'    => '081234567890',
        ]);

        // Survey user
        $surveyor = User::create([
            'role_id'  => $surveyRole->id,
            'name'     => 'Surveyor Lapangan',
            'email'    => 'surveyor@umkm.id',
            'password' => bcrypt('password'),
            'phone'    => '081234567891',
        ]);

        // Customers
        $customer1 = Customer::create([
            'role_id'           => $customerRole->id,
            'name'              => 'Budi Santoso',
            'email'             => 'budi@gmail.com',
            'password'          => bcrypt('password'),
            'phone'             => '081111111111',
            'nik'               => '3401010101010001',
            'alamat'            => 'Jl. Malioboro No. 1, Yogyakarta',
            'tgl_lahir'         => '1990-01-01',
            'foto_ktp'          => 'customers/budi-ktp.jpg',
            'foto_rumah'        => 'customers/budi-rumah.jpg',
            'foto_selfie'       => 'customers/budi-selfie.jpg',
            'status_verifikasi' => 'verified',
        ]);

        $customer2 = Customer::create([
            'role_id'           => $customerRole->id,
            'name'              => 'Sari Dewi',
            'email'             => 'sari@gmail.com',
            'password'          => bcrypt('password'),
            'phone'             => '082222222222',
            'nik'               => '3401010101010002',
            'alamat'            => 'Jl. Kaliurang No. 5, Sleman',
            'tgl_lahir'         => '1995-05-15',
            'foto_ktp'          => 'customers/sari-ktp.jpg',
            'foto_rumah'        => 'customers/sari-rumah.jpg',
            'foto_selfie'       => 'customers/sari-selfie.jpg',
            'status_verifikasi' => 'pending',
        ]);

        // UMKM
        $umkm1 = Umkm::create([
            'customer_id'      => $customer1->id,
            'nama_usaha'       => 'Warung Budi',
            'jenis_usaha'      => 'Kuliner',
            'sektor_usaha'     => 'Makanan & Minuman',
            'alamat_usaha'     => 'Jl. Malioboro No. 1, Yogyakarta',
            'omzet_perbulan'   => 5000000,
            'foto_usaha'       => 'umkm/budi-usaha.jpg',
            'foto_ijin_usaha'  => 'umkm/budi-ijin.jpg',
            'foto_dalam_usaha' => 'umkm/budi-dalam.jpg',
        ]);

        $umkm2 = Umkm::create([
            'customer_id'      => $customer2->id,
            'nama_usaha'       => 'Toko Sari',
            'jenis_usaha'      => 'Retail',
            'sektor_usaha'     => 'Perdagangan',
            'alamat_usaha'     => 'Jl. Kaliurang No. 5, Sleman',
            'omzet_perbulan'   => 8000000,
            'foto_usaha'       => 'umkm/sari-usaha.jpg',
            'foto_ijin_usaha'  => 'umkm/sari-ijin.jpg',
            'foto_dalam_usaha' => 'umkm/sari-dalam.jpg',
        ]);

        // Bantuan
        $bantuan1 = Bantuan::create([
            'nama_bantuan' => 'Pembiayaan Modal Kerja',
            'deskripsi'    => 'Program pembiayaan untuk kebutuhan modal kerja UMKM.',
            'max_pinjaman' => 50000000,
            'min_pinjaman' => 1000000,
            'bunga_persen' => 1.5,
            'max_tenor'    => 24,
            'syarat'       => 'KTP, SIUP/NIB, Foto Usaha',
            'status'       => 'active',
        ]);

        $bantuan2 = Bantuan::create([
            'nama_bantuan' => 'Pembiayaan Investasi',
            'deskripsi'    => 'Program pembiayaan untuk pengembangan/investasi usaha UMKM.',
            'max_pinjaman' => 100000000,
            'min_pinjaman' => 5000000,
            'bunga_persen' => 1.2,
            'max_tenor'    => 36,
            'syarat'       => 'KTP, SIUP/NIB, Foto Usaha, Rencana Bisnis',
            'status'       => 'active',
        ]);

        // Ticketing
        Ticketing::create([
            'umkm_id'          => $umkm1->id,
            'bantuan_id'       => $bantuan1->id,
            'surveyor_id'      => $surveyor->id,
            'nominal_diajukan' => 15000000,
            'tenor_bulan'      => 12,
            'cicilan_perbulan' => 1362091,
            'total_bayar'      => 16345092,
            'status'           => 'approved',
            'kondisi_usaha'    => 'Usaha berjalan baik, omzet stabil',
            'omzet_aktual'     => 5200000,
            'aset_usaha'       => 30000000,
            'rekomendasi'      => 'layak',
            'catatan_survey'   => 'Usaha kuliner aktif, pelanggan tetap ada',
            'foto_survey_ktp'  => 'survey/budi-ktp.jpg',
            'foto_survey_rumah'=> 'survey/budi-rumah.jpg',
            'foto_survey_usaha'=> 'survey/budi-usaha.jpg',
            'tgl_survey'       => '2026-03-01',
            'tgl_approval'     => '2026-03-05',
        ]);

        Ticketing::create([
            'umkm_id'           => $umkm2->id,
            'bantuan_id'        => $bantuan2->id,
            'surveyor_id'       => $surveyor->id,
            'nominal_diajukan'  => 24000000,
            'tenor_bulan'       => 24,
            'cicilan_perbulan'  => 1131285,
            'total_bayar'       => 27150840,
            'status'            => 'survey',
            'foto_survey_ktp'   => 'survey/sari-ktp.jpg',
            'foto_survey_rumah' => 'survey/sari-rumah.jpg',
            'foto_survey_usaha' => 'survey/sari-usaha.jpg',
        ]);
    }
}
