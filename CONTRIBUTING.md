# Contributing to BUBIDAN

Thank you for your interest in contributing to **BUBIDAN**! Whether you are
fixing a bug, improving documentation, strengthening authorization policies, or
building new maternal and child healthcare workflows, your contributions help
make digital healthcare tools safer and more accessible.

Please read our [Code of Conduct](CODE_OF_CONDUCT.md) and
[Security Policy](SECURITY.md) before getting started.

---

## Development Setup

### Prerequisites

- **PHP** 8.4 or 8.5 (`composer.lock` targets PHP `>= 8.4.1`)
- **Composer** 2.x
- **Node.js** 22+ & **NPM**
- **PostgreSQL 18** (recommended for production parity) or **SQLite** (zero-config local testing)

### Local Installation

1. **Fork and clone** the repository:
   ```bash
   git clone https://github.com/<your-username>/bubidan-system.git
   cd bubidan-system
   ```
2. **Install dependencies and configure environment**:
   ```bash
   composer install
   npm install
   cp .env.example .env
   php artisan key:generate
   ```
3. **Run migrations & start development**:
   ```bash
   php artisan migrate
   composer run dev
   ```

---

## Branching & Commit Conventions

1. Create a descriptive branch from `main`:
   - `feat/<short-description>` — New feature or module
   - `fix/<short-description>` — Bug fix
   - `docs/<short-description>` — Documentation updates
   - `refactor/<short-description>` — Code refactoring without behavior change
   - `test/<short-description>` — Test coverage improvements
   - `security/<short-description>` — Security or authorization hardening

2. Use clear, [Conventional Commits](https://www.conventionalcommits.org/) style messages:
   - `feat(anc): add gestational age calculator and EDD tracking`
   - `fix(policy): enforce parent ownership check on child immunization view`
   - `docs(readme): update local PostgreSQL setup instructions`
   - `test(rbac): verify midwife vs pediatrician permissions`

---

## Coding Standards & Quality Checks

Before opening a pull request, please ensure all checks pass locally:

1. **Code Style (Laravel Pint):**
   ```bash
   ./vendor/bin/pint --test
   ```
   To auto-format your PHP changes:
   ```bash
   ./vendor/bin/pint
   ```

2. **Automated Tests (PHPUnit):**
   ```bash
   php artisan test
   ```

3. **Frontend Asset Build (Vite):**
   ```bash
   npm run build
   ```

---

## Healthcare Domain Guidelines

Because BUBIDAN manages sensitive maternal and child health workflows, pull
requests must follow these standards:

- **Authorization & Least Privilege:** Every controller, route, and interactive
  component accessing patient, maternal, child, or billing data must enforce
  authentication, role/permission checks, and resource-level Laravel Policies.
- **No Real PHI/PII or Secrets:** Never include real patient data, personal IDs,
  credentials, or `.env` files in commits, seeders, tests, or screenshots.
- **Reversible Migrations:** Ensure database migrations implement clean `up()`
  and `down()` methods with proper foreign keys and indexes.
- **Clinical Auditability:** Avoid destructive overwrites on clinical history;
  maintain auditability for record corrections.
- **Test Coverage:** New features and bug fixes should include Feature or Unit
  tests covering both authorized paths and unauthorized (`403` / `401`) access
  attempts.

---

## Pull Request Process

1. Ensure your branch is up to date with `main`.
2. Fill out the [Pull Request Template](.github/PULL_REQUEST_TEMPLATE.md) completely.
3. Link any related issues (e.g., `Closes #12`).
4. Confirm CI checks pass (`Pint`, `PHPUnit`, and `Vite build`).
5. Address review feedback promptly and constructively.
