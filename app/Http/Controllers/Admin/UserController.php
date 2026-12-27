<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->string('q'));
        $status = in_array($request->query('status'), ['aktif', 'nonaktif'], true) ? $request->query('status') : null;

        return view('admin.users.index', [
            'q' => $q,
            'status' => $status,
            'users' => User::where('role', 'user')
                ->when($q !== '', fn ($query) => $query->where(fn ($query) => $query
                    ->whereLike('name', "%{$q}%")->orWhereLike('email', "%{$q}%")->orWhereLike('campus', "%{$q}%")))
                ->when($status, fn ($query) => $query->where('is_active', $status === 'aktif'))
                ->withCount('transactions')->latest()->latest('id')->paginate(15)->withQueryString(),
        ]);
    }

    public function show(User $user): View
    {
        $this->onlyMembers($user);

        return view('admin.users.show', [
            'member' => $user->loadCount(['transactions', 'wallets', 'savingsGoals', 'budgets']),
            'lastRecorded' => $user->transactions()->latest()->first()?->created_at,
        ]);
    }

    public function toggle(User $user): RedirectResponse
    {
        $this->onlyMembers($user);
        $user->forceFill(['is_active' => ! $user->is_active])->save();

        return redirect()->route('admin.users.show', $user)->with('status', $user->is_active
            ? "Akun {$user->name} aktif kembali."
            : "Akun {$user->name} dinonaktifkan. Pengguna tidak bisa masuk sampai diaktifkan lagi.");
    }

    public function resetPassword(User $user): RedirectResponse
    {
        $this->onlyMembers($user);
        $password = Str::password(10, symbols: false);

        $user->forceFill(['password' => $password, 'remember_token' => Str::random(60)])->save();
        DB::table('sessions')->where('user_id', $user->id)->delete();

        return redirect()->route('admin.users.show', $user)->with('temporary_password', $password);
    }

    private function onlyMembers(User $user): void
    {
        abort_if($user->isAdmin(), 404);
    }
}
