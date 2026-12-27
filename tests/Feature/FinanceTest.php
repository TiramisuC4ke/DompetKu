<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use App\Services\FinanceSummary;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

/** Skenario 1 sampai 4 dari dokumen persona, beserta aturan hitungnya. */
class FinanceTest extends TestCase
{
    use RefreshDatabase;

    private function newUser(): User
    {
        $this->travelTo('2026-12-18 12:20:00');
        $this->seed(DatabaseSeeder::class);
        $user = User::factory()->create();
        $user->wallets()->create(['name' => 'Tunai', 'kind' => 'cash', 'initial_balance' => 100_000]);
        $this->actingAs($user);

        return $user;
    }

    private function record(User $user, string $category, string $amount, string $date = '2026-12-18')
    {
        $category = Category::firstWhere('name', $category);

        return $this->post('/transaksi', [
            'type' => $category->type, 'amount' => $amount, 'category_id' => $category->id,
            'wallet_id' => $user->wallets()->first()->id, 'date' => $date, 'note' => 'nasi + es teh',
        ]);
    }

    private function balance(User $user): int
    {
        return app(FinanceSummary::class)->wallets($user)->sum('balance');
    }

    public function test_scenario_1_expense_updates_balance_and_budget(): void
    {
        $user = $this->newUser();
        $food = Category::firstWhere('name', 'Makan');
        $this->put('/budget', ['bulan' => '2026-12', 'limits' => [$food->id => '800.000'], 'alerts' => [$food->id => 20]])->assertSessionHas('status');

        $this->record($user, 'Makan', '15.000')->assertSessionHas('status', 'Tersimpan. Sisa budget Makan Rp785.000.');

        $this->assertSame(85_000, $this->balance($user));
        $this->get('/beranda')->assertSee('Rp85.000')->assertSee('Sisa Rp785.000');
    }

    public function test_scenario_2_budget_alert_is_sent_once(): void
    {
        $user = $this->newUser();
        $food = Category::firstWhere('name', 'Makan');
        $this->put('/budget', ['bulan' => '2026-12', 'limits' => [$food->id => '800.000'], 'alerts' => [$food->id => 20]]);

        $this->record($user, 'Makan', '639.999');
        $this->assertSame(0, $user->notifications()->count());

        $this->record($user, 'Makan', '1')->assertSessionHas('warning');
        $this->record($user, 'Makan', '10.000');
        $this->assertSame(1, $user->notifications()->count());
        $this->assertSame('Budget Makan tinggal 20%', $user->notifications()->first()->data['title']);

        // Pengeluaran bulan lain tidak memengaruhi budget bulan ini.
        $this->record($user, 'Makan', '500.000', '2026-11-30');
        $budget = app(FinanceSummary::class)->budgets($user, now()->startOfMonth())->first();
        $this->assertSame(650_000, $budget->spent);
    }

    public function test_scenario_3_freelance_income_then_deposit_reaches_60_percent(): void
    {
        $this->travelTo('2026-12-25 10:00:00');
        $this->seed(DatabaseSeeder::class);
        $raka = User::firstWhere('email', 'raka@dompetku.test');
        $this->actingAs($raka);
        $ewallet = $raka->wallets()->firstWhere('name', 'DANA');
        $before = $this->balance($raka);

        $this->post('/transaksi', ['type' => 'income', 'amount' => '750.000', 'date' => '2026-12-25', 'wallet_id' => $ewallet->id,
            'category_id' => Category::firstWhere('name', 'Freelance')->id])->assertSessionHas('status');
        $goal = $raka->savingsGoals()->first();
        $this->post("/budget/tabungan/{$goal->id}/setoran", ['amount' => '250.000', 'wallet_id' => $ewallet->id])
            ->assertSessionHas('status', 'Setoran masuk. Wisuda sekarang 60% tercapai.');

        $this->assertSame($before + 500_000, $this->balance($raka));

        $this->delete("/budget/tabungan/{$goal->id}/setoran/{$goal->deposits()->latest('id')->first()->id}");
        $this->assertSame($before + 750_000, $this->balance($raka));
    }

    public function test_scenario_4_report_shows_coffee_up_30_percent_and_exports_pdf(): void
    {
        $this->travelTo('2026-12-25 10:00:00');
        $this->seed(DatabaseSeeder::class);
        $this->actingAs(User::firstWhere('email', 'raka@dompetku.test'));

        $this->get('/laporan')->assertOk()->assertSee('Ngopi naik 30%')->assertSee('1–25 November 2026');
        $pdf = $this->get('/laporan/pdf?bulan=2026-12')->assertOk()->assertDownload('Laporan-DompetKu-2026-12.pdf');
        $this->assertStringStartsWith('%PDF', $pdf->getContent());
    }

