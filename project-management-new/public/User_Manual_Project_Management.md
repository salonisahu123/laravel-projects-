# 📘 Comprehensive User Manual & Role Guide
### Project Management & Multi-Tenant ERP Platform

---

## 📌 1. System Overview & Architecture

This platform is a unified **Multi-Tenant Project Management, CRM, Collaboration, and Service Desk Suite**. It empowers organizations to seamlessly manage leads, quotations, projects, deliverables, employees, and clients across isolated company environments or under a global corporate view.

```mermaid
flowchart TD
    SA["🌐 Super Admin (ADM)<br/>Master View & Multi-Company Control"] --> CA["🏢 Company / Tenant Admin (COM)<br/>ACT T CONNECT / Company Workspace"]
    CA --> EMP["👨‍💻 Employees (EMP)<br/>Execution, Tasks, Timesheets, Plans"]
    CA --> CLI["🤝 Clients (CLI)<br/>Client Portal, Deliverables, Support"]
    EMP <-->|"Real-Time Project Chat & Tickets"| CLI
```

### Core System Pillars
1. **Multi-Tenant Scoping:** Full workspace isolation between different companies (e.g., ACT T CONNECT, Tech Nova Solutions) with a single-click Company Switcher for authorized administrators.
2. **CRM & Lead Conversion:** End-to-end lead tracking, automated quotations with GST calculations, and one-click opportunity conversion.
3. **Project Delivery Workspace:** Agile/Waterfall tracking with Deliverables, Dev Modules, QA Test Cases, Mobile Screens, Branding Kits, and Git Log sync.
4. **Employee Productivity & Governance:** Timesheets, Weekly/Monthly Plan reviews, Day/Week/Month/Year activity audits, and dynamic performance scoring.
5. **Client Portal Experience:** Dedicated transparency dashboard for clients to review deliverables, monitor milestones, chat with assigned engineers, and raise support tickets.

---

## 👑 2. Super Admin (`ADM`) Guide

> **Important:** **Super Admin (`ADM`)** holds complete, unconstrained administrative authority across the entire application, all company workspaces, security parameters, and databases.

### 2.1 Login & Company Workspace Switcher
- **Login Credentials:** Access via the official admin portal using registered Super Admin credentials.
- **Top Header Company Switcher (`#tenantSwitcherBtn`):**
  - **Global View (Master View):** Select `All Companies (Global View)` to view consolidated aggregate metrics, all projects (111+), all leads (541+), and all employees across all registered companies.
  - **Company-Specific Scope:** Select a specific company (e.g. `ACT T CONNECT [COM0001]`). The entire application dynamically filters all data, metrics, permissions, and workloads strictly to that selected tenant.

### 2.2 Core Responsibilities & How to Use
1. **Multi-Company Management:**
   - Navigate to `My Companies` from the sidebar.
   - View, create, and configure tenant companies (`Name`, `Company Code`, `Domain/Email`, `Status`).
2. **Global Dashboards & Live Performance Analytics:**
   - Filter real-time KPIs by **Weekly, Monthly, Yearly**, or specific month/year.
   - Review Average Performance Score, Period Completion Rate, On-Time Delivery percentages, and overdue tasks across departments.
3. **Role & Granular Permission Management:**
   - Navigate to `Access & Security` > `Role` and `Permission`.
   - Configure permissions for custom roles (Lead viewing, task assignment, credential view, client portal visibility toggles).
4. **Client & Confidential Contact Governance:**
   - Super Admin is the **only role** with unrestricted visibility to confidential client and employee contact details (personal email, phone numbers, and address).
5. **System Activity & Audit Log:**
   - Track every action performed in the system (status changes, project edits, task assignments, deletions) through the centralized `Activity` logging engine.

---

## 🏢 3. Company / Tenant Admin (`COM`) Guide

> **Note:** **Company Admin (`COM`)** manages an autonomous company branch (such as *ACT T CONNECT*). All data created by this role is automatically assigned to their respective `company_id`.

### 3.1 Organization Setup
1. **Departments & Teams:**
   - Navigate to `Organization` > `Department`. Create operational departments (e.g., *Development, Digital Marketing, Sales, QA, HR*).
   - Navigate to `Teams` to group employees under specialized squads.
2. **Staff Onboarding (Employees):**
   - Navigate to `Organization` > `Employee` > `Add Employee`.
   - Provide Employee Code, Department, Role, Email, Mobile, and system credentials.
   - Monitor employee work logs and activity history.

