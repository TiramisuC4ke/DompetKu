<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use App\Services\BudgetAlert;
use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;

/**
 * Data contoh dari dokumen persona. Semua tanggal relatif terhadap hari ini:
 * dua bulan lalu, bulan lalu, dan bulan ini sampai hari ini.
 */
class DemoSeeder extends Seeder
{
    private Collection $categories;

    private CarbonImmutable $month;

    public function run(): void
    {
        $this->categories = Category::all()->keyBy('name');
        $this->month = CarbonImmutable::now()->startOfMonth();

        $this->dina();
        $this->raka();
        $this->others();
    }

    /** Uang saku Rp1.500.000. Bulan lalu habis tanggal 24, bulan ini dibantu budget (storyboard). */
    private function dina(): void
    {
        $user = $this->user('Dina Ayu Lestari', 'dina@dompetku.test', 'Universitas Muhammadiyah Surakarta', 'Informatika', 3);
        $bank = $this->wallet($user, 'Bank', 'bank', 1_350_000);
        $shopee = $this->wallet($user, 'ShopeePay', 'ewallet', 350_000);
        $cash = $this->wallet($user, 'Tunai', 'cash', 600_000);

        foreach ([2, 1] as $back) {
            $this->fill($user, $back, [
                [1, 'Uang Saku', 1_500_000, $bank, 'Kiriman orang tua'],
                [1, 'Kos', 400_000, $bank, 'Bayar kos'],
                [2, 'Makan', 42_000, $bank, 'Ayam geprek + jus'], [3, 'Transport', 30_000, $cash, 'Bensin'],
                [4, 'Makan', 55_000, $shopee, 'Pesan antar'], [5, 'Lainnya', 18_000, $cash, 'Fotokopi modul'],
                [6, 'Makan', 48_000, $bank, 'Makan bareng teman'], [8, 'Makan', 62_000, $bank, 'Bakso + es campur'],
                [$back === 1 ? 11 : 10, 'Belanja', 145_000, $bank, 'Promo tanggal kembar'],
                [10, 'Transport', 30_000, $cash, 'Bensin'], [12, 'Makan', 58_000, $shopee, 'Pesan antar'],
                [13, 'Kuliah', 35_000, $cash, 'Print laporan praktikum'], [14, 'Makan', 65_000, $bank, 'Makan di luar 2 kali'],
                [16, 'Hiburan', 50_000, $bank, 'Nonton bioskop'], [17, 'Makan', 70_000, $bank, 'Pesan antar + jajan'],
                [18, 'Transport', 30_000, $cash, 'Bensin'], [19, 'Makan', 80_000, $bank, 'Pesan antar 2 kali'], [20, 'Makan', 75_000, $bank, 'Traktir teman'],
                [21, 'Lainnya', 42_000, $cash, 'Jajan minimarket'], [22, 'Makan', 80_000, $bank, 'Makan di luar'],
                [24, 'Makan', 65_000 + $back * 10_000, $bank, 'Uang saku habis'],
            ]);
        }

        foreach (['Makan' => 800_000, 'Kos' => 400_000, 'Transport' => 150_000, 'Lainnya' => 150_000] as $name => $limit) {
            $user->budgets()->create([
                'category_id' => $this->categories[$name]->id,
                'month' => $this->month->format('Y-m'),
                'limit' => $limit,
                'alert_percent' => $name === 'Kos' ? null : 20,
            ]);
        }

        // Makan sampai tanggal 18 berjumlah Rp640.000, jadi sisa budget tepat 20% (Rp160.000).
        $this->fill($user, 0, [
            [1, 'Uang Saku', 1_500_000, $bank, 'Kiriman orang tua'], [1, 'Kos', 400_000, $bank, 'Bayar kos'],
            [1, 'Makan', 28_000, $bank, 'Nasi padang'], [2, 'Makan', 35_000, $bank, 'Sarapan + makan malam'],
            [3, 'Makan', 38_000, $shopee, 'Pesan antar'], [3, 'Transport', 25_000, $cash, 'Bensin'],
            [4, 'Makan', 32_000, $bank, 'Soto + es jeruk'], [5, 'Makan', 40_000, $bank, 'Ayam geprek 2 kali'],
            [5, 'Lainnya', 12_000, $cash, 'Fotokopi'], [6, 'Makan', 36_000, $bank, 'Warteg'],
            [7, 'Makan', 45_000, $bank, 'Makan bareng teman'], [8, 'Makan', 34_000, $bank, 'Nasi goreng'],
            [9, 'Makan', 33_000, $bank, 'Mie ayam + jajan'], [9, 'Transport', 25_000, $cash, 'Bensin'],
            [10, 'Makan', 37_000, $bank, 'Makan di kampus'], [11, 'Makan', 39_000, $shopee, 'Pesan antar'],
            [11, 'Lainnya', 20_000, $cash, 'Sabun dan sampo'], [12, 'Makan', 41_000, $bank, 'Bakso + es teh'],
            [13, 'Makan', 36_000, $bank, 'Warteg'], [14, 'Makan', 38_000, $bank, 'Penyetan'],
            [15, 'Makan', 34_000, $bank, 'Makan di kampus'], [15, 'Transport', 25_000, $cash, 'Bensin'],
            [16, 'Makan', 42_000, $bank, 'Makan malam di luar'], [16, 'Lainnya', 18_000, $cash, 'Jajan minimarket'],
            [17, 'Makan', 37_000, $bank, 'Nasi padang'], [18, 'Makan', 15_000, $bank, 'Nasi + es teh'],
            [19, 'Makan', 30_000, $bank, 'Belanja sayur dan telur'], [21, 'Transport', 25_000, $cash, 'Bensin'],
            [22, 'Makan', 25_000, $bank, 'Beras 2 kg'], [23, 'Lainnya', 12_000, $cash, 'Print tugas'],
            [25, 'Makan', 18_000, $bank, 'Lauk dan tempe'], [27, 'Transport', 25_000, $cash, 'Bensin'],
            [28, 'Makan', 32_000, $bank, 'Belanja sayur'], [28, 'Lainnya', 18_000, $cash, 'Deterjen'],
        ], alert: true);

        $laptop = $user->savingsGoals()->create(['name' => 'Laptop', 'target' => 5_000_000, 'due_date' => $this->month->addMonths(10)->endOfMonth()->startOfDay()]);
        $laptop->deposits()->create(['wallet_id' => $bank->id, 'amount' => 1_000_000, 'date' => $this->date(3, 5)]);
        $laptop->deposits()->create(['wallet_id' => $bank->id, 'amount' => 250_000, 'date' => $this->date(3, 20)]);
    }

