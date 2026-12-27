# Production Deployment and Rollback Checklist

## 1. Purpose

This document provides a security checklist for deploying the Campus Events Portal Laravel application to a production environment.

The checklist covers environment configuration, HTTPS, session security, trusted proxies and hosts, database permissions, migrations, backups, logging, application optimization, and rollback procedures.

No production credentials or personal data should be stored in this document or committed to source control.

---

## 2. Production Environment Configuration

Before deployment, configure the production `.env` file on the server.

Required settings:

```dotenv
APP_NAME="Campus Events Portal"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.example

LOG_CHANNEL=stack
LOG_LEVEL=warning

DB_CONNECTION=mysql
DB_HOST=your-database-host
DB_PORT=3306
DB_DATABASE=your-production-database
DB_USERNAME=your-application-database-user
DB_PASSWORD=your-secure-database-password

SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=true
SESSION_SECURE_COOKIE=true
SESSION_HTTP_ONLY=true
SESSION_SAME_SITE=lax
SESSION_PATH=/
SESSION_DOMAIN=your-domain.example

SANCTUM_STATEFUL_DOMAINS=your-domain.example
```

Security requirements:

- [ ] Set `APP_ENV=production`.
- [ ] Set `APP_DEBUG=false` to prevent sensitive error details from being exposed.
- [ ] Use HTTPS for `APP_URL`.
- [ ] Generate a secure application key during initial deployment using `php artisan key:generate`.
- [ ] Keep `APP_KEY` secret and preserve it across normal deployments.
- [ ] Never commit the production `.env` file.
- [ ] Use strong, unique database credentials.
- [ ] Store secrets in the server environment or a secure secrets manager.
- [ ] Do not copy production credentials into `.env.example`.

**Important:** Do not regenerate `APP_KEY` during routine deployments. Changing it can invalidate encrypted application data and existing sessions.

---

## 3. HTTPS and Session Cookie Security

All production traffic must use HTTPS.

- [ ] Install and configure a valid TLS certificate.
- [ ] Redirect HTTP traffic to HTTPS.
- [ ] Enable `SESSION_SECURE_COOKIE=true`.
- [ ] Enable `SESSION_HTTP_ONLY=true`.
- [ ] Set `SESSION_SAME_SITE=lax`.
- [ ] Ensure session cookies are not accessible through JavaScript.
- [ ] Confirm login regenerates the session ID.
- [ ] Confirm logout invalidates the session and regenerates the CSRF token.
- [ ] Verify that authenticated pages and API endpoints are served over HTTPS.

The application must not transmit session cookies over unencrypted HTTP in production.

---

## 4. Trusted Proxy and Host Configuration

If the application is deployed behind a reverse proxy or load balancer:

- [ ] Identify the actual trusted proxy IP addresses.
- [ ] Configure Laravel to trust only the known proxy addresses.
- [ ] Do not trust arbitrary forwarded headers from untrusted clients.
- [ ] Configure trusted hostnames to match the production domain.
- [ ] Verify HTTPS scheme detection when TLS terminates at the reverse proxy.
- [ ] Test redirects and generated URLs to ensure they use HTTPS.
- [ ] Reject unexpected hostnames where appropriate.

Do not use a wildcard trust policy for proxies unless the infrastructure explicitly requires it and the security implications have been reviewed.

For a direct deployment without a reverse proxy, do not add unnecessary proxy trust configuration.

---

## 5. MySQL Database Security

Use a dedicated production database and a least-privilege database account.

### Database configuration

- [ ] Use MySQL with `DB_CONNECTION=mysql`.
- [ ] Restrict database network access to the application server and authorized administration hosts.
- [ ] Do not expose the database port publicly.
- [ ] Use strong database passwords.
- [ ] Enable encrypted database connections where supported and required by the hosting environment.

### Database account permissions

The normal application account should only have the permissions required for application operations.

Example SQL (replace all placeholders):

```sql
CREATE USER 'campus_app'@'APPLICATION_HOST'
IDENTIFIED BY 'REPLACE_WITH_STRONG_PASSWORD';

GRANT SELECT, INSERT, UPDATE, DELETE
ON campus_events.*
TO 'campus_app'@'APPLICATION_HOST';

FLUSH PRIVILEGES;
```

Database migrations may require additional schema permissions.

Use a separate deployment account with the necessary DDL privileges to execute migrations. Do not give the normal application account unrestricted administrative privileges.

- [ ] Do not use the MySQL `root` account for application connections.
- [ ] Do not grant global privileges unnecessarily.
- [ ] Restrict database access to authorized hosts.
- [ ] Keep database credentials outside source control.

---

## 6. Database Migrations and Backups

Before deploying a new application version:

