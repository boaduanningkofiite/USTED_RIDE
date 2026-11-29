# Demo Data and Demonstration Notes

The SQL file seeds three sample routes and four future schedules. The sample dates are generated relative to database import time.

Demo account hashes in the SQL seed use PHP's standard password hash format. If login with the listed demo credentials fails on a local environment, register a new account through the application. To make it an administrator for the demo, run this SQL in phpMyAdmin after registration:

```sql
UPDATE users SET role='admin' WHERE email='YOUR_REGISTERED_EMAIL';
```

Use a separate student account for the student workflow and the administrator account for the admin workflow. Do not expose real student personal data during the presentation.
