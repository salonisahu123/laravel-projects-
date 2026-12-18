# PingHR / Somya HRMS — Complete End-to-End User & Setup Guide
### A Step-by-Step Implementation Manual for New Businesses and HR Administrators

---

## Welcome to PingHR!

Welcome to your comprehensive Human Resource Management System (HRMS). This guide is written specifically for you as an HR Manager, Administrator, or Business Owner. Even if you have never used an HRMS before, following this step-by-step roadmap will ensure your company is set up smoothly, your biometric machines sync flawlessly, your employees are onboarded with zero errors, and your daily attendance and payroll workflows run on autopilot.

---

## System Overview & Mental Model: "The Golden Rule of Prerequisites"

An HRMS works like building a house: you cannot put a roof (employees and punches) before you build the foundation (departments, shifts, and policies).

```
   ┌────────────────────────────────────────────────────────┐
   │ 1. Switch / Select Your Active Business                │
   └───────────────────────────┬────────────────────────────┘
                               ▼
   ┌────────────────────────────────────────────────────────┐
   │ 2. Master Setup (Locations, Depts, Designations)       │
   └───────────────────────────┬────────────────────────────┘
                               ▼
   ┌────────────────────────────────────────────────────────┐
   │ 3. Attendance & Leave Policies (Shifts, Weeks-off)     │
   └───────────────────────────┬────────────────────────────┘
                               ▼
   ┌────────────────────────────────────────────────────────┐
   │ 4. Salary & Statutory Setup (Components, ESI/EPF)      │
   └───────────────────────────┬────────────────────────────┘
                               ▼
   ┌────────────────────────────────────────────────────────┐
   │ 5. Biometric Machine Setup (Add Device Serial Number)  │
   └───────────────────────────┬────────────────────────────┘
                               ▼
   ┌────────────────────────────────────────────────────────┐
   │ 6. Employee Onboarding (Single Add or Excel Bulk)      │
   └───────────────────────────┬────────────────────────────┘
                               ▼
   ┌────────────────────────────────────────────────────────┐
   │ 7. Bulk Profile & Biometric Code Mapping               │
   └───────────────────────────┬────────────────────────────┘
                               ▼
   ┌────────────────────────────────────────────────────────┐
   │ 8. Daily Operations (Live Punches, Leaves, Reports)    │
   └────────────────────────────────────────────────────────┘
```

---

## Phase 1: Activate & Switch to Your Business

Before configuring anything, you must make sure you are working inside the correct business profile.

1. **Check Top Bar / Sidebar:**
   - Look at the top-left or top-profile menu. You will see your active business name (e.g., *Mahindra Showroom Bhopal* or *Stellar Auto*).
2. **Switch Business (If Multi-Company):**
   - Click your avatar / business dropdown and select the newly created business.
   - **Why this matters:** Every department, employee, shift, and punch belongs strictly to the active business. Always confirm your company name before entering data.

---

## Phase 2: Master Organization Setup (Foundation)

Navigate to: **Sidebar ➔ Setup ➔ Master Setup**

Before you can add a single employee, the system needs to know *where* they sit and *what* their job is. Complete these in order:

### Step 2.1: Business Units
- **Path:** `Setup ➔ Master Setup ➔ Business Units`
- **Purpose:** Represents your major legal entities or business divisions (e.g., *Automobile Sales*, *Service Division*, *Corporate Office*).
- **Action:** Click **+ Add Business Unit**, enter the Unit Name and Code, then Save.

### Step 2.2: Locations (Branch / Showroom)
- **Path:** `Setup ➔ Master Setup ➔ Locations`
- **Purpose:** Your physical showroom, warehouse, or factory addresses (e.g., *Bhopal Main Showroom*, *Indore Workshop*).
- **Action:** Click **+ Add Location**, enter the Branch Name, Address, City, State, and PIN Code.
- *Pro-Tip:* Make sure the State is correct, as State determines Professional Tax (PT) and Holiday rules later.

### Step 2.3: Departments
- **Path:** `Setup ➔ Master Setup ➔ Departments`
- **Purpose:** Functional teams (e.g., *Sales*, *Service*, *Finance & Accounts*, *HR & Admin*, *Customer Support*).
- **Action:** Click **+ Add Department**, specify the Name and Department Code (e.g., `DEPT-SALES`).

### Step 2.4: Designations (Job Titles)
- **Path:** `Setup ➔ Master Setup ➔ Designation`
- **Purpose:** Employee positions (e.g., *Showroom Manager*, *Sales Executive*, *Master Technician*, *Billing Executive*).
- **Action:** Click **+ Add Designation**, enter the Title and select the corresponding department.

