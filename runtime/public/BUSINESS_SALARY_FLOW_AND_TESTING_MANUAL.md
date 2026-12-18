# Somya HRMS / PingHR — Complete Business Salary & Payroll Flow Manual
## संपूर्ण बिजनेस सैलरी एवं पेरोल सेटअप, डेटा कैप्चर, प्रोसेसिंग, रिपोर्ट्स और एंड-टू-एंड टेस्टिंग गाइड

---

## 📌 दस्तावेज़ का उद्देश्य (Document Purpose)
यह गाइड किसी भी नए या मौजूदा बिजनेस के लिए **सैलरी और पेरोल (Payroll)** के संपूर्ण चक्र (End-to-End Lifecycle) को बुनियादी स्तर (Basic to Advanced) से समझाने के लिए तैयार की गई है। 

यदि यह दस्तावेज़ किसी नए HR एडमिनिस्ट्रेटर, बिज़नेस ओनर, सॉफ्टवेयर डेवलपर या QA/सॉफ्टवेयर टेस्टर को दिया जाए, तो वे बिना किसी बाहरी सहायता के:
1. पूरे बिज़नेस का सैलरी और अटेंडेंस सेटअप कर सकेंगे।
2. दैनिक और मासिक डेटा को कैप्चर और वेरीफाई कर सकेंगे।
3. सैलरी का सटीक गणित (Calculation Formula) समझकर पेरोल प्रोसेस कर सकेंगे।
4. सभी आवश्यक रिपोर्ट्स (सैलरी रजिस्टर, पे-स्लिप, बैंक ट्रांसफर शीट, PF/ESI/PT) डाउनलोड कर सकेंगे।
5. दिए गए टेस्ट केसेस (QA Test Cases) के आधार पर पूरे मॉड्यूल की त्रुटिहीन (Bug-free) टेस्टिंग कर सकेंगे।

---

## 🏗️ सम्पूर्ण पेरोल फ्लो का आर्किटेक्चर (System Workflow Diagram)

```mermaid
flowchart TD
    subgraph PHASE_1 [चरण 1: फाउंडेशन व मास्टर सेटअप]
        A[सक्रिय बिजनेस चुनें<br/>Active Business] --> B[मास्टर संरचना बनाएं<br/>Locations, Dept, Designation]
        B --> C[अटेंडेंस नीतियां<br/>Shifts, Time Rules, Week Off]
        C --> D[अवकाश नीतियां<br/>Leave Types, Holidays]
        D --> E[वैधानिक व सैलरी सेटअप<br/>EPF, ESI, PT, LWF, Salary Structures]
    end

    subgraph PHASE_2 [चरण 2: कर्मचारी ऑनबोर्डिंग व सैलरी मैपिंग]
        E --> F[कर्मचारी जोड़ें<br/>Onboarding Single / Bulk Excel]
        F --> G[बायोमेट्रिक कोड लिंक करें<br/>Bulk Biometric Mapping]
        G --> H[बैंक व पहचान पत्र<br/>Bank A/C, IFSC, PAN, UAN, ESIC]
        H --> I[सैलरी स्ट्रक्चर व CTC असाइन करें<br/>Salary Revisions / CTC]
    end

    subgraph PHASE_3 [चरण 3: दैनिक व मासिक डेटा कैप्चर]
        I --> J[बायोमेट्रिक / लाइव पंच<br/>Daily Punches & Attendance]
        J --> K[अवकाश व अप्रूवल<br/>Leaves, Regularization, Overtime]
        K --> L[प्री-पेरोल वेरिएबल कैप्चर<br/>Incentives, Deductions, Loans, Extra Days]
    end

    subgraph PHASE_4 [चरण 4: सैलरी कैलकुलेशन इंजन]
        L --> M[पे-डेज कैलकुलेशन<br/>Payable Days = Present + WO + H + Paid Leaves]
        M --> N[ग्रॉस अर्निंग्स कैलकुलेशन<br/>Basic, HRA, Allowances, Incentives, OT]
        N --> O[कटौतियां कैलकुलेशन<br/>PF, ESI, PT, LWF, TDS, Advance, Loan EMI]
        O --> P[नेट सैलरी निर्धारण<br/>Net Salary = Gross Earnings - Total Deductions]
    end

    subgraph PHASE_5 [चरण 5: रिपोर्ट्स व डिस्बर्समेंट]
        P --> Q[सैलरी सारांश<br/>Salary Summary Report]
        P --> R[मास्टर सैलरी रजिस्टर<br/>Salary Register / Muster Roll]
        P --> S[कर्मचारी पे-स्लिप्स<br/>Payslips PDF & Bulk Email]
        P --> T[बैंक ट्रांसफर लेटर<br/>Bank Payout Advice / NEFT]
        P --> U[वैधानिक चालान रिपोर्ट्स<br/>PF, ESI, PT, LWF, Form 16, 24Q]
    end
```

---

## 📑 अनुक्रमणिका (Table of Contents)
1. **चरण 1: बिज़नेस मास्टर व फाउंडेशन सेटअप (Organization Master Setup)**
2. **चरण 2: अटेंडेंस, शिफ्ट और लीव पॉलिसी सेटअप (Attendance & Policy Setup)**
3. **चरण 3: सैलरी कॉम्पोनेंट, स्ट्रक्चर और स्टेट्यूटरी सेटअप (Salary & Statutory Setup)**
4. **चरण 4: कर्मचारी ऑनबोर्डिंग और सैलरी असाइनमेंट (Employee Onboarding & Salary Assignment)**
5. **चरण 5: डेटा कैप्चर मॉड्यूल (Data Capture: Punches, Leaves, Variables & Deductions)**
6. **चरण 6: सैलरी कैलकुलेशन इंजन (Salary Computation Formula & Logic)**
7. **चरण 7: पेरोल रिपोर्ट्स और डिस्बर्समेंट (Payroll Reports & Bank Transfer)**
8. **चरण 8: एंड-टू-एंड QA टेस्टिंग टेस्ट केसेस और चेकलिस्ट (Comprehensive Testing Manual)**

---

## चरण 1: बिज़नेस मास्टर व फाउंडेशन सेटअप (Organization Master Setup)

सैलरी बनाने से पहले सॉफ्टवेयर को यह जानना ज़रूरी है कि आपकी कंपनी की संरचना (Structure) क्या है।

