<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Razorpay\Api\Api;
use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use App\Models\Payment;
use App\Models\Coupon;
use Illuminate\Support\Facades\Mail;
use App\Mail\SubscriptionActivatedMail;

class SubscriptionController extends Controller
{
    public function plans()
    {
        $plans = SubscriptionPlan::where(
            'status',
            1
        )
        ->orderBy('price')
        ->get();

        return view(
            'user.subscription.plans',
            compact('plans')
        );
    }
public function pay(Request $request)
{
    $existingSubscription = Subscription::where(
        'user_id',
        auth()->id()
    )
    ->where('ends_at', '>', now())
    ->first();

    if ($existingSubscription) {

        return redirect()
            ->route('subscription.plans')
            ->with(
                'error',
                'Your current subscription is active until '
                . \Carbon\Carbon::parse(
                    $existingSubscription->ends_at
                )->format('d M Y')
                . '. You can renew after expiry.'
            );
    }

    $plan = SubscriptionPlan::findOrFail(
        $request->plan_id
    );

    $finalAmount = $plan->price;

    $coupon = null;

    $discount = 0;

    if ($request->coupon_code) {

        $coupon = Coupon::where(
            'code',
            $request->coupon_code
        )
        ->where('status', 1)
        ->first();

        if (!$coupon) {

            return back()->with(
                'error',
                'Invalid Coupon Code'
            );
        }

        if (now()->gt($coupon->expiry_date)) {

            return back()->with(
                'error',
                'Coupon Expired'
            );
        }

        if (
            $coupon->usage_limit &&
            $coupon->used_count >= $coupon->usage_limit
        ) {

            return back()->with(
                'error',
                'Coupon Usage Limit Reached'
            );
        }

        if ($coupon->type == 'percentage') {

            $discount =
                ($plan->price * $coupon->discount) / 100;

        } else {

            $discount = $coupon->discount;
        }

        $finalAmount = $plan->price - $discount;
    }

    // Prevent negative amount
    $finalAmount = max(0, $finalAmount);

    session([

        'coupon_code' => $coupon?->code,

        'original_amount' => $plan->price,

        'discount_amount' => $discount,

        'final_amount' => $finalAmount

    ]);

    $api = new Api(
        config('services.razorpay.key'),
        config('services.razorpay.secret')
    );

    $order = $api->order->create([

        'receipt' =>
            'sub_' . $plan->id . '_' . time(),

        'amount' =>
            $finalAmount * 100,

        'currency' => 'INR'

    ]);

  return view(
    'user.subscription.payment',
    compact(
        'plan',
        'order',
        'finalAmount',
        'discount',
        'coupon'
    )
);
}

    public function success(Request $request)
{
    $existingSubscription = Subscription::where('user_id', auth()->id())
    ->where('status', 'active')
    ->where('ends_at', '>', now())
    ->first();

if ($existingSubscription) {

    return redirect()
        ->route('subscription.plans')
        ->with(
            'error',
            'You already have an active subscription.'
        );
}
    $plan = SubscriptionPlan::findOrFail(
        $request->plan_id
    );

    Subscription::updateOrCreate(

        [
            'user_id' => auth()->id()
        ],

        [
            'subscription_plan_id' => $plan->id,
            'status' => 'active',
            'amount' => session('final_amount', $plan->price),
            'starts_at' => now(),
            'ends_at' => now()->addDays(
                $plan->duration_days
            )
        ]
    );

    // Payment Record Save
    Payment::create([

    'user_id' => auth()->id(),

    'plan_name' => $plan->name,

    'amount' => session('final_amount', $plan->price),

    'original_amount' => session('original_amount', $plan->price),

    'discount_amount' => session('discount_amount', 0),

    'final_amount' => session('final_amount', $plan->price),

    'coupon_code' => session('coupon_code'),

    'transaction_id' => 'TXN'.time(),

    'payment_method' => 'Razorpay',

    'status' => 'paid',

    'paid_at' => now()

]);

$subscription = Subscription::where(
    'user_id',
    auth()->id()
)
->with('plan')
->first();

Mail::to(auth()->user()->email)
    ->send(
        new SubscriptionActivatedMail(
            auth()->user(),
            $subscription
        )
    );
    
if(session('coupon_code')){

    Coupon::where(
        'code',
        session('coupon_code')
    )->increment('used_count');
}

session()->forget([
    'coupon_code',
    'original_amount',
    'discount_amount',
    'final_amount'
]);

    return redirect('/')
        ->with(
            'success',
            'Subscription Activated Successfully'
        );
}

    public function mySubscription()
{
    $subscription = Subscription::with('plan')
        ->where('user_id', auth()->id())
        ->latest()
        ->first();

    return view(
        'user.my-subscription',
        compact('subscription')
    );
}
public function history()
{
    $payments = Payment::where('user_id', auth()->id())
        ->latest()
        ->paginate(10);

    return view(
        'user.subscription-history',
        compact('payments')
    );
}

public function applyCoupon(Request $request)
{
    $coupon = Coupon::where(
        'code',
        $request->coupon_code
    )
    ->where('status',1)
    ->first();

    if(!$coupon){
        return response()->json([
            'success' => false,
            'message' => 'Invalid Coupon'
        ]);
    }

    if(now()->gt($coupon->expiry_date)){
        return response()->json([
            'success' => false,
            'message' => 'Coupon Expired'
        ]);
    }

    if(
        $coupon->usage_limit &&
        $coupon->used_count >= $coupon->usage_limit
    ){
        return response()->json([
            'success' => false,
            'message' => 'Coupon Limit Reached'
        ]);
    }

    return response()->json([
        'success' => true,
        'type' => $coupon->type,
        'discount' => $coupon->discount
    ]);
}

}