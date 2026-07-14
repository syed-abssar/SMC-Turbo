# Changelog

All notable changes to the SMC Turbo project are documented in this file.

## [1.1.0] — 2024-06-14 — Modernization Release

### Added
- Centralized database configuration (`config/database.php`) with environment-based settings
- `.env.example` for environment configuration
- `.gitignore` to prevent committing sensitive data
- Database schema (`database/schema.sql`) with indexes and foreign key documentation
- Sample seed data (`database/seed.sql`) for development
- Centralized mail helper (`src/mail.php`) with `sendMail()` and `buildEmailBody()` functions
- Comprehensive README with architecture, features, installation guide
- CHANGELOG, SECURITY, CONTRIBUTING, CODE_OF_CONDUCT documentation
- Engineering report and release checklist

### Changed
- Consolidated 3 duplicate `connection.php` files to use centralized config
- Refactored `admin/partials/code.php` to use centralized mail helper (removed inline PHPMailer setup)
- Refactored `profile/sgin-up.php`, `profile/code-verfy.php`, `profile/eamilverify.php`, `profile/sed-forget-pas.php` to use centralized mail helper
- Refactored `partials/deposit.php`, `partials/deposit-verf.php`, `partials/withdrawl.php`, `partials/withdraw-verf.php` to use centralized mail helper
- Improved code commenting and formatting across all files

### Security
- Removed hardcoded SMTP credentials from all PHP files (moved to env vars via `src/mail.php`)
- Removed production database credentials from `partials/connection.php`
- Documented plaintext password limitation in README
- Removed sensitive data exposure in admin user listing (passwords hidden, shown as `••••••••`)

### Removed
- `admin/send-email-code.php` — unused duplicate email verification
- `admin/send-pas-cord.php` — unused duplicate password reset
- `admin/change-password.php` — unused duplicate change password
- `previousdash.php` — duplicate of `dashboard.php`
- Inline hardcoded SMTP credentials (app password `iltuubysnkpfkxib`) from all files

## [1.0.0] — 2023 — Original Release

My first real client project — a complete MLM investment platform built from scratch in PHP. This project taught me full-stack delivery: user auth, payment flows, admin panels, and email integration. It's raw, unpolished, and honest — exactly what a first production project should be.

### Added
- Complete MLM platform with user registration, login, email verification
- Investment plan system with purchase flow
- Multi-level referral commission (5 levels)
- Daily reward accrual system
- Wallet with deposit (USDT TRC20) and withdrawal
- Admin panel with Material Dashboard
- Plan management (CRUD)
- Deposit/withdraw request management
- Email notifications via PHPMailer
- User profile with avatar upload
- Responsive frontend with Bootstrap 5
- Landing page, experience page, support/contact page
