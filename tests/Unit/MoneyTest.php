<?php

declare(strict_types=1);

namespace Tests\Unit;
use App\Money;
use Illuminate\Foundation\Testing\TestCase;

class MoneyTest extends TestCase
{
    public function test_it_creates_a_money_instance_from_major()
    {
        $money = Money::fromMajor(10);
        $this->assertEquals(1000, $money->amountInCents);

        $money = Money::fromMajor(10.5);
        $this->assertEquals(1050, $money->amountInCents);

        $money = Money::fromMajor(10.50);
        $this->assertEquals(1050, $money->amountInCents);

        $money = Money::fromMajor('10.50');
        $this->assertEquals(1050, $money->amountInCents);
    }

    public function test_it_requires_the_amount_to_be_greater_than_zero()
    {
        $this->expectException(\InvalidArgumentException::class);
        Money::fromMajor(0);
    }

    public function test_it_does_not_accept_negative_amount()
    {
        $this->expectException(\InvalidArgumentException::class);
        Money::fromMajor(-10);
    }

    public function test_it_formats_major()
    {
        $money = Money::fromMajor(10.99);

        $this->assertEquals(10.99, $money->major());
        $this->assertEquals('$10.99', $money->formattedMajor());
    }


}
