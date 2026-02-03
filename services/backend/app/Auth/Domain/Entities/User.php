<?php

namespace App\Auth\Domain\Entities;

use App\Auth\Domain\VO\NameVO;
use App\Shared\Domain\VO\EmailVO;
use App\Shared\Domain\VO\PasswordVO;
use App\Shared\Domain\VO\UUID;

class User
{
    public function __construct(
        public UUID $id,
        public NameVO $firstName,
        public NameVO $lastName,
        public NameVO $middleName,
        public EmailVO $email,
        public PasswordVO $password,
    ) {}
}
