# 🎫 Ticket System — Complete End-to-End Flow Guide (Client & Admin Side)

> **System:** ACT T CONNECT — Project Management & Support Portal  
> **Scope:** Client Side (Raise, Track & Reply) + Admin / Employee Side (Assign, Work, Resolve & Close)

---

## 🔄 End-to-End Ticket Lifecycle Overview

```mermaid
flowchart TD
    A["Client Raises Ticket<br/>(Public Landing Page or Client Portal)"] --> B["Status: PENDING<br/>Unique ID TKT-YYYYMMDD-XXXXX + Auto-Acknowledgement Email"]
    B --> C["Admin Reviews & Assigns<br/>Select Department + Single/Group Engineers"]
    C --> D["Status: ASSIGNED<br/>Assignment Email Sent to Assigned Engineer(s)"]
    D --> E["Engineer Clicks 'Start' / 'In Progress'<br/>Response Time Recorded & Live Timer Starts"]
    E --> F["Status: IN PROGRESS<br/>Optional Status Email Sent to Client"]
    F --> G{"Communication & Troubleshooting"}
    G -->|"Client Correspondence Tab"| H["Official Email Reply <-> Client Tracking Portal"]
    G -->|"Internal Collaboration Tab"| I["Private Admin & Staff Chat (Hidden from Client)"]
    F --> J["Engineer / Admin Clicks 'Resolve'<br/>Total Resolution Time Calculated"]
    J --> K["Status: RESOLVED<br/>Resolution Email Sent (If Enabled)"]
    K --> L{"Admin / Creator Verification"}
    L -->|"Issue Fixed"| M["Click 'Close' + Closure Note<br/>Status: CLOSED"]
    L -->|"Issue Persists"| N["Click 'Reopen' + Reason<br/>Status returns to PENDING for Reassign"]
    N --> C
```

---

## 👤 PART 1: Client Side Flow (Ticket Kaise Raise Aur Track Karein)

Client do tareekon se ticket system use kar sakta hai: **Bina Login (Public Support Portal)** aur **Login Karke (Client Portal)**.

---

### Method A: Public Support Portal (Bina Login Ke)

#### Step 1: Ticket Raise Karna
1. Portal ki **Home / Landing Page** (`/`) open karein aur top navigation me **Support Desk** (`#raise-ticket`) par click karein.
2. **Raise a Ticket** form me details bharein:
   - **Client Name**, **Email**, aur **Mobile No**
   - **Project Name** (dropdown/input se select karein)
   - **Priority** (`Low`, `Average`, `High`)
   - **Subject** aur **Description** (issue ki poori detail)
   - **Attachment** *(Optional)*: Screenshot, PDF, DOC, DOCX, ya ZIP file (max **10 MB**).
3. **Submit Ticket** button par click karein.
4. **System Action**:
   - Ek unique Ticket ID generate hoti hai (jaise `TKT-20261205-XXXXX`) aur status **Pending** set hota hai.
   - Client ke registered email par **Auto-Acknowledgement Email** jata hai, jisme ek direct **Secure Tracking Link** hota hai.
   - Browser seedha live Ticket Tracking page (`/support/ticket/{ticket_id}`) par redirect ho jata hai.

#### Step 2: Existing Ticket Track Karna
1. Landing page par right side me **Track Existing Ticket** (`#track-ticket`) card par jayein.
2. Apna **Ticket ID** (`TKT-...`) aur **Registered Email** enter karein aur **Check Status** par click karein (ya email me aaye direct link par click karein).

#### Step 3: Live Progress Dekhna aur Reply Karna
Public Ticket Tracking page (`/support/ticket/{ticket_id}`) par client ko milta hai:
- **5-Step Live Progress Timeline**:  
  `1. Pending Review` ➔ `2. Assigned` ➔ `3. In Progress` ➔ `4. Resolved` ➔ `5. Closed`
