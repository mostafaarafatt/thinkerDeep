<?php

namespace App\Http\Controllers;

use App\Data\InvoiceInterestSimulation;
use App\Models\Invoice;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;

class InvoiceInterestSimulateController extends Controller
{
    public function simulateInterest($id)
    {
        $invoice = Invoice::findOrFail($id);
        $dueDate = $invoice->due_date;
        $referenceDate = CarbonImmutable::now();
        $elapsedDays = $dueDate->diffInDays($referenceDate, false);
        $monthlyInterestRate = 0.02;
        $dailyInterestRate = $monthlyInterestRate / 30;
        $totalInterest = max(0, $elapsedDays) * $dailyInterestRate * $invoice->total_amount;

        $simulation = new InvoiceInterestSimulation(
            dueDate: $dueDate,
            referenceDate: $referenceDate,
            elapsedDays: $elapsedDays,
            monthlyInterestRate: $monthlyInterestRate,
            totalInterest: $totalInterest
        );

        return response()->json($simulation->toArray());
    }

}
