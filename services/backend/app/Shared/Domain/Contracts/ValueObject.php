<?php

namespace App\Shared\Domain\Contracts;

interface ValueObject
{
    public function value(): mixed;
}
