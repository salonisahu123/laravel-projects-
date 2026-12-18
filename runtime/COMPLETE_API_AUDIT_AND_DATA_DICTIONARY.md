# 📘 SOMYA HRMS / RUNTIME HRMS — Complete Master API Audit & Data Dictionary

**Document Name:** Master API Audit & Table Mapping Reference Guide  
**Application:** Somya HRMS / Runtime HRMS  
**Base URL (Local):** `http://hrms.test/api`  
**Base URL (Production):** `https://somya.acttconnect.com/api`  
**Architecture:** Standardized on Universal `user_id` (`users.id`)  
**Target Audience:** Mobile Developers (Flutter/iOS/Android), Backend Integrators, QA Engineers, Database Administrators  

---

## 🧭 Universal Standard (Golden Rule for Developers)

> [!IMPORTANT]
> **RULE #1:** Frontend and Mobile developers must always pass **`user_id` (`users.id`)**.  
> The backend automatically maps and translates `user_id` to `employees.id` internally for tables that require it.

### Database Table ID Storage Reference:
* **Tables storing `users.id` in `employee_id`:**
  * `attendance_dailies.employee_id`
  * `attendance_daily_details.employee_id`
  * `missing_punch_requests.employee_id`
  * `attendance_relaxations.employee_id`
  * `shift_change_requests.employee_id`
  * `app_notifications.user_id`
* **Tables storing `employees.id` in `employee_id`:**
  * `leave_requests.employee_id`
  * `employee_documents.employee_id`
  * `tickets.creator_id`
  * `wall_posts.employee_id`
  * `wall_comments.employee_id`
  * `wall_likes.employee_id`

---