### 1.1 सक्रिय बिजनेस चुनें (Switch / Select Active Business)
- **स्थान:** स्क्रीन के टॉप बार (Top Bar) पर बिज़नेस स्विच ड्रॉपडाउन।
- **विवरण:** HRMS मल्टी-कंपनी सपोर्ट करता है। यदि आपके पास कई कंपनियां (जैसे *Mahindra Showroom*, *Tata Motors Service*, *Head Office*) हैं, तो सुनिश्चित करें कि आप सही एक्टिव बिज़नेस में हैं।
- **डेटाबेस निर्भरता:** डेटाबेस में `business_id` सत्र (Session) से लिंक होता है।

### 1.2 बिजनेस यूनिट्स (Business Units)
- **नेविगेशन:** `Sidebar ➔ Setup ➔ Master Setup ➔ Business Units` (`/business/setup/master/business-units`)
- **कार्य:** मुख्य लीगल एंटिटी या डिवीज़न जोड़ें (जैसे: *Retail Sales Unit*, *Workshop & Service Unit*).
- **फ़ील्ड्स:** Unit Name, Unit Code, Address.

### 1.3 लोकेशन्स / शाखाएं (Locations)
- **नेविगेशन:** `Sidebar ➔ Setup ➔ Master Setup ➔ Locations` (`/business/setup/master/locations`)
- **कार्य:** कंपनी के भौतिक कार्यालय या शोरूम (जैसे: *Bhopal Main Branch*, *Indore Workshop*).
- **महत्व:** लोकेशन का **राज्य (State)** सही चुनना अनिवार्य है, क्योंकि **प्रोफेशनल टैक्स (PT)** और **लेबर वेलफेयर फंड (LWF)** राज्य के आधार पर तय होते हैं।

### 1.4 विभाग (Departments)
- **नेविगेशन:** `Sidebar ➔ Setup ➔ Master Setup ➔ Departments` (`/business/setup/master/departments`)
- **कार्य:** फंक्शनल विभाग जोड़ें (जैसे: *Accounts*, *Sales*, *Service*, *HR & Admin*).

### 1.5 पद / पदनाम (Designations)
- **नेविगेशन:** `Sidebar ➔ Setup ➔ Master Setup ➔ Designation` (`/business/setup/master/designations`)
- **कार्य:** कर्मचारियों के पद (जैसे: *Sales Executive*, *Floor Manager*, *Technician*).

### 1.6 कॉस्ट सेंटर व ग्रेड (Cost Centers & Grades)
- **नेविगेशन:** `Sidebar ➔ Setup ➔ Master Setup ➔ Cost Centers` & `Grades`
- **कार्य:** बजट ट्रैकिंग के लिए Cost Center (जैसे: *CC-101 Bhopal Sales*) तथा पे-ग्रेड (जैसे: *Grade A*, *Grade B*) जोड़ें।

---

## चरण 2: अटेंडेंस, शिफ्ट और लीव पॉलिसी सेटअप (Attendance & Policy Setup)

सैलरी का 80% हिस्सा इस बात पर निर्भर करता है कि कर्मचारी कितने दिन उपस्थित रहा। इसलिए अटेंडेंस नीतियां सही होना अति आवश्यक है।

### 2.1 कार्य शिफ्ट (Work Shifts)
- **नेविगेशन:** `Sidebar ➔ Setup ➔ Attendance ➔ Work Shifts` (`/business/setup/attendance/shifts`)
- **पैरामीटर्स:**
  - Shift Name (उदा. *General Shift 9:30 to 6:30*)
  - Start Time (09:30 AM) व End Time (06:30 PM)
  - Minimum Hours for Half Day (उदा. 4 घंटे 30 मिनट)
  - Minimum Hours for Full Day (उदा. 8 घंटे)
  - Break Duration (उदा. 60 मिनट)

### 2.2 टाइम रूल्स व ग्रेस पीरियड (Time Rules)
- **नेविगेशन:** `Sidebar ➔ Setup ➔ Attendance ➔ Time Rules` (`/business/setup/attendance/time-rules`)
- **कॉन्फ़िगरेशन:**
  - **Late Coming Grace Time:** 15 मिनट (09:45 AM तक कोई पेनल्टी नहीं).
  - **Early Going Grace Time:** 15 मिनट.
  - **Half Day Cutoff:** यदि कर्मचारी 11:30 AM के बाद आता है, तो स्वतः Half Day मार्क होगा.

### 2.3 शिफ्ट नीतियां (Shift Policies)
- **नेविगेशन:** `Sidebar ➔ Setup ➔ Attendance ➔ Shift Policies` (`/business/setup/attendance/shift-policies`)
- **कार्य:** बनाई गई शिफ्ट्स को एक नीति (Policy) में बांधकर कर्मचारियों को असाइन किया जाता है।

### 2.4 वीक-ऑफ नीतियां (Week Off Policies)
- **नेविगेशन:** `Sidebar ➔ Setup ➔ Attendance ➔ Week Off Policies` (`/business/setup/attendance/week-off-policies`)
- **विकल्प:**
  - *Standard Weekly Off:* हर रविवार (Sunday Off).
  - *Alternate Off:* दूसरा और चौथा शनिवार + प्रत्येक रविवार.
  - *Rotational Off:* शोरूम स्टाफ के लिए सोमवार या मंगलवार का साप्ताहिक अवकाश.

### 2.5 अवकाश प्रकार व लीव नीतियां (Leave Types & Policies)
- **नेविगेशन:** `Sidebar ➔ Setup ➔ Attendance ➔ Leave Types` & `Leave Policies`
- **अवकाश प्रकार:**
  - `CL` (Casual Leave) — 12 दिन प्रति वर्ष (Paid)
  - `SL` (Sick Leave) — 8 दिन प्रति वर्ष (Paid)
  - `EL / PL` (Earned / Privilege Leave) — 15 दिन (Encashable / Carry forward)
  - `LWP` (Leave Without Pay) — Unpaid / Absent

### 2.6 हॉलिडे कैलेंडर (Holiday Calendar)
- **नेविगेशन:** `Sidebar ➔ Setup ➔ Attendance ➔ Holidays` (`/business/setup/attendance/holidays`)
- **कार्य:** वर्ष के पेड राष्ट्रीय एवं धार्मिक अवकाश (26 जनवरी, 15 अगस्त, दिवाली आदि) जोड़ें और उन्हें संबंधित लोकेशन पर लागू करें।

### 2.7 स्ट्राइक और कम्प-ऑफ रूल्स (Strike & Comp Off Rules)
- **नेविगेशन:** `Sidebar ➔ Setup ➔ Attendance ➔ Strike Rules` & `Comp Off Rules`
- **कार्य:** लगातार 3 दिन लेट आने पर 0.5 दिन की सैलरी कटना (Late Strike Rule), या रविवार को काम करने पर वैकल्पिक छुट्टी (Compensatory Off) मिलना।

