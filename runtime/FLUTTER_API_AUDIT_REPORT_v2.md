# 📋 Flutter API Audit Report — Runtime HRMS Backend
> **Version:** 2.0 (ID Collision Resolved)  
> **Date:** 2026-10-24  
> **Base URL:** `https://yourdomain.com/api`  
> **Auth:** No Bearer Token required unless explicitly stated  

---

## ⚠️ CRITICAL RULES — ID Handling

### Problem (Old Behavior — FIXED)
Previously, the app was making **dual parallel calls** using both `currentUserId` (from `users.id`) and `currentEmployeeTableId` (from `employees.id`), then merging responses. This caused **cross-user data leaks** (e.g., Employee A seeing Employee B's attendance).

### Solution (Current Backend)
The backend now uses a **Universal Smart Resolver** (`Employee::resolveForApi($id, $business_id)`).

**Always pass `users.id` (returned as `universal_user_id` on login) as the `employee_id` or `user_id` parameter.**

| Field | Description | Source Table |
|-------|-------------|-------------|
| `universal_user_id` | Login se milta hai — yahi use karo everywhere | `users.id` |
| `employee_table_id` | Internal backend ID — app ko is ki zaroorat nahi | `employees.id` |
| `business_id` | Company ka ID — login ke employee object se milta hai | `businesses.id` |

### Session Storage (Flutter App)
```dart
// Login ke baad ye values store karo:
UserSession.currentUserId     = response['universal_user_id'];   // users.id
UserSession.currentBusinessId = response['employee']['business_id'];
UserSession.employeeTableId   = response['employee']['id'];      // sirf zaroorat pade tab
```

---

## 🔐 AUTH MODULE

---

### `POST /api/employee/login`
**Employee login with OTP**

#### Request Body
```json
{
  "business_code": "BUS001",
  "employee_code": "EMP001",
  "otp": "1234",
  "fcm_token": "firebase_token_here"
}
```

#### Success Response `200`
```json
{
  "status": true,
  "message": "Login successful",
  "token": "1|abc123...",
  "universal_user_id": 45,
  "face_registered": 1,
  "employee": {
    "id": 12,
    "first_name": "Ali",
    "last_name": "Khan",
    "employee_code": "EMP001",
    "business_id": 3,
    "user_id": 45,
    "profile": { "...": "..." },
    "loginAccess": { "...": "..." },
    "permission": { "...": "..." }
  },
  "user": {
    "id": 45,
    "name": "Ali Khan",
    "email": "ali@company.com",
    "active_business_id": 3
  }
}
```

#### Error Responses
```json
{ "status": false, "message": "Employee not found" }
{ "status": false, "message": "Invalid OTP" }
{ "status": false, "message": "Validation failed", "errors": {} }
```

> **Notes:**
> - `universal_user_id` = `users.id` — store this in session
> - `employee.id` = `employees.id` (employee_table_id) — also store if needed
> - Backend auto-creates isolated user account if employee has no dedicated user

---

### `POST /api/employee/logout`

#### Request Body
```json
{ "user_id": 45 }
```
#### Response
```json
{ "status": true, "message": "Logged out successfully" }
```

---

### `POST /api/employee/change-password`

#### Request Body
```json
{
  "user_id": 45,
  "old_password": "oldpass",
  "new_password": "newpass123"
}
```

---

## 👤 EMPLOYEE PROFILE MODULE

---

### `GET /api/profile/{user_id}`
**Basic profile** | URL param = `users.id`

#### Query Params (Optional)
- `business_id`

#### Response
```json
{
  "status": true,
  "face_registered": 1,
  "assigned_latitude": "24.8607",
  "assigned_longitude": "67.0011",
  "assigned_radius": 200,
  "data": {
    "user": { "id": 45, "name": "Ali Khan" },
    "employee": { "id": 12, "first_name": "Ali" }
  }
}
```

---

### `GET /api/employee/profile/{user_id}`
**Full profile with all relations**

#### Response
```json
{
  "status": true,
  "face_registered": 1,
  "assigned_latitude": "24.8607",
  "assigned_longitude": "67.0011",
  "assigned_radius": 200,
  "data": {
    "id": 12,
    "first_name": "Ali",
    "user_id": 45,
    "business_id": 3,
    "profile": {},
    "addresses": [],
    "documents": [],
    "assets": [],
    "permission": {},
    "loginAccess": {}
  }
}
```

---

### `PUT /api/employee-profile/{user_id}`
**Update profile**

#### Request Body
```json
{
  "name": "Ali Khan",
  "email": "ali@company.com",
  "first_name": "Ali",
  "last_name": "Khan",
  "phone": "03001234567",
  "address": "Karachi"
}
```

---

### `GET /api/employee/assets/{user_id}`
#### Response
```json
{
  "status": true,
  "data": [
    { "asset_name": "Laptop", "asset_code": "LAP-001", "assigned_date": "2024-01-01", "status": "Working" }
  ]
}
```

---

### `GET /api/employee/permissions/{user_id}`
#### Response
```json
{
  "status": true,
  "data": { "can_apply_leave": 1, "can_punch_remote": 1, "can_view_salary": 0 }
}
```

---

## 📊 DASHBOARD MODULE

---

### `GET /api/employee/dashboard-summary`

#### Query Params
```
user_id=45&business_id=3
```
> Alias: `employee_id` also accepted

#### Response
```json
{
  "status": true,
  "pending_requests_count": 2,
  "pending_approvals_count": 5,
  "unread_notifications_count": 3,
  "today_status": "Punched In",
  "attendance": {
    "id": 101,
    "employee_id": 45,
    "attendance_date": "2026-10-24",
    "status": "present",
    "total_working_time": 240,
    "details": [
      {
        "id": 201,
        "punch_in_time": "09:00:00",
        "punch_out_time": null,
        "punch_in_type": "remote",
        "status_daily": "punched_in"
      }
    ]
  }
}
```

> **`today_status` values:** `"Punched In"` | `"Punched Out"` | `"Absent"` | `"Present"`

---

### `POST /api/employee/mark-viewed`
**Mark requests/approvals badge as viewed**

#### Request Body
```json
{ "user_id": 45, "type": "requests" }
```
> `type`: `"requests"` | `"approvals"`

---

## ⏱ ATTENDANCE MODULE

---

### `GET /api/employee/today-attendance/{user_id}`

#### Response
```json
{
  "status": true,
  "data": {
    "id": 101,
    "employee_id": 45,
    "attendance_date": "2026-10-24",
    "status": "present",
    "total_working_time": 300,
    "details": [
      {
        "id": 201,
        "punch_in_time": "2026-10-24 09:00:00",
        "punch_out_time": "2026-10-24 14:00:00",
        "punch_in_type": "remote",
        "status_daily": "punched_out",
        "total_working_time": 300
      }
    ]
  }
}
```

> Returns `"data": null` if no attendance today (NOT 404)

---

### `GET /api/employee/daily-attendance`

#### Query Params
```
user_id=45&business_id=3&date=2026-10-24
```

#### Response
```json
{
  "status": true,
  "date": "Oct 24, 2026",
  "summary": {
    "shift": "General Shift",
    "time_in": "09:00 AM",
    "time_out": "05:00 PM",
    "total_hours": "8 hours 0 mins",
    "total_working_time": 480
  },
  "strikes": { "has_strike": false, "message": "No strikes for the day" },
  "punches": []
}
```

---

### `GET /api/employee/monthly-attendance`

#### Query Params
```
user_id=45&business_id=3&month=10&year=2026
```
> Alias: `month_year=2026-10`, `emp_id`, `employee_id`

#### Response
```json
{
  "status": true,
  "data": {
    "employee": {
      "employee_table_id": 12,
      "user_id": 45,
      "employee_code": "EMP001",
      "name": "Ali Khan",
      "business_id": 3
    },
    "filter": {
      "month": 10,
      "month_name": "October",
      "year": 2026,
      "month_year": "2026-10"
    },
    "summary": {
      "present": 18,
      "absent": 3,
      "half_day": 1,
      "holiday": 2,
      "week_off": 4,
      "total_leaves": 2,
      "leave_breakdown": { "Annual Leave": 2 },
      "sources_breakdown": { "biometric": 10, "face": 5, "remote": 3, "qr": 0, "manual": 0 }
    },
    "calendar": [
      {
        "date": "2026-10-01",
        "day": "Thursday",
        "status": "Present",
        "is_present": true,
        "detail_name": null,
        "total_working_minutes": 480,
        "total_working_hours_formatted": "8h 0m",
        "first_punch_in": "09:00 AM",
        "last_punch_out": "05:00 PM",
        "punch_sources": ["remote"],
        "punches": []
      }
    ]
  }
}
```

> **Calendar `status` values:** `"Present"` | `"Absent"` | `"Half Day"` | `"Leave"` | `"Holiday"` | `"Week Off"` | `"Future"`

---

### `POST /api/punch-in`
**Mobile / Remote Punch In**

#### Request Body
```json
{
  "business_id": 3,
  "employee_id": 45,
  "punch_in_location": "Karachi Office",
  "punch_in_latitude": "24.8607",
  "punch_in_longitude": "67.0011",
  "device_name": "Samsung Galaxy S21",
  "device_id": "unique-device-uuid",
  "is_mock_location": false,
  "punch_in_type": "remote"
}
```
> `employee_id` = `users.id` (universal_user_id)

#### Response
```json
{
  "status": true,
  "message": "Punch in successful.",
  "data": {
    "id": 201,
    "punch_in_time": "2026-10-24T09:00:00",
    "punch_in_type": "remote",
    "status_daily": "punched_in"
  }
}
```

#### Error Cases
```json
{ "status": false, "message": "Fake GPS detected. Please disable mock location to punch in." }
{ "status": false, "message": "You can only punch from your registered device..." }
{ "status": false, "message": "You are outside the assigned geofence area..." }
```

---

### `POST /api/punch-out`

#### Request Body
```json
{
  "employee_id": 45,
  "punch_out_location": "Karachi Office",
  "punch_out_latitude": "24.8607",
  "punch_out_longitude": "67.0011",
  "device_id": "unique-device-uuid",
  "is_mock_location": false,
  "punch_out_type": "remote"
}
```

#### Response
```json
{
  "status": true,
  "message": "Punch out successful.",
  "data": {
    "punch_in_time": "2026-10-24T09:00:00",
    "punch_out_time": "2026-10-24T17:00:00",
    "total_working_time": 480,
    "status_daily": "punched_out"
  }
}
```

---

### `POST /api/face-punch-in`

#### Request Body
```json
{
  "business_id": 3,
  "employee_id": 45,
  "punch_in_face": "data:image/jpeg;base64,...",
  "punch_in_latitude": "24.8607",
  "punch_in_longitude": "67.0011",
  "is_mock_location": false
}
```

---

### `POST /api/face-punch-out`

#### Request Body
```json
{
  "employee_id": 45,
  "punch_out_face": "data:image/jpeg;base64,...",
  "punch_out_latitude": "24.8607",
  "punch_out_longitude": "67.0011"
}
```

---

### `POST /api/qr-punch`

#### Request Body
```json
{
  "business_id": 3,
  "employee_id": 45,
  "qr_code": "QR_OFFICE_MAIN_GATE",
  "punch_type": "in",
  "latitude": "24.8607",
  "longitude": "67.0011"
}
```

---

## 🏖 LEAVE MODULE

---

### `GET /api/employee/leave-types/{business_id}`

#### Response
```json
{
  "status": true,
  "data": [
    { "id": 1, "name": "Annual Leave", "available_balance": 15 },
    { "id": 2, "name": "Sick Leave", "available_balance": 10 }
  ]
}
```

---

### `POST /api/employee/leave/request`

#### Request Body
```json
{
  "business_id": 3,
  "user_id": 45,
  "leave_type_id": 1,
  "from_date": "2026-10-28",
  "to_date": "2026-10-30",
  "reason": "Family function",
  "attachment": "(optional file)"
}
```
> Aliases: `start_date` = `from_date` | `end_date` = `to_date` | `employee_id` = `user_id`

#### Response
```json
{
  "status": true,
  "message": "Leave request submitted successfully.",
  "data": {
    "id": 55,
    "from_date": "2026-10-28",
    "to_date": "2026-10-30",
    "total_days": 3,
    "status": "Pending"
  }
}
```

---

### `GET /api/employee/leave/{employee_id}`
**All leave requests** | Also: `/api/leave/employee/{employee_id}`

#### Response
```json
{
  "status": true,
  "data": [
    {
      "id": 55,
      "status": "Pending",
      "applied_on": "2026-10-24",
      "leave_type": "Annual Leave",
      "days_count": 3,
      "from_date": "2026-10-28",
      "to_date": "2026-10-30",
      "reason": "Family function"
    }
  ]
}
```

---

### `GET /api/leave/approved/{employee_id}`
**Approved leaves**

---

### `GET /api/leave/rejected/{employee_id}`
**Rejected leaves**

---

## 🕐 MISSING PUNCH REQUEST MODULE

---

### `POST /api/employee/missing-punch/request`

#### Request Body
```json
{
  "business_id": 3,
  "user_id": 45,
  "date": "2026-10-23",
  "request_type": "punch_in",
  "punch_time": "09:15",
  "reason": "Forgot to punch in"
}
```
> Aliases: `employee_id` = `user_id` | `attendance_date` = `date` | `punch_type` = `request_type`  
> `request_type` values: `"punch_in"` | `"punch_out"` | `"both"` | `"in"` | `"out"`

#### Response
```json
{
  "status": true,
  "message": "Missing punch request submitted successfully.",
  "data": {
    "id": 88,
    "employee_id": 45,
    "attendance_date": "2026-10-23",
    "request_type": "punch_in",
    "requested_punch_in": "2026-10-23 09:15:00",
    "status": "Pending"
  }
}
```

---

### `GET /api/employee/missing-punch-requests/{employee_id}`
**All missing punch requests**

---

### `GET /api/employee/missing-punch-requests/approved/{employee_id}`
**Approved missing punch requests**

---

## 🔄 ATTENDANCE RELAXATION MODULE

---

### `POST /api/employee/attendance-relaxation/request`

#### Request Body
```json
{
  "business_id": 3,
  "user_id": 45,
  "attendance_date": "2026-10-24",
  "relaxation_minutes": 15,
  "reason": "Traffic delay",
  "shift_id": 2
}
```
> Alias: `employee_id` = `user_id`

#### Response
```json
{
  "status": true,
  "message": "Relaxation request submitted.",
  "data": { "id": 33, "status": "pending" }
}
```

---

### `GET /api/employee/attendance-relaxation/pending/{employee_id}`
**Pending relaxation requests**

---

### `GET /api/employee/attendance-relaxation/approved/{employee_id}`
**Approved relaxation requests**

---

## 🔃 SHIFT CHANGE REQUEST MODULE

---

### `POST /api/employee/shift-change-request`

#### Request Body
```json
{
  "business_id": 3,
  "user_id": 45,
  "requested_shift_id": 5,
  "effective_from": "2026-11-01",
  "reason": "Need morning shift"
}
```

#### Response
```json
{
  "status": true,
  "message": "Shift change request submitted successfully.",
  "data": { "id": 22, "status": "pending" }
}
```

> Error: `{ "status": false, "message": "A shift change request is already pending approval." }` — 422

---

### `GET /api/employee/shift-change-request/requests/{employee_id}`
**All shift change requests**

---

### `GET /api/employee/shift-change-request/approved/{employee_id}`
**Approved shift change requests**

---

## 📄 DOCUMENT MODULE

---

### `GET /api/employee/documents/{employee_id}`

#### Response
```json
{
  "status": true,
  "data": [
    {
      "id": 7,
      "document_type": "CNIC",
      "document_type_id": 1,
      "file_url": "https://yourdomain.com/assets/employee_documents/cnic.pdf",
      "verification_status": "Verified"
    }
  ]
}
```

---

### `POST /api/employee/documents/upload`
**multipart/form-data**

#### Request Fields
```
user_id = 45
document_type_id = 1
file = [binary file]
description = "My CNIC scan"
```

#### Response
```json
{
  "status": true,
  "message": "Document uploaded successfully",
  "data": {
    "id": 8,
    "document_type": "CNIC",
    "file_url": "https://yourdomain.com/assets/employee_documents/...",
    "verification_status": "Pending"
  }
}
```

---

### `GET /api/employee/document-types/{business_id}`

#### Response
```json
{
  "status": true,
  "data": [
    { "id": 1, "name": "CNIC", "is_default": 1 },
    { "id": 2, "name": "Degree", "is_default": 0 }
  ]
}
```

---

## 🏖 HOLIDAY & LEAVE POLICY MODULE

---

### `GET /api/holidays/{business_id}`

#### Response
```json
{
  "status": true,
  "data": [{ "id": 1, "name": "Eid ul Adha", "date": "2026-06-16" }]
}
```

---

### `GET /api/leave-policies/{business_id}`
**Leave policies list**

---

### `GET /api/employee/hr-policies`

#### Query Params: `user_id=45` OR `business_id=3` OR `employee_id=45`

#### Response
```json
{
  "status": true,
  "data": [
    {
      "title": "Leave Policy: Annual Leave",
      "content_html": "<p>...</p>",
      "pdf_url": null,
      "last_updated": "2026-01-01 00:00:00"
    }
  ]
}
```

---

## 😊 FACE RECOGNITION MODULE

---

### `POST /api/employee/register-face`

#### Request Body
```json
{
  "user_id": 45,
  "face_image": "data:image/jpeg;base64,/9j/..."
}
```

#### Response
```json
{
  "status": true,
  "message": "Face registered successfully. Pending Admin verification.",
  "data": { "face_registered": 1, "is_face_verified": 0 }
}
```

---

### `GET /api/employee/get-face/{user_id}`

#### Response
```json
{
  "status": true,
  "data": { "face_image": "data:image/jpeg;base64,..." }
}
```

---

### `POST /api/employee/verify-face`

#### Request Body
```json
{
  "employee_id": 45,
  "business_id": 3,
  "face_image": "base64_string..."
}
```

#### Response
```json
{
  "status": true,
  "confidence": 94.5,
  "message": "Face matched successfully"
}
```

---

## 🔔 NOTIFICATION MODULE

---

### `GET /api/employee/notifications`
#### Query Params: `user_id=45`

#### Response
```json
{
  "status": true,
  "data": [
    {
      "id": 1,
      "title": "Leave Approved",
      "message": "Your leave request has been approved.",
      "type": "leave",
      "is_read": false,
      "created_at": "2026-10-24 10:00:00",
      "time_ago": "2 hours ago"
    }
  ]
}
```

---

### `POST /api/employee/notifications/read`
#### Body: `{ "notification_id": 1 }`

---

## ⚙️ APP SETTINGS MODULE

---

### `GET /api/employee/app-settings/{user_id}`

#### Response
```json
{
  "status": true,
  "data": {
    "push_notifications": true,
    "email_notifications": true,
    "biometric_login": false,
    "dark_mode": false,
    "language": "English",
    "date_format": "Y-m-d",
    "font_size": "Medium"
  }
}
```

---

### `POST /api/employee/app-settings`
#### Body: `{ "user_id": 45, "settings": { "dark_mode": true } }`

---

## 📰 WALL / NEWSFEED MODULE

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/employee/wall/feed` | Get feed posts |
| POST | `/api/employee/wall/post` | Create post |
| POST | `/api/employee/wall/{post_id}/comment` | Comment on post |
| POST | `/api/employee/wall/{post_id}/like` | Toggle like |
| DELETE | `/api/employee/wall/{post_id}` | Delete post |
| PUT | `/api/employee/wall/{post_id}` | Update post |
| DELETE | `/api/employee/wall/comment/{comment_id}` | Delete comment |
| GET | `/api/employee/wall/suggestions` | Suggest employees |

---

## 🎫 HELPDESK / TICKET MODULE

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/employee/ticket-categories` | Ticket categories |
| GET | `/api/employee/tickets/departments` | Departments |
| POST | `/api/employee/tickets/create` | Create ticket |
| GET | `/api/employee/tickets/my-raised` | My raised tickets |
| GET | `/api/employee/tickets/my-assigned` | My assigned tickets |
| GET | `/api/employee/tickets/my-closed` | My closed tickets |
| GET | `/api/employee/tickets/{id}` | Ticket detail |
| POST | `/api/employee/tickets/{id}/reply` | Reply to ticket |
| POST | `/api/employee/tickets/{id}/status` | Update status |
| POST | `/api/employee/helpdesk-permission/request` | Request helpdesk access |
| GET | `/api/employee/helpdesk-permission/status` | Check helpdesk permission |

---

## 🖥 BIOMETRIC MACHINE INTEGRATION

> These are for biometric hardware devices ONLY. Flutter app should NOT call these.

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/iclock/cdata` | Device handshake |
| POST | `/api/iclock/cdata` | Receive attendance data |
| GET/POST | `/api/iclock/getrequest` | Get pending commands |
| GET/POST | `/api/iclock/devicecmd` | Send command to device |
| POST | `/api/biometric/sync` | Manual biometric sync |

---

## 🗂 ENDPOINT QUICK REFERENCE TABLE

| Module | Method | Endpoint | Key Parameter |
|--------|--------|----------|---------------|
| **Auth** | POST | `/api/employee/login` | business_code, employee_code, otp |
| **Auth** | POST | `/api/employee/logout` | user_id |
| **Auth** | POST | `/api/employee/change-password` | user_id |
| **Profile** | GET | `/api/profile/{user_id}` | user_id (users.id) |
| **Profile** | GET | `/api/employee/profile/{user_id}` | user_id |
| **Profile** | PUT | `/api/employee-profile/{user_id}` | user_id |
| **Profile** | GET | `/api/employee/assets/{user_id}` | user_id |
| **Profile** | GET | `/api/employee/permissions/{user_id}` | user_id |
| **Dashboard** | GET | `/api/employee/dashboard-summary` | user_id, business_id |
| **Dashboard** | POST | `/api/employee/mark-viewed` | user_id, type |
| **Attendance** | GET | `/api/employee/today-attendance/{user_id}` | user_id |
| **Attendance** | GET | `/api/employee/daily-attendance` | user_id, business_id, date |
| **Attendance** | GET | `/api/employee/monthly-attendance` | user_id, business_id, month, year |
| **Attendance** | GET | `/api/attendance/{user_id}` | user_id |
| **Punch** | POST | `/api/punch-in` | employee_id, business_id |
| **Punch** | POST | `/api/punch-out` | employee_id |
| **Punch** | POST | `/api/face-punch-in` | employee_id, punch_in_face |
| **Punch** | POST | `/api/face-punch-out` | employee_id, punch_out_face |
| **Punch** | POST | `/api/qr-punch` | employee_id, qr_code |
| **Leave** | GET | `/api/employee/leave-types/{business_id}` | business_id |
| **Leave** | POST | `/api/employee/leave/request` | user_id, business_id |
| **Leave** | GET | `/api/employee/leave/{employee_id}` | user_id |
| **Leave** | GET | `/api/leave/approved/{employee_id}` | user_id |
| **Leave** | GET | `/api/leave/rejected/{employee_id}` | user_id |
| **Missing Punch** | POST | `/api/employee/missing-punch/request` | user_id, date |
| **Missing Punch** | GET | `/api/employee/missing-punch-requests/{employee_id}` | user_id |
| **Missing Punch** | GET | `/api/employee/missing-punch-requests/approved/{employee_id}` | user_id |
| **Relaxation** | POST | `/api/employee/attendance-relaxation/request` | user_id |
| **Relaxation** | GET | `/api/employee/attendance-relaxation/pending/{employee_id}` | user_id |
| **Relaxation** | GET | `/api/employee/attendance-relaxation/approved/{employee_id}` | user_id |
| **Shift Change** | POST | `/api/employee/shift-change-request` | user_id |
| **Shift Change** | GET | `/api/employee/shift-change-request/requests/{employee_id}` | user_id |
| **Shift Change** | GET | `/api/employee/shift-change-request/approved/{employee_id}` | user_id |
| **Documents** | GET | `/api/employee/documents/{employee_id}` | user_id |
| **Documents** | POST | `/api/employee/documents/upload` | user_id, file |
| **Documents** | GET | `/api/employee/document-types/{business_id}` | business_id |
| **Holidays** | GET | `/api/holidays/{business_id}` | business_id |
| **Leave Policies** | GET | `/api/leave-policies/{business_id}` | business_id |
| **HR Policies** | GET | `/api/employee/hr-policies` | user_id or business_id |
| **Face** | POST | `/api/employee/register-face` | user_id, face_image |
| **Face** | GET | `/api/employee/get-face/{user_id}` | user_id |
| **Face** | POST | `/api/employee/verify-face` | employee_id, business_id |
| **Notifications** | GET | `/api/employee/notifications` | user_id |
| **Notifications** | POST | `/api/employee/notifications/read` | notification_id |
| **Settings** | GET | `/api/employee/app-settings/{user_id}` | user_id |
| **Settings** | POST | `/api/employee/app-settings` | user_id, settings |
| **Wall** | GET | `/api/employee/wall/feed` | user_id |
| **Wall** | POST | `/api/employee/wall/post` | — |
| **Tickets** | POST | `/api/employee/tickets/create` | — |
| **Tickets** | GET | `/api/employee/tickets/my-raised` | — |

---

## ✅ Common HTTP Status Codes

| Code | Meaning |
|------|---------|
| `200` | Success |
| `400` | Bad Request (e.g. face match too low) |
| `401` | Unauthorized (Invalid OTP / Token) |
| `403` | Forbidden (Mock GPS / Device mismatch / Geofence) |
| `404` | Not found |
| `422` | Validation failed |
| `500` | Server error |

### Standard Error Format
```json
{
  "status": false,
  "message": "Error description here",
  "errors": {
    "field_name": ["Validation message"]
  }
}
```

---

## 🔑 ID Resolution Summary

```
Login Response
    │
    ├── universal_user_id  ────► Use as employee_id / user_id in ALL API calls
    │                            (URL params, query params, body params)
    │
    ├── employee.id  ──────────► employee_table_id (use only when explicitly needed)
    │
    └── employee.business_id ──► Use as business_id in all API calls
```

### Backend Resolution Logic
When you send `employee_id=45`, the backend:
1. First checks: does `users.id = 45` exist? → Returns that employee
2. If not: checks `employees.id = 45` → Returns that employee  
3. Scopes result to `business_id` to prevent cross-business data leaks
4. All queries use `employee.user_id` (= `users.id`) for data lookup in attendance tables

---

*Report generated from live backend code analysis.*  
*Backend: Laravel PHP — Runtime HRMS v2.0*  
*For server errors, check: `storage/logs/laravel.log`*
