# Software Maintenance and Evolution Plan

## Corrective maintenance
Fix defects found after testing or demonstration, such as incorrect schedule display, failed booking validation or access-control errors. Record each defect and the corrective commit.

## Adaptive maintenance
Update the application when PHP, MySQL, browser requirements or the SMS provider API changes. Review compatibility before upgrading dependencies or server versions.

## Perfective maintenance
Improve usability and performance based on student and administrator feedback. Possible improvements include filters, route search, pagination, clearer availability indicators and accessible form labels.

## Preventive maintenance
Back up the database, review logs, update server software, rotate credentials, remove unused accounts and check access permissions.

## Proposed future releases
- Version 1.1: CSRF protection, stronger validation, password reset and audit log.
- Version 1.2: email notifications and improved reporting.
- Version 2.0: driver interface, live vehicle tracking and payment sandbox integration.
