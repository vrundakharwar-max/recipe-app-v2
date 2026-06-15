<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Recipe;
use Illuminate\Http\Request;
use App\Models\User;
use App\Notifications\RecipeApprovedNotification;
use App\Notifications\NewRecipeNotification;

class RecipeManagementController extends Controller
{
    public function index()
    {
        $recipes = Recipe::with(['user','category'])
            ->latest()
            ->get();

        return view('admin.recipes.index', compact('recipes'));
    }

    public function approve($id)
{
    $recipe = Recipe::findOrFail($id);

    $recipe->status = 'approved';
    $recipe->save();

    // Chef notification
    $recipe->user->notify(
        new RecipeApprovedNotification($recipe)
    );

    // All normal users notification
    $users = User::where('role', 'user')->get();

    foreach ($users as $user) {

        // recipe owner (chef) ne duplicate notification na jay
        if ($user->id != $recipe->user_id) {

            $user->notify(
                new NewRecipeNotification($recipe)
            );
        }
    }

    return back()->with('success', 'Recipe Approved Successfully');
}

    public function reject($id)
    {
        $recipe = Recipe::findOrFail($id);

        $recipe->status = 'rejected';
        $recipe->save();

        return back()->with('success', 'Recipe Rejected Successfully');
    }

    public function delete($id)
    {
        $recipe = Recipe::findOrFail($id);

        if ($recipe->cover_image &&
            file_exists(public_path('recipes/'.$recipe->cover_image))) {

            unlink(public_path('recipes/'.$recipe->cover_image));
        }

        $recipe->delete();

        return back()->with('success', 'Recipe Deleted Successfully');
    }
}