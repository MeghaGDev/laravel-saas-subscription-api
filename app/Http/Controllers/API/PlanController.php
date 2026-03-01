<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use Illuminate\Http\Request;

class PlanController extends Controller
{
    // GET all plans
    public function index()
    {
        return response()->json([
            'status' => true,
            'plans' => Plan::all()
        ]);
    }

    // CREATE plan (Admin only)
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'price' => 'required|numeric',
            'duration_days' => 'required|integer'
        ]);

        $plan = Plan::create($request->all());

        return response()->json([
            'status' => true,
            'message' => 'Plan created successfully',
            'plan' => $plan
        ]);
    }

    // SHOW single plan
    public function show($id)
    {
        $plan = Plan::findOrFail($id);

        return response()->json([
            'status' => true,
            'plan' => $plan
        ]);
    }

    // UPDATE plan
    public function update(Request $request, $id)
    {
        $plan = Plan::findOrFail($id);

        $plan->update($request->all());

        return response()->json([
            'status' => true,
            'message' => 'Plan updated',
            'plan' => $plan
        ]);
    }

    // DELETE plan
    public function destroy($id)
    {
        Plan::findOrFail($id)->delete();

        return response()->json([
            'status' => true,
            'message' => 'Plan deleted'
        ]);
    }
}