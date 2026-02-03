<?php

namespace App\Shared\Domain\VO;

use App\Shared\Domain\Contracts\ValueObject;
use InvalidArgumentException;
use Stringable;

class PasswordVO implements ValueObject, Stringable
{
    private string $value;

    public function __construct(string $value)
    {
        if ('' === $value) {
            throw new InvalidArgumentException('Password hash cannot be empty');
        }

        $info = password_get_info($value);

        if (0 === $info['algo']) {
            throw new InvalidArgumentException('Invalid password hash format');
        }

        $this->value = $value;
    }

    public function __toString(): string
    {
        return $this->value();
    }

    public function value(): string
    {
        return $this->value;
    }
}
