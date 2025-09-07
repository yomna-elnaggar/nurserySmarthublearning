<?php

namespace App\Http\Controllers\Api\teacherApp;

use App\Models\FoodMenu;
use Illuminate\Http\Request;
use App\Models\KidMedication;
use App\Http\Controllers\Controller;

class FoodMenuController extends Controller
{
    public function index(Request $request)
    {
        $teacher = auth()->user();
        $nursery_id = $teacher->nursery_id;
        $day = $request->input('day');

        $request->validate([
            'day' => 'required|string',
        ]);

        $foodMenus = FoodMenu::where('nursery_id', $nursery_id)->where('status','active')
            ->whereJsonContains('Repeat', $day)
            ->with('meals')  
            ->get();

        $colors = ['#00B4D3', '#FB644D', '#5E5E9D']; 

        $meals = $foodMenus->flatMap(function($foodMenu) use ($colors) {
            return $foodMenu->meals->map(function($meal, $index) use ($colors) {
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
        $success['data'] = $meals;

        return response()->json($success, 200);
    }



  public function medication(Request $request)
    {
        $teacher = auth()->user();
        $nursery_id = $teacher->nursery_id;
        $day = $request->input('day');

        $request->validate([
            'day' => 'required|string',
            'page' => 'nullable|integer|min:1',
            'perPage' => 'nullable|integer|min:1',
        ]);

        $perPage = $request->input('perPage', 10);
        $page = $request->input('page', 1);

        $kidMedications = KidMedication::where('nursery_id', $nursery_id)
            ->whereJsonContains('Repeat', $day)
            ->with('kid')
            ->paginate($perPage, ['*'], 'page', $page);

        $medicationData = $kidMedications->getCollection()->transform(function ($kidMedication) {
            return [
                'name' => $kidMedication->name,
                'dosage' => $kidMedication->dosage,
                'kid_name' => $kidMedication->kid->name,
                'kid_image' => url($kidMedication->kid->image),
            ];
        });

        $paginationData = [
            'current_page' => $kidMedications->currentPage(),
            'last_page' => $kidMedications->lastPage(),
            'per_page' => $kidMedications->perPage(),
            'total' => $kidMedications->total(),
        ];

        return response()->json([
            'code' => 200,
            'status' => true,
            'message' => 'Success',
            'data' => $medicationData,
            'pagination' => $paginationData
            
        ], 200);
    }

   
    
}
        
     //'Saturday', 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'