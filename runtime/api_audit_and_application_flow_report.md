# SOMYA HRMS — Complete API Audit & Application Flow Report

> **Generated on:** October 26, 2026  
> **Environment:** Production (`https://somya.acttconnect.com`)  
> **Application:** SOMYA HRMS Mobile App (Flutter / Android & iOS)  
> **State Management:** Provider Architecture (`ChangeNotifier` ViewModels)  
> **Session & Identity:** Dual-ID Architecture Standardized (`UserSession`)

---

## 1. Executive Summary & Architecture Overview

The **SOMYA HRMS** mobile application connects employees, managers, and HR administrators to enterprise workforce management tools. It handles daily biometric & remote punching, face verification, leave management, attendance tracking, shift scheduling, ticket helpdesk, employee document records, and internal communication feeds.

```mermaid
graph TD
    Splash[Splash Screen] --> AuthCheck{Session Valid < 7 Days?}
    AuthCheck -- Yes --> LoadSession[Restore UserSession & Token]
    AuthCheck -- No --> Login[Login Screen]
    Login --> AuthAPI[POST /api/employee/login]
    AuthAPI --> SaveSession[Save Token & UserSession]
    SaveSession --> Dash[Dashboard Screen]
    LoadSession --> Dash
    
    Dash --> Tab1[Dashboard Overview]
    Dash --> Tab2[Punching Hub: Biometric / Face / QR / Remote]
    Dash --> Tab3[HR Center: Records / Attendance / Policies / Assets]
    Dash --> Tab4[Work Hub: Leaves / Approvals / Shift / Tickets]
    Dash --> Tab5[Profile & Settings: Face Registration / App Config]
```

