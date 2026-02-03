<?php

namespace App\Auth\Infrastructure;

use App\Auth\Domain\Contracts\TokenIssuer as TokenIssuerInterface;
use App\Auth\Domain\Contracts\UserRepository;
use Illuminate\Support\ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(UserRepository::class, EloquentUserRepository::class);

        $this->app->bind(TokenIssuerInterface::class, TokenIssuer::class);
    }
}
