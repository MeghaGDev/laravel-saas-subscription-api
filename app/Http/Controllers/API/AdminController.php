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
}