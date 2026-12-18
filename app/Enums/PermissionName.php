<?php

namespace App\Enums;

enum PermissionName: string
{
    case PatientsView = 'patients.view';
    case PatientsCreate = 'patients.create';
    case PatientsUpdate = 'patients.update';
    case PatientsVerifyGuardian = 'patients.verify_guardian';

    case PregnancyView = 'pregnancy.view';
    case PregnancyCreate = 'pregnancy.create';
    case PregnancyUpdate = 'pregnancy.update';

    case MedicalRecordsView = 'medical_records.view';
    case MedicalRecordsCreate = 'medical_records.create';
    case MedicalRecordsCorrect = 'medical_records.correct';

    case ChildHealthView = 'child_health.view';
    case ChildHealthCreate = 'child_health.create';
    case ChildHealthUpdate = 'child_health.update';
    case ChildRecordsCorrect = 'child_records.correct';

    case ImmunizationManage = 'immunization.manage';
    case AppointmentsManage = 'appointments.manage';
    case AppointmentsBookOwn = 'appointments.book_own';

    case FinanceView = 'finance.view';
    case FinanceManage = 'finance.manage';

    case InventoryView = 'inventory.view';
    case InventoryManage = 'inventory.manage';
    case PrescriptionsCreate = 'prescriptions.create';

    case UsersManage = 'users.manage';
    case ReportsView = 'reports.view';
    case SettingsManage = 'settings.manage';
    case AuditLogsView = 'audit_logs.view';
    case PortalAccess = 'portal.access';
}
