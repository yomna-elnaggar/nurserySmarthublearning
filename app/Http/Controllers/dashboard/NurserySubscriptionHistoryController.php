<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use App\Models\Contract;
use App\Models\Nursery;
use App\Models\Package;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NurserySubscriptionHistoryController extends Controller
{
    public function index()
    {
        if (Auth::guard('admin')->user()->can('access leave')) {
            $nursery_id = Auth::guard('admin')->user()->nursery_id;
            $nursery = Nursery::findOrFail($nursery_id);

            Subscription::where('nursery_id', $nursery->id)
                ->where('E_Date', '<', now())
                ->where('status', '!=', 'finished')
                ->update(['status' => 'finished']);

            $subscriptions = Subscription::where('nursery_id', $nursery->id)->orderBy('id','Desc')->get();
            $packages = Package::select('id','name')->get();

            return view('backend.nursery.subscription', compact('nursery', 'subscriptions', 'packages'));
        } else {
            return abort(403, 'Unauthorized action.');
        }

    }

    public function contract($id)
    {
        $subscription = Subscription::findOrFail($id);
        $nursery = Nursery::findOrFail($subscription->nursery_id);
        $contract = Contract::where('subscription_id', $id)->first();
        //dd($contract);
        return view('backend.nursery.contracts', compact('subscription', 'nursery', 'contract'));
    }
  
  	public function signature(Request $request, $id)
    {

        $request->validate([
            'signature' => 'required|string|',
        ]);

        $contract = Contract::findOrFail($id);

        $contract->signature = $request->input('signature');
        $contract->save();

        toastr()->closeButton()->addSuccess('تم  انشاء توفيع بنجاح.');
        return redirect()->route('subscription.contract' , $contract->subscription_id);

    }
}
