# Software Requirements Specification (SRS)

## 1. Introduction
### 1.1 Purpose
This SRS defines the requirements for USTED RIDE, a university shuttle management and seat reservation system.

### 1.2 Intended audience
The document is intended for the lecturer, project team, testers, student users and system administrators.

### 1.3 Product scope
USTED RIDE is a browser-based application backed by a MySQL database. It supports student account management, route and schedule discovery, seat reservation, booking management and administrator oversight.

## 2. Overall description
### 2.1 Product perspective
USTED RIDE is a standalone academic prototype. It uses PHP for server-side processing, HTML/CSS for the user interface and MySQL for persistent data. An optional Twilio adapter demonstrates an external SMS service.

### 2.2 User classes
- **Student:** registers, logs in, views routes, books seats, views/cancels own bookings.
- **Administrator:** manages routes and schedules and reviews/cancels bookings.

### 2.3 Operating environment
- PHP 8 or later
- MySQL 5.7+/MariaDB
- Apache web server
- Current desktop or mobile browser

### 2.4 Constraints
- Database credentials must be configured for the deployment environment.
- SMS requires provider credentials and a valid recipient number.
- Only an administrator account may access administration functions.

## 3. Functional requirements
- **FR-01 Registration:** The system shall allow a student to create an account using name, email, optional phone number and password.
- **FR-02 Unique email:** The system shall reject registration where the email is already registered.
- **FR-03 Authentication:** The system shall authenticate users using email and password.
- **FR-04 Role access:** The system shall restrict administration pages to administrator accounts.
- **FR-05 Browse routes:** The system shall display active routes and future schedules.
- **FR-06 Availability:** The system shall calculate available seats from capacity minus confirmed bookings.
- **FR-07 Reserve seat:** The system shall allow an authenticated student to reserve one seat on an available scheduled departure.
- **FR-08 Capacity control:** The system shall prevent a booking if the departure is full, cancelled or in the past.
- **FR-09 Booking reference:** The system shall generate a unique booking reference for each confirmed reservation.
- **FR-10 Booking history:** The system shall display bookings belonging to the authenticated student only.
- **FR-11 Cancellation:** The system shall allow a student to cancel their own future confirmed booking.
- **FR-12 Route administration:** The system shall allow an administrator to add a route.
- **FR-13 Schedule administration:** The system shall allow an administrator to add a departure time and capacity for a route.
- **FR-14 Booking oversight:** The system shall allow an administrator to view recent bookings and cancel a booking.
- **FR-15 Notification attempt:** The system shall attempt an SMS notification when configured and log the result.

## 4. Non-functional requirements
- **NFR-01 Security:** Passwords shall be stored as password hashes, not plain text.
- **NFR-02 Database safety:** User-supplied values shall be passed to SQL through prepared statements.
- **NFR-03 Access control:** Students shall not access administrator-only functions.
- **NFR-04 Usability:** Core functions shall be accessible through clear navigation and readable forms.
- **NFR-05 Responsiveness:** Pages shall adapt to mobile and desktop screen widths.
- **NFR-06 Reliability:** Booking creation shall use a database transaction and lock the selected schedule row during capacity validation.
- **NFR-07 Maintainability:** Application code shall be separated into configuration, services, public pages and database scripts.
- **NFR-08 Portability:** The application shall run on a PHP/MySQL environment such as XAMPP.

## 5. External interface requirements
- **User interface:** Responsive browser pages with forms, tables and confirmation messages.
- **Software interface:** PHP PDO communicates with MySQL; optional SMS adapter communicates with Twilio REST API.
- **Communication interface:** HTTP/HTTPS between browser and server; HTTPS is required for public deployment.

## 6. Data requirements
Entities: User, Route, Schedule, Booking and NotificationLog.
- A user may create many bookings.
- A route may have many schedules.
- A schedule may have many bookings.
- A booking belongs to exactly one user and one schedule.
- A notification log entry records a notification attempt associated with a user and booking.

## 7. Acceptance criteria
The project is accepted when the core functional requirements are demonstrated, the automated booking-rule tests pass, the database persists records, and the team submits the design, test, project-management and reflection documents.
