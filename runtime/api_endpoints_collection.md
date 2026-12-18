# Somya HRMS App API Collection

This document contains a complete list of all the API endpoints used in the Somya HRMS mobile application, grouped by their respective functionalities.

### Base URL
`https://somya.acttconnect.com`

---

## 1. Auth & User Endpoints
- **Login:** `POST /api/employee/login`
- **Logout:** `POST /api/employee/logout`
- **Change Password:** `POST /api/employee/change-password`
- **Get User:** `GET /api/user`
- **Profile:** `GET /api/profile/{userId}`
- **Get Profile (Employee):** `GET /api/employee/profile/{userId}`
- **Update Profile:** `POST /api/employee-profile/{userId}`

## 2. Attendance & Punch Endpoints
- **Punch In:** `POST /api/punch-in`
- **Punch Out:** `POST /api/punch-out`
- **QR Punch:** `POST /api/qr-punch`
- **Face Punch In:** `POST /api/face-punch-in`
- **Face Punch Out:** `POST /api/face-punch-out`
- **Daily Attendance (Dashboard):** `GET /api/employee/daily-attendance`
- **Monthly Attendance (History):** `GET /api/employee/monthly-attendance`
- **Attendance (General):** `GET /api/attendance/{employeeId}`
- **Today Attendance (By ID):** `GET /api/today-attendance/{employeeId}`
- **Attendance Show:** `GET /api/attendance/show/{id}`
- **Missing Punch Request:** `POST /api/missing-punch-request`
- **Approved Missing Punch Request:** `GET /api/approved-missing-punch-request/{employeeId}`
- **Attendance Relaxation Request:** `POST /api/attendance-relaxation/request`
- **Attendance Relaxation Pending:** `GET /api/attendance-relaxation/pending/{employeeId}`
- **Attendance Relaxation Approved:** `GET /api/attendance-relaxation/approved/{employeeId}`

## 3. Biometric & Face Endpoints
- **Register Face:** `POST /api/employee/register-face`
- **Verify Face:** `POST /api/employee/verify-face`
- **Get Face:** `GET /api/employee/get-face/{userId}`
- **Biometric Sync:** `POST /api/biometric/sync`
- **iClock CData:** `POST /iclock/cdata`
- **iClock Get Request:** `GET /iclock/getrequest`

## 4. Leave & Holidays Endpoints
- **Leave Request:** `POST /api/leave/request`
- **Leave Employee:** `GET /api/leave/employee/{employeeId}`
- **Leave Approved:** `GET /api/leave/approved/{employeeId}`
- **Leave Rejected:** `GET /api/leave/rejected/{employeeId}`
- **Leave Types:** `GET /api/leave-types/{businessId}`
- **Leave Policies:** `GET /api/leave-policies/{businessId}`
- **Maternity Policy:** `GET /api/maternity-policy`
- **Update Maternity Policy:** `POST /api/maternity-policy/update`
- **Holidays:** `GET /api/holidays/{businessId}`

## 5. Shift Change Endpoints
- **Shift Change Request:** `POST /api/shift-change-request`
- **Shift Change Request List:** `GET /api/shift-change-request-list/{employeeId}`
- **Approved Shift Change List:** `GET /api/approved-shift-change-list/{employeeId}`

## 6. Documents & Assets Endpoints
- **Upload Employee Document:** `POST /api/employee-documents/upload`
- **Employee Documents:** `GET /api/employee-documents/{employeeId}`
- **Document Types:** `GET /api/document-types/{businessId}`
- **Employee Assets:** `GET /api/employee/assets/{userId}`
- **Employee Permissions:** `GET /api/employee/permissions/{userId}`

## 7. Dashboard, Notifications & Alerts
- **Dashboard Stats (Summary):** `GET /api/employee/dashboard-summary`
- **Mark Viewed:** `POST /api/employee/mark-viewed`
- **Notifications:** `GET /api/employee/notifications`
- **Read Notification:** `POST /api/employee/notifications/read`
- **Alerts Dashboard:** `GET /api/alerts/dashboard`
- **Alerts:** `GET /api/alerts`
- **Alerts Broadcast:** `POST /api/alerts/broadcast`
- **Alert Read:** `POST /api/alerts/{id}/read`
- **Alert Resolve:** `POST /api/alerts/{id}/resolve`
- **Alert Rules:** `GET /api/alert-rules`
- **Update Alert Rule:** `PUT/POST /api/alert-rules/{id}`

## 8. App Policies & Settings Endpoints
- **App Settings:** `GET /api/employee/app-settings`
- **HR Policies:** `GET /api/employee/hr-policies`
- **Get Policy:** `GET /api/app-policy`
- **Get App Share Link:** `GET /api/app-share-link`
- **Team Members:** `GET /api/employee/team-members`
- **Team Daily Attendance:** `GET /api/employee/team-attendance`
- **Manager Approvals:** `GET /api/manager-approvals`
- **Projects:** `GET /api/projects`

## 9. Company Wall / Feeds
- **Wall Feeds:** `GET /api/employee/wall/feed`
- **Wall Post:** `POST /api/employee/wall/post`
- **Wall Suggestions:** `GET /api/employee/wall/suggestions`
- **Wall Comment:** `POST /api/employee/wall/{postId}/comment`
- **Wall Like:** `POST /api/employee/wall/{postId}/like`
- **Wall Post By ID:** `GET /api/employee/wall/{postId}`
- **Wall Comment By ID:** `GET /api/employee/wall/comment/{commentId}`

## 10. Tickets & Helpdesk
- **Create Ticket:** `POST /api/employee/tickets/create`
- **My Raised Tickets:** `GET /api/employee/tickets/my-raised`
- **My Assigned Tickets:** `GET /api/employee/tickets/my-assigned`
- **My Closed Tickets:** `GET /api/employee/tickets/my-closed`
- **Ticket Categories:** `GET /api/employee/ticket-categories`
- **Ticket Departments:** `GET /api/employee/tickets/departments`
- **Ticket Details:** `GET /api/employee/tickets/{ticketId}`
- **Reply Ticket:** `POST /api/employee/tickets/{ticketId}/reply`
- **Ticket Status:** `POST /api/employee/tickets/{ticketId}/status`
- **Helpdesk Permission Request:** `POST /api/employee/helpdesk-permission/request`
- **Helpdesk Permission Status:** `GET /api/employee/helpdesk-permission/status`
