<?php

namespace App\Http\Controllers\Center;

use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class BillingController extends CenterController
{
    public function __invoke(): Response
    {
        $center = $this->center();
        $invoices = DB::table('center_invoices')
            ->where('center_id', $center->id)
            ->orderByDesc('issued_at')
            ->get();
        $payments = DB::table('center_payments')
            ->where('center_id', $center->id)
            ->orderByDesc('paid_at')
            ->get();
        $invoiceCount = $invoices->count();
        $paidAmount = $payments->where('status', 'paid')->sum('amount');
        $outstandingAmount = $invoices->whereIn('status', ['pending', 'unpaid', 'overdue'])->sum('total_amount');

        return response()->view('center.billing', compact(
            'center',
            'invoices',
            'payments',
            'invoiceCount',
            'paidAmount',
            'outstandingAmount'
        ));
    }
}
