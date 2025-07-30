<?php

namespace App\Http\Controllers;

use App\Data\InvoiceInterestSimulation;
use App\Models\Invoice;
use Carbon\CarbonImmutable;

class InvoiceInterestSimulateController extends Controller
{
    public function simulateInterest($id)
    {
        $invoice = Invoice::findOrFail($id);
        $referenceDate = CarbonImmutable::now();
        $monthlyInterestRate = 0.02;

        $simulation = InvoiceInterestSimulation::fromInvoice(
            invoice: $invoice,
            referenceDate: $referenceDate,
            monthlyInterestRate: $monthlyInterestRate
        );

        return response()->json($simulation->toArray());
    }

}
