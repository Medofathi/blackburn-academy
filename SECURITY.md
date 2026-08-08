# Security Policy

## Reporting a vulnerability

Please report suspected vulnerabilities privately through the repository’s **Security** tab by opening a private security advisory. Do not publish credentials, personal data, exploit details, or learner records in a public issue.

Include the affected route or component, the account role used, reproduction steps, expected and observed behaviour, and any safe proof of concept. Remove all real passwords, API keys, session cookies, certificate codes, and database contents from the report.

## Deployment safeguards

Production deployments should set `APP_ENV=production` and `APP_DEBUG=false`, use HTTPS, store database and optional Gemini credentials in the server environment, use a least-privilege database account, protect session cookies, restrict filesystem permissions, and maintain tested backups.

The root migration and maintenance scripts are CLI-only. Do not weaken those guards or make database upgrade operations publicly routable. Keep `storage/logs`, `storage/cache`, `storage/sessions`, environment files, local database exports, test reports, and future user uploads outside version control.

## Test safety

Authenticated HTTP tests mutate the configured database and therefore require `BBA_E2E_ALLOW_MUTATION=1`. Run them only against an isolated disposable database. Never point integration or HTTP tests at production.

## Credentials

The repository contains no operational API keys or database passwords. If a credential is ever committed, remove it from the code and Git history, revoke or rotate it at the provider, and review access logs. Deleting only the latest file version is not sufficient when a secret exists in prior commits.
