<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        return response()->json([
            'status' => true,
            'message' => 'Welcome Admin Dashboard',
            'data' => [
                'total_users' => \App\Models\User::count(),
            ]
        ]);
    }

    public function revenue()
    {
        $totalRevenue = \App\Models\Invoice::where('status', 'paid')->sum('amount');
        $totalInvoices = \App\Models\Invoice::count();
        $paidInvoices = \App\Models\Invoice::where('status', 'paid')->count();

        return response()->json([
            'status' => true,
            'data' => [
                'total_revenue' => $totalRevenue,
                'total_invoices' => $totalInvoices,
                'paid_invoices' => $paidInvoices,
            ]
        ]);
    }
}
