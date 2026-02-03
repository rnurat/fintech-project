<?php

namespace App\Shared\Infrastructure;

use App\Shared\Domain\Contracts\HasherInterface;
use Illuminate\Contracts\Hashing\Hasher;

readonly class LaravelHasher implements HasherInterface
{
    public function __construct(
        private Hasher $hasher,
    ) {}

    public function hash(string $plain): string
    {
        return $this->hasher->make($plain);
    }

    public function verify(string $plain, string $hash): bool
    {
        return $this->hasher->check($plain, $hash);
    }
}