---

## चरण 3: सैलरी कॉम्पोनेंट, स्ट्रक्चर और स्टेट्यूटरी सेटअप (Salary & Statutory Setup)

यह पेरोल का मुख्य वित्तीय ढांचा (Financial Framework) है।

### 3.1 सैलरी कॉम्पोनेंट्स - अर्निंग्स (Salary Components)
- **नेविगेशन:** `Sidebar ➔ Setup ➔ Salary ➔ Components` (`/setup/salary/components`)
- **मानक कॉम्पोनेंट्स:**
  1. **Basic Salary:** मूल वेतन (आमतौर पर CTC का 40% से 50%). Unit Type: Fixed Amount / Daily / Monthly.
  2. **HRA (House Rent Allowance):** मकान किराया भत्ता (आमतौर पर बेसिक का 40% या 50%).
  3. **Conveyance Allowance:** यातायात भत्ता.
  4. **Special / Other Allowance:** अवशिष्ट भत्ता.
  5. **Medical / Uniform Allowance:** (वैकल्पिक).
- **फ्लैग्स (Flags):**
  - `Active`: चालू / बंद.
  - `Exclude from Gross Salary`: ग्रॉस सैलरी में जुड़े या नहीं.
  - `Hide in CTC Reports`: सीटीसी रिपोर्ट में छुपाएं.
  - `Not Payable`: गैर-भुगतान योग्य (Non-cash/Perquisite).

### 3.2 सैलरी कटौतियां (Salary Deductions)
- **नेविगेशन:** `Sidebar ➔ Setup ➔ Salary ➔ Deductions` (`/setup/salary/deductions`)
- **मानक कटौतियां:**
  - `PF` (Provident Fund - Employee Share)
  - `ESI` (Employee State Insurance)
  - `PT` (Professional Tax)
  - `LWF` (Labour Welfare Fund)
  - `TDS` (Income Tax)
  - `Salary Advance Recovery` (अग्रिम वेतन वसूली)
  - `Loan EMI` (ऋण की मासिक किस्त)
  - `Damage / Fine Penalty` (नुकसान या विलंब दंड)

### 3.3 सैलरी स्ट्रक्चर (Salary Structure)
- **नेविगेशन:** `Sidebar ➔ Setup ➔ Salary ➔ Salary Structure` (`/setup/salary/structures`)
- **कार्य:** घटकों का एक फॉर्मूला सेट (Structure) बनाना।
  - उदाहरण: *Standard Corporate Structure*
    - Basic = Gross का 50%
    - HRA = Basic का 40% (या Gross का 20%)
    - Conveyance = ₹1,600 (Fixed)
    - Special Allowance = शेष राशि (Balance Amount)

### 3.4 ओवरटाइम नीतियां (Overtime Policies)
- **नेविगेशन:** `Sidebar ➔ Setup ➔ Salary ➔ Overtime` (`/setup/salary/overtime`)
- **कार्य:** निर्धारित घंटों से अधिक कार्य करने पर OT रेट तय करना (जैसे: Hourly Rate = `Basic / 26 / 8 * 1.5` या `Double the normal wage`).

### 3.5 वैधानिक अनुपालन सेटअप (Statutory Compliance Settings)
- **नेविगेशन:** `Sidebar ➔ Setup ➔ Statutory`

#### A. EPF (कर्मचारी भविष्य निधि) Settings:
- **नेविगेशन:** `Setup ➔ Statutory ➔ EPF Settings` (`/business/setup/statutory/epf-settings`)
- **नियम:**
  - Employee Contribution: **12%**
  - Employer Contribution: **12%** (विभाजन: 8.33% EPS पेंशन + 3.67% PF)
  - EDLI (बीमा): **0.50%**
  - Wage Ceiling: मानक **₹15,000** (यदि वेतन ₹15,000 से अधिक है तो केवल ₹15,000 पर कटेगा, जब तक कि 'PF on Gross' या 'Above Ceiling' न चुना जाए).
  - **Component Mapping:** EPF Wage में कौन-कौन से कॉम्पोनेंट जुड़ेंगे (डिफ़ॉल्ट: *Basic + DA*).

#### B. ESI (कर्मचारी राज्य बीमा) Settings:
- **नेविगेशन:** `Setup ➔ Statutory ➔ ESI Settings` (`/business/setup/statutory/esi-settings`)
- **नियम:**
  - Gross Wage Ceiling: **₹21,000 प्रति माह** (यदि ग्रॉस ₹21,000 से अधिक है, तो ESI लागू नहीं होगा).
  - Employee Share: **0.75%** (ग्रॉस वेज का).
  - Employer Share: **3.25%** (ग्रॉस वेज का).
  - Component Mapping: ग्रॉस में शामिल सभी कैश कॉम्पोनेंट्स.

#### C. Professional Tax (PT) Settings:
- **नेविगेशन:** `Setup ➔ Statutory ➔ Professional Tax` (`/business/setup/statutory/ptax-settings`)
- **नियम:** राज्यवार स्लैब तय होते हैं (जैसे मध्य प्रदेश, महाराष्ट्र, कर्नाटक).
  - *उदा. मध्य प्रदेश:*
    - ₹0 से ₹18,750 मासिक = ₹0
    - ₹18,751 से ₹25,000 मासिक = ₹125/माह
    - ₹25,001 से अधिक = ₹208/माह (मार्च में ₹212)

#### D. Labour Welfare Fund (LWF):
- **नेविगेशन:** `Setup ➔ Statutory ➔ Labour Welfare Fund` (`/business/setup/statutory/lwf-settings`)
- **नियम:** राज्यवार कर्मचारी (उदा. ₹10 या ₹20) और नियोक्ता शेयर, जो अर्धवार्षिक या मासिक कटता है।

#### E. Income Tax (TDS / 24Q / Form 16):
- **नेविगेशन:** `Setup ➔ Statutory ➔ Income Tax` (`/business/setup/statutory/income-tax`)
- **नियम:** पुरानी (Old) या नई (New 115BAC) टैक्स रिजीम के स्लैब, 24Q चालान विवरण और फॉर्म 16 हेडर।

---

## चरण 4: कर्मचारी ऑनबोर्डिंग और सैलरी असाइनमेंट (Employee Onboarding & Salary Assignment)