### 3.2 Sales & CRM Pipeline
1. **Lead Management:**
   - Navigate to `CRM & Sales` > `Leads`.
   - Add new leads manually or capture via forms. Set `Lead Source` (LinkedIn, Website, Referral) and `Lead Status` (New, Contacted, In Discussion).
   - Assign a **Lead Owner** (sales employee) to handle follow-ups.
2. **Quotation Generation:**
   - Navigate to `CRM & Sales` > `Quotation` > `Create Quotation`.
   - Enter client name, contact, line items, and amount. The system automatically computes CGST/SGST/IGST.
   - Download the generated professional PDF quotation to share with prospective clients.
3. **Opportunities & Conversion:**
   - When a lead is finalized, convert it into an Opportunity (`lead_quotations`).

### 3.3 Project Lifecycle & Delivery
1. **Create Project:**
   - Navigate to `Work & Delivery` > `Projects` > `Add Project`.
   - Select Client, Project Category (*Development* or *Digital Marketing*), Start Date, Deadline, and assign team members.
2. **Project Workspace Hub (`/projects/{id}/workspace`):**
   - **Deliverables:** Define client-facing milestones, upload asset files, and set statuses (*Pending, In Review, Approved, Revision Requested*).
   - **Dev Modules:** Break down development into micro-modules with assignees and progress tracking.
   - **Test Cases:** QA team submits test suites, execution runs, and bug reports.
   - **Git Repositories:** Link GitHub/GitLab repository URLs to monitor code updates.
   - **Branding & Assets:** Upload logos, color palettes, fonts, and brand assets for the client.
   - **Project Credentials Vault:** Securely store project logins, staging URLs, and API keys with full history tracking.

---

## 👨‍💻 4. Employee (`EMP`) Guide

> **Tip:** Employees have a dedicated execution interface focused on assigned tasks, time tracking, daily planning, and team collaboration.

```mermaid
sequenceDiagram
    autonumber
    actor EMP as Employee
    participant P as Portal / Workspace
    participant TM as Team / Manager
    participant CLI as Client

    EMP->>P: Login & Check My Dashboard / My Tasks
    EMP->>P: Submit Weekly / Monthly Work Plan
    EMP->>P: Start Task -> Update status to "In Progress"
    EMP->>P: Log Timesheet hours at end of day
    EMP->>CLI: Communicate via Centralized Project Chat
    EMP->>P: Upload Deliverable / Dev Module for Review
    TM->>P: Approve Timesheet & Work Deliverable
```

### 4.1 Daily Workflow & Task Execution
1. **Personal Dashboard:**
   - View assigned projects, active tickets, pending tasks, and meeting schedules.
2. **Task Management:**
   - Navigate to `Work & Delivery` > `Task`.
   - View tasks assigned to you. Change status (*To Do* ➔ *In Progress* ➔ *Testing* ➔ *Completed*).
   - Attach files, add comments, and log exact execution remarks.
3. **Weekly / Monthly Plans:**
   - Navigate to `Weekly / Monthly Plans`.
   - Create your forward-looking roadmap for the week/month to give managers visibility into planned output.

### 4.2 Timesheets & Productivity Tracking
1. **Daily Timesheet Logging:**
   - Navigate to `Timesheet` > `Add Entry`.
   - Select Project, date, hours worked, and describe the specific tasks achieved.
   - Submit for manager approval.
2. **Activity & Self-Performance:**
   - In `Performance` or `My Profile` > `Activity Tab`, view your day-wise, week-wise, month-wise, and year-wise software activity logs.

### 4.3 Collaboration & Meetings
1. **Centralized WhatsApp-Style Chat:**
   - Access project chats from the top header or `Collaboration` > `Chats`.
   - Chat in real-time with team members. Share files, images, documents, and code snippets.
2. **Events & Meetings:**
   - Check `Events & Meetings` calendar. Join virtual conferences (Google Meet / Zoom) directly from the dashboard.

---

## 🤝 5. Client (`CLI` / `CLT`) Guide

> **Note:** Clients access a clean, branded, confidential **Client Portal**. They **cannot** view internal company discussions, private employee phone numbers, or other clients' information.

### 5.1 Portal Dashboard
- **Projects Overview:** View all ongoing, in-review, and completed projects contracted with the company.
- **Delivery Milestones:** Real-time visual progress bar tracking project completion rate.

