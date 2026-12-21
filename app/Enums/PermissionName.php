<?php

namespace App\Enums;

enum PermissionName: string
{
    case PatientsView = 'patients.view';
    case PatientsManage = 'patients.manage';
    case QueueManage = 'queue.manage';
    case VitalsRecord = 'vitals.record';

    case ClinicalView = 'clinical.view';
    case ClinicalRecord = 'clinical.record';
    case LabViewSensitive = 'lab.view-sensitive';

    case ReferralsManage = 'referrals.manage';
    case RemindersSend = 'reminders.send';
    case BillingManage = 'billing.manage';

    case StockView = 'stock.view';
    case StockManage = 'stock.manage';
    case PricesManage = 'prices.manage';

    case ReportsClinical = 'reports.clinical';
    case ReportsFinance = 'reports.finance';

    case UsersManage = 'users.manage';
    case AuditView = 'audit.view';
    case PortalView = 'portal.view';
}
