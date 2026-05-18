# Physical Data Model (PDM)

Below is the Entity Relationship Diagram (ERD) representing the database schema for the Vehicle Booking and Monitoring Application.

```mermaid
erDiagram
    LOCATIONS {
        bigint id PK
        string name
        enum type "head_office, branch, mine_site"
        timestamps created_at_updated_at
    }

    USERS {
        bigint id PK
        string name
        string email UK
        string password
        enum role "admin, approver"
        int level "nullable (1, 2)"
        bigint location_id FK
        timestamps created_at_updated_at
    }

    VEHICLES {
        bigint id PK
        string plate_number UK
        enum type "passenger, cargo"
        enum ownership "owned, rented"
        string brand
        string model
        int year
        bigint location_id FK
        enum status "available, in_use, maintenance"
        timestamps created_at_updated_at
    }

    DRIVERS {
        bigint id PK
        bigint user_id FK "Users table linkage"
        string license_number UK
        date license_expiry
        enum status "available, on_duty"
        timestamps created_at_updated_at
    }

    BOOKINGS {
        bigint id PK
        string booking_code UK
        bigint requester_id FK "Users table"
        bigint vehicle_id FK "Vehicles table"
        bigint driver_id FK "Drivers table"
        string origin
        string destination
        text purpose
        datetime start_datetime
        datetime end_datetime
        int current_approval_level "default 1"
        enum status "pending, partially_approved, approved, rejected, completed, cancelled"
        timestamps created_at_updated_at
    }

    BOOKING_APPROVALS {
        bigint id PK
        bigint booking_id FK "Bookings table"
        bigint approver_id FK "Users table"
        int level
        enum status "pending, approved, rejected"
        text note "nullable"
        timestamp acted_at "nullable"
        timestamps created_at_updated_at
    }

    FUEL_LOGS {
        bigint id PK
        bigint vehicle_id FK
        bigint booking_id FK "nullable"
        decimal liters
        decimal cost
        int odometer
        timestamp logged_at
        bigint logged_by FK "Users table"
        timestamps created_at_updated_at
    }

    SERVICE_LOGS {
        bigint id PK
        bigint vehicle_id FK
        text description
        decimal cost
        date service_date
        timestamps created_at_updated_at
    }

    ACTIVITY_LOGS {
        bigint id PK
        string log_name
        text description
        string subject_type
        bigint subject_id
        string causer_type
        bigint causer_id
        json properties
        timestamps created_at_updated_at
    }

    LOCATIONS ||--o{ USERS : "contains"
    LOCATIONS ||--o{ VEHICLES : "parks"
    USERS ||--o{ BOOKINGS : "requests"
    USERS ||--o{ BOOKING_APPROVALS : "reviews"
    USERS ||--o{ DRIVERS : "acts as"
    USERS ||--o{ FUEL_LOGS : "records"
    VEHICLES ||--o{ BOOKINGS : "assigned to"
    VEHICLES ||--o{ FUEL_LOGS : "consumes"
    VEHICLES ||--o{ SERVICE_LOGS : "undergoes"
    DRIVERS ||--o{ BOOKINGS : "drives"
    BOOKINGS ||--o{ BOOKING_APPROVALS : "requires"
    BOOKINGS ||--o{ FUEL_LOGS : "logs mileage during"
```
