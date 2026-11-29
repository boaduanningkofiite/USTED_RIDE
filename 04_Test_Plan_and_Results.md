# Software Test Plan and Results

## 1. Purpose
Verify that USTED RIDE meets its functional requirements and handles important booking conditions correctly.

## 2. Test strategy
- **Unit testing:** test isolated booking rules and booking-reference format.
- **Integration testing:** verify PHP pages communicate with MySQL and optional SMS provider.
- **System testing:** test student and administrator workflows in a browser.
- **Acceptance testing:** demonstrate that the system satisfies the stated project objectives.

## 3. Test environment
- Windows 10/11 or Linux
- XAMPP / Apache
- PHP 8+
- MySQL or MariaDB
- Chrome, Firefox or Edge
- Seeded USTED RIDE database

## 4. Test cases
| ID | Requirement | Test action | Expected result |
|---|---|---|---|
| TC-01 | FR-01 | Register with valid details | Account is created |
| TC-02 | FR-02 | Register using an existing email | Registration is rejected |
| TC-03 | FR-03 | Log in with correct credentials | User is authenticated |
| TC-04 | FR-03 | Log in with wrong password | Access is denied |
| TC-05 | FR-04 | Open admin page as student | Access is denied |
| TC-06 | FR-05 | Open routes page | Active future schedules appear |
| TC-07 | FR-07 | Book a schedule with free seats | Booking is confirmed |
| TC-08 | FR-08 | Attempt booking after capacity is reached | Booking is rejected |
| TC-09 | FR-09 | Complete a booking | Unique UR- reference appears |
| TC-10 | FR-10 | Open booking history | Only current user's bookings appear |
| TC-11 | FR-11 | Cancel own future booking | Status changes to cancelled |
| TC-12 | FR-12 | Admin adds a route | Route is stored and displayed |
| TC-13 | FR-13 | Admin adds a schedule | Schedule is stored |
| TC-14 | FR-14 | Admin views recent bookings | Recent bookings are listed |
| TC-15 | FR-15 | Book with SMS credentials absent | Booking succeeds; SMS marked not configured |
| TC-16 | NFR-05 | Open pages on mobile-width screen | Layout adapts without horizontal overflow on main pages |

## 5. Automated test
Run:
```bash
php tests/booking_rules_test.php
```
The script checks:
- A shuttle with free seats accepts a booking.
- The final seat is available.
- A full shuttle rejects a booking.
- Over-capacity and zero/negative-capacity cases reject booking.
- Booking references follow the `UR-XXXXXXXX` format.

## 6. Results recording
Do not claim tests passed until the team runs them in its own environment. Record actual evidence below.

| Test ID | Actual result | Pass/Fail | Evidence / tester |
|---|---|---|---|
| TC-01 to TC-16 | To be completed during execution | Pending | Add screenshots and tester initials |
| Automated test | Run locally and paste terminal output | Pending | Attach test output |

## 7. Defect report template
- Defect ID:
- Date found:
- Found by:
- Related test:
- Steps to reproduce:
- Expected result:
- Actual result:
- Severity:
- Status / fix commit:

## 8. Exit criteria
All critical booking, authentication and access-control tests should pass. Any unresolved defects must be listed and explained during the demonstration.