# 📑 Table of Contents
1. [Authentication & Session Module](#1-authentication--session-module)
2. [Employee Profile, Face & Settings Module](#2-employee-profile-face--settings-module)
3. [Attendance & Punching Module](#3-attendance--punching-module)
4. [Leave Management & Holiday Policies](#4-leave-management--holiday-policies)
5. [Missing Punch & Attendance Relaxation Module](#5-missing-punch--attendance-relaxation-module)
6. [Shift Change Request Module](#6-shift-change-request-module)
7. [Employee Documents & KYC Module](#7-employee-documents--kyc-module)
8. [Dashboard & Manager Approvals Module](#8-dashboard--manager-approvals-module)
9. [Helpdesk & Ticketing Module](#9-helpdesk--ticketing-module)
10. [Company Wall & Social Feed Module](#10-company-wall--social-feed-module)
11. [Notifications & Alerts Module](#11-notifications--alerts-module)
12. [Hardware Biometric Protocol (ZKTeco / eSSL ADMS)](#12-hardware-biometric-protocol-zkteco--essl-adms)
13. [Complete Database Mapping Summary Matrix](#13-complete-database-mapping-summary-matrix)

---

## 1. Authentication & Session Module

### 1.1 Employee Login
* **Method & URI:** `POST /api/employee/login`
* **Controller:** [EmployeeApiController@login](file:///c:/laragon/www/runtime/app/Http/Controllers/Api/EmployeeApiController.php#L218)
* **Headers:** `Content-Type: application/json`, `Accept: application/json`

#### Expected Request
| Field | Type | Required | Source Database Table & Column | Description |
| :--- | :--- | :--- | :--- | :--- |
| `business_code` | `string` | **Yes** | `businesses.business_code` / `businesses.id` | Organization identification code |
| `employee_code` | `string` | **Yes** | `employees.employee_code` / `employees.email` | Employee Code or Registered Email |
| `otp` | `string` | **Yes** | `employees.otp` | 4/6-digit verification OTP |
| `fcm_token` | `string` | No | `users.fcm_token` | Firebase Cloud Messaging device push token |

#### Database Impact
1. `businesses`: Queries `WHERE business_code = ? OR id = ?`.
2. `employees`: Queries `WHERE business_id = ? AND (employee_code = ? OR email = ?)`.
3. `users`: Resolves linked account via `employees.user_id`. Creates an isolated user if none exists.
4. `activities`: Inserts row with `title = 'Employee Login'`, `ip`, `user_id`.
5. `personal_access_tokens`: Deletes old `app_token` and creates a fresh Sanctum token.

#### Expected Success Response (`200 OK`)
```json
{
  "status": true,
  "message": "Login successful",
  "token": "12|vK9dE8Z7bN3xY4...",
  "user_id": 1762,
  "universal_user_id": 1762,
  "face_registered": 1,
  "employee": {
    "id": 2,
    "user_id": 1762,
    "business_id": 1,
    "employee_code": "1563",
    "first_name": "SHUBHAM",
    "last_name": "CHOUDHARY",
    "email": "shubham1563@somyavehicles.com",
    "phone": "9876543210"
  },
  "user": {
    "id": 1762,
    "name": "SHUBHAM CHOUDHARY",
    "email": "shubham1563@somyavehicles.com",
    "active_business_id": 1
  }
}
```

#### Expected Error Response (`401 Unauthorized` / `422 Unprocessable`)
```json
{
  "status": false,
  "message": "Invalid OTP"
}
```

---

### 1.2 Employee Logout
* **Method & URI:** `POST /api/employee/logout`
* **Controller:** [EmployeeApiController@logout](file:///c:/laragon/www/runtime/app/Http/Controllers/Api/EmployeeApiController.php#L361)
* **Headers:** `Authorization: Bearer <token>`, `Accept: application/json`

#### Expected Request
| Field | Type | Required | Source Table & Column |
| :--- | :--- | :--- | :--- |
| `user_id` | `integer` | **Yes** | `users.id` |

#### Database Impact
* `personal_access_tokens`: Deletes tokens matching `user_id`.
* `activities`: Logs `'Employee Logout'` event.

#### Expected Success Response (`200 OK`)
```json
{
  "status": true,
  "message": "Logged out successfully"
}
```

---

### 1.3 Change Password
* **Method & URI:** `POST /api/employee/change-password`
* **Controller:** [EmployeeApiController@changePassword](file:///c:/laragon/www/runtime/app/Http/Controllers/Api/EmployeeApiController.php#L403)

#### Expected Request
| Field | Type | Required | Source Table & Column |
| :--- | :--- | :--- | :--- |
| `user_id` | `integer` | **Yes** | `users.id` |
| `old_password` | `string` | **Yes** | Verified against `users.password` (Hash check) |
| `new_password` | `string` | **Yes** (min: 6) | Updated in `users.password` as Bcrypt hash |

#### Expected Response (`200 OK`)
```json
{
  "status": true,
  "message": "Password updated successfully"
}
```

---

## 2. Employee Profile, Face & Settings Module

### 2.1 Fetch Employee Profile
* **Method & URI:** `GET /api/profile/{user_id}` or `GET /api/employee/profile/{user_id}`
* **Controller:** [EmployeeApiController@profile](file:///c:/laragon/www/runtime/app/Http/Controllers/Api/EmployeeApiController.php#L75)

#### Database Impact
* Reads: `users`, `employees`, `businesses`, `employee_profiles`.

#### Expected Success Response (`200 OK`)
```json
{
  "status": true,
  "message": "Profile fetched successfully",
  "face_registered": 1,
  "assigned_latitude": 22.7196,
  "assigned_longitude": 75.8577,
  "geofence_radius": 200,
  "data": {
    "user_id": 1762,
    "employee_table_id": 2,
    "employee_code": "1563",
    "name": "SHUBHAM CHOUDHARY",
    "first_name": "SHUBHAM",
    "last_name": "CHOUDHARY",
    "email": "shubham1563@somyavehicles.com",
    "phone": "9876543210",
    "designation": "Sales Executive",
    "department": "Sales",
    "business_name": "Somya Vehicles Pvt Ltd",
    "joining_date": "2024-01-15",
    "avatar_url": "http://hrms.test/storage/avatars/1762.jpg"
  }
}
```

---

### 2.2 Register Face (Enrollment)
* **Method & URI:** `POST /api/employee/register-face`
* **Controller:** [EmployeeApiController@registerFace](file:///c:/laragon/www/runtime/app/Http/Controllers/Api/EmployeeApiController.php#L641)

#### Expected Request
| Field | Type | Required | Target Database Table & Column |
| :--- | :--- | :--- | :--- |
| `user_id` | `integer` | **Yes** | `employees.user_id` |
| `face_image` | `string` | **Yes** | `employees.face_image` (Base64 data) |

#### Database Impact
* `employees`: Sets `face_image = $base64`, `face_registered = 1`, `is_face_verified = 0`.
* Clears Redis cache `employee_profile_{user_id}`.

#### Expected Success Response (`200 OK`)
```json
{
  "status": true,
  "message": "Face registered successfully. Pending Admin verification.",
  "data": {
    "face_registered": 1,
    "is_face_verified": 0
  }
}
```

---

### 2.3 Verify Face (Comparison Before Punch)
* **Method & URI:** `POST /api/employee/verify-face`
* **Controller:** [EmployeeApiController@verifyFace](file:///c:/laragon/www/runtime/app/Http/Controllers/Api/EmployeeApiController.php#L711)

#### Expected Request
| Field | Type | Required | Target Database Table & Column |
| :--- | :--- | :--- | :--- |
| `user_id` | `integer` | **Yes** | Fetches stored `employees.face_image` |
| `business_id` | `integer` | **Yes** | `businesses.id` |
| `face_image` | `string` | **Yes** | Live camera captured Base64 string |

#### Expected Success Response (`200 OK`)
```json
{
  "status": true,
  "confidence": 94.2,
  "message": "Face matched successfully"
}
```

---

### 2.4 App Preferences & Settings
* **Method & URI:** `GET /api/employee/app-settings/{user_id?}` and `POST /api/employee/app-settings`
* **Controller:** [EmployeeApiController@getAppSettings](file:///c:/laragon/www/runtime/app/Http/Controllers/Api/EmployeeApiController.php#L801)

#### Expected Request (`POST`)
| Field | Type | Required | Target Database Table & Column |
| :--- | :--- | :--- | :--- |
| `user_id` | `integer` | **Yes** | `employees.user_id` |
| `settings` | `object` | **Yes** | Saved as JSON in `employees.app_settings` |

#### Expected Response (`200 OK`)
```json
{
  "status": true,
  "message": "Settings updated successfully",
  "data": {
    "push_notifications": true,
    "email_notifications": true,
    "biometric_login": true,
    "dark_mode": false,
    "language": "English"
  }
}
```

---

## 3. Attendance & Punching Module

### 3.1 Punch In
* **Method & URI:** `POST /api/punch-in`
* **Controller:** [DailyAttendanceApiController@punchIn](file:///c:/laragon/www/runtime/app/Http/Controllers/Api/DailyAttendanceApiController.php#L504)

#### Expected Request
| Field | Type | Required | Target Database Table & Column |
| :--- | :--- | :--- | :--- |
| `user_id` | `integer` | **Yes** | `attendance_dailies.employee_id` & `attendance_daily_details.employee_id` |
| `business_id` | `integer` | Optional | `attendance_dailies.business_id` (Auto-resolved) |
| `punch_in_latitude` | `numeric` | Optional | `attendance_daily_details.punch_in_latitude` |
| `punch_in_longitude` | `numeric` | Optional | `attendance_daily_details.punch_in_longitude` |
| `punch_in_location` | `string` | Optional | `attendance_daily_details.punch_in_location` |
| `device_id` | `string` | Optional | Matched with `employees.device_id` (Hardware lock) |
| `device_name` | `string` | Optional | `attendance_daily_details.device_name` |
| `is_mock_location` | `boolean` | Optional | **If true -> Rejects with 403 Fake GPS** |
| `punch_in_type` | `string` | Optional | `attendance_daily_details.punch_in_type` (`office` / `remote` / `qr` / `face`) |

#### Database Impact
1. `employees`: Checks device lock and geofence circle.
2. `attendance_dailies`: Creates or finds today's parent record with `status = 'present'`.
3. `attendance_daily_details`: Inserts punch-in interval with `status_daily = 'punched_in'`.

#### Expected Success Response (`200 OK`)
```json
{
  "status": true,
  "message": "Punch in successful.",
  "data": {
    "id": 481,
    "attendance_daily_id": 120,
    "employee_id": 1762,
    "punch_in_time": "2026-10-30 09:30:15",
    "punch_in_location": "Bhawarkua, Indore",
    "punch_in_latitude": 22.6923,
    "punch_in_longitude": 75.8672,
    "status_daily": "punched_in"
  }
}
```

---

### 3.2 Punch Out
* **Method & URI:** `POST /api/punch-out`
* **Controller:** [DailyAttendanceApiController@punchOut](file:///c:/laragon/www/runtime/app/Http/Controllers/Api/DailyAttendanceApiController.php#L620)

#### Expected Request
| Field | Type | Required | Target Database Table & Column |
| :--- | :--- | :--- | :--- |
| `user_id` | `integer` | **Yes** | `attendance_daily_details.employee_id` |
| `punch_out_latitude` | `numeric` | Optional | `attendance_daily_details.punch_out_latitude` |
| `punch_out_longitude` | `numeric` | Optional | `attendance_daily_details.punch_out_longitude` |
| `punch_out_location` | `string` | Optional | `attendance_daily_details.punch_out_location` |
| `device_id` | `string` | Optional | Matched with `employees.device_id` |
| `is_mock_location` | `boolean` | Optional | Must be `false` |

#### Database Impact
1. `attendance_daily_details`: Updates open punch (`punch_out_time IS NULL`), sets `status_daily = 'punched_out'`, calculates working minutes.
2. `attendance_dailies`: Increments `total_working_time` by elapsed minutes.

#### Expected Success Response (`200 OK`)
```json
{
  "status": true,
  "message": "Punch out successful.",
  "data": {
    "id": 481,
    "punch_in_time": "2026-10-30 09:30:15",
    "punch_out_time": "2026-10-30 18:35:40",
    "total_working_time": 545,
    "status_daily": "punched_out"
  }
}
```

---

### 3.3 Today's Attendance Details
* **Method & URI:** `GET /api/today-attendance/{user_id?}`
* **Controller:** [DailyAttendanceApiController@todayAttendance](file:///c:/laragon/www/runtime/app/Http/Controllers/Api/DailyAttendanceApiController.php#L45)

#### Database Impact
* Reads: `attendance_dailies` + `attendance_daily_details` where `employee_id = $user_id` AND `attendance_date = CURDATE()`.

#### Expected Success Response (`200 OK`)
```json
{
  "status": true,
  "data": {
    "id": 120,
    "employee_id": 1762,
    "attendance_date": "2026-10-30",
    "status": "present",
    "total_working_time": 545,
    "details": [
      {
        "id": 481,
        "punch_in_time": "2026-10-30 09:30:15",
        "punch_out_time": "2026-10-30 18:35:40",
        "punch_in_location": "Indore Office",
        "status_daily": "punched_out"
      }
    ]
  }
}
```

---

### 3.4 Monthly Attendance Grid & Metrics
* **Method & URI:** `GET /api/employee/monthly-attendance`
* **Controller:** [DailyAttendanceApiController@monthlyAttendance](file:///c:/laragon/www/runtime/app/Http/Controllers/Api/DailyAttendanceApiController.php#L140)

#### Expected Request (Query Parameters)
| Parameter | Type | Required | Target Source Table / Filter |
| :--- | :--- | :--- | :--- |
| `user_id` | `integer` | **Yes** | `attendance_dailies.employee_id` |
| `month_year` | `string` | Optional | e.g. `2026-10` or `OCT-2026` |
| `month` | `integer` | Optional | `1` to `12` |
| `year` | `integer` | Optional | e.g. `2026` |
| `business_id` | `integer` | Optional | `businesses.id` |

#### Database Impact
* Reads `attendance_dailies`, `holidays`, `leave_requests`, and `shifts`.

#### Expected Success Response (`200 OK`)
```json
{
  "status": true,
  "summary": {
    "total_days": 31,
    "present_days": 22,
    "absent_days": 2,
    "half_days": 1,
    "leaves_taken": 1,
    "holidays": 1,
    "week_offs": 4
  },
  "data": [
    {
      "date": "2026-10-01",
      "day": "Thursday",
      "status": "Present",
      "time_in": "09:32 AM",
      "time_out": "06:30 PM",
      "total_hours": "8 hrs 58 mins",
      "is_late": false
    },
    {
      "date": "2026-10-02",
      "day": "Friday",
      "status": "Holiday",
      "holiday_name": "Gandhi Jayanti"
    }
  ]
}
```

---

## 4. Leave Management & Holiday Policies

### 4.1 Leave Types & Balances
* **Method & URI:** `GET /api/leave-types/{business_id}?user_id={user_id}`
* **Controller:** [LeaveApiController@leaveTypes](file:///c:/laragon/www/runtime/app/Http/Controllers/Api/LeaveApiController.php#L15)

#### Database Impact
* Reads: `leave_types` (`WHERE business_id = ? AND status = 'active'`).
* Reads: `leave_balances` (`WHERE employee_id = $user_id OR employee_id = $employee_id`).

#### Expected Success Response (`200 OK`)
```json
{
  "status": true,
  "data": [
    {
      "id": 1,
      "name": "Casual Leave (CL)",
      "available_balance": 7
    },
    {
      "id": 2,
      "name": "Sick Leave (SL)",
      "available_balance": 5
    },
    {
      "id": 3,
      "name": "Paid Leave (PL)",
      "available_balance": 12
    }
  ]
}
```

---

### 4.2 Submit Leave Request
* **Method & URI:** `POST /api/leave/request`
* **Controller:** [RequestApiController@requestLeave](file:///c:/laragon/www/runtime/app/Http/Controllers/Api/RequestApiController.php#L135)

#### Expected Request (`multipart/form-data`)
| Field | Type | Required | Target Database Table & Column |
| :--- | :--- | :--- | :--- |
| `business_id` | `integer` | **Yes** | `leave_requests.business_id` |
| `user_id` | `integer` | **Yes** | Auto-translated to `employees.id` for `leave_requests.employee_id` |
| `leave_type_id` | `integer` | **Yes** | `leave_requests.leave_type_id` (`leave_types.id`) |
| `start_date` / `from_date` | `date` | **Yes** | `leave_requests.from_date` (`YYYY-MM-DD`) |
| `end_date` / `to_date` | `date` | **Yes** | `leave_requests.to_date` (`YYYY-MM-DD`) |
| `reason` | `string` | **Yes** | `leave_requests.reason` |
| `attachment` | `file` | Optional | Stored to `public/storage/leave_attachments/`, path saved in `leave_requests.attachment` |

#### Database Impact
* `leave_requests`: Inserts request row with `status = 'Pending'`.

#### Expected Success Response (`200 OK`)
```json
{
  "status": true,
  "message": "Leave request submitted successfully.",
  "data": {
    "id": 89,
    "employee_id": 2,
    "leave_type_id": 1,
    "from_date": "2026-11-02",
    "to_date": "2026-11-04",
    "total_days": 3,
    "reason": "Family function",
    "status": "Pending",
    "attachment": "leave_attachments/xyz123.pdf"
  }
}
```

---

### 4.3 Employee Leave History
* **Method & URI:** `GET /api/leave/employee/{user_id?}`
* **Controller:** [LeaveApiController@employeeLeaves](file:///c:/laragon/www/runtime/app/Http/Controllers/Api/LeaveApiController.php#L43)

#### Expected Success Response (`200 OK`)
```json
{
  "status": true,
  "data": [
    {
      "id": 89,
      "status": "Pending",
      "applied_on": "2026-10-30",
      "leave_type": "Casual Leave (CL)",
      "days_count": 3,
      "from_date": "2026-11-02",
      "to_date": "2026-11-04",
      "reason": "Family function"
    }
  ]
}
```

---

### 4.4 Holiday Calendar
* **Method & URI:** `GET /api/holidays/{business_id}`
* **Controller:** [HolidayApiController@index](file:///c:/laragon/www/runtime/app/Http/Controllers/Api/HolidayApiController.php)

#### Database Impact
* Reads: `holidays` (`WHERE business_id = ?`).

#### Expected Success Response (`200 OK`)
```json
{
  "status": true,
  "data": [
    {
      "id": 10,
      "name": "Diwali",
      "date": "2026-11-08",
      "day": "Sunday",
      "description": "Festival of Lights"
    }
  ]
}
```

---

## 5. Missing Punch & Attendance Relaxation Module

### 5.1 Submit Missing Punch Request
* **Method & URI:** `POST /api/missing-punch-request`
* **Controller:** [RequestApiController@storeMissingPunch](file:///c:/laragon/www/runtime/app/Http/Controllers/Api/RequestApiController.php#L15)

#### Expected Request
| Field | Type | Required | Target Database Table & Column |
| :--- | :--- | :--- | :--- |
| `business_id` | `integer` | **Yes** | `missing_punch_requests.business_id` |
| `user_id` | `integer` | **Yes** | `missing_punch_requests.employee_id` (Stores `users.id`) |
| `attendance_date` | `date` | **Yes** | `missing_punch_requests.attendance_date` |
| `request_type` | `string` | Optional | `missing_punch_requests.request_type` (`punch_in`, `punch_out`, `both`) |
| `punch_time` | `string` | Optional | e.g. `09:30:00` |
| `reason` | `string` | **Yes** | `missing_punch_requests.reason` |

#### Expected Success Response (`200 OK`)
```json
{
  "status": true,
  "message": "Missing punch request submitted successfully.",
  "data": {
    "id": 42,
    "employee_id": 1762,
    "attendance_date": "2026-10-29",
    "request_type": "punch_in",
    "requested_punch_in": "2026-10-29 09:30:00",
    "reason": "Biometric machine down",
    "status": "Pending"
  }
}
```

---

### 5.2 Attendance Relaxation Request
* **Method & URI:** `POST /api/attendance-relaxation/request`
* **Controller:** [AttendanceRelaxationApiController@store](file:///c:/laragon/www/runtime/app/Http/Controllers/Api/AttendanceRelaxationApiController.php#L11)

#### Expected Request
| Field | Type | Required | Target Database Table & Column |
| :--- | :--- | :--- | :--- |
| `business_id` | `integer` | **Yes** | `attendance_relaxations.business_id` |
| `user_id` | `integer` | **Yes** | `attendance_relaxations.employee_id` (`users.id`) |
| `attendance_date` | `date` | **Yes** | `attendance_relaxations.attendance_date` |
| `relaxation_minutes` | `integer` | **Yes** | `attendance_relaxations.relaxation_minutes` |
| `reason` | `string` | **Yes** | `attendance_relaxations.reason` |

#### Expected Response (`200 OK`)
```json
{
  "status": true,
  "message": "Relaxation request submitted.",
  "data": {
    "id": 15,
    "employee_id": 1762,
    "attendance_date": "2026-10-30",
    "relaxation_minutes": 30,
    "reason": "Traffic congestion",
    "status": "pending"
  }
}
```

---

## 6. Shift Change Request Module

### 6.1 Submit Shift Change Request
* **Method & URI:** `POST /api/shift-change-request`
* **Controller:** [ShiftChangeRequestApiController@store](file:///c:/laragon/www/runtime/app/Http/Controllers/Api/ShiftChangeRequestApiController.php#L12)

#### Expected Request
| Field | Type | Required | Target Database Table & Column |
| :--- | :--- | :--- | :--- |
| `business_id` | `integer` | **Yes** | `shift_change_requests.business_id` |
| `user_id` | `integer` | **Yes** | `shift_change_requests.employee_id` (`users.id`) |
| `requested_shift_id` | `integer` | **Yes** | `shift_change_requests.requested_shift_id` (`shifts.id`) |
| `effective_from` | `date` | **Yes** | `shift_change_requests.effective_from` |
| `reason` | `string` | Optional | `shift_change_requests.reason` |

#### Database Impact
1. `employee_shift_histories`: Identifies current shift for `current_shift_id`.
2. `shift_change_requests`: Inserts request row with `status = 'pending'`.

#### Expected Response (`200 OK`)
```json
{
  "status": true,
  "message": "Shift change request submitted successfully.",
  "data": {
    "id": 19,
    "employee_id": 1762,
    "current_shift_id": 1,
    "requested_shift_id": 3,
    "effective_from": "2026-11-01",
    "status": "pending"
  }
}
```

---

## 7. Employee Documents & KYC Module

### 7.1 Upload Employee Document
* **Method & URI:** `POST /api/employee-documents/upload`
* **Controller:** [EmployeeDocumentApiController@upload](file:///c:/laragon/www/runtime/app/Http/Controllers/Api/EmployeeDocumentApiController.php#L47)

#### Expected Request (`multipart/form-data`)
| Field | Type | Required | Target Database Table & Column |
| :--- | :--- | :--- | :--- |
| `user_id` | `integer` | **Yes** | Auto-translated to `employee_documents.employee_id` (`employees.id`) |
| `document_type_id` | `integer` | **Yes** | `employee_documents.document_type_id` (`document_types.id`) |
| `document_type` | `string` | Optional | `employee_documents.document_name` |
| `file` | `file` | **Yes** (max: 10MB) | Saved to `public/assets/employee_documents/`, stored in `employee_documents.document_file` |
| `description` | `string` | Optional | `employee_documents.description` |

#### Expected Response (`200 OK`)
```json
{
  "status": true,
  "message": "Document uploaded successfully",
  "data": {
    "id": 55,
    "document_type_id": 2,
    "document_type": "PAN Card",
    "file_url": "http://hrms.test/assets/employee_documents/1698765432_pan.pdf",
    "verification_status": "Pending"
  }
}
```

---

## 8. Dashboard & Manager Approvals Module

### 8.1 Employee Dashboard Summary
* **Method & URI:** `GET /api/employee/dashboard-summary?user_id={user_id}`
* **Controller:** [EmployeeApiController@dashboardSummary](file:///c:/laragon/www/runtime/app/Http/Controllers/Api/EmployeeApiController.php#L447)

#### Database Impact
* `attendance_dailies` + `details`: Computes today's presence and punch state.
* `leave_requests`, `missing_punch_requests`, `attendance_relaxations`: Aggregates pending counter.
* `alerts`: Counts pending unread items.

#### Expected Response (`200 OK`)
```json
{
  "status": true,
  "today_status": "Punched In",
  "pending_requests_count": 2,
  "pending_approvals_count": 0,
  "unread_notifications_count": 3,
  "attendance": {
    "id": 120,
    "attendance_date": "2026-10-30",
    "status": "present",
    "total_working_time": 210
  }
}
```

---

### 8.2 Manager Approvals Bucket
* **Method & URI:** `GET /api/manager/approvals?user_id={user_id}&category=all`
* **Controller:** [EmployeeApiController@managerApprovals](file:///c:/laragon/www/runtime/app/Http/Controllers/Api/EmployeeApiController.php#L901)

#### Expected Request (Query Parameters)
| Parameter | Type | Required | Values / Description |
| :--- | :--- | :--- | :--- |
| `user_id` | `integer` | **Yes** | Manager's `users.id` |
| `business_id` | `integer` | Optional | `businesses.id` |
| `category` | `string` | Optional | `all`, `leave`, `missed_punch`, `shift_change` |

#### Database Impact
* Aggregates `leave_requests` (Pending), `missing_punch_requests` (Pending), and `shift_change_requests` (Pending).

#### Expected Response (`200 OK`)
```json
{
  "status": true,
  "message": "Manager approvals fetched successfully",
  "data": [
    {
      "id": 89,
      "category": "leave",
      "title": "Leave Request",
      "employee_name": "RAHUL SHARMA",
      "employee_code": "1402",
      "leave_type": "Sick Leave",
      "from_date": "2026-11-01",
      "to_date": "2026-11-02",
      "total_days": 2,
      "reason": "Viral Fever",
      "status": "Pending",
      "created_at": "2026-10-30 10:15:00"
    },
    {
      "id": 42,
      "category": "missed_punch",
      "title": "Missing Punch Request",
      "employee_name": "PRIYA VERMA",
      "employee_code": "1490",
      "attendance_date": "2026-10-29",
      "requested_punch_in": "2026-10-29 09:30:00",
      "status": "Pending",
      "created_at": "2026-10-30 08:30:00"
    }
  ]
}
```

---

## 9. Helpdesk & Ticketing Module

### 9.1 Create Ticket
* **Method & URI:** `POST /api/employee/tickets/create`
* **Controller:** [TicketApiController@store](file:///c:/laragon/www/runtime/app/Http/Controllers/Api/TicketApiController.php#L72)

#### Expected Request (`multipart/form-data`)
| Field | Type | Required | Target Database Table & Column |
| :--- | :--- | :--- | :--- |
| `user_id` | `integer` | **Yes** | Auto-translated to `employees.id` for `tickets.creator_id` |
| `department_id` / `category_id` | `integer` | **Yes** | `tickets.department_id` (`departments.id`) |
| `subject` | `string` | **Yes** | `tickets.subject` |
| `description` | `string` | **Yes** | `tickets.description` |
| `priority` | `string` | **Yes** | `tickets.priority` (`Low`, `Medium`, `High`, `Urgent`) |
| `attachments` | `file` | Optional | Saved in `ticket_messages.attachment_url` |

#### Database Impact
1. `tickets`: Inserts master ticket record (`status = 'Open'`).
2. `ticket_messages`: Creates initial message/attachment.
3. `ticket_histories`: Logs `'Created'` action.

#### Expected Response (`200 OK`)
```json
{
  "status": true,
  "message": "Ticket created successfully",
  "data": {
    "id": 14,
    "creator_id": 2,
    "department_id": 3,
    "subject": "Salary slip disparity",
    "description": "Overtime hours not reflected",
    "priority": "High",
    "status": "Open",
    "created_at": "2026-10-30 11:30:00"
  }
}
```

---

### 9.2 Reply to Ticket
* **Method & URI:** `POST /api/employee/tickets/{id}/reply`
* **Controller:** [TicketApiController@reply](file:///c:/laragon/www/runtime/app/Http/Controllers/Api/TicketApiController.php)

#### Expected Request
| Field | Type | Required | Target Database Table & Column |
| :--- | :--- | :--- | :--- |
| `user_id` | `integer` | **Yes** | `ticket_messages.sender_id` (`employees.id`) |
| `message` | `string` | **Yes** | `ticket_messages.message` |
| `attachment` | `file` | Optional | `ticket_messages.attachment_url` |

#### Expected Response (`200 OK`)
```json
{
  "status": true,
  "message": "Reply sent successfully",
  "data": {
    "ticket_id": 14,
    "message": "We are verifying this with accounts.",
    "sender_name": "Admin"
  }
}
```

---

## 10. Company Wall & Social Feed Module

### 10.1 Wall Feed
* **Method & URI:** `GET /api/employee/wall/feed?user_id={user_id}`
* **Controller:** [WallController@feed](file:///c:/laragon/www/runtime/app/Http/Controllers/Api/WallController.php#L15)

#### Database Impact
* Reads: `wall_posts`, `wall_comments`, `wall_likes`. Filters for active validity dates.

#### Expected Response (`200 OK`)
```json
{
  "status": true,
  "message": "Wall feed fetched successfully",
  "data": [
    {
      "post_id": 101,
      "author_name": "HR Department",
      "author_avatar": "http://hrms.test/storage/avatars/hr.jpg",
      "content": "Wishing a very Happy Birthday to Shubham Choudhary! 🎉",
      "image_url": "http://hrms.test/storage/wall/birthday_banner.jpg",
      "likes_count": 14,
      "comments_count": 6,
      "created_at": "2026-10-30 08:00:00"
    }
  ]
}
```

---

### 10.2 Like / Unlike Wall Post
* **Method & URI:** `POST /api/employee/wall/{post_id}/like`
* **Controller:** [WallController@toggleLike](file:///c:/laragon/www/runtime/app/Http/Controllers/Api/WallController.php)

#### Expected Request
| Field | Type | Required | Target Table & Column |
| :--- | :--- | :--- | :--- |
| `user_id` | `integer` | **Yes** | `wall_likes.employee_id` (`employees.id`) |

#### Expected Response (`200 OK`)
```json
{
  "status": true,
  "message": "Post liked successfully",
  "liked": true,
  "likes_count": 15
}
```

---

## 11. Notifications & Alerts Module

### 11.1 App Notifications
* **Method & URI:** `GET /api/employee/notifications/{user_id?}`
* **Controller:** [NotificationApiController@index](file:///c:/laragon/www/runtime/app/Http/Controllers/Api/NotificationApiController.php#L12)

#### Database Impact
* Reads: `app_notifications` (`WHERE user_id = ?`).

#### Expected Response (`200 OK`)
```json
{
  "status": true,
  "message": "Notifications fetched successfully",
  "data": [
    {
      "id": 81,
      "title": "Leave Approved",
      "message": "Your Sick Leave for 2026-11-01 has been approved.",
      "type": "leave",
      "is_read": false,
      "created_at": "2026-10-30 11:20:00",
      "time_ago": "10 minutes ago"
    }
  ]
}
```

---

### 11.2 Mark Notification as Read
* **Method & URI:** `POST /api/employee/notifications/read`
* **Controller:** [NotificationApiController@markAsRead](file:///c:/laragon/www/runtime/app/Http/Controllers/Api/NotificationApiController.php#L47)

#### Expected Request
| Field | Type | Required | Target Database Table & Column |
| :--- | :--- | :--- | :--- |
| `notification_id` | `integer` | **Yes** | Updates `app_notifications.is_read = 1` |

#### Expected Response (`200 OK`)
```json
{
  "status": true,
  "message": "Notification marked as read"
}
```

---

## 12. Hardware Biometric Protocol (ZKTeco / eSSL ADMS)

### 12.1 Device Handshake & Data Push
* **Endpoints:** `GET /cdata` & `POST /cdata` (Aliases: `/iclock/cdata`, `/api/iclock/cdata`)
* **Controller:** [IclockController](file:///c:/laragon/www/runtime/app/Http/Controllers/Api/IclockController.php)
* **Protocol:** ZKTeco ADMS Firmware Protocol (Plain Text Response).

#### 1. Hardware Initialization:
* **Request:** `GET /iclock/cdata?SN=BIODEV00123&pushver=2.0.1`
* **DB Check:** Checks serial in `biometric_devices.serial_number`.
* **Response:** `OK`

#### 2. Punch Data Push:
* **Request:** `POST /iclock/cdata?SN=BIODEV00123&table=ATTLOG`
* **Payload:** Tab-separated raw machine records:
  ```text
  1563	2026-10-30 09:28:14	0	1	0	0
  ```
* **Database Impact:**
  * Translates `1563` (`employees.employee_code` or `employee_profiles.biometric_code`).
  * Writes to `attendance_dailies` and `attendance_daily_details`.
* **Response:** `OK: 1`

---

## 13. Complete Database Mapping Summary Matrix

| API Parameter Name | Data Type | Received Value | Database Target Table & Column | Resolution / Auto-Mapping Rule |
| :--- | :--- | :--- | :--- | :--- |
| **`user_id`** | Integer | `1762` | `users.id` | **Universal Standard Identifier.** Mobile app passes this for all calls. |
| **`business_id`** | Integer | `1` | `businesses.id` | Auto-resolved from `employees.business_id` if omitted by client. |
| **`employee_code`** | String | `"1563"` | `employees.employee_code` | Used for login and biometric hardware mapping. |
| **`attendance_date`** | Date | `"2026-10-30"` | `attendance_dailies.attendance_date` | Date format strictly `YYYY-MM-DD`. |
| **`device_id`** | UUID | `"a4f2-98c..."` | `employees.device_id` | Single-device hardware lock; prevents cross-device punching. |
| **`is_mock_location`**| Boolean | `false` | None (Security check) | If `true`, returns `403 Forbidden` ("Fake GPS detected"). |
| **`face_image`** | Longtext | Base64 String | `employees.face_image` | Used for enrollment and AI face verification. |
| **`leave_type_id`** | Integer | `1` | `leave_types.id` | Foreign key referencing active leave policy. |
| **`requested_shift_id`**| Integer | `3` | `shifts.id` | Foreign key referencing requested work shift. |
