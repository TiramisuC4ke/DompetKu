<?php

namespace Tests\Feature;

use App\Models\Transaction;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo('2026-12-25 10:00:00');
        $this->seed(DatabaseSeeder::class);
    }

    private function user(string $name): User
    {
        return User::firstWhere('email', "{$name}@dompetku.test");
    }

    public function test_login_goes_to_the_home_of_each_role(): void
    {
        $this->post('/masuk', ['email' => 'dina@dompetku.test', 'password' => 'password'])->assertRedirect('/beranda');
        $this->post('/keluar')->assertRedirect('/masuk');
        $this->post('/masuk', ['email' => 'admin@dompetku.test', 'password' => 'password'])->assertRedirect('/admin');
    }

    public function test_wrong_password_and_inactive_account_are_rejected(): void
    {
        $this->post('/masuk', ['email' => 'dina@dompetku.test', 'password' => 'salah'])->assertSessionHasErrors('email');
        $this->post('/masuk', ['email' => 'bagas@dompetku.test', 'password' => 'password'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_login_is_throttled(): void
    {
        foreach (range(1, 5) as $i) {
            $this->post('/masuk', ['email' => 'dina@dompetku.test', 'password' => 'salah']);
        }

        $this->post('/masuk', ['email' => 'dina@dompetku.test', 'password' => 'password'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_register_creates_a_regular_user_with_a_wallet(): void
    {
        $this->post('/daftar', [
            'name' => 'Pengguna Baru', 'email' => 'baru@contoh.id', 'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123', 'role' => 'admin',
        ])->assertRedirect('/beranda');

        $user = User::firstWhere('email', 'baru@contoh.id');
        $this->assertSame('user', $user->role);
        $this->assertSame(1, $user->wallets()->count());

        foreach (['/beranda', '/transaksi', '/budget', '/budget/atur', '/budget/tabungan', '/laporan', '/laporan/pdf', '/profil', '/notifikasi'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_roles_cannot_open_each_others_pages(): void
    {
        $this->get('/beranda')->assertRedirect('/masuk');
        $this->actingAs($this->user('dina'))->get('/admin')->assertForbidden();
        $this->get('/admin/pengguna')->assertForbidden();
        $this->actingAs($this->user('admin'))->get('/beranda')->assertForbidden();
        $this->get('/transaksi')->assertForbidden();
    }

    public function test_open_session_ends_when_account_is_deactivated(): void
    {
        $dina = $this->user('dina');
        $this->actingAs($dina)->get('/beranda')->assertOk();
        $dina->forceFill(['is_active' => false])->save();
        $this->get('/beranda')->assertRedirect('/masuk');
        $this->assertGuest();
    }

    public function test_user_cannot_touch_data_of_another_user(): void
    {
        $raka = $this->user('raka');
        $transaction = $raka->transactions()->first();
        $goal = $raka->savingsGoals()->first();
        $wallet = $raka->wallets()->first();
        $dina = $this->user('dina');
        $this->actingAs($dina);

        $own = ['type' => 'expense', 'amount' => 1000, 'date' => '2026-12-01',
            'category_id' => $dina->transactions()->firstWhere('type', 'expense')->category_id];

        $this->get("/transaksi/{$transaction->id}")->assertNotFound();
        $this->put("/transaksi/{$transaction->id}", $own + ['wallet_id' => $dina->wallets()->first()->id])->assertNotFound();
        $this->delete("/transaksi/{$transaction->id}")->assertNotFound();
        $this->post('/transaksi', $own + ['wallet_id' => $wallet->id])->assertSessionHasErrorsIn('transaction', 'wallet_id');
        $this->post("/budget/tabungan/{$goal->id}/setoran", ['amount' => 1000, 'wallet_id' => $wallet->id])->assertNotFound();
        $this->delete("/budget/tabungan/{$goal->id}")->assertNotFound();
        $this->delete("/budget/tabungan/{$dina->savingsGoals()->first()->id}/setoran/{$goal->deposits()->first()->id}")->assertNotFound();
        $this->put("/dompet/{$wallet->id}", ['name' => 'x', 'kind' => 'cash'])->assertNotFound();
        $this->delete("/dompet/{$wallet->id}")->assertNotFound();

        $this->assertNotNull(Transaction::find($transaction->id));
    }

    public static function pages(): array
    {
        return [
            'dina' => ['dina', ['/beranda', '/transaksi', '/transaksi?jenis=expense&bulan=2026-11&q=makan', '/transaksi/tambah', '/budget', '/budget?bulan=2026-10', '/budget/atur?bulan=2027-01', '/budget/tabungan?setor=150000', '/laporan', '/laporan?bulan=2026-10', '/laporan?bulan=ngawur', '/profil', '/notifikasi']],
            'raka' => ['raka', ['/beranda', '/transaksi', '/budget', '/budget/tabungan', '/laporan', '/profil', '/notifikasi']],
            'admin' => ['admin', ['/admin', '/admin/pengguna', '/admin/pengguna?q=dina&status=aktif', '/admin/kategori', '/profil']],
        ];
    }

    #[DataProvider('pages')]
    public function test_pages_render(string $name, array $urls): void
    {
        $this->actingAs($this->user($name));

        foreach ($urls as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_admin_manages_users_without_seeing_their_money(): void
    {
        $dina = $this->user('dina');
        $this->actingAs($this->user('admin'));

        $this->get("/admin/pengguna/{$dina->id}")->assertOk()->assertSee('Dina Ayu Lestari')->assertDontSee('Rp');
        $this->put("/admin/pengguna/{$dina->id}/status")->assertRedirect();
        $this->assertFalse($dina->fresh()->is_active);
        $this->put("/admin/pengguna/{$dina->id}/status");

        $password = $this->put("/admin/pengguna/{$dina->id}/sandi")->getSession()->get('temporary_password');
        $this->post('/keluar');
        $this->post('/masuk', ['email' => $dina->email, 'password' => $password])->assertRedirect('/beranda');
    }

    public function test_admin_accounts_are_not_manageable(): void
    {
        $admin = $this->user('admin');
        $this->actingAs($admin)->put("/admin/pengguna/{$admin->id}/status")->assertNotFound();
        $this->assertTrue($admin->fresh()->is_active);
    }

    public function test_admin_manages_categories(): void
    {
        $this->actingAs($this->user('admin'));
        $data = ['type' => 'expense', 'name' => 'Laundry', 'icon' => 'shirt', 'color' => '#6A4CE2'];

        $this->post('/admin/kategori', $data)->assertSessionHas('status');
        $this->assertDatabaseHas('categories', ['name' => 'Laundry', 'is_active' => true]);
        $this->post('/admin/kategori', $data)->assertSessionHasErrorsIn('category', 'name');
        $this->post('/admin/kategori', ['color' => 'red;}', 'name' => 'Lain'] + $data)->assertSessionHasErrorsIn('category', 'color');
    }
}
