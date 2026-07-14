# Clinic Management System — Entity Relationship Diagram

## How to view
Paste the Mermaid code below into **https://mermaid.live** → export as PNG/SVG for your report.

---

```mermaid
erDiagram

    USERS {
        bigint id PK
        varchar name
        varchar email UK
        varchar phone
        enum role "patient|doctor|nurse|admin|management|receptionist"
        enum gender "male|female"
        date date_of_birth
        text address
        varchar profile_photo
        boolean is_active
        boolean force_password_change
        timestamp booking_blocked_until
        int failed_login_attempts
        timestamp locked_until
        timestamp email_verified_at
        varchar password
        timestamp created_at
        timestamp updated_at
    }

    DOCTOR_PROFILES {
        bigint id PK
        bigint user_id FK
        varchar specialty
        varchar license_number
        int experience_years
        decimal consultation_fee
        text bio
        varchar department
        varchar profile_image
        timestamp created_at
        timestamp updated_at
    }

    NURSE_PROFILES {
        bigint id PK
        bigint user_id FK
        varchar department
        boolean can_view_records
        boolean can_update_records
        varchar profile_image
        timestamp created_at
        timestamp updated_at
    }

    PATIENT_PROFILES {
        bigint id PK
        bigint user_id FK
        enum blood_type "A+|A-|B+|B-|O+|O-|AB+|AB-"
        text allergies
        text chronic_diseases
        varchar emergency_contact_name
        varchar emergency_contact_phone
        varchar insurance_provider
        varchar insurance_number
        timestamp created_at
        timestamp updated_at
    }

    MEDICAL_SERVICES {
        bigint id PK
        varchar name
        varchar department
        text description
        decimal price
        varchar icon
        boolean is_active
        timestamp created_at
        timestamp updated_at
    }

    WORKING_HOURS {
        bigint id PK
        bigint user_id FK
        enum day_of_week "monday|tuesday|wednesday|thursday|friday|saturday|sunday"
        time start_time
        time end_time
        boolean is_available
        timestamp created_at
        timestamp updated_at
    }

    APPOINTMENTS {
        bigint id PK
        bigint patient_id FK
        bigint doctor_id FK
        bigint service_id FK
        date appointment_date
        time appointment_time
        enum status "pending|confirmed|cancelled|completed|no_show|checked_in|pending_reassignment"
        text patient_notes
        text doctor_notes
        bigint created_by FK
        bigint cancelled_by FK
        text cancellation_reason
        timestamp cancelled_at
        bigint reassigned_from_doctor_id FK
        text reassignment_reason
        timestamp created_at
        timestamp updated_at
    }

    MEDICAL_RECORDS {
        bigint id PK
        bigint patient_id FK
        bigint doctor_id FK
        bigint appointment_id FK
        text diagnosis
        text prescription
        text treatment_plan
        json vital_signs
        text notes
        bigint updated_by FK
        boolean is_preliminary
        timestamp created_at
        timestamp updated_at
    }

    FINANCIAL_DOCUMENTS {
        bigint id PK
        bigint patient_id FK
        bigint appointment_id FK
        varchar document_number UK
        enum type "invoice|bill|payment|refund"
        decimal amount
        enum status "pending|paid|overdue|cancelled"
        text description
        date due_date
        timestamp paid_at
        bigint created_by FK
        timestamp created_at
        timestamp updated_at
    }

    REFERRALS {
        bigint id PK
        bigint from_doctor_id FK
        bigint to_doctor_id FK
        bigint patient_id FK
        bigint appointment_id FK
        text referral_notes
        enum status "pending|accepted|declined"
        timestamp created_at
        timestamp updated_at
    }

    DOCTOR_RATINGS {
        bigint id PK
        bigint patient_id FK
        bigint doctor_id FK
        bigint appointment_id FK
        int rating
        timestamp created_at
        timestamp updated_at
    }

    ACTIVITY_LOGS {
        bigint id PK
        bigint user_id FK
        varchar action
        text description
        varchar model_type
        bigint model_id
        json old_values
        json new_values
        varchar ip_address
        varchar user_agent
        timestamp created_at
    }

    NOTIFICATIONS {
        uuid id PK
        varchar type
        bigint notifiable_id
        varchar notifiable_type
        text data
        timestamp read_at
        timestamp created_at
        timestamp updated_at
    }

    SESSIONS {
        varchar id PK
        bigint user_id FK
        varchar ip_address
        text user_agent
        longtext payload
        int last_activity
    }

    PASSWORD_RESET_TOKENS {
        varchar email PK
        varchar token
        timestamp created_at
    }

    %% ── Profile Extensions ──────────────────────────────
    USERS ||--o| DOCTOR_PROFILES      : "has doctor profile"
    USERS ||--o| NURSE_PROFILES       : "has nurse profile"
    USERS ||--o| PATIENT_PROFILES     : "has patient profile"

    %% ── Working Hours ───────────────────────────────────
    USERS ||--o{ WORKING_HOURS        : "has working hours"

    %% ── Appointments ────────────────────────────────────
    USERS ||--o{ APPOINTMENTS         : "books [patient_id]"
    USERS ||--o{ APPOINTMENTS         : "assigned as doctor [doctor_id]"
    USERS ||--o{ APPOINTMENTS         : "created by [created_by]"
    USERS ||--o{ APPOINTMENTS         : "cancelled by [cancelled_by]"
    USERS ||--o{ APPOINTMENTS         : "reassigned from [reassigned_from_doctor_id]"
    MEDICAL_SERVICES ||--o{ APPOINTMENTS : "uses service"

    %% ── Medical Records ─────────────────────────────────
    APPOINTMENTS ||--o{ MEDICAL_RECORDS  : "generates record"
    USERS ||--o{ MEDICAL_RECORDS         : "patient records [patient_id]"
    USERS ||--o{ MEDICAL_RECORDS         : "doctor creates [doctor_id]"
    USERS ||--o{ MEDICAL_RECORDS         : "last updated by [updated_by]"

    %% ── Financial Documents ─────────────────────────────
    APPOINTMENTS ||--o| FINANCIAL_DOCUMENTS : "billed via"
    USERS ||--o{ FINANCIAL_DOCUMENTS        : "billed patient [patient_id]"
    USERS ||--o{ FINANCIAL_DOCUMENTS        : "created by [created_by]"

    %% ── Referrals ───────────────────────────────────────
    USERS ||--o{ REFERRALS  : "sends referral [from_doctor_id]"
    USERS ||--o{ REFERRALS  : "receives referral [to_doctor_id]"
    USERS ||--o{ REFERRALS  : "referred patient [patient_id]"
    APPOINTMENTS ||--o{ REFERRALS : "triggers referral"

    %% ── Doctor Ratings ──────────────────────────────────
    USERS ||--o{ DOCTOR_RATINGS     : "patient rates [patient_id]"
    USERS ||--o{ DOCTOR_RATINGS     : "doctor rated [doctor_id]"
    APPOINTMENTS ||--o| DOCTOR_RATINGS : "rated via appointment"

    %% ── System / Audit ──────────────────────────────────
    USERS ||--o{ ACTIVITY_LOGS  : "logged actions"
    USERS ||--o{ NOTIFICATIONS  : "receives notifications"
    USERS ||--o{ SESSIONS       : "has sessions"
```

