<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Carbon\Carbon;

class SubscriptionController extends Controller
{
    public function subscribe(Request $request)
    {
        $request->validate([
            'plan_id' => 'required|exists:plans,id'
        ]);

        $user = auth()->user();
        $plan = Plan::findOrFail($request->plan_id);

        // Deactivate old subscriptions
        Subscription::where('user_id', $user->id)
            ->where('is_active', true)
            ->update(['is_active' => false]);

        $startDate = Carbon::now();
        $endDate = Carbon::now()->addDays($plan->duration_days);

        $subscription = Subscription::create([
            'user_id' => $user->id,
            'plan_id' => $plan->id,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'is_active' => true,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Subscription created successfully',
            'subscription' => $subscription
        ]);
    }

    public function mySubscription()
    {
        $subscription = Subscription::where('user_id', auth()->id())
            ->where('is_active', true)
            ->with('plan')
            ->first();

        return response()->json([
            'status' => true,
            'subscription' => $subscription
        ]);
    }
}