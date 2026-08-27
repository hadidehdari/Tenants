# Tenants / CharityOS — Wave 1

Wave 1 foundation for a secure multi-tenant charity SaaS.

## Included
- Laravel 13 / PHP 8.3+
- Landlord database + database-per-tenant provisioning
- Tenant/domain resolution
- Module feature toggles per tenant
- Identity/RBAC foundation
- Immutable-style audit trail foundation
- Security headers and production OTP guard
- Super Admin dashboard
- Tenant dashboard shell
- MySQL queue/cache/session tables
- Ubuntu 24.04 installer + Nginx + systemd queue worker

## Test Login
Only outside production: code `12345`. The installer forces it OFF in production.

## Install
```bash
sudo bash install-ubuntu24.sh --domain tenants.example.com --admin-phone 09120000000 --mode staging
```

## GitHub workflow
See `scripts/github-push.sh` and `COMMITS.md`.

### Production
```bash
sudo bash install-ubuntu24.sh --domain tenants.example.com --admin-phone 09120000000 --mode production
```
`production` forcibly disables the fixed test OTP.
