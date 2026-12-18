# 📘 SOMYA HRMS — Final Master API & Developer Integration Guide

**Document Version:** 3.0 (Universal Single ID Architecture)  
**Standardized Identifier:** `user_id` (`users.id` / `UserSession.currentUserId`)  
**Base URL:** `https://somya.acttconnect.com/api` (Production) / `http://hrms.test/api` (Local)  
**Date of Release:** October 29, 2026  
**Target Audience:** Flutter Mobile App Developers, Frontend Developers, QA Engineers & Backend Integrators  

---

## 🎯 1. Golden Rule for Developers (Universal Single ID Architecture)

> [!IMPORTANT]
> **RULE #1:** Flutter mobile and frontend developers only need to store and send **`user_id`** (`users.id`).  
> **Never send `employees.id` (table ID)**.  
> Whenever an endpoint requires an ID — whether in URL path (e.g., `/api/employee/profile/{user_id}`), query parameter (e.g., `?user_id=1762`), or request body (e.g., `{"user_id": 1762}`) — pass `UserSession.currentUserId` (`users.id`).

### Why this change was made:
- Previously, an employee had two different IDs: `employees.id` (e.g. `2`) and `users.id` (e.g. `1762`).
- Mixing these caused 404 errors, 422 validation failures, or cross-employee balance deductions.
- All backend routes, controllers, database models, and validations have now been **strictly standardized to `user_id`**.
- The backend automatically translates `user_id` to `employees.id` internally for tables that require it, with zero effort needed from mobile developers.

---

## 🔑 2. Authentication & Session Initialization

### `POST /api/employee/login`
Logs in the employee using their business code, employee code, and OTP/password.

#### Request Body
```json
{
  "business_code": "BUS0001",
  "employee_code": "1563",
  "otp": "1234"
}
```

#### Response (`200 OK`)
```json
{
  "status": true,
  "message": "Login successful",
  "token": "1|abcdef123456789...",
  "user_id": 1762,
  "universal_user_id": 1762,
  "face_registered": 1,
  "user": {
    "id": 1762,
    "name": "SHUBHAM CHOUDHARY",
    "email": "shubham1563@somyavehicles.com"
  },
  "employee": {
    "id": 2,
    "user_id": 1762,
    "business_id": 1,
    "employee_code": "1563",
    "first_name": "SHUBHAM",
    "last_name": "CHOUDHARY"
  }
}
```

> [!TIP]
> **Mobile State Storage:** Save `response['user_id']` into `UserSession.currentUserId` and save `response['token']` into `UserSession.token`. Send `Authorization: Bearer <token>` on all subsequent requests.

---

## 📋 3. Complete Master API Directory (Standardized on `user_id`)

### A. Employee Profile & Permissions

| # | Endpoint | Method | Path / Query Param | Description |
|---|---|:---:|---|---|
| 1 | `/api/profile/{user_id}` | `GET` | `{user_id}` | Basic user & employee profile |
| 2 | `/api/employee/profile/{user_id}` | `GET` | `{user_id}` | Detailed employee profile (family, docs, salary, etc.) |
| 3 | `/api/employee-profile/{user_id}` | `PUT` | `{user_id}` | Update personal info (name, email, phone, address) |
| 4 | `/api/employee/permissions/{user_id}` | `GET` | `{user_id}` | Active feature permissions for this user |
| 5 | `/api/employee/assets/{user_id}` | `GET` | `{user_id}` | Allocated company hardware/assets |
| 6 | `/api/employee/dashboard-summary` | `GET` | `?user_id={user_id}` | Dashboard overview counters and quick status |
| 7 | `/api/employee/team-members` | `GET` | `?user_id={user_id}` | List of company team members with contact & branch |
| 8 | `/api/manager/approvals` | `GET` | `?user_id={user_id}&category=all` | Pending approval requests for team managers |
| 9 | `/api/employee/app-settings/{user_id}` | `GET` | `{user_id}` | Custom mobile app preferences for user |
| 10 | `/api/employee/app-settings` | `POST` | Body: `user_id, settings` | Save custom mobile app preferences |
| 11 | `/api/employee/change-password` | `POST` | Body: `user_id, old_password, new_password` | Change user password |
| 12 | `/api/employee/logout` | `POST` | Body: `user_id` | Terminate session & clear FCM push token |

