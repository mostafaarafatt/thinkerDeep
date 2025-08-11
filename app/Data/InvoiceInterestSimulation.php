<?php

declare(strict_types=1);

namespace App\Data;

use App\Models\Invoice;
use Carbon\CarbonImmutable;

class InvoiceInterestSimulation
{
    private function __construct(
        private readonly Invoice $invoice,
        public CarbonImmutable   $referenceDate,
        public float             $monthlyInterestRate
    )
    {
    }

    public static function fromInvoice(Invoice $invoice, CarbonImmutable $referenceDate, float $monthlyInterestRate): self
    {
        return new self(
            invoice: $invoice,
            referenceDate: $referenceDate,
            monthlyInterestRate: $monthlyInterestRate
        );
    }

    public function toArray()
    {
        return [
            'due_date' => $this->invoice->due_date,
            'reference_date' => $this->referenceDate,
            'elapsed_days' => $this->elapsedDays(),
            'monthly_interest_rate' => $this->monthlyInterestRate,
            'total_interest' => $this->totalInterest()
        ];
    }

    public function elapsedDays(): float
    {
        $due_date = CarbonImmutable::parse($this->invoice->due_date);
        return $due_date->diffInDays($this->referenceDate, false);
    }

    public function totalInterest(): float|int
    {
        return max(0, $this->elapsedDays()) * $this->dailyInterestRate() * $this->invoice->total_amount;
    }

    public function dailyInterestRate(): float
    {
        return $this->monthlyInterestRate / 30;
    }
}
