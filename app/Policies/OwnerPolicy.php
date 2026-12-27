<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\Response;
use Illuminate\Database\Eloquent\Model;

/** Data keuangan hanya milik pemiliknya. Data orang lain dijawab 404 agar keberadaannya tidak bocor. */
class OwnerPolicy
{
    public function own(User $user, Model $model): Response
    {
        return (int) $model->getAttribute('user_id') === $user->id ? Response::allow() : Response::denyAsNotFound();
    }
}
