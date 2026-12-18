<?php

namespace App\Enums;

enum UserRole: string
{
    case Owner = 'owner';
    case Admin = 'admin';
    case Midwife = 'midwife';
    case Pediatrician = 'pediatrician';
    case Parent = 'parent';

    public function label(): string
    {
        return match ($this) {
            self::Owner => 'Pemilik Praktik',
            self::Admin => 'Admin / Resepsionis',
            self::Midwife => 'Bidan',
            self::Pediatrician => 'Dokter Anak',
            self::Parent => 'Orang Tua / Wali',
        };
    }

    /**
     * Get the least-privilege default permissions for this role.
     *
     * @return list<PermissionName>
     */
    public function defaultPermissions(): array
    {
        return match ($this) {
            self::Owner => [
                PermissionName::PatientsView,
                PermissionName::AppointmentsManage,
                PermissionName::FinanceView,
                PermissionName::FinanceManage,
                PermissionName::InventoryView,
                PermissionName::InventoryManage,
                PermissionName::UsersManage,
                PermissionName::ReportsView,
                PermissionName::SettingsManage,
                PermissionName::AuditLogsView,
            ],
            self::Admin => [
                PermissionName::PatientsView,
                PermissionName::PatientsCreate,
                PermissionName::PatientsUpdate,
                PermissionName::PatientsVerifyGuardian,
                PermissionName::AppointmentsManage,
                PermissionName::FinanceView,
                PermissionName::FinanceManage,
                PermissionName::InventoryView,
                PermissionName::InventoryManage,
                PermissionName::ReportsView,
            ],
            self::Midwife => [
                PermissionName::PatientsView,
                PermissionName::PregnancyView,
                PermissionName::PregnancyCreate,
                PermissionName::PregnancyUpdate,
                PermissionName::MedicalRecordsView,
                PermissionName::MedicalRecordsCreate,
                PermissionName::MedicalRecordsCorrect,
                PermissionName::ChildHealthView,
                PermissionName::ImmunizationManage,
                PermissionName::PrescriptionsCreate,
                PermissionName::InventoryView,
                PermissionName::ReportsView,
            ],
            self::Pediatrician => [
                PermissionName::PatientsView,
                PermissionName::MedicalRecordsView,
                PermissionName::MedicalRecordsCreate,
                PermissionName::MedicalRecordsCorrect,
                PermissionName::ChildHealthView,
                PermissionName::ChildHealthCreate,
                PermissionName::ChildHealthUpdate,
                PermissionName::ChildRecordsCorrect,
                PermissionName::ImmunizationManage,
                PermissionName::PrescriptionsCreate,
                PermissionName::InventoryView,
                PermissionName::ReportsView,
            ],
            self::Parent => [
                PermissionName::PortalAccess,
                PermissionName::AppointmentsBookOwn,
            ],
        };
    }
}
