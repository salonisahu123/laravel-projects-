<?php

/**
 * Etiop Driver Mobile Application - Master API Specification Document & Postman Collection Generator
 */

$html = <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Etiop Driver Mobile Application – Master Backend API Specification & Contract</title>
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
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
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
            color: #b91c1c;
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
        .badge-red { background: #fee2e2; color: #991b1b; }
        .badge-blue { background: #dbeafe; color: #1e40af; }
        .badge-green { background: #dcfce7; color: #166534; }
        .badge-purple { background: #f3e8ff; color: #6b21a8; }
        
        h2 {
            font-size: 14pt;
            color: #1e293b;
            margin-top: 30px;
            margin-bottom: 15px;
            padding-bottom: 6px;
            border-bottom: 1.5px solid #cbd5e1;
            page-break-after: avoid;
        }
        h3 {
            font-size: 11pt;
            color: #0f172a;
            margin-top: 20px;
            margin-bottom: 10px;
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
            background: #f8fafc;
            border-left: 4px solid #b91c1c;
            padding: 12px 16px;
            margin-bottom: 20px;
            font-size: 9pt;
            color: #334155;
        }
    </style>
</head>
<body>
<div class="document-container">
    <div class="header">
        <h1>Etiop Captain / Driver Mobile Application</h1>
        <div class="subtitle">Master Backend API Specification & Contract (Client Target: Flutter Mobile App)</div>
        <div class="meta-badges">
            <span class="badge badge-red">Build: Production v1.0.0</span>
            <span class="badge badge-blue">Base URL: https://api.etiop.in/api/v1</span>
            <span class="badge badge-green">Auth: JWT Bearer (driver-api)</span>
            <span class="badge badge-purple">58 Endpoints Documented</span>
        </div>
    </div>

    <div class="intro-box">
        <strong>Overview for Mobile App Engineers:</strong> This master specification establishes the strict REST contract, payloads, headers, and response formats for the Etiop Captain / Driver Mobile Application. All endpoints require standard JWT Bearer headers unless marked as guest routes.
    </div>

    <h2>1. Technical Architecture & Standards</h2>
    <table>
        <tr><th>Protocol</th><td>RESTful HTTPS + WebSockets / Pusher Real-Time Protocol</td></tr>
        <tr><th>Base URL</th><td><code>https://api.etiop.in/api/v1</code> (Local: <code>http://localhost:8000/api/v1</code>)</td></tr>
        <tr><th>Default Headers</th><td><code>Accept: application/json</code>, <code>Content-Type: application/json</code></td></tr>
        <tr><th>Authorization</th><td><code>Authorization: Bearer &lt;accessToken&gt;</code> (Guard: <code>driver-api</code>)</td></tr>
        <tr><th>Idempotency</th><td><code>Idempotency-Key: &lt;UUIDv4&gt;</code> (Enforced strictly on financial cashout endpoints)</td></tr>
    </table>

    <h2>2. Complete Master Endpoints Registry</h2>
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
            <tr><td>01</td><td><span class="method-badge method-post">POST</span></td><td>/driver/auth/send-otp</td><td>Auth</td><td>otp_login_screen.dart</td></tr>
            <tr><td>02</td><td><span class="method-badge method-post">POST</span></td><td>/driver/auth/verify-otp</td><td>Auth</td><td>otp_verify_screen.dart</td></tr>
            <tr><td>03</td><td><span class="method-badge method-post">POST</span></td><td>/driver/auth/register</td><td>Auth</td><td>driver_register_screen.dart</td></tr>
            <tr><td>04</td><td><span class="method-badge method-post">POST</span></td><td>/driver/auth/forgot-password</td><td>Auth</td><td>forgot_password_screen.dart</td></tr>
            <tr><td>05</td><td><span class="method-badge method-post">POST</span></td><td>/driver/auth/refresh-token</td><td>Session</td><td>auth_interceptor.dart</td></tr>
            <tr><td>06</td><td><span class="method-badge method-post">POST</span></td><td>/driver/auth/fcm-token</td><td>Session</td><td>firebase_service.dart</td></tr>
            <tr><td>07</td><td><span class="method-badge method-post">POST</span></td><td>/driver/auth/logout</td><td>Session</td><td>settings_screen.dart</td></tr>
            <tr><td>08</td><td><span class="method-badge method-post">POST</span></td><td>/driver/auth/delete-account</td><td>Session</td><td>delete_account_screen.dart</td></tr>
            <tr><td>09</td><td><span class="method-badge method-get">GET</span></td><td>/driver/kyc/status</td><td>KYC</td><td>kyc_status_screen.dart</td></tr>
            <tr><td>10</td><td><span class="method-badge method-post">POST</span></td><td>/driver/kyc/upload</td><td>KYC</td><td>kyc_upload_screen.dart</td></tr>
            <tr><td>11</td><td><span class="method-badge method-get">GET</span></td><td>/driver/profile</td><td>Profile</td><td>driver_profile_screen.dart</td></tr>
            <tr><td>12</td><td><span class="method-badge method-put">PUT</span></td><td>/driver/profile</td><td>Profile</td><td>edit_profile_screen.dart</td></tr>
            <tr><td>13</td><td><span class="method-badge method-post">POST</span></td><td>/driver/duty/toggle</td><td>Duty</td><td>home_radar_screen.dart</td></tr>
            <tr><td>14</td><td><span class="method-badge method-get">GET</span></td><td>/driver/duty/summary</td><td>Duty</td><td>home_radar_screen.dart</td></tr>
            <tr><td>15</td><td><span class="method-badge method-post">POST</span></td><td>/driver/duty/telemetry</td><td>Duty</td><td>location_tracker_service.dart</td></tr>
            <tr><td>16</td><td><span class="method-badge method-get">GET</span></td><td>/driver/hotzones/surge-zones</td><td>Radar</td><td>surge_map_screen.dart</td></tr>
            <tr><td>17</td><td><span class="method-badge method-get">GET</span></td><td>/driver/notifications</td><td>Notifications</td><td>notifications_screen.dart</td></tr>
            <tr><td>18</td><td><span class="method-badge method-patch">PATCH</span></td><td>/driver/notifications/mark-read</td><td>Notifications</td><td>notifications_screen.dart</td></tr>
            <tr><td>19</td><td><span class="method-badge method-get">GET</span></td><td>/driver/trips/active</td><td>Trips</td><td>main_navigation_screen.dart</td></tr>
            <tr><td>20</td><td><span class="method-badge method-get">GET</span></td><td>/driver/trips/{bookingId}</td><td>Trips</td><td>trip_details_screen.dart</td></tr>
            <tr><td>21</td><td><span class="method-badge method-post">POST</span></td><td>/driver/trips/{bookingId}/accept</td><td>Trips</td><td>incoming_request_bottom_sheet.dart</td></tr>
            <tr><td>22</td><td><span class="method-badge method-post">POST</span></td><td>/driver/trips/{bookingId}/reject</td><td>Trips</td><td>incoming_request_bottom_sheet.dart</td></tr>
            <tr><td>23</td><td><span class="method-badge method-patch">PATCH</span></td><td>/driver/trips/{bookingId}/status</td><td>Trips</td><td>live_trip_screen.dart</td></tr>
            <tr><td>24</td><td><span class="method-badge method-post">POST</span></td><td>/driver/trips/{bookingId}/collect-cash</td><td>Trips</td><td>collect_cash_modal.dart</td></tr>
            <tr><td>25</td><td><span class="method-badge method-get">GET</span></td><td>/driver/trips/{bookingId}/invoice</td><td>Trips</td><td>trip_invoice_screen.dart</td></tr>
            <tr><td>26</td><td><span class="method-badge method-post">POST</span></td><td>/driver/trips/{bookingId}/rate-rider</td><td>Trips</td><td>rate_rider_screen.dart</td></tr>
            <tr><td>27</td><td><span class="method-badge method-post">POST</span></td><td>/driver/trips/{bookingId}/cancel</td><td>Trips</td><td>cancel_trip_dialog.dart</td></tr>
            <tr><td>28</td><td><span class="method-badge method-get">GET</span></td><td>/driver/trips/{bookingId}/chat</td><td>Trips</td><td>driver_chat_screen.dart</td></tr>
            <tr><td>29</td><td><span class="method-badge method-post">POST</span></td><td>/driver/trips/{bookingId}/chat</td><td>Trips</td><td>driver_chat_screen.dart</td></tr>
            <tr><td>30</td><td><span class="method-badge method-get">GET</span></td><td>/driver/trips/my-deliveries</td><td>Trips</td><td>deliveries_list_screen.dart</td></tr>
            <tr><td>31</td><td><span class="method-badge method-get">GET</span></td><td>/driver/trips/history</td><td>Trips</td><td>ride_history_screen.dart</td></tr>
            <tr><td>32</td><td><span class="method-badge method-get">GET</span></td><td>/driver/scheduled</td><td>Trips</td><td>scheduled_rides_screen.dart</td></tr>
            <tr><td>33</td><td><span class="method-badge method-post">POST</span></td><td>/driver/parcels/create-order</td><td>Parcels</td><td>manual_parcel_booking_screen.dart</td></tr>
            <tr><td>34</td><td><span class="method-badge method-post">POST</span></td><td>/driver/parcels/{bookingId}/verify-pickup</td><td>Parcels</td><td>parcel_pickup_screen.dart</td></tr>
            <tr><td>35</td><td><span class="method-badge method-post">POST</span></td><td>/driver/parcels/{bookingId}/verify-delivery</td><td>Parcels</td><td>parcel_delivery_screen.dart</td></tr>
            <tr><td>36</td><td><span class="method-badge method-get">GET</span></td><td>/driver/vehicles</td><td>Vehicles</td><td>vehicles_list_screen.dart</td></tr>
            <tr><td>37</td><td><span class="method-badge method-post">POST</span></td><td>/driver/vehicles</td><td>Vehicles</td><td>add_vehicle_screen.dart</td></tr>
            <tr><td>38</td><td><span class="method-badge method-patch">PATCH</span></td><td>/driver/vehicles/{id}/set-active</td><td>Vehicles</td><td>vehicles_list_screen.dart</td></tr>
            <tr><td>39</td><td><span class="method-badge method-put">PUT</span></td><td>/driver/vehicles/{id}</td><td>Vehicles</td><td>edit_vehicle_screen.dart</td></tr>
            <tr><td>40</td><td><span class="method-badge method-delete">DELETE</span></td><td>/driver/vehicles/{id}</td><td>Vehicles</td><td>vehicles_list_screen.dart</td></tr>
            <tr><td>41</td><td><span class="method-badge method-get">GET</span></td><td>/driver/wallet/balance</td><td>Wallet</td><td>wallet_dashboard_screen.dart</td></tr>
            <tr><td>42</td><td><span class="method-badge method-get">GET</span></td><td>/driver/wallet/earnings-chart</td><td>Wallet</td><td>earnings_analytics_screen.dart</td></tr>
            <tr><td>43</td><td><span class="method-badge method-post">POST</span></td><td>/driver/wallet/cashout</td><td>Wallet</td><td>cashout_screen.dart</td></tr>
            <tr><td>44</td><td><span class="method-badge method-get">GET</span></td><td>/driver/wallet/bank-accounts</td><td>Wallet</td><td>bank_accounts_screen.dart</td></tr>
            <tr><td>45</td><td><span class="method-badge method-post">POST</span></td><td>/driver/wallet/bank-accounts</td><td>Wallet</td><td>add_bank_account_screen.dart</td></tr>
            <tr><td>46</td><td><span class="method-badge method-delete">DELETE</span></td><td>/driver/wallet/bank-accounts/{id}</td><td>Wallet</td><td>bank_accounts_screen.dart</td></tr>
            <tr><td>47</td><td><span class="method-badge method-get">GET</span></td><td>/driver/wallet/statement</td><td>Wallet</td><td>statement_screen.dart</td></tr>
            <tr><td>48</td><td><span class="method-badge method-get">GET</span></td><td>/driver/wallet/statement/print</td><td>Wallet</td><td>statement_screen.dart</td></tr>
            <tr><td>49</td><td><span class="method-badge method-get">GET</span></td><td>/driver/wallet/transactions</td><td>Wallet</td><td>wallet_passbook_screen.dart</td></tr>
            <tr><td>50</td><td><span class="method-badge method-get">GET</span></td><td>/driver/incentives/daily-targets</td><td>Incentives</td><td>daily_incentives_screen.dart</td></tr>
            <tr><td>51</td><td><span class="method-badge method-post">POST</span></td><td>/driver/incentives/claim-tier</td><td>Incentives</td><td>daily_incentives_screen.dart</td></tr>
            <tr><td>52</td><td><span class="method-badge method-get">GET</span></td><td>/driver/incentives/ratings</td><td>Incentives</td><td>ratings_feedback_screen.dart</td></tr>
            <tr><td>53</td><td><span class="method-badge method-get">GET</span></td><td>/driver/support/faqs</td><td>Support</td><td>helpdesk_faq_screen.dart</td></tr>
            <tr><td>54</td><td><span class="method-badge method-post">POST</span></td><td>/driver/support/ticket</td><td>Support</td><td>create_ticket_screen.dart</td></tr>
            <tr><td>55</td><td><span class="method-badge method-get">GET</span></td><td>/driver/support/tickets</td><td>Support</td><td>ticket_history_screen.dart</td></tr>
            <tr><td>56</td><td><span class="method-badge method-get">GET</span></td><td>/driver/tools/ledger</td><td>Ledger</td><td>expense_ledger_screen.dart</td></tr>
            <tr><td>57</td><td><span class="method-badge method-post">POST</span></td><td>/driver/tools/ledger/entry</td><td>Ledger</td><td>add_expense_modal.dart</td></tr>
            <tr><td>58</td><td><span class="method-badge method-get">GET</span></td><td>/driver/safety/emergency-contacts</td><td>Safety</td><td>safety_center_screen.dart</td></tr>
            <tr><td>59</td><td><span class="method-badge method-post">POST</span></td><td>/driver/safety/sos-trigger</td><td>Safety</td><td>sos_panic_dialog.dart</td></tr>
        </tbody>
    </table>

    <div class="page-break"></div>

    <h2>3. Detailed Technical Endpoint Specifications</h2>

    <!-- [API 01] -->
    <div class="endpoint-card">
        <div class="endpoint-title"><span class="method-badge method-post">POST</span> [API 01] Send Mobile OTP</div>
        <table class="prop-table">
            <tr><th>Endpoint</th><td><code>POST /driver/auth/send-otp</code></td></tr>
            <tr><th>Auth Required</th><td>No (Guest Route)</td></tr>
            <tr><th>Rate Limit</th><td>5 requests per 10 minutes per phone number</td></tr>
        </table>
        <div class="code-title">Request Body:</div>
        <pre>{
  "phoneNumber": "+251912345678"
}</pre>
        <div class="code-title">Response (200 OK):</div>
        <pre>{
  "success": true,
  "message": "6-digit OTP sent successfully to +251912345678",
  "data": {
    "phoneNumber": "+251912345678",
    "resendTimeoutSeconds": 60,
    "debugOtp": "719482"
  }
}</pre>
    </div>

    <!-- [API 02] -->
    <div class="endpoint-card">
        <div class="endpoint-title"><span class="method-badge method-post">POST</span> [API 02] Verify OTP & Issue JWT</div>
        <table class="prop-table">
            <tr><th>Endpoint</th><td><code>POST /driver/auth/verify-otp</code></td></tr>
            <tr><th>Auth Required</th><td>No</td></tr>
        </table>
        <div class="code-title">Request Body:</div>
        <pre>{
  "phoneNumber": "+251912345678",
  "otp": "719482",
  "fcmToken": "fcm_token_sample_123"
}</pre>
        <div class="code-title">Response (200 OK):</div>
        <pre>{
  "success": true,
  "message": "Driver authenticated successfully.",
  "data": {
    "tokenType": "Bearer",
    "accessToken": "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...",
    "expiresIn": 86400,
    "captain": {
      "id": 12,
      "name": "Dawit Haile",
      "phone": "+251912345678",
      "verificationStatus": "verified",
      "isOnline": false,
      "rating": 4.90
    }
  }
}</pre>
    </div>

    <!-- [API 13] -->
    <div class="endpoint-card">
        <div class="endpoint-title"><span class="method-badge method-post">POST</span> [API 13] Switch Online / Offline Duty Switch</div>
        <table class="prop-table">
            <tr><th>Endpoint</th><td><code>POST /driver/duty/toggle</code></td></tr>
            <tr><th>Auth Required</th><td>Yes (<code>driver-api</code>)</td></tr>
        </table>
        <div class="code-title">Request Body:</div>
        <pre>{
  "isOnline": true,
  "activeVehicleId": "1"
}</pre>
        <div class="code-title">Response (200 OK):</div>
        <pre>{
  "success": true,
  "message": "You are now ONLINE and ready for ride requests.",
  "data": {
    "isOnline": true,
    "activeVehicleId": "1"
  }
}</pre>
    </div>

    <!-- [API 17] -->
    <div class="endpoint-card">
        <div class="endpoint-title"><span class="method-badge method-get">GET</span> [API 17] Restore Active Ongoing Trip (Cold Start Recovery)</div>
        <table class="prop-table">
            <tr><th>Endpoint</th><td><code>GET /driver/trips/active</code></td></tr>
            <tr><th>Auth Required</th><td>Yes</td></tr>
        </table>
        <div class="code-title">Response (200 OK):</div>
        <pre>{
  "success": true,
  "hasActiveTrip": true,
  "data": {
    "bookingId": 10492,
    "rideCode": "RAP-10492",
    "status": "in_progress",
    "pickupAddress": "Bole Medhanealem, Addis Ababa",
    "dropoffAddress": "Kazanchis, Addis Ababa",
    "fareAmount": 320.00,
    "distanceKm": 4.8,
    "vehicleType": "Bike",
    "paymentMethod": "Cash",
    "customer": {
      "name": "Almaz Ayana",
      "phone": "+251913456789"
    }
  }
}</pre>
    </div>

    <!-- [API 21] -->
    <div class="endpoint-card">
        <div class="endpoint-title"><span class="method-badge method-patch">PATCH</span> [API 21] Trip Lifecycle Status Change & Start OTP Verification</div>
        <table class="prop-table">
            <tr><th>Endpoint</th><td><code>PATCH /driver/trips/{bookingId}/status</code></td></tr>
            <tr><th>Auth Required</th><td>Yes</td></tr>
        </table>
        <div class="code-title">Request Body (Start Trip with Passenger 4-digit PIN):</div>
        <pre>{
  "status": "In Progress",
  "startOtp": "7194",
  "driverLat": 8.9950,
  "driverLng": 38.7880
}</pre>
        <div class="code-title">Response (200 OK):</div>
        <pre>{
  "success": true,
  "message": "Trip status successfully updated to 'In Progress'.",
  "data": {
    "bookingId": 10492,
    "rideCode": "RAP-10492",
    "status": "In Progress"
  }
}</pre>
    </div>

    <!-- [API 41] -->
    <div class="endpoint-card">
        <div class="endpoint-title"><span class="method-badge method-post">POST</span> [API 41] Instant Bank Cashout Transfer Request</div>
        <table class="prop-table">
            <tr><th>Endpoint</th><td><code>POST /driver/wallet/cashout</code></td></tr>
            <tr><th>Required Header</th><td><code>Idempotency-Key: &lt;UUIDv4&gt;</code></td></tr>
            <tr><th>Auth Required</th><td>Yes</td></tr>
        </table>
        <div class="code-title">Request Body:</div>
        <pre>{
  "amount": 1200.00,
  "bankAccountId": 1
}</pre>
        <div class="code-title">Response (200 OK):</div>
        <pre>{
  "success": true,
  "message": "Cashout request initiated. Transferred via instant banking gateway.",
  "data": {
    "cashoutId": 18,
    "transferCode": "TRF-8F921B",
    "amount": 1200.00,
    "fee": 0.00,
    "netTransferred": 1200.00,
    "currency": "ETB",
    "bankName": "Commercial Bank of Ethiopia",
    "accountNumberMasked": "••••••••4829",
    "remainingWalletBalance": 2280.00,
    "status": "completed",
    "transferredAt": "2026-11-17T05:25:00+00:00"
  }
}</pre>
    </div>

    <!-- [API 48] -->
    <div class="endpoint-card">
        <div class="endpoint-title"><span class="method-badge method-get">GET</span> [API 48] Daily Milestone Incentive Targets & Progress</div>
        <table class="prop-table">
            <tr><th>Endpoint</th><td><code>GET /driver/incentives/daily-targets</code></td></tr>
            <tr><th>Auth Required</th><td>Yes</td></tr>
        </table>
        <div class="code-title">Response (200 OK):</div>
        <pre>{
  "success": true,
  "todayProgress": {
    "completedTrips": 5,
    "targetDate": "2026-11-17",
    "activeTier": 1
  },
  "tiers": [
    {
      "id": 1,
      "tier": 1,
      "name": "Tier 1 Milestone",
      "requiredTrips": 4,
      "completedTrips": 4,
      "rewardAmount": 100.00,
      "currency": "ETB",
      "isCompleted": true,
      "isClaimed": false,
      "canClaim": true
    }
  ]
}</pre>
    </div>

    <!-- [API 57] -->
    <div class="endpoint-card">
        <div class="endpoint-title"><span class="method-badge method-post">POST</span> [API 57] Emergency SOS Panic Trigger</div>
        <table class="prop-table">
            <tr><th>Endpoint</th><td><code>POST /driver/safety/sos-trigger</code></td></tr>
            <tr><th>Auth Required</th><td>Yes</td></tr>
        </table>
        <div class="code-title">Request Body:</div>
        <pre>{
  "latitude": 8.9950,
  "longitude": 38.7880,
  "batteryLevel": 78,
  "bookingId": "RAP-10492",
  "reason": "Accident / Threatening passenger",
  "speed": 0.0
}</pre>
        <div class="code-title">Response (200 OK):</div>
        <pre>{
  "success": true,
  "message": "Emergency SOS triggered! Real-time telemetry broadcasted to Etiop Control Room and Federal Police (991).",
  "data": {
    "alertId": "SOS-00012",
    "status": "DISPATCHED_TO_CONTROL_ROOM",
    "timestamp": "2026-11-17T05:35:00+00:00"
  }
}</pre>
    </div>

    <h2>4. Real-Time Socket Events (WebSockets / Pusher)</h2>
    <div class="endpoint-card">
        <div class="endpoint-title">Event: <code>ride.incoming</code> (Channel: <code>private-driver.{driverId}</code>)</div>
        <div class="code-title">Payload Dispatched on Incoming Ride Alert (15s Countdown):</div>
        <pre>{
  "event": "ride.incoming",
  "data": {
    "rideId": 10492,
    "rideCode": "RAP-10492",
    "customer": {
      "name": "Almaz Ayana",
      "phone": "+251913456789",
      "rating": 4.90
    },
    "pickupAddress": "Bole Medhanialem, Addis Ababa",
    "dropoffAddress": "Kazanchis, Addis Ababa",
    "distanceKm": 4.8,
    "estimatedFare": 320.00,
    "currency": "ETB",
    "vehicleType": "Bike",
    "expiresInSeconds": 15,
    "acceptEndpoint": "/api/v1/driver/trips/RAP-10492/accept",
    "rejectEndpoint": "/api/v1/driver/trips/RAP-10492/reject"
  }
}</pre>
    </div>

    <h2>5. Database Schema & Data Modeling Directives</h2>
    <pre>
[DRIVERS] 1 ---> N [DRIVER_VEHICLES] (Max 2 Allowed)
[DRIVERS] 1 ---> 1 [DRIVER_WALLETS]
[DRIVERS] 1 ---> N [WALLET_TRANSACTIONS]
[DRIVERS] 1 ---> N [BANK_ACCOUNTS] (CBE, Awash, Dashen)
[DRIVERS] 1 ---> N [CASHOUT_REQUESTS]
[DRIVERS] 1 ---> N [DRIVER_EXPENSES] (Ledger: Fuel, Toll, Maintenance)
[DRIVERS] 1 ---> N [SUPPORT_TICKETS]
[DRIVERS] 1 ---> N [SOS_ALERTS]
[DRIVERS] 1 ---> N [RIDE_BOOKINGS]
    </pre>

    <div style="text-align: center; margin-top: 40px; color: #64748b; font-size: 8pt; border-top: 1px solid #e2e8f0; padding-top: 15px;">
        Etiop Captain Mobile Application Master API Specification &copy; 2026. All Rights Reserved.
    </div>
</div>
</body>
</html>
HTML;

file_put_contents(__DIR__ . '/public/Etiop_Driver_Mobile_API_Specification.html', $html);
file_put_contents(__DIR__ . '/Etiop_Driver_Mobile_API_Specification.html', $html);
echo "HTML Document Generated Successfully.\n";

// Render to PDF using Google Chrome Headless
$chromePath = 'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe';
if (file_exists($chromePath)) {
    $htmlPath = realpath(__DIR__ . '/public/Etiop_Driver_Mobile_API_Specification.html');
    $pdfPath = __DIR__ . '/Etiop Driver Mobile Application – Master Backend API Specification & Contract.pdf';
    $publicPdfPath = __DIR__ . '/public/Etiop Driver Mobile Application – Master Backend API Specification & Contract.pdf';

    $cmd = "\"{$chromePath}\" --headless --disable-gpu --no-pdf-header-footer --print-to-pdf=\"{$pdfPath}\" \"{$htmlPath}\"";
    exec($cmd, $output, $returnVar);

    if ($returnVar === 0 && file_exists($pdfPath)) {
        copy($pdfPath, $publicPdfPath);
        echo "PDF Document Generated Successfully: " . filesize($pdfPath) . " bytes\n";
    } else {
        echo "PDF Generation command exited with code {$returnVar}\n";
    }
} else {
    echo "Chrome not found at {$chromePath}\n";
}
