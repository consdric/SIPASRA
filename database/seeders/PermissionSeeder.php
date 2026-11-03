<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'ticket.view',
            'ticket.create',
            'ticket.update',
            'ticket.delete',
            'ticket.verify',
            'ticket.assign',
            'ticket.update-status',
            'ticket.view-all',
            'ticket.view-own',

            'worklog.view',
            'worklog.create',
            'worklog.update',

            'report.view',
            'report.export',

            'master.view',
            'master.create',
            'master.update',
            'master.delete',

            'user.view',
            'user.create',
            'user.update',
            'user.delete',
        ];

        foreach ($permissions as $permissionName) {
            Permission::firstOrCreate([
                'name' => $permissionName,
                'guard_name' => 'web',
            ]);
        }

        // Least privilege mapping
        $rolePermissions = [
            'Mahasiswa' => [
                'ticket.view',
                'ticket.view-own',
                'ticket.create',
            ],
            'Helpdesk' => [
                'ticket.view',
                'ticket.view-all',
                'ticket.create',
                'ticket.update',
                'ticket.delete',
                'ticket.verify',
                'ticket.assign',
                'ticket.update-status',
                'worklog.view',
                'report.view',
                'report.export',
                'master.view',
                'master.create',
                'master.update',
                'master.delete',
                'user.view',
                'user.create',
                'user.update',
            ],
            'Teknisi' => [
                'ticket.view',
                'ticket.update-status',
                'worklog.view',
                'worklog.create',
                'worklog.update',
            ],
            'Manajemen' => [
                'ticket.view',
                'ticket.view-all',
                'worklog.view',
                'report.view',
                'report.export',
            ],
            'Administrator' => $permissions,
        ];

        foreach ($rolePermissions as $roleName => $perms) {
            $role = Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
            $role->syncPermissions($perms);
        }
    }
}

