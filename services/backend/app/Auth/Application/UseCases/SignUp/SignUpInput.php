<?php

namespace App\Auth\Application\UseCases\SignUp;

class SignUpInput
{
    public function __construct(
        public string $firstName,
        public string $lastName,
        public string $middleName,
        public string $email,
        public string $password,
    ) {}
}
