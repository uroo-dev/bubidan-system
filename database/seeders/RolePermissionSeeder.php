<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    /**
     * Seed the baseline BUBIDAN roles, permissions, and demo accounts.
     */
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            'patients.view', 'patients.manage', 'queue.manage', 'vitals.record',
            'clinical.view', 'clinical.record', 'lab.view-sensitive',
            'referrals.manage', 'reminders.send', 'billing.manage',
            'stock.view', 'stock.manage', 'prices.manage',
            'reports.clinical', 'reports.finance',
            'users.manage', 'audit.view',
            'portal.view',
        ];

        foreach ($permissions as $permission) {
            Permission::query()->firstOrCreate(['name' => $permission]);
        }

        $roles = [
            'owner' => [
                'patients.view', 'stock.view', 'stock.manage', 'prices.manage',
                'reports.clinical', 'reports.finance', 'users.manage', 'audit.view',
            ],
            'bidan' => [
                'patients.view', 'patients.manage', 'queue.manage', 'vitals.record',
                'clinical.view', 'clinical.record', 'lab.view-sensitive',
                'referrals.manage', 'reminders.send', 'stock.view', 'reports.clinical',
            ],
            'asisten' => [
                'patients.view', 'queue.manage', 'vitals.record',
                'reminders.send', 'stock.view',
            ],
            'admin' => [
                'patients.view', 'patients.manage', 'queue.manage',
                'reminders.send', 'billing.manage', 'stock.view', 'stock.manage',
            ],
            'pasien' => ['portal.view'],
        ];

        foreach ($roles as $name => $perms) {
            $role = Role::query()->firstOrCreate(['name' => $name]);
            $role->syncPermissions($perms);
        }

        $owner = User::query()->firstOrCreate(
            ['email' => 'owner@bubidan.test'],
            [
                'name' => 'Owner Demo',
                'password' => Hash::make('password'),
                'is_active' => true,
            ],
        );
        $owner->syncRoles(['owner']);

        $bidan = User::query()->firstOrCreate(
            ['email' => 'bidan@bubidan.test'],
            [
                'name' => 'Bidan Demo',
                'phone' => '081234567899',
                'password' => Hash::make('password'),
                'is_active' => true,
            ],
        );
        $bidan->syncRoles(['bidan', 'admin']);

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
