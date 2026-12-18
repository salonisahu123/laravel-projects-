# Master Integration Plan: ABHA Biometrics & e-RaktKosh

This document serves as the master blueprint for how the Jeevan-setu blood bank software integrates with both the Ayushman Bharat Digital Mission (ABHA) and the national e-RaktKosh portal.

---

## 1. System Architecture: How They Work Together

Think of these two systems as a two-step process: **ABHA** is used to uniquely identify the person, and **e-RaktKosh** is used to report what that person did (donated blood) to the government.

### Phase 1: The Front Desk (ABHA Integration)
1. **The Walk-in:** A donor arrives at the blood bank. Staff opens the Donor Registration form.
2. **The Scan:** Staff clicks the **"Create ABHA"** button.
3. **Hardware Communication:** The donor places their finger on the Mantra/SecuGen scanner. Our local script talks to the RD Service on the computer to capture the encrypted Biometric XML.
4. **The Live API Call:** The encrypted XML is sent to the backend, which securely communicates with the ABDM API, verifies the fingerprint, and returns the official 14-digit ABHA number.
5. **Auto-Fill & Save:** The ABHA number drops right into the "Donor ID Proof" box. The staff finishes the form and clicks **"Save & Next"**.

### Phase 2: The Background Engine (e-RaktKosh Integration)
1. **The Trigger:** The moment staff clicks "Save & Next" (or updates blood stock), a **Background Job** is triggered behind the scenes. 
2. **The Queue:** Because government portals can sometimes be slow to respond, the sync job is sent to a queue so the staff's screen does not freeze.
3. **Data Mapping:** The software formats the new donor data (including their newly generated ABHA number) into the specific JSON payload required by e-RaktKosh.
4. **The Push:** The server pushes this data to the e-RaktKosh servers asynchronously.

---

## 2. Details Required from Client / API Team

To complete the live backend connections for both ABHA and e-RaktKosh, we require the following details from the integration teams (ABDM / e-RaktKosh support):

**A. API Credentials & Authentication:**
* **Client ID** (or App ID)
* **Client Secret** (or API Key / Password)
* Any required Headers (e.g., facility codes, blood bank IDs)

**B. API Endpoints (URLs):**
* What is the **Authentication URL** to generate the access token?
* What is the **Endpoint URL** to submit the Biometric PID data to create/verify ABHA?
* What are the **Endpoint URLs** to push Donor Registration and Blood Stock data to e-RaktKosh?
* *Please provide Sandbox/Testing URLs first if available.*

**C. API Documentation:**
* Please share the specific API documentation, cURL, or Postman collections for both ABHA Creation and e-RaktKosh Data Sync.

---

## 3. ABHA API Backend Template (For Future Implementation)

When the API details are provided, the following template will be used to finalize the `AbhaController.php`:

```php
// app/Http/Controllers/AbhaController.php

public function createAbha(Request $request)
{
    $aadhaarNo = $request->input('aadhaar_no');
    $mobileNo = $request->input('mobile_no');
    $pidData = $request->input('pid_data'); // The XML from the biometric device

    try {
        // 1. (Optional) Generate Bearer Token
        $tokenResponse = Http::post('https://CLIENT_AUTH_URL_HERE', [
            'clientId' => 'YOUR_CLIENT_ID',
            'clientSecret' => 'YOUR_CLIENT_SECRET'
        ]);
        $accessToken = $tokenResponse->json('accessToken');

        // 2. Make the API Call to generate ABHA
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $accessToken,
            'Content-Type'  => 'application/json',
        ])->post('https://CLIENT_ABHA_CREATION_URL_HERE', [
            'aadhaar' => $aadhaarNo,
            'mobile'  => $mobileNo,
            'pid'     => $pidData
        ]);

        if ($response->successful()) {
            return response()->json([
                'success' => true,
                'abha_number' => $response->json('healthIdNumber'), 
                'message' => 'ABHA created successfully.'
            ]);
        } else {
            return response()->json(['success' => false, 'message' => 'API Error: ' . $response->body()]);
        }
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'message' => 'Server Error: ' . $e->getMessage()], 500);
    }
}
```

---

## 4. e-RaktKosh Implementation Roadmap

1. **Configuration (`config/eraktkosh.php`):** Store Sandbox and Production API keys.
2. **API Client (`ERaktKoshApiService.php`):** Centralized class handling token generation and pushing JSON payloads (Donors, Camps, Stock).
3. **Database Changes:** Add `eraktkosh_id` and `eraktkosh_sync_status` columns to `donors`, `camps`, and `inventory` tables.
4. **Queues (`Jobs/SyncToERaktKosh.php`):** Background jobs dispatched by controllers upon saving data.
5. **Admin Dashboard:** A UI view for administrators to monitor sync success/failures and manually retry failed pushes to the government portal.
