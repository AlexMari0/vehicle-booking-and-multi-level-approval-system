# Booking & Multi-Level Approval Activity Diagram

Below is the Activity Diagram demonstrating the full vehicle booking, approval progression, active trip phase, and the admin-led trip completion workflow that releases fleet assets.

```mermaid
graph TD
    %% Roles definition
    subgraph "Admin Role (Booking Request)"
        A[Start: Request Vehicle Booking] --> B[Fill Form: Vehicle, Driver, Dates, Purpose, Route]
        B --> C[Assign Approver Chain: L1 Supervisor, L2 Head of Office]
        C --> D[Submit Booking Form]
    end

    subgraph "System Engine (Initialization)"
        D --> E[Auto-generate sequential booking_code: BK-YYYYMMDD-XXX]
        E --> F[Create Booking status: PENDING]
        F --> G[Generate BookingApprovals rows for L1 & L2]
        G --> H[Log action 'booking.created' to Spatie ActivityLogs]
        H --> I[Notify L1 Approver and expose booking in active inbox]
    end

    subgraph "Level-1 Approver Role (Supervisor review)"
        I --> J[Review Request Details & Assigned Resources]
        J --> K{L1 Action Decision?}
        
        K -- Reject --> L[Submit Rejection & Notes]
        K -- Approve --> M[Submit Approval & Notes]
    end

    subgraph "System Engine (L1 Transition)"
        L --> N[Set Booking status to REJECTED]
        N --> O[Log L1 Rejection to Spatie ActivityLogs]
        O --> P[Notify Admin of rejection]
        P --> Q[End: Workflow Terminated]

        M --> R[Set Booking status to PARTIALLY_APPROVED]
        R --> S[Advance booking.current_approval_level to 2]
        S --> T[Log L1 Approval to Spatie ActivityLogs]
        T --> U[Notify L2 Approver and expose booking in active inbox]
    end

    subgraph "Level-2 Approver Role (Office Head review)"
        U --> V[Review Request Details & Assigned Resources]
        V --> W{L2 Action Decision?}
        
        W -- Reject --> X[Submit Rejection & Notes]
        W -- Approve --> Y[Submit Approval & Notes]
    end

    subgraph "System Engine (L2 Finalization)"
        X --> Z[Set Booking status to REJECTED]
        Z --> AA[Log L2 Rejection to Spatie ActivityLogs]
        AA --> AB[Notify Admin of rejection]
        AB --> AC[End: Workflow Terminated]

        Y --> AD[Set Booking status to APPROVED]
        AD --> AE[Set Vehicle status to IN_USE]
        AE --> AF[Set Driver status to ON_DUTY]
        AF --> AG[Log L2 Final Approval and Resource Reservation to Spatie ActivityLogs]
        AG --> AH[Notify Admin of successful booking activation]
        AH --> AI[Expose booking to Admin as active trip]
    end

    subgraph "Admin Role (Active Trip Phase)"
        AI --> AJ[Trip takes place under active supervision]
        AJ --> AK[Select Complete Trip & Release Assets]
    end

    subgraph "System Engine (Trip Completion & Asset Release)"
        AK --> AL[Set Booking status to COMPLETED]
        AL --> AM[Set Vehicle status back to AVAILABLE]
        AM --> AN[Set Driver status back to AVAILABLE]
        AN --> AO[Log Trip Completion & Resource Release to Spatie ActivityLogs]
        AO --> AP[End: Trip Finalized & Fleet Restored]
    end

    style A fill:#4F46E5,stroke:#312E81,stroke-width:2px,color:#fff
    style AP fill:#0D9488,stroke:#115E59,stroke-width:2px,color:#fff
    style Q fill:#EF4444,stroke:#7F1D1D,stroke-width:2px,color:#fff
    style AC fill:#EF4444,stroke:#7F1D1D,stroke-width:2px,color:#fff
```
