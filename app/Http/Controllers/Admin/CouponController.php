<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Coupon;

class CouponController extends Controller
{
    public function index()
    {
        $coupons = Coupon::latest()->get();

        return view(
            'admin.coupons.index',
            compact('coupons')
        );
    }

    public function create()
    {
        return view(
            'admin.coupons.create'
        );
    }

    public function store(Request $request)
    {
        $request->validate([

            'code' => 'required|unique:coupons',

            'type' => 'required',

            'discount' => 'required|numeric',

            'expiry_date' => 'required|date',

        ]);

        Coupon::create([

            'code' => strtoupper($request->code),

            'type' => $request->type,

            'discount' => $request->discount,

            'expiry_date' => $request->expiry_date,

            'usage_limit' => $request->usage_limit,

            'status' => 1

        ]);

       return redirect()
    ->route('coupons')
    ->with(
        'success',
        'Coupon Created Successfully'
    );
    }
    public function update(Request $request, Coupon $coupon)
{
    $coupon->update($request->all());

    return back()->with('success','Coupon Updated');
}

public function destroy(Coupon $coupon)
{
    $coupon->delete();

    return back()->with('success','Coupon Deleted');
}
}