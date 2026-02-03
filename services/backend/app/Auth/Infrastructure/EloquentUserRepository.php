<?php

namespace App\Auth\Infrastructure;

use App\Auth\Domain\Contracts\UserRepository;
use App\Auth\Domain\Entities\User;
use App\Auth\Domain\VO\NameVO;
use App\Shared\Domain\VO\EmailVO;
use App\Shared\Domain\VO\PasswordVO;
use App\Shared\Domain\VO\UUID;
use App\Shared\Infrastructure\Models\EloquentUser;

class EloquentUserRepository implements UserRepository
{
    public function findByEmail(EmailVO $email): ?User
    {
        /** @var EloquentUser $user */
        $user = EloquentUser::query()->firstWhere('email', $email->value());

        return $user ? $this->toDomainUser($user) : null;
    }

    public function existsByEmail(EmailVO $email): bool
    {
        return EloquentUser::query()->where('email', $email->value())->exists();
    }

    public function save(User $user): bool
    {
        $eloquent = new EloquentUser();

        $eloquent->id          = $user->id->value();
        $eloquent->first_name  = $user->firstName->value();
        $eloquent->last_name   = $user->lastName->value();
        $eloquent->middle_name = $user->middleName->value();
        $eloquent->email       = $user->email->value();
        $eloquent->password    = $user->password->value();

        return $eloquent->save();
    }

    private function toDomainUser(EloquentUser $user): User
    {
        return new User(
            new UUID($user->id),
            new NameVO($user->first_name),
            new NameVO($user->last_name),
            new NameVO($user->middle_name),
            new EmailVO($user->email),
            new PasswordVO($user->password),
        );
    }
}
