<?php

namespace App\Http\Controllers\dashboard\staf;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Nursery;
use Gate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    public function index()
    {
        if (Auth::guard('admin')->user()->can('access role')) {
            $nursery_id = Auth::guard('admin')->user()->nursery_id;
            $roles = Role::where('nursery_id', $nursery_id)->get();

            return view('backend.role.index', compact('roles'));
        } else {
            return abort(403, 'Unauthorized action.');
        }
    }

    public function store(Request $request)
    {
        if (Auth::guard('admin')->user()->canany(['access role','edit role'])) {
            $request->validate([
                'name' => 'required|string|max:255',
                'permissions' => 'required|array',
            ]);

            $nursery_id = Auth::guard('admin')->user()->nursery_id;

            // Check if a role with the same name already exists
            $existingRole = Role::where('name', $request->name)
                ->first();

            if ($existingRole) {
                toastr()->error('This role name is already taken. Please choose another name.');
                return redirect()->back()->withInput();
            }

            // Create the role
            $role = Role::create([
                'name' => $request->name,
                'nursery_id' => $nursery_id,
                'guard_name' => 'admin',
            ]);

            // Assign the selected permissions to the role
            $role->syncPermissions($request->permissions);

            toastr()->success('Role created successfully.');
            return redirect()->route('roles.index');
        } else {
            return abort(403, 'Unauthorized action.');
        }
    }

    public function update(Request $request, string $id)
    {
        if (Auth::guard('admin')->user()->canany(['access role','edit role'])) {
            $request->validate([
                'name' => 'required|string|max:255',
                'permissions' => 'required|array',
            ]);

            $nursery_id = Auth::guard('admin')->user()->nursery_id;
            $role = Role::where('id', $id)->where('nursery_id', $nursery_id)->firstOrFail();

            // Check if a role with the same name already exists (excluding the current role)
            $existingRole = Role::where('name', $request->name)
                ->where('id', '!=', $role->id)
                ->first();

            if ($existingRole) {
                toastr()->error('This role name is already taken. Please choose another name.');
                return redirect()->back()->withInput();
            }

            // Update the role's name
            $role->update([
                'name' => $request->name,
            ]);

            // Update the permissions
            $role->syncPermissions($request->permissions);

            toastr()->success('Role updated successfully.');
            return redirect()->route('roles.index');
        } else {
            return abort(403, 'Unauthorized action.');
        }
    }
    public function create()
    {
        if (Auth::guard('admin')->user()->canany(['access role','edit role'])) {
            $nursery_id = Auth::guard('admin')->user()->nursery_id;
            $nursery = Nursery::find($nursery_id);

            // Construct the role name
            $roleName = 'Admin' . $nursery->id;

            // Retrieve the role by the dynamically generated role name using LIKE
            $role = Role::where('name', 'like', '%' . $roleName . '%')->first();


            // Define all available permissions by categories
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
                'Holiday' => ['access Holiday', 'add Holiday', 'edit Holiday', 'delete Holiday'],
                'Tools' => ['access tools'],
                'Assessments' => ['access assessments', 'add assessments', 'edit assessments', 'delete assessments'],
              	'Supplier' => ['access supplier', 'add supplier', 'edit supplier', 'delete supplier'],
            	'Stock' => ['access stock', 'add stock', 'edit stock', 'delete stock'],
              	'Subscription history'=> ['access subscription history']
            ];

            // If the role exists, filter the permissions by category
            if ($role) {
                // Get the permissions associated with the role
                $rolePermissions = $role->permissions->pluck('name')->toArray();

                // Filter the permissions array to only show permissions assigned to the role
                $filteredPermissions = [];
                foreach ($permissions as $category => $categoryPermissions) {
                    $filteredCategoryPermissions = array_intersect($categoryPermissions, $rolePermissions);
                    if (!empty($filteredCategoryPermissions)) {
                        $filteredPermissions[$category] = $filteredCategoryPermissions;
                    }
                }
            } else {
                $filteredPermissions = [];
            }

            return view('backend.role.create', compact('filteredPermissions'));
        } else {
            return abort(403, 'Unauthorized action.');
        }
    }

    public function edit(string $id)
    {
        if (Auth::guard('admin')->user()->canany(['access role','edit role'])) {
            $nursery_id = Auth::guard('admin')->user()->nursery_id;
            $role = Role::where('id', $id)->where('nursery_id', $nursery_id)->firstOrFail();

             $roleName = 'Admin' . $nursery_id;
             $mainRole = Role::where('name', 'like', '%' . $roleName . '%')->first();
            // Define all available permissions by categories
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
                'Holiday' => ['access Holiday', 'add Holiday', 'edit Holiday', 'delete Holiday'],
                'Tools' => ['access tools'],
                'Assessments' => ['access assessments', 'add assessments', 'edit assessments', 'delete assessments'],
              	'Supplier' => ['access supplier', 'add supplier', 'edit supplier', 'delete supplier'],
            	'Stock' => ['access stock', 'add stock', 'edit stock', 'delete stock'],
              	'Subscription history'=> ['access subscription history']
            ];

            // Get the permissions associated with the role
            $rolePermissions = $mainRole->permissions->pluck('name')->toArray();

            // Filter the permissions array to only show permissions assigned to the role
            $filteredPermissions = [];
            foreach ($permissions as $category => $categoryPermissions) {
                $filteredCategoryPermissions = array_intersect($categoryPermissions, $rolePermissions);
                if (!empty($filteredCategoryPermissions)) {
                    $filteredPermissions[$category] = $filteredCategoryPermissions;
                }
            }


            return view('backend.role.edit', compact('role', 'filteredPermissions'));
        } else {
            return abort(403, 'Unauthorized action.');
        }
    }

    public function destroy(string $id)
    {
        if (Auth::guard('admin')->user()->can('delete role')) {
            $nursery_id = Auth::guard('admin')->user()->nursery_id;
            $role = Role::where('id', $id)->where('nursery_id', $nursery_id)->firstOrFail();
            $role->delete();

            toastr()->success('Role deleted successfully.');
            return redirect()->route('roles.index');
        } else {
            return abort(403, 'Unauthorized action.');
        }
    }

    public function deleteSelected(Request $request)
    {
        $ids = $request->input('ids');

            if (is_array($ids)) {

                Role::whereIn('id', $ids)->delete();
            return response()->json(['success' => 'Role deleted successfully.']);
        }

        return response()->json(['error' => 'Invalid request.'], 400);
    }
}
