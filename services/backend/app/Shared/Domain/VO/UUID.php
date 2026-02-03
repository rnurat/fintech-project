<?php

namespace App\Shared\Domain\VO;

use App\Shared\Domain\Contracts\ValueObject;
use InvalidArgumentException;
use Random\RandomException;
use Stringable;

class UUID implements ValueObject, Stringable
{
    private string $value;

    public function __construct(string $value)
    {
        if (! preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[1-5][0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/i', $value)) {
            throw new InvalidArgumentException('Value is not a valid UUID');
        }

        $this->value = $value;
    }

    public function __toString(): string
    {
        return $this->value();
    }

    /**
     * @throws RandomException
     */
    public static function generate(): self
    {
        $data    = random_bytes(16);
        $data[6] = chr(ord($data[6]) & 0x0F | 0x40);
        $data[8] = chr(ord($data[8]) & 0x3F | 0x80);

        $uuid = vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));

        return new self($uuid);
    }

    public function value(): string
    {
        return $this->value;
    }
}
