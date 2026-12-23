<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\CookingVideo;
use App\Models\Recipe;
use App\Models\Subscription;
use App\Models\User;


class HomeController extends Controller
{
    public function index()
{
    $categories = Category::all();

    $recipes = Recipe::with(['user','category'])
        ->where('status','approved')
        ->latest()
        ->get();

    $cookingVideos = CookingVideo::with(['user','category'])
        ->where('status','approved')
        ->latest()
        ->take(8)
        ->get();

    $chefs = User::where('role', 'chef')
        ->where('chef_status', 'approved')
        ->withCount(['recipes' => fn ($q) => $q->where('status', 'approved')])
        ->get();

    return view(
        'user.home',
        compact('categories','recipes','cookingVideos','chefs')
    );
}

    public function categoryRecipes($id)
    {
        $category = Category::findOrFail($id);

        $recipes = Recipe::where('category_id', $id)
            ->where('status', 'approved')
            ->latest()
            ->get();

        return view(
            'user.category-recipes',
            compact('category', 'recipes')
        );
    }

    public function recipeDetails($slug)
{
    $recipe = Recipe::where('slug', $slug)
        ->where('status', 'approved')
        ->firstOrFail();

    // Premium Recipe Check
    if ($recipe->is_premium == 1) {

        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $subscription = Subscription::where('user_id', auth()->id())
            ->where('status', 'active')
            ->where('ends_at', '>=', now())
            ->first();

        if (!$subscription) {
            return redirect()->route('subscription.plans')
                ->with('error', 'Please subscribe to access premium recipes.');
        }
    }

    $recipe->increment('views');

    $relatedRecipes = Recipe::where('category_id', $recipe->category_id)
        ->where('id', '!=', $recipe->id)
        ->where('status', 'approved')
        ->take(3)
        ->get();

    return view(
        'user.recipe-details',
        compact('recipe', 'relatedRecipes')
    );
}

    public function subcategories($id)
    {
        $category = Category::findOrFail($id);

        $subcategories = Category::where('parent_id', $id)
            ->orderBy('name')
            ->get();

        return view(
            'user.subcategories',
            compact('category', 'subcategories')
        );
    }

    
public function allRecipes(Request $request)
{
    $recipes = Recipe::with(['user','category'])
        ->where('status','approved');

    // Search
    if($request->q){
        $recipes->where('title', 'like', '%'.$request->q.'%');
    }

    // Category
    if($request->category){
        $recipes->whereHas('category', function($q) use ($request){
            $q->where('slug', $request->category);
        });
    }

    // Sort
    if($request->sort == 'popular'){
        $recipes->orderBy('views', 'desc');
    } else {
        $recipes->latest();
    }

    $recipes = $recipes->paginate(12);

    $categories = Category::all();

    return view(
        'user.all-recipes',
        compact('recipes','categories')
    );
}
}