<?php

namespace App\Auth\Domain\VO;

use App\Shared\Domain\Contracts\ValueObject;
use InvalidArgumentException;
use Stringable;

class NameVO implements ValueObject, Stringable
{
    public string $value;

    public function __construct(string $value)
    {
        if (empty($value)) {
            throw new InvalidArgumentException('Name cannot be empty.');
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