फाउंडेशन और पॉलिसी तैयार होने के बाद कर्मचारियों को जोड़कर उनकी सैलरी फिक्स की जाती है।

### 4.1 कर्मचारी जोड़ना (Add Employee)
- **नेविगेशन:** `Sidebar ➔ All Employees ➔ + Add Employee` या `Bulk Updates ➔ Employee Import` (`/bulk-upload`)
- **अनिवार्य फ़ील्ड्स:**
  - Employee Code (उदा. `EMP101` या `MSO240`)
  - First Name, Last Name
  - Mobile Number, Email Address
  - Date of Joining (DOJ), Date of Birth (DOB)
  - Work Profile: Business Unit, Location, Department, Designation
  - Policies: Shift Policy, Week Off Policy

### 4.2 बायोमेट्रिक कोड मैपिंग (Biometric Code Linking)
- **नेविगेशन:** `Sidebar ➔ Bulk Updates ➔ Biometric Codes` (`/bulk/biometric`)
- **उद्देश्य:** बायोमेट्रिक मशीन में जो यूजर आईडी या पिन दर्ज है (उदा. `101` या `MSO240`), उसे सिस्टम के कर्मचारी से मैप करना। इसके बिना मशीन के पंच सही कर्मचारी के खाते में नहीं आएंगे!

### 4.3 बैंक और पहचान पत्र विवरण (Bank & Identity Setup)
- **नेविगेशन:** `Sidebar ➔ Bulk Updates ➔ Bank Details` (`/bulk-upload-bank`) या कर्मचारी प्रोफाइल `Profile ➔ Identity`
- **फ़ील्ड्स:**
  - Bank Name (उदा. *HDFC Bank*, *State Bank of India*)
  - Account Number (खाता संख्या)
  - IFSC Code (बैंक शाखा कोड)
  - PAN Number (TDS और टैक्स फाइलिंग के लिए अनिवार्य)
  - UAN Number (PF के लिए)
  - ESIC Number (ESI बीमा के लिए)
  - Aadhaar Number

### 4.4 कर्मचारी की सैलरी फिक्स करना (Salary Revision & CTC Assignment)
- **नेविगेशन (सिंगल प्रोफाइल):** `All Employees ➔ [कर्मचारी नाम] ➔ Salary Tab` (`/business/employee/profile/salary?id=X`)
- **नेविगेशन (बल्क):** `Sidebar ➔ Bulk Updates ➔ Salary` (`/bulk-upload-salary`)
- **स्टेप्स:**
  1. Click **+ Add Revision**.
  2. **Effective Date:** जिस महीने से लागू हो (जैसे: `2026-10-01`).
  3. **Salary Structure चुनें:** (उदा. *Standard Structure*).
  4. **CTC दर्ज करें:** (उदा. ₹30,000 प्रति माह).
  5. सिस्टम स्वतः कैलकुलेट करेगा:
     - Basic = ₹15,000
     - HRA = ₹6,000
     - Other Allowance = ₹9,000
     - PF Deduction = ₹1,800
     - ESI = ₹0 (चूंकि ग्रॉस > 21,000)
     - Net Salary = ₹28,000 लगभग.
  6. **Statutory Options चेकबॉक्स:**
     - `PF on Gross` (यदि बेसिक की जगह पूरे ग्रॉस पर PF काटना हो)
     - `PF above ceiling` (यदि ₹15,000 की लिमिट से ऊपर पूरी बेसिक पर 12% काटना हो)
     - `Do not deduct PF / ESI / PT` (यदि कर्मचारी छूट प्राप्त श्रेणी में है)
     - `PT State` व `LWF State` चुनें.
  7. **Save** पर क्लिक करें। सैलरी एक्टिव हो जाएगी।

---

## चरण 5: डेटा कैप्चर मॉड्यूल (Data Capture: Punches, Leaves, Variables & Deductions)

महीना खत्म होने पर पेरोल रन करने से ठीक पहले उस महीने के वास्तविक डेटा को कैप्चर किया जाता है।

### 5.1 दैनिक बायोमेट्रिक पंच और अटेंडेंस (Daily Punches)
- **नेविगेशन:** `Sidebar ➔ Attendance ➔ Daily Punches` (`/business/setup/attendance/daily-punches`)
- **विवरण:** मशीन से आए लाइव पंच यहां दिखते हैं। लेट आने पर **"Late by XX min"** का बैज दिखता है।
- **Punch Details Modal:** कर्मचारी का पहला इन-टाइम, आखिरी आउट-टाइम, और कुल कार्य घंटे प्रदर्शित होते हैं।

### 5.2 मैनुअल अटेंडेंस (Manual Attendance)
- **नेविगेशन:** `Sidebar ➔ Attendance ➔ Manual Attendance` (`/business/setup/attendance/manual`)
- **उद्देश्य:** यदि कर्मचारी फील्ड वर्क, ऑन-साइट मीटिंग में था या बायोमेट्रिक मशीन काम नहीं कर रही थी, तो HR सीधे उस दिन की अटेंडेंस मार्क कर सकता है।

### 5.3 मासिक अटेंडेंस ग्रिड व क्विक रिप्लेस (Monthly Attendance)
- **नेविगेशन:** `Sidebar ➔ Attendance ➔ Monthly Attendance` (`/business/setup/attendance/monthly`)
- **सुविधा:** पूरे महीने की 1 से 31 तारीख तक की मैट्रिक्स शीट दिखती है (P, A, HD, WO, H, L)।
- **Quick Replace:** बल्क में गलत मार्क हुए स्टेटस को ठीक कर सकते हैं (उदा. रविवार को Absent की जगह Week-Off में बदलना)।

### 5.4 लीव रिक्वेस्ट और रेगुलराइजेशन (Leave Requests & Corrections)
- **नेविगेशन:** `Sidebar ➔ HR Management ➔ Requests` (`/business/hr/requests`)
- **कार्य:** कर्मचारी द्वारा पोर्टल या मोबाइल ऐप से डाली गई छुट्टियों (Leaves) और छूटे हुए पंच (Missed Punch Regularization) को HR द्वारा **Approve** या **Reject** करना।

### 5.5 मासिक डेटा कैप्चर मॉड्यूल (Pre-Payroll Data Capture)
महीने के अंत में इन विशेष मॉड्यूल्स में एंट्री की जाती है:
**नेविगेशन:** `Sidebar ➔ Data Capture`

