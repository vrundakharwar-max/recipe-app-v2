<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SubscriptionPlan;
use Illuminate\Http\Request;

class SubscriptionPlanController extends Controller
{
    public function index()
    {
        $plans = SubscriptionPlan::latest()->get();

        return view(
            'admin.subscription-plans.index',
            compact('plans')
        );
    }

    public function create()
    {
        return view('admin.subscription-plans.create');
    }

    public function store(Request $request)
    {
        SubscriptionPlan::create([
            'name' => $request->name,
            'price' => $request->price,
            'duration_days' => $request->duration_days,
            'description' => $request->description,
            'status' => $request->status
        ]);

        return redirect()
            ->route('subscription-plans.index')
            ->with('success','Plan Added Successfully');
    }

    public function edit($id)
    {
        $plan = SubscriptionPlan::findOrFail($id);

        return view(
            'admin.subscription-plans.edit',
            compact('plan')
        );
    }

    public function update(Request $request, $id)
    {
        $plan = SubscriptionPlan::findOrFail($id);

        $plan->update([
            'name' => $request->name,
            'price' => $request->price,
            'duration_days' => $request->duration_days,
            'description' => $request->description,
            'status' => $request->status
        ]);

        return redirect()
            ->route('subscription-plans.index')
            ->with('success','Plan Updated Successfully');
    }

    public function destroy($id)
    {
        SubscriptionPlan::findOrFail($id)->delete();

        return redirect()
            ->route('subscription-plans.index')
            ->with('success','Plan Deleted Successfully');
    }
}