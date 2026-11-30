# UML Diagrams — Student Enrollment System

> Generated from source inspection of `database/migrations/`, `app/Models/`, `app/Rules/`,
> `app/Contracts/`, `app/Reports/`, `app/Services/`, and `app/Http/Controllers/`.

---

## 1a. Class Diagram: Core Domain Models, Service Layer & Polymorphic OOP Contracts

```mermaid
classDiagram
    direction TB

    %% ─────────────────────────────────
    %% Interface
    %% ─────────────────────────────────
    class ReportInterface {
        <<interface>>
        +generate(filters: array) array
    }

    %% ─────────────────────────────────
    %% Abstract Rule Base
    %% ─────────────────────────────────
    class RegistrationRule {
        <<abstract>>
        +validate(student: User, course: Course) bool
        +failureMessage(course: Course) string
        +getErrorMessage() string
    }

    %% ─────────────────────────────────
    %% Concrete Rules
    %% ─────────────────────────────────
    class PrerequisiteRule {
        +validate(student: User, course: Course) bool
        +failureMessage(course: Course) string
        +getErrorMessage() string
    }

    class SlotRule {
        +validate(student: User, course: Course) bool
        +failureMessage(course: Course) string
        +getErrorMessage() string
    }

    RegistrationRule <|-- PrerequisiteRule
    RegistrationRule <|-- SlotRule

    %% ─────────────────────────────────
    %% Concrete Reports
    %% ─────────────────────────────────
    class EnrollmentSummaryReport {
        +generate(filters: array) array
    }

    class StudentCORReport {
        +generate(filters: array) array
    }

    ReportInterface <|.. EnrollmentSummaryReport
    ReportInterface <|.. StudentCORReport

    %% ─────────────────────────────────
    %% Domain Models
    %% ─────────────────────────────────
    class User {
        +id: int
        +student_number: string|null
        +name: string
        +email: string
        +password: string
        +role: string
        +is_active: bool
        +is_transferee: bool
        +email_verified_at: datetime|null
        +courses() BelongsToMany
        +passedCourses() BelongsToMany
        +hasPassedCourse(courseId: int) bool
        +activate() void
        +deactivate() void
        +isAdmin() bool
        +admin() HasOne
    }

    class Admin {
        +id: int
        +user_id: int
        +employee_id: string
        +position: string
        +user() BelongsTo
        +canApproveEnrollments() bool
    }

    class Course {
        +id: int
        +course_code: string
        +title: string
        +college: string|null
        +units: int
        +max_slots: int
        +enrolled_count: int
        +prerequisites() BelongsToMany
        +hasAvailableSlot() bool
        +deductSlot() void
        +releaseSlot() void
    }

    class Enrollment {
        +id: int
        +user_id: int
        +approved_by_admin_id: int|null
        +semester: string
        +status: string
        +total_units: int
        +STATUS_DRAFT: string
        +STATUS_PENDING: string
        +STATUS_APPROVED: string
        +STATUS_CANCELLED: string
        +user() BelongsTo
        +approvedBy() BelongsTo
        +items() HasMany
        +submit() void
        +approve(adminId: int) void
        +cancel() void
    }

    class EnrollmentItem {
        +id: int
        +enrollment_id: int
        +course_id: int
        +grade_status: string
        +enrollment() BelongsTo
        +course() BelongsTo
    }

    class AuditLog {
        +id: int
        +admin_id: int
        +action: string
        +details: string
        +admin() BelongsTo
        +record(adminId: int, action: string, details: string)$ AuditLog
    }

    %% ─────────────────────────────────
    %% Model Relationships
    %% ─────────────────────────────────
    User "1" --> "0..1" Admin : admin()
    User "1" --> "0..*" Enrollment : enrollments
    User "0..*" --> "0..*" Course : student_courses pivot
    Admin "1" --> "0..*" AuditLog : logs
    Admin "1" --> "0..*" Enrollment : approves
    Enrollment "1" --> "1..*" EnrollmentItem : items()
    EnrollmentItem "1" --> "1" Course : course()
    Course "0..*" --> "0..*" Course : prerequisites self-ref

    %% ─────────────────────────────────
    %% Service Layer
    %% ─────────────────────────────────
    class EnrollmentService {
        -rules: RegistrationRule[]
        +__construct(rules: RegistrationRule[])
        +addCourse(enrollment: Enrollment, course: Course) void
        +approveEnrollment(enrollment: Enrollment, admin: Admin) void
        +cancelEnrollment(enrollment: Enrollment, admin: Admin) void
    }

    EnrollmentService --> RegistrationRule : applies rules[]
    EnrollmentService --> Enrollment : manages
    EnrollmentService --> AuditLog : records
```

