<?php

declare(strict_types=1);

namespace Tests\Unit;
use Illuminate\Foundation\Testing\TestCase;

class PaymentScheduleTest extends TestCase
{
    public function test_it_can_calculate_installments()
    {
        $paymentSchedule = new \App\Models\PaymentSchedule();

        $amount = $paymentSchedule->calculateInstallments(
            totalAmount: 1000,
            numberOfInstallments: -4
        );

        $this->assertEquals(250.0, $amount);
    }
}
