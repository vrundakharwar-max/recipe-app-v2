<?php

namespace App\Http\Controllers\Chef;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Recipe;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class ChefDashboardController extends Controller
{
    public function index()
    {
        $totalRecipes = Recipe::where(
            'user_id',
            auth()->id()
        )->count();

        $premiumRecipes = Recipe::where(
            'user_id',
            auth()->id()
        )
        ->where(
            'is_premium',
            1
        )
        ->count();

        $approvedRecipes = Recipe::where(
            'user_id',
            auth()->id()
        )
        ->where(
            'status',
            'approved'
        )
        ->count();

        $pendingRecipes = Recipe::where(
    'user_id',
    auth()->id()
)
->where(
    'status',
    'pending'
)
->count();

$totalViews = Recipe::where(
    'user_id',
    auth()->id()
)->sum('views');

        return view(
            'chef.dashboard',
            compact(
                'totalRecipes',
                'premiumRecipes',
                'approvedRecipes',
                 'pendingRecipes',
                 'totalViews'
            )
        );
    }
    public function logout()
{
    Auth::logout();

    return redirect('/login');
}

public function updateProfile(Request $request)
{
    $user = auth()->user();

    $request->validate([
        'name' => 'required',
        'email' => 'required|email'
    ]);

    $user->name = $request->name;
    $user->email = $request->email;
    $user->bio = $request->bio;

    if($request->password)
    {
        $user->password =
            Hash::make($request->password);
    }

    $user->save();

    return back()->with(
        'success',
        'Profile Updated Successfully'
    );
}


}