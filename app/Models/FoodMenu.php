<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FoodMenu extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function meals()
    {
        return $this->hasMany(Meal::class,'food_menu_id');
    }
}
