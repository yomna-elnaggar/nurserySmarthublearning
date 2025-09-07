<?php

namespace App\Http\Controllers\superAdminDashboard;

use App\Http\Controllers\Controller;
use App\Models\Package;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PackageController extends Controller
{
    public function index(){

        $packages =  Package::get();
        return view('backend.package.index', compact('packages'));
    }

    public function create(){
        $permissions = [
            'Teacher' => ['access teacher', 'add teacher', 'edit teacher', 'delete teacher'],
            'Role' => ['access role', 'add role', 'edit role', 'delete role'],
            'Kid' => ['access kid', 'add kid', 'edit kid', 'delete kid'],
            'Group' => ['access group', 'add group', 'edit group', 'delete group'],
            'Subject' => ['access subject', 'add subject', 'edit subject', 'delete subject'],
            'Classroom' => ['access classroom', 'add classroom', 'edit classroom', 'delete classroom'],
            'Medication' => ['access medication', 'add medication', 'edit medication', 'delete medication'],
            'Calendar' => ['access calendar', 'add calendar', 'edit calendar', 'delete calendar'],
            'Financial' => ['access financial', 'add financial', 'edit financial', 'delete financial'],
            'Staff' => ['access staff', 'add staff', 'edit staff', 'delete staff'],
            'Settings' => ['access settings'],
            'Leave' => ['access leave', 'add leave', 'edit leave', 'delete leave'],
            'Gallery' => ['access Gallery', 'add Gallery', 'edit Gallery', 'delete Gallery'],
            'Report' => ['access report'],
            'Menu' => ['access menu', 'add menu', 'edit menu', 'delete menu'],
            'Chat' => ['access chat'],
            'Holiday' =>['access Holiday', 'add Holiday', 'edit Holiday', 'delete Holiday'],
            'tools' =>['access tools'],
            'assessments' =>['access assessments', 'add assessments', 'edit assessments', 'delete assessments'],
            'Supplier' => ['access supplier', 'add supplier', 'edit supplier', 'delete supplier'],
            'Stock' => ['access stock', 'add stock', 'edit stock', 'delete stock'],
          	'Subscription history'=> ['access subscription history']
        ];
        return view('backend.package.form',compact('permissions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'no_day' => 'required|integer|min:1', 
            'price' => 'required|numeric', 
            'description' => 'nullable|string',
            'permissions' => 'required|array',
        ]);

        $package = new Package();
        $package->name = $request->name;
        $package->no_day = $request->no_day;
        $package->price = $request->price;
        $package->description = $request->description;
        $package->save();

        foreach ($request->permissions as $permission) {
            $package->permissions()->attach(Permission::where('name', $permission)->first());
        }

        return redirect()->route('package.index')->with('success', 'تمت إضافة الباقة بنجاح!');
    }

    public function edit($id)
    {
        $package = Package::with('permissions')->findOrFail($id);

        $permissions = [
            'Teacher' => ['access teacher', 'add teacher', 'edit teacher', 'delete teacher'],
            'Role' => ['access role', 'add role', 'edit role', 'delete role'],
            'Kid' => ['access kid', 'add kid', 'edit kid', 'delete kid'],
            'Group' => ['access group', 'add group', 'edit group', 'delete group'],
            'Subject' => ['access subject', 'add subject', 'edit subject', 'delete subject'],
            'Classroom' => ['access classroom', 'add classroom', 'edit classroom', 'delete classroom'],
            'Medication' => ['access medication', 'add medication', 'edit medication', 'delete medication'],
            'Calendar' => ['access calendar', 'add calendar', 'edit calendar', 'delete calendar'],
            'Financial' => ['access financial', 'add financial', 'edit financial', 'delete financial'],
            'Staff' => ['access staff', 'add staff', 'edit staff', 'delete staff'],
            'Settings' => ['access settings'],
            'Leave' => ['access leave', 'add leave', 'edit leave', 'delete leave'],
            'Gallery' => ['access Gallery', 'add Gallery', 'edit Gallery', 'delete Gallery'],
            'Report' => ['access report'],
            'Menu' => ['access menu', 'add menu', 'edit menu', 'delete menu'],
            'Chat' => ['access chat'],
            'Holiday' =>['access Holiday', 'add Holiday', 'edit Holiday', 'delete Holiday'],
            'tools' =>['access tools'],
            'assessments' =>['access assessments', 'add assessments', 'edit assessments', 'delete assessments'],
            'Supplier' => ['access supplier', 'add supplier', 'edit supplier', 'delete supplier'],
            'Stock' => ['access stock', 'add stock', 'edit stock', 'delete stock'],
          	'Subscription history'=> ['access subscription history']
        ];
        return view('backend.package.form', compact('package', 'permissions'));
    }

    public function update(Request $request, $id)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'no_day' => 'required|integer',
        'price' => 'required|numeric',
        'description' => 'nullable|string',
        'permissions' => 'required|array',
    ]);

    $package = Package::findOrFail($id);
    $package->name = $request->name;
    $package->no_day = $request->no_day;
    $package->price = $request->price;
    $package->description = $request->description;
    $package->save();

    // Update the package's permissions
    $package->permissions()->sync(Permission::whereIn('name', $request->permissions)->get());

    // Get all nurseries assigned to this package
    $nurseries = $package->nurseries;

    foreach ($nurseries as $nursery) {
        // Update nursery end date based on package days
        $start_date = Carbon::parse($nursery->start_date);
        $nursery->update([
            'end_date' => $start_date->copy()->addDays($package->no_day),
        ]);

        // Get the updated permissions
        $permissions = Permission::whereIn('name', $request->permissions)->get();

        // Loop through all admins in the nursery to check their roles and permissions
        $admins = $nursery->admins;

        foreach ($admins as $admin) {
            // Get the roles of the admin
            $roles = $admin->roles;

            foreach ($roles as $role) {
                // Get the current permissions of this role
                $rolePermissions = $role->permissions;

                // Find any permissions that should be revoked (i.e., no longer part of the updated permissions)
                $permissionsToRevoke = $rolePermissions->filter(function ($rolePermission) use ($permissions) {
                    return !$permissions->contains('id', $rolePermission->id);
                });

                // Revoke unwanted permissions
                foreach ($permissionsToRevoke as $permissionToRevoke) {
                    $role->revokePermissionTo($permissionToRevoke);
                }

                // Attach the new permissions to the role (synchronizing)
                $role->syncPermissions($permissions);
            }
        }
    }

    return redirect()->route('package.index')->with('success', 'Package updated successfully and related nurseries adjusted!');
}






    // Delete a package
    public function destroy($id)
    {
        $package = Package::findOrFail($id);
        $package->delete();

        return redirect()->back()->with('success', 'Package deleted successfully!');
    }

    // Delete selected packages
    public function deleteSelected(Request $request)
    {
        $ids = $request->ids;
        Package::whereIn('id', $ids)->delete();

        return response()->json(['success' => 'Selected packages deleted successfully!']);
    }


}
