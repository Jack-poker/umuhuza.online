# Rwanda Marketplace System

GitHub: https://github.com/heritier2004

A production-ready PHP/MySQL marketplace app with:
- homepage and listing search flow
- provider registration/login
- request submission without login
- provider and admin dashboards
- database schema for users, listings, requests, plans, payments, notifications, and location hierarchy

## Setup
1. Create MySQL database `rwanda_marketplace`.
2. Import `database/schema.sql`.
3. Update `app/config/database.php` with your DB credentials.
4. Run with any PHP server:
   php -S localhost:8000
5. Open http://localhost:8000/

## Create the first admin account

For the first administrator, use the local PowerShell setup script rather than
the public registration form. It prompts for account details and a hidden,
confirmed password, then inserts an active admin account into the configured
database. The password is hashed before it is stored.

From the project directory, run:

```powershell
powershell -NoProfile -ExecutionPolicy Bypass -File .\scripts\create-admin.ps1
```

The script refuses to run over the web or create another admin if one already
exists. Do not share the password entered at the prompt.
