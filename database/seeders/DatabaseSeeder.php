<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Coupon;
use App\Models\Recipe;
use App\Models\SubscriptionPlan;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@recipe.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );

        $chef1 = User::updateOrCreate(
            ['email' => 'sanjit@recipe.com'],
            [
                'name' => 'Chef Sanjit',
                'password' => Hash::make('chef123'),
                'role' => 'chef',
                'chef_status' => 'approved',
                'bio' => 'Master of Indian & fusion cuisine.',
            ]
        );

        $chef2 = User::updateOrCreate(
            ['email' => 'esha@recipe.com'],
            [
                'name' => 'Chef Esha',
                'password' => Hash::make('chef123'),
                'role' => 'chef',
                'chef_status' => 'approved',
                'bio' => 'Specializes in quick, healthy, and gourmet dishes.',
            ]
        );

        $chef3 = User::updateOrCreate(
            ['email' => 'chef@recipe.com'],
            [
                'name' => 'Chef Aarav',
                'password' => Hash::make('chef123'),
                'role' => 'chef',
                'chef_status' => 'approved',
                'bio' => 'Passionate home & gourmet chef sharing authentic recipes.',
            ]
        );

        $chefs = [$chef1, $chef2, $chef3];

        User::updateOrCreate(
            ['email' => 'user@recipe.com'],
            [
                'name' => 'Demo User',
                'password' => Hash::make('user123'),
                'role' => 'user',
            ]
        );

        $categoryDefs = [
            ['name' => 'Indian', 'type' => 'cuisine'],
            ['name' => 'Italian', 'type' => 'cuisine'],
            ['name' => 'Chinese', 'type' => 'cuisine'],
            ['name' => 'Mexican', 'type' => 'cuisine'],
            ['name' => 'Vegetarian', 'type' => 'diet'],
            ['name' => 'High Protein', 'type' => 'diet'],
            ['name' => 'Easy & Quick', 'type' => 'difficulty'],
            ['name' => 'Chef Special', 'type' => 'difficulty'],
        ];

        $categories = [];
        foreach ($categoryDefs as $def) {
            $categories[] = Category::updateOrCreate(
                ['slug' => Str::slug($def['name'])],
                [
                    'name' => $def['name'],
                    'type' => $def['type'],
                ]
            );
        }

        $recipeFiles = array_values(array_filter(
            scandir(public_path('recipes')),
            fn (string $file) => ! in_array($file, ['.', '..'], true)
        ));

        $titles = [
            'Paneer Butter Masala',
            'Classic Margherita Pizza',
            'Hakka Veg Noodles',
            'Loaded Veg Tacos',
            'Dal Tadka & Jeera Rice',
            'Creamy Alfredo Pasta',
            'Crispy Veg Manchurian',
            'Cheesy Quesadilla',
            'Masala Dosa Special',
            'Herb Roasted Chicken',
            'Chole Bhature',
            'Garlic Butter Naan & Curry',
            'Pesto Penne Bowl',
            'Schezwan Fried Rice',
            'Mexican Burrito Bowl',
            'Palak Paneer Classic',
            'Grilled Peri Peri Skewers',
            'Aloo Paratha Platter',
            'Mushroom Risotto',
            'Spring Rolls Crispy',
            'Guacamole & Nachos',
            'Veg Biryani Royal',
            'Tandoori Paneer Tikka',
            'Pasta Arrabbiata',
            'Chilli Paneer Dry',
            'Rajma Chawal Comfort',
            'Spiced Pav Bhaji',
            'Gourmet Chef Platter',
        ];

        foreach ($recipeFiles as $index => $filename) {
            $title = $titles[$index] ?? ('Special Recipe #' . ($index + 1));
            $slug = Str::slug($title);
            $category = $categories[$index % count($categories)];
            $chef = $chefs[$index % count($chefs)];

            Recipe::updateOrCreate(
                ['slug' => $slug],
                [
                    'user_id' => $chef->id,
                    'category_id' => $category->id,
                    'title' => $title,
                    'description' => "Delicious homemade {$title} prepared with fresh ingredients and balanced spices.",
                    'ingredients' => "2 tbsp oil or butter\n1 cup fresh main ingredient\n1 medium onion, finely chopped\n2 cloves garlic, minced\n1 tsp salt & spices to taste\nFresh coriander for garnish",
                    'instructions' => "1. Prep and wash all ingredients.\n2. Heat oil/butter in a pan over medium heat and sauté aromatics.\n3. Add main ingredients and spices, cook until tender and flavorful.\n4. Garnish and serve hot.",
                    'cover_image' => $filename,
                    'cook_time' => 20 + (($index % 5) * 10),
                    'servings' => 2 + ($index % 4),
                    'is_premium' => ($index % 4 === 3) ? 1 : 0,
                    'status' => 'approved',
                ]
            );
        }

        SubscriptionPlan::updateOrCreate(
            ['name' => 'Monthly'],
            [
                'price' => 199.00,
                'duration_days' => 30,
                'description' => 'Access all premium recipes for 1 month.',
                'status' => 1,
            ]
        );

        SubscriptionPlan::updateOrCreate(
            ['name' => 'Quarterly'],
            [
                'price' => 499.00,
                'duration_days' => 90,
                'description' => 'Access all premium recipes for 3 months.',
                'status' => 1,
            ]
        );

        SubscriptionPlan::updateOrCreate(
            ['name' => 'Yearly'],
            [
                'price' => 1499.00,
                'duration_days' => 365,
                'description' => 'Best value: full access to all premium recipes for 1 year.',
                'status' => 1,
            ]
        );

        Coupon::updateOrCreate(
            ['code' => 'SAVE20'],
            [
                'type' => 'percentage',
                'discount' => 20.00,
                'expiry_date' => now()->addYear()->toDateString(),
                'usage_limit' => 100,
                'used_count' => 0,
                'status' => 1,
            ]
        );

        Coupon::updateOrCreate(
            ['code' => 'FLAT50'],
            [
                'type' => 'fixed',
                'discount' => 50.00,
                'expiry_date' => now()->addYear()->toDateString(),
                'usage_limit' => 100,
                'used_count' => 0,
                'status' => 1,
            ]
        );
    }
}