- **Assigned Engineer(s)** ka naam aur **Resolved On** timestamp.
- **Conversation & Updates**: Client apni query aur support team ke sabhi official email replies ek thread me dekh sakta hai. *(Note: Internal staff/team chat client ko kabhi show nahi hoti).*
- **Revert / Reply to Technical Team**: Form ke through client naya message aur file attachment (`10 MB` tak) wapas support team ko bhej sakta hai.

---

### Method B: Logged-In Client Portal (`/ticket`)

1. Client apni credentials se **Login** (`/login`) karta hai aur sidebar me **Ticket** section open karta hai.
2. Naya ticket banane ke liye **Add Ticket** (`/ticket/create`) par click karein:
   - **Title**, **Department** (Client select karne par linked Projects load hote hain), **Project**, **Priority** (`Low`, `Medium`, `High`, `Critical`), **Email**, **Mobile**, **Subject**, **Attachment**, aur **Description** bharkar **Create Ticket** submit karein.
3. Client apni ticket list me status badge dekh sakta hai aur **View (👁️)** icon se `/ticket/{id}` open karke **Overview**, **Client Correspondence**, aur **Activity Audit Trail** check kar sakta hai.
4. Jab support team ticket ko **Resolved** mark karti hai, to ticket creator/owner ke paas **Close** ya **Reopen** karne ka option hota hai.

---

## 🛡️ PART 2: Admin & Team Side Flow (Assign, Work & Resolve Kaise Hoga)

---

### Step 1: Incoming Tickets Dekhna (`/ticket`)
- **Admin (`ADM`) / Company (`COM`) / All-Ticket Permission Staff** ko company ke sabhi incoming tickets (Public portal + Internal portal dono) `/ticket` list me dikhte hain.
- **Regular Employees** ko sirf wahi tickets dikhte hain jo unhone create kiye hon ya jo unhe (single ya group me) assign kiye gaye hon.
- Header me **Employee Filter** dropdown se kisi bhi staff ke tickets filter kiye ja sakte hain.

---

### Step 2: Admin Ticket Assign Karega (`Pending` ➔ `Assigned`)
1. `/ticket` table me jis ticket ka status **Pending** hai, uske **Change Status** column me **Assign** button par click karein *(ya Ticket Detail page `/ticket/{id}` ke banner me **Assign / Reassign** par click karein)*.
2. **Assign / Reassign Modal** open hoga:
   - **Department** select karein (matching department ke staff priority se upar dikhte hain aur har staff ke aage uska active ticket load count dikhta hai).
   - **Assign To Staff / Group** dropdown se ek ya **multiple engineers (Team/Group)** select karein (`Select All` / `Clear` shortcut bhi available hai).
   - **Submit** par click karein.
3. **System Action**:
   - Ticket status **`assigned`** ho jata hai aur client portal par status **`Assigned`** update ho jata hai.
   - Har assigned engineer ko automatic **Ticket Assignment Email** (`[New Ticket Assigned] #TKT-...`) aur direct ticket link milta hai.
   - **Activity Audit Trail** me assignment log record ho jata hai.

> 💡 **Note:** Agar ticket pehle se `assigned` ya `in_progress` me hai, to Admin **Reassign** button se engineers change ya naye members add kar sakta hai.

---

### Step 3: Assigned Engineer Kaam Start Karega (`Assigned` ➔ `In Progress`)
1. Jab engineer ko ticket mil jati hai, wo `/ticket` list me **Start** button *(ya `/ticket/{id}` par **In Progress** button)* par click karta hai.
2. Ek confirmation popup khulta hai:
   - **📧 Send Status Update Email to Client?** switch (by default ON).
   - **Client Update Note / Remark** *(Optional)*: Client ke email me bhejne ke liye update note likh sakte hain.
3. Confirm karne par:
   - Status **`in_progress`** ho jata hai.
   - System `started_at` timestamp aur **Response Time** (creation se start hone tak ke minutes) calculate kar leta hai, aur detail page par **Live Timer** chalne lagta hai.
   - Agar email toggle ON hai, to client ko turant status update email + remark chala jata hai.

