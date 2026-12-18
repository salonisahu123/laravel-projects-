# PingHR Flutter App - Comprehensive API Audit & Migration Guide (Updated 2026)
> **Target Audience:** Flutter AI / Flutter Mobile App Developers  
> **Document Purpose:** Complete specification of 20+ backend REST APIs, explanation of backend architectural fixes (ID Collision Resolution), and exact instructions to refactor Flutter services to eliminate data mismatch and cross-user leaks.

---

## 1. Executive Summary & Root Cause Analysis

### 1.1 The Collision Problem (Why Data Leaks Were Happening)
In the HRMS database, almost every employee has **two distinct IDs** that unfortunately overlap across employees:
- **`users.id`** (`universal_user_id`): ID in the `users` authentication table.
- **`employees.id`** (`universal_employee_table_id`): Primary key in the `employees` profile table.

#### Real Database Collision Example:
| Employee Name | `users.id` (`currentUserId`) | `employees.id` (`currentEmployeeTableId`) |
| :--- | :--- | :--- |
| **Satish Koshta** | **29** | **27** |
| **Hemant** | **27** | **25** |
| **Akash Kumar** | **974** | **970** |
| **Shahrukh Khan** | **970** | **968** |

Notice the critical overlap:
- **Akash Kumar's Table ID is 970**, which is **Shahrukh Khan's User ID (970)**!
- **Satish Koshta's Table ID is 27**, which is **Hemant's User ID (27)**!

