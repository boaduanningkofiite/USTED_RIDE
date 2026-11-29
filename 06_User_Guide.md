# USTED RIDE User Guide

## Student
1. Open the USTED RIDE home page.
2. Select Register and create an account.
3. Log in using the registered email and password.
4. Select Routes to view upcoming departures and available seats.
5. Select Reserve seat beside a suitable departure.
6. Confirm the reservation. A booking reference is displayed in the confirmation message.
7. Open My bookings to review the reservation.
8. Cancel a future confirmed booking if plans change.

## Administrator
1. Log in using the administrator account.
2. Open Admin from the navigation bar.
3. Use Add route to create a route with origin, destination and description.
4. Use Add schedule to assign a departure date/time and seat capacity to a route.
5. Review schedules and recent bookings on the dashboard.
6. Cancel a booking when required.

## Troubleshooting
- If the database connection fails, start MySQL in XAMPP and confirm `config/database.php`.
- If no departures appear, add a future schedule through the administrator dashboard.
- If a booking is unavailable, check that the departure is in the future, scheduled and has seats remaining.
- If SMS is not configured, the booking still succeeds and the application records that the SMS credentials are unavailable.
