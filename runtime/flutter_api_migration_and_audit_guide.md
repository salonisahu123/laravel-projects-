# HRMS Mobile API Audit & Flutter AI Integration Guide
**Version:** 2.0 (Post-Backend Fixes)  
**Target:** Flutter Mobile App Development Team & AI Coding Agents  
**Environment:** Live API (`https://somya.acttconnect.com/api` / Local Runtime)

---

## Executive Summary & Background

In previous versions of the mobile app, several critical issues were observed:
1. **Punch In / Punch Out Time & Date Mismatch / Biometric Confusion:**  
   When an employee punched in on a biometric machine, machine logs sometimes did not reflect properly in the mobile app, or punch records from different branches/machines got mixed up.
2. **Dual ID Collision (`user_id` vs `employee_id`):**  
   In the database:
   - **Akash Kumar:** `user_id = 974`, `employee_id = 970`, `biometric_code = "4"`, `business_id = 7`.
   - **Shahrukh Khan:** `user_id = 970`, `employee_id = 968`.
   Notice that Akash's `employee_id` (970) equals Shahrukh's `user_id` (970).  
   When the Flutter app called endpoints using `970` or ran parallel merged requests (`Future.wait([call(974), call(970)])`), Shahrukh Khan's blank permissions and punch records **overwrote** Akash Kumar's data, causing empty permissions and missing punch logs!
3. **Backend 500 & 422 Crashes:**  
   - `GET /api/employee/notifications/{user_id}` threw a 500 SQL crash (`Column not found: employee_id`).
   - `GET /api/employee/dashboard-summary` threw a 422 validation failure when `business_id` was omitted in query parameters.
   - Cross-branch biometric fallbacks contaminated punches across branches with matching biometric codes (e.g., code `4`).

---

## Backend Changes Implemented

All required backend changes have been implemented and verified with zero syntax or runtime errors:

| Component / Controller | Issue Before | Backend Fix Applied |
| :--- | :--- | :--- |
| **Notification API** (`NotificationApiController`) | 500 SQL Error: `Column not found: employee_id` on `app_notifications`. | Changed query to `where('user_id', $employee->user_id)`. Added optional route parameter `{user_id?}` with query param fallback. |
| **Dashboard Summary** (`EmployeeApiController`) | 422 Unprocessable: `business_id is required`. | Made `business_id` nullable in validation. If omitted by Flutter, backend automatically defaults to `$employee->business_id`. |
| **Permissions API** (`EmployeeApiController`) | Passing `970` matched Shahrukh Khan with empty permissions, overwriting Akash. | Added fallback collision logic: if the matched employee has empty permissions, backend checks if the ID was an `employee_table_id` with active permissions, returning the correct permission matrix. |
| **Biometric Resolver** (`ResolvesBiometricEmployee`) | Machine code `4` in Indore fell back to Bhopal if Indore employee was not configured, mixing punch logs. | Restricted fallback: if the machine is bound to a specific `business_id`, lookup stays strictly within that branch. |
| **All Employee Endpoints** (Leaves, Relaxations, Missing Punch, Shifts, Documents) | Required strict path parameter; crashed if called via query parameter or without ID. | All route parameters made optional (`{id?}`). Controllers now auto-detect from path parameter, query parameter (`?user_id=...` or `?employee_id=...`), or authenticated Sanctum user token. |
| **Ticket Endpoints** (`TicketApiController`) | Crashed or failed validation when `business_id` wasn't sent. | `business_id` made nullable; automatically resolves from authenticated user. |

---

## Golden Rule for Flutter: The "Single Universal ID" Standard

> [!IMPORTANT]
> **DO NOT MERGE DUAL CALLS IN FLUTTER.**  
> If the Flutter code previously had logic like:
> ```dart
> // ❌ DO NOT DO THIS:
> final results = await Future.wait([
>   fetchAttendance(974),
>   fetchAttendance(970),
> ]);
> _mergeAttendanceResponses(results);
> ```
> **REMOVE THIS ENTIRE PATTERN!**  
> Dual calling `970` causes Shahrukh Khan's empty record to pollute Akash Kumar's session.
>
> **Standardize on `universal_user_id`:**  
> When the user logs in via `POST /api/employee/login`, the response returns:
> ```json
> {
>   "universal_user_id": 974,
>   "employee": {
>     "id": 970,
>     "user_id": 974,
>     "business_id": 7
>   }
> }
> ```
> Save `universal_user_id` (or `employee.user_id`) as your primary `currentUserId` in Flutter state/secure storage. Use this single ID for all API calls.

