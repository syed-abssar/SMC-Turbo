# Release Checklist

## Pre-Release Checks

### Environment
- [ ] `.env` file configured with production credentials
- [ ] `APP_ENV` set to `production`
- [ ] `APP_DEBUG` set to `false`
- [ ] Database credentials correct and tested
- [ ] SMTP credentials correct and tested

### Security
- [ ] No hardcoded credentials in source code
- [ ] Plaintext passwords noted as known limitation in README
- [ ] Admin panel password changed from default
- [ ] File upload directory permissions locked down
- [ ] HTTPS configured on web server
- [ ] Session cookie set to HTTP-only and Secure

### Database
- [ ] Schema migrated to target database
- [ ] Seed data not loaded in production
- [ ] Database user has minimal required privileges
- [ ] Backups configured

### Configuration
- [ ] `config/database.php` using environment variables (not defaults)
- [ ] `uploads/` directory writable by web server
- [ ] File upload size limits configured in `php.ini`

### Testing
- [ ] User registration flow works
- [ ] Email verification works
- [ ] Login/logout works
- [ ] Password reset flow works
- [ ] Plan purchase works
- [ ] Deposit flow works
- [ ] Withdrawal flow works
- [ ] Admin panel accessible
- [ ] Admin CRUD operations work
- [ ] Email notifications send correctly

### Performance
- [ ] Page load times acceptable
- [ ] Database queries optimized (no full table scans on large tables)
- [ ] Image assets optimized

### Documentation
- [ ] README updated with current version
- [ ] CHANGELOG updated
- [ ] SECURITY.md reviewed for accuracy
- [ ] Environment variables documented in `.env.example`

## Deployment Steps

1. Backup production database
2. Upload files to production server
3. Run database migrations
4. Configure `.env` with production values
5. Test critical user flows
6. Monitor error logs for 24 hours
7. Enable maintenance mode during deploy if using zero-downtime

## Rollback Plan

1. Restore previous version from backup
2. Restore database from backup
3. Verify site functionality
4. Investigate and fix issues before next deploy
