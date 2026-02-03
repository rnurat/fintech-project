<?php

namespace App\Shared\Domain\Contracts;

interface HasherInterface
{
    public function hash(string $plain): string;

    public function verify(string $plain, string $hash): bool;
}
