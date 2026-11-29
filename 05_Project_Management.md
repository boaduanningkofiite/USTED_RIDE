# Software Project Management: Team, Sprints and Risks

## 1. Team structure
The lecturer specifies a team of 4–5 students and roles rotating every three weeks. For this four-member team, use the following initial allocation and rotate the roles after Week 3.

| Member | Initial role | Main responsibility |
|---|---|---|
| Member 1 | Project Manager | Schedule, coordination, progress tracking |
| Member 2 | Lead Developer | Architecture, integration and code review |
| Member 3 | Tester | Test cases, defect tracking and test evidence |
| Member 4 | Documentation Lead | SRS, diagrams, user guide and presentation |

Replace Member 1–4 with the actual students' names. Every member should contribute code and make Git commits.

## 2. Role rotation
- Weeks 1–3: use the initial allocation above.
- Weeks 4–6: rotate each role to the next member.
- Weeks 7–8: rotate again where practical; retain clear responsibility for final integration and submission.
- Keep a role-rotation record with dates and signatures.

## 3. Eight-week sprint plan
| Week | Sprint goal | Activities | Deliverable |
|---|---|---|---|
| 1 | Understand the problem | Identify stakeholders, problem, scope and feasibility | Project charter |
| 2 | Requirements | Interview/sample user needs; define functional and non-functional requirements | SRS draft |
| 3 | Analysis and design | Use cases, class/activity/sequence diagrams, ERD and UI sketches | Design document |
| 4 | Build foundations | Database, registration, login and role access | Authentication prototype |
| 5 | Core functionality | Routes, schedules, availability and reservations | Booking workflow |
| 6 | Management and integration | Booking history, cancellation, admin pages and SMS adapter | Feature-complete prototype |
| 7 | Quality assurance | Unit, integration and system testing; fix defects | Test report and release candidate |
| 8 | Finalisation | Documentation review, demo rehearsal, GitHub audit and reflections | Final submission |

## 4. Sprint review and retrospective
At the end of each sprint, record:
- What was completed?
- What was not completed and why?
- What feedback was received?
- What defects or risks were discovered?
- What will the team change in the next sprint?

## 5. Risk register
| ID | Risk | Probability | Impact | Mitigation | Owner |
|---|---|---|---|---|---|
| R1 | Team member misses deadlines | Medium | High | Assign tasks early; weekly check-in; shared task board | Project Manager |
| R2 | Database connection/configuration fails | Medium | High | Test XAMPP setup early; keep SQL backup | Lead Developer |
| R3 | Duplicate/over-capacity reservations | Medium | High | Transaction, row lock and capacity tests | Lead Developer / Tester |
| R4 | SMS credentials unavailable | High | Medium | Keep SMS optional; demonstrate notification log and in-app confirmation | Lead Developer |
| R5 | Merge conflicts in Git | Medium | Medium | Small branches, pull before work, code review | Lead Developer |
| R6 | Incomplete documentation | Medium | High | Documentation checklist and weekly review | Documentation Lead |
| R7 | Insufficient testing time | Medium | High | Write tests alongside features; reserve Week 7 | Tester |
| R8 | Demo environment fails | Medium | High | Rehearse on presentation laptop; keep database export and screenshots | All members |
| R9 | Weak internet during demo | Medium | Medium | Run locally using XAMPP | Project Manager |

## 6. Progress tracking
Use a task board with columns: Backlog, To Do, In Progress, Review, Done. Each task should have an owner, due date and acceptance condition.
