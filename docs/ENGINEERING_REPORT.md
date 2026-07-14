# SMC Turbo — Engineering Report

## Overview

This report documents the findings, improvements, and recommendations resulting from a comprehensive review of the SMC Turbo codebase. The original project was developed in 2023 as an early client project and demonstrates a typical early-career PHP application with significant opportunities for modernization.

## Architecture Assessment

### Strengths
- Functional separation across directories (`admin/`, `profile/`, `partials/`, etc.)
- Frontend uses modern libraries (Bootstrap 5, GSAP, AOS, Font Awesome)
- Admin panel uses Material Dashboard design
- Email integration via PHPMailer
- Responsive design across all pages

### Weaknesses
- Procedural PHP without structured error handling
- Inconsistent naming conventions (camelCase, snake_case, typos)
- No autoloading or dependency injection
- Database queries use string interpolation rather than prepared statements
- No separation of concerns (business logic mixed with presentation)

## Security Assessment

| Finding | Severity | Status |
|---------|----------|--------|
| Hardcoded SMTP credentials in 10+ files | Critical | Resolved |
| Production DB credentials in source | Critical | Resolved |
| Passwords displayed in admin panel | High | Resolved |
| Plaintext password storage | Critical | Known limitation |
| SQL injection (escape-based only) | High | Partially mitigated |
| No CSRF protection | Medium | Known limitation |
| Inconsistent XSS escaping | Medium | Partially mitigated |
| No session regeneration on login | Medium | Known limitation |
| Limited upload validation | Medium | Known limitation |

## Code Quality Assessment

### Naming & Consistency
- Original table names contain typos: `sgin_up`, `trasaction_details`, `withdrwa_details`
- Variables mix `snake_case`, `camelCase`, and inconsistent naming
- Comments are sparse and occasionally misleading
- No coding standard enforced

### Duplication
- 3 identical `connection.php` files (consolidated)
- 10+ copies of the same PHPMailer SMTP setup (consolidated)
- Several unused/redundant files removed (`send-email-code.php`, `send-pas-cord.php`, `change-password.php`, `previousdash.php`)
- Multiple near-identical page structures (deposit verification, withdraw verification, email verification)

### Error Handling
- Inconsistent error reporting; some errors logged, others displayed to users
- No global exception handler
- Database errors may leak schema information in debug mode

## Improvements Made (Phase 6)

### Configuration
- Created `config/database.php` — centralized database config with environment variable support
- Created `.env.example` — template for environment-specific settings
- Created `.gitignore` — prevent accidental commit of sensitive files

### Security
- Removed hardcoded SMTP credentials from all files (moved to env vars via `src/mail.php`)
- Removed production database credentials from source
- Hidden password column in admin user listing (shows `••••••••`)
- Created `SECURITY.md` with vulnerability reporting policy

### Code Quality
- Created `src/mail.php` — centralized mail helper with `sendMail()` and `buildEmailBody()`
- Consolidated 3 `connection.php` files to use single config
- Removed 4 unused/redundant files
- Created database schema (`database/schema.sql`) and seed data (`database/seed.sql`)

### Documentation
- Created `README.md` with full architecture, features, and installation guide
- Created `CHANGELOG.md` with version history
- Created `CONTRIBUTING.md` with contribution guidelines
- Created `CODE_OF_CONDUCT.md`
- Created `ENGINEERING_REPORT.md` (this document)
- Created `RELEASE_CHECKLIST.md`
- Added MIT `LICENSE`

## Recommendations (Phase 7+)

1. **Password hashing** — Migrate from plaintext to `password_hash()`/`password_verify()`
2. **Prepared statements** — Replace all `mysqli_real_escape_string()` with parameterized queries
3. **CSRF protection** — Add tokens to all POST forms
4. **Session security** — Regenerate session ID on login; use HTTP-only cookies
5. **XSS prevention** — Apply `htmlspecialchars()` consistently to all output
6. **File upload security** — Validate MIME types server-side; restrict extensions
7. **Error handling** — Implement global exception handler; log errors, don't display them
8. **Input validation** — Centralize and standardize validation logic
9. **Testing** — Add PHPUnit tests for core business logic
10. **Refactoring** — Consider MVC framework (Laravel or Slim) for future iterations
