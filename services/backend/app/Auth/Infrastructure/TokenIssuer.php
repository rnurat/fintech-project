<?php

namespace App\Auth\Infrastructure;

use App\Auth\Domain\Contracts\TokenIssuer as TokenGeneratorInterface;
use App\Auth\Domain\Entities\User;
use App\Shared\Infrastructure\Models\EloquentUser;

class TokenIssuer implements TokenGeneratorInterface
{
    public function issue(User $user): string
    {
        $user = EloquentUser::query()->firstWhere('email', $user->email->value());

        return $user->createToken('auth')->plainTextToken;
    }
}
