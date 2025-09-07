<?php

namespace App\Http\Controllers\dashboard\staf;

use App\Models\Admin;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Spatie\Permission\Models\Role;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class StaffController extends Controller
{
    public function index()
    {
        if (Auth::guard('admin')->user()->can('access staff')) {
            $nursery_id = Auth::guard('admin')->user()->nursery_id;
            $admins = Admin::where('nursery_id', $nursery_id)->paginate(30);
            $roles = Role::where('nursery_id', $nursery_id)->get();
            return view('backend.staff.index', compact('admins','roles'));
        } else {
        
            return abort(403, 'Unauthorized action.');
        }
    }

    public function store(Request $request)
    {
        if (Auth::guard('admin')->user()->can('add staff')) {
        //   dd($request->all());
            $request->validate([
                'name' => 'required|string|max:255',
                'phone_number' => 'required|string|max:15',
                'email' => 'required|string|email|max:255|unique:admins',
                'role_id' => 'required|exists:roles,id',
              	'base_salary' => 'required|numeric',
                'password' => 'required|string',
            ]);
            $nursery_id = Auth::guard('admin')->user()->nursery_id;
            $admin = new Admin();
            $admin->name = $request->name;
            $admin->phone_number = $request->phone_number;
            $admin->email = $request->email;
            $admin->password = bcrypt($request->password); 
          	$admin->base_salary = $request->base_salary;
            $admin->nursery_id = $nursery_id;
            
            $admin->save();
          
          
          	$admin->salaries()->create([
                'month' => now()->format('Y-m-d'),
                'base_salary' => $request->base_salary,
                'bonus' => 0,
                'deduction' => 0,
                'net_salary' => $request->base_salary,
                'nursery_id' => $nursery_id,
            ]);

            
            $role = Role::findById($request->role_id);
            $admin->assignRole($role);

            return redirect()->back()->with('success', 'Staff member added successfully!');
        } else {
          
            return abort(403, 'Unauthorized action.');
        }
    }


    public function update(Request $request,$id)
    {
        if (Auth::guard('admin')->user()->can('edit staff')) {
            $request->validate([
            
                'name' => 'required|string|max:255',
                'phone_number' => 'required|string|max:15',
              	'base_salary' => 'required|numeric',
                'email' => 'required|string|email|max:255|unique:admins,email,' . $id,
                'role_id' => 'required|exists:roles,id',
                'password' => 'nullable|string', 
            ]);
        
            $admin = Admin::findOrFail($id);
            $admin->name = $request->name;
            $admin->phone_number = $request->phone_number;
            $admin->email = $request->email;
          	$admin->base_salary = $request->base_salary;
        
            if ($request->filled('password')) {
                $admin->password = bcrypt($request->password);
            }
            $role = Role::findById($request->role_id);
            $admin->syncRoles( $role);
            $admin->save();
          
          	$date = Carbon::now()->format('Y-m-d');
            // $date = '2025-02-05';
            $admin->salaries()->updateOrCreate(
                [
                    'month' => $date,
                ],
                [
                    'base_salary' => $request->base_salary,
                    'bonus' => 0,
                    'deduction' => 0,
                    'net_salary' => $request->base_salary,
                    'nursery_id' => $admin->nursery_id, 
                ]
            );
        
            return redirect()->route('staff.index')->with('success', 'Staff member updated successfully!');
        } else {
            
            return abort(403, 'Unauthorized action.');
        }
    }
    
    
    public function destroy(Request $request,$id)
    {
        if (Auth::guard('admin')->user()->can('delete staff')) {

            $admin = Admin::findOrFail($id);

            $admin->removeRole($admin->roles->first()->name);

            $admin->delete();

            return redirect()->back()->with('success', 'Staff member deleted successfully!');
        } else {
           
            return abort(403, 'Unauthorized action.');
        }
    }
    public function deleteSelected(Request $request)
    {
        $ids = $request->input('ids');
    
        if (is_array($ids)) {
            $ids = array_filter($ids, function($id) {
                return $id != 1;
            });
    
            // Proceed with deletion if there are remaining ids
            if (!empty($ids)) {
                Admin::whereIn('id', $ids)->delete();
                return response()->json(['success' => 'Invoices deleted successfully.']);
            }
    
            return response()->json(['error' => 'No valid invoices to delete.'], 400);
        }
    
        return response()->json(['error' => 'Invalid request.'], 400);
    }
    


}
