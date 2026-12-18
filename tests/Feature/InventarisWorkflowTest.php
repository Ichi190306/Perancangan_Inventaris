<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\MutasiStok;
use App\Models\Permintaan;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InventarisWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private Unit $unitA;
    private Unit $unitB;
    private Kategori $kategori;
    private User $admin;
    private User $kabag;
    private User $stafA;
    private User $stafB;

    protected function setUp(): void
    {
        parent::setUp();

        $this->unitA = Unit::create(['kode_unit' => 'UNIT-A', 'nama_unit' => 'Unit A']);
        $this->unitB = Unit::create(['kode_unit' => 'UNIT-B', 'nama_unit' => 'Unit B']);
        $this->kategori = Kategori::create(['nama_kategori' => 'ATK']);

        $this->admin = User::factory()->create([
            'username' => 'admin_test',
            'role' => User::ROLE_ADMIN_GUDANG,
            'unit_id' => $this->unitA->id,
        ]);

        $this->kabag = User::factory()->create([
            'username' => 'kabag_test',
            'role' => User::ROLE_KEPALA_BAGIAN,
            'unit_id' => $this->unitA->id,
        ]);

        $this->stafA = User::factory()->create([
            'username' => 'staf_a',
            'role' => User::ROLE_STAF_UNIT,
            'unit_id' => $this->unitA->id,
        ]);

        $this->stafB = User::factory()->create([
            'username' => 'staf_b',
            'role' => User::ROLE_STAF_UNIT,
            'unit_id' => $this->unitB->id,
        ]);
    }

    public function test_login_with_username_and_role_restrictions(): void
    {
        $response = $this->post('/login', [
            'username' => 'staf_a',
            'password' => 'password',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($this->stafA);

        // Staf Unit cannot access Admin Gudang routes
        $this->get('/barangs')->assertForbidden();
        $this->get('/stok-masuk')->assertForbidden();
    }

    public function test_full_happy_path_stock_in_request_approve_and_handover(): void
    {
        $barang = Barang::create([
            'kategori_id' => $this->kategori->id,
            'kode_barang' => 'BRG-01',
            'nama_barang' => 'Kertas A4',
            'satuan' => 'Rim',
            'stok' => 0,
            'stok_minimum' => 5,
            'aktif' => true,
        ]);

        // Admin records stock-in (+20)
        $this->actingAs($this->admin)->post('/stok-masuk', [
            'barang_id' => $barang->id,
            'jumlah' => 20,
            'tanggal_mutasi' => now()->toDateString(),
            'keterangan' => 'Pembelian awal',
        ])->assertRedirect('/stok-masuk');

        $this->assertEquals(20, $barang->fresh()->stok);

        // Staf A creates request for 5 Rim
        $this->actingAs($this->stafA)->post('/permintaans', [
            'tanggal_permintaan' => now()->toDateString(),
            'items' => [
                ['barang_id' => $barang->id, 'jumlah' => 5],
            ],
        ])->assertRedirect();

        $permintaan = Permintaan::firstOrFail();
        $this->assertEquals(Permintaan::STATUS_PENDING, $permintaan->status);

        // Kepala Bagian approves -> stock MUST NOT decrease yet (Rule 2)
        $this->actingAs($this->kabag)->patch("/permintaans/{$permintaan->id}/approve")->assertRedirect();
        $this->assertEquals(Permintaan::STATUS_DISETUJUI, $permintaan->fresh()->status);
        $this->assertEquals(20, $barang->fresh()->stok);

        // Admin Gudang hands over -> stock decreases to 15 & mutasi keluar created (Rule 2)
        $this->actingAs($this->admin)->patch("/permintaans/{$permintaan->id}/handover")->assertRedirect();
        $this->assertEquals(Permintaan::STATUS_DISERAHKAN, $permintaan->fresh()->status);
        $this->assertEquals(15, $barang->fresh()->stok);

        $this->assertDatabaseHas('mutasi_stoks', [
            'barang_id' => $barang->id,
            'permintaan_id' => $permintaan->id,
            'jenis_mutasi' => MutasiStok::JENIS_KELUAR,
            'jumlah' => 5,
            'stok_sebelum' => 20,
            'stok_sesudah' => 15,
        ]);
    }

    public function test_rule_1_and_2_insufficient_stock_blocks_approval_and_handover(): void
    {
        $barang = Barang::create([
            'kategori_id' => $this->kategori->id,
            'kode_barang' => 'BRG-02',
            'nama_barang' => 'Pulpen',
            'satuan' => 'Box',
            'stok' => 3,
            'stok_minimum' => 2,
            'aktif' => true,
        ]);

        // Request 5 when stock is 3
        $this->actingAs($this->stafA)->post('/permintaans', [
            'tanggal_permintaan' => now()->toDateString(),
            'items' => [['barang_id' => $barang->id, 'jumlah' => 5]],
        ]);
        $permintaan = Permintaan::firstOrFail();

        // Approval blocked
        $this->actingAs($this->kabag)->patch("/permintaans/{$permintaan->id}/approve")
            ->assertSessionHas('error');
        $this->assertEquals(Permintaan::STATUS_PENDING, $permintaan->fresh()->status);

        // Now test Rule 2: two requests for 3 each when stock is 3
        $permintaanA = Permintaan::create([
            'kode_permintaan' => 'REQ-A',
            'unit_id' => $this->unitA->id,
            'user_id' => $this->stafA->id,
            'tanggal_permintaan' => now()->toDateString(),
            'status' => Permintaan::STATUS_PENDING,
        ]);
        $permintaanA->details()->create(['barang_id' => $barang->id, 'jumlah_permintaan' => 3]);

        $permintaanB = Permintaan::create([
            'kode_permintaan' => 'REQ-B',
            'unit_id' => $this->unitB->id,
            'user_id' => $this->stafB->id,
            'tanggal_permintaan' => now()->toDateString(),
            'status' => Permintaan::STATUS_PENDING,
        ]);
        $permintaanB->details()->create(['barang_id' => $barang->id, 'jumlah_permintaan' => 3]);

        // Both get approved while stock is still 3
        $this->actingAs($this->kabag)->patch("/permintaans/{$permintaanA->id}/approve");
        $this->actingAs($this->kabag)->patch("/permintaans/{$permintaanB->id}/approve");

        // Admin hands over A -> stock becomes 0
        $this->actingAs($this->admin)->patch("/permintaans/{$permintaanA->id}/handover");
        $this->assertEquals(0, $barang->fresh()->stok);

        // Admin tries to hand over B -> must fail & stock stays 0
        $this->actingAs($this->admin)->patch("/permintaans/{$permintaanB->id}/handover")
            ->assertSessionHas('error');
        $this->assertEquals(Permintaan::STATUS_DISETUJUI, $permintaanB->fresh()->status);
        $this->assertEquals(0, $barang->fresh()->stok);
    }

    public function test_rule_3_rejection_requires_reason(): void
    {
        $barang = Barang::create([
            'kategori_id' => $this->kategori->id,
            'kode_barang' => 'BRG-03',
            'nama_barang' => 'Stapler',
            'satuan' => 'Unit',
            'stok' => 10,
            'stok_minimum' => 2,
            'aktif' => true,
        ]);

        $permintaan = Permintaan::create([
            'kode_permintaan' => 'REQ-TOLAK',
            'unit_id' => $this->unitA->id,
            'user_id' => $this->stafA->id,
            'tanggal_permintaan' => now()->toDateString(),
            'status' => Permintaan::STATUS_PENDING,
        ]);
        $permintaan->details()->create(['barang_id' => $barang->id, 'jumlah_permintaan' => 2]);

        // Empty reason -> validation error
        $this->actingAs($this->kabag)->patch("/permintaans/{$permintaan->id}/reject", [
            'alasan_tolak' => '',
        ])->assertSessionHasErrors('alasan_tolak');

        $this->assertEquals(Permintaan::STATUS_PENDING, $permintaan->fresh()->status);

        // Valid reason -> rejected
        $this->actingAs($this->kabag)->patch("/permintaans/{$permintaan->id}/reject", [
            'alasan_tolak' => 'Anggaran bulan ini belum tersedia',
        ])->assertRedirect();

        $this->assertEquals(Permintaan::STATUS_DITOLAK, $permintaan->fresh()->status);
        $this->assertEquals('Anggaran bulan ini belum tersedia', $permintaan->fresh()->alasan_tolak);
    }

    public function test_rule_4_and_5_unit_isolation_and_cancel_lock(): void
    {
        $barang = Barang::create([
            'kategori_id' => $this->kategori->id,
            'kode_barang' => 'BRG-04',
            'nama_barang' => 'Map',
            'satuan' => 'Pcs',
            'stok' => 10,
            'stok_minimum' => 2,
            'aktif' => true,
        ]);

        $permintaanA = Permintaan::create([
            'kode_permintaan' => 'REQ-UNITA',
            'unit_id' => $this->unitA->id,
            'user_id' => $this->stafA->id,
            'tanggal_permintaan' => now()->toDateString(),
            'status' => Permintaan::STATUS_PENDING,
        ]);
        $permintaanA->details()->create(['barang_id' => $barang->id, 'jumlah_permintaan' => 2]);

        // Staf B cannot view or cancel Unit A's request (Rule 5)
        $this->actingAs($this->stafB)->get("/permintaans/{$permintaanA->id}")->assertForbidden();
        $this->actingAs($this->stafB)->patch("/permintaans/{$permintaanA->id}/cancel")->assertForbidden();

        // Approve request -> Staf A cannot cancel anymore (Rule 4)
        $this->actingAs($this->kabag)->patch("/permintaans/{$permintaanA->id}/approve");
        $this->actingAs($this->stafA)->patch("/permintaans/{$permintaanA->id}/cancel")
            ->assertSessionHas('error');
        $this->assertEquals(Permintaan::STATUS_DISETUJUI, $permintaanA->fresh()->status);
    }

    public function test_rule_6_and_8_and_9_validation_nonaktif_and_sequential_status(): void
    {
        $barang = Barang::create([
            'kategori_id' => $this->kategori->id,
            'kode_barang' => 'BRG-05',
            'nama_barang' => 'Tinta',
            'satuan' => 'Botol',
            'stok' => 10,
            'stok_minimum' => 2,
            'aktif' => true,
        ]);

        // Rule 6: duplicate item and jumlah <= 0 rejected
        $this->actingAs($this->stafA)->post('/permintaans', [
            'tanggal_permintaan' => now()->toDateString(),
            'items' => [
                ['barang_id' => $barang->id, 'jumlah' => 2],
                ['barang_id' => $barang->id, 'jumlah' => 3],
            ],
        ])->assertSessionHasErrors('items.1.barang_id');

        $this->actingAs($this->stafA)->post('/permintaans', [
            'tanggal_permintaan' => now()->toDateString(),
            'items' => [
                ['barang_id' => $barang->id, 'jumlah' => 0],
            ],
        ])->assertSessionHasErrors('items.0.jumlah');

        // Rule 8: Barang with mutasi is deactivated instead of deleted
        $this->actingAs($this->admin)->post('/stok-masuk', [
            'barang_id' => $barang->id,
            'jumlah' => 5,
            'tanggal_mutasi' => now()->toDateString(),
        ]);
        $this->actingAs($this->admin)->delete("/barangs/{$barang->id}")->assertRedirect('/barangs');
        $this->assertDatabaseHas('barangs', ['id' => $barang->id, 'aktif' => false]);

        // Inactive barang cannot be requested
        $this->actingAs($this->stafA)->post('/permintaans', [
            'tanggal_permintaan' => now()->toDateString(),
            'items' => [
                ['barang_id' => $barang->id, 'jumlah' => 1],
            ],
        ])->assertSessionHasErrors('items.0.barang_id');

        // Rule 9: Cannot jump from pending directly to diserahkan
        $permintaan = Permintaan::create([
            'kode_permintaan' => 'REQ-SEQ',
            'unit_id' => $this->unitA->id,
            'user_id' => $this->stafA->id,
            'tanggal_permintaan' => now()->toDateString(),
            'status' => Permintaan::STATUS_PENDING,
        ]);
        $this->actingAs($this->admin)->patch("/permintaans/{$permintaan->id}/handover")
            ->assertSessionHas('error');
        $this->assertEquals(Permintaan::STATUS_PENDING, $permintaan->fresh()->status);
    }

    public function test_rule_7_low_stock_warning_on_admin_dashboard(): void
    {
        Barang::create([
            'kategori_id' => $this->kategori->id,
            'kode_barang' => 'BRG-LOW',
            'nama_barang' => 'Toner Printer Langka',
            'satuan' => 'Unit',
            'stok' => 2,
            'stok_minimum' => 5,
            'aktif' => true,
        ]);

        $this->actingAs($this->admin)->get('/dashboard')
            ->assertOk()
            ->assertSee('Peringatan Stok Minimum')
            ->assertSee('Toner Printer Langka');
    }
}