---

### B. Daily Attendance & Biometric Machine Punches

| # | Endpoint | Method | Path / Query Param | Description |
|---|---|:---:|---|---|
| 13 | `/api/employee/today-attendance/{user_id}` | `GET` | `{user_id}` | Today's punch in, punch out, and status |
| 14 | `/api/attendance/{user_id}` | `GET` | `{user_id}` | Full attendance history list (includes all machine logs) |
| 15 | `/api/employee/daily-attendance` | `GET` | `?user_id={user_id}&date=YYYY-MM-DD` | Detailed punch logs & working minutes for a date |
| 16 | `/api/employee/monthly-attendance` | `GET` | `?user_id={user_id}&month=10&year=2026` | Calendar summary of whole month (Presents, Absents, Leaves) |
| 17 | `/api/punch-in` | `POST` | Body: `user_id, punch_in_location, punch_in_latitude, punch_in_longitude` | Manual GPS punch-in |
| 18 | `/api/punch-out` | `POST` | Body: `user_id, punch_out_location, punch_out_latitude, punch_out_longitude` | Manual GPS punch-out |
| 19 | `/api/qr-punch` | `POST` | Body: `user_id, qr_data, latitude, longitude` | QR code scan punch |
| 20 | `/api/face-punch-in` | `POST` | Body: `user_id, punch_in_face` | Face recognition camera punch-in |
| 21 | `/api/face-punch-out` | `POST` | Body: `user_id, punch_out_face` | Face recognition camera punch-out |
| 22 | `/api/employee/register-face` | `POST` | Body: `user_id, face_image` | Register user face embedding |
| 23 | `/api/employee/get-face/{user_id}` | `GET` | `{user_id}` | Fetch registered face photo/embedding |
| 24 | `/api/employee/verify-face` | `POST` | Body: `user_id, face_image` | Verify captured face before punch |

---

### C. Leave & Leave Balances

| # | Endpoint | Method | Path / Query Param | Description |
|---|---|:---:|---|---|
| 25 | `/api/leave-types/{business_id}` | `GET` | `?user_id={user_id}` | Available leave types and current remaining balances |
| 26 | `/api/employee/leave/request` | `POST` | Body: `user_id, leave_type_id, from_date, to_date, reason, attachment` | Submit a new leave application |
| 27 | `/api/employee/leave/{user_id}` | `GET` | `{user_id}` | All applied leave requests with status |
| 28 | `/api/leave/approved/{user_id}` | `GET` | `{user_id}` | List of approved leaves |
| 29 | `/api/leave/rejected/{user_id}` | `GET` | `{user_id}` | List of rejected leaves |
| 30 | `/api/leave-policies/{business_id}` | `GET` | `{business_id}` | Company leave policy document & rules |
| 31 | `/api/holidays/{business_id}` | `GET` | `{business_id}` | Annual company holiday calendar |

---

### D. Missing Punch & Shift Changes

| # | Endpoint | Method | Path / Query Param | Description |
|---|---|:---:|---|---|
| 32 | `/api/employee/missing-punch/request` | `POST` | Body: `user_id, attendance_date, request_type, punch_time, reason` | Request regularization for missed punch |
| 33 | `/api/employee/missing-punch-requests/{user_id}` | `GET` | `{user_id}` | All missing punch regularization requests |
| 34 | `/api/employee/missing-punch-requests/approved/{user_id}` | `GET` | `{user_id}` | Approved missing punch regularizations |
| 35 | `/api/employee/attendance-relaxation/request` | `POST` | Body: `user_id, attendance_date, relaxation_minutes, reason` | Request late mark relaxation |
| 36 | `/api/employee/attendance-relaxation/pending/{user_id}` | `GET` | `{user_id}` | Pending relaxation requests |
| 37 | `/api/employee/attendance-relaxation/approved/{user_id}` | `GET` | `{user_id}` | Approved relaxation requests |
| 38 | `/api/employee/shift-change-request` | `POST` | Body: `user_id, requested_shift_id, effective_from, reason` | Apply for shift change |
| 39 | `/api/employee/shift-change-request/requests/{user_id}` | `GET` | `{user_id}` | Pending shift change applications |
| 40 | `/api/employee/shift-change-request/approved/{user_id}` | `GET` | `{user_id}` | Approved shift changes |