### Step 2.5: Cost Centers & Grades (Optional but Recommended)
- **Path:** `Setup ➔ Master Setup ➔ Cost Centers` & `Grades`
- **Purpose:** For budgeting and pay grading (e.g., *Grade A - Senior Executive*, *Cost Center 101*).

---

## Phase 3: Attendance, Shift & Leave Policies Setup

Navigate to: **Sidebar ➔ Setup ➔ Attendance**

This module tells the software when employees should work, how late arrivals are calculated, and what leaves they can take.

### Step 3.1: Work Shifts (Timings)
- **Path:** `Setup ➔ Attendance ➔ Work Shifts`
- **Action:** Click **+ Add Shift**.
- **Configure:**
  - **Shift Name:** e.g., *General Shift*, *Morning Shift*, *Showroom 10-to-7*.
  - **Shift Timings:** Start Time (e.g., `09:30 AM`) and End Time (e.g., `06:30 PM`).
  - **Break Duration:** e.g., `60 minutes`.
  - **Minimum Hours for Half Day:** e.g., `4 hours 30 mins`.
  - **Minimum Hours for Full Day:** e.g., `8 hours`.

### Step 3.2: Time Rules & Grace Periods
- **Path:** `Setup ➔ Attendance ➔ Time Rules`
- **Configure:**
  - **Late Coming Grace Time:** e.g., `15 minutes` (Employees punching up to 09:45 AM will not be penalized).
  - **Early Leaving Grace Time:** e.g., `10 minutes`.
  - **Half Day Cutoff:** Arrival after 11:00 AM automatically counts as Half Day.

### Step 3.3: Shift Policies (Assignment Rules)
- **Path:** `Setup ➔ Attendance ➔ Shift Policies`
- **Purpose:** Bundles the shift timings and rules into a policy that is assigned to employees.
- **Action:** Create a policy (e.g., *Showroom Standard Policy*) and attach your default *Work Shift*.

### Step 3.4: Week-off Policies
- **Path:** `Setup ➔ Attendance ➔ Week Off Policies`
- **Purpose:** Defines which days are non-working days.
- **Options:**
  - *Standard Weekly Off:* Every Sunday.
  - *Alternating Off:* 2nd and 4th Saturday Off, Every Sunday Off.
  - *Rotational Off:* For retail showroom staff who take Tuesdays or Wednesdays off instead of Sunday.

### Step 3.5: Leave Types & Leave Policies
- **Path:** `Setup ➔ Attendance ➔ Leave Types` & `Leave Policies`
- **Action 1 (Leave Types):** Create types such as:
  - `CL` (Casual Leave) - e.g., 12 days/year.
  - `SL` (Sick Leave) - e.g., 8 days/year.
  - `EL / PL` (Earned / Privilege Leave) - e.g., 15 days/year.
- **Action 2 (Leave Policies):** Define whether unutilized leaves carry forward, lapse at year-end, or can be encashed.

### Step 3.6: Holiday Calendar
- **Path:** `Setup ➔ Attendance ➔ Holidays`
- **Action:** Add company-paid holidays for the calendar year (e.g., *Republic Day - Jan 26*, *Diwali*, *Eid*, *Independence Day - Aug 15*). Assign them to your Location.

---

## Phase 4: Salary, Components & Statutory Setup

Navigate to: **Sidebar ➔ Setup ➔ Salary & Statutory**

Configure how salaries and legal compliances operate before running payroll.

### Step 4.1: Salary Components & Deductions
- **Path:** `Setup ➔ Salary ➔ Components`
- **Earning Components:** Basic Salary, HRA (House Rent Allowance), Conveyance, Special Allowance.
- **Deduction Components:** Provident Fund (PF), ESIC, Professional Tax, TDS/Income Tax, Loan EMI.

### Step 4.2: Salary Structure
- **Path:** `Setup ➔ Salary ➔ Salary Structure`
- **Action:** Define your standard structure (e.g., *Gross = Basic 50% + HRA 30% + Special 20%*).

### Step 4.3: Statutory Compliance (EPF / ESI / PT)
- **Path:** `Setup ➔ Statutory`
- **EPF Settings:** Set employer and employee rates (typically 12% with wage ceiling ₹15,000).
- **ESI Settings:** Set standard rates (Employee 0.75%, Employer 3.25% for gross salary under ₹21,000).
- **Professional Tax (PT):** Configure tax slabs according to your state (e.g., Madhya Pradesh, Maharashtra, Karnataka).

---

## Phase 5: Biometric Machine Integration (Hardware Setup)

This connects your physical biometric / face-recognition machine (e.g., ZKTeco, SpeedFace-V3L, Bio-Mini) directly to the cloud system.

