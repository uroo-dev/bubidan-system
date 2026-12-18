# Security Policy

BUBIDAN handles sensitive maternal and pediatric healthcare workflows. Security,
patient confidentiality, and access-control integrity are foundational priorities
of this project.

## Supported Versions

BUBIDAN is currently in active early development (`0.x`). Security fixes are
applied directly to the `main` branch.

| Version / Branch | Supported          |
| ---------------- | ------------------ |
| `main` (`0.x`)   | :white_check_mark: |

## Reporting a Vulnerability

**Please do not report security vulnerabilities through public GitHub issues,
discussions, or pull requests.**

Instead, please report them privately using GitHub's Private Vulnerability
Reporting feature:

- **GitHub Security Advisories:**
  [Report a vulnerability privately](https://github.com/uroo-dev/bubidan-system/security/advisories/new)

When submitting a report, please include as much detail as possible to help us
reproduce and assess the issue:

1. Affected component, route, policy, or module
2. Clear step-by-step reproduction instructions or proof-of-concept
3. Potential impact (e.g., RBAC bypass, cross-patient IDOR, sensitive file exposure, XSS, SQL injection)
4. Suggested remediation, if you have one

### Response Expectations

- We aim to acknowledge receipt of your report within **48 hours**.
- We will provide an initial assessment and triage update within **5 business days**.
- Once resolved, we will coordinate disclosure responsibly and credit reporters
  if desired.

## Security & Privacy Rules for Contributors

All contributors must adhere to the following non-negotiable rules:

1. **Zero Real Patient Data (PHI/PII):** Never commit real patient names,
   medical record numbers, national IDs (NIK), phone numbers, addresses, or
   clinical files to the repository, tests, screenshots, or seeders. Always use
   synthetic or Faker-generated data.
2. **Zero Secrets:** Never commit `.env` files, API keys, database credentials,
   encryption keys, or private certificates.
3. **Authorization by Default:** Every clinical, financial, or parent-facing
   endpoint and Livewire action must enforce explicit authentication, RBAC
   permissions, and Laravel Policy ownership checks.
4. **Private Document Storage:** Sensitive medical documents and attachments must
   always use private storage disks and authorized download/stream endpoints—never
   `public` storage symlinks.
5. **Auditable Clinical Records:** Medical record edits must preserve audit
   history rather than silently overwriting clinical facts.
