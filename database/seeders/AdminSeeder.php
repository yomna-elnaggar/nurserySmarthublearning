<?php

namespace Database\Seeders;

use App\Models\Kid;
use App\Models\Admin;
use App\Models\Group;
use App\Models\Nursery;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\Classroom;
use App\Models\SuperAdmin;
use App\Models\InvoiceType;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        /// for super admin dashboard

    // SuperAdmin creation or update
    $SuperAdmin = SuperAdmin::updateOrCreate(
        ['email' => 'SuperAdmin@SuperAdmin.com'],
        ['password' => Hash::make('123456')]
    );

    // Nursery creation or update
    $Nursery = Nursery::updateOrCreate(
        ['email' => 'Admin@Admin.com'],
        [
            'name' => 'AlAmel',
            'phone_number' => '0100025229889',
            'password' => '123456'
        ]
    );

    // Admin creation or update
    $Admin = Admin::updateOrCreate(
        ['email' => 'admin@admin.com'],
        [
            'name' => 'AlAmel',
            'phone_number' => '0100025229889',
            'password' => Hash::make('123456'),
            'nursery_id' => $Nursery->id
        ]
    );

    // Kid creation or update
    $kid = Kid::updateOrCreate(
        ['name' => 'Kid 1', 'birth_date' => '2022-02-05'],
        [
            'gender' => 'male',
            'nursery_id' => $Admin->nursery_id
        ]
    );

    // Subjects creation or update
    $subjectNames = ['subject 1', 'subject 2', 'subject 3'];
    foreach ($subjectNames as $name) {
        Subject::updateOrCreate(
            ['name' => $name, 'nursery_id' => 1],
            ['name' => $name]
        );
    }

    // Groups creation or update
    $groupNames = ['group 1', 'group 2', 'group 3'];
    foreach ($groupNames as $name) {
        Group::updateOrCreate(
            ['name' => $name, 'nursery_id' => 1],
            ['name' => $name]
        );
    }

    // Invoice Types creation or update
    $invoiceNames = ['Revenue', 'Expenses'];
    foreach ($invoiceNames as $name) {
        InvoiceType::updateOrCreate(
            ['name' => $name],
            ['name' => $name]
        );
    }

    // Role creation or update
    $Role1 = Role::updateOrCreate(
        ['name' => 'SuperAdmin', 'guard_name' => 'admin']
    );

    // Assign role to Admin
    $Admin->assignRole($Role1);

    // Permissions creation or update
    $permissions = [
        'access teacher', 'add teacher', 'edit teacher', 'delete teacher',
        'access role', 'add role', 'edit role', 'delete role',
        'access kid', 'add kid', 'edit kid', 'delete kid',
        'access group', 'add group', 'edit group', 'delete group',
        'access subject', 'add subject', 'edit subject', 'delete subject',
        'access classroom', 'add classroom', 'edit classroom', 'delete classroom',
        'access medication', 'add medication', 'edit medication', 'delete medication',
        'access calendar', 'add calendar', 'edit calendar', 'delete calendar',
        'access financial', 'add financial', 'edit financial', 'delete financial',
        'access staff', 'add staff', 'edit staff', 'delete staff',
        'access settings',
        'access leave', 'add leave', 'edit leave', 'delete leave',
        'add Gallery', 'delete Gallery', 'access Gallery', 'edit Gallery',
        'access report',
        'add menu', 'delete menu', 'access menu', 'edit menu',
        'access chat',
        'access Holiday', 'add Holiday', 'edit Holiday', 'delete Holiday',
        'access tools',
        'access assessments', 'add assessments', 'edit assessments', 'delete assessments',
      	'access supplier', 'add supplier', 'edit supplier', 'delete supplier',
        'access stock', 'add stock', 'edit stock', 'delete stock',
      	'access subscription history'
    ];

    foreach ($permissions as $permission) {
        Permission::updateOrCreate(
            ['name' => $permission, 'guard_name' => 'admin'],
            ['name' => $permission, 'guard_name' => 'admin']
        );
    }

    // Assign all permissions to the SuperAdmin role
    $Role1->givePermissionTo(Permission::where('guard_name', 'admin')->get());



    }
}
