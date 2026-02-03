<?php

namespace App\Auth\Domain\Contracts;

use App\Auth\Domain\Entities\User;
use App\Shared\Domain\VO\EmailVO;

interface UserRepository
{
    public function findByEmail(EmailVO $email): ?User;

    public function existsByEmail(EmailVO $email): bool;

    public function save(User $user): bool;
}