---

### Step 4: Troubleshooting & Communication (`/ticket/{id}`)
Ticket detail page (`/ticket/{id}`) par team ke liye 4 tabs hote hain:
1. **Overview & Specifications**: Client ki query, attached file download, metadata, closure note, aur reopen reason.
2. **Client Correspondence (Official Email Thread)**:
   - Yahan se sirf **Admins aur Assigned Engineers** client ko official email reply (with subject & attachment) bhej sakte hain.
   - Bheja gaya reply client ke email inbox me bhi jata hai aur Client Tracking Portal par bhi sync hota hai.
3. **Internal Team Collaboration (Private WhatsApp-Style Chat)**:
   - Ye tab **sirf Admins aur Employees** ko dikhta hai (**Clients ko kabhi nahi dikhta**).
   - Engineers aapas me (`@All Team` ya kisi specific colleague ko select karke) discussion aur files share kar sakte hain; target user ko real-time bell notification milti hai.
4. **Activity Audit Trail**: Ticket par hue har action (Create, Assign, Status Change, Email Reply, Internal Note) ka complete history log.

---

### Step 5: Engineer Ticket Resolve Karega (`In Progress` ➔ `Resolved`)
1. Kaam poora hone ke baad assigned engineer (ya Admin) **Resolve** button par click karta hai.
2. Confirmation popup me engineer **Client Update Note / Resolution Summary** likh kar **Send Status Update Email to Client?** toggle ON/OFF select karta hai aur confirm karta hai.
3. **System Action**:
   - Ticket status **`resolved`** ho jata hai aur `resolved_at` timestamp save hota hai.
   - System automatic **Total Resolution Time** (`started_at` se `resolved_at`) calculate karta hai.
   - Employee ki list me status ke aage **"Waiting for Admin"** badge show hone lagta hai, aur client ko resolution email (agar enabled ho) mil jata hai.

---

### Step 6: Admin Final Verification — Close ya Reopen (`Resolved` ➔ `Closed` / `Reopen`)
Ticket **`Resolved`** hone ke baad Admin (ya logged-in creator) verification karta hai:

- **Option A — Close Karna (Issue Fixed)**:
  1. **Close** button par click karein.
  2. **Close Ticket Modal** me final **Closure Reason / Remarks** likhein, **Send Email Notification to Client?** toggle choose karein, aur **Submit** karein.
  3. Status **`closed`** ho jata hai aur `closed_at` save ho jata hai.

- **Option B — Reopen Karna (Issue Abhi Baaki Hai)**:
  1. **Reopen** button par click karein.
  2. **Reopen Ticket Modal** me **Reopen Reason / Remarks** likhein, client notification toggle choose karein, aur **Submit** karein.
  3. Status wapas **`pending`** queue me chala jata hai (reopen reason ke sath) aur Admin ko **Reassign** button dikhne lagta hai taaki ticket dobara team ko assign ki ja sake.

---

## 📊 Quick Status & Role Matrix

| Status | Matlab | Kaun Action Leta Hai? | Agla Action / Button |
| :--- | :--- | :--- | :--- |
| **Pending** | Naya ticket aaya hai (ya reopen hua hai) | **Admin** | `Assign` / `Reassign` |
| **Assigned** | Engineer(s) ko ticket assign ho gayi | **Assigned Engineer** / Admin | `Start` / `In Progress` (ya `Reassign`) |
| **In Progress** | Engineer issue par kaam kar raha hai | **Assigned Engineer** / Admin | `Resolve` + Resolution Note |
| **Resolved** | Engineer ne fix kar diya, verification pending | **Admin** / Ticket Creator | `Close` ya `Reopen` |
| **Closed** | Ticket successfully verify aur close ho gayi | **Admin** | `Reopen` *(agar future me zaroorat ho)* |
