<?php

namespace App\Http\Controllers\superAdminDashboard;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Nursery;
use App\Models\Package;
use App\Models\Policy;
use App\Models\Subscription;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Illuminate\Validation\ValidationException;
use App\Models\SuperPayment;
use App\Models\Contract;
use Mpdf\Mpdf;
use Illuminate\Support\Facades\View;
use Barryvdh\DomPDF\Facade\Pdf;

class NurseryController extends Controller
{

    public function index(Request $request)
    {
        $status = $request->status;

        $nurserirs = Nursery::with('package')

        ->when($status , function($query) use($status){
            $query->where('status' , $status) ;
        })
        ->latest()->paginate(30);

        $allCount = Nursery::count();
        $activeCount = Nursery::where('status', 'active')->count();
        $inactiveCount = Nursery::where('status', 'inactive')->count();

        $packages =  Package::select('id','name')->get();

        return view('backend.nursery.index',compact('nurserirs','packages','allCount'
        ,'activeCount','inactiveCount'));
    }

    public function saveRecord(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string',
            'phone_number' => 'required',
            'password' => 'required',
            'email' => 'required|unique:admins,email',
            'package_id' => 'required',
        ]);

        $status = $request->has('status') ? 'active' : 'inactive';
        $payment_status = $request->has('payment_status') ? $request->input('payment_status') : 'unpaid';

        $package = Package::findOrFail($request->package_id);

        $start_date = $request->has('start_date') ? Carbon::parse($request->start_date) : now();

        $end_date = $start_date->copy()->addDays($package->no_day);

        DB::beginTransaction();

        try {


            // Save the nursery
            $nursery = new Nursery;
            $nursery->name = $validatedData['name'];
            $nursery->phone_number = $validatedData['phone_number'];
            $nursery->password = $validatedData['password'];
            $nursery->email = $validatedData['email'];
            $nursery->package_id = $validatedData['package_id'];
            $nursery->status = $status;
            $nursery->payment_status = $payment_status;
            $nursery->start_date = $start_date;
            $nursery->end_date = $end_date;
           	$nursery->students_number = $request->students_number;
          	$nursery->inactive_students_number = $request->inactive_students_number;
          
            $nursery->save();


            $this->baseData($nursery->id);
            // Save the admin
            $admin = new Admin;
            $admin->name = $validatedData['name'];
            $admin->phone_number = $validatedData['phone_number'];
            $admin->password = Hash::make($validatedData['password']);
            $admin->email = $validatedData['email'];
          	$admin->is_owner = true;
            $admin->nursery_id = $nursery->id;
            $admin->save();

            // Create a new role for the nursery

            $roleName = $nursery->name . 'Admin' . $nursery->id;
            $role = Role::create(['name' => $roleName , 'guard_name' => 'admin' , 'nursery_id' => $nursery->id ]);

            // Assign permissions to the role based on the package
            $permissions = Permission::whereIn('id', $package->permissions->pluck('id'))->get();
            $role->syncPermissions($permissions);

            // Assign the role to the admin
            $admin->assignRole($role);

            // Save the subscription
            $subscription = new Subscription;
            $subscription->S_Date = $start_date;
            $subscription->E_Date = $end_date;
            $subscription->nursery_id = $nursery->id;
            $subscription->package_id = $package->id;
            $subscription->save();

          	      if($nursery->payment_status == 'paid'){
                      SuperPayment::create([
                          'nursery_id' => $nursery->id,
                          'total_amount' => $package->price,
                          'amount_paid' => $package->price,
                          'amount_remaining' => 0,
                          'payment_method' => 'cash',
                          'last_payment_date' => date('Y-m-d'),
                      ]);
                    }else{
                        SuperPayment::create([
                            'nursery_id' => $nursery->id,
                            'total_amount' => $package->price,
                            'amount_paid' => 0,
                            'amount_remaining' => $package->price,
                            'payment_method' => 'cash',
                            'last_payment_date' => date('Y-m-d'),
                        ]);
                    }

            DB::commit();

            toastr()->closeButton()->addSuccess('New nursery, role, and subscription record added successfully.');

            return redirect()->back();
        } catch (ValidationException $e) {
            toastr()->escapeHtml(false)->addError(trans('validation.Validation_failed') . $e->getMessage());

            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            DB::rollback();

            toastr()->escapeHtml(false)->addError(trans('message.failed'));

            return redirect()->back();
        }
    }


    public function updateRecord(Request $request)
    {
    //  dd($request->all());
        $admin = Admin::where('nursery_id', $request->id)->firstOrFail();
        $validatedData = $request->validate([
            'name' => 'required|string',
            'phone_number' => 'required',
            'password' => 'nullable|string',
            'email' => 'required|email|unique:admins,email,' . $admin->id,
            'package_id' => 'nullable',
        ]);

        DB::beginTransaction();

       try {
            $nursery = Nursery::findOrFail($request->id);

            $nursery->name = $validatedData['name'];
            $nursery->phone_number = $validatedData['phone_number'];
            $nursery->email = $validatedData['email'];
            $nursery->password = $validatedData['password'];
         	$nursery->students_number = $request->students_number;
         	$nursery->inactive_students_number = $request->inactive_students_number;

            // Update package details if a new package is provided

                $newPackage = Package::findOrFail($validatedData['package_id']);
                $start_date = $request->has('start_date') ? Carbon::parse($request->start_date) : ($nursery->start_date ?? now());

                $end_date = $start_date->copy()->addDays($newPackage->no_day);

                $nursery->package_id = $validatedData['package_id'];
                $nursery->start_date = $start_date;
                $nursery->end_date = $end_date;

                // Update or create the subscription record
                $subscription = Subscription::where('nursery_id', $nursery->id)->where('status', 'notFinished')->first();
                if ($subscription) {
                    $subscription->S_Date = $start_date;
                    $subscription->E_Date = $end_date;
                    $subscription->package_id = $newPackage->id;
                    $subscription->save();


                // Update role and permissions for the current admin
                $admin = Admin::where('nursery_id', $nursery->id)->firstOrFail();
                $oldRole = $admin->roles->first();

                if ($oldRole) {
                    // Revoke all permissions attached to the old role
                    $oldRole->revokePermissionTo($oldRole->permissions);
                    $admin->removeRole($oldRole);
                    $oldRole->delete();
                }

                // Create new role for the nursery
                $roleName = $nursery->name . 'Admin' . $nursery->id;
                $newRole = Role::create(['name' => $roleName, 'guard_name' => 'admin', 'nursery_id' => $nursery->id]);

                // Attach permissions from the new package
                $permissions = Permission::whereIn('id', $newPackage->permissions->pluck('id'))->get();
                $newRole->syncPermissions($permissions);

                // Assign the new role to the current admin
                $admin->assignRole($newRole);

                // Handle permissions for other admins in the nursery
                $otherAdmins = Admin::where('nursery_id', $nursery->id)->get();

                foreach ($otherAdmins as $otherAdmin) {
                    $oldRole = $otherAdmin->roles->first();

                    if ($oldRole) {
                        // Find permissions in the old role that are not in the new package permissions
                        $rolePermissions = $oldRole->permissions;

                        // Detach permissions that are not in the new package
                        $permissionsToDetach = $rolePermissions->filter(function ($rolePermission) use ($permissions) {
                            return !$permissions->contains('id', $rolePermission->id);
                        });

                        // Detach only the permissions that are not in the new package
                        $oldRole->revokePermissionTo($permissionsToDetach);
                    }
                }
            }

            $nursery->save();

            // Update admin details
            $admin->name = $validatedData['name'];
            $admin->phone_number = $validatedData['phone_number'];
            $admin->email = $validatedData['email'];

            if (!empty($validatedData['password'])) {
                $admin->password = Hash::make($validatedData['password']);
            }

            $admin->save();

            DB::commit();

            toastr()->closeButton()->addSuccess('Nursery updated successfully.');
            return redirect()->back();
        } catch (\Exception $e) {
            DB::rollback();

            toastr()->escapeHtml(false)->addError('Failed to update nursery record.');
            return redirect()->back();
        }
    }


    public function deleteRecord(Request $request)
    {
        DB::beginTransaction();

        try {
            // Find the nursery to delete
            $nursery = Nursery::findOrFail($request->id);

            // Find and delete associated admins
            $admins = Admin::where('nursery_id', $request->id)->get();
            foreach ($admins as $admin) {
                $admin->delete();
            }

            // Find and delete associated subscriptions
            $subscriptions = Subscription::where('nursery_id', $request->id)->get();
            foreach ($subscriptions as $subscription) {
                $subscription->delete();
            }

            // Delete the nursery itself
            $nursery->delete();

            DB::commit();

            toastr()->closeButton()->addSuccess('Nursery, associated admins, and subscriptions deleted successfully.');

            return redirect()->back();
        } catch (\Exception $e) {
            DB::rollback();

            toastr()->escapeHtml(false)->addError('Failed to delete nursery, admins, and subscriptions.');
            return redirect()->back();
        }
    }

    public function updateStatus($id)
    {
        $item = Nursery::find($id);
        if (!$item) {
            return redirect()->back()->with('error', 'العنصر غير موجود');
        }

        $newStatus = $item->status === 'active' ? 'inactive' : 'active';
        $item->update(['status' => $newStatus]);

        return redirect()->back()->with('success', 'تم تحديث الحالة بنجاح');
    }

    // public function updatepayment_status($id)
    // {
    //     $item = Nursery::find($id);
    //     if (!$item) {
    //         return redirect()->back()->with('error', 'العنصر غير موجود');
    //     }

    //     $newStatus = $item->payment_status === 'paid' ? 'unpaid' : 'paid';
    //     $item->update(['payment_status' => $newStatus]);

    //     return redirect()->back()->with('success', 'تم تحديث الحالة بنجاح');
    // }

    public function deleteSelected(Request $request)
    {
        $ids = $request->ids;

        DB::beginTransaction();

        try {

            foreach ($ids as $id) {
                $admins = Admin::where('nursery_id', $id)->get();
                foreach ($admins as $admin) {
                    $admin->delete();
                }

                $subscriptions = Subscription::where('nursery_id', $id)->get();
                foreach ($subscriptions as $subscription) {
                    $subscription->delete();
                }

                Nursery::findOrFail($id)->delete();
            }

            DB::commit();

            return response()->json(['success' => 'Selected Nurseries deleted successfully!']);
        } catch (\Exception $e) {
            DB::rollback();

            return response()->json(['error' => 'Failed to delete selected Nurseries!'], 500);
        }
    }


    public function police(){

        $Policy  = Policy::first();
        return view('backend.privacyPolicy.index',compact('Policy'));
    }

    public function updatePolicy(Request $request, $id)
    {
        $request->validate([
            'description' => 'required|string',
        ]);

        $policy = Policy::findOrFail($id);
        $policy->description = $request->description;
        $policy->save();

        return redirect()->route('police.index')->with('success', 'Policy updated successfully.');
    }

    public function search(Request $request)
    {
        $query = $request->input('q');

        $nurserirs = Nursery::with('package')
            ->where('name', 'LIKE', "%{$query}%")
            ->get();

        $packages =  Package::select('id','name')->get();

        $html = view('backend.nursery.nursery_table', compact('nurserirs', 'packages'))->render();

        return response()->json(['success' => true, 'html' => $html]);
    }

    // public function filterStatus(Request $request)
    // {
    //     $query = $request->input('status');
    //     $nurserirs = Nursery::where('status', 'LIKE', $query)->get();
    //     $packages =  Package::select('id','name')->get();
    //     return view('backend.nursery.cardNursery', compact('nurserirs','packages'));

    // }

    public function subscription($id)
    {
        $nursery = Nursery::findOrFail($id);

        Subscription::where('nursery_id', $nursery->id)
            ->where('E_Date', '<', now())
            ->where('status', '!=', 'finished')
            ->update(['status' => 'finished']);

        $subscriptions = Subscription::where('nursery_id', $nursery->id)->orderBy('id','Desc')->get();
        $packages = Package::select('id','name')->get();

        return view('backend.nursery.subscription', compact('nursery', 'subscriptions', 'packages'));
    }


    public function addSubscription(Request $request)
    {
        $request->validate([
            'nursery_id' => 'required|exists:nurseries,id',
            'package_id' => 'required|exists:packages,id',
            'payment_status' => 'required|in:paid,unpaid',
            'description' => 'nullable|string',
        ]);

        DB::beginTransaction();

        try {
            Subscription::where('nursery_id', $request->nursery_id)
                ->where('status', 'notFinished')
                ->update(['status' => 'finished', 'E_Date' => now()]);

            $package = Package::findOrFail($request->package_id);

            $startDate = now();
            $endDate = now()->addDays($package->no_day);

            $subscription = Subscription::create([
                'nursery_id'  => $request->nursery_id,
                'package_id'  => $request->package_id,
                'description' => $request->description,
                'S_Date'      => $startDate,
                'E_Date'      => $endDate,
                'status'      => 'notFinished',
            ]);

            SuperPayment::create([
                'nursery_id'        => $subscription->nursery_id,
                'total_amount'      => $package->price,
                'amount_paid'       => $request->payment_status === 'paid' ? $package->price : 0,
                'amount_remaining'  => $request->payment_status === 'paid' ? 0 : $package->price,
                'payment_method'    => 'cash',
                'last_payment_date' => now()->toDateString(),
            ]);

            DB::commit();

            toastr()->closeButton()->addSuccess('تم تجديد الاشتراك بنجاح.');
        } catch (\Exception $e) {
            DB::rollBack();
            toastr()->closeButton()->addError('حدث خطأ أثناء التجديد: ' . $e->getMessage());
        }

        return redirect()->back();
    }



    public function subFinish(Request $request)
    {
        DB::beginTransaction();

        try {
            $nursery = Nursery::findOrFail($request->nursery_id);
            $subscription = Subscription::findOrFail($request->id);

            $nursery->status = 'inactive';
            $nursery->end_date = now();
            $nursery->save();

            $subscription->status = 'finished';
            $subscription->E_Date = now();
            $subscription->save();

            DB::commit();

            toastr()->closeButton()->addSuccess('Nursery and subscription updated successfully.');

            return redirect()->back();
        } catch (\Exception $e) {
            DB::rollback();

            toastr()->escapeHtml(false)->addError('Failed to update nursery and subscription.');
            return redirect()->back();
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

    public function contractStore(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'client_name' => 'required|string',
            'client_nid' => 'required|string',
            'fee' => 'required|numeric',
            'start_date' => 'required|date',
            'end_date' => 'required|date',
        ]);

        $data = $request->all();

        if ($request->has('id')) {
            $contract = Contract::find($request->id);

            $contract->update($data);
        } else {

            $contract = Contract::create($data);
        }

        toastr()->closeButton()->addSuccess('تم  انشاء عقد بنجاح.');
           return redirect()->route('nursery.sub.contract' , $contract->subscription_id);
    }
  
  	public function downloadContractPdf($id)
    {

        $subscription = Subscription::findOrFail($id);
        $nursery = Nursery::findOrFail($subscription->nursery_id);
        $contract = Contract::where('subscription_id', $id)->first();

        //$pdf = Pdf::loadView('backend.nursery.contract_pdf', compact('contract', 'nursery', 'subscription'));
      	
      	$mpdf = new Mpdf([
        	'mode' => 'utf-8',
    		'format' => 'A4',
    		'orientation' => 'P',
    		'default_font' => config('mpdf.default_font'),
    		'tempDir' => storage_path('app/mpdf-temp'),
    	]);
      	$html = View::make('backend.nursery.contract_pdf', compact('contract', 'nursery', 'subscription'))->render();
      	$mpdf->WriteHTML($html);
      	
        return $mpdf->Output('contract-' . $contract->id . '.pdf', 'D');

    }




    public function baseData($nurseryId)
    {
        // Define the default categories and their initial values
        $categories = [
            ['name' => 'Social Activity'],
            ['name' => 'Self Initiative'],
            ['name' => 'Problem Solving'],
            ['name' => 'Following Instructions'],
            ['name' => 'Ethics'],
            ['name' => 'Creativity'],
        ];

        foreach ($categories as $category) {
            DB::table('assessment_categories')->insert([
                'nursery_id' => $nurseryId,
                'name' => $category['name'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
