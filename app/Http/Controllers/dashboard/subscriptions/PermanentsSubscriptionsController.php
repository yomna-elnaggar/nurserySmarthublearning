<?php

namespace App\Http\Controllers\dashboard\subscriptions;

use App\Http\Controllers\Controller;
use App\Models\Kid;
use App\Models\PermanentSubscription;
use App\Models\Plan;
use App\Traits\FilterTrait;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PermanentsSubscriptionsController extends Controller
{
  use FilterTrait;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $auth_nursery = auth()->user()->nursery_id;
        
        $subscriptions = PermanentSubscription::where('nursery_id', $auth_nursery)->with(['kid', 'plan'])
            ->latest()
            ->paginate(10);
      //dd($subscriptions);

        $plans = Plan::where('nursery_id', $auth_nursery)->get();

        $kids = Kid::where('nursery_id', $auth_nursery)->get();

        $paymentTypes = [
            'cash' => 'Cash',
            'card' => 'Card',
            'bank_transfer' => 'Bank Transfer',
        ];

        $status = [
            'active' => 'Active',
            'expired' => 'Expired',
            'canceled' => 'Canceled',
        ];

        return view('backend.subscriptions.PermanentSub.index', compact('subscriptions', 'status', 'paymentTypes', 'plans', 'kids'));
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        // dd($request->all());

        $validate = Validator::make($request->all(), [
            'kid_id' => 'required|exists:kids,id',
            'plan_id' => 'required|exists:plans,id',
            'payment_type' => 'required|string',
            'status' => 'required|string',
            'start_date' => 'required|date',
            'payment_date' => 'required|date',
        ]);

        if ($validate->fails()) {
            return redirect()->back()->withErrors($validate)->withInput();
        }

        $subscriptions = new PermanentSubscription();

        $plan = Plan::findOrFail($request->plan_id);

        $endDate = date('Y-m-d', strtotime($request->start_date . ' + ' . $plan->duration . ' days'));

        $remaining_amount = $plan->price - $request->paid_amount;

        $remainingDays = Carbon::parse($request->start_date)->diffInDays(Carbon::now(), false);

        

        $subscriptions->kid_id = $request->kid_id;
        $subscriptions->plan_id = $request->plan_id;
        $subscriptions->paid_amount = $request->paid_amount;
        $subscriptions->remaining_amount = $remaining_amount;
        $subscriptions->payment_type = $request->payment_type;
        $subscriptions->status = $request->status;
        $subscriptions->start_date = $request->start_date;
        $subscriptions->end_date = $endDate;
        $subscriptions->remaining_days = $remainingDays;
        $subscriptions->payment_date = $request->payment_date;
        $subscriptions->nursery_id = auth()->user()->nursery_id;
        $subscriptions->save();

        toastr()->closeButton()->addSuccess(trans('message.success'));

        return redirect()->back();
    }



    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $subscription = PermanentSubscription::findOrFail($id);

        $validate = Validator::make($request->all(), [
            'kid_id' => 'required|exists:kids,id',
            'plan_id' => 'required|exists:plans,id',
            'payment_type' => 'required|string',
            'status' => 'required|string',
            'start_date' => 'required|date',
            'payment_date' => 'required|date',
        ]);

        if ($validate->fails()) {
            return redirect()->back()->withErrors($validate)->withInput();
        }
        $plan = Plan::findOrFail($request->plan_id);

        $endDate = date('Y-m-d', strtotime($request->start_date . ' + ' . $plan->duration . ' days'));

        $remaining_amount = $plan->price - $request->paid_amount;

        // $remainingDays = Carbon::parse($request->start_date)->diffInDays(Carbon::now(), false);


        $subscription->kid_id = $request->kid_id;
        $subscription->plan_id = $request->plan_id;
        $subscription->paid_amount = $request->paid_amount;
        $subscription->remaining_amount = $remaining_amount;
        $subscription->payment_type = $request->payment_type;
        $subscription->status = $request->status;
        $subscription->start_date = $request->start_date;
        $subscription->end_date = $endDate;
        $subscription->payment_date = $request->payment_date;

        $subscription->save();

        toastr()->closeButton()->addSuccess(trans('message.success'));

        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $subscription = PermanentSubscription::findOrFail($id);

        $subscription->delete();

        return redirect()->back()->with('success', 'Plan deleted successfully');
    }
  
  // === Live Search with Status Ajax
    public function filterType(Request $request) {
        $nursery_id = auth('admin')->user()->nursery_id;
        if ($request->ajax()) {
            $status = $request->status;
            
            $output = $this->filterSubscriptionByType($status, $nursery_id);
            
            return response()->json($output);
        }
        
        return view('backend.subscriptions.PermanentSub.index');

    }
}