    /** Gaji part-time + freelance di beberapa dompet. Ngopi bulan ini naik 30% dari bulan lalu. */
    private function raka(): void
    {
        $user = $this->user('Raka Pratama', 'raka@dompetku.test', 'Universitas Sebelas Maret', 'Manajemen', 3);
        $bca = $this->wallet($user, 'BCA', 'bank', 850_000);
        $dana = $this->wallet($user, 'DANA', 'ewallet', 175_000);
        $gopay = $this->wallet($user, 'GoPay', 'ewallet', 1_150_000);

        foreach ([2, 1, 0] as $back) {
            $coffee = $back === 0 ? 26_000 : 20_000;
            $rows = [
                [1, 'Gaji Part-time', 1_250_000, $bca, 'Gaji kafe'],
                [$back === 1 ? 12 : 8, 'Freelance', [500_000, 350_000, 600_000][$back], $dana, ['Desain poster acara', 'Desain logo UMKM', 'Desain feed Instagram'][$back]],
                [2, 'Kos', 450_000, $bca, 'Bayar kos'],
                [5, 'Transport', 40_000, $gopay, 'Bensin'], [15, 'Transport', 40_000, $gopay, 'Bensin'],
                [10, 'Kuliah', 65_000 + $back * 20_000, $bca, 'Print dan jilid skripsi'],
                [17, 'Hiburan', 75_000, $dana, 'Nongkrong akhir pekan'],
                [14, 'Lainnya', 50_000, $dana, 'Paket data'],
            ];
            foreach ([2, 4, 6, 9, 11, 13, 16, 18, 20, 23, 25, 27] as $day) {
                $rows[] = [$day, 'Ngopi', $coffee, $gopay, 'Kopi susu'];
            }
            foreach ([1, 3, 5, 7, 8, 10, 12, 14, 16, 19, 21, 22, 24, 26, 28] as $i => $day) {
                $rows[] = [$day, 'Makan', 27_000 + ($i % 4) * 3_000, $i % 3 === 0 ? $dana : $bca, ['Warteg', 'Nasi ayam', 'Makan di kafe', 'Pecel lele'][$i % 4]];
            }
            $this->fill($user, $back, $rows);
        }

        $graduation = $user->savingsGoals()->create(['name' => 'Wisuda', 'target' => 3_000_000, 'due_date' => $this->month->addMonths(6)->endOfMonth()->startOfDay()]);
        foreach ([[3, 9, 1_100_000], [2, 9, 300_000], [1, 13, 150_000]] as [$back, $day, $amount]) {
            $graduation->deposits()->create(['wallet_id' => $bca->id, 'amount' => $amount, 'date' => $this->date($back, $day)]);
        }
    }

