<?php

namespace App\Http\Controllers\Chef;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Recipe;
use Illuminate\Support\Str;
use App\Models\Category;
use App\Models\Subscription;

class RecipeController extends Controller
{
public function show($slug)
{
    $recipe = Recipe::with([
    'user',
    'category',
    'ratings.user'
])->where('slug', $slug)->firstOrFail();

$avgRating = $recipe->ratings()->avg('rating');

    // Premium recipe check
    if ($recipe->is_premium == 1) {

        // Login required
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $subscription = Subscription::where('user_id', auth()->id())
            ->where('status', 'active')
            ->where('ends_at', '>=', now())
            ->first();

        if (!$subscription) {
            return redirect()->route('subscription.plans')
                ->with('error', 'Please subscribe to view premium recipes.');
        }
    }

  return view(
    'user.recipe-details',
    compact('recipe', 'avgRating')
);
}
    public function index()
{
    $recipes = Recipe::where(
        'user_id',
        auth()->id()
    )->latest()->paginate(5);

    $categories = Category::all();

    return view(
        'chef.recipes.index',
        compact('recipes', 'categories')
    );
}
    public function create()
{
    $categories = Category::all();

    return view('chef.recipes.create', compact('categories'));
}
    public  function store(Request $req)
    {
            $req->validate([
                    'category_id' => 'required|exists:categories,id',
                 'title' => 'required',
            'description' => 'required',
            'ingredients' => 'required',
            'instructions' => 'required',
            'cook_time' => 'required',
            'servings' => 'required',
            'image' => 'required|image',

            ]);
            $imageName = time().'.'.$req
                        ->image
                        ->extension();
            $req->image->move(public_path('recipes'),$imageName);

            Recipe::create([
    'user_id' => auth()->id(),
    'title' => $req->title,
    'slug' => Str::slug($req->title).'-'.time(),
    'description' => $req->description,
    'category_id' => $req->category_id,
    'ingredients' => $req->ingredients,
    'instructions' => $req->instructions,
    'cover_image' => $imageName,
    'cook_time' => $req->cook_time,
    'servings' => $req->servings,
    'is_premium' => $req->has('is_premium') ? 1 : 0,

    'status' => 'pending'

]);
          return redirect('/chef/recipes')
    ->with('success','Recipe Added Successfully');
    }

   public function update(Request $request, $id)
{
    $recipe = Recipe::findOrFail($id);

    $recipe->title = $request->title;
    if ($request->filled('category_id')) {
        $recipe->category_id = $request->category_id;
    }
    $recipe->description = $request->description;
    $recipe->ingredients = $request->ingredients;
    $recipe->instructions = $request->instructions;
    $recipe->cook_time = $request->cook_time;
    $recipe->servings = $request->servings;
    $recipe->is_premium = $request->has('is_premium');

    if ($request->hasFile('image'))
    {
        $imageName =
            time().'.'.$request->image->extension();

        $request->image->move(
            public_path('recipes'),
            $imageName
        );

        $recipe->cover_image = $imageName;
    }

    $recipe->save();

    return redirect()
        ->back()
        ->with(
            'success',
            'Recipe Updated Successfully'
        );
}


public function delete($id)
{
    $recipe = Recipe::findOrFail($id);

    if($recipe->cover_image){

        $path = public_path(
            'recipes/'.$recipe->cover_image
        );

        if(file_exists($path)){

            unlink($path);

        }
    }

    $recipe->delete();

    return back()->with('success',
        'Recipe Deleted Successfully');
}
public function publish($id)
{
    $recipe = Recipe::findOrFail($id);

    if($recipe->is_published == 0){

        $recipe->is_published = 1;

    }else{

        $recipe->is_published = 0;

    }

    $recipe->save();

    return back()->with(
        'success',
        'Recipe Status Updated Successfully'
    );
}

}