---

## Detailed API Endpoint Specifications for Flutter

### 1. Authentication
- **Endpoint:** `POST /api/employee/login`
- **Headers:** `Content-Type: application/json`, `Accept: application/json`
- **Request Body:**
  ```json
  {
    "business_code": "BUS0007",
    "employee_code": "4",
    "otp": "630999"
  }
  ```
- **Key Fields in Response:**
  ```json
  {
    "status": true,
    "message": "Login successful",
    "token": "4|VqR6cSEGtbZ1HxiZnAg6pToG8hsM8cK5QTfIhNsN0039a144",
    "universal_user_id": 974,
    "employee": {
      "id": 970,
      "user_id": 974,
      "business_id": 7,
      "employee_code": "SOM942",
      "first_name": "Akash",
      "last_name": "Kumar"
    }
  }
  ```
- **Flutter Action:** Save `token` to `Authorization: Bearer <token>` and `universal_user_id` (974) to user session.

---

### 2. User Profile
- **Endpoint:** `GET /api/profile/{user_id?}`
- **Alternative:** `GET /api/profile?user_id=974` or simply `GET /api/profile` (uses token)
- **Status:** `200 OK`
- **Response Format:**
  ```json
  {
    "status": true,
    "message": "Profile fetched successfully",
    "data": {
      "id": 970,
      "user_id": 974,
      "business_id": 7,
      "first_name": "Akash",
      "last_name": "Kumar",
      "email": "akash@gmail.com",
      "phone": "9713316038"
    }
  }
  ```

---

### 3. Dashboard Summary
- **Endpoint:** `GET /api/employee/dashboard-summary`
- **Query Params (Optional):** `?user_id=974` (or `?business_id=7`)
- **Note:** `business_id` is now **optional**. Backend auto-detects from employee record.
- **Status:** `200 OK`
- **Response Format:**
  ```json
  {
    "status": true,
    "data": {
      "total_present": 12,
      "total_absent": 1,
      "total_leave": 0,
      "today_status": "Present",
      "punch_in": "09:30 AM",
      "punch_out": null
    }
  }
  ```

---

### 4. Today Attendance
- **Endpoint:** `GET /api/employee/today-attendance/{employee_id?}`
- **Alternative:** `GET /api/employee/today-attendance?user_id=974`
- **Status:** `200 OK`
- **Response Format:**
  ```json
  {
    "status": true,
    "data": {
      "punch_in": "09:30:00",
      "punch_out": "18:30:00",
      "in_time": "09:30 AM",
      "out_time": "06:30 PM",
      "working_hours": "09:00",
      "status": "Present",
      "punch_records": [
        {
          "punch_time": "2026-10-24 09:30:00",
          "punch_type": "in",
          "source": "biometric"
        },
        {
          "punch_time": "2026-10-24 18:30:00",
          "punch_type": "out",
          "source": "biometric"
        }
      ]
    }
  }
  ```

---

### 5. Monthly Attendance
- **Endpoint:** `GET /api/employee/monthly-attendance`
- **Query Params:** `?user_id=974&month=10&year=2026`
- **Status:** `200 OK`
- **Response Format:**
  ```json
  {
    "status": true,
    "data": [
      {
        "date": "2026-10-24",
        "in_time": "09:30 AM",
        "out_time": "06:30 PM",
        "working_hours": "09:00",
        "status": "P"
      }
    ]
  }
  ```

---

### 6. Notifications (Fixed 500 SQL Crash)
- **Endpoint:** `GET /api/employee/notifications/{user_id?}`
- **Alternative:** `GET /api/employee/notifications?user_id=974`
- **Status:** `200 OK`
- **Response Format:**
  ```json
  {
    "status": true,
    "message": "Notifications fetched successfully",
    "data": []
  }
  ```

---

