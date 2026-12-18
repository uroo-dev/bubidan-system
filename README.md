<div align="center">

# BUBIDAN

### Integrated Maternal & Child Healthcare Platform

*Connecting midwifery practices, pediatric care, and parents in one secure digital ecosystem.*

<p>
  <a href="https://www.php.net/"><img src="https://img.shields.io/badge/PHP-8.4%20%7C%208.5-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.4 / 8.5"></a>
  <a href="https://laravel.com/"><img src="https://img.shields.io/badge/Laravel-13-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel 13"></a>
  <a href="https://tailwindcss.com/"><img src="https://img.shields.io/badge/Tailwind_CSS-v4-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white" alt="Tailwind CSS v4"></a>
  <a href="https://github.com/uroo-dev/bubidan-system/actions/workflows/ci.yml"><img src="https://img.shields.io/github/actions/workflow/status/uroo-dev/bubidan-system/ci.yml?branch=main&style=for-the-badge&label=CI" alt="CI Status"></a>
  <a href="LICENSE"><img src="https://img.shields.io/github/license/uroo-dev/bubidan-system?style=for-the-badge&color=10B981" alt="MIT License"></a>
  <img src="https://img.shields.io/badge/Status-In%20Development-F59E0B?style=for-the-badge" alt="Status: In Development">
</p>

<p>
  <a href="#about-the-project">About</a> •
  <a href="#core-features">Core Features</a> •
  <a href="#user-roles--access-matrix">User Roles</a> •
  <a href="#architecture">Architecture</a> •
  <a href="#technology-stack">Tech Stack</a> •
  <a href="#security--privacy-principles">Security</a> •
  <a href="#development-roadmap">Roadmap</a> •
  <a href="#getting-started">Getting Started</a> •
  <a href="#license">License</a>
</p>

</div>

---

## About the Project

**BUBIDAN** is an open-source healthcare management and patient monitoring platform built for midwifery practices (*Praktik Mandiri Bidan*) and maternal-child healthcare clinics.

Instead of fragmenting patient registers, pregnancy follow-ups, child growth charts, immunization records, queues, and billing across disconnected spreadsheets or paper books, **BUBIDAN** unifies clinical workflows and clinic operations inside a single auditable platform.

### Dual-Interface Design

| Interface | Primary Audience | Purpose |
|---|---|---|
| **Practice Management Dashboard** | Practice Owners, Administrators, Midwives, Pediatricians | Manage daily clinic operations, queues, medical records, maternal care, pediatric checkups, billing, and inventory. |
| **Parent Portal** | Mothers & Parents | Access personal pregnancy progress, child growth charts, immunization history, appointment bookings, and care reminders. |

---

## Core Features

### 1. Practice Management & Operations
- **Operational Dashboard** — Daily clinic metrics, visit summaries, and queue visibility.
- **Staff & Access Management** — Role assignment, clinician profiles, and permission governance.
- **Patient Registration** — Centralized mother and child indexing with structured medical record numbers.
- **Appointments & Queue** — Visit scheduling, check-in queues, and consultation status tracking.
- **Services, Billing & Inventory** — Service tariff catalogs, payment transactions, vaccine/supply stock tracking, and financial reports.

### 2. Maternal Healthcare Continuum (`ANC` → `INC` → `PNC` → `KB`)
- **Maternal Medical Records** — Comprehensive obstetric history and clinical risk notes.
- **Antenatal Care (ANC)** — Routine pregnancy examinations, gestational age calculation, and Estimated Delivery Date (*HPL*) tracking.
- **Intranatal Care (INC)** — Delivery records, labor summaries, and immediate newborn outcomes.
- **Postnatal Care (PNC)** — Postpartum maternal recovery and neonatal follow-up monitoring.
- **Family Planning (KB)** — Contraceptive service records, counseling notes, and follow-up reminders.

### 3. Child Healthcare & Growth Monitoring
- **Newborn & Child Profiles** — Longitudinal pediatric records linked to maternal profiles.
- **Anthropometric Tracking** — Weight, length/height, and head circumference tracking across visits.
- **Growth Charts** — Interactive child growth trend visualizations (WHO-aligned metrics).
- **Immunization Management** — Age-based vaccination schedules, administered dose records, and next-due tracking.

### 4. Parent Portal
- **Maternal Overview** — Current gestational week, estimated delivery countdown, and ANC examination history.
- **Child Health Cards** — Digital access to growth curves, immunization history, and visit summaries.
- **Online Reservations** — Appointment booking and upcoming schedule visibility.
- **Notifications & Education** — Preventive care reminders and curated maternal-child health education.

### 5. Security, Privacy & Governance
- **Role-Based Access Control (RBAC)** — Granular permissions enforced via Laravel Policies and Gates.
- **Ownership Isolation** — Resource-level checks ensuring parents only access legitimately linked records.
- **Audit Trail** — Activity logging and auditable history for clinical record amendments.
- **Private Storage** — Sensitive medical documents stored on private disks behind authorized download routes.

---

