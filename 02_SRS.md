Software Requirements Specification (SRS)

 Introduction
 Purpose
This SRS defines the requirements for USTED RIDE, a university shuttle management and seat reservation system.

 Intended audience
The document is intended for the lecturer, project team, testers, student users and system administrators.

 Product scope
USTED RIDE is a browser-based application backed by a MySQL database. It supports student account management, route and schedule discovery, seat reservation, booking management and administrator oversight.

 Overall description
 Product perspective
USTED RIDE is a standalone academic prototype. It uses PHP for server-side processing, HTML/CSS for the user interface and MySQL for persistent data. An optional Twilio adapter demonstrates an external SMS service.

 User classes
Student: registers, logs in, views routes, books seats, views/cancels own bookings.
Administrator: manages routes and schedules and reviews/cancels bookings.

 Operating environment
- PHP 8 or later
- MySQL 5.7+/MariaDB
- Apache web server
- Current desktop or mobile browser

 Constraints
- Database credentials must be configured for the deployment environment.
- SMS requires provider credentials and a valid recipient number.
- Only an administrator account may access administration functions.

 Functional requirements
Registration:** The system shall allow a student to create an account using name, email, optional phone number and password.
 Unique email:** The system shall reject registration where the email is already registered.
 Authentication:** The system shall authenticate users using email and password.
 Role access:** The system shall restrict administration pages to administrator accounts.
 Browse routes:** The system shall display active routes and future schedules.
 Availability:** The system shall calculate available seats from capacity minus confirmed bookings.
 Reserve seat:** The system shall allow an authenticated student to reserve one seat on an available scheduled departure.
Capacity control:** The system shall prevent a booking if the departure is full, cancelled or in the past.
 Booking reference:** The system shall generate a unique booking reference for each confirmed reservation.
 Booking history:** The system shall display bookings belonging to the authenticated student only.
 Cancellation:** The system shall allow a student to cancel their own future confirmed booking.
 Route administration:** The system shall allow an administrator to add a route.
 Schedule administration:** The system shall allow an administrator to add a departure time and capacity for a route.
 Booking oversight:** The system shall allow an administrator to view recent bookings and cancel a booking.
 Notification attempt:** The system shall attempt an SMS notification when configured and log the result.

 Non-functional requirements
Security:** Passwords shall be stored as password hashes, not plain text.
 Database safety:** User-supplied values shall be passed to SQL through prepared statements.
 Access control: Students shall not access administrator-only functions.
   Usability: Core functions shall be accessible through clear navigation and readable forms.
  Responsiveness: Pages shall adapt to mobile and desktop screen widths.
 Reliability: Booking creation shall use a database transaction and lock the selected schedule row during capacity validation.
   Maintainability: Application code shall be separated into configuration, services, public pages and database scripts.
   Portability: The application shall run on a PHP/MySQL environment such as XAMPP.

5. External interface requirements
User interface: Responsive browser pages with forms, tables and confirmation messages.
  Software interface: PHP PDO communicates with MySQL; optional SMS adapter communicates with Twilio REST API.
  Communication interface: HTTP/HTTPS between browser and server; HTTPS is required for public deployment.

  6. Data requirements
Entities: User, Route, Schedule, Booking and NotificationLog.
  A user may create many bookings.
  A route may have many schedules.
  A schedule may have many bookings.
  A booking belongs to exactly one user and one schedule.
  A notification log entry records a notification attempt associated with a user and booking.

 7. Acceptance criteria
The project is accepted when the core functional requirements are demonstrated, the automated booking-rule tests pass, the database persists records, and the team submits the design, test, project-management and reflection documents.
