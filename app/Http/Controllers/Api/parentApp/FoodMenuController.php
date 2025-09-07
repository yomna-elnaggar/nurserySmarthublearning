<?php

namespace App\Http\Controllers\Api\parentApp;

use App\Models\FoodMenu;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class FoodMenuController extends Controller
{
    public function index(Request $request)
    {
        $parent = auth()->user();
        $nursery_id = $parent->nursery_id;
        $day = $request->input('day');

        $request->validate([
            'day' => 'required|string',
        ]);

        $foodMenus = FoodMenu::where('nursery_id', $nursery_id)
            ->whereJsonContains('Repeat', $day)
            ->with('meals')  
            ->get();
        $colors = ['#00B4D3', '#FB644D', '#5E5E9D']; 

        $meals = $foodMenus->flatMap(function($foodMenu)  use ($colors){
            return $foodMenu->meals->map(function($meal, $index)  use ($colors){
                return [
                    'id' => $meal->id,
                    'name' => $meal->name,
                    'items' => json_decode($meal->items),
                    'image' => url($meal->image),
                    'color' => $colors[$index % count($colors)], 
                ];
            });
        });

        $success['code'] = 200;
        $success['status'] = true;
        $success['message'] = 'Success';
        $success['data'] =  $meals;

        return response()->json($success, 200);
    }
}
//'Saturday', 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'

