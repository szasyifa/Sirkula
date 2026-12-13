<?php

namespace Database\Seeders;

use App\Models\Achievement;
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
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $password = Hash::make('password');

        $rayons = collect(['Ciawi 2', 'Cisarua 1', 'Tajur 1'])
            ->mapWithKeys(fn (string $name) => [$name => Rayon::create(['name' => $name])]);

        $rombels = collect(['PPLG XII-1', 'PPLG XII-2', 'TJKT XI-1'])
            ->mapWithKeys(fn (string $name) => [$name => Rombel::create(['name' => $name])]);

        $rina = User::create([
            'name' => 'Rina Apriani',
            'email' => 'rina.apriani@smkwikrama.sch.id',
            'password' => $password,
            'role' => 'admin',
            'total_points' => 0,
        ]);

        $budi = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi.santoso@smkwikrama.sch.id',
            'password' => $password,
            'role' => 'guru',
            'total_points' => 0,
        ]);

        $pembimbings = [
            ['name' => 'Dian Puspita', 'email' => 'rina@smkwikrama.sch.id', 'rayon' => 'Ciawi 2'],
            ['name' => 'Maya Lestari', 'email' => 'maya.lestari@smkwikrama.sch.id', 'rayon' => 'Cisarua 1'],
            ['name' => 'Asep Hidayat', 'email' => 'asep.hidayat@smkwikrama.sch.id', 'rayon' => 'Tajur 1'],
        ];

        foreach ($pembimbings as $item) {
            User::create([
                'name' => $item['name'],
                'email' => $item['email'],
                'password' => $password,
                'role' => 'pembimbing',
                'rayon_id' => $rayons[$item['rayon']]->id,
                'total_points' => 0,
            ]);
        }

        $studentsData = [
            ['name' => 'Naya Putri', 'email' => 'naya.putri@smkwikrama.sch.id', 'nis' => '12209001', 'rayon' => 'Ciawi 2', 'rombel' => 'PPLG XII-1'],
            ['name' => 'Aditya Pratama', 'email' => 'aditya.pratama@smkwikrama.sch.id', 'nis' => '12209002', 'rayon' => 'Ciawi 2', 'rombel' => 'PPLG XII-1'],
            ['name' => 'Siti Aisyah', 'email' => 'siti.aisyah@smkwikrama.sch.id', 'nis' => '12209005', 'rayon' => 'Cisarua 1', 'rombel' => 'PPLG XII-2'],
            ['name' => 'Nadia Safitri', 'email' => 'nadia.safitri@smkwikrama.sch.id', 'nis' => '12209006', 'rayon' => 'Cisarua 1', 'rombel' => 'PPLG XII-1'],
            ['name' => 'Rafi Ramadhan', 'email' => 'rafi.ramadhan@smkwikrama.sch.id', 'nis' => '12209007', 'rayon' => 'Tajur 1', 'rombel' => 'TJKT XI-1'],
        ];

        $students = collect($studentsData)->mapWithKeys(function (array $item) use ($password, $rayons, $rombels) {
            $student = User::create([
                'name' => $item['name'],
                'email' => $item['email'],
                'password' => $password,
                'role' => 'siswa',
                'nis' => $item['nis'],
                'rayon_id' => $rayons[$item['rayon']]->id,
                'rombel_id' => $rombels[$item['rombel']]->id,
                'total_points' => 0,
            ]);

            return [$item['name'] => $student];
        });

        // Default weekly rotation schedule assigned to non-today days so unscheduled checks stay predictable.
        $nextDayOne = (today()->dayOfWeekIso % 7) + 1;
        $nextDayTwo = (($nextDayOne) % 7) + 1;

        WeeklyRombelSchedule::create([
            'day_of_week' => $nextDayOne,
            'week_type' => 'ganjil',
            'rombel_id' => $rombels['PPLG XII-2']->id,
            'guru_id' => $budi->id,
        ]);

        WeeklyRombelSchedule::create([
            'day_of_week' => $nextDayTwo,
            'week_type' => 'genap',
            'rombel_id' => $rombels['TJKT XI-1']->id,
            'guru_id' => $budi->id,
        ]);

        $wasteCategories = collect([
            ['name' => 'Minyak jelantah', 'unit' => 'liter', 'points_per_kg' => 25, 'carbon_factor' => 2.20],
            ['name' => 'Cangkang telur', 'unit' => 'kg', 'points_per_kg' => 15, 'carbon_factor' => 0.80],
        ])->mapWithKeys(fn (array $item) => [$item['name'] => WasteCategory::create($item)]);

        $achievements = collect([
            [
                'name' => 'Langkah pertama',
                'description' => 'Catat setoran pertama dan mulai kebiasaan memilah.',
                'required_points' => 10,
            ],
            [
                'name' => 'Penjaga bumi',
                'description' => 'Kumpulkan 1.000 poin dari kontribusi setoran sampah.',
                'required_points' => 1000,
            ],
            [
                'name' => 'Penggerak perubahan',
                'description' => 'Lanjutkan kontribusi hingga mencapai 2.000 poin.',
                'required_points' => 2000,
            ],
        ])->map(fn (array $item) => Achievement::create($item));

        $deposits = [
            ['student' => 'Naya Putri', 'category' => 'Minyak jelantah', 'weight' => 25.00, 'officer' => $rina, 'date' => '2026-11-12 09:30:00'],
            ['student' => 'Aditya Pratama', 'category' => 'Cangkang telur', 'weight' => 10.00, 'officer' => $rina, 'date' => '2026-11-08 09:00:00'],
            ['student' => 'Rafi Ramadhan', 'category' => 'Minyak jelantah', 'weight' => 8.00, 'officer' => $rina, 'date' => '2026-11-21 08:30:00'],
            ['student' => 'Naya Putri', 'category' => 'Cangkang telur', 'weight' => 6.00, 'officer' => $rina, 'date' => '2026-11-23 09:42:00'],
        ];

        foreach ($deposits as $deposit) {
            $student = $students[$deposit['student']];
            $category = $wasteCategories[$deposit['category']];
            $weight = $deposit['weight'];
            $points = (int) round($weight * $category->points_per_kg);
            $carbon = round($weight * (float) $category->carbon_factor, 2);

            $tx = WasteTransaction::create([
                'student_id' => $student->id,
                'rayon_id' => $student->rayon_id,
                'waste_category_id' => $category->id,
                'weight' => $weight,
                'points' => $points,
                'carbon' => $carbon,
                'officer_id' => $deposit['officer']->id,
                'deposited_at' => $deposit['date'],
            ]);

            $student->increment('total_points', $points);
            $student->refresh();

            EcoLedger::create([
                'user_id' => $student->id,
                'waste_transaction_id' => $tx->id,
                'type' => 'setoran',
                'points' => $points,
                'balance_after' => $student->total_points,
                'description' => sprintf(
                    'WS-%03d • %s %s %s',
                    $tx->id,
                    $category->name,
                    number_format($weight, 2, ',', '.'),
                    $category->unit
                ),
                'created_at' => $deposit['date'],
                'updated_at' => $deposit['date'],
            ]);

            foreach ($achievements as $achievement) {
                if ($student->total_points >= $achievement->required_points) {
                    UserAchievement::firstOrCreate(
                        [
                            'user_id' => $student->id,
                            'achievement_id' => $achievement->id,
                        ],
                        [
                            'unlocked_at' => $deposit['date'],
                        ]
                    );
                }
            }
        }

        $invCategories = collect(['Perlengkapan', 'Alat pelindung', 'Peralatan'])
            ->mapWithKeys(fn (string $name) => [$name => InventoryCategory::create(['name' => $name])]);

        $items = collect([
            ['name' => 'Kantong pilah 60 L', 'category' => 'Perlengkapan', 'stock' => 48, 'unit' => 'pcs', 'minimum_stock' => 20],
            ['name' => 'Sarung tangan', 'category' => 'Alat pelindung', 'stock' => 6, 'unit' => 'pasang', 'minimum_stock' => 10],
            ['name' => 'Timbangan digital', 'category' => 'Peralatan', 'stock' => 3, 'unit' => 'unit', 'minimum_stock' => 2],
            ['name' => 'Karung daur ulang', 'category' => 'Perlengkapan', 'stock' => 24, 'unit' => 'pcs', 'minimum_stock' => 10],
        ])->mapWithKeys(function (array $item) use ($invCategories) {
            $created = InventoryItem::create([
                'name' => $item['name'],
                'inventory_category_id' => $invCategories[$item['category']]->id,
                'stock' => $item['stock'],
                'unit' => $item['unit'],
                'minimum_stock' => $item['minimum_stock'],
            ]);

            return [$item['name'] => $created];
        });

        $mutations = [
            ['item' => 'Sarung tangan', 'type' => 'masuk', 'qty' => 10, 'before' => 0, 'after' => 10, 'rayon' => null, 'officer' => $rina, 'date' => '2026-11-17 10:05:00', 'note' => 'Pengadaan sarung tangan gudang pusat.'],
            ['item' => 'Kantong pilah 60 L', 'type' => 'masuk', 'qty' => 50, 'before' => 18, 'after' => 68, 'rayon' => null, 'officer' => $rina, 'date' => '2026-11-22 14:20:00', 'note' => 'Pengadaan kantong pilah untuk kebutuhan rayon.'],
            ['item' => 'Sarung tangan', 'type' => 'keluar', 'qty' => 4, 'before' => 10, 'after' => 6, 'rayon' => 'Cisarua 1', 'officer' => $rina, 'date' => '2026-11-23 08:30:00', 'note' => 'Distribusi sarung tangan untuk Rayon Cisarua 1.'],
            ['item' => 'Kantong pilah 60 L', 'type' => 'keluar', 'qty' => 20, 'before' => 68, 'after' => 48, 'rayon' => 'Ciawi 2', 'officer' => $rina, 'date' => '2026-11-23 10:15:00', 'note' => 'Distribusi 20 kantong pilah untuk kegiatan Rayon Ciawi 2.'],
        ];

        foreach ($mutations as $mutation) {
            InventoryMutation::create([
                'inventory_item_id' => $items[$mutation['item']]->id,
                'type' => $mutation['type'],
                'quantity' => $mutation['qty'],
                'stock_before' => $mutation['before'],
                'stock_after' => $mutation['after'],
                'rayon_id' => $mutation['rayon'] ? $rayons[$mutation['rayon']]->id : null,
                'officer_id' => $mutation['officer']->id,
                'mutated_at' => $mutation['date'],
                'note' => $mutation['note'],
            ]);
        }
    }
}
