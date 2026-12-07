<?php

namespace Tests\Feature;

use App\Models\InventoryCategory;
use App\Models\InventoryItem;
use App\Models\Rayon;
use App\Models\User;
use App\Models\WasteCategory;
use App\Models\WasteTransaction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class SirkulaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_login_and_role_dashboards_render_properly(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Masuk ke Sirkula.')
            ->assertSee('nama@smkwikrama.sch.id')
            ->assertDontSee('Masuk sebagai admin')
            ->assertDontSee('Akun siswa')
            ->assertDontSee('Akun pembimbing');

        $admin = User::where('email', 'rina.apriani@smkwikrama.sch.id')->firstOrFail();
        $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));
        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Ringkasan hari ini')
            ->assertDontSee('Data contoh');
        $this->post('/logout');

        $pembimbing = User::where('role', 'pembimbing')->firstOrFail();
        $this->post('/login', [
            'email' => $pembimbing->email,
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));
        $this->get(route('dashboard'))->assertOk()->assertSee('Dashboard pembimbing');
        $this->post('/logout');

        $siswa = User::where('email', 'naya.putri@smkwikrama.sch.id')->firstOrFail();
        $this->post('/login', [
            'email' => $siswa->email,
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));
        $this->get(route('dashboard'))->assertOk()->assertSee('Dashboard siswa');
    }

    public function test_public_register_forces_siswa_role_and_requires_rayon_and_min_password(): void
    {
        $rayon = Rayon::where('name', 'Ciawi 2')->firstOrFail();

        $this->get('/register')
            ->assertOk()
            ->assertSee('Daftar akun siswa.')
            ->assertSee('nama@smkwikrama.sch.id')
            ->assertDontSee('name="role"', false);

        // Missing rayon_id is rejected cleanly without 500
        $this->post('/register', [
            'name' => 'Tanpa Rayon',
            'email' => 'tanpa.rayon@smkwikrama.sch.id',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertSessionHasErrors('rayon_id');

        // Password under 8 chars is rejected
        $this->post('/register', [
            'name' => 'Sandi Pendek',
            'email' => 'sandi.pendek@smkwikrama.sch.id',
            'rayon_id' => $rayon->id,
            'password' => '1234567',
            'password_confirmation' => '1234567',
        ])->assertSessionHasErrors('password');

        // Even if payload spoofs role=admin, public register forces role=siswa
        $this->post('/register', [
            'name' => 'Bima Sakti',
            'email' => 'bima.sakti@smkwikrama.sch.id',
            'role' => 'admin',
            'nis' => '12209099',
            'rayon_id' => $rayon->id,
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas(User::class, [
            'email' => 'bima.sakti@smkwikrama.sch.id',
            'role' => 'siswa',
            'rayon_id' => $rayon->id,
        ]);

        $this->get(route('dashboard'))->assertOk()->assertSee('Dashboard siswa');
    }

    public function test_login_is_rate_limited_after_five_failed_attempts(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'email' => 'rina.apriani@smkwikrama.sch.id',
                'password' => 'wrong-pass',
            ])->assertSessionHasErrors('email');
        }

        $this->post('/login', [
            'email' => 'rina.apriani@smkwikrama.sch.id',
            'password' => 'password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_admin_cannot_change_own_role_or_remove_last_admin(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $rayon = Rayon::firstOrFail();

        $this->actingAs($admin)->put(route('users.update', $admin), [
            'name' => $admin->name,
            'email' => $admin->email,
            'role' => 'siswa',
            'rayon_id' => $rayon->id,
        ])->assertSessionHasErrors('role');

        $admin->refresh();
        $this->assertSame('admin', $admin->role);

        $secondAdmin = User::create([
            'name' => 'Admin Kedua',
            'email' => 'admin.kedua@smkwikrama.sch.id',
            'password' => 'password',
            'role' => 'admin',
            'total_points' => 0,
        ]);

        // Second admin can demote first admin while second admin still exists
        $this->actingAs($secondAdmin)->put(route('users.update', $admin), [
            'name' => $admin->name,
            'email' => $admin->email,
            'role' => 'pembimbing',
        ])->assertRedirect(route('users.show', $admin));

        // Now secondAdmin is the last admin and cannot demote self
        $this->actingAs($secondAdmin)->put(route('users.update', $secondAdmin), [
            'name' => $secondAdmin->name,
            'email' => $secondAdmin->email,
            'role' => 'siswa',
            'rayon_id' => $rayon->id,
        ])->assertSessionHasErrors('role');
    }

    public function test_admin_pages_all_render_and_role_access_is_enforced(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $petugas = User::where('role', 'petugas')->firstOrFail();
        $pembimbing = User::where('role', 'pembimbing')->firstOrFail();
        $siswa = User::where('role', 'siswa')->firstOrFail();
        $rayon = Rayon::firstOrFail();
        $item = InventoryItem::firstOrFail();

        $this->actingAs($admin)->get(route('waste-transactions.index'))->assertOk()->assertSee('Transaksi sampah');
        $this->actingAs($admin)->get(route('waste-transactions.create'))->assertOk()->assertSee('Catat setoran sampah');
        $this->actingAs($admin)->get(route('inventory-items.index'))->assertOk()->assertSee('Inventaris barang');
        $this->actingAs($admin)->get(route('inventory-mutations.index'))->assertOk()->assertSee('Riwayat inventaris');
        $this->actingAs($admin)->get(route('inventory-mutations.create'))->assertOk()->assertSee('Catat mutasi barang');
        $this->actingAs($admin)->get(route('users.index'))
            ->assertOk()
            ->assertSee('Data pengguna')
            ->assertDontSee('Lihat siswa Ciawi 2')
            ->assertSee('Semua rayon');
        $this->actingAs($admin)->get(route('users.create'))->assertOk()->assertSee('nama@smkwikrama.sch.id');
        $this->actingAs($admin)->get(route('rayons.index'))->assertOk()->assertSee('Data rayon');
        $this->actingAs($admin)->get(route('rayons.show', $rayon))->assertOk()->assertDontSee('Export PDF');
        $this->actingAs($admin)->get(route('eco-ledgers.index'))
            ->assertOk()
            ->assertSee('Catatan poin (Eco Ledger)')
            ->assertSee('Export PDF');
        $this->actingAs($admin)->get(route('achievements.index'))->assertOk()->assertSee('Pencapaian siswa');
        $this->actingAs($admin)->get(route('reports.index'))
            ->assertOk()
            ->assertSee('Laporan bank sampah')
            ->assertDontSee('Export PDF')
            ->assertDontSee('Data contoh');
        $this->actingAs($admin)->get(route('waste-categories.index'))
            ->assertOk()
            ->assertSee('Kategori sampah')
            ->assertSee('Minyak jelantah')
            ->assertSee('Cangkang telur')
            ->assertSee('Botol plastik');

        $this->actingAs($petugas)->get(route('dashboard'))->assertOk()->assertSee('Tugas piket hari ini');
        $this->actingAs($petugas)->get(route('waste-transactions.index'))->assertOk();
        $this->actingAs($petugas)->get(route('waste-transactions.create'))->assertOk();
        $this->actingAs($petugas)->get(route('waste-transactions.students.search', ['q' => 'Naya']))->assertOk();
        $this->actingAs($petugas)->get(route('inventory-items.index'))->assertOk()->assertDontSee('+ Tambah barang');
        $this->actingAs($petugas)->get(route('inventory-items.show', $item))->assertOk()->assertDontSee('Ubah aturan stok');
        $this->actingAs($petugas)->get(route('inventory-mutations.index'))->assertOk();
        $this->actingAs($petugas)->get(route('inventory-mutations.create'))->assertOk();
        $this->actingAs($petugas)->get(route('users.index'))->assertForbidden();
        $this->actingAs($petugas)->get(route('rayons.index'))->assertForbidden();
        $this->actingAs($petugas)->get(route('reports.index'))->assertForbidden();
        $this->actingAs($petugas)->get(route('waste-categories.index'))->assertForbidden();
        $this->actingAs($petugas)->get(route('inventory-items.create'))->assertForbidden();
        $this->actingAs($petugas)->get(route('inventory-items.edit', $item))->assertForbidden();

        $tx = WasteTransaction::firstOrFail();
        $this->actingAs($petugas)->post(route('waste-transactions.void', $tx))->assertForbidden();

        $this->actingAs($siswa)->get(route('users.index'))->assertForbidden();
        $this->actingAs($siswa)->get(route('waste-transactions.index'))->assertForbidden();
        $this->actingAs($siswa)->get(route('waste-transactions.students.search'))->assertForbidden();
        $this->actingAs($siswa)->get(route('reports.index'))->assertForbidden();
        $this->actingAs($pembimbing)->get(route('reports.index'))->assertForbidden();
        $this->actingAs($pembimbing)->get(route('dashboard'))->assertOk()->assertDontSee('Export PDF');
        $this->actingAs($pembimbing)->get(route('rayons.show', $pembimbing->rayon_id))->assertOk()->assertDontSee('Export PDF');
        $this->actingAs($pembimbing)->get(route('eco-ledgers.index'))->assertOk()->assertSee('Export PDF');
        $this->actingAs($siswa)->get(route('eco-ledgers.index'))->assertOk()->assertSee('Export PDF');
        $this->actingAs($siswa)->get(route('achievements.index'))->assertOk();
    }

    public function test_eco_ledger_can_export_individual_student_report_as_pdf(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $pembimbing = User::where('role', 'pembimbing')->firstOrFail();
        $sameRayonStudent = User::where('role', 'siswa')
            ->where('rayon_id', $pembimbing->rayon_id)
            ->firstOrFail();
        $otherRayonStudent = User::where('role', 'siswa')
            ->where('rayon_id', '!=', $pembimbing->rayon_id)
            ->firstOrFail();

        // Student can export their own PDF, but cannot export another student's PDF
        $siswaRes = $this->actingAs($sameRayonStudent)->get(route('eco-ledgers.export-pdf'));
        $siswaRes->assertOk();
        $siswaRes->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF-', $siswaRes->getContent());

        $this->actingAs($sameRayonStudent)
            ->get(route('eco-ledgers.export-pdf', ['user_id' => $otherRayonStudent->id]))
            ->assertForbidden();

        // Pembimbing can export a student from their rayon, but not from another rayon
        $pembimbingRes = $this->actingAs($pembimbing)
            ->get(route('eco-ledgers.export-pdf', ['user_id' => $sameRayonStudent->id]));
        $pembimbingRes->assertOk();
        $pembimbingRes->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF-', $pembimbingRes->getContent());

        $this->actingAs($pembimbing)
            ->get(route('eco-ledgers.export-pdf', ['user_id' => $otherRayonStudent->id]))
            ->assertForbidden();

        // Admin can export any student's PDF
        $adminRes = $this->actingAs($admin)
            ->get(route('eco-ledgers.export-pdf', ['user_id' => $otherRayonStudent->id]));
        $adminRes->assertOk();
        $adminRes->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF-', $adminRes->getContent());

        // Verify per-student PDF view renders student's name and collection count
        $sameRayonStudent->load('rayon.pembimbing');
        $activeTransactions = $sameRayonStudent->wasteTransactions()->active()->with(['wasteCategory', 'officer'])->get();
        $html = view('eco-ledgers.pdf', [
            'selectedUser' => $sameRayonStudent,
            'ledgers' => $sameRayonStudent->ecoLedgers()->get(),
            'activeTransactions' => $activeTransactions,
            'categoryBreakdown' => collect(),
            'totalKg' => 0.0,
            'totalLiter' => 0.0,
            'totalCarbon' => 0.0,
            'printedBy' => $pembimbing->name,
            'generatedAt' => now(),
        ])->render();

        $this->assertStringContainsString('Laporan Eco Ledger &amp; Setoran Murid', $html);
        $this->assertStringContainsString($sameRayonStudent->name, $html);
        $this->assertStringContainsString($activeTransactions->count().' kali', $html);
    }

    public function test_student_autocomplete_search_escapes_wildcards_and_deposit_validation_works(): void
    {
        $petugas = User::where('role', 'petugas')->firstOrFail();
        $student = User::where('email', 'naya.putri@smkwikrama.sch.id')->firstOrFail();
        $category = WasteCategory::where('name', 'Botol plastik')->firstOrFail();

        // '%' wildcard must not match everyone when escaped
        $this->actingAs($petugas)
            ->getJson(route('waste-transactions.students.search', ['q' => '%']))
            ->assertOk()
            ->assertExactJson([]);

        $this->actingAs($petugas)
            ->getJson(route('waste-transactions.students.search', ['q' => 'Naya']))
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonFragment([
                'id' => $student->id,
                'label' => 'Naya Putri • 12209001 • Ciawi 2',
            ]);

        // Name typed without choosing suggestion is rejected
        $this->actingAs($petugas)->post(route('waste-transactions.store'), [
            'student_id' => '',
            'student_query' => 'Naya Putri',
            'waste_category_id' => $category->id,
            'weight' => 2,
            'deposited_at' => '2026-11-24',
        ])->assertSessionHasErrors('student_query');

        // Cannot deposit for petugas/non-siswa or self
        $this->actingAs($petugas)->post(route('waste-transactions.store'), [
            'student_id' => $petugas->id,
            'waste_category_id' => $category->id,
            'weight' => 2,
            'deposited_at' => '2026-11-24',
        ])->assertSessionHasErrors('student_query');

        // Exact NIS match works even without student_id
        $this->actingAs($petugas)->post(route('waste-transactions.store'), [
            'student_id' => '',
            'student_query' => '12209001',
            'waste_category_id' => $category->id,
            'weight' => 2,
            'deposited_at' => '2026-11-24',
        ])->assertRedirect();

        // Weight max and future date validation
        $this->actingAs($petugas)->post(route('waste-transactions.store'), [
            'student_id' => $student->id,
            'waste_category_id' => $category->id,
            'weight' => 10000,
            'deposited_at' => now()->addDay()->format('Y-m-d'),
        ])->assertSessionHasErrors(['weight', 'deposited_at']);
    }

    public function test_recording_and_voiding_waste_transaction_updates_points_ledger_and_reports(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $petugas = User::where('role', 'petugas')->firstOrFail();
        $student = User::where('email', 'naya.putri@smkwikrama.sch.id')->firstOrFail();
        $category = WasteCategory::where('name', 'Botol plastik')->firstOrFail();
        $oilCategory = WasteCategory::where('name', 'Minyak jelantah')->firstOrFail();
        $initialPoints = $student->total_points;
        $rayon = Rayon::findOrFail($student->rayon_id);
        $initialRayonPoints = $rayon->collectivePoints();

        $response = $this->actingAs($petugas)->post(route('waste-transactions.store'), [
            'student_id' => $student->id,
            'waste_category_id' => $category->id,
            'weight' => 40,
            'deposited_at' => '2026-11-24',
        ]);

        $tx = WasteTransaction::latest('id')->firstOrFail();
        $response->assertRedirect(route('waste-transactions.show', $tx));

        $student->refresh();
        $this->assertSame($initialPoints + 800, $student->total_points);
        $this->assertSame($initialRayonPoints + 800, $rayon->collectivePoints());
        $this->assertDatabaseHas('eco_ledgers', [
            'user_id' => $student->id,
            'waste_transaction_id' => $tx->id,
            'points' => 800,
            'balance_after' => $initialPoints + 800,
        ]);
        $this->assertGreaterThanOrEqual(3, $student->userAchievements()->count());

        // Admin voids the transaction -> negative koreksi ledger + points subtracted + excluded from rayon ranking
        $this->actingAs($admin)->post(route('waste-transactions.void', $tx))
            ->assertRedirect(route('waste-transactions.show', $tx));

        $tx->refresh();
        $student->refresh();
        $this->assertNotNull($tx->voided_at);
        $this->assertSame($initialPoints, $student->total_points);
        $this->assertSame($initialRayonPoints, $rayon->collectivePoints());
        $this->assertDatabaseHas('eco_ledgers', [
            'user_id' => $student->id,
            'waste_transaction_id' => $tx->id,
            'type' => 'koreksi',
            'points' => -800,
            'balance_after' => $initialPoints,
        ]);

        // Oil transaction uses liter unit
        $this->actingAs($petugas)->post(route('waste-transactions.store'), [
            'student_id' => $student->id,
            'waste_category_id' => $oilCategory->id,
            'weight' => 2,
            'deposited_at' => '2026-11-25',
        ])->assertRedirect();

        $oilTx = WasteTransaction::latest('id')->firstOrFail();
        $this->assertDatabaseHas('eco_ledgers', [
            'waste_transaction_id' => $oilTx->id,
            'description' => sprintf('WS-%03d • Minyak jelantah 2,00 liter', $oilTx->id),
        ]);
        $this->actingAs($petugas)->get(route('waste-transactions.show', $oilTx))
            ->assertOk()
            ->assertSee('2,00 liter');

        // Transaction search: "Naya 1" should NOT match ID 1, while "WS-001" and "1" should
        $this->actingAs($petugas)->get(route('waste-transactions.index', ['search' => 'Naya 1']))
            ->assertOk()
            ->assertSee('Tidak ada transaksi yang cocok dengan filter ini.');
        $this->actingAs($petugas)->get(route('waste-transactions.index', ['search' => 'WS-001']))
            ->assertOk()
            ->assertSee('WS-001');
    }

    public function test_inventory_initial_stock_creates_mutation_and_limits_are_enforced(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $invCat = InventoryCategory::firstOrFail();
        $item = InventoryItem::where('name', 'Kantong pilah 60 L')->firstOrFail();
        $rayon = Rayon::where('name', 'Ciawi 2')->firstOrFail();
        $initialStock = $item->stock;

        // Creating an item with stock > 0 automatically creates a 'masuk' mutation
        $this->actingAs($admin)->post(route('inventory-items.store'), [
            'name' => 'Sekop Sampah',
            'inventory_category_id' => $invCat->id,
            'stock' => 15,
            'unit' => 'pcs',
            'minimum_stock' => 5,
        ])->assertRedirect(route('inventory-items.index'));

        $newItem = InventoryItem::where('name', 'Sekop Sampah')->firstOrFail();
        $this->assertDatabaseHas('inventory_mutations', [
            'inventory_item_id' => $newItem->id,
            'type' => 'masuk',
            'quantity' => 15,
            'stock_before' => 0,
            'stock_after' => 15,
        ]);

        // Stock/qty > 1,000,000 and future mutation date are rejected
        $this->actingAs($admin)->post(route('inventory-items.store'), [
            'name' => 'Item Berlebih',
            'inventory_category_id' => $invCat->id,
            'stock' => 1000001,
            'unit' => 'pcs',
            'minimum_stock' => 1,
        ])->assertSessionHasErrors('stock');

        $this->actingAs($admin)->post(route('inventory-mutations.store'), [
            'type' => 'masuk',
            'inventory_item_id' => $item->id,
            'quantity' => 10,
            'mutated_at' => '2026-11-24',
            'note' => 'Pengadaan tambahan',
        ])->assertRedirect();

        $item->refresh();
        $this->assertSame($initialStock + 10, $item->stock);

        $this->actingAs($admin)->post(route('inventory-mutations.store'), [
            'type' => 'keluar',
            'inventory_item_id' => $item->id,
            'quantity' => $item->stock + 50,
            'rayon_id' => $rayon->id,
            'mutated_at' => '2026-11-24',
        ])->assertSessionHasErrors('quantity');

        $this->actingAs($admin)->post(route('inventory-mutations.store'), [
            'type' => 'masuk',
            'inventory_item_id' => $item->id,
            'quantity' => 1000001,
            'mutated_at' => now()->addDay()->format('Y-m-d'),
        ])->assertSessionHasErrors(['quantity', 'mutated_at']);
    }

    public function test_categories_and_user_rayon_constraints_are_enforced(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $rayon = Rayon::where('name', 'Ciawi 2')->firstOrFail();

        $this->actingAs($admin)->post(route('inventory-categories.store'), [
            'name' => 'Perawatan',
        ])->assertRedirect(route('waste-categories.index'));

        $this->assertDatabaseHas(InventoryCategory::class, ['name' => 'Perawatan']);

        $this->actingAs($admin)->post(route('waste-categories.store'), [
            'name' => 'Kategori Berlebih',
            'unit' => 'kg',
            'points_per_kg' => 100001,
            'carbon_factor' => 10000,
        ])->assertSessionHasErrors(['points_per_kg', 'carbon_factor']);

        // Siswa and petugas require rayon_id
        $this->actingAs($admin)->post(route('users.store'), [
            'name' => 'Petugas Tanpa Rayon',
            'email' => 'petugas.norayon@smkwikrama.sch.id',
            'password' => 'password',
            'role' => 'petugas',
        ])->assertSessionHasErrors('rayon_id');

        // Max 1 pembimbing per rayon (Ciawi 2 already has Dian Puspita)
        $this->actingAs($admin)->post(route('users.store'), [
            'name' => 'Pembimbing Kedua',
            'email' => 'pembimbing2@smkwikrama.sch.id',
            'password' => 'password',
            'role' => 'pembimbing',
            'rayon_id' => $rayon->id,
        ])->assertSessionHasErrors('rayon_id');

        $this->actingAs($admin)->post(route('users.store'), [
            'name' => 'Alya Safira',
            'email' => 'alya.safira@smkwikrama.sch.id',
            'password' => 'password',
            'role' => 'siswa',
            'rayon_id' => $rayon->id,
        ])->assertRedirect(route('users.index'));

        $this->assertDatabaseHas(User::class, [
            'email' => 'alya.safira@smkwikrama.sch.id',
            'total_points' => 0,
        ]);
    }

    public function test_migrations_can_rollback_and_remigrate(): void
    {
        Artisan::call('migrate:rollback');
        Artisan::call('migrate');

        $this->assertSame(0, User::count());
    }
}