| मॉड्यूल | यूआरएल (URL) | क्या दर्ज किया जाता है | पेरोल पर प्रभाव |
|---|---|---|---|
| **Salary - Variable** | `/capture/salaryvariable` | मासिक इंसेंटिव, सेल्स कमीशन, परफॉर्मेंस बोनस, एरियर | ग्रॉस अर्निंग्स में जुड़ेगा (+) |
| **Salary - Units** | `/capture/salaryunits` | पीस रेट प्रोडक्शन यूनिट्स, ट्रेवल यूनिट्स | ग्रॉस अर्निंग्स में जुड़ेगा (+) |
| **Deductions** | `/capture/deductionvariable` | अग्रिम वेतन रिकवरी, यूनिफॉर्म चार्ज, नुकसान कटौती | कटौतियों में जुड़ेगा (-) |
| **OT / Extra Hours** | `/capture/othours` | तकनीशियन या कर्मचारियों के अतिरिक्त ओवरटाइम घंटे | ओवरटाइम वेतन के रूप में जुड़ेगा (+) |
| **Extra Days** | `/capture/extradays` | अवकाश के दिन किए गए अतिरिक्त कार्य दिवस | दैनिक दर के अनुसार जुड़ेगा (+) |
| **Loans** | `/capture/loans` | कर्मचारी लोन और मासिक किस्त (EMI) शेड्यूल | लोन रिकवरी के रूप में कटेगा (-) |
| **Income Tax (TDS)** | `/capture/tds` | उस महीने का टीडीएस आयकर कटौती मान | TDS डिडक्शन में कटेगा (-) |

---

## चरण 6: सैलरी कैलकुलेशन इंजन (Salary Computation Formula & Logic)

सॉफ्टवेयर का बैकएंड इंजन (`SalaryCalculationService` और `SalaryReportController`) इन गणितीय चरणों का पालन करता है:

### 6.1 पे-डेज का निर्धारण (Payable Days Calculation)
महीने के कुल कैलेंडर दिनों (Calendar Days) की गणना:
- $TotalDaysInMonth = 28, 29, 30$ या $31$ दिन.

कर्मचारी के अटेंडेंस स्टेटस का जोड़:
$$PayableDays = Presents + (0.5 \times HalfDays) + WeekOffs + PaidHolidays + ApprovedPaidLeaves$$

> **महत्वपूर्ण नोट:** यदि कर्मचारी अनधिकृत रूप से अनुपस्थित (Absent / LWP) है, तो वह दिन $PayableDays$ में नहीं जुड़ेगा।

### 6.2 प्रो-राटा अर्निंग्स फॉर्मूला (Pro-Rata Earnings)
यदि किसी महीने में 30 दिन हैं और कर्मचारी के पे-डेज 25 दिन हैं, तो अनुपातिक (Pro-rata) सैलरी बनेगी:

$$ProRataRatio = \frac{PayableDays}{TotalDaysInMonth}$$

1. **अर्जित मूल वेतन (Earned Basic):**
   $$EarnedBasic = FixedBasic \times ProRataRatio$$

2. **अर्जित मकान किराया भत्ता (Earned HRA):**
   $$EarnedHRA = FixedHRA \times ProRataRatio$$

3. **अर्जित अन्य भत्ते (Earned Allowances):**
   $$EarnedAllowances = FixedAllowances \times ProRataRatio$$

4. **कुल अर्जित ग्रॉस वेतन (Total Gross Earned):**
   $$GrossEarned = EarnedBasic + EarnedHRA + EarnedAllowances + VariablePay + OvertimePay + ExtraDaysPay$$

---

### 6.3 स्टेट्यूटरी कटौतियां (Statutory Deductions Calculation)

#### 1. EPF (भविष्य निधि कटौती):
- **नियम:** $EPFWage = EarnedBasic$ (या Basic + DA).
- यदि कंपनी ने **₹15,000 की सीलिंग** रखी है और $EPFWage > 15,000$ है, तो बेस वेज = ₹15,000 माना जाएगा। (जब तक कर्मचारी का 'PF Above Ceiling' न हो).
- **Employee PF:**
  $$EmployeePF = Round(BaseEPFWage \times 12\%)$$
- **Employer Contribution:**
  $$Pension (EPS) = Round(BaseEPFWage \times 8.33\%) \quad [\text{Max ₹1,250}]$$
  $$EmployerPF = TotalEmployer (12\%) - Pension$$
  $$EDLI = Round(BaseEPFWage \times 0.50\%)$$

#### 2. ESI (राज्य बीमा कटौती):
- **पात्रता सीमा:** यदि $GrossEarned \le ₹21,000$ प्रति माह है, तो ही ESI कटेगा।
- **Employee ESI Share:**
  $$EmployeeESI = Ceil(GrossEarned \times 0.75\%)$$
- **Employer ESI Share:**
  $$EmployerESI = Ceil(GrossEarned \times 3.25\%)$$

#### 3. Professional Tax (PT):
- कर्मचारी के राज्य और $GrossEarned$ के आधार पर स्लैब तालिका से लागू टैक्स (उदा. ₹125, ₹200 या ₹208).

#### 4. Labour Welfare Fund (LWF):
- राज्य के अनुसार निर्धारित फिक्स्ड राशि (उदा. ₹10 या ₹20).

#### 5. Income Tax (TDS):
- `Data Capture ➔ TDS` में डाली गई राशि या टैक्स स्लैब के अनुसार मासिक कटौती।

---

### 6.4 कुल कटौतियां व नेट सैलरी (Net Payable Salary)
1. **कुल कटौतियां (Total Deductions):**
   $$TotalDeductions = EmployeePF + EmployeeESI + PT + LWF + TDS + AdvanceRecovery + LoanEMI + OtherDeductions$$

2. **कर्मचारी को मिलने वाला शुद्ध वेतन (In-Hand / Net Salary):**
   $$NetSalary = GrossEarned - TotalDeductions$$

3. **कंपनी की कुल लागत (Cost to Company - Monthly CTC):**
   $$MonthlyCTC = GrossEarned + EmployerPF + Pension + EDLI + EmployerESI + EmployerLWF$$

---

### 6.5 एक वास्तविक संख्यात्मक उदाहरण (Live Numerical Example)

मान लेते हैं कि कर्मचारी **राहुल शर्मा** की सैलरी इस प्रकार तय है:
- **माह:** अक्टूबर 2026 (कुल 31 दिन)
- **फिक्स्ड मंथली CTC:** ₹25,000
- **फिक्स्ड Basic:** ₹12,500
- **फिक्स्ड HRA:** ₹5,000
- **फिक्स्ड Special Allowance:** ₹7,500
- **अटेंडेंस रिकॉर्ड:** 
  - Presents = 22 दिन
  - Week Offs = 4 दिन
  - Holidays = 1 दिन
  - CL (Leave) = 1 दिन
  - Absent = 3 दिन
  - **कुल Payable Days = 28 दिन** (31 में से)
