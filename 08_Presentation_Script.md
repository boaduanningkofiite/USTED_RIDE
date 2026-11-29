# 10-Minute Project Demonstration and Presentation

## Slide 1 — Title (30 seconds)
Good morning. We are presenting USTED RIDE, a University Shuttle Management System. The project was developed as a Software Engineering group project to organise shuttle route information and seat reservations.

## Slide 2 — Problem statement (1 minute)
Students may not always know the available shuttle routes, departure times or whether seats remain. Informal booking can also make it difficult to track reservations and prevent overbooking. USTED RIDE provides one place to view departures and reserve seats.

## Slide 3 — Aim and objectives (45 seconds)
Our aim was to design and implement a database-backed shuttle reservation system. The objectives include student authentication, route and schedule viewing, seat reservation, booking references, cancellation and administrator management.

## Slide 4 — Development process (1 minute)
We used an Agile approach and divided the work into eight weeks. We started with the problem and requirements, moved to UML and database design, developed the system iteratively, and then tested and documented it. Team roles rotate every three weeks.

## Slide 5 — Requirements and design (1 minute)
The main actors are students and administrators. Students can browse, reserve and manage their bookings. Administrators can add routes and schedules and review bookings. The system has a presentation layer, PHP application layer and MySQL data layer.

## Slide 6 — Live demonstration (2 minutes)
Demonstrate registration or sign in, route listing, schedule availability, seat reservation, booking reference and booking history. Then sign in as administrator and demonstrate adding a route or schedule and viewing bookings.

## Slide 7 — Testing and quality assurance (1 minute)
We prepared functional test cases for registration, authentication, access control, booking, capacity validation and cancellation. We also wrote an automated test for the booking rules and booking-reference format. Present actual test output; do not state that tests passed unless they were executed.

## Slide 8 — External service and database (45 seconds)
The application stores users, routes, schedules, bookings and notification logs in MySQL. It includes an optional Twilio SMS adapter. SMS requires valid credentials, so the prototype still works with in-app confirmation when credentials are not configured.

## Slide 9 — Limitations and future work (1 minute)
The current prototype does not include live GPS tracking, a driver app, online payments or integration with the university's official student database. Future work could add these features, CSRF protection, password reset, audit logging and production hosting.

## Slide 10 — Conclusion (1 minute)
USTED RIDE demonstrates how Software Engineering concepts can be applied to a real campus problem. We used requirements engineering, UML, design principles, software construction, testing, maintenance planning and project management. Thank you. We welcome your questions.