---

## 1b. Class Diagram: Application Controllers & Security Middleware

```mermaid
classDiagram
    direction TB

    %% ─────────────────────────────────
    %% Middleware
    %% ─────────────────────────────────
    class EnsureUserIsAdmin {
        +handle(request: Request, next: Closure) Response
    }

    class EnsureUserIsActive {
        +handle(request: Request, next: Closure) Response
    }

    %% ─────────────────────────────────
    %% Base Controller
    %% ─────────────────────────────────
    class Controller {
        <<abstract>>
    }

    %% ─────────────────────────────────
    %% Public / Student Controllers
    %% ─────────────────────────────────
    class DashboardController {
        +__invoke(request: Request) View
    }

    class CourseController {
        +COLLEGES: array$
        +index(request: Request) View
        +create() View
        +store(request: Request) RedirectResponse
        +edit(course: Course) View
        +update(request: Request, course: Course) RedirectResponse
        +destroy(course: Course) RedirectResponse
        -resolvePrerequisiteIds(items: array, excludeId: int) array
    }

    class EnrollmentController {
        -ensureStudent() void
        +index() View
        +create(request: Request) View
        +addCourse(request: Request, service: EnrollmentService) RedirectResponse
        +removeCourse(item: EnrollmentItem) RedirectResponse
        +submit(enrollment: Enrollment) RedirectResponse
        +cor(enrollment: Enrollment) View
    }

    %% ─────────────────────────────────
    %% Admin Controllers
    %% ─────────────────────────────────
    class AdminUserController {
        +index(request: Request) View
        +activate(user: User) RedirectResponse
        +deactivate(user: User) RedirectResponse
        +edit(user: User) View
        +update(request: Request, user: User) RedirectResponse
        +requirements(user: User) View
        +updateRequirements(request: Request, user: User) RedirectResponse
    }

    class AdminEnrollmentController {
        +index(request: Request) View
        +approve(enrollment: Enrollment, service: EnrollmentService) RedirectResponse
        +cancel(enrollment: Enrollment, service: EnrollmentService) RedirectResponse
    }

    class AdminAuditLogController {
        +index(request: Request) View
    }

    class AdminReportController {
        -executeReport(report: ReportInterface, filters: array) array
        +index(request: Request, summaryReport: EnrollmentSummaryReport) View
        +cor(enrollment: Enrollment, corReport: StudentCORReport) View
    }

    %% ─────────────────────────────────
    %% Inheritance
    %% ─────────────────────────────────
    Controller <|-- DashboardController
    Controller <|-- CourseController
    Controller <|-- EnrollmentController
    Controller <|-- AdminUserController
    Controller <|-- AdminEnrollmentController
    Controller <|-- AdminAuditLogController
    Controller <|-- AdminReportController

    %% ─────────────────────────────────
    %% Dependency stubs (lightweight)
    %% ─────────────────────────────────
    class EnrollmentService {
        <<service>>
    }

    class ReportInterface {
        <<interface>>
    }

    class EnrollmentSummaryReport {
        <<report>>
    }

    class StudentCORReport {
        <<report>>
    }

    class User {
        <<model>>
    }

    class Enrollment {
        <<model>>
    }

    class EnrollmentItem {
        <<model>>
    }

    %% ─────────────────────────────────
    %% Controller Dependencies
    %% ─────────────────────────────────
    EnrollmentController --> EnrollmentService : injects
    EnrollmentController --> StudentCORReport : uses
    AdminEnrollmentController --> EnrollmentService : injects
    AdminReportController --> ReportInterface : uses
    AdminReportController --> EnrollmentSummaryReport : injects
    AdminReportController --> StudentCORReport : injects
    AdminUserController --> User : manages
    AdminEnrollmentController --> Enrollment : manages

    %% ─────────────────────────────────
    %% Middleware Guards (admin routes)
    %% ─────────────────────────────────
    EnsureUserIsAdmin --> AdminUserController : guards
    EnsureUserIsAdmin --> AdminEnrollmentController : guards
    EnsureUserIsAdmin --> AdminAuditLogController : guards
    EnsureUserIsAdmin --> AdminReportController : guards
    EnsureUserIsActive --> EnrollmentController : guards
    EnsureUserIsActive --> DashboardController : guards
```

