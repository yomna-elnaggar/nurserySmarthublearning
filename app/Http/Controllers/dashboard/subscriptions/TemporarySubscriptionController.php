<?php

namespace App\Http\Controllers\dashboard\subscriptions;

use App\Http\Controllers\Controller;
use App\Models\Kid;
use App\Models\TemporarySubscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TemporarySubscriptionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $temporarySubscriptions = TemporarySubscription::where('nursery_id', auth()->user()->nursery_id)
            ->with(['kid'])
            ->latest()
            ->paginate(10);

        $kids = Kid::where('nursery_id', auth()->user()->nursery_id)->get();

        $status = [
            'active' => 'Active',
            'expired' => 'Expired',
        ];

        return view('backend.subscriptions.temporary-subscriptions.index', compact('status','kids' ,'temporarySubscriptions'));
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());
        $validate = Validator::make($request->all(), [
            'kid_id' => 'required|exists:kids,id',
            'subscrip_date' => 'required|date',
            'hours' => 'required|integer|min:1',
            'hourly_rate' => 'required|numeric|min:0',
        ]);

        if ($validate->fails()) {
            return redirect()->back()->withErrors($validate)->withInput();
        }

        $total_price = $request->hours * $request->hourly_rate;

        $temporarySubscription = new TemporarySubscription();
        
        $temporarySubscription->kid_id = $request->kid_id;
        $temporarySubscription->subscrip_date = $request->subscrip_date;
        $temporarySubscription->hours = $request->hours;
        $temporarySubscription->hourly_rate = $request->hourly_rate;
        $temporarySubscription->total_price = $total_price;
        $temporarySubscription->status = 'active';
        $temporarySubscription->nursery_id = auth()->user()->nursery_id;
        $temporarySubscription->save();

        toastr()->closeButton()->addSuccess(trans('message.success'));

        return redirect()->back();
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $temporarySubscription = TemporarySubscription::findOrFail($id);

        $validate = Validator::make($request->all(), [
            'kid_id' => 'required|exists:kids,id',
            'subscrip_date' => 'required|date',
            'hours' => 'required|integer|min:1',
            'hourly_rate' => 'required|numeric|min:0',
        ]);

        if ($validate->fails()) {
            return redirect()->back()->withErrors($validate)->withInput();
        }

        $total_price = $request->hours * $request->hourly_rate;

        $temporarySubscription->kid_id = $request->kid_id;
        $temporarySubscription->subscrip_date = $request->subscrip_date;
        $temporarySubscription->hours = $request->hours;
        $temporarySubscription->hourly_rate = $request->hourly_rate;
        $temporarySubscription->total_price = $total_price;
        $temporarySubscription->status = $request->status;
        $temporarySubscription->nursery_id = auth()->user()->nursery_id;
        $temporarySubscription->save();

        toastr()->closeButton()->addSuccess(trans('message.success'));

        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $temporarySubscription = TemporarySubscription::findOrFail($id);

        $temporarySubscription->delete();

        return redirect()->back()->with('success', 'Plan deleted successfully');
    }
}
