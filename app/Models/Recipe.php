<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Recipe extends Model
{
    protected $fillable = [
    'user_id',
    'category_id',
    'title',
    'slug',
    'description',
    'ingredients',
    'instructions',
    'cover_image',
    'cook_time',
    'servings',
    'is_premium',
    'status'
];
    // public function user()
    // {
    //     return this->belongsTo(User::class);
    // }

public function user()
{
    return $this->belongsTo(User::class,'user_id');
}

public function category()
{
    return $this->belongsTo(Category::class);
}

public function ratings()
{
    return $this->hasMany(Rating::class);
}

}