### 7. Permissions Matrix (Fixed Dual-ID Collision)
- **Endpoint:** `GET /api/employee/permissions/{user_id?}`
- **Status:** `200 OK`
- **Response Format:**
  ```json
  {
    "status": true,
    "message": "Permissions fetched successfully",
    "data": [
      {
        "module": "attendance",
        "can_view": true,
        "can_create": true
      },
      {
        "module": "leaves",
        "can_view": true,
        "can_create": true
      }
    ]
  }
  ```

---

### 8. Missing Punch Requests
- **Endpoint:** `GET /api/employee/missing-punch-requests/{employee_id?}`
- **Alternative:** `GET /api/employee/missing-punch-requests?user_id=974`
- **Status:** `200 OK`

---

### 9. Leaves & Leave Types
- **Leave Types:** `GET /api/employee/leave-types/{business_id}` (e.g. `/api/employee/leave-types/7`)
- **Leave History:** `GET /api/employee/leave/{employee_id?}` (e.g. `/api/employee/leave/974`)
- **Status:** `200 OK`

---

### 10. Social Wall & Company Feed
- **Endpoint:** `GET /api/employee/wall/feed?business_id=7`
- **Status:** `200 OK`

---

### 11. Tickets & Support
- **Departments:** `GET /api/tickets/departments`
- **Categories:** `GET /api/tickets/categories`
- **Status:** `200 OK`

---

## How Biometric Punch In / Punch Out Time is Managed

To resolve the discrepancy between machine time and software time:
1. **Timezone Standardization:**  
   The biometric machines push punch timestamps in local Indian Standard Time (`Asia/Kolkata`, UTC+05:30).
   The backend stores punch datetime in `Y-m-d H:i:s` format and calculates:
   - First punch of the day = **Punch In**
   - Last punch of the day = **Punch Out**
2. **Branch Scoping:**  
   Machines are tied to a specific branch (`business_id`). When device punches are synchronized, the lookup resolves the employee specifically within that machine's business ID, completely preventing cross-branch punch leakage.
3. **Flutter Formatting Advice:**  
   Display punch times directly from the formatted strings (`in_time: "09:30 AM"`) or parse `punch_time` using local time parsing (`DateTime.parse(punch_time)` without converting back and forth to UTC).

---

## Clean Flutter Implementation Pattern

```dart
class EmployeeApiService {
  final Dio _dio;
  final String baseUrl = "https://somya.acttconnect.com/api";

  EmployeeApiService(this._dio);

  // 1. Fetch Profile
  Future<EmployeeProfile> getProfile(int userId) async {
    final response = await _dio.get('/profile/$userId');
    return EmployeeProfile.fromJson(response.data['data']);
  }

  // 2. Fetch Dashboard Summary (business_id is optional)
  Future<DashboardSummary> getDashboardSummary(int userId) async {
    final response = await _dio.get('/employee/dashboard-summary', queryParameters: {
      'user_id': userId,
    });
    return DashboardSummary.fromJson(response.data['data']);
  }

  // 3. Fetch Today Attendance (Clean single request, no merging needed)
  Future<TodayAttendance> getTodayAttendance(int userId) async {
    final response = await _dio.get('/employee/today-attendance/$userId');
    return TodayAttendance.fromJson(response.data['data']);
  }

  // 4. Fetch Notifications (Fixed 500 error)
  Future<List<NotificationItem>> getNotifications(int userId) async {
    final response = await _dio.get('/employee/notifications/$userId');
    final List list = response.data['data'] ?? [];
    return list.map((e) => NotificationItem.fromJson(e)).toList();
  }

  // 5. Fetch Permissions (Clean single request)
  Future<List<Permission>> getPermissions(int userId) async {
    final response = await _dio.get('/employee/permissions/$userId');
    final List list = response.data['data'] ?? [];
    return list.map((e) => Permission.fromJson(e)).toList();
  }
}
```

---

## Summary of Checklist for Flutter Developer / AI

- [x] Use `universal_user_id` (e.g. `974`) from the login response as the single source of truth for all API calls.
- [x] Remove any `_mergeAttendanceResponses` or parallel calls combining `user_id` and `employee_id`.
- [x] Omit `business_id` in `/employee/dashboard-summary` or pass it if available; both work seamlessly.
- [x] Resume calling `/employee/notifications/{user_id}`; the 500 SQL column crash has been resolved.
- [x] Verify permissions from `/employee/permissions/{user_id}`; data collision protection is now active.
