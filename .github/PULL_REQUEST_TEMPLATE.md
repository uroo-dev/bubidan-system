## Summary

<!-- Briefly describe what this pull request changes and why. -->

- **Related Issue:** Closes #

---

## Type of Change

<!-- Mark all that apply with an [x]. -->

- [ ] `feat` — New feature or clinical/operational capability
- [ ] `fix` — Bug fix
- [ ] `security` — RBAC, Laravel Policy, authentication, or privacy hardening
- [ ] `db` — Database migration, schema change, or synthetic seeder
- [ ] `refactor` — Code restructuring without changing behavior
- [ ] `docs` — Documentation, templates, or architecture notes
- [ ] `test` — Adding or updating Feature/Unit tests
- [ ] `chore` — Dependencies, CI, or tooling maintenance

---

## Target Module / Area

- [ ] Practice Management Dashboard (Owner / Admin)
- [ ] Maternal Healthcare (ANC / INC / PNC / Family Planning)
- [ ] Child Healthcare (Growth Monitoring / Immunization)
- [ ] Parent Portal
- [ ] Appointments & Queue
- [ ] Billing & Inventory
- [ ] Authentication, RBAC & Audit Logs
- [ ] Infrastructure / CI / Documentation

---

## Healthcare Security & Privacy Checklist

> **Required for all code changes touching routes, models, views, migrations, or seeders.**

- [ ] **No Real PHI / PII:** No real patient names, medical record numbers, NIK, contact details, or clinical files are present in code, tests, screenshots, or seeders.
- [ ] **No Secrets:** No `.env` values, tokens, keys, or database credentials are included.
- [ ] **Authorization Enforced:** All endpoints/components enforce authentication, role/permission checks, and resource-level Laravel Policies (including parent-child ownership isolation).
- [ ] **Auditability & Storage:** Clinical record updates preserve audit history, and sensitive files use private storage rather than public URLs.
- [ ] **Reversible Migrations:** Database migrations include proper foreign keys, indexes, and working `down()` methods (if applicable).

---

## Verification & Quality Checks

<!-- Confirm checks passed locally before marking Ready for Review. -->

- [ ] `./vendor/bin/pint --test` passed
- [ ] `php artisan test` passed (including new tests for authorized & unauthorized `403`/`401` cases)
- [ ] `npm run build` passed (if frontend assets or Blade/Tailwind styles changed)

### Test / Command Output Summary

```text
# Paste relevant php artisan test / pint summary here (ensure no sensitive data)
```

---

## Screenshots / Screen Recordings (if applicable)

<!-- Redact or use strictly synthetic/Faker data in all screenshots. -->
