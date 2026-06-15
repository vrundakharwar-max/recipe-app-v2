<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::with('parent')
                        ->latest()
                        ->paginate(10);

        $parents = Category::whereNull('parent_id')
                        ->get();

        return view(
            'admin.categories.index',
            compact(
                'categories',
                'parents'
            )
        );
    }

    public function store(Request $request)
    {
        Category::create([

            'name' => $request->name,

            'slug' => Str::slug($request->name).'-'.time(),

            'type' => $request->type,

            'parent_id' => $request->parent_id ?: null

        ]);

        return back()->with(
            'success',
            'Category Added Successfully'
        );
    }

    public function update(Request $request,$id)
    {
        $category = Category::findOrFail($id);

        $category->update([

            'name' => $request->name,

            'slug' => Str::slug($request->name).'-'.time(),

            'type' => $request->type,

            'parent_id' => $request->parent_id ?: null

        ]);

        return back()->with(
            'success',
            'Category Updated Successfully'
        );
    }

    public function delete($id)
    {
        Category::findOrFail($id)->delete();

        return back()->with(
            'success',
            'Category Deleted Successfully'
        );
    }
}