<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\MutasiStok;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $unitIt = Unit::firstOrCreate(
            ['kode_unit' => 'UNIT-IT'],
            ['nama_unit' => 'Unit Teknologi Informasi']
        );

        $unitKeuangan = Unit::firstOrCreate(
            ['kode_unit' => 'UNIT-KEU'],
            ['nama_unit' => 'Unit Keuangan']
        );

        $unitUmum = Unit::firstOrCreate(
            ['kode_unit' => 'UNIT-UMM'],
            ['nama_unit' => 'Unit Umum & Operasional']
        );

        $admin = User::firstOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Adrian (Admin Gudang)',
                'email' => 'admin@inventaris.test',
                'password' => Hash::make('password'),
                'role' => User::ROLE_ADMIN_GUDANG,
                'unit_id' => $unitUmum->id,
            ]
        );

        User::firstOrCreate(
            ['username' => 'kabag'],
            [
                'name' => 'Aylmer Keane (Kepala Bagian)',
                'email' => 'kabag@inventaris.test',
                'password' => Hash::make('password'),
                'role' => User::ROLE_KEPALA_BAGIAN,
                'unit_id' => $unitUmum->id,
            ]
        );

        User::firstOrCreate(
            ['username' => 'staf_it'],
            [
                'name' => 'M. Ichlasul Amal (Staf IT)',
                'email' => 'staf.it@inventaris.test',
                'password' => Hash::make('password'),
                'role' => User::ROLE_STAF_UNIT,
                'unit_id' => $unitIt->id,
            ]
        );

        User::firstOrCreate(
            ['username' => 'staf_keu'],
            [
                'name' => 'Staf Unit Keuangan',
                'email' => 'staf.keu@inventaris.test',
                'password' => Hash::make('password'),
                'role' => User::ROLE_STAF_UNIT,
                'unit_id' => $unitKeuangan->id,
            ]
        );

        $katAtk = Kategori::firstOrCreate(['nama_kategori' => 'ATK']);
        $katElektronik = Kategori::firstOrCreate(['nama_kategori' => 'Elektronik']);
        $katKebersihan = Kategori::firstOrCreate(['nama_kategori' => 'Perlengkapan Kebersihan']);

        $barangs = [
            [
                'kode_barang' => 'BRG-001',
                'nama_barang' => 'Kertas A4 80gsm',
                'kategori_id' => $katAtk->id,
                'satuan' => 'Rim',
                'stok' => 50,
                'stok_minimum' => 10,
                'aktif' => true,
            ],
            [
                'kode_barang' => 'BRG-002',
                'nama_barang' => 'Pulpen Hitam Standard',
                'kategori_id' => $katAtk->id,
                'satuan' => 'Box',
                'stok' => 25,
                'stok_minimum' => 5,
                'aktif' => true,
            ],
            [
                'kode_barang' => 'BRG-003',
                'nama_barang' => 'Mouse Wireless Logitech',
                'kategori_id' => $katElektronik->id,
                'satuan' => 'Unit',
                'stok' => 8,
                'stok_minimum' => 3,
                'aktif' => true,
            ],
            [
                'kode_barang' => 'BRG-004',
                'nama_barang' => 'Tinta Printer Epson Black',
                'kategori_id' => $katElektronik->id,
                'satuan' => 'Botol',
                'stok' => 3,
                'stok_minimum' => 5, // sengaja di bawah minimum untuk demo peringatan
                'aktif' => true,
            ],
            [
                'kode_barang' => 'BRG-005',
                'nama_barang' => 'Cairan Pembersih Lantai',
                'kategori_id' => $katKebersihan->id,
                'satuan' => 'Galon',
                'stok' => 12,
                'stok_minimum' => 4,
                'aktif' => true,
            ],
        ];

        foreach ($barangs as $item) {
            $barang = Barang::firstOrCreate(
                ['kode_barang' => $item['kode_barang']],
                $item
            );

            if ($barang->wasRecentlyCreated && $barang->stok > 0) {
                MutasiStok::create([
                    'barang_id' => $barang->id,
                    'user_id' => $admin->id,
                    'permintaan_id' => null,
                    'jenis_mutasi' => MutasiStok::JENIS_MASUK,
                    'jumlah' => $barang->stok,
                    'stok_sebelum' => 0,
                    'stok_sesudah' => $barang->stok,
                    'tanggal_mutasi' => now()->toDateString(),
                    'keterangan' => 'Stok awal gudang',
                ]);
            }
        }
    }
}