### 1.2 Why the Flutter "Dual-ID Resilience / Merger" Caused Leaks
The Flutter application previously fired two simultaneous parallel requests for the same screen:
```dart
// HAZARDOUS PREVIOUS PATTERN IN FLUTTER:
final responses = await Future.wait([
  apiClient.get('/api/employee/monthly-attendance?employee_id=$currentUserId'),
  apiClient.get('/api/employee/monthly-attendance?employee_id=$currentEmployeeTableId'),
]);
return _mergeAttendanceResponses(responses[0], responses[1]);
```
- When Akash Kumar (`currentUserId: 974`, `currentEmployeeTableId: 970`) loaded his attendance:
  1. The first call queried with `974` (Akash).
  2. The second call queried with `970` (which is **Shahrukh Khan's User ID**!).
  3. The Flutter helper merged both responses, injecting **Shahrukh Khan's biometric punches and absences into Akash Kumar's attendance calendar!**
- Similar leaks occurred with Leaves (Hemant's leaves showing under Satish Koshta) and Support Tickets.

---

## 2. Backend Fixes Applied (Already Deployed in Backend)

### 2.1 Universal Smart Resolver: `Employee::resolveForApi($id, $businessId, $preferType)`
The backend now features a collision-immune resolver in `app/Models/Employee.php`:
- If queried with an ID, it prioritizes `user_id` when matching mobile session requests.
- When scoped with `business_id`, it prevents cross-tenant leaks.
- Automatically decouples the database tables:
  - **`attendance_dailies` & `attendance_daily_details`**: Scoped strictly to `$employee->user_id`.
  - **`missing_punch_requests` & `attendance_relaxations`**: Scoped strictly to `$employee->user_id`.
  - **`employee_shift_histories` & `shift_change_requests`**: Scoped strictly to `$employee->user_id`.
  - **`leave_requests`**: Scoped strictly to `$employee->id` (Table ID).
  - **`tickets`**: Scoped strictly to `$employee->id` (`creator_id`).
  - **`employee_documents`**: Scoped strictly to `$employee->id`.

### 2.2 Controllers Patched & Verified:
1. **`DailyAttendanceApiController.php`**: Removed hazardous `orWhere` clauses. Scopes punches strictly to authenticated user's biometric code / user ID.
2. **`EmployeeApiController.php`**: Scoped `employeeProfile`, `dashboardSummary`, `getAssets`, `getPermissions`, `hrPolicies`, and `verifyFace`.
3. **`LeaveApiController.php`**: Scoped `employeeLeaves`, `approved`, and `rejected` strictly to the employee's genuine leave records.
4. **`RequestApiController.php`**: Scoped missing punch requests and leave submissions cleanly.
5. **`TicketApiController.php`**: All ticket queries, creation, replies, and status updates strictly resolved.
6. **`EmployeeDocumentApiController.php`**: Document uploads and listing strictly scoped to `$employee->id`.
7. **`AttendanceRelaxationApiController.php`**: Scoped to `$employee->user_id`.
8. **`ShiftChangeRequestApiController.php`**: Scoped to `$employee->user_id`.

---

## 3. Mandatory Instructions for Flutter AI / Developer

### ⚠️ RULE 1: DELETE ALL "Dual-ID Mergers" (`_mergeAttendanceResponses`, etc.)
**Stop firing duplicate parallel requests!** Do NOT make two calls with `currentUserId` and `currentEmployeeTableId` and merge the arrays.
- Firing two requests doubles network usage and mobile battery consumption.
- Merging two IDs causes data contamination because ID `970` belongs to a different human being than ID `974`.
- **Make ONE clean call** per screen using the exact ID specified in Section 4.

### ⚠️ RULE 2: Standardize on `UserSession.currentUserId`
The backend resolver now handles any ambiguous ID safely with `preferType = 'user_id'`.  
In Flutter:
- Use **`UserSession.currentUserId`** as the primary employee identifier for:
  - Monthly & Daily Attendance
  - Dashboard Summary
  - Profile & Permissions
  - Missing Punch Requests
  - Attendance Relaxation Requests
  - Shift Change Requests
  - Helpdesk Tickets & Chat Replies
- Use **`UserSession.currentBusinessId`** in all query parameters and request bodies where `business_id` is required.

---

## 4. Complete API Specification & Endpoint Audit (20+ APIs)

### 4.1 Authentication & Profile APIs

#### API 1.1: Employee Login
- **Method & Endpoint:** `POST /api/employee/login`
- **Request Body:**
  ```json
  {
    "business_code": "BUS0007",
    "employee_code": "4",
    "otp": "123456",
    "fcm_token": "optional_firebase_token"
  }
  ```
- **Response Handling in Flutter:**
  - Store Bearer Token: `ApiClient.setToken(response.data['token'])`
  - Store `UserSession.currentUserId = response.data['user']['id'];` (e.g. 974)
  - Store `UserSession.currentEmployeeTableId = response.data['employee']['id'];` (e.g. 970)
  - Store `UserSession.currentBusinessId = response.data['employee']['business_id'];` (e.g. 7)

#### API 1.2: Get Employee Profile
- **Method & Endpoint:** `GET /api/employee/profile/{id}`
- **Path Parameter:** `{id}` = `UserSession.currentUserId`
- **Flutter Implementation:**
  ```dart
  final response = await apiClient.get('/api/employee/profile/${UserSession.currentUserId}');
  // Single request - do NOT call with both IDs!
  ```

#### API 1.3: Dashboard Summary
- **Method & Endpoint:** `GET /api/employee/dashboard-summary`
- **Query Parameters:**
  - `business_id`: `${UserSession.currentBusinessId}`
  - `user_id`: `${UserSession.currentUserId}`
  - `employee_id`: `${UserSession.currentUserId}`
- **Flutter Implementation:**
  ```dart
  final response = await apiClient.get(
    '/api/employee/dashboard-summary',
    queryParameters: {
      'business_id': UserSession.currentBusinessId,
      'user_id': UserSession.currentUserId,
    },
  );
  ```

#### API 1.4: Employee Assets
- **Method & Endpoint:** `GET /api/employee/assets/{id}`
- **Path Parameter:** `{id}` = `UserSession.currentUserId`

#### API 1.5: Permissions & Punch Settings
- **Method & Endpoint:** `GET /api/employee/permissions/{id}`
- **Path Parameter:** `{id}` = `UserSession.currentUserId`

---

### 4.2 Attendance APIs

#### API 2.1: Monthly Attendance (Calendar & Summary)
- **Method & Endpoint:** `GET /api/employee/monthly-attendance`
- **Query Parameters:**
  - `business_id`: `${UserSession.currentBusinessId}`
  - `employee_id`: `${UserSession.currentUserId}` *(Single ID only!)*
  - `month`: `10`
  - `year`: `2026`
- **Critical Flutter Instruction:**
  ```dart
  // ✅ CORRECT IMPLEMENTATION:
  Future<MonthlyAttendanceModel> getMonthlyAttendance(int month, int year) async {
    final response = await apiClient.get(
      '/api/employee/monthly-attendance',
      queryParameters: {
        'business_id': UserSession.currentBusinessId,
        'employee_id': UserSession.currentUserId, // ONLY currentUserId
        'month': month,
        'year': year,
      },
    );
    return MonthlyAttendanceModel.fromJson(response.data);
  }
  
  // ❌ REMOVE THIS:
  // _mergeAttendanceResponses(...) -> DELETE THIS METHOD FROM FLUTTER CODE!
  ```

#### API 2.2: Today's Attendance
- **Method & Endpoint:** `GET /api/employee/today-attendance/{id}`
- **Path Parameter:** `{id}` = `UserSession.currentUserId`

#### API 2.3: Daily Attendance Logs
- **Method & Endpoint:** `GET /api/employee/daily-attendance`
- **Query Parameters:**
  - `business_id`: `${UserSession.currentBusinessId}`
  - `employee_id`: `${UserSession.currentUserId}`
  - `date`: `2026-10-15`

---

### 4.3 Leaves APIs

#### API 3.1: Employee All Leaves
- **Method & Endpoint:** `GET /api/leave/employee/{id}`
- **Path Parameter:** `{id}` = `UserSession.currentUserId` (or `currentEmployeeTableId`)
- **Query Parameter (Optional but Recommended):** `?business_id=${UserSession.currentBusinessId}`
- **Critical Flutter Instruction:**
  ```dart
  // ✅ Single call - the backend resolveForApi handles both user_id and employee_id safely:
  final response = await apiClient.get('/api/leave/employee/${UserSession.currentUserId}');
  ```

#### API 3.2: Approved Leaves
- **Method & Endpoint:** `GET /api/leave/employee/approved/{id}`
- **Path Parameter:** `{id}` = `UserSession.currentUserId`

#### API 3.3: Rejected Leaves
- **Method & Endpoint:** `GET /api/leave/employee/rejected/{id}`
- **Path Parameter:** `{id}` = `UserSession.currentUserId`

#### API 3.4: Apply for Leave
- **Method & Endpoint:** `POST /api/employee/leave/request`
- **Request Body:**
  ```json
  {
    "business_id": 7,
    "user_id": 974,
    "leave_type_id": 1,
    "start_date": "2026-10-20",
    "end_date": "2026-10-22",
    "reason": "Family function"
  }
  ```

---

### 4.4 Missing Punch & Relaxation APIs

#### API 4.1: Missing Punch Requests List
- **Method & Endpoint:** `GET /api/employee/missing-punch-requests/{id}`
- **Path Parameter:** `{id}` = `UserSession.currentUserId`

#### API 4.2: Approved Missing Punch Requests
- **Method & Endpoint:** `GET /api/employee/missing-punch-requests/approved/{id}`
- **Path Parameter:** `{id}` = `UserSession.currentUserId`

#### API 4.3: Submit Missing Punch Request
- **Method & Endpoint:** `POST /api/employee/missing-punch/request`
- **Request Body:**
  ```json
  {
    "business_id": 7,
    "user_id": 974,
    "date": "2026-10-14",
    "punch_type": "in",
    "punch_time": "09:30:00",
    "reason": "Biometric device offline"
  }
  ```

#### API 4.4: Attendance Relaxation List (Pending & Approved)
- **Pending:** `GET /api/attendance-relaxation/pending/{id}`
- **Approved:** `GET /api/attendance-relaxation/approved/{id}`
- **Path Parameter:** `{id}` = `UserSession.currentUserId`

#### API 4.5: Submit Attendance Relaxation Request
- **Method & Endpoint:** `POST /api/attendance-relaxation`
- **Request Body:**
  ```json
  {
    "business_id": 7,
    "user_id": 974,
    "attendance_date": "2026-10-14",
    "relaxation_minutes": 30,
    "reason": "Traffic jam"
  }
  ```

---

### 4.5 Helpdesk Tickets APIs

#### API 5.1: My Raised Tickets
- **Method & Endpoint:** `GET /api/employee/tickets/my-raised`
- **Query Parameters:**
  - `business_id`: `${UserSession.currentBusinessId}`
  - `user_id`: `${UserSession.currentUserId}`

#### API 5.2: Create Ticket
- **Method & Endpoint:** `POST /api/employee/tickets/create`
- **Request Body (Multipart or JSON):**
  - `business_id`: `7`
  - `user_id`: `974`
  - `category_id`: `2` (Department/Category ID)
  - `subject`: `Laptop screen issue`
  - `description`: `Screen flickering continuously`
  - `priority`: `High` (`Low`, `Medium`, `High`, `Urgent`)
  - `attachments`: `(optional file)`

#### API 5.3: Ticket Details & Discussion
- **Method & Endpoint:** `GET /api/employee/tickets/{id}`
- **Path Parameter:** `{id}` = Ticket ID

#### API 5.4: Reply to Ticket
- **Method & Endpoint:** `POST /api/employee/tickets/{id}/reply`
- **Request Body:**
  - `user_id`: `974`
  - `message`: `Here is the requested screenshot`
  - `attachment`: `(optional file)`

---

### 4.6 Employee Documents APIs

#### API 6.1: Document Types
- **Method & Endpoint:** `GET /api/employee/document-types/{business_id}`
- **Path Parameter:** `{business_id}` = `UserSession.currentBusinessId`

#### API 6.2: My Uploaded Documents
- **Method & Endpoint:** `GET /api/employee/documents/{id}`
- **Path Parameter:** `{id}` = `UserSession.currentUserId`

#### API 6.3: Upload Document
- **Method & Endpoint:** `POST /api/employee/documents/upload`
- **Request Body (Multipart):**
  - `business_id`: `7`
  - `user_id`: `974`
  - `document_type_id`: `3`
  - `file`: `(binary file)`
  - `description`: `Aadhaar Card Front and Back`

---

### 4.7 Shift Change Requests APIs

#### API 7.1: Shift Request List
- **Method & Endpoint:** `GET /api/shift-change-request/requests/{id}`
- **Path Parameter:** `{id}` = `UserSession.currentUserId`

#### API 7.2: Approved Shift Requests
- **Method & Endpoint:** `GET /api/shift-change-request/approved/{id}`
- **Path Parameter:** `{id}` = `UserSession.currentUserId`

#### API 7.3: Submit Shift Change Request
- **Method & Endpoint:** `POST /api/shift-change-request`
- **Request Body:**
  ```json
  {
    "business_id": 7,
    "user_id": 974,
    "requested_shift_id": 2,
    "effective_from": "2026-11-01",
    "reason": "Higher studies evening classes"
  }
  ```

---

## 5. Flutter Code Refactoring Checklist for Flutter AI

When you feed this document to your Flutter AI, tell it to execute these exact tasks:

- [ ] **Task 1: Search & Remove `_mergeAttendanceResponses`**
  - Open `monthly_attendance_service.dart` / `attendance_provider.dart`.
  - Remove all parallel `Future.wait` calls that were firing for both `currentUserId` and `currentEmployeeTableId`.
  - Replace with a single call passing `employee_id: UserSession.currentUserId`.
- [ ] **Task 2: Search & Remove Dual-Calls in Leave Service**
  - In `leave_service.dart`, ensure `getEmployeeLeaves()` makes only 1 GET request to `/api/leave/employee/$currentUserId`.
- [ ] **Task 3: Standardize Request Bodies to `user_id`**
  - In `TicketService`, `LeaveService`, `MissingPunchService`, and `DocumentService`, ensure the JSON payloads send `"user_id": UserSession.currentUserId` and `"business_id": UserSession.currentBusinessId`.
- [ ] **Task 4: Clean up Models & Remove ID Guessing Logic**
  - Remove any fallback logic that tries to swap `user_id` with `employee_id` if records return empty. The backend now guarantees full scoping.
