<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentSchedule extends Model
{
    public function calculateInstallments(int $totalAmount, int $numberOfInstallments): float
    {
        // use Guard clause technique to check if the total amount and number of installments are greater than 0 earlier in the code
        if ($numberOfInstallments <= 0 || $totalAmount <= 0) {
            throw new \InvalidArgumentException('The total amount and number of installments must be greater than 0.');
        }
        return $totalAmount / $numberOfInstallments;
    }
}
