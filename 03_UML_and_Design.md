# UML Diagrams and Software Design Document

## 1. Architecture
USTED RIDE uses a simple three-layer arrangement:
1. **Presentation layer:** browser pages in `public/`.
2. **Application layer:** PHP request handling, authentication helpers and booking/SMS services.
3. **Data layer:** MySQL database accessed using PDO prepared statements.

## 2. Use-case diagram
```mermaid
flowchart LR
    Student([Student])
    Admin([Administrator])
    UC1((Register / Login))
    UC2((Browse routes))
    UC3((View schedules))
    UC4((Reserve seat))
    UC5((View / Cancel own booking))
    UC6((Manage routes))
    UC7((Manage schedules))
    UC8((Review bookings))
    Student --> UC1
    Student --> UC2
    Student --> UC3
    Student --> UC4
    Student --> UC5
    Admin --> UC1
    Admin --> UC6
    Admin --> UC7
    Admin --> UC8
```

## 3. Class diagram
```mermaid
classDiagram
 class User {
   +int id
   +string name
   +string email
   +string phone
   +string passwordHash
   +string role
   +register()
   +login()
 }
 class Route {
   +int id
   +string origin
   +string destination
   +string description
   +bool active
 }
 class Schedule {
   +int id
   +datetime departureTime
   +int capacity
   +string status
   +availableSeats()
 }
 class Booking {
   +int id
   +string bookingReference
   +string status
   +create()
   +cancel()
 }
 class NotificationLog {
   +int id
   +string channel
   +string status
   +string details
 }
 User "1" --> "0..*" Booking
 Route "1" --> "0..*" Schedule
 Schedule "1" --> "0..*" Booking
 Booking "1" --> "0..*" NotificationLog
```

## 4. Booking activity diagram
```mermaid
flowchart TD
 A([Start]) --> B[Student selects a schedule]
 B --> C{Logged in?}
 C -- No --> D[Sign in]
 D --> B
 C -- Yes --> E[Read schedule and capacity]
 E --> F{Schedule active and future?}
 F -- No --> X[Show unavailable message]
 F -- Yes --> G{Seats available?}
 G -- No --> X
 G -- Yes --> H[Create booking in transaction]
 H --> I[Generate unique reference]
 I --> J[Commit booking]
 J --> K[Attempt SMS and log result]
 K --> L[Show confirmation]
 L --> M([End])
 X --> M
```

## 5. Sequence diagram
```mermaid
sequenceDiagram
 actor Student
 participant Browser
 participant PHP as USTED_RIDE Application
 participant DB as MySQL
 participant SMS as SMS Provider
 Student->>Browser: Select schedule and confirm
 Browser->>PHP: POST booking request
 PHP->>DB: Begin transaction / lock schedule
 PHP->>DB: Count confirmed bookings
 DB-->>PHP: Capacity and booking count
 alt Seat available
   PHP->>DB: Insert booking and reference
   PHP->>DB: Commit transaction
   PHP->>SMS: Send confirmation (if configured)
   SMS-->>PHP: Provider result
   PHP->>DB: Store notification result
   PHP-->>Browser: Booking confirmation
 else No seat
   PHP->>DB: Rollback
   PHP-->>Browser: Unavailable message
 end
```

## 6. Database design / ERD
```mermaid
erDiagram
 USERS ||--o{ BOOKINGS : makes
 ROUTES ||--o{ SCHEDULES : has
 SCHEDULES ||--o{ BOOKINGS : receives
 USERS ||--o{ NOTIFICATION_LOGS : receives
 BOOKINGS ||--o{ NOTIFICATION_LOGS : generates
 USERS {
   int id PK
   varchar name
   varchar email UK
   varchar phone
   varchar password_hash
   enum role
 }
 ROUTES {
   int id PK
   varchar origin
   varchar destination
   text description
   boolean active
 }
 SCHEDULES {
   int id PK
   int route_id FK
   datetime departure_time
   int capacity
   enum status
 }
 BOOKINGS {
   int id PK
   int user_id FK
   int schedule_id FK
   varchar booking_reference UK
   enum status
 }
 NOTIFICATION_LOGS {
   int id PK
   int user_id FK
   int booking_id FK
   varchar channel
   varchar status
   text details
 }
```

## 7. Design principles applied
- **Separation of concerns:** database configuration, application helpers, services and page controllers are separated.
- **Encapsulation:** booking rules are isolated in `BookingRules.php`.
- **Least privilege:** only administrator role can use the admin dashboard.
- **DRY:** shared authentication, escaping and flash-message helpers are centralised.
- **Defensive validation:** booking capacity is rechecked on the server during a transaction.
- **Secure data access:** PDO prepared statements are used for database queries.

## 8. Design patterns
- **Service layer:** `BookingRules` and `SmsService` isolate business rules and external communication.
- **Front controller concept:** public PHP endpoints receive requests and coordinate application operations.
- **Repository-like data access:** PDO statements encapsulate database operations within each feature page.

## 9. Design limitations
This academic prototype does not yet implement CSRF tokens, full MVC routing, email verification, password reset, audit trails or a production-grade payment gateway. These are recorded as future improvements rather than claimed as completed features.