- [ ] Confirm that the deployment is compatible with the current database schema.
- [ ] Review pending migration files.
- [ ] Take a database backup before applying migrations.
- [ ] Verify that the backup can be restored.
- [ ] Execute migrations using the production deployment account.

Migration command:

```bash
php artisan migrate --force
```

Example MySQL backup command:

```bash
mysqldump -h DATABASE_HOST -P DATABASE_PORT \
  -u BACKUP_USER -p DATABASE_NAME \
  > campus_events_backup.sql
```

Example restore command:

```bash
mysql -h DATABASE_HOST -P DATABASE_PORT \
  -u RESTORE_USER -p DATABASE_NAME \
  < campus_events_backup.sql
```

Backup requirements:

- [ ] Store backups outside the public web directory.
- [ ] Restrict backup file permissions.
- [ ] Encrypt backups at rest.
- [ ] Retain backups according to the organization's retention policy.
- [ ] Never commit database backups to Git.
- [ ] Test restoration periodically.

---

## 7. Logging and Monitoring

Production logging must support troubleshooting without exposing sensitive information.

- [ ] Use an appropriate production log level, such as `warning`.
- [ ] Keep logs outside publicly accessible directories.
- [ ] Restrict access to log files.
- [ ] Monitor authentication failures and repeated login attempts.
- [ ] Monitor HTTP 401, 403, 419, 429 and 500 responses.
- [ ] Monitor unusual database errors and application failures.
- [ ] Review Correlation ID values when investigating API requests.
- [ ] Never log passwords, session tokens, API secrets or database credentials.
- [ ] Configure log rotation and retention.

---

## 8. Application Deployment and Optimization

Before releasing the application:

- [ ] Obtain the approved source code from the deployment branch.
- [ ] Install PHP dependencies without development packages.
- [ ] Install and build frontend assets.
- [ ] Confirm that the production `.env` file is configured.
- [ ] Confirm database connectivity.
- [ ] Run database migrations.
- [ ] Apply correct ownership and file permissions to required storage directories.

Deployment commands:

```bash
composer install --no-dev --optimize-autoloader

npm ci

npm run build

php artisan migrate --force

php artisan optimize
```

If queue workers are used:

```bash
php artisan queue:restart
```

After deployment:

- [ ] Verify that the application homepage loads.
- [ ] Verify that login and logout work.
- [ ] Verify that event browsing works.
- [ ] Verify that registration works.
- [ ] Verify that unauthorized event modification is rejected.
- [ ] Verify that API endpoints return expected responses.
- [ ] Confirm that production errors do not expose debug information.
- [ ] Confirm that HTTPS and secure session cookies are active.

---

## 9. Rollback Procedure

If a deployment causes critical errors or security problems, use the following rollback procedure.

### Step 1: Identify the problem

- Review application logs.
- Check recent deployment changes.
- Identify whether the issue is caused by application code, configuration, dependencies or database migrations.

### Step 2: Stop or limit affected traffic

If necessary, enable maintenance mode:

```bash
php artisan down
```

### Step 3: Restore the previous application version

- Switch to the previously approved release.
- Restore the previous compatible application configuration.
- Do not overwrite production secrets with development configuration.

### Step 4: Handle database changes

- Determine whether the new migrations changed the database schema or data.
- Prefer a backward-compatible migration strategy.
- If a database restore is necessary, use the verified pre-deployment backup.
- Do not automatically execute `php artisan migrate:rollback` without reviewing the migration and its data-loss implications.

### Step 5: Clear and rebuild caches

```bash
php artisan optimize:clear
php artisan optimize
```

### Step 6: Verify recovery

- [ ] Confirm the application starts successfully.
- [ ] Confirm database connectivity.
- [ ] Confirm login and logout.
- [ ] Confirm event browsing and registration.
- [ ] Confirm authorization controls.
- [ ] Review application logs.
- [ ] Disable maintenance mode.

```bash
php artisan up
```

### Step 7: Document the incident

Record:

- Deployment version.
- Time of failure.
- Error description.
- Rollback actions.
- Database restoration status.
- Final verification results.

---

## 10. Final Production Readiness Checklist

| Security requirement | Status |
|---|---|
| APP_ENV is production | To verify before deployment |
| APP_DEBUG is false | Required |
| HTTPS is enabled | Required |
| Secure session cookies are enabled | Required |
| HttpOnly cookies are enabled | Required |
| SameSite cookie policy is configured | Required |
| Trusted proxies and hosts are reviewed | Required |
| MySQL uses a least-privilege account | Required |
| Database backups are available | Required |
| Database migrations are reviewed | Required |
| Production logs are protected | Required |
| Application optimization is completed | Required |
| Rollback procedure is available | Required |
| No production secrets are committed to Git | Required |

**Deployment approval:** Production deployment should proceed only after all applicable security checks have been completed and verified.