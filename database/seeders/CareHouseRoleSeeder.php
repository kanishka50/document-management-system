<?php

namespace Database\Seeders;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Route;

class CareHouseRoleSeeder extends Seeder
{
    public function run()
    {
        // Clear existing data
        Role::query()->delete();
        Permission::query()->delete();
        User::query()->delete();

        // Create permissions for care house system
        $allPermission = [
            // User Management
            ['name' => 'manage user', 'guard_name' => 'web'],
            ['name' => 'create user', 'guard_name' => 'web'],
            ['name' => 'edit user', 'guard_name' => 'web'],
            ['name' => 'delete user', 'guard_name' => 'web'],
            ['name' => 'show user', 'guard_name' => 'web'],

            // Role Management
            ['name' => 'manage role', 'guard_name' => 'web'],
            ['name' => 'create role', 'guard_name' => 'web'],
            ['name' => 'edit role', 'guard_name' => 'web'],
            ['name' => 'delete role', 'guard_name' => 'web'],

            // Client Management
            ['name' => 'manage client', 'guard_name' => 'web'],
            ['name' => 'create client', 'guard_name' => 'web'],
            ['name' => 'edit client', 'guard_name' => 'web'],
            ['name' => 'delete client', 'guard_name' => 'web'],
            ['name' => 'show client', 'guard_name' => 'web'],

            // Contact Management
            ['name' => 'manage contact', 'guard_name' => 'web'],
            ['name' => 'create contact', 'guard_name' => 'web'],
            ['name' => 'edit contact', 'guard_name' => 'web'],
            ['name' => 'delete contact', 'guard_name' => 'web'],

            // Document Management (Full)
            ['name' => 'manage document', 'guard_name' => 'web'],
            ['name' => 'create document', 'guard_name' => 'web'],
            ['name' => 'edit document', 'guard_name' => 'web'],
            ['name' => 'delete document', 'guard_name' => 'web'],
            ['name' => 'show document', 'guard_name' => 'web'],

            // Personal Document Management
            ['name' => 'manage my document', 'guard_name' => 'web'],
            ['name' => 'edit my document', 'guard_name' => 'web'],
            ['name' => 'delete my document', 'guard_name' => 'web'],
            ['name' => 'show my document', 'guard_name' => 'web'],
            ['name' => 'create my document', 'guard_name' => 'web'],

            // Category Management
            ['name' => 'manage category', 'guard_name' => 'web'],
            ['name' => 'create category', 'guard_name' => 'web'],
            ['name' => 'edit category', 'guard_name' => 'web'],
            ['name' => 'delete category', 'guard_name' => 'web'],

            // Sub Category Management
            ['name' => 'manage sub category', 'guard_name' => 'web'],
            ['name' => 'create sub category', 'guard_name' => 'web'],
            ['name' => 'edit sub category', 'guard_name' => 'web'],
            ['name' => 'delete sub category', 'guard_name' => 'web'],

            // Tag Management
            ['name' => 'manage tag', 'guard_name' => 'web'],
            ['name' => 'create tag', 'guard_name' => 'web'],
            ['name' => 'edit tag', 'guard_name' => 'web'],
            ['name' => 'delete tag', 'guard_name' => 'web'],

            // Stage Management
            ['name' => 'manage Stage', 'guard_name' => 'web'],
            ['name' => 'create Stage', 'guard_name' => 'web'],
            ['name' => 'edit Stage', 'guard_name' => 'web'],
            ['name' => 'delete Stage', 'guard_name' => 'web'],

            // Reminder Management
            ['name' => 'manage reminder', 'guard_name' => 'web'],
            ['name' => 'create reminder', 'guard_name' => 'web'],
            ['name' => 'edit reminder', 'guard_name' => 'web'],
            ['name' => 'delete reminder', 'guard_name' => 'web'],
            ['name' => 'show reminder', 'guard_name' => 'web'],
            ['name' => 'manage my reminder', 'guard_name' => 'web'],

            // Document Features
            ['name' => 'manage document history', 'guard_name' => 'web'],
            ['name' => 'download document', 'guard_name' => 'web'],
            ['name' => 'preview document', 'guard_name' => 'web'],

            // Comment System
            ['name' => 'manage comment', 'guard_name' => 'web'],
            ['name' => 'create comment', 'guard_name' => 'web'],

            // Version Control
            ['name' => 'manage version', 'guard_name' => 'web'],
            ['name' => 'create version', 'guard_name' => 'web'],

            // Document Sharing
            ['name' => 'manage share document', 'guard_name' => 'web'],
            ['name' => 'delete share document', 'guard_name' => 'web'],
            ['name' => 'create share document', 'guard_name' => 'web'],

            // Mail System
            ['name' => 'manage mail', 'guard_name' => 'web'],
            ['name' => 'send mail', 'guard_name' => 'web'],

            // Settings Management
            ['name' => 'manage account settings', 'guard_name' => 'web'],
            ['name' => 'manage password settings', 'guard_name' => 'web'],
            ['name' => 'manage general settings', 'guard_name' => 'web'],
            ['name' => 'manage company settings', 'guard_name' => 'web'],
            ['name' => 'manage email settings', 'guard_name' => 'web'],
            ['name' => 'manage notification', 'guard_name' => 'web'],
            ['name' => 'edit notification', 'guard_name' => 'web'],
            ['name' => 'manage 2FA settings', 'guard_name' => 'web'],

            // Logged History
            ['name' => 'manage logged history', 'guard_name' => 'web'],
            ['name' => 'delete logged history', 'guard_name' => 'web'],

            // Note Management
            ['name' => 'manage note', 'guard_name' => 'web'],
            ['name' => 'create note', 'guard_name' => 'web'],
            ['name' => 'edit note', 'guard_name' => 'web'],
            ['name' => 'delete note', 'guard_name' => 'web'],
        ];

        Permission::insert($allPermission);

        // 1. ADMIN ROLE (Super Admin + Owner combined)
        $adminRole = new Role();
        $adminRole->name = 'admin';
        $adminRole->guard_name = 'web';
        $adminRole->save();
        $adminPermissions = [
            // Full User Management
            'manage user', 'create user', 'edit user', 'delete user', 'show user',
            'manage role', 'create role', 'edit role', 'delete role',

            // Client Management
            'manage client', 'create client', 'edit client', 'delete client', 'show client',

            // Full Document Management
            'manage document', 'create document', 'edit document', 'delete document', 'show document',
            'manage my document', 'edit my document', 'delete my document', 'show my document', 'create my document',

            // System Organization
            'manage category', 'create category', 'edit category', 'delete category',
            'manage sub category', 'create sub category', 'edit sub category', 'delete sub category',
            'manage tag', 'create tag', 'edit tag', 'delete tag',
            'manage Stage', 'create Stage', 'edit Stage', 'delete Stage',

            // All Document Features
            'manage share document', 'create share document', 'delete share document',
            'manage document history', 'download document', 'preview document',
            'manage comment', 'create comment', 'manage version', 'create version',

            // Reminders
            'manage reminder', 'create reminder', 'edit reminder', 'delete reminder', 'show reminder',
            'manage my reminder',

            // Contact & Communication
            'manage contact', 'create contact', 'edit contact', 'delete contact',
            'manage mail', 'send mail',

            // System Settings
            'manage general settings', 'manage company settings', 'manage email settings',
            'manage notification', 'edit notification', 'manage 2FA settings',
            'manage account settings', 'manage password settings',

            // History & Notes
            'manage logged history', 'delete logged history',
            'manage note', 'create note', 'edit note', 'delete note',
        ];
        $adminRole->givePermissionTo($adminPermissions);

        // 2. EMPLOYEE ROLE (Staff members)
        $employeeRole = new Role();
        $employeeRole->name = 'employee';
        $employeeRole->guard_name = 'web';
        $employeeRole->save();
        $employeePermissions = [
            // Document Management (Full for work)
            'manage document', 'create document', 'edit document', 'delete document', 'show document',
            'manage my document', 'edit my document', 'delete my document', 'show my document', 'create my document',

            // Organization Tools
            'manage category', 'create category', 'edit category', 'delete category',
            'manage sub category', 'create sub category', 'edit sub category', 'delete sub category',
            'manage tag', 'create tag', 'edit tag', 'delete tag',

            // Document Features
            'manage share document', 'create share document', 'delete share document',
            'manage document history', 'download document', 'preview document',
            'manage comment', 'create comment', 'manage version', 'create version',

            // Reminders
            'manage reminder', 'create reminder', 'edit reminder', 'delete reminder', 'show reminder',
            'manage my reminder',

            // Contact Management
            'manage contact', 'create contact', 'edit contact', 'delete contact',
            'manage mail', 'send mail',

            // Personal Settings
            'manage account settings', 'manage password settings', 'manage 2FA settings',

            // Notes
            'manage note', 'create note', 'edit note', 'delete note',
        ];
        $employeeRole->givePermissionTo($employeePermissions);

        // 3. CLIENT ROLE (Patients/Residents and families - View only)
        $clientRole = new Role();
        $clientRole->name = 'client';
        $clientRole->guard_name = 'web';
        $clientRole->save();
        $clientPermissions = [
            // View Only Access
            'show document', 'show my document', 'manage my document',
            'download document', 'preview document',

            // Basic Interaction
            'create comment',

            // Personal Reminders
            'manage my reminder',

            // Personal Settings
            'manage account settings', 'manage password settings', 'manage 2FA settings',
        ];
        $clientRole->givePermissionTo($clientPermissions);

        // Create default admin user
        $admin = User::create([
            'first_name' => 'Care House',
            'last_name' => 'Administrator',
            'email' => 'admin@carehouse.com',
            'password' => Hash::make('password123'),
            'type' => 'admin',
            'lang' => 'english',
            'email_verified_at' => now(),
            'profile' => 'avatar.png',
            'is_active' => 1,
        ]);
        $admin->assignRole($adminRole);

        // Create sample employee
        $employee = User::create([
            'first_name' => 'John',
            'last_name' => 'Staff',
            'email' => 'staff@carehouse.com',
            'password' => Hash::make('password123'),
            'type' => 'employee',
            'lang' => 'english',
            'email_verified_at' => now(),
            'profile' => 'avatar.png',
            'is_active' => 1,
        ]);
        $employee->assignRole($employeeRole);

        // Create sample client
        $client = User::create([
            'first_name' => 'Jane',
            'last_name' => 'Patient',
            'email' => 'patient@carehouse.com',
            'password' => Hash::make('password123'),
            'type' => 'client',
            'lang' => 'english',
            'email_verified_at' => now(),
            'profile' => 'avatar.png',
            'is_active' => 1,
        ]);
        $client->assignRole($clientRole);

        // Initialize default templates and settings
        defaultTemplate(1);
    }
}