- **वेरिएबल इंसेंटिव (Data Capture):** ₹2,000
- **एडवांस रिकवरी (Deduction Variable):** ₹1,000
- **राज्य:** मध्य प्रदेश

**गणना (Step-by-Step Calculation):**
1. **अनुपात (Ratio):** $28 / 31 = 0.903225$
2. **अर्जित Basic:** $12,500 \times 0.903225 = ₹11,290$
3. **अर्जित HRA:** $5,000 \times 0.903225 = ₹4,516$
4. **अर्जित Special:** $7,500 \times 0.903225 = ₹6,774$
5. **इंसेंटिव:** ₹2,000
6. **कुल Gross Earned:** $11,290 + 4,516 + 6,774 + 2,000 = \mathbf{₹24,580}$
7. **कटौतियां:**
   - **PF (12% of Basic ₹11,290):** $11,290 \times 12\% = \mathbf{₹1,355}$
   - **ESI:** ग्रॉस ₹24,580 है जो ₹21,000 से अधिक है, अतः **ESI = ₹0**
   - **PT (MP Slab for > ₹18,750):** $\mathbf{₹208}$
   - **TDS:** ₹0
   - **एडवांस सैलरी रिकवरी:** $\mathbf{₹1,000}$
   - **कुल कटौतियां (Total Deductions):** $1,355 + 208 + 1,000 = \mathbf{₹2,563}$
8. **नेट पे-एबल सैलरी (Net In-Hand):**
   $$NetSalary = 24,580 - 2,563 = \mathbf{₹22,017}$$

---

## चरण 7: पेरोल रिपोर्ट्स और डिस्बर्समेंट (Payroll Reports & Bank Transfer)

सैलरी बनने के बाद मैनेजमेंट, अकाउंट्स, बैंक और लीगल ऑडिट के लिए रिपोर्ट्स कहां से मिलेंगी:
**नेविगेशन:** `Sidebar ➔ Reports` (`/report` या सीधे संबंधित URL)

### 7.1 सैलरी सारांश रिपोर्ट (Salary Summary)
- **यूआरएल:** `/salary_summary`
- **उद्देश्य:** कंपनी के उच्च अधिकारियों (CEO/CFO/Directors) के लिए उच्च स्तरीय सारांश।
- **सामग्री:**
  - Cost Center-wise कुल सैलरी खर्च
  - Location-wise कुल सैलरी खर्च
  - Department-wise कुल सैलरी खर्च
  - Grade-wise कुल सैलरी खर्च
- **सुविधा:** `Export Summary` और `Export Detail` (Excel).

### 7.2 मास्टर सैलरी रजिस्टर (Salary Register / Form 25)
- **यूआरएल:** `/salary_register`
- **उद्देश्य:** पेरोल का सबसे महत्वपूर्ण कानूनी रजिस्टर (Muster Roll & Wages Sheet).
- **सामग्री (स्तम्भ):**
  - Emp Code, Name, Joining Date, Department, Designation, Location, Bank A/C, IFSC.
  - Days in Month, Presents, Absents, Week Offs, Holidays, Paid Leaves, Total Payable Days.
  - Basic, HRA, Other Allowances, Gross Salary.
  - PF, ESI, PT, TDS, Total Deductions.
  - Net Payable Salary.
- **सुविधा:** 
  - कस्टमाइज़ कॉलम टॉगल (Show/Hide columns).
  - Excel डाउनलोड (`/salary_register/download?format=excel`).
  - PDF मस्टर रोल डाउनलोड.

### 7.3 कर्मचारी पे-स्लिप्स (Salary Slips / Payslips)
- **यूआरएल:** `/salary_slip`
- **उद्देश्य:** कर्मचारियों को दी जाने वाली मासिक सैलरी पर्ची (Payslip).
- **सुविधाएं:**
  - **Download Salary Slips PDF (`/salary_slip/download`):** सभी कर्मचारियों की A4 साइज ब्रांडेड पे-स्लिप्स PDF में जनरेट होती हैं (कंपनी का लोगो, बैंक डिटेल्स, लीव बैलेंस, अर्निंग्स, कटौतियां, शब्दों में कुल राशि - Net in Words, और फुटर डिस्क्लेमर).
  - **Email Salary Slips (`/salary_slip/email`):** एक क्लिक में सभी कर्मचारियों के पंजीकृत ईमेल पर पासवर्ड-सुरक्षित पे-स्लिप्स स्वतः ईमेल हो जाती हैं।

### 7.4 बैंक ट्रांसफर लेटर / पे-आउट फाइल (Bank Transfer Letter)
- **यूआरएल:** `/bank_transfer_letter`
- **उद्देश्य:** बैंक को NEFT / RTGS / Corporate Salary Transfer करने हेतु आधिकारिक पत्र।
- **सामग्री:**
  - क्रम संख्या, कर्मचारी का नाम, बैंक का नाम, खाता संख्या (Account Number), IFSC कोड, और नेट ट्रांसफर राशि (Net Amount).
  - नीचे अधिकृत हस्ताक्षरकर्ता (Authorized Signatory) का सील व साइन का स्थान।
- **सुविधा:** Excel व प्रिंट-रेडी लेटर फॉर्मेट।

### 7.5 कॉस्ट टू कंपनी रिपोर्ट (Cost to Company - CTC Report)
- **यूआरएल:** `/cost_to_company`
- **उद्देश्य:** कंपनी को प्रत्येक कर्मचारी पर कुल कितना खर्च आ रहा है (Gross Salary + Employer PF + EPS + EDLI + Employer ESI + LWF + बोनस प्रोविजन).

### 7.6 स्टेट्यूटरी कंप्लायंस रिपोर्ट्स (Statutory & Government Compliance)
- **PF Deduction Register (`/pf_deduction`):** EPFO पोर्टल पर ECR अपलोड करने हेतु डेटा।
- **ESI Deduction Register (`/esi_deduction`):** ESIC पोर्टल पर मासिक रिटर्न भरने के लिए।
- **Professional Tax Register (`/professional_tax`):** राज्य सरकार के वाणिज्यिक कर विभाग में PT चालान जमा करने के लिए।
- **Labour Welfare Fund (`/labour_welfare_fund`):** श्रम कल्याण मंडल रिटर्न।
- **Income Tax / TDS Register (`/income_tax`):** तिमाही 24Q TDS रिटर्न और फॉर्म 16 जनरेशन के लिए।