### Key Architectural Pillars
1. **Network Layer**: Centralized [`ApiClient`](file:///c:/Flutter%20Project/SOMYA_HRMS-master/lib/api/api_client.dart) handling Bearer token injection, multipart requests, unified timeout handling (10–30s), and custom `ApiException`.
2. **Identity Standard (`Dual-ID` Resolution)**:
   - **`universal_user_id` / `user_id`**: Universal User ID (`UserSession.currentUserId`, e.g., `974`), used for all user-centric endpoints (attendance, tickets, profile, dashboard).
   - **`employee.id` (`employeeTableId`)**: Employee table primary key (`UserSession.currentEmployeeTableId`, e.g., `970`), used strictly for employee table relationships.
   - Prevents cross-employee data collisions (e.g. Akash Kumar vs Shahrukh Khan).
3. **State Management**: Clean ViewModel separation via `Provider`:
   - [`AuthViewModel`](file:///c:/Flutter%20Project/SOMYA_HRMS-master/lib/viewmodels/auth_viewmodel.dart), [`PunchViewModel`](file:///c:/Flutter%20Project/SOMYA_HRMS-master/lib/viewmodels/punch_viewmodel.dart), [`DashboardViewModel`](file:///c:/Flutter%20Project/SOMYA_HRMS-master/lib/viewmodels/dashboard_viewmodel.dart), [`RequestsViewModel`](file:///c:/Flutter%20Project/SOMYA_HRMS-master/lib/viewmodels/requests_viewmodel.dart), [`NotificationViewModel`](file:///c:/Flutter%20Project/SOMYA_HRMS-master/lib/viewmodels/notification_viewmodel.dart), [`DocumentsViewModel`](file:///c:/Flutter%20Project/SOMYA_HRMS-master/lib/viewmodels/documents_viewmodel.dart).

---

## 2. Complete End-to-End Application Flow

```mermaid
sequenceDiagram
    autonumber
    actor User as Employee
    participant App as Flutter Mobile App
    participant Session as UserSession (Local Storage)
    participant Server as Laravel Backend API

    Note over User,Server: Phase 1: Authentication & Boot
    User->>App: Opens App
    App->>Session: checkLoginStatus() (Token & Saved User)
    alt Token Valid (< 7 days)
        Session-->>App: Valid User Session
    else Token Missing or Expired
        App->>User: Display Login Screen
        User->>App: Enter Business Code, Employee Code, OTP
        App->>Server: POST /api/employee/login
        Server-->>App: { token, universal_user_id, employee, user }
        App->>Session: Store Token, User ID (974), Table ID (970)
    end

    Note over User,Server: Phase 2: Dashboard & Sync
    App->>Server: GET /api/profile/{userId}
    App->>Server: GET /api/employee/dashboard-summary?user_id={userId}&business_id={bId}
    App->>Server: GET /api/employee/today-attendance?user_id={userId}
    Server-->>App: Profile, Dashboard Counts, Daily Attendance Punch Logs
    App->>User: Renders Home Dashboard (Dynamic In-Hrs, Quick Actions)

    Note over User,Server: Phase 3: Punch Operations
    User->>App: Submits Face / Biometric / Remote Punch
    App->>Server: POST /api/punch-in or /api/face-punch-in
    Server-->>App: { status: true, message: "Punched In Successfully" }
    App->>App: Dynamically update working duration live
```

---

## 3. Comprehensive API Inventory (By Feature Module)

### Module 1: Authentication & Session Management

#### 1.1 Employee Login
- **Endpoint**: `POST /api/employee/login`
- **Purpose**: Authenticates employee using company credentials and OTP, generates Bearer API token.
- **Screen**: [`LoginScreen`](file:///c:/Flutter%20Project/SOMYA_HRMS-master/lib/views/login_screen.dart)
- **Headers**:
  ```http
  Content-Type: application/json
  Accept: application/json
  ```
- **Input Payload**:
  ```json
  {
    "business_code": "BUS0007",     // string (required)
    "employee_code": "4",           // string (required)
    "otp": "630999",                // string (required)
    "fcm_token": "fcm_device_token" // string (optional/recommended)
  }
  ```
- **Expected Output (Success `200 OK`)**:
  ```json
  {
    "status": true,
    "message": "Login successful",
    "token": "4|VqR6cSEGtbZ1HxiZnAg6pToG8hsM8cK5QTfIhNsN0039a144",
    "universal_user_id": 974,
    "face_registered": 1,
    "employee": {
      "id": 970,
      "user_id": 974,
      "business_id": 7,
      "employee_code": "SOM942",
      "first_name": "Akash",
      "last_name": "Kumar",
      "phone": "9713316038",
      "joining_date": "2026-09-30T18:30:00.000000Z",
      "status": "active"
    },
    "user": {
      "id": 974,
      "name": "Akash Kumar",
      "email": "akash@gmail.com",
      "active_business_id": 7
    }
  }
  ```
- **Error Responses**:
  - `401 Unauthorized`: Invalid OTP or credentials (`{ "status": false, "message": "Invalid credentials or OTP." }`).
  - `422 Unprocessable`: Missing parameters.

#### 1.2 Server-side Logout
- **Endpoint**: `POST /api/employee/logout`
- **Purpose**: Revokes bearer token on server and clears user session.
- **Screen**: [`AppDrawer`](file:///c:/Flutter%20Project/SOMYA_HRMS-master/lib/widgets/app_drawer.dart) / [`LogoutDialog`](file:///c:/Flutter%20Project/SOMYA_HRMS-master/lib/widgets/logout_dialog.dart)
- **Headers**: `Authorization: Bearer {token}`
- **Input Payload**: None / `{}`
- **Expected Output**: `{ "status": true, "message": "Successfully logged out" }`

---

### Module 2: Dashboard & Real-Time Stats

#### 2.1 Dashboard Summary
- **Endpoint**: `GET /api/employee/dashboard-summary`
- **Purpose**: Fetches pending requests, approvals count, today's attendance summary, and shift timing for the dashboard cards.
- **Screen**: [`DashboardScreen`](file:///c:/Flutter%20Project/SOMYA_HRMS-master/lib/views/dashboard_screen.dart)
- **Headers**: `Authorization: Bearer {token}`
- **Query Parameters**:
  - `user_id`: `974` (integer, required)
  - `business_id`: `7` (integer, required)
- **Expected Output (Success `200 OK`)**:
  ```json
  {
    "status": true,
    "data": {
      "counts": {
        "requests": 2,
        "approvals": 0
      },
      "attendance": {
        "id": 14018,
        "attendance_date": "2026-10-26",
        "status": "Present",
        "total_working_time": 480,
        "is_late": false,
        "late_minutes": 0,
        "details": [
          {
            "punch_time": "2026-10-26 09:00:00",
            "punch_type": "in",
            "location": "Indore Office",
            "is_punch_in": true
          }
        ]
      },
      "shift": {
        "shift_name": "General Shift",
        "start_time": "09:00 AM",
        "end_time": "06:00 PM"
      }
    }
  }
  ```

#### 2.2 Mark Viewed Notification / Badges
- **Endpoint**: `POST /api/employee/mark-viewed`
- **Purpose**: Clears the unread request/approval count dot on dashboard.
- **Input Payload**: `{ "user_id": 974, "type": "requests" }` (or `"approvals"`)
- **Expected Output**: `{ "status": true, "message": "Marked as viewed" }`

---

### Module 3: Attendance, Punches & Biometrics

#### 3.1 Standard Punch In / Remote Punch
- **Endpoint**: `POST /api/punch-in`
- **Purpose**: Records employee arrival with geo-location coordinates, device name, and optional selfie/note attachment.
- **Screen**: [`PunchingScreen`](file:///c:/Flutter%20Project/SOMYA_HRMS-master/lib/views/punching/punching_screen.dart), [`RemotePunchScreen`](file:///c:/Flutter%20Project/SOMYA_HRMS-master/lib/views/punching/remote_punch_screen.dart)
- **Headers**: `Authorization: Bearer {token}`
- **Input Payload (`multipart/form-data` or JSON)**:
  ```json
  {
    "business_id": "7",
    "employee_id": "974",
    "user_id": "974",
    "emp_id": "974",
    "punch_in_location": "Bhopal Showroom",
    "punch_in_latitude": "23.259933",
    "punch_in_longitude": "77.412615",
    "device_name": "Samsung Galaxy S23",
    "device_id": "AP3A.240617.008",
    "is_mock_location": false,
    "punch_in_type": "remote",
    "attachment": "[FILE_BYTES]" // Optional image file
  }
  ```
- **Expected Output (`200 OK`)**:
  ```json
  {
    "status": true,
    "message": "Punch in successful",
    "data": {
      "punch_time": "2026-10-26 08:06:15",
      "status": "Present",
      "total_working_time": 0
    }
  }
  ```

#### 3.2 Standard Punch Out
- **Endpoint**: `POST /api/punch-out`
- **Purpose**: Records employee departure, calculating worked duration.
- **Screen**: [`PunchingScreen`](file:///c:/Flutter%20Project/SOMYA_HRMS-master/lib/views/punching/punching_screen.dart)
- **Input Payload**: Same structure as punch-in, with `punch_out_location`, `punch_out_latitude`, `punch_out_longitude`.

#### 3.3 Face Punch In / Out
- **Endpoints**: `POST /api/face-punch-in`, `POST /api/face-punch-out`
- **Purpose**: Verifies employee live face via MLKit against enrolled template before recording attendance.
- **Screen**: [`FacePunchScreen`](file:///c:/Flutter%20Project/SOMYA_HRMS-master/lib/views/hr/face_punch_screen.dart)
- **Input Payload**:
  ```json
  {
    "business_id": 7,
    "user_id": 974,
    "employee_id": 974,
    "face_image": "data:image/jpeg;base64,...",
    "latitude": "23.2599",
    "longitude": "77.4126",
    "location": "Bhopal Office",
    "device_name": "Android Device"
  }
  ```

#### 3.4 QR Code Punch
- **Endpoint**: `POST /api/qr-punch`
- **Purpose**: Scans office stationary QR code to record attendance within authorized perimeter.
- **Screen**: [`QrPunchScreen`](file:///c:/Flutter%20Project/SOMYA_HRMS-master/lib/views/punching/qr_punch_screen.dart)
- **Input Payload**:
  ```json
  {
    "business_id": 7,
    "employee_id": 974,
    "qr_code": "SOMYA_OFFICE_INDORE_GATE1",
    "latitude": "22.7196",
    "longitude": "75.8577",
    "location": "Indore Gate 1",
    "device_name": "Android Device"
  }
  ```

#### 3.5 Daily Attendance (Per-Day Detailed View)
- **Endpoint**: `GET /api/employee/daily-attendance`
- **Purpose**: Retrieves punch records, timestamps, biometric machine names, and day status for a chosen date.
- **Screen**: [`DailyAttendanceScreen`](file:///c:/Flutter%20Project/SOMYA_HRMS-master/lib/views/hr/daily_attendance_screen.dart)
- **Query Parameters**:
  - `user_id`: `974` (required)
  - `business_id`: `7` (required)
  - `date`: `2026-10-25` (required, format `YYYY-MM-DD`)
- **Expected Output (`200 OK`)**:
  ```json
  {
    "status": true,
    "data": [
      {
        "attendance_date": "2026-10-25",
        "status": "Present",
        "total_working_minutes": 728,
        "punches": [
          {
            "id": 28047,
            "punch_in_time_raw": "2026-10-25 08:06:15",
            "punch_out_time_raw": null,
            "punch_in_type": "biometric",
            "device_name": "Indore Workshop Biometric",
            "working_minutes": 0
          },
          {
            "id": 28048,
            "punch_in_time_raw": null,
            "punch_out_time_raw": "2026-10-25 20:14:48",
            "punch_out_type": "biometric",
            "device_name": "Biometric Machine (AEVL182760051)",
            "working_minutes": 728
          }
        ]
      }
    ]
  }
  ```

#### 3.6 Monthly Attendance Calendar & Breakdown
- **Endpoint**: `GET /api/employee/monthly-attendance`
- **Purpose**: Powers the calendar matrix with color indicators and monthly stats (presents, leaves, absents, biometric breakdown).
- **Screen**: [`MonthlyAttendanceScreen`](file:///c:/Flutter%20Project/SOMYA_HRMS-master/lib/views/hr/monthly_attendance_screen.dart)
- **Query Parameters**:
  - `user_id`: `974`
  - `month`: `10`
  - `year`: `2026`
- **Expected Output Structure**:
  ```json
  {
    "status": true,
    "data": {
      "summary": {
        "present": 23,
        "absent": 1,
        "half_day": 0,
        "holiday": 0,
        "week_off": 0,
        "total_leaves": 0,
        "sources_breakdown": {
          "biometric": 23,
          "face": 2,
          "qr": 0,
          "remote": 1
        }
      },
      "calendar": [
        {
          "date": "2026-10-25",
          "day": "Sunday",
          "status": "Present",
          "is_present": true,
          "total_working_minutes": 728,
          "total_working_hours_formatted": "12h 8m",
          "first_punch_in": "08:06 AM",
          "last_punch_out": "08:14 PM",
          "punches": [...]
        }
      ]
    }
  }
  ```

---

### Module 4: Employee Profile, Face & Settings

#### 4.1 Get Full Profile
- **Endpoint**: `GET /api/profile/{userId}` (Fallback: `GET /api/employee/profile/{userId}`)
- **Purpose**: Populates user identity, contact details, joined company, shift rules, and verified face badge.
- **Screen**: [`MyRecordScreen`](file:///c:/Flutter%20Project/SOMYA_HRMS-master/lib/views/hr/my_record_screen.dart), [`IdCardScreen`](file:///c:/Flutter%20Project/SOMYA_HRMS-master/lib/views/hr/id_card_screen.dart)
- **Path Parameter**: `{userId}` = `974`
- **Expected Output**:
  ```json
  {
    "status": true,
    "message": "Profile fetched successfully",
    "face_registered": 1,
    "data": {
      "user": { "id": 974, "name": "Akash Kumar", "email": "akash@gmail.com" },
      "employee": {
        "id": 970,
        "user_id": 974,
        "business_id": 7,
        "employee_code": "SOM942",
        "phone": "9713316038",
        "designation": "Executive",
        "department": "Service",
        "dob": "2002-01-09T18:30:00.000000Z",
        "joining_date": "2026-09-30T18:30:00.000000Z",
        "face_registered": 1,
        "is_face_verified": 1,
        "app_settings": "{\"push_notifications\":true,\"dark_mode\":false,\"language\":\"English\"}"
      }
    }
  }
  ```

#### 4.2 Register / Enroll Face Template
- **Endpoint**: `POST /api/employee/register-face`
- **Purpose**: Enrolls employee reference face image for camera punches.
- **Screen**: [`FaceRegistrationScreen`](file:///c:/Flutter%20Project/SOMYA_HRMS-master/lib/views/hr/face_registration_screen.dart)
- **Input Payload**:
  ```json
  {
    "employee_id": 974,
    "user_id": 974,
    "face_image": "data:image/jpeg;base64,..."
  }
  ```
- **Expected Output**: `{ "status": true, "message": "Face registered successfully" }`

#### 4.3 App Settings Sync
- **Endpoints**: `GET /api/employee/app-settings?employee_id={id}`, `POST /api/employee/app-settings`
- **Input Payload**: `{ "employee_id": 974, "settings": { "push_notifications": true, "language": "English" } }`

---

### Module 5: Work, Leaves & Workflow Requests

#### 5.1 Leave Types List
- **Endpoint**: `GET /api/employee/leave-types/{businessId}`
- **Purpose**: Loads active leave quotas (Casual, Sick, Earned Leave) for submission dropdown.
- **Screen**: [`LeaveRequestScreen`](file:///c:/Flutter%20Project/SOMYA_HRMS-master/lib/views/work/requests/leave_request_screen.dart)
- **Expected Output**:
  ```json
  {
    "status": true,
    "data": [
      { "id": 1, "name": "Casual Leave", "total_days": 12, "remaining_days": 8 },
      { "id": 2, "name": "Sick Leave", "total_days": 7, "remaining_days": 5 }
    ]
  }
  ```

#### 5.2 Submit Leave Request
- **Endpoint**: `POST /api/employee/leave/request`
- **Input Payload**:
  ```json
  {
    "business_id": 7,
    "user_id": 974,
    "employee_id": 974,
    "leave_type_id": 1,
    "from_date": "2026-11-01",
    "to_date": "2026-11-03",
    "reason": "Personal urgent work"
  }
  ```
- **Expected Output**: `{ "status": true, "message": "Leave request submitted successfully" }`

#### 5.3 Missed Punch Request
- **Endpoint**: `POST /api/employee/missing-punch/request`
- **Screen**: [`MissedPunchScreen`](file:///c:/Flutter%20Project/SOMYA_HRMS-master/lib/views/work/requests/missed_punch_screen.dart)
- **Input Payload**:
  ```json
  {
    "business_id": 7,
    "user_id": 974,
    "attendance_date": "2026-10-25",
    "request_type": "punch_out",
    "punch_time": "08:14 PM",
    "reason": "Biometric machine power outage"
  }
  ```

#### 5.4 Shift Change & Attendance Relaxation Requests
- **Shift Change**: `POST /api/employee/shift-change-request`
- **Attendance Relaxation**: `POST /api/employee/attendance-relaxation/request`

---

### Module 6: Helpdesk, Support Tickets & Feed

#### 6.1 Ticket Departments & Categories
- **Endpoints**: `GET /api/employee/tickets/departments`, `GET /api/employee/ticket-categories`
- **Screen**: [`CreateTicketScreen`](file:///c:/Flutter%20Project/SOMYA_HRMS-master/lib/views/create_ticket_screen.dart)

#### 6.2 Create Ticket
- **Endpoint**: `POST /api/employee/tickets/create`
- **Input Payload (`multipart/form-data`)**:
  - `business_id`: `7`
  - `user_id`: `974`
  - `category_id`: `3`
  - `subject`: `Salary slip download error`
  - `description`: `Unable to download September month salary slip.`
  - `priority`: `High`
  - `attachment`: `[OPTIONAL_FILE]`

#### 6.3 List Tickets & Ticket Details
- **My Raised Tickets**: `GET /api/employee/tickets/my-raised?user_id=974`
- **Ticket Thread & Chat**: `GET /api/employee/tickets/{ticketId}`
- **Post Reply**: `POST /api/employee/tickets/{ticketId}/reply`

#### 6.4 Company Wall Social Feed
- **Feed**: `GET /api/employee/wall/feed?business_id=7&user_id=974`
- **Post Announcement**: `POST /api/employee/wall/post`
- **Like Post**: `POST /api/employee/wall/{postId}/like`
- **Post Comment**: `POST /api/employee/wall/{postId}/comment`

---

## 4. Dual-ID Architecture Matrix

| Concept | Identifier | Typical Value | Purpose & Target Endpoints |
|---|---|---|---|
| **Universal User ID** | `user_id` / `UserSession.currentUserId` | **`974`** | Primary user key across the entire application: `dashboard-summary?user_id=974`, `daily-attendance?user_id=974`, `tickets`, `wall/feed`, `profile/974`. |
| **Employee Table Primary Key** | `employee.id` / `UserSession.currentEmployeeTableId` | **`970`** | Primary key in MySQL `employee` table. Used strictly when endpoint route specifies table ID (`/employee/permissions/970`). |
| **Business Scope** | `business_id` / `UserSession.currentBusinessId` | **`7`** | Tenancy filter (e.g. Mahindra Showroom Bhopal). Required for multi-tenant isolation. |

> [!IMPORTANT]
> Because Akash Kumar's `employee.id` (`970`) is identical to Shahrukh Khan's `user_id` (`970`), the backend has deployed a **Sanctum Bearer Token Safeguard** in `Employee::resolveForApi()`. Even if the client sends `employee_id=970` or omits the ID, the Bearer token disambiguates the caller to Akash Kumar (`974`), completely eliminating cross-user leaks.
> 
> For exact Flutter Dart code modifications and instructions for the Flutter developer / Flutter AI, refer to:
> [`FLUTTER_DEVELOPER_COLLISION_AND_API_MIGRATION_GUIDE.md`](file:///c:/laragon/www/runtime/FLUTTER_DEVELOPER_COLLISION_AND_API_MIGRATION_GUIDE.md)

---

## 5. Working Time Calculation (Dynamic Audit)

As fixed during today's audit:
1. **Dynamic Shift Interval**: When punch-in and punch-out are recorded, total duration is calculated dynamically:
   $$\text{Working Time} = \text{PunchOut} - \text{PunchIn}$$
   *(Example: 08:06:15 AM to 08:14:48 PM = **12h 8m**)*.
2. **Open Shift Live Counting**: If punch-out is null and day is today, duration dynamically increases:
   $$\text{Working Time} = \text{DateTime.now()} - \text{PunchIn}$$
3. **No Artificial Clamping**: The engine no longer truncates total working hours to single-punch sessions (e.g., 1h 35m).
