<?php

namespace App\Auth\Application\UseCases\SignUp;

class SignUpOutput
{
    public function __construct(
        public string $token,
    ) {}
}
