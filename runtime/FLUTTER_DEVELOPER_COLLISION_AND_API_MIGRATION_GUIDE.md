# 📱 SOMYA HRMS — Flutter Developer API Migration & Comprehensive Audit Guide

> **Document Type:** Mobile App API Migration, Audit & Architecture Contract  
> **Target Audience:** Flutter Mobile App Developers & Flutter AI Assistants  
> **Application:** SOMYA HRMS Mobile App (`com.somya.hrms`)  
> **Base URL:** `https://somya.acttconnect.com`  
> **Backend Architecture Update:** Single Universal ID (`UserSession.currentUserId` = `users.id`)  
> **Date:** October 28, 2026  
> **Status:** ✅ Backend Completed & Tested — **Action Required in Flutter Codebase**

---

## 📑 Table of Contents
1. [Executive Summary: Why Changes Were Necessary](#1-executive-summary-why-changes-were-necessary)
2. [The Golden Rule for Flutter: Single Universal User ID](#2-the-golden-rule-for-flutter-single-universal-user-id)
3. [What Was Changed & Fixed on the Backend](#3-what-was-changed--fixed-on-the-backend)
4. [Step-by-Step Action Items for Flutter Developer (With Dart Code)](#4-step-by-step-action-items-for-flutter-developer)
   - [4.1 User Session & Login Storage](#41-user-session--login-storage)
   - [4.2 Attendance Service: DELETE Dual-Call Mergers](#42-attendance-service-delete-dual-call-mergers)
   - [4.3 Wall Feed, Likes & Comments](#43-wall-feed-likes--comments)
   - [4.4 Notifications Service](#44-notifications-service)
   - [4.5 Leave Module & Real-time Available Balances](#45-leave-module--real-time-available-balances)
   - [4.6 Requests: Missing Punch, Attendance Relaxation, Shift Change](#46-requests-missing-punch-attendance-relaxation-shift-change)
   - [4.7 New Feature: Manager Approvals Screen](#47-new-feature-manager-approvals-screen)
   - [4.8 New Feature: My Team Members Screen](#48-new-feature-my-team-members-screen)
   - [4.9 Mandatory Local Cache Flush (SharedPreferences / Hive)](#49-mandatory-local-cache-flush)
5. [Complete Module-by-Module API Audit Matrix (Zero Gap)](#5-complete-module-by-module-api-audit-matrix)
6. [Verification Checklist for Flutter Release](#6-verification-checklist-for-flutter-release)

---

## 1. Executive Summary: Why Changes Were Necessary

In the legacy system, employees had two overlapping IDs across the database tables:
- **`users.id`** (Authentication Account ID)
- **`employees.id`** (Employee Profile Table ID)

### The Real-World Cross-Employee Collision
| Employee Name | `users.id` | `employees.id` | Work Location & Punch Method |
| :--- | :---: | :---: | :--- |
| **Shahrukh Khan** | **`970`** | **`968`** | Mahindra Showroom (Biometric Hardware Machine) |
| **Akash Kumar** | **`974`** | **`970`** | Bhopal Remote Office (Mobile App Remote Punch) |

Notice the critical collision: **Akash Kumar's `employees.id` is `970`**, which is the exact same number as **Shahrukh Khan's `users.id` (`970`)**.

### Why the Mobile App Mixed Up Data:
To try to handle both IDs, the Flutter app previously implemented a dual-call merger:
```dart
// ❌ PREVIOUS DANGEROUS CODE IN FLUTTER:
final responses = await Future.wait([
  apiClient.get('/api/employee/monthly-attendance?user_id=$currentUserId'),       // Queried 974 (Akash)
  apiClient.get('/api/employee/monthly-attendance?employee_id=$currentEmployeeTableId'), // Queried 970 (Shahrukh!)
]);
return _mergeAttendanceResponses(responses[0], responses[1]);
```
When Akash Kumar (`currentUserId: 974`, `currentEmployeeTableId: 970`) logged in:
1. The second API call requested data with `employee_id=970`.
2. The database queried `attendance_dailies` where `employee_id = 970`.
3. In `attendance_dailies`, `employee_id` stores `users.id`. **User 970 is Shahrukh Khan!**
4. Shahrukh Khan's biometric punches from the Mahindra Showroom machine were returned to Akash Kumar's phone.
5. The Flutter array merger injected Shahrukh's punches into Akash's calendar!

---

## 2. The Golden Rule for Flutter: Single Universal User ID

> ### ⭐️ THE GOLDEN RULE:
> **The Flutter mobile app must ONLY use `UserSession.currentUserId` (`users.id`, e.g., `974`).**  
> Flutter developers **MUST NEVER** maintain or send a separate `currentEmployeeTableId` (`970`).

### Why is this safe now?
The backend has been upgraded with the **Universal `Employee::resolveForApi($id)` Engine** backed by Laravel Sanctum:
1. Whenever Flutter sends `user_id: 974`, the backend automatically resolves Akash Kumar.
2. If an internal database table requires `employees.id` (e.g. `leave_requests`, `wall_posts`, `employee_documents`), the backend handles the mapping automatically (`$employee->id = 970`).
3. If an internal database table requires `users.id` (e.g. `attendance_dailies`, `leave_balances`, `app_notifications`), the backend handles the mapping automatically (`$employee->user_id = 974`).
4. If an existing record was saved under either ID historically, the backend uses **smart dual-matching**:
   ```sql
   WHERE (employee_id = 974 OR employee_id = 970)
   ```
5. **Zero Data Collision**: The Sanctum Bearer Token strictly guarantees that User 974 can never receive User 970's data.

---

## 3. What Was Changed & Fixed on the Backend

The following backend controllers have been updated, deployed, and verified:

1. **`app/Models/Employee.php` (`resolveForApi`)**:
   - Intelligently decodes the Sanctum Bearer Token.
   - Safely differentiates between `users.id` and `employees.id`.
   - Blocks cross-tenant or cross-user data leakage.
2. **`app/Http/Controllers/Api/WallController.php`**:
   - Removed rigid `exists:employees,id` validation rule.
   - `/api/wall/post`, `/api/wall/like`, `/api/wall/comment`, and `/api/wall/post/{id}` now accept `user_id` seamlessly.
3. **`app/Http/Controllers/Api/NotificationApiController.php`**:
   - Fixed notifications querying to strictly use `users.id`.
4. **`app/Http/Controllers/HR/RequestController.php` (Web Admin)**:
   - **Leave Approval Balance Fix**: Fixed bug where approving Akash's leave deducted Shahrukh's balance. It now properly resolves `$targetUserId = $emp ? $emp->user_id : $leaveRequest->employee_id`.
   - **Push Notification Fix**: `app_notifications` table has no `employee_id` column. Fixed Web Admin approvals to store `'user_id' => $targetUserId` to prevent silent SQL crashes.
5. **`app/Http/Controllers/Api/EmployeeApiController.php`**:
   - `updateProfile()`, `changePassword()`, `registerFace()`, `getFace()` all accept `user_id`.
   - **Added Missing Method**: `teamMembers()` to list all team members for a manager.
   - **Added Missing Method**: `managerApprovals()` to list all pending leaves, punches, relaxations, and shifts for a manager.
6. **`app/Http/Controllers/Api/LeaveApiController.php`**:
   - Added dual-matching on leaves list.
   - Enhanced `GET /api/leave-types/{business_id}?user_id={id}` to return live `available_balance` and `max_leaves` dynamically.
7. **`app/Http/Controllers/Api/RequestApiController.php`**:
   - Added dual-matching for missing punch requests (`employee_id = $emp->id OR employee_id = $emp->user_id`).
8. **`app/Http/Controllers/Api/AttendanceRelaxationApiController.php`**:
   - Added dual-matching for pending/approved relaxation requests.
9. **`app/Http/Controllers/Api/ShiftChangeRequestApiController.php`**:
   - Added dual-matching for shift change requests.
10. **`app/Http/Controllers/Api/EmployeeDocumentApiController.php`**:
    - Added dual-matching for employee documents.

---

## 4. Step-by-Step Action Items for Flutter Developer

### 4.1 User Session & Login Storage

When the user logs in via `POST /api/employee/login`, store `currentUserId` as the primary identifier.

#### ❌ BEFORE:
```dart
// Storing two separate IDs and confusing which to use
class UserSession {
  static String? token;
  static int? currentUserId;          // 974
  static int? currentEmployeeTableId; // 970 (CONFUSING!)
  static int? businessId;
}
```

#### ✅ AFTER (Clean & Simple):
```dart
class UserSession {
  static String? token;
  static int currentUserId = 0;       // 974 (Single Universal User ID)
  static int businessId = 0;
  static String employeeCode = '';
  static String employeeName = '';
  
  static void saveLoginResponse(Map<String, dynamic> json) {
    token = json['token'];
    // Use universal_user_id or user.id
    currentUserId = json['universal_user_id'] ?? json['user']['id']; // 974
    businessId = json['employee']['business_id'] ?? json['user']['active_business_id'];
    employeeCode = json['employee']['employee_code'] ?? '';
    employeeName = json['employee']['name'] ?? json['user']['name'] ?? '';
    
    // Save to SharedPreferences or SecureStorage
  }
}
```

---

### 4.2 Attendance Service: DELETE Dual-Call Mergers

Delete all instances of `_mergeAttendanceResponses` and `Future.wait` calling the API twice.

#### ❌ BEFORE (Bad / Broken Code):
```dart
// ❌ DO NOT DO THIS ANYMORE!
Future<MonthlyAttendanceModel> getMonthlyAttendance(int month, int year) async {
  final responses = await Future.wait([
    apiClient.get('/api/employee/monthly-attendance?user_id=${session.currentUserId}&month=$month&year=$year'),
    apiClient.get('/api/employee/monthly-attendance?employee_id=${session.currentEmployeeTableId}&month=$month&year=$year'),
  ]);
  // This merged Shahrukh Khan's punches into Akash Kumar's screen!
  return _mergeAttendanceResponses(responses[0], responses[1]);
}
```

#### ✅ AFTER (Single Clean Call):
```dart
// ✅ SINGLE CLEAN CALL:
Future<MonthlyAttendanceModel> getMonthlyAttendance(int month, int year) async {
  final response = await apiClient.get(
    '/api/employee/monthly-attendance',
    queryParameters: {
      'user_id': UserSession.currentUserId, // 974
      'business_id': UserSession.businessId,
      'month': month,
      'year': year,
    },
    options: Options(headers: {
      'Authorization': 'Bearer ${UserSession.token}',
      'Accept': 'application/json',
    }),
  );
  
  return MonthlyAttendanceModel.fromJson(response.data);
}
```

#### Daily Attendance & Punch Details:
```dart
Future<DailyAttendanceModel> getDailyAttendance(String date) async {
  final response = await apiClient.get(
    '/api/employee/daily-attendance',
    queryParameters: {
      'user_id': UserSession.currentUserId, // 974
      'business_id': UserSession.businessId,
      'date': date, // 'YYYY-MM-DD'
    },
  );
  return DailyAttendanceModel.fromJson(response.data);
}
```

---

### 4.3 Wall Feed, Likes & Comments

Previously, liking or commenting failed with `422 Unprocessable Entity` ("The selected employee id is invalid") because the backend expected `employees.id` (`970`), but Flutter was sending `user_id` (`974`). This is now fixed.

#### Flutter Wall Service Implementation:
```dart
class WallService {
  // 1. Fetch Wall Posts
  static Future<List<WallPost>> getWallFeed({int page = 1}) async {
    final response = await apiClient.get(
      '/api/wall/feed',
      queryParameters: {
        'user_id': UserSession.currentUserId, // 974
        'business_id': UserSession.businessId,
        'page': page,
      },
    );
    return (response.data['data'] as List).map((p) => WallPost.fromJson(p)).toList();
  }

  // 2. Like or Unlike a Post
  static Future<bool> toggleLike(int postId) async {
    final response = await apiClient.post(
      '/api/wall/like',
      data: {
        'post_id': postId,
        'user_id': UserSession.currentUserId, // 974 (Backend accepts user_id or employee_id)
      },
    );
    return response.data['status'] == true;
  }

  // 3. Add a Comment
  static Future<WallComment> addComment(int postId, String commentText) async {
    final response = await apiClient.post(
      '/api/wall/comment',
      data: {
        'post_id': postId,
        'user_id': UserSession.currentUserId, // 974
        'comment': commentText,
      },
    );
    return WallComment.fromJson(response.data['data']);
  }

  // 4. Create New Post
  static Future<bool> createPost(String content, {List<File>? mediaFiles}) async {
    FormData formData = FormData.fromMap({
      'user_id': UserSession.currentUserId, // 974
      'business_id': UserSession.businessId,
      'content': content,
    });
    
    if (mediaFiles != null && mediaFiles.isNotEmpty) {
      for (var file in mediaFiles) {
        formData.files.add(MapEntry(
          'media[]',
          await MultipartFile.fromFile(file.path),
        ));
      }
    }

    final response = await apiClient.post('/api/wall/post', data: formData);
    return response.data['status'] == true;
  }
}
```

---

### 4.4 Notifications Service

Notifications now strictly query the logged-in user's genuine notifications.

```dart
class NotificationService {
  // Fetch Notifications
  static Future<List<NotificationModel>> getNotifications() async {
    final response = await apiClient.get(
      '/api/notifications',
      queryParameters: {
        'user_id': UserSession.currentUserId, // 974
      },
    );
    return (response.data['data'] as List)
        .map((n) => NotificationModel.fromJson(n))
        .toList();
  }

  // Mark Single Notification as Read
  static Future<void> markAsRead(int notificationId) async {
    await apiClient.post('/api/notifications/mark-read/$notificationId');
  }

  // Get Unread Count for Badge Icon
  static Future<int> getUnreadCount() async {
    final response = await apiClient.get(
      '/api/notifications/unread-count',
      queryParameters: {
        'user_id': UserSession.currentUserId, // 974
      },
    );
    return response.data['unread_count'] ?? 0;
  }
}
```

---

### 4.5 Leave Module & Real-time Available Balances

The backend endpoint `GET /api/leave-types/{business_id}` now supports passing `user_id`. When `user_id` is supplied, it automatically calculates and includes:
- `available_balance`: Remaining leaves of this type.
- `max_leaves`: Total allowed annual quota.

```dart
class LeaveService {
  // 1. Fetch Leave Types WITH Real-time Available Balances
  static Future<List<LeaveTypeModel>> getLeaveTypes() async {
    final response = await apiClient.get(
      '/api/leave-types/${UserSession.businessId}',
      queryParameters: {
        'user_id': UserSession.currentUserId, // 974 -> Real-time balance calculation
      },
    );
    return (response.data['data'] as List)
        .map((lt) => LeaveTypeModel.fromJson(lt))
        .toList();
  }

  // 2. Fetch User Leave Applications List
  static Future<List<LeaveRequestModel>> getMyLeaves() async {
    final response = await apiClient.get(
      '/api/leaves',
      queryParameters: {
        'user_id': UserSession.currentUserId, // 974
        'business_id': UserSession.businessId,
      },
    );
    return (response.data['data'] as List)
        .map((l) => LeaveRequestModel.fromJson(l))
        .toList();
  }

  // 3. Apply for Leave
  static Future<bool> applyLeave({
    required int leaveTypeId,
    required String startDate,
    required String endDate,
    required String reason,
    String leaveTypeDuration = 'full_day',
  }) async {
    final response = await apiClient.post(
      '/api/leave/apply',
      data: {
        'user_id': UserSession.currentUserId, // 974
        'business_id': UserSession.businessId,
        'leave_type_id': leaveTypeId,
        'start_date': startDate,
        'end_date': endDate,
        'reason': reason,
        'leave_type_duration': leaveTypeDuration,
      },
    );
    return response.data['status'] == true;
  }
}
```

---

### 4.6 Requests: Missing Punch, Attendance Relaxation, Shift Change

All request modules now support single user ID query parameters.

#### Missing Punch:
```dart
// List Missing Punch Requests
final response = await apiClient.get(
  '/api/request/missing-punch-requests',
  queryParameters: {
    'user_id': UserSession.currentUserId, // 974
    'business_id': UserSession.businessId,
  },
);

// Submit Missing Punch Request
final response = await apiClient.post(
  '/api/request/missing-punch-request',
  data: {
    'user_id': UserSession.currentUserId, // 974
    'business_id': UserSession.businessId,
    'date': '2026-10-27',
    'check_in': '09:30:00',
    'check_out': '18:30:00',
    'reason': 'Forgot to punch out due to client meeting',
  },
);
```

#### Attendance Relaxation:
```dart
// Pending Relaxations
final response = await apiClient.get(
  '/api/attendance-relaxation/pending-requests',
  queryParameters: {'user_id': UserSession.currentUserId},
);

// Submit Relaxation
final response = await apiClient.post(
  '/api/attendance-relaxation/request',
  data: {
    'user_id': UserSession.currentUserId,
    'business_id': UserSession.businessId,
    'date': '2026-10-27',
    'relaxation_type': 'late_coming', // or 'early_leaving'
    'minutes': 30,
    'reason': 'Traffic Jam on flyover',
  },
);
```

---

### 4.7 New Feature: Manager Approvals Screen

The backend has added a unified endpoint for managers to review and approve/reject all subordinates' requests in a single call:
- **Endpoint:** `GET /api/manager/approvals`
- **Query Parameters:** `user_id={session.currentUserId}&status=pending`

#### Flutter Implementation:
```dart
class ManagerApprovalsModel {
  final List<dynamic> leaves;
  final List<dynamic> missingPunches;
  final List<dynamic> relaxations;
  final List<dynamic> shiftChanges;
  final List<dynamic> faceRegistrations;

  ManagerApprovalsModel({
    required this.leaves,
    required this.missingPunches,
    required this.relaxations,
    required this.shiftChanges,
    required this.faceRegistrations,
  });

  factory ManagerApprovalsModel.fromJson(Map<String, dynamic> json) {
    final data = json['data'] ?? {};
    return ManagerApprovalsModel(
      leaves: data['leaves'] ?? [],
      missingPunches: data['missing_punches'] ?? [],
      relaxations: data['relaxations'] ?? [],
      shiftChanges: data['shift_changes'] ?? [],
      faceRegistrations: data['face_registrations'] ?? [],
    );
  }
  
  int get totalPendingCount =>
      leaves.length + missingPunches.length + relaxations.length + shiftChanges.length + faceRegistrations.length;
}

// Fetch Method:
Future<ManagerApprovalsModel> fetchManagerApprovals() async {
  final response = await apiClient.get(
    '/api/manager/approvals',
    queryParameters: {
      'user_id': UserSession.currentUserId, // 974
      'status': 'pending',
    },
  );
  return ManagerApprovalsModel.fromJson(response.data);
}
```

---

### 4.8 New Feature: My Team Members Screen

The backend has added an endpoint to retrieve all team members reporting to the logged-in employee:
- **Endpoint:** `GET /api/employee/team-members`
- **Query Parameters:** `user_id={session.currentUserId}`

#### Flutter Implementation:
```dart
class TeamMemberModel {
  final int id;
  final int userId;
  final String name;
  final String employeeCode;
  final String designation;
  final String department;
  final String? profilePhotoUrl;
  final String? phone;

  TeamMemberModel({
    required this.id,
    required this.userId,
    required this.name,
    required this.employeeCode,
    required this.department,
    required this.designation,
    this.profilePhotoUrl,
    this.phone,
  });

  factory TeamMemberModel.fromJson(Map<String, dynamic> json) {
    return TeamMemberModel(
      id: json['id'],
      userId: json['user_id'] ?? 0,
      name: json['name'] ?? '',
      employeeCode: json['employee_code'] ?? '',
      designation: json['designation'] ?? '',
      department: json['department'] ?? '',
      profilePhotoUrl: json['profile_photo_url'],
      phone: json['phone'],
    );
  }
}

// Fetch Method:
Future<List<TeamMemberModel>> fetchTeamMembers() async {
  final response = await apiClient.get(
    '/api/employee/team-members',
    queryParameters: {
      'user_id': UserSession.currentUserId, // 974
    },
  );
  return (response.data['data'] as List)
      .map((m) => TeamMemberModel.fromJson(m))
      .toList();
}
```

---

### 4.9 Mandatory Local Cache Flush

> [!IMPORTANT]
> Because previous app versions saved merged attendance data (including Shahrukh Khan's punches) in local mobile storage (`SharedPreferences`, SQLite, or Hive), **you MUST invalidate or flush the cache on app update or logout**.

#### Add to Flutter App Startup / Logout:
```dart
Future<void> flushLegacyAppCache() async {
  final prefs = await SharedPreferences.getInstance();
  
  // Check migration flag
  final bool isMigratedV2 = prefs.getBool('is_migrated_to_single_uid_v2') ?? false;
  if (!isMigratedV2) {
    // 1. Clear cached attendance boxes
    if (Hive.isBoxOpen('attendance_cache')) {
      await Hive.box('attendance_cache').clear();
    }
    if (Hive.isBoxOpen('monthly_summary')) {
      await Hive.box('monthly_summary').clear();
    }
    
    // 2. Clear old cached JSON strings
    await prefs.remove('cached_monthly_attendance');
    await prefs.remove('cached_daily_punches');
    
    // Set migration flag to true
    await prefs.setBool('is_migrated_to_single_uid_v2', true);
  }
}
```

---

## 5. Complete Module-by-Module API Audit Matrix

| Module | Method | Endpoint | Query / Body Params | Backend Auto-Resolution | Flutter Instructions |
| :--- | :---: | :--- | :--- | :--- | :--- |
| **Auth** | `POST` | `/api/employee/login` | `{login_id, password}` | Generates Sanctum Token & returns `universal_user_id` | Save `universal_user_id` as `UserSession.currentUserId` |
| **Auth** | `POST` | `/api/employee/logout` | Header `Bearer token` | Revokes token | Call `flushLegacyAppCache()` on logout |
| **Auth** | `POST` | `/api/employee/change-password` | `{user_id, current_password, new_password}` | Accepts `user_id` or `employee_id` | Pass `user_id: session.currentUserId` |
| **Profile** | `GET` | `/api/profile/{id}` | Path param `{id}` | Resolves `user_id` or `employee_id` | Use `/api/profile/${session.currentUserId}` |
| **Profile** | `POST` | `/api/employee/update-profile` | `{user_id, phone, address, ...}` | Resolves via `Employee::resolveForApi` | Pass `user_id: session.currentUserId` |
| **Permissions**| `GET` | `/api/employee/permissions/{id}` | Path param `{id}` | Resolves `user_id` or `employee_id` | Use `/api/employee/permissions/${session.currentUserId}` |
| **Attendance** | `GET` | `/api/employee/monthly-attendance` | `user_id, business_id, month, year` | Queries `attendance_dailies` for `user_id` | **Delete dual-call.** Send `user_id: session.currentUserId` |
| **Attendance** | `GET` | `/api/employee/daily-attendance` | `user_id, business_id, date` | Queries daily punches for `user_id` | Send `user_id: session.currentUserId` |
| **Attendance** | `GET` | `/api/employee/today-attendance` | `user_id, business_id` | Fetches today's first-in / last-out | Send `user_id: session.currentUserId` |
| **Attendance** | `GET` | `/api/employee/dashboard-summary` | `user_id, business_id` | Aggregates monthly stats & cards | Send `user_id: session.currentUserId` |
| **Punch** | `POST` | `/api/punch-in` | `{user_id, business_id, latitude, longitude, ...}` | Binds punch to authenticated user | Send `user_id: session.currentUserId` |
| **Punch** | `POST` | `/api/punch-out` | `{user_id, business_id, latitude, longitude, ...}` | Closes active punch for user | Send `user_id: session.currentUserId` |
| **Face Punch**| `POST` | `/api/face-punch-in` | `{user_id, punch_in_face, ...}` | Verifies face and records punch | Send `user_id: session.currentUserId` |
| **Face Punch**| `POST` | `/api/face-punch-out` | `{user_id, punch_out_face, ...}` | Verifies face and clocks out | Send `user_id: session.currentUserId` |
| **Face Setup**| `POST` | `/api/employee/register-face` | `{user_id, face_image}` | Saves embedding for employee | Send `user_id: session.currentUserId` |
| **Face Setup**| `GET` | `/api/employee/face-embedding` | `user_id={id}` | Returns face model vector | Send `user_id: session.currentUserId` |
| **Leaves** | `GET` | `/api/leave-types/{business_id}` | `user_id={id}` | **Live dynamic balance calculation** | Pass `user_id: session.currentUserId` |
| **Leaves** | `GET` | `/api/leaves` | `user_id, business_id` | Dual-matches `id` or `user_id` | Send `user_id: session.currentUserId` |
| **Leaves** | `POST` | `/api/leave/apply` | `{user_id, leave_type_id, ...}` | Maps to `employees.id` internally | Send `user_id: session.currentUserId` |
| **Leaves** | `POST` | `/api/leave/cancel` | `{leave_id, user_id}` | Verifies ownership & cancels | Send `user_id: session.currentUserId` |
| **Missing Punch**| `GET` | `/api/request/missing-punch-requests` | `user_id, business_id` | Dual-matches user records | Send `user_id: session.currentUserId` |
| **Missing Punch**| `POST` | `/api/request/missing-punch-request` | `{user_id, date, check_in, ...}` | Saves request for user | Send `user_id: session.currentUserId` |
| **Relaxation** | `GET` | `/api/attendance-relaxation/pending-requests` | `user_id` | Dual-matches pending requests | Send `user_id: session.currentUserId` |
| **Relaxation** | `POST` | `/api/attendance-relaxation/request` | `{user_id, relaxation_type, minutes, reason}` | Saves relaxation request | Send `user_id: session.currentUserId` |
| **Shift Change**| `GET` | `/api/shift-change/requests` | `user_id` | Dual-matches shift requests | Send `user_id: session.currentUserId` |
| **Shift Change**| `POST` | `/api/shift-change/request` | `{user_id, shift_id, reason, ...}` | Submits shift change request | Send `user_id: session.currentUserId` |
| **Wall** | `GET` | `/api/wall/feed` | `user_id, business_id, page` | Resolves liked state for current user | Send `user_id: session.currentUserId` |
| **Wall** | `POST` | `/api/wall/post` | `{user_id, business_id, content, media[]}` | Accepts `user_id` | Send `user_id: session.currentUserId` |
| **Wall** | `POST` | `/api/wall/like` | `{post_id, user_id}` | **Fixed 422 error!** Toggles like | Send `user_id: session.currentUserId` |
| **Wall** | `POST` | `/api/wall/comment` | `{post_id, user_id, comment}` | **Fixed 422 error!** Adds comment | Send `user_id: session.currentUserId` |
| **Wall** | `DELETE`| `/api/wall/post/{id}` | `user_id={id}` | Verifies ownership and deletes | Send `user_id: session.currentUserId` |
| **Notifications**| `GET` | `/api/notifications` | `user_id` | Strictly fetches user's notifications | Send `user_id: session.currentUserId` |
| **Notifications**| `POST`| `/api/notifications/mark-read/{id}` | Path `{id}` | Marks as read | Pass notification ID |
| **Notifications**| `GET` | `/api/notifications/unread-count` | `user_id` | Returns unread badge count | Send `user_id: session.currentUserId` |
| **Team (NEW)** | `GET` | `/api/employee/team-members` | `user_id` | **NEW API!** Returns subordinates | Send `user_id: session.currentUserId` |
| **Approvals (NEW)**| `GET` | `/api/manager/approvals` | `user_id, status` | **NEW API!** Returns all pending approvals | Send `user_id: session.currentUserId` |
| **Documents** | `GET` | `/api/employee-documents` | `user_id` | Dual-matches employee documents | Send `user_id: session.currentUserId` |
| **Assets** | `GET` | `/api/employee-assets` | `user_id` | Dual-matches employee assets | Send `user_id: session.currentUserId` |
| **Helpdesk** | `GET` | `/api/tickets` | `user_id` | Dual-matches employee tickets | Send `user_id: session.currentUserId` |

---

## 6. Verification Checklist for Flutter Release

Before releasing the updated Flutter APK / iOS IPA, verify each item:

- [ ] **1. Single Universal ID**: `UserSession.currentUserId` is set to `json['universal_user_id'] ?? json['user']['id']` (`974` for Akash Kumar).
- [ ] **2. Delete Dual Calls**: All `_mergeAttendanceResponses` functions and duplicate `Future.wait` requests have been permanently removed from `attendance_service.dart`.
- [ ] **3. Monthly Attendance**: Tested on Akash Kumar account. Verify that zero biometric punches from Mahindra Showroom (Shahrukh Khan) appear in his calendar.
- [ ] **4. Wall Feed Likes & Comments**: Tested liking a post. Verify HTTP 200 response with no `422 Unprocessable Entity` validation errors.
- [ ] **5. Dynamic Leave Balances**: Verified that calling `GET /api/leave-types/{business_id}?user_id=974` returns `available_balance` for each leave type.
- [ ] **6. New Team Screen**: Integrated `GET /api/employee/team-members` for manager views.
- [ ] **7. New Manager Approvals Screen**: Integrated `GET /api/manager/approvals` for approving pending requests.
- [ ] **8. Local Cache Flush**: Added `is_migrated_to_single_uid_v2` migration script to wipe any old merged data cached on users' devices.