---

### E. Social Wall & Company Announcements

| # | Endpoint | Method | Path / Query Param | Description |
|---|---|:---:|---|---|
| 41 | `/api/employee/wall/feed` | `GET` | `?user_id={user_id}` | Company wall posts, birthdays & work anniversaries |
| 42 | `/api/employee/wall/post` | `POST` | Body: `user_id, content, image_url` | Create employee general post |
| 43 | `/api/employee/wall/{post_id}/comment` | `POST` | Body: `user_id, comment` | Add comment on post |
| 44 | `/api/employee/wall/{post_id}/like` | `POST` | Body: `user_id` | Toggle like/unlike on post |
| 45 | `/api/employee/wall/{post_id}` | `DELETE` | Headers: `Bearer <token>` | Delete user's own post |

---

### F. Helpdesk & Tickets

| # | Endpoint | Method | Path / Query Param | Description |
|---|---|:---:|---|---|
| 46 | `/api/employee/ticket-categories` | `GET` | `?user_id={user_id}` | Ticket department categories |
| 47 | `/api/employee/tickets/create` | `POST` | Body: `user_id, department_id, subject, description, priority` | Raise an HR/IT helpdesk ticket |
| 48 | `/api/employee/tickets/my-raised` | `GET` | `?user_id={user_id}` | Tickets created by this user |
| 49 | `/api/employee/tickets/my-assigned` | `GET` | `?user_id={user_id}` | Tickets assigned to this user to resolve |
| 50 | `/api/employee/tickets/{id}` | `GET` | Path `{id}` | Ticket thread & message history |
| 51 | `/api/employee/tickets/{id}/reply` | `POST` | Body: `user_id, message, attachment` | Post reply to ticket |
| 52 | `/api/employee/helpdesk-permission/request` | `POST` | Body: `user_id, reason` | Request permission for cross-department tickets |
| 53 | `/api/employee/helpdesk-permission/status` | `GET` | `?user_id={user_id}` | Cross-department ticket permission status |

---

### G. Employee Documents & Notifications

| # | Endpoint | Method | Path / Query Param | Description |
|---|---|:---:|---|---|
| 54 | `/api/employee/document-types/{business_id}` | `GET` | `{business_id}` | Document types (Aadhaar, PAN, Degree, etc.) |
| 55 | `/api/employee/documents/{user_id}` | `GET` | `{user_id}` | User's uploaded documents & verification status |
| 56 | `/api/employee/documents/upload` | `POST` | Multipart: `user_id, document_type_id, file, description` | Upload personal verification document |
| 57 | `/api/employee/notifications/{user_id}` | `GET` | `{user_id}` | In-app notification center alerts |
| 58 | `/api/employee/notifications/read` | `POST` | Body: `notification_id` | Mark notification as read |

---

## 🔬 4. Backend Database Reference Key Matrix

The table below describes how the backend translates `user_id` to internal table foreign keys:

| Database Table | Column Name | Internal Foreign Key Target | Backend Resolution Handling |
| :--- | :---: | :---: | :--- |
| `attendance_dailies` | `employee_id` | `users.id` | Handled via `$employee->user_id` |
| `attendance_daily_details` | `employee_id` | `users.id` | Handled via `$employee->user_id` |
| `missing_punch_requests` | `employee_id` | `users.id` | Handled via `$employee->user_id` (queries match both) |
| `shift_change_requests` | `employee_id` | `users.id` | Handled via `$employee->user_id` (queries match both) |
| `attendance_relaxations` | `employee_id` | `users.id` | Handled via `$employee->user_id` (queries match both) |
| `leave_balances` | `employee_id` | `users.id` | Handled via `$employee->user_id` |
| `leave_balance_histories` | `employee_id` | `users.id` | Handled via `$employee->user_id` |
| `app_notifications` | `user_id` | `users.id` | Strictly uses `$employee->user_id` |
| `leave_requests` | `employee_id` | `employees.id` | Controller maps `$employee->id`, queries match both |
| `employee_documents` | `employee_id` | `employees.id` | Controller maps `$employee->id`, queries match both |
| `employee_assets` | `employee_id` | `employees.id` | Controller maps `$employee->id` |
| `employee_permissions` | `employee_id` | `employees.id` | Controller maps `$employee->id` |
| `wall_posts` | `employee_id` | `employees.id` | Controller maps `$employee->id` |
| `wall_comments` | `employee_id` | `employees.id` | Controller maps `$employee->id` |
| `wall_likes` | `employee_id` | `employees.id` | Controller maps `$employee->id` |
| `tickets` | `creator_id` | `employees.id` | Controller maps `$employee->id` |

---

## 🧪 5. Automated Verification Results

All 19 key module routes were programmatically executed and validated with `user_id`:
```
Target Employee: SHUBHAM CHOUDHARY
  -> employees.id = 2
  -> users.id     = 1762 (Tested strictly with this user_id)
  -> business_id  = 1

GET /api/profile/{user_id}                                   : ✅ PASS (HTTP 200, Profile fetched successfully)
GET /api/employee/profile/{user_id}                          : ✅ PASS (HTTP 200, Profile fetched successfully)
GET /api/employee/permissions/{user_id}                      : ✅ PASS (HTTP 200, Permissions fetched successfully)
GET /api/employee/assets/{user_id}                           : ✅ PASS (HTTP 200, Assets fetched successfully)
GET /api/employee/today-attendance/{user_id}                 : ✅ PASS (HTTP 200, Today attendance verified)
GET /api/attendance/{user_id}                                : ✅ PASS (HTTP 200, 122 attendance records verified)
GET /api/employee/daily-attendance?user_id=1762              : ✅ PASS (HTTP 200, Daily punches verified)
GET /api/employee/monthly-attendance?user_id=1762            : ✅ PASS (HTTP 200, Monthly calendar verified)
GET /api/leave-types/{business_id}?user_id=1762              : ✅ PASS (HTTP 200, Leave balance verified)
GET /api/employee/leave/{user_id}                            : ✅ PASS (HTTP 200, Leaves verified)
GET /api/employee/missing-punch-requests/{user_id}           : ✅ PASS (HTTP 200, Requests verified)
GET /api/employee/attendance-relaxation/pending/{user_id}    : ✅ PASS (HTTP 200, Relaxation verified)
GET /api/employee/shift-change-request/requests/{user_id}    : ✅ PASS (HTTP 200, Shift requests verified)
GET /api/employee/documents/{user_id}                        : ✅ PASS (HTTP 200, Documents verified)
GET /api/employee/notifications/{user_id}                    : ✅ PASS (HTTP 200, Notifications verified)
GET /api/employee/wall/feed?user_id=1762                     : ✅ PASS (HTTP 200, Wall feed verified)
GET /api/employee/dashboard-summary?user_id=1762             : ✅ PASS (HTTP 200, Dashboard summary verified)
GET /api/employee/team-members?user_id=1762                  : ✅ PASS (HTTP 200, 432 team members verified)
GET /api/manager/approvals?user_id=1762                      : ✅ PASS (HTTP 200, Manager approvals verified)

ALL 19 API ENDPOINTS PASSED WITH user_id! (100% SUCCESS)
```