### 5.2 Reviewing & Approving Deliverables
1. Navigate to the project workspace.
2. View completed deliverables, demo links, mobile screen mockups, and test results.
3. Click **Approve** to accept the milestone or click **Request Revision** with specific feedback notes.

### 5.3 Real-Time Project Chat
- Communicate directly with the assigned project management team and lead engineers via the secure client channel.
- Upload requirement documents, assets, and design feedback in one central thread.

### 5.4 Support Ticket Desk
1. **Submit Ticket:**
   - Navigate to `Ticket` > `Create Ticket`.
   - Select Project, Priority (*Low, Medium, High, Urgent*), and describe the query or bug.
2. **Track Progress:**
   - Monitor ticket status (*Pending*, *Assigned*, *In Progress*, *Resolved*, *Closed*).
   - Receive automated email notifications whenever an engineer updates the ticket status.

---

## 📊 6. Role Comparison & Permission Matrix

| Module / Feature | Super Admin (`ADM`) | Company Admin (`COM`) | Employee (`EMP`) | Client (`CLI`) |
| :--- | :---: | :---: | :---: | :---: |
| **Multi-Company Switcher** | ✅ Full Access | ❌ Own Company Only | ❌ Own Company Only | ❌ Own Portal Only |
| **Company Management** | ✅ Create / Edit / Delete | ❌ (Own Profile Only) | ❌ No Access | ❌ No Access |
| **CRM (Leads & Opportunities)**| ✅ Full Control | ✅ Company Leads | 🔒 Assigned Leads Only | ❌ No Access |
| **Quotations & GST PDF** | ✅ Full Control | ✅ Create & Export | 🔒 View Only (If Granted) | ❌ No Access |
| **Project Creation** | ✅ All Companies | ✅ Company Projects | 🔒 (If Permission Given) | ❌ No Access |
| **Project Workspace** | ✅ Full Oversight | ✅ Full Workspace Admin| ✅ Assigned Modules/Tasks | 👁️ Client Deliverables View |
| **Task Management** | ✅ All Tasks | ✅ Manage & Reassign | ✅ My Tasks / Team Tasks | 👁️ Milestone Tasks View |
| **Timesheets** | ✅ Global View | ✅ Review & Approve | ✅ Daily Log Submission | ❌ No Access |
| **Weekly / Monthly Plans** | ✅ Review All | ✅ Review & Approve | ✅ Submit & Update | ❌ No Access |
| **Centralized Chat** | ✅ Access All | ✅ Company Chats | ✅ Assigned Project Chats| ✅ Client Channel Only |
| **Helpdesk / Tickets** | ✅ Full Access | ✅ Company Tickets | ✅ Assigned Tickets | ✅ Raise & Track Own |
| **Confidential Contact Info** | ✅ Full Visibility | 🔒 Company Team View | 🔒 Names Only | 🔒 Names Only |
| **Performance Analytics** | ✅ Global KPIs | ✅ Company KPIs | ✅ Personal Scorecard | 👁️ Project Progress Only |

---

## 🔄 7. End-to-End Operational Workflow

```mermaid
flowchart LR
    A["1. Lead Captured<br/>(Sales / Marketing)"] --> B["2. Quotation Sent<br/>(GST & Pricing PDF)"]
    B --> C["3. Lead Converted<br/>(Opportunity Won)"]
    C --> D["4. Project Created<br/>(Client & Team Assigned)"]
    D --> E["5. Work Delivery<br/>(Tasks, Modules, Plans)"]
    E --> F["6. QA & Testing<br/>(Test Cases Verified)"]
    F --> G["7. Client Sign-Off<br/>(Deliverables Approved)"]
    G --> H["8. Support & SLA<br/>(Ticketing Desk)"]
```

### Best Practice Recommendations:
1. **For Super Admin:** Use the Header Switcher (`Top Header Switcher`) to switch to `ACT T CONNECT` for operational work, and toggle to `Global View` only when reviewing multi-company corporate reporting.
2. **For Company Admins:** Ensure every project has defined Deliverables and a linked Client account so the client portal can display live progress.
3. **For Employees:** Log timesheet hours at the end of every working day and submit weekly plans by Monday morning.
4. **For Clients:** Raise queries through the Ticket Desk for formal bug tracking and use Project Chat for quick clarifications.

---
*Document Version: 2.0 • Last Updated: November 2026 • © ACT T CONNECT Multi-Tenant Suite*