---

## 2. Entity-Relationship Diagram

```mermaid
erDiagram
    users {
        bigint id PK
        string student_number "nullable, unique"
        string name
        string email "unique"
        timestamp email_verified_at "nullable"
        string password
        string role "default: student"
        boolean is_active "default: true"
        boolean is_transferee "default: false"
        string remember_token "nullable"
        timestamp created_at
        timestamp updated_at
    }

    admins {
        bigint id PK
        bigint user_id FK
        string employee_id "unique"
        string position
        timestamp created_at
        timestamp updated_at
    }

    courses {
        bigint id PK
        string course_code "unique"
        string title
        string college "nullable"
        unsignedInt units
        unsignedInt max_slots
        unsignedInt enrolled_count "default: 0"
        timestamp created_at
        timestamp updated_at
    }

    course_prerequisites {
        bigint id PK
        bigint course_id FK
        bigint prerequisite_course_id FK
        timestamp created_at
        timestamp updated_at
    }

    student_courses {
        bigint id PK
        bigint user_id FK
        bigint course_id FK
        string status "default: enrolled"
        timestamp created_at
        timestamp updated_at
    }

    enrollments {
        bigint id PK
        bigint user_id FK
        bigint approved_by_admin_id FK "nullable"
        string semester
        string status "default: draft"
        unsignedInt total_units "default: 0"
        timestamp created_at
        timestamp updated_at
    }

    enrollment_items {
        bigint id PK
        bigint enrollment_id FK
        bigint course_id FK
        string grade_status "default: enrolled"
        timestamp created_at
        timestamp updated_at
    }

    audit_logs {
        bigint id PK
        bigint admin_id FK
        string action
        text details
        timestamp created_at
        timestamp updated_at
    }

    users ||--o| admins : "has one"
    users ||--o{ enrollments : "has many"
    users ||--o{ student_courses : "has many"
    admins ||--o{ enrollments : "approves"
    admins ||--o{ audit_logs : "generates"
    courses ||--o{ course_prerequisites : "has prerequisites"
    courses ||--o{ course_prerequisites : "is prerequisite of"
    courses ||--o{ student_courses : "taken by"
    courses ||--o{ enrollment_items : "included in"
    enrollments ||--o{ enrollment_items : "contains"
```

---

## 3. Enrollment & Approval Sequence Diagram

