<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [

        'name',
        'slug',
        'type',
        'parent_id'

    ];

    public function parent()
    {
        return $this->belongsTo(
            Category::class,
            'parent_id'
        );
    }

    public function children()
    {
        return $this->hasMany(
            Category::class,
            'parent_id'
        );
    }

    public function recipes()
{
    return $this->hasMany(Recipe::class);
}
// public function recipes()
// {
//     return $this->hasMany(
//         Recipe::class,
//         'category_id'
//     );
// }

}