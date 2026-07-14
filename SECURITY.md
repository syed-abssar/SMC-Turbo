# Security Policy

## Supported Versions

| Version | Supported |
|---------|-----------|
| 1.1.x   | ✅ Active |
| 1.0.x   | ❌ No longer supported |

## Reporting a Vulnerability

We take security seriously. If you discover a vulnerability, please:

1. **Do not** open a public GitHub issue.
2. Email details to the repository maintainer.
3. Include a description, steps to reproduce, and proposed fix if available.

You should receive a response within 48 hours.

---

## Security Audit Summary

The following issues were identified during the Phase 6 security audit. Items marked ✅ have been resolved; items marked ⚠️ are acknowledged limitations.

### ✅ Resolved
- **Hardcoded SMTP credentials** — Removed from 10+ files; now use environment variables.
- **Production database credentials** — Removed from `partials/connection.php`.
- **Exposed user passwords in admin** — Hidden from admin user listing table.

### ⚠️ Known Limitations

| Issue | Severity | Status | Notes |
|-------|----------|--------|-------|
| Plaintext password storage | Critical | ⚠️ Acknowledged | Passwords stored without hashing. Requires migration to `password_hash()`. |
| SQL injection (partial) | High | ⚠️ Mitigated | Uses `mysqli_real_escape_string()` but not prepared statements. |
| No CSRF protection | Medium | ⚠️ Acknowledged | Forms lack CSRF tokens. |
| XSS (partial) | Medium | ⚠️ Mitigated | Some output uses `htmlspecialchars()`, but not consistently. |
| Session fixation | Medium | ⚠️ Acknowledged | No `session_regenerate_id()` on login. |
| File upload validation | Medium | ⚠️ Acknowledged | Uploads check file size but not MIME type or extension thoroughly. |

### Recommendations
1. Migrate all passwords to `password_hash()` / `password_verify()`.
2. Replace `mysqli_real_escape_string` with prepared statements.
3. Add CSRF tokens to all POST forms.
4. Consistently apply `htmlspecialchars()` to all user-generated output.
5. Regenerate session ID on login.
6. Validate uploaded file MIME types server-side.