## User Roles & Access Matrix

BUBIDAN defines five core roles with strict separation between operational, clinical, and personal portal access:

| Role | Portal | Core Responsibilities | Access Boundary |
|---|---|---|---|
| **Practice Owner** | Practice Dashboard | Practice oversight, staff management, tariffs, financial & operational reporting | Full clinic administration; clinical edits audited |
| **Administrator** | Practice Dashboard | Patient registration, appointments, queues, front-desk billing & inventory | Operational & billing workflows; restricted from altering clinical notes |
| **Midwife** | Practice Dashboard | Maternal care (ANC, INC, PNC, KB), pregnancy & childbirth records | Maternal & newborn clinical records within authorized care scope |
| **Pediatrician** | Practice Dashboard | Child examinations, pediatric medical records, growth & immunization care | Pediatric clinical records and growth/immunization management |
| **Parent / Patient** | Parent Portal | Viewing maternal & child health records, growth charts, schedules, reservations | Strictly read/booking scoped to their own linked patient & child records |

---

## Architecture

BUBIDAN follows a **Laravel 13 Modular Monolithic Architecture**. Both the Practice Management Dashboard and Parent Portal share a unified backend, domain policies, and relational database while maintaining strict route, view, and authorization boundaries.

```mermaid
flowchart TB
    subgraph Clients["User Interfaces"]
        PD["Practice Management Dashboard<br/>(Owner · Admin · Midwife · Pediatrician)"]
        PP["Parent Portal<br/>(Mother / Parent)"]
    end

    subgraph App["Laravel 13 Application Core"]
        AUTH["Authentication & Session Security"]
        RBAC["RBAC & Laravel Policies / Gates<br/>(Deny by Default · Ownership Checks)"]
        subgraph Domains["Domain Modules"]
            M1["Practice Ops<br/>Patients · Queues · Billing · Inventory"]
            M2["Maternal Care<br/>ANC · INC · PNC · KB"]
            M3["Child Health<br/>Growth Charts · Immunizations"]
            M4["Portal & Notifications<br/>Reservations · Education · Alerts"]
        end
        AUDIT["Audit Trail & Private Document Handler"]
    end

    subgraph Data["Data & Storage Layer"]
        DB[("PostgreSQL 18 (Target)<br/>SQLite (Local / CI Dev)")]
        FS[("Private Storage Disk<br/>Encrypted / Restricted Attachments")]
    end

    PD --> AUTH
    PP --> AUTH
    AUTH --> RBAC
    RBAC --> Domains
    Domains --> AUDIT
    Domains --> DB
    AUDIT --> DB
    AUDIT --> FS
```

### Repository Structure

```text
bubidan-system/
├── .github/                  # CI workflow, Dependabot, PR & Issue templates
├── app/                      # Domain logic, Http controllers, Models, Policies, Providers
├── bootstrap/                # Application bootstrapping
├── config/                   # Framework & environment configuration
├── database/                 # Migrations, Factories, and synthetic Seeders
├── public/                   # Web entry point & compiled Vite assets
├── resources/                # Blade templates, Tailwind CSS v4, JS entry points
├── routes/                   # Web and console route definitions
├── storage/                  # Logs, caches, and private file storage
├── tests/                    # PHPUnit Feature and Unit test suites
├── CHANGELOG.md              # Release and setup history
├── CODE_OF_CONDUCT.md        # Community standards
├── CONTRIBUTING.md           # Developer & healthcare privacy guidelines
├── LICENSE                   # MIT License
└── SECURITY.md               # Vulnerability disclosure & PHI safety rules
```

---

## Technology Stack

### Core Foundation (Installed in Repository)

| Technology | Version / Constraint | Purpose |
|---|---|---|
| **PHP** | `^8.3` (`8.4 / 8.5` recommended) | Server-side language (`composer.lock` targets PHP `>= 8.4.1`) |
| **Laravel** | `^13.17` | Full-stack backend framework, routing, Eloquent ORM, Policies |
| **Blade** | Built-in | Server-rendered HTML templating engine |
| **Tailwind CSS** | `^4.0` (`@tailwindcss/vite`) | Utility-first styling system |
| **Vite** | `^8.0` (`laravel-vite-plugin`) | Modern frontend asset bundling |
| **PHPUnit** | `^12.5` | Automated Feature & Unit testing |
| **Laravel Pint** | `^1.27` | Automated PHP code style enforcement |

### Planned Ecosystem & Clinical Modules

| Technology | Purpose |
|---|---|
| **PostgreSQL 18** | Primary relational database for production deployments |
| **Livewire** | Reactive full-stack UI components for clinical & portal workflows |
| **Alpine.js** | Lightweight client-side UI interactivity |
| **Chart.js** | Child growth curves & clinic operational analytics |
| **Spatie Laravel Permission** | Role & granular permission management |
| **Laravel Fortify** | Authentication, password policies, and two-factor readiness |

---

## Security & Privacy Principles

Healthcare data demands rigorous safeguards from day one. BUBIDAN is architected around these non-negotiable principles:

