# USTED RIDE — Project Charter and Overview

## 1. Project identification
**Project name:** USTED RIDE — University Shuttle Management System  
**Project type:** Web-based information system  
**Team size:** 4 students  
**Methodology:** Agile, using short iterative sprints  
**Primary users:** Students and shuttle administrators

## 2. Background and problem statement
Students may have difficulty knowing which campus shuttle routes operate, when vehicles depart and whether seats remain available. Where reservations are handled informally, administrators may struggle to maintain a reliable booking record and avoid allocating more seats than a shuttle can carry.

USTED RIDE provides a central web application where students can review routes and schedules, reserve seats and manage their bookings. Administrators maintain route and departure information and review reservations.

## 3. Aim
To design, implement and test a database-backed shuttle management system that improves access to campus shuttle information and organises seat reservations.

## 4. Objectives
1. Provide secure student registration and login.
2. Display active shuttle routes and future departures.
3. Allow a logged-in student to reserve an available seat.
4. Generate a unique booking reference and display booking status.
5. Allow students to view and cancel eligible bookings.
6. Allow administrators to manage routes, schedules and bookings.
7. Record notification attempts and provide an optional SMS integration.
8. Test the system against documented functional and quality requirements.

## 5. Scope
### In scope
- Student accounts and role-based administrator access.
- Route and schedule listing.
- Seat-capacity validation during booking.
- Unique booking reference generation.
- Booking history and cancellation.
- Administrator route/schedule creation and booking oversight.
- Database persistence and optional Twilio SMS adapter.

### Out of scope for this prototype
- Live GPS tracking of buses.
- Driver mobile application.
- Live seat map.
- Actual online payment collection.
- Automated timetable optimisation.
- Integration with the university's student information system.

## 6. Stakeholders
- Students: search schedules and reserve seats.
- Transport administrator: maintain routes and schedules.
- Project team: analyse, design, implement and test.
- Lecturer: assess the software engineering process and deliverables.

## 7. Assumptions and constraints
- Users have access to a browser and internet or campus network.
- Administrators provide accurate route, time and capacity information.
- PHP, MySQL and Apache are available for the demonstration.
- The prototype uses sample campus data; it is not an official university transport service.
- SMS delivery depends on valid provider credentials, phone-number format, account balance and provider approval.

## 8. Success criteria
- A student can register and log in.
- Upcoming routes and departures are visible.
- A booking succeeds when capacity remains.
- A full or cancelled schedule cannot accept a new booking.
- A booking reference is unique.
- Students can view their own bookings and cancel future confirmed bookings.
- An administrator can create routes and schedules.
- Automated booking-rule tests pass.
