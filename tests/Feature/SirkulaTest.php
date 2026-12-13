<?php

namespace Tests\Feature;

use App\Models\EcoLedger;
use App\Models\InventoryCategory;
use App\Models\InventoryItem;
use App\Models\InventoryMutation;
use App\Models\Rayon;
use App\Models\Rombel;
use App\Models\User;
use App\Models\UserAchievement;
use App\Models\WasteCategory;
use App\Models\WasteTransaction;
use App\Models\WeeklyRombelSchedule;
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

        $guru = User::where('role', 'guru')->firstOrFail();
        $this->post('/login', [
            'email' => $guru->email,
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));
        $this->get(route('dashboard'))->assertRedirect(route('weekly-rombel-schedules.index'));
        $this->get(route('weekly-rombel-schedules.index'))
            ->assertOk()
            ->assertSee('Jadwal giliran rombel');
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
        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Dashboard siswa')
            ->assertSee('ROMBEL PPLG XII-1');
    }

    public function test_public_register_forces_siswa_role_and_requires_rayon_rombel_and_min_password(): void
    {
        $rayon = Rayon::where('name', 'Ciawi 2')->firstOrFail();
        $rombel = Rombel::where('name', 'PPLG XII-1')->firstOrFail();

        $this->get('/register')
            ->assertOk()
            ->assertSee('Daftar akun siswa.')
            ->assertSee('nama@smkwikrama.sch.id')
            ->assertDontSee('name="role"', false);

        // Missing rayon_id & rombel_id are rejected cleanly without 500
        $this->post('/register', [
            'name' => 'Tanpa Rayon',
            'email' => 'tanpa.rayon@smkwikrama.sch.id',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertSessionHasErrors(['rayon_id', 'rombel_id']);

        // Missing rombel_id is rejected even when rayon_id is present
        $this->post('/register', [
            'name' => 'Tanpa Rombel',
            'email' => 'tanpa.rombel@smkwikrama.sch.id',
            'rayon_id' => $rayon->id,
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertSessionHasErrors('rombel_id');

        // Password under 8 chars is rejected
        $this->post('/register', [
            'name' => 'Sandi Pendek',
            'email' => 'sandi.pendek@smkwikrama.sch.id',
            'rayon_id' => $rayon->id,
            'rombel_id' => $rombel->id,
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
            'rombel_id' => $rombel->id,
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas(User::class, [
            'email' => 'bima.sakti@smkwikrama.sch.id',
            'role' => 'siswa',
            'rayon_id' => $rayon->id,
            'rombel_id' => $rombel->id,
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
        $rombel = Rombel::firstOrFail();

        $this->actingAs($admin)->put(route('users.update', $admin), [
            'name' => $admin->name,
            'email' => $admin->email,
            'role' => 'siswa',
            'rayon_id' => $rayon->id,
            'rombel_id' => $rombel->id,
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
            'rombel_id' => $rombel->id,
        ])->assertSessionHasErrors('role');
    }

    public function test_admin_pages_all_render_and_role_access_is_enforced(): void
    {
        $this->assertSame(0, User::where('role', 'petugas')->count());

        $admin = User::where('role', 'admin')->firstOrFail();
        $guru = User::where('role', 'guru')->firstOrFail();
        $pembimbing = User::where('role', 'pembimbing')->firstOrFail();
        $siswa = User::where('email', 'naya.putri@smkwikrama.sch.id')->firstOrFail();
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
            ->assertDontSee('Petugas')
            ->assertSee('Semua rayon');
        $this->actingAs($admin)->get(route('users.create'))
            ->assertOk()
            ->assertSee('nama@smkwikrama.sch.id')
            ->assertDontSee('value="petugas"', false);
        $this->actingAs($admin)->get(route('rayons.index'))->assertOk()->assertSee('Data rayon');
        $this->actingAs($admin)->get(route('rayons.show', $rayon))->assertOk()->assertDontSee('Export PDF');
        $this->actingAs($admin)->get(route('rombels.index'))->assertOk()->assertSee('Data rombel / kelas');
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
            ->assertDontSee('Botol plastik')
            ->assertDontSee('Tambah kategori sampah');

        // Guru manages weekly rombel schedules only; cannot access admin or direct deposit endpoints
        $this->actingAs($guru)->get(route('weekly-rombel-schedules.index'))->assertOk()->assertSee('Jadwal giliran rombel');
        $this->actingAs($guru)->get(route('users.index'))->assertForbidden();
        $this->actingAs($guru)->get(route('rayons.index'))->assertForbidden();
        $this->actingAs($guru)->get(route('rombels.index'))->assertForbidden();
        $this->actingAs($guru)->get(route('reports.index'))->assertForbidden();
        $this->actingAs($guru)->get(route('waste-categories.index'))->assertForbidden();
        $this->actingAs($guru)->get(route('inventory-items.index'))->assertForbidden();
        $this->actingAs($guru)->get(route('inventory-items.create'))->assertForbidden();
        $this->actingAs($guru)->get(route('inventory-items.edit', $item))->assertForbidden();
        $this->actingAs($guru)->get(route('inventory-mutations.index'))->assertForbidden();
        $this->actingAs($guru)->get(route('waste-transactions.index'))->assertForbidden();

        $tx = WasteTransaction::firstOrFail();
        $this->actingAs($guru)->post(route('waste-transactions.void', $tx))->assertForbidden();

        // Unscheduled siswa & pembimbing restrictions
        $this->actingAs($siswa)->get(route('users.index'))->assertForbidden();
        $this->actingAs($siswa)->get(route('rombels.index'))->assertForbidden();
        $this->actingAs($siswa)->get(route('weekly-rombel-schedules.index'))->assertForbidden();
        $this->actingAs($siswa)->get(route('waste-transactions.index'))->assertForbidden();
        $this->actingAs($siswa)->get(route('waste-transactions.create'))->assertForbidden();
        $this->actingAs($siswa)->get(route('waste-transactions.students.search'))->assertForbidden();
        $this->actingAs($siswa)->get(route('inventory-items.index'))->assertForbidden();
        $this->actingAs($siswa)->get(route('inventory-mutations.index'))->assertForbidden();
        $this->actingAs($siswa)->get(route('reports.index'))->assertForbidden();
        $this->actingAs($pembimbing)->get(route('reports.index'))->assertForbidden();
        $this->actingAs($pembimbing)->get(route('weekly-rombel-schedules.index'))->assertForbidden();
        $this->actingAs($pembimbing)->get(route('dashboard'))->assertOk()->assertDontSee('Export PDF');
        $this->actingAs($pembimbing)->get(route('rayons.show', $pembimbing->rayon_id))->assertOk()->assertDontSee('Export PDF');
        $this->actingAs($pembimbing)->get(route('eco-ledgers.index'))->assertOk()->assertSee('Export PDF');
        $this->actingAs($siswa)->get(route('eco-ledgers.index'))->assertOk()->assertSee('Export PDF');
        $this->actingAs($siswa)->get(route('achievements.index'))->assertOk();
    }

    public function test_guru_can_grant_scheduled_access_to_rombel_distinct_from_rayon(): void
    {
        $guru = User::where('role', 'guru')->firstOrFail();
        $scheduledRecorder = User::where('email', 'naya.putri@smkwikrama.sch.id')->firstOrFail(); // PPLG XII-1, Rayon Ciawi 2
        $classmateOtherRayon = User::where('email', 'nadia.safitri@smkwikrama.sch.id')->firstOrFail(); // PPLG XII-1, Rayon Cisarua 1
        $otherRombelStudent = User::where('email', 'siti.aisyah@smkwikrama.sch.id')->firstOrFail(); // PPLG XII-2, Rayon Cisarua 1

        $rombel = Rombel::where('name', 'PPLG XII-1')->firstOrFail();
        $category = WasteCategory::where('name', 'Cangkang telur')->firstOrFail();

        $this->assertNotSame($scheduledRecorder->rayon_id, $classmateOtherRayon->rayon_id);
        $this->assertSame($scheduledRecorder->rombel_id, $classmateOtherRayon->rombel_id);

        // Before guru assigns today's schedule, student lands on Dashboard siswa and cannot open petugas features
        $this->actingAs($scheduledRecorder)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Dashboard siswa')
            ->assertSee('ROMBEL PPLG XII-1')
            ->assertDontSee('Tugas piket hari ini');
        $this->actingAs($scheduledRecorder)->get(route('waste-transactions.create'))->assertForbidden();
        $this->actingAs($scheduledRecorder)->get(route('inventory-items.index'))->assertForbidden();

        // Guru assigns PPLG XII-1 as today's petugas rombel (ganjil/genap)
        $weekType = today()->isoWeek % 2 === 0 ? 'genap' : 'ganjil';
        $this->actingAs($guru)->post(route('weekly-rombel-schedules.store'), [
            'day_of_week' => today()->dayOfWeekIso,
            'week_type' => $weekType,
            'rombel_id' => $rombel->id,
        ])->assertRedirect(route('weekly-rombel-schedules.index'));

        // Scheduled student logs in directly to Dashboard Petugas and can perform operational tasks
        $this->actingAs($scheduledRecorder)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Tugas piket hari ini')
            ->assertSee('RUANG PETUGAS')
            ->assertSee('Rombel PPLG XII-1');
        $this->actingAs($scheduledRecorder)->get(route('waste-transactions.create'))
            ->assertOk()
            ->assertSee('Nadia Safitri')
            ->assertSee('Siti Aisyah');
        $this->actingAs($scheduledRecorder)->get(route('waste-transactions.index'))->assertOk();
        $this->actingAs($scheduledRecorder)->get(route('inventory-items.index'))->assertOk()->assertDontSee('+ Tambah barang');
        $this->actingAs($scheduledRecorder)->get(route('inventory-mutations.index'))->assertOk();
        $this->actingAs($scheduledRecorder)->get(route('inventory-mutations.create'))->assertOk();

        // Scheduled petugas can search & record deposits for any eligible student (including different rayon or rombel), except self
        $this->actingAs($scheduledRecorder)
            ->getJson(route('waste-transactions.students.search', ['q' => 'Nadia']))
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonFragment([
                'id' => $classmateOtherRayon->id,
                'rombel_name' => 'PPLG XII-1',
                'rayon_name' => 'Cisarua 1',
            ]);

        $this->actingAs($scheduledRecorder)
            ->getJson(route('waste-transactions.students.search', ['q' => 'Siti']))
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonFragment([
                'id' => $otherRombelStudent->id,
                'rombel_name' => 'PPLG XII-2',
                'rayon_name' => 'Cisarua 1',
            ]);

        // Scheduled officer can record deposit for classmate in same rombel (different rayon) and student in other rombel
        $initialPoints = $classmateOtherRayon->total_points;
        $this->actingAs($scheduledRecorder)->post(route('waste-transactions.store'), [
            'student_id' => $classmateOtherRayon->id,
            'waste_category_id' => $category->id,
            'weight' => 4,
            'deposited_at' => today()->format('Y-m-d'),
        ])->assertRedirect();

        $classmateOtherRayon->refresh();
        $this->assertSame($initialPoints + 60, $classmateOtherRayon->total_points);

        $otherInitialPoints = $otherRombelStudent->total_points;
        $this->actingAs($scheduledRecorder)->post(route('waste-transactions.store'), [
            'student_id' => $otherRombelStudent->id,
            'waste_category_id' => $category->id,
            'weight' => 2,
            'deposited_at' => today()->format('Y-m-d'),
        ])->assertRedirect();

        $otherRombelStudent->refresh();
        $this->assertSame($otherInitialPoints + 30, $otherRombelStudent->total_points);

        // Cannot record deposit for self
        $this->actingAs($scheduledRecorder)->post(route('waste-transactions.store'), [
            'student_id' => $scheduledRecorder->id,
            'waste_category_id' => $category->id,
            'weight' => 2,
            'deposited_at' => today()->format('Y-m-d'),
        ])->assertSessionHasErrors('student_query');

        // Student in unscheduled rombel still sees siswa dashboard and gets 403 on petugas routes
        $this->actingAs($otherRombelStudent)->get(route('dashboard'))->assertOk()->assertSee('Dashboard siswa');
        $this->actingAs($otherRombelStudent)->get(route('waste-transactions.create'))->assertForbidden();

        // Guru removes schedule -> access revoked and siswa returns to Dashboard siswa
        $schedule = WeeklyRombelSchedule::forDate(today());
        $this->actingAs($guru)
            ->delete(route('weekly-rombel-schedules.destroy', $schedule))
            ->assertRedirect(route('weekly-rombel-schedules.index'));

        $this->actingAs($scheduledRecorder)->get(route('dashboard'))->assertOk()->assertSee('Dashboard siswa');
        $this->actingAs($scheduledRecorder)->get(route('waste-transactions.create'))->assertForbidden();
        $this->actingAs($scheduledRecorder)->get(route('inventory-items.index'))->assertForbidden();

        $this->actingAs($scheduledRecorder)->get(route('waste-transactions.create'))->assertForbidden();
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
        $admin = User::where('role', 'admin')->firstOrFail();
        $guru = User::where('role', 'guru')->firstOrFail();
        $student = User::where('email', 'naya.putri@smkwikrama.sch.id')->firstOrFail();
        $category = WasteCategory::where('name', 'Cangkang telur')->firstOrFail();

        // '%' wildcard must not match everyone when escaped
        $this->actingAs($admin)
            ->getJson(route('waste-transactions.students.search', ['q' => '%']))
            ->assertOk()
            ->assertExactJson([]);

        $this->actingAs($admin)
            ->getJson(route('waste-transactions.students.search', ['q' => 'Naya']))
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonFragment([
                'id' => $student->id,
                'label' => 'Naya Putri • 12209001 • PPLG XII-1 • Ciawi 2',
            ]);

        // Name typed without choosing suggestion is rejected
        $this->actingAs($admin)->post(route('waste-transactions.store'), [
            'student_id' => '',
            'student_query' => 'Naya Putri',
            'waste_category_id' => $category->id,
            'weight' => 2,
            'deposited_at' => '2026-11-24',
        ])->assertSessionHasErrors('student_query');

        // Cannot deposit for guru/non-siswa or self
        $this->actingAs($admin)->post(route('waste-transactions.store'), [
            'student_id' => $guru->id,
            'waste_category_id' => $category->id,
            'weight' => 2,
            'deposited_at' => '2026-11-24',
        ])->assertSessionHasErrors('student_query');

        // Exact NIS match works even without student_id
        $this->actingAs($admin)->post(route('waste-transactions.store'), [
            'student_id' => '',
            'student_query' => '12209001',
            'waste_category_id' => $category->id,
            'weight' => 2,
            'deposited_at' => '2026-11-24',
        ])->assertRedirect();

        // Weight max and future date validation
        $this->actingAs($admin)->post(route('waste-transactions.store'), [
            'student_id' => $student->id,
            'waste_category_id' => $category->id,
            'weight' => 10000,
            'deposited_at' => now()->addDay()->format('Y-m-d'),
        ])->assertSessionHasErrors(['weight', 'deposited_at']);
    }

    public function test_recording_and_voiding_waste_transaction_updates_points_ledger_and_reports(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $student = User::where('email', 'naya.putri@smkwikrama.sch.id')->firstOrFail();
        $shellCategory = WasteCategory::where('name', 'Cangkang telur')->firstOrFail();
        $oilCategory = WasteCategory::where('name', 'Minyak jelantah')->firstOrFail();
        $initialPoints = $student->total_points;
        $rayon = Rayon::findOrFail($student->rayon_id);
        $initialRayonPoints = $rayon->collectivePoints();

        // 100 kg * 15 points = +1500 points -> unlocks remaining achievements
        $response = $this->actingAs($admin)->post(route('waste-transactions.store'), [
            'student_id' => $student->id,
            'waste_category_id' => $shellCategory->id,
            'weight' => 100,
            'deposited_at' => '2026-11-24',
        ]);

        $tx = WasteTransaction::latest('id')->firstOrFail();
        $response->assertRedirect(route('waste-transactions.show', $tx));

        $student->refresh();
        $this->assertSame($initialPoints + 1500, $student->total_points);
        $this->assertSame($initialRayonPoints + 1500, $rayon->collectivePoints());
        $this->assertDatabaseHas('eco_ledgers', [
            'user_id' => $student->id,
            'waste_transaction_id' => $tx->id,
            'points' => 1500,
            'balance_after' => $initialPoints + 1500,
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
            'points' => -1500,
            'balance_after' => $initialPoints,
        ]);

        // Oil transaction uses liter unit
        $this->actingAs($admin)->post(route('waste-transactions.store'), [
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
        $this->actingAs($admin)->get(route('waste-transactions.show', $oilTx))
            ->assertOk()
            ->assertSee('2,00 liter');

        // Transaction search: "Naya 1" should NOT match ID 1, while "WS-001" should
        $this->actingAs($admin)->get(route('waste-transactions.index', ['search' => 'Naya 1']))
            ->assertOk()
            ->assertSee('Tidak ada transaksi yang cocok dengan filter ini.');
        $this->actingAs($admin)->get(route('waste-transactions.index', ['search' => 'WS-001']))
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

    public function test_categories_rombels_and_user_role_constraints_are_enforced(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $rayon = Rayon::where('name', 'Ciawi 2')->firstOrFail();
        $rombel = Rombel::where('name', 'PPLG XII-1')->firstOrFail();
        $student = User::where('email', 'naya.putri@smkwikrama.sch.id')->firstOrFail();

        $this->actingAs($admin)->post(route('inventory-categories.store'), [
            'name' => 'Perawatan',
        ])->assertRedirect(route('waste-categories.index'));

        $this->assertDatabaseHas(InventoryCategory::class, ['name' => 'Perawatan']);

        // Creating new waste categories is disabled; only Cangkang telur & Minyak jelantah are allowed
        $this->assertSame(2, WasteCategory::count());
        $this->actingAs($admin)->post(route('waste-categories.store'), [
            'name' => 'Kategori Lain',
            'unit' => 'kg',
            'points_per_kg' => 10,
            'carbon_factor' => 1.0,
        ])->assertNotFound();

        $shellCategory = WasteCategory::where('name', 'Cangkang telur')->firstOrFail();
        $this->actingAs($admin)->put(route('waste-categories.update', $shellCategory), [
            'unit' => 'kg',
            'points_per_kg' => 18,
            'carbon_factor' => 0.9,
        ])->assertRedirect(route('waste-categories.index', ['edit' => $shellCategory->id]));
        $this->assertSame(18, $shellCategory->fresh()->points_per_kg);

        // Unauthorized category cannot be used for deposits
        $extraCategory = WasteCategory::create([
            'name' => 'Botol plastik',
            'unit' => 'kg',
            'points_per_kg' => 20,
            'carbon_factor' => 1.5,
        ]);
        $this->actingAs($admin)->get(route('waste-categories.index'))->assertOk()->assertDontSee('Botol plastik');
        $this->actingAs($admin)->get(route('waste-transactions.create'))->assertOk()->assertDontSee('Botol plastik');
        $this->actingAs($admin)->post(route('waste-transactions.store'), [
            'student_id' => $student->id,
            'waste_category_id' => $extraCategory->id,
            'weight' => 2,
            'deposited_at' => '2026-11-24',
        ])->assertSessionHasErrors('waste_category_id');

        // Removed petugas role is rejected
        $this->actingAs($admin)->post(route('users.store'), [
            'name' => 'Akun Petugas Lama',
            'email' => 'petugas.lama@smkwikrama.sch.id',
            'password' => 'password',
            'role' => 'petugas',
        ])->assertSessionHasErrors('role');

        // Siswa requires rayon_id and rombel_id
        $this->actingAs($admin)->post(route('users.store'), [
            'name' => 'Siswa Tanpa Rombel',
            'email' => 'siswa.norombel@smkwikrama.sch.id',
            'password' => 'password',
            'role' => 'siswa',
        ])->assertSessionHasErrors(['rayon_id', 'rombel_id']);

        // Guru can be created without rayon_id or rombel_id
        $this->actingAs($admin)->post(route('users.store'), [
            'name' => 'Siti Guru',
            'email' => 'siti.guru@smkwikrama.sch.id',
            'password' => 'password',
            'role' => 'guru',
        ])->assertRedirect(route('users.index'));
        $this->assertDatabaseHas(User::class, [
            'email' => 'siti.guru@smkwikrama.sch.id',
            'role' => 'guru',
            'rayon_id' => null,
            'rombel_id' => null,
        ]);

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
            'rombel_id' => $rombel->id,
        ])->assertRedirect(route('users.index'));

        $this->assertDatabaseHas(User::class, [
            'email' => 'alya.safira@smkwikrama.sch.id',
            'total_points' => 0,
        ]);

        // Rombels CRUD check: cannot delete rombel with students, can delete empty rombel
        $this->actingAs($admin)->delete(route('rombels.destroy', $rombel))
            ->assertSessionHasErrors('rombel');

        $this->actingAs($admin)->post(route('rombels.store'), [
            'name' => 'DKV X-1',
        ])->assertRedirect(route('rombels.index'));

        $emptyRombel = Rombel::where('name', 'DKV X-1')->firstOrFail();
        $this->actingAs($admin)->delete(route('rombels.destroy', $emptyRombel))
            ->assertRedirect(route('rombels.index'));
        $this->assertDatabaseMissing(Rombel::class, ['id' => $emptyRombel->id]);
    }

    public function test_migrations_can_rollback_and_remigrate(): void
    {
        if (config('database.default') === 'sqlite') {
            WasteTransaction::query()->delete();
            InventoryMutation::query()->delete();
            EcoLedger::query()->delete();
            UserAchievement::query()->delete();
            WeeklyRombelSchedule::query()->delete();
            User::query()->delete();
        }

        Artisan::call('migrate:rollback');
        Artisan::call('migrate');

        $this->assertSame(0, User::count());
    }
}
