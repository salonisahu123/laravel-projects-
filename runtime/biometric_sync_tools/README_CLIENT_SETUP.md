# 🚀 EasyTimePro to Runtime HRMS Sync Agent Setup Guide

यह गाइड आपको क्लाइंट के उस कंप्यूटर पर सिंक एजेंट सेटअप करने के पूरे स्टेप्स बताती है जहाँ **Easy TimePro** चल रहा है।

---

## 📁 फ़ाइलें जो तैयार की गई हैं:
इस फ़ोल्डर (`biometric_sync_tools/`) में निम्नलिखित फ़ाइलें हैं:
1. **`easytimepro_sync.py`** : मुख्य ऑटो-सिंक स्क्रिप्ट (Python)।
2. **`easytimepro_sync.bat`** : डबल-क्लिक करके स्क्रिप्ट चालू करने की फ़ाइल।
3. **`easytimepro_sync.php`** : अगर कंप्यूटर में PHP इन्स्टॉल हो तो उसके लिए।

---

## 🛠️ क्लाइंट के कंप्यूटर पर स्टेप-बाय-स्टेप क्या करना है? (Step-by-Step)

### स्टेप 1: फ़ाइलें क्लाइंट के PC पर कॉपी करें
1. क्लाइंट के उस कंप्यूटर पर AnyDesk / TeamViewer से कनेक्ट करें जहाँ Easy TimePro चल रहा है।
2. इस फ़ोल्डर `biometric_sync_tools` को क्लाइंट के कंप्यूटर पर किसी भी जगह (जैसे `C:\EasyTime_Sync\`) कॉपी कर दें।

---

### स्टेप 2: HRMS API URL
`easytimepro_sync.py` में आपका लाइव HRMS URL पहले से सेट कर दिया गया है:
```python
HRMS_API_URL = "https://somya.acttconnect.com/api/biometric/sync"
```

---

### स्टेप 3: Easy TimePro का डेटाबेस पासवर्ड चेक करें
`easytimepro_sync.py` में डिफ़ॉल्ट सेटिंग्स हैं:
```python
DB_CONFIG = {
    "host": "127.0.0.1",
    "port": 5432,
    "database": "biotime",     # या "easytimepro"
    "user": "postgres",
    "password": "admin"        # या "123456", "root"
}
```

> **पासवर्ड कैसे पता करें?**
> - Easy TimePro के इन्स्टॉलेशन फ़ोल्डर (`C:\Program Files (x86)\EasyTimePro\` या `C:\BioTime\`) में `app\db.ini` या `config.ini` फ़ाइल होती है। उसे खोलकर देखें, उसमें पासवर्ड लिखा होता है।

---

### स्टेप 4: टेस्ट रन करें (Test Run)
1. क्लाइंट के PC पर **`easytimepro_sync.bat`** पर डबल-क्लिक करें।
2. यह अपने आप आवश्यक लाइब्रेरी इन्स्टॉल करके चालू हो जाएगी:
   ```
   [2026-10-31 15:30:00] [INFO] 🚀 EasyTimePro Multi-Location Sync Agent Started
   [2026-10-31 15:30:01] [INFO] Detected EasyTimePro Table: 'checkinout'
   [2026-10-31 15:30:02] [INFO] ✅ Synced 125 records to HRMS. Response: Processed=125, Failed=0
   ```
3. आपके HRMS में सभी 6 लोकेशन्स के पंचेस तुरंत लाइव दिखना शुरू हो जाएंगे!

---

### स्टेप 5: इसे 24x7 ऑटोमैटिक बैकग्राउंड में चालू करना

इसके 2 तरीके हैं:

#### तरीका A (सबसे आसान - 1-Click Auto Install):
1. फ़ोल्डर में मौजूद **`install_autostart_task.bat`** पर राइट-क्लिक करें।
2. **"Run as administrator"** पर क्लिक कर दें।
3. यह अपने आप Task Scheduler में टास्क बना देगा और बैकग्राउंड में बिना किसी काली CMD विंडो के चुपचाप 24x7 चलना शुरू हो जाएगा!

---

#### तरीका B (Manual Setup):
अगर आप खुद सेट करना चाहते हैं:
1. Keyboard पर **Windows + R** दबाएं, उसमें `taskschd.msc` लिखें और **Enter** दबाएं।
2. दाएँ हाथ के पैनल में **"Create Task..."** पर क्लिक करें।
3. **General Tab:**
   - Name: `EasyTimePro_HRMS_Sync`
   - नीचे टिक करें: ☑ **"Run whether user is logged on or not"**
   - नीचे टिक करें: ☑ **"Run with highest privileges"**
4. **Triggers Tab:**
   - **New...** बटन दबाएं।
   - ऊपर *Begin the task* में चुनें: **"At startup"**
   - **OK** दबाएं।
5. **Actions Tab:**
   - **New...** बटन दबाएं।
   - *Action:* **"Start a program"**
   - *Program/script:* `wscript.exe`
   - *Add arguments:* `"C:\EasyTime_Sync\run_silently.vbs"`
   - *Start in:* `C:\EasyTime_Sync\`
   - **OK** दबाएं।
6. **Conditions Tab:**
   - *"Stop if the computer switches to battery power"* का टिक हटा दें (Uncheck)।
7. **OK** दबाएं और Windows यूजर का पासवर्ड डालकर सेव कर दें।

**काम पूरा! अब सिस्टम रीस्टार्ट होने पर भी यह अपने आप बैकग्राउंड में 24 घंटे लगातार चलता रहेगा।**
