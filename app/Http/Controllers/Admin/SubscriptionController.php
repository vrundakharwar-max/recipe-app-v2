<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    public function index()
    {
        $users = User::with([
            'subscription.plan'
        ])
        ->where('role', 'user')
        ->latest()
        ->get();

        $plans = SubscriptionPlan::where(
            'status',
            1
        )->get();

        return view(
            'admin.subscriptions.index',
            compact(
                'users',
                'plans'
            )
        );
    }

    public function activate(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'subscription_plan_id' => 'required'
        ]);

        $plan = SubscriptionPlan::findOrFail(
            $request->subscription_plan_id
        );

        Subscription::updateOrCreate(

            [
                'user_id' => $request->user_id
            ],

            [
                'subscription_plan_id' => $plan->id,

                'status' => 'active',

                'starts_at' => now(),

                'ends_at' => now()->addDays(
                    $plan->duration_days
                ),

                'amount' => $plan->price
            ]
        );

        return back()->with(
            'success',
            'Subscription Activated Successfully'
        );
    }

    public function expire($id)
    {
        $subscription = Subscription::where(
            'user_id',
            $id
        )->first();

        if ($subscription) {

            $subscription->update([
                'status' => 'expired'
            ]);
        }

        return back()->with(
            'success',
            'Subscription Expired Successfully'
        );
    }

    public function history()
    {
        $subscriptions = Subscription::with([
            'user',
            'plan'
        ])
        ->latest()
        ->paginate(10);

        return view(
            'admin.subscriptions.history',
            compact('subscriptions')
        );
    }
}