    public function test_deposit_cannot_exceed_wallet_balance(): void
    {
        $user = $this->newUser();
        $goal = $user->savingsGoals()->create(['name' => 'Laptop', 'target' => 1_000_000]);
        $this->post("/budget/tabungan/{$goal->id}/setoran", ['amount' => '100.001', 'wallet_id' => $user->wallets()->first()->id])
            ->assertSessionHasErrorsIn("deposit{$goal->id}", 'amount');
        $this->assertSame(0, $goal->deposits()->count());
    }

    public function test_invalid_amounts_dates_and_categories_are_rejected(): void
    {
        $user = $this->newUser();

        foreach (['0', '-15000', '15.5', 'abc', '15,50', ''] as $amount) {
            $this->record($user, 'Makan', $amount)->assertSessionHasErrorsIn('transaction', 'amount');
        }

        $this->record($user, 'Makan', '1000', '2026-12-19')->assertSessionHasErrorsIn('transaction', 'date');
        $this->post('/transaksi', ['type' => 'income', 'amount' => 1000, 'date' => '2026-12-18', 'wallet_id' => $user->wallets()->first()->id,
            'category_id' => Category::firstWhere('name', 'Makan')->id])->assertSessionHasErrorsIn('transaction', 'category_id');
        $this->assertSame(0, $user->transactions()->count());
    }

    public function test_edit_and_delete_restore_balance(): void
    {
        $user = $this->newUser();
        $this->record($user, 'Makan', '15.000');
        $transaction = $user->transactions()->first();

        $this->put("/transaksi/{$transaction->id}", ['type' => 'expense', 'amount' => '20.000', 'date' => '2026-12-18',
            'category_id' => $transaction->category_id, 'wallet_id' => $transaction->wallet_id])->assertRedirect("/transaksi/{$transaction->id}");
        $this->assertSame(80_000, $this->balance($user));

        $this->delete("/transaksi/{$transaction->id}")->assertRedirect('/transaksi');
        $this->assertSame(100_000, $this->balance($user));
    }

    public function test_clearing_a_limit_removes_the_budget(): void
    {
        $user = $this->newUser();
        $food = Category::firstWhere('name', 'Makan');
        $this->put('/budget', ['bulan' => '2026-12', 'limits' => [$food->id => '800.000']]);
        $this->assertSame(1, $user->budgets()->count());
        $this->put('/budget', ['bulan' => '2026-12', 'limits' => [$food->id => '']]);
        $this->assertSame(0, $user->budgets()->count());
    }

    public function test_used_wallet_cannot_be_deleted(): void
    {
        $user = $this->newUser();
        $this->record($user, 'Makan', '15.000');
        $this->delete('/dompet/'.$user->wallets()->first()->id)->assertSessionHas('warning');
        $this->assertSame(1, $user->wallets()->count());
    }

    public function test_profile_photo_is_private_and_password_can_change(): void
    {
        Storage::fake('local');
        $user = $this->newUser();
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');

        $this->put('/profil', ['name' => 'Nama Baru', 'email' => $user->email, 'photo' => UploadedFile::fake()->createWithContent('foto.png', $png)])
            ->assertSessionHasNoErrors();
        $this->assertSame('Nama Baru', $user->fresh()->name);
        $this->get('/profil/foto')->assertOk()->assertHeader('content-type', 'image/png');

        $this->put('/profil/sandi', ['current_password' => 'salah', 'password' => 'sandibaru1', 'password_confirmation' => 'sandibaru1'])
            ->assertSessionHasErrorsIn('password', 'current_password');
        $this->put('/profil/sandi', ['current_password' => 'password', 'password' => 'sandibaru1', 'password_confirmation' => 'sandibaru1'])
            ->assertSessionHas('status');
    }

    /** Data contoh harus tetap masuk akal kapan pun dibuat, termasuk awal bulan dan Februari. */
    #[TestWith(['2027-01-01 08:00:00'])]
    #[TestWith(['2027-02-28 08:00:00'])]
    #[TestWith(['2027-03-31 23:00:00'])]
    public function test_demo_data_works_on_any_day(string $now): void
    {
        $this->travelTo($now);
        $this->seed(DatabaseSeeder::class);
        $this->assertSame(0, Transaction::where('date', '>', now())->count());

        foreach (User::where('role', 'user')->get() as $user) {
            foreach (app(FinanceSummary::class)->wallets($user) as $wallet) {
                $this->assertGreaterThanOrEqual(0, $wallet->balance, "{$user->name} {$wallet->name}");
            }
        }

        $this->actingAs(User::firstWhere('email', 'dina@dompetku.test'));
        $this->get('/beranda')->assertOk();
        $this->get('/laporan')->assertOk();
    }
}
