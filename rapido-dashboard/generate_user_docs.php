<?php

$mdPath = __DIR__ . '/USER_MOBILE_API_SPECIFICATION.md';
$mdContent = file_get_contents($mdPath);

// Copy to public folder
file_put_contents(__DIR__ . '/public/USER_MOBILE_API_SPECIFICATION.md', $mdContent);

// Build structured HTML Document
$html = <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Etiop User Mobile Application – Master Backend API Specification & Contract</title>
    <style>
        @page {
            size: A4;
            margin: 18mm 15mm 20mm 15mm;
            @bottom-right {
                content: "Page " counter(page) " of " counter(pages);
                font-size: 9pt;
                color: #64748b;
            }
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            color: #0f172a;
            background: #ffffff;
            line-height: 1.5;
            font-size: 10pt;
            padding: 30px;
        }
        @media screen {
            body {
                max-width: 900px;
                margin: 0 auto;
                background: #f8fafc;
                padding: 40px 20px;
            }
            .document-container {
                background: #ffffff;
                padding: 40px;
                border-radius: 12px;
                box-shadow: 0 4px 20px rgba(0,0,0,0.06);
            }
        }
        .header {
            border-bottom: 2px solid #e2e8f0;
            padding-bottom: 20px;
            margin-bottom: 25px;
        }
        .header h1 {
            font-size: 20pt;
            color: #0284c7;
            font-weight: 700;
            margin-bottom: 6px;
        }
        .header .subtitle {
            font-size: 11pt;
            color: #475569;
            font-weight: 500;
        }
        .meta-badges {
            margin-top: 12px;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 8pt;
            font-weight: 600;
            text-transform: uppercase;
        }
        .badge-blue { background: #e0f2fe; color: #0369a1; }
        .badge-green { background: #dcfce7; color: #166534; }
        .badge-purple { background: #f3e8ff; color: #6b21a8; }
        .badge-orange { background: #ffedd5; color: #c2410c; }
        
        h2 {
            font-size: 14pt;
            color: #1e293b;
            margin-top: 30px;
            margin-bottom: 15px;
            padding-bottom: 6px;
            border-bottom: 1.5px solid #cbd5e1;
            page-break-after: avoid;
        }
        .endpoint-card {
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 16px;
            margin-bottom: 20px;
            background: #ffffff;
            page-break-inside: avoid;
        }
        .endpoint-title {
            font-size: 11pt;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .method-badge {
            font-size: 8pt;
            font-weight: 700;
            padding: 2px 6px;
            border-radius: 4px;
            color: white;
            display: inline-block;
            min-width: 48px;
            text-align: center;
        }
        .method-post { background: #2563eb; }
        .method-get { background: #16a34a; }
        .method-patch { background: #d97706; }
        .method-put { background: #9333ea; }
        .method-delete { background: #dc2626; }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 12px 0 16px 0;
            font-size: 8.5pt;
        }
        th, td {
            border: 1px solid #e2e8f0;
            padding: 6px 10px;
            text-align: left;
        }
        th {
            background: #f8fafc;
            font-weight: 600;
            color: #334155;
        }
        .prop-table {
            width: 100%;
            margin-bottom: 12px;
        }
        .prop-table th { width: 130px; }
        
        .code-title {
            font-size: 8.5pt;
            font-weight: 600;
            color: #475569;
            margin: 8px 0 4px 0;
        }
        pre {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 10px;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 8pt;
            color: #0f172a;
            overflow-x: auto;
            white-space: pre-wrap;
            margin-bottom: 10px;
        }
        .page-break {
            page-break-before: always;
        }
        .intro-box {
            background: #f0f9ff;
            border-left: 4px solid #0284c7;
            padding: 12px 16px;
            margin-bottom: 20px;
            font-size: 9pt;
            color: #0369a1;
        }
    </style>
</head>
<body>
<div class="document-container">
    <div class="header">
        <h1>Etiop User Mobile Application</h1>
        <div class="subtitle">Master Backend API Specification & Contract (Client Target: Flutter Mobile App v2.4.0)</div>
        <div class="meta-badges">
            <span class="badge badge-blue">Build: v2.4.0 Production</span>
            <span class="badge badge-green">Base URL: https://api.etiop.in/api/v1</span>
            <span class="badge badge-purple">Auth: JWT Bearer (user-api)</span>
            <span class="badge badge-orange">55 Endpoints (Modules 1-9)</span>
        </div>
    </div>

    <div class="intro-box">
        <strong>Executive Overview for Mobile App Engineers:</strong> This master specification establishes the strict REST contract, payloads, headers, and response envelopes for the Etiop Passenger / User Mobile Application. All timestamps are standardized to Epoch Milliseconds or ISO 8601 strings.
    </div>

    <h2>1. Technical Standards & Envelope</h2>
    <table>
        <tr><th>Base URL</th><td><code>https://api.etiop.in/api/v1</code> (Local: <code>http://localhost:8000/api/v1</code>)</td></tr>
        <tr><th>Headers</th><td><code>Accept: application/json</code>, <code>Content-Type: application/json</code></td></tr>
        <tr><th>Authorization</th><td><code>Authorization: Bearer &lt;accessToken&gt;</code> (Guard: <code>user-api</code>)</td></tr>
        <tr><th>Standard Envelope</th><td><code>{ success: true, statusCode: 200, message: "...", data: { ... }, metadata: { serverEpochMs: ... } }</code></td></tr>
    </table>

    <h2>2. Complete Master Endpoints Registry (55 Endpoints)</h2>
    <table>
        <thead>
            <tr>
                <th style="width: 35px;">ID</th>
                <th style="width: 65px;">Method</th>
                <th>Endpoint Path</th>
                <th>Module</th>
                <th>Primary Flutter Screen</th>
            </tr>
        </thead>
        <tbody>
            <tr><td>01</td><td><span class="method-badge method-post">POST</span></td><td>/auth/send-otp</td><td>Module 1: Auth</td><td>phone_number_screen.dart</td></tr>
            <tr><td>02</td><td><span class="method-badge method-post">POST</span></td><td>/auth/verify-otp</td><td>Module 1: Auth</td><td>otp_verification_screen.dart</td></tr>
            <tr><td>03</td><td><span class="method-badge method-post">POST</span></td><td>/auth/register</td><td>Module 1: Auth</td><td>user_registration_screen.dart</td></tr>
            <tr><td>04</td><td><span class="method-badge method-post">POST</span></td><td>/auth/refresh-token</td><td>Module 1: Auth</td><td>auth_interceptor.dart</td></tr>
            <tr><td>05</td><td><span class="method-badge method-post">POST</span></td><td>/auth/logout</td><td>Module 1: Auth</td><td>profile_screen.dart</td></tr>
            <tr><td>06</td><td><span class="method-badge method-delete">DELETE</span></td><td>/users/me</td><td>Module 1: Auth</td><td>account_settings_screen.dart</td></tr>
            <tr><td>07</td><td><span class="method-badge method-get">GET</span></td><td>/cities/available</td><td>Module 2: Home</td><td>home_screen.dart</td></tr>
            <tr><td>08</td><td><span class="method-badge method-get">GET</span></td><td>/telemetry/city-fleet</td><td>Module 2: Home</td><td>home_screen.dart</td></tr>
            <tr><td>09</td><td><span class="method-badge method-get">GET</span></td><td>/routes/popular</td><td>Module 2: Home</td><td>home_screen.dart</td></tr>
            <tr><td>10</td><td><span class="method-badge method-get">GET</span></td><td>/locations/autocomplete</td><td>Module 2: Geolocation</td><td>location_search_screen.dart</td></tr>
            <tr><td>11</td><td><span class="method-badge method-get">GET</span></td><td>/locations/reverse-geocode</td><td>Module 2: Geolocation</td><td>location_picker_screen.dart</td></tr>
            <tr><td>12</td><td><span class="method-badge method-post">POST</span></td><td>/rides/fare-estimate</td><td>Module 3: Rides</td><td>ride_selection_screen.dart</td></tr>
            <tr><td>13</td><td><span class="method-badge method-post">POST</span></td><td>/promos/validate</td><td>Module 3: Rides</td><td>promo_code_sheet.dart</td></tr>
            <tr><td>14</td><td><span class="method-badge method-post">POST</span></td><td>/rides/book-instant</td><td>Module 3: Rides</td><td>ride_booking_sheet.dart</td></tr>
            <tr><td>15</td><td><span class="method-badge method-post">POST</span></td><td>/rides/{bookingId}/cancel-search</td><td>Module 3: Rides</td><td>driver_search_radar_screen.dart</td></tr>
            <tr><td>16</td><td><span class="method-badge method-get">GET</span></td><td>/rides/{bookingId}/active</td><td>Module 3: Rides</td><td>active_trip_screen.dart</td></tr>
            <tr><td>17</td><td><span class="method-badge method-get">GET</span></td><td>/rides/{bookingId}/stream</td><td>Module 3: Rides</td><td>active_trip_screen.dart</td></tr>
            <tr><td>18</td><td><span class="method-badge method-get">GET</span></td><td>/rides/{bookingId}/driver-location</td><td>Module 3: Rides</td><td>active_trip_screen.dart</td></tr>
            <tr><td>19</td><td><span class="method-badge method-get">GET</span></td><td>/rides/{bookingId}/chat-history</td><td>Module 3: Rides</td><td>chat_screen.dart</td></tr>
            <tr><td>20</td><td><span class="method-badge method-post">POST</span></td><td>/rides/{bookingId}/chat</td><td>Module 3: Rides</td><td>chat_screen.dart</td></tr>
            <tr><td>21</td><td><span class="method-badge method-post">POST</span></td><td>/safety/sos</td><td>Module 3: Safety</td><td>safety_sos_dialog.dart</td></tr>
            <tr><td>22</td><td><span class="method-badge method-post">POST</span></td><td>/rides/{bookingId}/rate-and-tip</td><td>Module 3: Rides</td><td>trip_rating_screen.dart</td></tr>
            <tr><td>23</td><td><span class="method-badge method-get">GET</span></td><td>/rides/{bookingId}/invoice-pdf</td><td>Module 3: Rides</td><td>ride_invoice_screen.dart</td></tr>
            <tr><td>24</td><td><span class="method-badge method-post">POST</span></td><td>/rides/schedule-reservation</td><td>Module 4: Schedule</td><td>scheduled_reservation_screen.dart</td></tr>
            <tr><td>25</td><td><span class="method-badge method-get">GET</span></td><td>/rides/scheduled-list</td><td>Module 4: Schedule</td><td>scheduled_rides_screen.dart</td></tr>
            <tr><td>26</td><td><span class="method-badge method-patch">PATCH</span></td><td>/rides/{bookingId}/reschedule</td><td>Module 4: Schedule</td><td>scheduled_rides_screen.dart</td></tr>
            <tr><td>27</td><td><span class="method-badge method-post">POST</span></td><td>/rides/{bookingId}/cancel</td><td>Module 4: Schedule</td><td>scheduled_rides_screen.dart</td></tr>
            <tr><td>28</td><td><span class="method-badge method-post">POST</span></td><td>/parcels/route-matrix</td><td>Module 5: Parcel</td><td>parcel_location_search_screen.dart</td></tr>
            <tr><td>29</td><td><span class="method-badge method-get">GET</span></td><td>/parcels/config-matrix</td><td>Module 5: Parcel</td><td>parcel_package_details_screen.dart</td></tr>
            <tr><td>30</td><td><span class="method-badge method-post">POST</span></td><td>/parcels/book-order</td><td>Module 5: Parcel</td><td>parcel_order_summary_screen.dart</td></tr>
            <tr><td>31</td><td><span class="method-badge method-post">POST</span></td><td>/parcels/{bookingId}/cancel</td><td>Module 5: Parcel</td><td>parcel_order_details_screen.dart</td></tr>
            <tr><td>32</td><td><span class="method-badge method-get">GET</span></td><td>/parcels/{bookingId}/track</td><td>Module 5: Parcel</td><td>parcel_tracking_screen.dart</td></tr>
            <tr><td>33</td><td><span class="method-badge method-post">POST</span></td><td>/parcels/{bookingId}/generate-share-link</td><td>Module 5: Parcel</td><td>parcel_tracking_screen.dart</td></tr>
            <tr><td>34</td><td><span class="method-badge method-get">GET</span></td><td>/parcels/{bookingId}/pod-slip</td><td>Module 5: Parcel</td><td>parcel_order_details_screen.dart</td></tr>
            <tr><td>35</td><td><span class="method-badge method-get">GET</span></td><td>/parcels/{bookingId}/invoice-pdf</td><td>Module 5: Parcel</td><td>parcel_order_details_screen.dart</td></tr>
            <tr><td>36</td><td><span class="method-badge method-post">POST</span></td><td>/parcels/{bookingId}/rate</td><td>Module 5: Parcel</td><td>parcel_rating_screen.dart</td></tr>
            <tr><td>37</td><td><span class="method-badge method-get">GET</span></td><td>/users/me</td><td>Module 6: Profile</td><td>profile_screen.dart</td></tr>
            <tr><td>38</td><td><span class="method-badge method-put">PUT</span></td><td>/users/me</td><td>Module 6: Profile</td><td>edit_profile_screen.dart</td></tr>
            <tr><td>39</td><td><span class="method-badge method-post">POST</span></td><td>/users/avatar</td><td>Module 6: Profile</td><td>edit_profile_screen.dart</td></tr>
            <tr><td>40</td><td><span class="method-badge method-get">GET</span></td><td>/users/saved-addresses</td><td>Module 6: Profile</td><td>profile_screen.dart</td></tr>
            <tr><td>41</td><td><span class="method-badge method-post">POST</span></td><td>/users/saved-addresses</td><td>Module 6: Profile</td><td>profile_screen.dart</td></tr>
            <tr><td>42</td><td><span class="method-badge method-delete">DELETE</span></td><td>/users/saved-addresses/{addressId}</td><td>Module 6: Profile</td><td>profile_screen.dart</td></tr>
            <tr><td>43</td><td><span class="method-badge method-post">POST</span></td><td>/wallet/topup/initiate</td><td>Module 6: Wallet</td><td>profile_screen.dart</td></tr>
            <tr><td>44</td><td><span class="method-badge method-post">POST</span></td><td>/wallet/topup/verify</td><td>Module 6: Wallet</td><td>profile_screen.dart</td></tr>
            <tr><td>45</td><td><span class="method-badge method-get">GET</span></td><td>/wallet/transactions</td><td>Module 6: Wallet</td><td>profile_screen.dart</td></tr>
            <tr><td>46</td><td><span class="method-badge method-get">GET</span></td><td>/users/active-bookings</td><td>Module 7: Recovery</td><td>main_navigation_screen.dart</td></tr>
            <tr><td>47</td><td><span class="method-badge method-get">GET</span></td><td>/orders/history</td><td>Module 7: Orders</td><td>orders_history_screen.dart</td></tr>
            <tr><td>48</td><td><span class="method-badge method-post">POST</span></td><td>/safety/share-trip</td><td>Module 8: Safety</td><td>safety_insurance_screen.dart</td></tr>
            <tr><td>49</td><td><span class="method-badge method-post">POST</span></td><td>/insurance/claims</td><td>Module 8: Safety</td><td>safety_insurance_screen.dart</td></tr>
            <tr><td>50</td><td><span class="method-badge method-get">GET</span></td><td>/insurance/claims/{claimId}</td><td>Module 8: Safety</td><td>safety_insurance_screen.dart</td></tr>
            <tr><td>51</td><td><span class="method-badge method-get">GET</span></td><td>/notifications</td><td>Module 9: Support</td><td>notifications_screen.dart</td></tr>
            <tr><td>52</td><td><span class="method-badge method-patch">PATCH</span></td><td>/notifications/{id}/read</td><td>Module 9: Support</td><td>notifications_screen.dart</td></tr>
            <tr><td>53</td><td><span class="method-badge method-get">GET</span></td><td>/support/faqs</td><td>Module 9: Support</td><td>customer_support_screen.dart</td></tr>
            <tr><td>54</td><td><span class="method-badge method-post">POST</span></td><td>/support/tickets</td><td>Module 9: Support</td><td>customer_support_screen.dart</td></tr>
            <tr><td>55</td><td><span class="method-badge method-post">POST</span></td><td>/support/upload-evidence</td><td>Module 9: Support</td><td>customer_support_screen.dart</td></tr>
        </tbody>
    </table>

    <div class="page-break"></div>

    <h2>3. Key Endpoint Specifications & Samples</h2>

    <!-- [API 01] -->
    <div class="endpoint-card">
        <div class="endpoint-title"><span class="method-badge method-post">POST</span> [API 01] Send Mobile OTP</div>
        <table class="prop-table">
            <tr><th>Endpoint</th><td><code>POST /auth/send-otp</code></td></tr>
            <tr><th>Auth Required</th><td>No (Guest Route)</td></tr>
        </table>
        <div class="code-title">Request Body:</div>
        <pre>{
  "phoneNumber": "9876543210",
  "countryCode": "+91",
  "appSignature": "ETIOP_SMS_HASH_STRING"
}</pre>
        <div class="code-title">Response (200 OK):</div>
        <pre>{
  "success": true,
  "statusCode": 200,
  "data": {
    "sessionId": "otp_sess_9826_xyz",
    "isRegistered": true,
    "resendAvailableAfterSeconds": 60,
    "expiresInSeconds": 300
  },
  "metadata": { "serverEpochMs": 1731821400000 }
}</pre>
    </div>

    <!-- [API 14] -->
    <div class="endpoint-card">
        <div class="endpoint-title"><span class="method-badge method-post">POST</span> [API 14] Book Instant Ride (Radar Broadcast)</div>
        <table class="prop-table">
            <tr><th>Endpoint</th><td><code>POST /rides/book-instant</code></td></tr>
            <tr><th>Auth Required</th><td>Yes (<code>user-api</code>)</td></tr>
        </table>
        <div class="code-title">Request Body:</div>
        <pre>{
  "serviceType": "bike_taxi",
  "pickupAddress": "Arera Colony (E-7), Bhopal",
  "dropoffAddress": "Bhopal Junction Railway Station",
  "pickupLat": 23.2156,
  "pickupLng": 77.4412,
  "dropLat": 23.2682,
  "dropLng": 77.4124,
  "paymentMethod": "Cash",
  "fareAmount": 64.00,
  "promoCode": "ETIOPRIDE"
}</pre>
        <div class="code-title">Response (201 Created):</div>
        <pre>{
  "success": true,
  "statusCode": 201,
  "data": {
    "bookingId": "ETR-INST-8821",
    "status": "Searching",
    "searchTimeoutSeconds": 45,
    "startOtp": "7194",
    "fareAmount": 64.00
  },
  "metadata": { "serverEpochMs": 1731821400000 }
}</pre>
    </div>

    <!-- [API 24] -->
    <div class="endpoint-card">
        <div class="endpoint-title"><span class="method-badge method-post">POST</span> [API 24] Create Advance Scheduled Booking</div>
        <table class="prop-table">
            <tr><th>Endpoint</th><td><code>POST /rides/schedule-reservation</code></td></tr>
            <tr><th>Auth Required</th><td>Yes</td></tr>
        </table>
        <div class="code-title">Request Body:</div>
        <pre>{
  "serviceType": "commercial_taxi",
  "serviceTitle": "Commercial Taxi (Yellow Plate)",
  "pickupAddress": "Arera Colony (E-7), Bhopal",
  "dropoffAddress": "Bhopal Junction Railway Station, Platform 1",
  "pickupLat": 23.2156,
  "pickupLng": 77.4412,
  "dropLat": 23.2682,
  "dropLng": 77.4124,
  "scheduledDateTime": "2026-11-18T08:30:00Z",
  "scheduledDateLabel": "Tomorrow",
  "scheduledTimeSlot": "08:30 AM",
  "advanceGuarantee": true,
  "paymentMode": "Cash",
  "totalFare": 318.10
}</pre>
        <div class="code-title">Response (201 Created):</div>
        <pre>{
  "success": true,
  "statusCode": 201,
  "data": {
    "bookingId": "ETR-SCHED-01",
    "status": "Scheduled",
    "advanceGuarantee": true,
    "driverDispatchMinutesBefore": 30
  },
  "metadata": { "serverEpochMs": 1731821400000 }
}</pre>
    </div>

    <!-- [API 30] -->
    <div class="endpoint-card">
        <div class="endpoint-title"><span class="method-badge method-post">POST</span> [API 30] Book Parcel Order (Dual OTP)</div>
        <table class="prop-table">
            <tr><th>Endpoint</th><td><code>POST /parcels/book-order</code></td></tr>
            <tr><th>Auth Required</th><td>Yes</td></tr>
        </table>
        <div class="code-title">Request Body:</div>
        <pre>{
  "pickupAddress": "Arera Colony (E-7), Bhopal",
  "dropoffAddress": "MP Nagar Zone 1, Bhopal",
  "pickupLat": 23.2156,
  "pickupLng": 77.4412,
  "dropLat": 23.2320,
  "dropLng": 77.4320,
  "receiverName": "Pooja Sharma",
  "receiverPhone": "9826012345",
  "packageCategory": "documents",
  "weightKg": 1.2,
  "vehicleType": "2_wheeler",
  "paymentMethod": "Cash",
  "fareAmount": 85.00
}</pre>
        <div class="code-title">Response (201 Created):</div>
        <pre>{
  "success": true,
  "statusCode": 201,
  "data": {
    "bookingId": "ETP-9842",
    "status": "Booking Confirmed",
    "pickupOtp": "4491",
    "deliveryOtp": "8821",
    "etaMinutes": 8,
    "shareLink": "https://track.etiop.com/p/ETP-9842"
  },
  "metadata": { "serverEpochMs": 1731821400000 }
}</pre>
    </div>

    <!-- [API 46] -->
    <div class="endpoint-card">
        <div class="endpoint-title"><span class="method-badge method-get">GET</span> [API 46] Cold-Start Session Recovery (Active Bookings)</div>
        <table class="prop-table">
            <tr><th>Endpoint</th><td><code>GET /users/active-bookings</code></td></tr>
            <tr><th>Auth Required</th><td>Yes</td></tr>
        </table>
        <div class="code-title">Response (200 OK):</div>
        <pre>{
  "success": true,
  "statusCode": 200,
  "data": {
    "hasActiveRide": true,
    "activeRide": { "bookingId": "ETR-INST-8821", "status": "Confirmed" },
    "hasActiveParcel": false,
    "activeParcel": null
  },
  "metadata": { "serverEpochMs": 1731821400000 }
}</pre>
    </div>

    <!-- [API 49] -->
    <div class="endpoint-card">
        <div class="endpoint-title"><span class="method-badge method-post">POST</span> [API 49] File ₹5,000 Transit Protection Insurance Claim</div>
        <table class="prop-table">
            <tr><th>Endpoint</th><td><code>POST /insurance/claims</code></td></tr>
            <tr><th>Auth Required</th><td>Yes</td></tr>
        </table>
        <div class="code-title">Request Body:</div>
        <pre>{
  "orderId": "ETP-9842",
  "claimType": "Damage",
  "claimedAmount": 2500.0,
  "incidentDescription": "Outer packaging was torn and inner contents damaged.",
  "photoUrls": [
    "https://cdn.etiop.com/claims/ETP-9842_damage1.jpg"
  ]
}</pre>
        <div class="code-title">Response (201 Created):</div>
        <pre>{
  "success": true,
  "statusCode": 201,
  "data": {
    "claimId": "CLM-9912",
    "status": "Under Review",
    "expectedReviewHours": 24,
    "maxCoverageAmount": 5000.0
  },
  "metadata": { "serverEpochMs": 1731821400000 }
}</pre>
    </div>

    <!-- [API 54] -->
    <div class="endpoint-card">
        <div class="endpoint-title"><span class="method-badge method-post">POST</span> [API 54] Submit Customer Support Ticket</div>
        <table class="prop-table">
            <tr><th>Endpoint</th><td><code>POST /support/tickets</code></td></tr>
            <tr><th>Auth Required</th><td>Yes</td></tr>
        </table>
        <div class="code-title">Request Body:</div>
        <pre>{
  "orderId": "ETP-9842",
  "category": "Delayed Delivery",
  "description": "Courier arrived 20 minutes late."
}</pre>
        <div class="code-title">Response (201 Created):</div>
        <pre>{
  "success": true,
  "statusCode": 201,
  "data": {
    "ticketId": "TCK-8812",
    "status": "Open",
    "message": "Ticket created. An agent will respond shortly."
  },
  "metadata": { "serverEpochMs": 1731821400000 }
}</pre>
    </div>

    <h2>4. Database Schema & Data Modeling Directives</h2>
    <pre>
[USERS] 1 ---> N [RIDE_BOOKINGS]
[USERS] 1 ---> N [PARCEL_ORDERS]
[USERS] 1 ---> N [WALLET_TRANSACTIONS]
[USERS] 1 ---> N [EMERGENCY_CONTACTS]
[USERS] 1 ---> N [SUPPORT_TICKETS]
[PARCEL_ORDERS] 1 ---> N [INSURANCE_CLAIMS]
    </pre>

    <div style="text-align: center; margin-top: 40px; color: #64748b; font-size: 8pt; border-top: 1px solid #e2e8f0; padding-top: 15px;">
        Etiop User Mobile Application Master API Specification &copy; 2026. All 55 Endpoints Documented.
    </div>
</div>
</body>
</html>
HTML;

file_put_contents(__DIR__ . '/public/Etiop_User_Mobile_API_Specification.html', $html);
file_put_contents(__DIR__ . '/Etiop_User_Mobile_API_Specification.html', $html);
echo "User HTML Document Generated Successfully.\n";
