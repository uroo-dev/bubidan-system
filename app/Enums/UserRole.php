<?php

namespace App\Enums;

enum UserRole: string
{
    case Owner = 'owner';
    case Bidan = 'bidan';
    case Asisten = 'asisten';
    case Admin = 'admin';
    case Pasien = 'pasien';

    public function label(): string
    {
        return match ($this) {
            self::Owner => 'Pemilik Praktik',
            self::Bidan => 'Bidan',
            self::Asisten => 'Asisten',
            self::Admin => 'Admin',
            self::Pasien => 'Pasien',
        };
    }

    /**
     * Get the default permissions assigned to this role.
     *
     * @return list<PermissionName>
     */
    public function defaultPermissions(): array
    {
        return match ($this) {
            self::Owner => [
                PermissionName::PatientsView,
                PermissionName::StockView,
                PermissionName::StockManage,
                PermissionName::PricesManage,
                PermissionName::ReportsClinical,
                PermissionName::ReportsFinance,
                PermissionName::UsersManage,
                PermissionName::AuditView,
            ],
            self::Bidan => [
                PermissionName::PatientsView,
                PermissionName::PatientsManage,
                PermissionName::QueueManage,
                PermissionName::VitalsRecord,
                PermissionName::ClinicalView,
                PermissionName::ClinicalRecord,
                PermissionName::LabViewSensitive,
                PermissionName::ReferralsManage,
                PermissionName::RemindersSend,
                PermissionName::StockView,
                PermissionName::ReportsClinical,
            ],
            self::Asisten => [
                PermissionName::PatientsView,
                PermissionName::QueueManage,
                PermissionName::VitalsRecord,
                PermissionName::RemindersSend,
                PermissionName::StockView,
            ],
            self::Admin => [
                PermissionName::PatientsView,
                PermissionName::PatientsManage,
                PermissionName::QueueManage,
                PermissionName::RemindersSend,
                PermissionName::BillingManage,
                PermissionName::StockView,
                PermissionName::StockManage,
            ],
            self::Pasien => [
                PermissionName::PortalView,
            ],
        };
    }
}
