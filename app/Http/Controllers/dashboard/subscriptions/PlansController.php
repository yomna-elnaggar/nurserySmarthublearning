<?php

namespace App\Http\Controllers\dashboard\subscriptions;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PlansController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $plans = Plan::where('nursery_id', auth()->user()->nursery_id)->latest()->paginate(6);
        return view('backend.subscriptions.plans.index', compact('plans'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());

        $validate = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'duration' => 'required|numeric',
            'price' => 'required|numeric',
        ]);

        if ($validate->fails()) {
            return redirect()->back()->withErrors($validate)->withInput();
        }

        Plan::create(array_merge($request->all(), ['nursery_id' => auth()->user()->nursery_id]));

        toastr()->closeButton()->addSuccess(trans('message.success'));

        return redirect()->back();
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $plan = Plan::findOrFail($id);
        
        $validate = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'duration' => 'required|numeric',
            'price' => 'required|numeric',
            
        ]);

        if ($validate->fails()) {
            toastr()->error('Oops! Something went wrong!');
            return redirect()->back()->withErrors($validate)->withInput();
        }
        
        $plan->update(array_merge($request->all(), [
            'nursery_id' => auth()->user()->nursery_id
        ]));

        toastr()->closeButton()->addSuccess(trans('message.success'));

        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $plan = Plan::findOrFail($id);
        
        if (!$plan) {
            abort(404);
        }
        
        $plan->delete();

        return redirect()->route('plans.index')->with('success', 'Plan deleted successfully');
    }
}