### Step 5.1: Register Device in HRMS
1. Navigate to **Sidebar ➔ Setup ➔ Integration ➔ Biometric Sync** (or **Biometric Devices**).
2. Click **+ Add Device**.
3. Fill in the device details:
   - **Device Name:** e.g., *Main Entrance SpeedFace* or *Workshop Biometric*.
   - **Serial Number / Sync Code:** Must match the exact Serial Number printed on the machine back label or device menu (e.g., `CRJP231160049`).
   - **Location:** Select the location created in Phase 2.
4. Click **Save**.

### Step 5.2: Configure the Biometric Machine (ADMS / Cloud Server Settings)
Go to the physical machine on your premises:
1. Press the **M/OK** button on the machine to open the Admin Menu.
2. Go to **Comm. (Communication) ➔ Cloud Server / ADMS / Web Server Settings**.
3. Configure the following:
   - **Server Address / Domain:** Enter `somya.acttconnect.com` (or your static IP address).
   - **Server Port:** Enter `443` (for HTTPS) or `80` (for HTTP).
   - **Enable Domain Name:** Turn **ON** (Yes) if using the domain URL.
   - **Enable Proxy:** OFF (No).
4. Save and reboot the machine.
5. Once connected, the cloud server icon on the machine screen turns green/active. The machine will now push every face/finger punch instantly to your HRMS server!

---

## Phase 6: Employee Onboarding

Now that your foundation and policies are ready, you can add your staff. You can add them one by one or in bulk using Excel.

### Option A: Adding a Single Employee
1. Navigate to **Sidebar ➔ All Employees** (or **Onboarding ➔ Add Employee**).
2. Click **+ Add Employee**.
3. Enter the Core Details:
   - **Employee Code:** e.g., `EMP001` or `MSO243`.
   - **Full Name:** First Name, Middle Name, Last Name.
   - **Official Email & Mobile Number:** Required for mobile app and login credentials.
   - **Date of Joining & Date of Birth.**
   - **Work Profile:** Select the *Business Unit*, *Location*, *Department*, and *Designation*.
   - **Policies:** Select the *Shift Policy* and *Week-off Policy*.
4. Click **Save & Complete**.

### Option B: Bulk Excel Import (Recommended for 10+ Employees)
1. Navigate to **Sidebar ➔ Bulk Updates ➔ Employee Import** (`/bulk-upload`).
2. Click **Download Sample Excel Template**.
3. Open the file in Excel and fill in the columns:
   - Employee Code, Name, Email, Phone, Gender, Joining Date.
   - Exact names of Department, Designation, and Location (must match Phase 2).
4. Save the file and upload it on the same page.
5. The system validates and registers all employees simultaneously.

---

## Phase 7: Biometric Code Linking (Critical Step)

> **IMPORTANT:** In biometric machines, every employee is registered with a machine **User ID / PIN** (e.g., `MSO243`, `101`, or `243`). For punches to show under the correct employee, their machine code must be linked in PingHR!

### How to link Biometric Codes:
1. Navigate to **Sidebar ➔ Bulk Updates ➔ Biometric Codes** (`/bulk/biometric`).
2. You will see a list of all employees in your business with their Employee Code and Current Biometric Code.
3. In the **Biometric Code** box next to each employee, enter their exact machine User ID / PIN:
   - *Example:* If employee *Pooja Sharma* has employee code `MSO243` and punches on the machine as `MSO243`, enter `MSO243`.
   - *Example:* If *Rajesh Patel* punches on the machine as User ID `105`, enter `105`.
4. Click **Save Biometric Codes**.

*(Self-Healing Feature Note: PingHR has intelligent fallback matching. Even if you miss mapping, the system automatically attempts to match by Employee Code and synchronizes the record!)*

---

## Phase 8: Daily Attendance Operations & Monitoring

Once employees start punching on the machine, HR administrators can manage attendance in real-time.

### Step 8.1: Live Daily Punches Monitor
- **Path:** **Sidebar ➔ Attendance ➔ Daily Punches** (`/business/setup/attendance/daily-punches`)
- **Key Features:**
  - **Live Sorting:** By default, rows are sorted by **Recent Punches**, meaning the person who just punched seconds ago appears right at row #1 at the top of your screen!
  - **Late Arrival Indicators:** Any employee arriving after the shift start + grace time shows an orange **"Late by XX min"** badge.
  - **Punch Inspection:** Click the **Punch Details** button on any employee row to open a full breakdown showing:
    - First In Time & Last Out Time.
    - Total Work Duration.
    - Specific biometric machine name used for each punch.