### 7.7 सहायक रजिस्टर्स (Auxiliary Registers)
- **Overtime Register (`/overtime_register`):** कर्मचारियों द्वारा किए गए कुल OT घंटे और भुगतान।
- **Variable Salary Register (`/variable_salary`):** इंसेंटिव और बोनस का विस्तृत इतिहास।
- **Salary Deductions Register (`/salary_deductions`):** की गई कटौतियों का ब्यौरा।
- **Leave Encashment Register (`/leave_encashment`):** लीव इनकैशमेंट भुगतान का विवरण।
- **SAP Export (`/sap_export`):** ERP सिस्टम में जर्नल एंट्री (GL Accounting) अपलोड करने हेतु डेटा फाइल।

---

## चरण 8: एंड-टू-एंड QA टेस्टिंग टेस्ट केसेस और चेकलिस्ट (Comprehensive Testing Manual)

यदि आप इस पूरे फ्लो की टेस्टिंग कर रहे हैं, तो नीचे दी गई चेकलिस्ट और टेस्ट केसेस के अनुसार टेस्ट करें:

### 📋 टेस्ट सुइट 1: मास्टर व पॉलिसी सेटअप (Master Setup Tests)
| टेस्ट केस ID | टेस्ट का शीर्षक | पूर्व-शर्तें (Prerequisites) | इनपुट डेटा / क्रिया (Action) | अपेक्षित परिणाम (Expected Result) | स्थिति |
|---|---|---|---|---|---|
| **TC-SET-01** | बिज़नेस स्विचिंग टेस्ट | 2 या अधिक बिज़नेस मौजूद हों | टॉप बार से बिज़नेस बदलें | सभी स्क्रीन पर केवल चुने हुए बिज़नेस का डेटा दिखना चाहिए | [ ] |
| **TC-SET-02** | लोकेशन में State का महत्व | Location पेज पर जाएं | नई लोकेशन में State = Madhya Pradesh सेट करें | PT और LWF में मध्य प्रदेश के स्लैब स्वतः लोड होने चाहिए | [ ] |
| **TC-SET-03** | शिफ्ट और टाइम रूल्स | Shift पेज | 09:30 AM Shift बनाएं, 15 min Grace टाइम दें | 09:44 AM पंच पर 'On Time' तथा 09:46 AM पर 'Late' टैग दिखना चाहिए | [ ] |
| **TC-SET-04** | वीक-ऑफ और हॉलिडे | Attendance Setup | Sunday Off और 26 Jan Holiday बनाएं | मंथली अटेंडेंस में संडे पर 'WO' और 26 तारीख को 'H' दिखना चाहिए | [ ] |

---

### 📋 टेस्ट सुइट 2: कर्मचारी प्रोफाइल व सैलरी असाइनमेंट (Employee & Salary Setup Tests)
| टेस्ट केस ID | टेस्ट का शीर्षक | इनपुट डेटा / क्रिया (Action) | अपेक्षित परिणाम (Expected Result) | स्थिति |
|---|---|---|---|---|
| **TC-EMP-01** | सिंगल ऑनबोर्डिंग | नया कर्मचारी जोड़ें (Code: `TEST01`, Name: Test User) | कर्मचारी 'All Employees' लिस्ट में दिखे | [ ] |
| **TC-EMP-02** | बैंक डिटेल्स मैपिंग | बैंक नाम, 16-अंकीय खाता संख्या, वैध IFSC कोड डालें | प्रोफाइल में सेव हो और बैंक ट्रांसफर लेटर में वही खाता संख्या दिखे | [ ] |
| **TC-EMP-03** | बायोमेट्रिक कोड मैपिंग | Bulk Biometric में जाकर User ID `TEST01` मैप करें | मशीन से इस कोड पर पंच आने पर Test User की अटेंडेंस मार्क हो | [ ] |
| **TC-EMP-04** | सैलरी रिवीजन बनाना (Structure) | CTC = ₹20,000, Structure = Standard | Basic = ₹10,000 (50%), HRA = ₹4,000 स्वतः ब्रेकडाउन हो | [ ] |
| **TC-EMP-05** | PF सीलिंग लिमिट टेस्ट | CTC ₹40,000 (Basic ₹20,000) डालें | Employee PF ₹15,000 का 12% = ₹1,800 कटना चाहिए (न कि ₹20,000 का ₹2,400) | [ ] |
| **TC-EMP-06** | ESI ग्रॉस वेज सीलिंग | CTC ₹25,000 (Gross > ₹21,000) | ESI Deduction ₹0 दिखना चाहिए | [ ] |
| **TC-EMP-07** | ESI लागू होना (< ₹21,000) | Gross ₹18,000 डालें | ESI Employee 0.75% = ₹135 कटना चाहिए | [ ] |

---

### 📋 टेस्ट सुइट 3: डेटा कैप्चर मॉड्यूल टेस्टिंग (Monthly Data Capture Tests)
| टेस्ट केस ID | टेस्ट का शीर्षक | इनपुट डेटा / क्रिया (Action) | अपेक्षित परिणाम (Expected Result) | स्थिति |
|---|---|---|---|---|
| **TC-CAP-01** | इंसेंटिव जोड़ना | `Data Capture ➔ Salary Variable` में ₹3,000 इंसेंटिव डालें | सैलरी रजिस्टर में Gross में ₹3,000 अतिरिक्त जुड़ना चाहिए | [ ] |
| **TC-CAP-02** | एडवांस सैलरी रिकवरी | `Data Capture ➔ Deductions` में ₹2,000 एडवांस रिकवरी डालें | सैलरी रजिस्टर और पे-स्लिप में Deductions में ₹2,000 कटना चाहिए | [ ] |
| **TC-CAP-03** | लोन EMI डिडक्शन | `Data Capture ➔ Loans` में ₹24,000 का लोन (12 महीने EMI = ₹2,000) बनाएं | चालू माह में ₹2,000 EMI कटे और पे-स्लिप के Loan Summary में शेष ₹22,000 दिखे | [ ] |
| **TC-CAP-04** | ओवरटाइम आवर्स | `Data Capture ➔ OT Hours` में 10 घंटे दर्ज करें | Overtime Register में 10 घंटे और निर्धारित OT रेट के अनुसार राशि दिखे | [ ] |
| **TC-CAP-05** | टीडीएस टैक्स कटौती | `Data Capture ➔ TDS` में ₹1,500 दर्ज करें | पे-स्लिप और सैलरी रजिस्टर में TDS = ₹1,500 कटना चाहिए | [ ] |