- **Deny by Default:** Every route, action, and document download is denied unless explicitly authorized.
- **Least Privilege:** Staff and parents receive only the minimum permissions required for their clinical or personal role.
- **Strict Ownership Verification:** Parent Portal queries and policies strictly bind access to authenticated parent-patient relationships.
- **Auditable Medical Record Integrity:** Corrections to clinical records preserve an auditable change history rather than silent overwrites.
- **Private Storage Isolation:** Sensitive clinical attachments live in private storage (`storage/app/private`) and are never exposed via public symlinks.
- **Zero-PHI Repository Hygiene:** Real patient data, national IDs (NIK), or production credentials must never enter version control, tests, or seeders.
- **Regulatory Awareness:** Designed with consideration for Indonesian personal data protection (*UU PDP*) and electronic medical record principles.

For vulnerability reporting guidelines, see [SECURITY.md](SECURITY.md).

---

## Development Roadmap

- [x] **Phase 0:** Repository initialization, Laravel 13 foundation, CI pipeline, and community governance files
- [ ] **Phase 1:** Authentication, Laravel Fortify integration, RBAC (`Practice Owner`, `Admin`, `Midwife`, `Pediatrician`, `Parent`), and audit logging foundation
- [ ] **Phase 2:** Patient registration, practice profile, staff management, and appointment/queue system
- [ ] **Phase 3:** Maternal healthcare module (ANC, pregnancy tracking, INC delivery records, PNC, and KB)
- [ ] **Phase 4:** Child healthcare module (newborn profiles, anthropometric tracking, WHO growth charts, immunization records)
- [ ] **Phase 5:** Parent Portal (pregnancy dashboard, child health view, appointment reservations, reminders)
- [ ] **Phase 6:** Service catalog, billing transactions, inventory management, and operational reporting
- [ ] **Phase 7:** Security audit, policy test coverage hardening, PostgreSQL 18 production tuning, and deployment readiness

---

## Getting Started

### Prerequisites

- **PHP** `8.4` or `8.5` (with extensions: `bcmath`, `curl`, `mbstring`, `pdo_pgsql` / `pdo_sqlite`, `xml`, `zip`)
- **Composer** `2.x`
- **Node.js** `22+` and **NPM**
- **PostgreSQL 18** (recommended) or **SQLite** (enabled by default in `.env.example` for quick local setup)
- **Git**

### Quick Setup

Clone the repository and bootstrap the project in one command:

```bash
git clone https://github.com/uroo-dev/bubidan-system.git
cd bubidan-system
composer run setup
```

### Step-by-Step Installation

1. **Clone the repository:**
   ```bash
   git clone https://github.com/uroo-dev/bubidan-system.git
   cd bubidan-system
   ```

2. **Install PHP and frontend dependencies:**
   ```bash
   composer install
   npm install
   ```

3. **Configure environment variables:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Configure your database in `.env`:**
   - **Quick local start (SQLite):** Keep `DB_CONNECTION=sqlite` in `.env` and ensure `database/database.sqlite` exists (`touch database/database.sqlite`).
   - **PostgreSQL 18 (Recommended):**
     ```dotenv
     DB_CONNECTION=pgsql
     DB_HOST=127.0.0.1
     DB_PORT=5432
     DB_DATABASE=bubidan
     DB_USERNAME=postgres
     DB_PASSWORD=your_secure_password
     ```

5. **Run database migrations:**
   ```bash
   php artisan migrate
   ```

6. **Build assets and start the development server:**
   ```bash
   npm run build
   php artisan serve
   ```
   Or run the unified Laravel dev script (server + Vite watcher + queue/logs):
   ```bash
   composer run dev
   ```

### Running Tests & Code Quality Checks

```bash
# Run PHPUnit Feature & Unit tests
php artisan test

# Verify PSR-12 / Laravel code style with Pint
./vendor/bin/pint --test
```

---

## Contributing & Community

Contributions are welcome and appreciated! Before opening a pull request:

1. Read the [Contributing Guide](CONTRIBUTING.md) and [Code of Conduct](CODE_OF_CONDUCT.md).
2. Review the [Security Policy](SECURITY.md) regarding PHI/PII safety and authorization policies.
3. Use our [Issue Templates](.github/ISSUE_TEMPLATE) and [Pull Request Template](.github/PULL_REQUEST_TEMPLATE.md).
4. Ensure `./vendor/bin/pint --test`, `php artisan test`, and `npm run build` pass locally.

---

## Important Notice

- **Clinical Disclaimer:** BUBIDAN is a practice management and medical record support platform. It is **not** a substitute for professional clinical judgment, licensed medical diagnosis, or emergency care.
- **Data Protection Warning:** **Never** commit real patient records, personal health information (PHI/PII), database dumps, `.env` files, or API credentials to this repository.

---

## License

This project is open-source software licensed under the **[MIT License](LICENSE)**.

---

<div align="center">

**BUBIDAN** — *Connecting Maternal and Child Healthcare.*

</div>
