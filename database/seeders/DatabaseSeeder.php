<?php

namespace Database\Seeders;

use App\Enums\EmploymentStatus;
use App\Enums\StaffProfession;
use App\Enums\UserRole;
use App\Models\StaffProfile;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database with baseline RBAC and synthetic local accounts.
     */
    public function run(): void
    {
        $this->call(RoleAndPermissionSeeder::class);

        $staffAccounts = [
            [
                'email' => 'owner@bubidan.test',
                'name' => 'Pemilik Praktik Demo',
                'phone' => '081200000001',
                'role' => UserRole::Owner,
                'employee_number' => 'STF-0001',
                'professional_title' => 'S.Keb',
                'profession' => StaffProfession::Owner,
                'license_number' => null,
            ],
            [
                'email' => 'admin@bubidan.test',
                'name' => 'Admin Praktik Demo',
                'phone' => '081200000002',
                'role' => UserRole::Admin,
                'employee_number' => 'STF-0002',
                'professional_title' => null,
                'profession' => StaffProfession::Administrator,
                'license_number' => null,
            ],
            [
                'email' => 'midwife@bubidan.test',
                'name' => 'Bidan Praktik Demo',
                'phone' => '081200000003',
                'role' => UserRole::Midwife,
                'employee_number' => 'STF-0003',
                'professional_title' => 'S.Tr.Keb., Bdn.',
                'profession' => StaffProfession::Midwife,
                'license_number' => 'SIPB-DEMO-0001',
            ],
            [
                'email' => 'pediatrician@bubidan.test',
                'name' => 'Dokter Anak Demo',
                'phone' => '081200000004',
                'role' => UserRole::Pediatrician,
                'employee_number' => 'STF-0004',
                'professional_title' => 'dr., Sp.A',
                'profession' => StaffProfession::Pediatrician,
                'license_number' => 'SIPD-DEMO-0001',
            ],
        ];

        foreach ($staffAccounts as $account) {
            $user = User::query()->firstOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'phone' => $account['phone'],
                    'email_verified_at' => now(),
                    'password' => Hash::make('password'),
                    'is_active' => true,
                ],
            );

            $user->syncRoles([$account['role']->value]);

            StaffProfile::query()->firstOrCreate(
                ['user_id' => $user->id],
                [
                    'employee_number' => $account['employee_number'],
                    'full_name' => $account['name'],
                    'professional_title' => $account['professional_title'],
                    'profession' => $account['profession'],
                    'license_number' => $account['license_number'],
                    'license_expiry_date' => $account['license_number'] !== null ? now()->addYears(3)->toDateString() : null,
                    'employment_status' => EmploymentStatus::Active,
                    'joined_at' => now()->toDateString(),
                ],
            );
        }

        $parentUser = User::query()->firstOrCreate(
            ['email' => 'parent@bubidan.test'],
            [
                'name' => 'Orang Tua Demo',
                'phone' => '081200000005',
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
                'is_active' => true,
            ],
        );

        $parentUser->syncRoles([UserRole::Parent->value]);
    }
}