---

### 📋 टेस्ट सुइट 4: सैलरी कैलकुलेशन और एज-केस टेस्टिंग (Calculation Edge Cases)
| टेस्ट केस ID | टेस्ट का शीर्षक | परिदृश्य / क्रिया (Scenario) | अपेक्षित परिणाम (Expected Result) | स्थिति |
|---|---|---|---|---|
| **TC-CALC-01** | 100% उपस्थिति | 30 दिन के महीने में 30 दिन उपस्थित (Payable Days = 30) | पूरी फिक्स्ड सैलरी मिलनी चाहिए (कोई कटौती नहीं) | [ ] |
| **TC-CALC-02** | आधे दिन (Half Day) का प्रभाव | 1 दिन Half Day मार्क हुआ | 0.5 दिन का बेसिक, HRA और अलाउंस कटना चाहिए | [ ] |
| **TC-CALC-03** | अनअथॉराइज़्ड एब्सेंट (LWP) | 30 दिन के महीने में 5 दिन Absent (Payable = 25) | सैलरी $25/30$ अनुपात में बननी चाहिए | [ ] |
| **TC-CALC-04** | पेड लीव + हॉलिडे | 20 Present + 4 WeekOff + 2 Holiday + 2 CL | कुल Payable Days = 28 दिन, इन सभी दिनों का पूरा भुगतान होना चाहिए | [ ] |
| **TC-CALC-05** | महीने के बीच में जॉइनिंग | 16 तारीख को जॉइन किया (30 दिन का महीना) | केवल 15 दिनों (16 से 30) की प्रो-राटा सैलरी बननी चाहिए | [ ] |
| **TC-CALC-06** | राउंडिंग टेस्ट | कैलकुलेशन में दशमलव मान (उदा. ₹1,855.45) | PF निकटतम रुपये (Round) और ESI अगले रुपये (Ceil) में राउंड होना चाहिए | [ ] |

---

### 📋 टेस्ट सुइट 5: रिपोर्ट्स और एक्सपोर्ट वेरिफिकेशन (Report Generation Tests)
| टेस्ट केस ID | टेस्ट का शीर्षक | क्रिया (Action) | अपेक्षित परिणाम (Expected Result) | स्थिति |
|---|---|---|---|---|
| **TC-REP-01** | Salary Summary पेज | `/salary_summary` खोलें | Cost Center, Location और Department का ब्रेकअप लोड होना चाहिए | [ ] |
| **TC-REP-02** | Salary Register Excel | `/salary_register/download?format=excel` पर क्लिक करें | Excel शीट सफलतापूर्वक डाउनलोड हो, फॉर्मूला और कॉलम बिल्कुल सटीक हों | [ ] |
| **TC-REP-03** | Payslip PDF डाउनलोड | `/salary_slip/download` से PDF डाउनलोड करें | A4 साइज PDF खुले, जिसमें कंपनी लोगो, बैंक विवरण, और "Net in Words" सही हो | [ ] |
| **TC-REP-04** | Payslip Email भेजना | `/salary_slip/email` पर क्लिक करें | कर्मचारी के इनबॉक्स में पे-स्लिप अटैचमेंट के साथ ईमेल पहुंचना चाहिए | [ ] |
| **TC-REP-05** | Bank Transfer Letter | `/bank_transfer_letter` खोलें | कुल राशि का जोड़ (Sum of Net Salaries) बैंक लेटर के कुल योग से मैच होना चाहिए | [ ] |
| **TC-REP-06** | PF ECR वेरिफिकेशन | `/pf_deduction` खोलें | UAN नंबर, ग्रॉस वेज, EPF वेज (Max 15k) और 12% PF राशि प्रदर्शित हो | [ ] |
| **TC-REP-07** | ESI Return वेरिफिकेशन | `/esi_deduction` खोलें | केवल ₹21,000 या कम ग्रॉस वाले कर्मचारी दिखें और 0.75% व 3.25% शेयर सही हो | [ ] |

---

## 🎯 टेस्टर के लिए 10-मिनट क्विक स्मोक टेस्ट (10-Minute Smoke Test Flow)

यदि किसी नए टेस्टर को 10 मिनट में पूरा सैलरी फ्लो टेस्ट करना है, तो यह त्वरित प्रक्रिया अपनाएं:
1. **लॉगिन करें:** एडमिन पैनल में लॉगिन करें और सक्रिय बिज़नेस चुनें।
2. **कर्मचारी चेक करें:** `All Employees` में जाकर किसी एक कर्मचारी (उदा. `EMP001`) की प्रोफाइल खोलें।
3. **सैलरी असाइन करें:** `Profile ➔ Salary` में जाएं और ₹20,000 CTC असाइन करें।
4. **अटेंडेंस चेक करें:** `Attendance ➔ Daily Punches` में जाकर देखें कि आज का पंच दर्ज है या नहीं; यदि नहीं, तो `Attendance ➔ Manual` से 2-3 दिन की अटेंडेंस मार्क करें।
5. **डेटा कैप्चर जोड़ें:** `Data Capture ➔ Salary Variable` में जाकर उसी कर्मचारी को ₹1,000 इंसेंटिव दें।
6. **सैलरी रजिस्टर देखें:** `Reports ➔ Salary Register` खोलें, महीना सेलेक्ट करें और **View** पर क्लिक करें।
7. **कैलकुलेशन मैच करें:** चेक करें कि $Earned Gross = ProRata(₹20,000) + ₹1,000$ है और PF/PT कटने के बाद Net Salary सही आ रही है।
8. **पे-स्लिप डाउनलोड करें:** `Reports ➔ Salary Slips` से PDF डाउनलोड करके प्रिंट प्रीव्यू चेक करें।
9. **बैंक लेटर चेक करें:** `Reports ➔ Bank Transfer Letter` खोलें और देखें कि वही Net Amount बैंक लिस्ट में दिख रहा है।
10. **पास/फेल नोट करें:** यदि सभी आंकड़े दशमलव स्तर तक मैच होते हैं, तो पेरोल फ्लो **100% PASSED** है!

---

*दस्तावेज़ संस्करण: 3.0 (Comprehensive Bilingual Edition)*  
*सॉफ्टवेयर प्रोजेक्ट: Somya HRMS / PingHR (Laravel 10 / PHP 8.2)*  
*तैयार किया गया: HR Operations, Development Team & QA Testing Teams के लिए*
