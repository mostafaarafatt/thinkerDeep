<?php

namespace App\Data;

use Carbon\CarbonImmutable;

class InvoiceInterestSimulation
{
    public function __construct(
        public CarbonImmutable $dueDate,
        public CarbonImmutable $referenceDate,
        public int $elapsedDays,
        public float $monthlyInterestRate,
        public float $totalInterest
    )
    {
    }

    public function toArray()
    {
        return [
            'due_date' => $this->dueDate,
            'reference_date' => $this->referenceDate,
            'elapsed_days' => $this->elapsedDays,
            'monthly_interest_rate' => $this->monthlyInterestRate,
            'total_interest' => $this->totalInterest
        ];
    }
}