---

## Tables Summary

| # | Table | PK | Foreign Keys | Purpose |
|---|-------|----|--------------|---------|
| 1 | users | id | — | All system users (6 roles) |
| 2 | doctor_profiles | id | user_id | Doctor-specific data |
| 3 | nurse_profiles | id | user_id | Nurse-specific data |
| 4 | patient_profiles | id | user_id | Patient medical data |
| 5 | medical_services | id | — | Available clinic services |
| 6 | working_hours | id | user_id | Doctor/nurse schedules |
| 7 | appointments | id | patient_id, doctor_id, service_id, created_by, cancelled_by, reassigned_from_doctor_id | Core scheduling entity |
| 8 | medical_records | id | patient_id, doctor_id, appointment_id, updated_by | Doctor/nurse notes & diagnoses |
| 9 | financial_documents | id | patient_id, appointment_id, created_by | Invoices & payments |
| 10 | referrals | id | from_doctor_id, to_doctor_id, patient_id, appointment_id | Doctor-to-doctor referrals |
| 11 | doctor_ratings | id | patient_id, doctor_id, appointment_id | Patient feedback |
| 12 | activity_logs | id | user_id | Audit trail |
| 13 | notifications | id (UUID) | notifiable_id (polymorphic) | System notifications |
| 14 | sessions | id | user_id | Auth sessions |
| 15 | password_reset_tokens | email | — | Password reset |
