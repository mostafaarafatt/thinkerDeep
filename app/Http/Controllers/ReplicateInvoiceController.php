<?php

namespace App\Http\Controllers;

use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use App\Models\Invoice;
use Illuminate\Support\Carbon;

class ReplicateInvoiceController extends Controller
{
    public function replicate(Request $request, $id)
    {
        $request->validate([
            'count' => 'required|integer',
        ]);

        $invoice = Invoice::findOrFail($id);
        $count = $request->input('count');
        $dayBetween = $request->input('day_between');
        $created = [];
        $baseDate = CarbonImmutable::parse($invoice->due_date);

        for ($i = 1; $i <= $count; $i++) {
            $newInvoice = $invoice->replicate();
            $newInvoice->due_date = $baseDate->copy()->addDays($i * $dayBetween);
            $newInvoice->save();
            $created[] = $newInvoice;
        }

        return response()->json([
            'message' => "$count invoices replicated successfully.",
            'invoices' => $created
        ]);
    }
}
