<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminSupportController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', 'all');

        $query = DB::table('center_support_tickets as t')
            ->leftJoin('centers as c', 'c.id', '=', 't.center_id')
            ->select([
                't.*',
                'c.name as center_name'
            ])
            ->orderByDesc('t.created_at');

        if ($status !== 'all') {
            $query->where('t.status', $status);
        }

        $tickets = $query->paginate(15)->withQueryString();

        $counts = [
            'all'      => DB::table('center_support_tickets')->count(),
            'open'     => DB::table('center_support_tickets')->whereIn('status', ['open', 'pending'])->count(),
            'resolved' => DB::table('center_support_tickets')->whereIn('status', ['resolved', 'closed'])->count(),
        ];

        return view('admin.admin-technical-support', compact('tickets', 'counts', 'status'));
    }

    public function toggleStatus(int $ticket)
    {
        $current = DB::table('center_support_tickets')->where('id', $ticket)->first();
        if ($current) {
            $newStatus = in_array($current->status, ['resolved', 'closed']) ? 'open' : 'resolved';
            DB::table('center_support_tickets')->where('id', $ticket)->update([
                'status' => $newStatus,
                'updated_at' => now(),
            ]);
        }

        return back()->with('success', 'تم تحديث حالة تذكرة الدعم بنجاح');
    }
}