```mermaid
sequenceDiagram
    actor Student
    actor Admin
    participant UC as UserController
    participant EC as EnrollmentController
    participant EAC as EnrollmentApprovalController
    participant RC as ReportController
    participant ES as EnrollmentService
    participant PR as PrerequisiteRule
    participant SR as SlotRule
    participant DB as Database

    Note over Student: Registration
    Student->>UC: POST /register (name, email, password, is_transferee)
    UC->>DB: INSERT INTO users (role='student', is_active=true, is_transferee=?)
    DB-->>UC: User created (student_number = NULL)
    UC-->>Student: Redirect → dashboard

    Note over Admin: REQ-* Verification
    Admin->>UC: GET /admin/users/{user}/requirements
    UC->>DB: SELECT courses WHERE course_code LIKE 'req-%'
    UC->>DB: SELECT student_courses WHERE user_id=? AND status='passed'
    DB-->>UC: requirements list + passed IDs
    UC-->>Admin: Show requirements form
    Admin->>UC: POST /admin/users/{user}/requirements (requirement_ids[])
    UC->>DB: UPSERT student_courses SET status='passed' (verified REQ-*)
    Note right of DB: REQ-TOR only inserted if is_transferee=true
    UC-->>Admin: Redirect → users index

    Note over Student: Course Enlistment
    Student->>EC: GET /enrollments/create?semester=1st+Semester+2026-2027
    EC->>DB: firstOrCreate enrollments (status='draft')
    DB-->>EC: Enrollment (draft)
    EC-->>Student: Show course list + draft

    Student->>EC: POST /enrollments/add-course (enrollment_id, course_id)
    EC->>ES: addCourse(enrollment, course)

    ES->>PR: validate(student, course)
    PR->>DB: SELECT course_prerequisites WHERE course_id=?
    DB-->>PR: prerequisite list
    loop Each prerequisite
        alt prerequisite.course_code == 'REQ-TOR' AND !student.is_transferee
            PR->>PR: skip (transferee-only rule)
        else
            PR->>DB: SELECT student_courses WHERE status='passed' AND course_id=prereq.id
            DB-->>PR: passed status
        end
    end
    PR-->>ES: true / false

    ES->>SR: validate(student, course)
    SR->>DB: SELECT enrolled_count, max_slots FROM courses WHERE id=?
    DB-->>SR: slot data
    SR-->>ES: true (slots available) / false (full)

    alt All rules pass
        ES->>DB: BEGIN TRANSACTION
        ES->>DB: INSERT INTO enrollment_items (enrollment_id, course_id, grade_status='enrolled')
        ES->>DB: UPDATE enrollments SET total_units = total_units + course.units
        ES->>DB: COMMIT
        ES-->>EC: success
        EC-->>Student: Redirect back with success flash
    else Rule fails
        ES-->>EC: throws DomainException
        EC-->>Student: Redirect back with error flash
    end

    Note over Student: Submission
    Student->>EC: POST /enrollments/{enrollment}/submit
    EC->>DB: UPDATE enrollments SET status='pending'
    EC-->>Student: Redirect → enrollments index

    Note over Admin: Approval
    Admin->>EAC: POST /admin/enrollments/{enrollment}/approve
    EAC->>DB: SELECT admins WHERE user_id = auth()->id()
    DB-->>EAC: Admin record
    EAC->>ES: approveEnrollment(enrollment, admin)

    ES->>DB: BEGIN TRANSACTION
    ES->>DB: SELECT student_number FROM users WHERE id = enrollment.user_id

    alt student_number IS NULL
        ES->>DB: SELECT student_number FROM users WHERE student_number LIKE 'YYYY-%'
        DB-->>ES: highest sequence number
        ES->>ES: nextNumber = highest + 1
        ES->>ES: studentNumber = 'YYYY-' + zeroPad(nextNumber, 4)
        ES->>DB: UPDATE users SET student_number = 'YYYY-XXXX'
    end

    ES->>DB: UPDATE enrollments SET status='approved', approved_by_admin_id=admin.id
    loop Each enrollment_item
        ES->>DB: UPDATE courses SET enrolled_count = enrolled_count + 1
    end
    ES->>DB: INSERT INTO audit_logs (admin_id, action='APPROVE_ENROLLMENT', details=...)
    ES->>DB: COMMIT
    ES-->>EAC: success
    EAC-->>Admin: Redirect back with success flash

    Note over Student: Print COR
    Student->>EC: GET /enrollments/{enrollment}/cor
    EC->>EC: ensureStudent() + ownership check + status='approved' guard
    EC->>DB: SELECT enrollments WITH user, items.course WHERE id=?
    DB-->>EC: enrollment data
    EC->>DB: SELECT admins WITH user WHERE id = approved_by_admin_id
    DB-->>EC: approver data
    EC-->>Student: Render COR view (student_number, courses, total_units, approver)
```
