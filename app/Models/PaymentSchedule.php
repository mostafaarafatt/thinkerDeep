<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentSchedule extends Model
{
    public function calculateInstallments(int $totalAmount, int $numberOfInstallments): float
    {
        return $totalAmount / $numberOfInstallments;
    }
}