### Step 8.2: Daily Attendance Summary
- **Path:** **Sidebar ➔ Attendance ➔ Daily Attendance**
- Shows total Present, Absent, Half Day, On Leave, and Late count for the entire company.
- Allows HR to filter by Department or Location.

### Step 8.3: Manual Attendance (Outdoor / Forgot to Punch)
- **Path:** **Sidebar ➔ Attendance ➔ Manual Attendance**
- If an employee was on client site, fieldwork, or the device was offline:
  - Select Employee, Date, In-Time, Out-Time, and Reason (e.g., *Client Meeting*).
  - Click Submit to mark them present with an administrative audit tag.

### Step 8.4: Shift Roster (For Rotational Shifts)
- **Path:** **Sidebar ➔ Attendance ➔ Shift Roster**
- If your showroom or workshop operates on changing shifts (e.g., Morning Shift this week, Evening Shift next week), use the monthly grid to switch employee shifts by date.

---

## Phase 9: Leave Management & HR Approvals

Employees can request leaves and attendance corrections through the system or mobile portal, and HR/Managers review them here.

### Step 9.1: Reviewing Employee Requests
- **Path:** **Sidebar ➔ HR Management ➔ Requests**
- **Types of Requests:**
  - **Leave Applications:** Employee requests 2 days Casual Leave.
  - **Attendance Regularization:** Employee punched in on time but forgot to punch out; requests punch correction.
  - **Comp-off Requests:** Employee worked on Sunday and requests an alternate compensatory day off.
- **Action:** Review reason, check leave balance, and click **Approve** or **Reject**.

### Step 9.2: Leave Corrections & Adjustments
- **Path:** **Sidebar ➔ Leave Management ➔ Leave Correction**
- Allows HR to directly credit, debit, or adjust leave balances (e.g., adding annual leave quotas).

---

## Phase 10: Pre-Payroll Data Capture & Monthly Processing

Before running payroll at the end of the month, input any monthly variable changes.

Navigate to: **Sidebar ➔ Data Capture**

| Module | What to enter here |
|---|---|
| **Salary - Variable** (`/capture/salaryvariable`) | Monthly sales performance incentives, showroom target bonuses, special rewards. |
| **Deductions** (`/capture/deductionvariable`) | Advance salary recovery, loss/damage penalty, uniform deductions. |
| **OT / Extra Hours** (`/capture/othours`) | Overtime hours logged by workshop or service technicians. |
| **Loans** (`/capture/loans`) | Employee company loans, monthly EMI deduction schedules. |
| **Income Tax / TDS** (`/capture/tds`) | Monthly TDS tax deductions based on employee tax regime. |

---

## Phase 11: Reports & Compliance Export

Navigate to: **Sidebar ➔ Reports**

At month-end, download your official management records:
1. **Attendance Register / Form 25:** Complete monthly 1-to-31 attendance muster roll.
2. **Punch In/Out Detailed Report:** Chronological record of all machine logs for compliance audits.
3. **Leave Summary Report:** Opening balance, availed leaves, and closing balance per employee.
4. **Salary Pre-Processing Sheet:** Combines total payable days, OT hours, variable pay, and deductions ready for final payout.

---

## Quick Reference Setup Checklist

Print or keep this checklist handy whenever setting up a new business branch or showroom:

- [ ] **Step 1:** Select active business in top switcher.
- [ ] **Step 2:** Create Business Units (`Setup ➔ Master`).
- [ ] **Step 3:** Create Office / Showroom Locations (`Setup ➔ Master`).
- [ ] **Step 4:** Create Departments (`Setup ➔ Master`).
- [ ] **Step 5:** Create Designations (`Setup ➔ Master`).
- [ ] **Step 6:** Create Work Shifts with timings (`Setup ➔ Attendance`).
- [ ] **Step 7:** Set Time Rules & Grace Minutes (`Setup ➔ Attendance`).
- [ ] **Step 8:** Create Shift Policy & Week-off Policy (`Setup ➔ Attendance`).
- [ ] **Step 9:** Add Leave Types & Public Holiday list (`Setup ➔ Attendance`).
- [ ] **Step 10:** Add Biometric Machine with Serial Number (`Setup ➔ Integration`).
- [ ] **Step 11:** Set machine ADMS server to `somya.acttconnect.com:443`.
- [ ] **Step 12:** Add employees (Manual or Excel Bulk Upload).
- [ ] **Step 13:** Assign machine User IDs in **Bulk Biometric Codes**.
- [ ] **Step 14:** Verify live punches on **Attendance ➔ Daily Punches**.
- [ ] **Step 15:** Review approvals in **HR Management ➔ Requests**.

---
*Document Version: 2.0 (English Edition) — Generated for PingHR / Somya HRMS Administrators*
