<?php

declare(strict_types=1);

namespace App;


use NumberFormatter;

readonly class Money
{
    public function __construct(
        public int $amountInCents
    )
    {
        if ($this->amountInCents <= 0) {
            throw new \InvalidArgumentException('Amount must be greater than 0');
        }
    }

    public static function fromMajor(int|float|string $amountInCents): self
    {
        return new self(
            amountInCents: (int)($amountInCents * 100)
        );
    }

    public function major(): float
    {
        return (float) ($this->amountInCents / 100);
    }

    public function formattedMajor(): string
    {
        $formatted = new NumberFormatter('en_us', NumberFormatter::CURRENCY);
        return $formatted->formatCurrency($this->major(), 'USD');
    }


}
