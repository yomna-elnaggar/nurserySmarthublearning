<?php

namespace App\Http\Controllers\dashboard\foodMenu;

use App\Models\Meal;
use App\Models\FoodMenu;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class FoodMenuController extends Controller
{
    public function index()
    {
        if (Auth::guard('admin')->user()->can('access menu')) {

            $nursery_id = auth('admin')->user()->nursery_id;

            $FoodMenus = FoodMenu::where('nursery_id',$nursery_id)->get();
            return view('backend.food-menu.foodmenu.index',compact('FoodMenus'));

        }else {
            return abort(403, 'Unauthorized action.');
        }
    }

    public function store(Request $request)
    {
        if (Auth::guard('admin')->user()->can('add menu')) {
            $validatedData = $request->validate([
                'name' => 'required|string',
            ]);
            $nursery_id = auth('admin')->user()->nursery_id;

            $Repeat = json_encode($request->Repeat);

            if($validatedData) {
                $FoodMenu = FoodMenu::create([
                    'name' => $request->name,
                    'Repeat' =>$Repeat,
                    'nursery_id' => Auth::guard('admin')->user()->nursery_id
                ]);


                toastr()->closeButton()->addSuccess(trans('message.success'));

                return redirect()->back();
            }

            toastr()->escapeHtml(false)->addError(trans('message.failed'));
            return redirect()->back();

        }else {
            return abort(403, 'Unauthorized action.');
        }
    }

    public function updateStatus(Request $request)
    {
            $validatedData = $request->validate([
                'id' => 'required|exists:food_menus,id',
                'status' => 'required|in:active,inactive'
            ]);

            $foodMenu = FoodMenu::find($request->id);
            $foodMenu->status = $request->status;
            $foodMenu->save();

            return response()->json(['message' => trans('message.success')], 200);

    }
    public function update(Request $request, $id)
    {
        if (Auth::guard('admin')->user()->can('edit menu')) {
            $validatedData = $request->validate([
                'name' => 'required|string',
                'Repeat' => 'nullable|array'
            ]);

            $repeat = json_encode($request->input('Repeat', []));

            $foodMenu = FoodMenu::findOrFail($id);
            $foodMenu->update([
                'name' => $request->name,
                'repeat' => $repeat
            ]);

            toastr()->closeButton()->addSuccess(trans('message.success'));
            return redirect()->back();
        } else {
            return abort(403, 'Unauthorized action.');
        }
    }

    public function destroy(Request $request)
    {
        if (Auth::guard('admin')->user()->can('delete menu')) {
            $FoodMenu = FoodMenu::findOrFail($request->id);

            $FoodMenu->delete();

            toastr()->closeButton()->addSuccess(trans('message.delete'));

            return redirect()->back();
        }else {
            return abort(403, 'Unauthorized action.');
        }
    }

    public function destroyMeal(Request $request)
    {
        if (Auth::guard('admin')->user()->can('delete menu')) {
            $Meal = Meal::findOrFail($request->id);

            $Meal->delete();

            toastr()->closeButton()->addSuccess(trans('message.delete'));

            return redirect()->back();
        }else {
            return abort(403, 'Unauthorized action.');
        }
    }

    public function addMeal(Request $request)
    {
        if (Auth::guard('admin')->user()->can('add menu')) {

            $validatedData = $request->validate([
                'name' => 'required|string',
            ]);
            $file = $request->file('image');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $filePath = 'uploads/meal/' . $filename;
            $file->move(public_path('uploads/meal'), $filename);

            if($validatedData) {
                $mealItems = json_encode($request->items);

                // dd($mealItems);
                $Meal = Meal::create([
                    'name' => $request->name,
                    'items' => $mealItems,
                    'image' => $filePath,
                    'food_menu_id' => $request->food_menu_id,
                ]);


                toastr()->closeButton()->addSuccess(trans('message.success'));

                return redirect()->back();
            }

            toastr()->escapeHtml(false)->addError(trans('message.failed'));
            return redirect()->back();

        }else {
            return abort(403, 'Unauthorized action.');
        }
    }

    public function search(Request $request)
    {
        $query = $request->input('q');
        $nursery_id = auth('admin')->user()->nursery_id;

        $FoodMenus = FoodMenu::where('nursery_id',$nursery_id)->where('name', 'LIKE', "%{$query}%")->get();


        return view('backend.food-menu.foodmenu.search_results', compact('FoodMenus'));
    }

    public function filterStatus(Request $request)
    {
        $query = $request->input('q');
        $nursery_id = auth('admin')->user()->nursery_id;

        $FoodMenus = FoodMenu::where('nursery_id',$nursery_id)->where('status',$query)->get();

        

        return view('backend.food-menu.foodmenu.search_results', compact('FoodMenus'));
    }
}
