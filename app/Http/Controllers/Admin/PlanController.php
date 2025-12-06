<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use Illuminate\Http\Request;

class PlanController extends Controller
{
    public function index()
    {
        $plans = Plan::latest()->paginate(20);
        return view('admin.plans.index', compact('plans'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'key' => 'required|string|unique:plans,key',
            'name' => 'required|string',
            'amount' => 'required|integer|min:50',
            'currency' => 'required|string',
            'interval' => 'required|string',
            'stripe_price_id' => 'required|string',
        ]);

        Plan::create([
            'key' => $data['key'],
            'name' => $data['name'],
            'amount' => $data['amount'],
            'currency' => $data['currency'],
            'interval' => $data['interval'],
            'stripe_price_id' => $data['stripe_price_id'],
            'active' => true,
        ]);

        return back()->with('status', 'Plan added');
    }

    public function toggle(Plan $plan)
    {
        $plan->update(['active' => !$plan->active]);
        return back()->with('status', 'Plan updated');
    }
}