    /** Pengguna tambahan agar halaman admin terisi. */
    private function others(): void
    {
        $people = [
            ['Salsabila Putri', 'Universitas Muhammadiyah Surakarta', 'Psikologi', 5],
            ['Fajar Nugroho', 'Universitas Sebelas Maret', 'Teknik Sipil', 4],
            ['Nadia Rahmawati', 'Politeknik Negeri Semarang', 'Akuntansi', 4],
            ['Ilham Maulana', 'Universitas Gadjah Mada', 'Ilmu Komputer', 3],
            ['Citra Anggraini', 'Universitas Muhammadiyah Surakarta', 'Farmasi', 1],
            ['Bagas Setiawan', 'Universitas Diponegoro', 'Hukum', 1],
            ['Yuni Astuti', 'Universitas Sebelas Maret', 'Pendidikan Biologi', 1],
            ['Dimas Saputra', 'Universitas Muhammadiyah Surakarta', 'Informatika', 0],
        ];

        foreach ($people as $i => [$name, $campus, $major, $back]) {
            $email = strtolower(explode(' ', $name)[0]).'@dompetku.test';
            $user = $this->user($name, $email, $campus, $major, $back);
            $cash = $this->wallet($user, 'Tunai', 'cash', 300_000);

            // Bagas mendaftar tetapi tidak pernah mencatat, dan akunnya nonaktif.
            if ($name === 'Bagas Setiawan') {
                $user->forceFill(['is_active' => false])->save();

                continue;
            }

            foreach (array_unique([min($back, 1), 0]) as $m) {
                $this->fill($user, $m, [
                    [1, 'Uang Saku', 1_000_000 + $i * 100_000, $cash, 'Kiriman bulanan'],
                    [2 + $i % 3, 'Makan', 22_000 + $i * 1_000, $cash, 'Makan siang'],
                    [6 + $i % 4, 'Transport', 25_000, $cash, 'Bensin'],
                    [9, 'Makan', 30_000, $cash, 'Makan malam'],
                    [12 + $i % 5, ['Belanja', 'Kuliah', 'Ngopi', 'Hiburan'][$i % 4], 45_000 + $i * 5_000, $cash, null],
                    [20, 'Makan', 27_000, $cash, 'Makan siang'],
                ]);
            }
        }
    }

    private function user(string $name, string $email, string $campus, string $major, int $monthsAgo): User
    {
        $user = new User(compact('name', 'email', 'campus', 'major') + ['password' => 'password']);
        $user->forceFill(['created_at' => $this->date($monthsAgo, 1)->setTime(9, 0), 'email_verified_at' => now()])->save();

        return $user;
    }

    private function wallet(User $user, string $name, string $kind, int $initial): Wallet
    {
        return $user->wallets()->create(['name' => $name, 'kind' => $kind, 'initial_balance' => $initial]);
    }

    /** Buat transaksi urut tanggal, lewati yang belum terjadi. $rows: [tanggal, kategori, nominal, dompet, catatan]. */
    private function fill(User $user, int $monthsAgo, array $rows, bool $alert = false): void
    {
        usort($rows, fn ($a, $b) => $a[0] <=> $b[0]);

        foreach ($rows as [$day, $name, $amount, $wallet, $note]) {
            $date = $this->date($monthsAgo, $day);

            if ($date->isFuture()) {
                continue;
            }

            $category = $this->categories[$name];
            $time = min($date->setTime(12, 20), now());
            $transaction = new Transaction([
                'user_id' => $user->id, 'wallet_id' => $wallet->id, 'category_id' => $category->id,
                'type' => $category->type, 'amount' => $amount, 'date' => $date, 'note' => $note,
            ]);
            $transaction->forceFill(['created_at' => $time, 'updated_at' => $time])->save();

            if ($alert && $category->type === 'expense') {
                app(BudgetAlert::class)->check($user, $category->id, $this->month);
                $user->notifications()->where('created_at', '>', $time)->update(['created_at' => $time]);
            }
        }
    }

    private function date(int $monthsAgo, int $day): CarbonImmutable
    {
        $month = $this->month->subMonthsNoOverflow($monthsAgo);

        return $month->setDay(min($day, $month->daysInMonth));
    }
}
