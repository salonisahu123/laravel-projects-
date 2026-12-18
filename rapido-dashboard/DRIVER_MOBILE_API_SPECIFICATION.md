# Etiop Captain / Driver Mobile Application – Master API Specification & Contract
**Client Target:** Flutter Driver/Captain Mobile Application  
**Base URL:** `https://api.etiop.in/api/v1` (Local Testing: `http://localhost:8000/api/v1`)  
**Protocol:** RESTful HTTPS + JSON + WebSocket / SSE Telemetry  
**Authentication:** JWT Bearer Token (`Authorization: Bearer <accessToken>`)  
**Guard:** `driver-api`  

---

## Global Standards for Flutter Developers

### 1. Request Headers
```http
Content-Type: application/json
Accept: application/json
Authorization: Bearer <JWT_ACCESS_TOKEN>
```
*Note: For multipart uploads (KYC docs, vehicles, avatar), omit `Content-Type: application/json` so Flutter sets boundary automatically.*

### 2. Standard Success Response Envelope
```json
{
  "success": true,
  "message": "Operation completed successfully.",
  "data": { ... }
}
```

### 3. Standard Error Response Envelope
```json
{
  "success": false,
  "message": "Human-readable error description.",
  "errors": {
    "fieldName": ["Validation issue details"]
  }
}
```

---

## 1. Authentication & Onboarding (Guest Routes)

### [API 01] Send Mobile OTP
- **Method:** `POST`
- **Endpoint:** `/driver/auth/send-otp`
- **Auth Required:** No
- **Rate Limit:** 5 requests per 10 mins

#### Request Body:
```json
{
  "phoneNumber": "+251912345678"
}
```

#### Response (200 OK):
```json
{
  "success": true,
  "message": "6-digit OTP sent successfully to +251912345678",
  "data": {
    "phoneNumber": "+251912345678",
    "resendTimeoutSeconds": 60,
    "debugOtp": "719482"
  }
}
```

---

### [API 02] Verify OTP & JWT Issue
- **Method:** `POST`
- **Endpoint:** `/driver/auth/verify-otp`
- **Auth Required:** No

#### Request Body:
```json
{
  "phoneNumber": "+251912345678",
  "otp": "719482",
  "fcmToken": "fcm_device_token_xyz"
}
```

#### Response (200 OK):
```json
{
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
}
```

---

### [API 03] Register New Captain
- **Method:** `POST`
- **Endpoint:** `/driver/auth/register`
- **Auth Required:** No

#### Request Body:
```json
{
  "name": "Dawit Haile",
  "email": "dawit@etiop.in",
  "phone": "+251912345678",
  "vehicleType": "Bike",
  "vehicleModel": "TVS Apache RTR",
  "vehicleNumber": "ET-AA-2-10492",
  "licenseNumber": "DL-ET-98214"
}
```

#### Response (201 Created):
```json
{
  "success": true,
  "message": "Driver account registered successfully. Please verify OTP to proceed with KYC.",
  "data": {
    "driverId": 12,
    "name": "Dawit Haile",
    "phone": "+251912345678",
    "status": "pending_verification"
  }
}
```

---

### [API 04] Forgot Password / Reset PIN
- **Method:** `POST`
- **Endpoint:** `/driver/auth/forgot-password`
- **Auth Required:** No

#### Request Body:
```json
{
  "phoneNumber": "+251912345678"
}
```

#### Response (200 OK):
```json
{
  "success": true,
  "message": "Password reset instructions sent via SMS."
}
```

---

## 2. Session, Security & FCM Management

### [API 05] Refresh JWT Token
- **Method:** `POST`
- **Endpoint:** `/driver/auth/refresh-token`
- **Auth Required:** Yes (`Authorization: Bearer <token>`)

#### Response (200 OK):
```json
{
  "success": true,
  "data": {
    "accessToken": "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...",
    "tokenType": "Bearer",
    "expiresIn": 86400
  }
}
```

---

### [API 06] Update FCM Device Push Token
- **Method:** `POST`
- **Endpoint:** `/driver/auth/fcm-token`
- **Auth Required:** Yes

#### Request Body:
```json
{
  "fcmToken": "eK38b29fL_10498...new_fcm_token"
}
```

#### Response (200 OK):
```json
{
  "success": true,
  "message": "FCM device token synchronized successfully."
}
```

---

### [API 07] Driver Logout
- **Method:** `POST`
- **Endpoint:** `/driver/auth/logout`
- **Auth Required:** Yes

#### Response (200 OK):
```json
{
  "success": true,
  "message": "Driver logged out successfully. Token invalidated."
}
```

---

### [API 08] Delete Account (GDPR Compliance)
- **Method:** `POST`
- **Endpoint:** `/driver/auth/delete-account`
- **Auth Required:** Yes

#### Request Body:
```json
{
  "reason": "Retiring from ride sharing"
}
```

#### Response (200 OK):
```json
{
  "success": true,
  "message": "Driver account marked for deletion. Data anonymized."
}
```

---

## 3. KYC & Document Verification

### [API 09] Check KYC Verification Status
- **Method:** `GET`
- **Endpoint:** `/driver/kyc/status`
- **Auth Required:** Yes

#### Response (200 OK):
```json
{
  "success": true,
  "data": {
    "status": "under_review",
    "progress": "4/4",
    "rejectionReason": null,
    "documents": {
      "aadharCard": true,
      "drivingLicense": true,
      "vehicleRc": true,
      "driverSelfie": true
    }
  }
}
```
*Possible `status` values:* `pending`, `under_review`, `verified`, `rejected`

---

### [API 10] Upload KYC Documents
- **Method:** `POST`
- **Endpoint:** `/driver/kyc/upload`
- **Auth Required:** Yes
- **Content-Type:** `multipart/form-data`

#### Form Fields:
- `aadhar_card`: File (JPG, PNG, PDF max 5MB)
- `driving_license`: File (JPG, PNG, PDF max 5MB)
- `vehicle_rc`: File (JPG, PNG, PDF max 5MB)
- `driver_selfie`: File (JPG, PNG max 5MB)

#### Response (200 OK):
```json
{
  "success": true,
  "message": "KYC documents uploaded successfully. Status moved to under review.",
  "data": {
    "status": "under_review",
    "progress": "4/4"
  }
}
```

---

## 4. Driver Profile Management

### [API 11] Get Profile
- **Method:** `GET`
- **Endpoint:** `/driver/profile`
- **Auth Required:** Yes

#### Response (200 OK):
```json
{
  "success": true,
  "data": {
    "id": 12,
    "name": "Dawit Haile",
    "email": "dawit@etiop.in",
    "phone": "+251912345678",
    "avatar": "https://api.etiop.in/storage/avatars/driver_12.jpg",
    "rating": 4.90,
    "city": "Addis Ababa",
    "emergencyContact": "+251911223344",
    "verificationStatus": "verified",
    "isOnline": true,
    "verifiedBadges": {
      "licenseVerified": true,
      "policeVerification": true,
      "topRated": true
    },
    "vehicle": {
      "type": "Bike",
      "model": "TVS Apache RTR",
      "plateNumber": "ET-AA-2-10492"
    }
  }
}
```

---

### [API 12] Update Profile
- **Method:** `PUT`
- **Endpoint:** `/driver/profile`
- **Auth Required:** Yes

#### Request Body:
```json
{
  "name": "Dawit Haile",
  "email": "dawit.new@etiop.in",
  "emergencyContact": "+251911223344"
}
```

#### Response (200 OK):
```json
{
  "success": true,
  "message": "Profile updated successfully.",
  "data": {
    "name": "Dawit Haile",
    "email": "dawit.new@etiop.in",
    "emergencyContact": "+251911223344"
  }
}
```

---

## 5. Duty, Online/Offline Toggle & Live Telemetry

### [API 13] Toggle Online/Offline Duty Switch
- **Method:** `POST`
- **Endpoint:** `/driver/duty/toggle`
- **Auth Required:** Yes

#### Request Body:
```json
{
  "isOnline": true,
  "activeVehicleId": "1"
}
```

#### Response (200 OK):
```json
{
  "success": true,
  "message": "You are now ONLINE and ready for ride requests.",
  "data": {
    "isOnline": true,
    "activeVehicleId": "1"
  }
}
```
*Note: Returns 403 Forbidden if driver KYC is not `verified`.*

---

### [API 14] Get Today's Duty & Earnings Summary
- **Method:** `GET`
- **Endpoint:** `/driver/duty/summary`
- **Auth Required:** Yes

#### Response (200 OK):
```json
{
  "success": true,
  "data": {
    "todayEarnings": 1450.00,
    "completedOrders": 7,
    "onlineDutyHours": 6.5,
    "acceptanceRate": 96.5,
    "currency": "ETB"
  }
}
```

---

### [API 15] Ingest GPS Telemetry (Periodic Background 5s-10s)
- **Method:** `POST`
- **Endpoint:** `/driver/duty/telemetry`
- **Auth Required:** Yes

#### Request Body:
```json
{
  "latitude": 8.9950,
  "longitude": 38.7880,
  "bearing": 180.5,
  "speedKmph": 35.4
}
```

#### Response (200 OK):
```json
{
  "success": true,
  "message": "Telemetry acknowledged.",
  "timestamp": "2026-11-17T05:30:00+00:00"
}
```

---

### [API 16] High-Demand Hotzones & Surge Multipliers
- **Method:** `GET`
- **Endpoint:** `/driver/hotzones/surge-zones`
- **Auth Required:** Yes

#### Response (200 OK):
```json
{
  "success": true,
  "data": {
    "zones": [
      {
        "id": "zone_bole",
        "name": "Bole Medhanealem & Airport",
        "latitude": 8.9950,
        "longitude": 38.7880,
        "radiusMeters": 2500,
        "surgeMultiplier": 1.4,
        "surgeBadge": "+40 ETB",
        "demandLevel": "HIGH"
      },
      {
        "id": "zone_piassa",
        "name": "Piassa & Churchill Ave",
        "latitude": 9.0300,
        "longitude": 38.7500,
        "radiusMeters": 1800,
        "surgeMultiplier": 1.25,
        "surgeBadge": "+25 ETB",
        "demandLevel": "MEDIUM"
      }
    ]
  }
}
```

---

## 6. Trips & On-Demand Order Lifecycle

### [API 17] Get Active Ongoing Trip (Cold Start Recovery)
- **Method:** `GET`
- **Endpoint:** `/driver/trips/active`
- **Auth Required:** Yes

#### Response (200 OK):
```json
{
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
}
```

---

### [API 18] Show Trip Details
- **Method:** `GET`
- **Endpoint:** `/driver/trips/{bookingId}`
- **Auth Required:** Yes

#### Response (200 OK):
```json
{
  "success": true,
  "data": {
    "bookingId": 10492,
    "rideCode": "RAP-10492",
    "status": "accepted",
    "pickupAddress": "Bole Medhanealem, Addis Ababa",
    "dropoffAddress": "Kazanchis, Addis Ababa",
    "distanceKm": 4.8,
    "fareAmount": 320.00,
    "vehicleType": "Bike",
    "paymentMethod": "Telebirr",
    "paymentStatus": "pending",
    "createdAt": "2026-11-17T05:15:00+00:00",
    "customer": {
      "name": "Almaz Ayana",
      "phone": "+251913456789"
    }
  }
}
```

---

### [API 19] Accept Incoming Ride (Within 15s Countdown)
- **Method:** `POST`
- **Endpoint:** `/driver/trips/{bookingId}/accept`
- **Auth Required:** Yes

#### Response (200 OK):
```json
{
  "success": true,
  "message": "Ride accepted successfully. Proceed to pickup location.",
  "data": {
    "bookingId": 10492,
    "rideCode": "RAP-10492",
    "status": "accepted",
    "pickupAddress": "Bole Medhanealem, Addis Ababa"
  }
}
```

---

### [API 20] Reject Incoming Ride
- **Method:** `POST`
- **Endpoint:** `/driver/trips/{bookingId}/reject`
- **Auth Required:** Yes

#### Request Body:
```json
{
  "reason": "Traffic congestion on current route"
}
```

#### Response (200 OK):
```json
{
  "success": true,
  "message": "Ride request declined.",
  "reason": "Traffic congestion on current route"
}
```

---

### [API 21] Update Trip Lifecycle Status & Verify Start OTP
- **Method:** `PATCH`
- **Endpoint:** `/driver/trips/{bookingId}/status`
- **Auth Required:** Yes

#### Request Body (When Arrived at Pickup):
```json
{
  "status": "Arrived",
  "driverLat": 8.9950,
  "driverLng": 38.7880
}
```

#### Request Body (When Starting Trip with Passenger OTP):
```json
{
  "status": "In Progress",
  "startOtp": "7194",
  "driverLat": 8.9950,
  "driverLng": 38.7880
}
```

#### Request Body (When Completed at Destination):
```json
{
  "status": "completed",
  "driverLat": 9.0200,
  "driverLng": 38.7600
}
```

#### Response (200 OK):
```json
{
  "success": true,
  "message": "Trip status successfully updated to 'In Progress'.",
  "data": {
    "bookingId": 10492,
    "rideCode": "RAP-10492",
    "status": "In Progress"
  }
}
```

---

### [API 22] Confirm Cash Ride Collection
- **Method:** `POST`
- **Endpoint:** `/driver/trips/{bookingId}/collect-cash`
- **Auth Required:** Yes

#### Request Body:
```json
{
  "cashCollected": 320.00,
  "isFullAmountReceived": true
}
```

#### Response (200 OK):
```json
{
  "success": true,
  "message": "Cash payment verified and settled successfully.",
  "data": {
    "bookingId": 10492,
    "cashCollected": 320.00,
    "isPaid": true
  }
}
```

---

### [API 23] View Itemized Trip Invoice
- **Method:** `GET`
- **Endpoint:** `/driver/trips/{bookingId}/invoice`
- **Auth Required:** Yes

#### Response (200 OK):
```json
{
  "success": true,
  "data": {
    "rideCode": "RAP-10492",
    "totalFare": 320.00,
    "currency": "ETB",
    "itemized": {
      "baseFare": 40.00,
      "distanceCharge": 224.00,
      "taxesAndFees": 16.00,
      "platformCommission": 48.00
    },
    "captainEarnings": 272.00,
    "paymentMethod": "Cash",
    "paymentStatus": "paid"
  }
}
```

---

### [API 24] Rate Passenger
- **Method:** `POST`
- **Endpoint:** `/driver/trips/{bookingId}/rate-rider`
- **Auth Required:** Yes

#### Request Body:
```json
{
  "rating": 5,
  "feedbackTags": ["Polite", "Ready on time", "Respectful"]
}
```

#### Response (200 OK):
```json
{
  "success": true,
  "message": "Rider rated successfully. Returning to Radar."
}
```

---

### [API 25] Cancel Trip with Reason
- **Method:** `POST`
- **Endpoint:** `/driver/trips/{bookingId}/cancel`
- **Auth Required:** Yes

#### Request Body:
```json
{
  "reason": "Rider did not show up after 5 minutes waiting",
  "waitingTimeMins": 6
}
```

#### Response (200 OK):
```json
{
  "success": true,
  "message": "Ride cancelled.",
  "cancellationFee": 25.00
}
```

---

### [API 26] In-Trip Chat Messages
- **Method:** `GET`
- **Endpoint:** `/driver/trips/{bookingId}/chat`
- **Auth Required:** Yes

#### Response (200 OK):
```json
{
  "success": true,
  "data": {
    "messages": [
      {
        "id": 1,
        "sender": "rider",
        "text": "I am standing next to the pharmacy entrance.",
        "sentAt": "2026-11-17T05:22:00+00:00"
      },
      {
        "id": 2,
        "sender": "driver",
        "text": "Yes, I see you. Pulling over.",
        "sentAt": "2026-11-17T05:23:00+00:00"
      }
    ]
  }
}
```

---

### [API 27] Send Chat Message to Passenger
- **Method:** `POST`
- **Endpoint:** `/driver/trips/{bookingId}/chat`
- **Auth Required:** Yes

#### Request Body:
```json
{
  "message": "I have arrived at the pickup location."
}
```

#### Response (201 Created):
```json
{
  "success": true,
  "message": "Message sent to passenger.",
  "data": {
    "id": 105,
    "sender": "driver",
    "text": "I have arrived at the pickup location.",
    "sentAt": "2026-11-17T05:24:00+00:00"
  }
}
```

---

### [API 28] My Deliveries List (Tabbed Filter)
- **Method:** `GET`
- **Endpoint:** `/driver/trips/my-deliveries?tab=active`
- **Query Params:** `tab=active` | `completed` | `cancelled`
- **Auth Required:** Yes

#### Response (200 OK):
```json
{
  "success": true,
  "tab": "active",
  "data": [ ... ],
  "meta": {
    "currentPage": 1,
    "total": 3
  }
}
```

---

### [API 29] Trip History (Paginated)
- **Method:** `GET`
- **Endpoint:** `/driver/trips/history?filter=all&page=1&limit=20`
- **Auth Required:** Yes

#### Response (200 OK):
```json
{
  "success": true,
  "data": [
    {
      "id": 10480,
      "ride_code": "RAP-10480",
      "status": "completed",
      "fare_amount": "280.00",
      "pickup_address": "Piassa, Addis Ababa",
      "dropoffAddress": "Bole, Addis Ababa",
      "created_at": "2026-11-16T18:30:00.000000Z"
    }
  ],
  "meta": {
    "currentPage": 1,
    "total": 84
  }
}
```

---

### [API 30] Advance Scheduled Reservations Queue
- **Method:** `GET`
- **Endpoint:** `/driver/scheduled`
- **Auth Required:** Yes

#### Response (200 OK):
```json
{
  "success": true,
  "data": {
    "scheduledQueue": [
      {
        "bookingId": "SCH-9021",
        "scheduledTime": "2026-11-17T08:30:00+00:00",
        "serviceType": "Airport Transfer",
        "pickupAddress": "Bole Medhanealem Mall",
        "dropoffAddress": "Bole Intl. Airport Terminal 2",
        "estimatedFare": 450.00,
        "currency": "ETB"
      }
    ]
  }
}
```

---

## 7. Parcel Logistics & Dual-OTP Verification

### [API 31] Captain Manual Consignment Booking
- **Method:** `POST`
- **Endpoint:** `/driver/parcels/create-order`
- **Auth Required:** Yes

#### Request Body:
```json
{
  "senderName": "Abebe Bikila",
  "senderPhone": "+251911887766",
  "receiverName": "Derartu Tulu",
  "receiverPhone": "+251912998877",
  "packageCategory": "Documents",
  "weightKg": 1.5,
  "pickupAddress": "Kazanchis, Commercial Bank Tower",
  "dropoffAddress": "Bole Rwanda Embassy",
  "priceQuote": 250.00
}
```

#### Response (201 Created):
```json
{
  "success": true,
  "message": "Parcel consignment order created successfully.",
  "data": {
    "consignmentId": "PAR-E9104A",
    "status": "order_created",
    "pickupOtp": "4491",
    "deliveryOtp": "8821",
    "priceQuote": 250.00,
    "currency": "ETB"
  }
}
```

---

### [API 32] Verify Parcel Pickup (Pickup OTP)
- **Method:** `POST`
- **Endpoint:** `/driver/parcels/{bookingId}/verify-pickup`
- **Auth Required:** Yes

#### Request Body:
```json
{
  "pickupOtp": "4491"
}
```

#### Response (200 OK):
```json
{
  "success": true,
  "message": "Parcel picked up and confirmed into transit.",
  "data": {
    "consignmentId": "PAR-E9104A",
    "status": "in_transit"
  }
}
```

---

### [API 33] Verify Parcel Delivery (Dropoff OTP)
- **Method:** `POST`
- **Endpoint:** `/driver/parcels/{bookingId}/verify-delivery`
- **Auth Required:** Yes

#### Request Body:
```json
{
  "deliveryOtp": "8821",
  "recipientSignature": "data:image/png;base64,iVBORw0KGgoAAA..."
}
```

#### Response (200 OK):
```json
{
  "success": true,
  "message": "Parcel delivered successfully to recipient.",
  "data": {
    "consignmentId": "PAR-E9104A",
    "status": "delivered",
    "settled": true
  }
}
```

---

## 8. Vehicle Management (Max 2 Vehicles Allowed)

### [API 34] List Registered Vehicles
- **Method:** `GET`
- **Endpoint:** `/driver/vehicles`
- **Auth Required:** Yes

#### Response (200 OK):
```json
{
  "success": true,
  "maxVehiclesAllowed": 2,
  "currentCount": 1,
  "canAddSecondary": true,
  "data": [
    {
      "id": 1,
      "category": "Bike",
      "model": "TVS Apache RTR 160",
      "plateNumber": "ET-AA-2-10492",
      "rcDocument": null,
      "isActive": true,
      "isVerified": true,
      "createdAt": "2026-11-10T12:00:00+00:00"
    }
  ]
}
```

---

### [API 35] Register Secondary Vehicle
- **Method:** `POST`
- **Endpoint:** `/driver/vehicles`
- **Auth Required:** Yes

#### Request Body:
```json
{
  "category": "Auto",
  "model": "Bajaj RE 4-Stroke",
  "plateNumber": "ET-AA-3-98214"
}
```

#### Response (201 Created):
```json
{
  "success": true,
  "message": "Secondary vehicle submitted for document verification.",
  "data": {
    "id": 2,
    "category": "Auto",
    "model": "Bajaj RE 4-Stroke",
    "plateNumber": "ET-AA-3-98214",
    "isActive": false,
    "isVerified": false,
    "status": "pending_verification"
  }
}
```
*Note: Returns 422 if 2 vehicles are already registered.*

---

### [API 36] Set Active Duty Vehicle
- **Method:** `PATCH`
- **Endpoint:** `/driver/vehicles/{id}/set-active`
- **Auth Required:** Yes

#### Response (200 OK):
```json
{
  "success": true,
  "message": "Vehicle Bajaj RE 4-Stroke (ET-AA-3-98214) is now set as your ACTIVE duty vehicle.",
  "data": {
    "activeVehicleId": 2,
    "category": "Auto",
    "model": "Bajaj RE 4-Stroke",
    "plateNumber": "ET-AA-3-98214",
    "isActive": true
  }
}
```

---

### [API 37] Update Vehicle Details
- **Method:** `PUT`
- **Endpoint:** `/driver/vehicles/{id}`
- **Auth Required:** Yes

#### Request Body:
```json
{
  "model": "Bajaj Compact RE 2024",
  "plateNumber": "ET-AA-3-98214"
}
```

#### Response (200 OK):
```json
{
  "success": true,
  "message": "Vehicle details updated successfully."
}
```

---

### [API 38] Remove Registered Vehicle
- **Method:** `DELETE`
- **Endpoint:** `/driver/vehicles/{id}`
- **Auth Required:** Yes

#### Response (200 OK):
```json
{
  "success": true,
  "message": "Vehicle removed successfully from your registered fleet."
}
```

---

## 9. Wallet, Bank Accounts & Instant Cashout

### [API 39] Get Wallet Balance & Today's Shift Metrics
- **Method:** `GET`
- **Endpoint:** `/driver/wallet/balance`
- **Auth Required:** Yes

#### Response (200 OK):
```json
{
  "success": true,
  "data": {
    "walletBalance": 3480.00,
    "shiftEarnings": 850.00,
    "deliveryCount": 5,
    "currency": "ETB",
    "isLocked": false
  }
}
```

---

### [API 40] 7-Day Earnings Analytics & Bar Chart
- **Method:** `GET`
- **Endpoint:** `/driver/wallet/earnings-chart?range=week`
- **Auth Required:** Yes

#### Response (200 OK):
```json
{
  "success": true,
  "range": "week",
  "currency": "ETB",
  "averagePerDrop": 185.50,
  "totalEarnings": 4660.00,
  "totalDrops": 36,
  "chartData": [
    { "day": "Mon", "date": "2026-11-10", "earnings": 540.0, "trips": 4 },
    { "day": "Tue", "date": "2026-11-11", "earnings": 620.0, "trips": 5 },
    { "day": "Wed", "date": "2026-11-12", "earnings": 480.0, "trips": 3 },
    { "day": "Thu", "date": "2026-11-13", "earnings": 750.0, "trips": 6 },
    { "day": "Fri", "date": "2026-11-14", "earnings": 890.0, "trips": 7 },
    { "day": "Sat", "date": "2026-11-15", "earnings": 950.0, "trips": 8 },
    { "day": "Sun", "date": "2026-11-16", "earnings": 430.0, "trips": 3 }
  ]
}
```

---

### [API 41] Instant Bank Cashout Transfer (P0 Protected)
- **Method:** `POST`
- **Endpoint:** `/driver/wallet/cashout`
- **Auth Required:** Yes
- **Required Header:** `Idempotency-Key: <unique_uuid_v4>`

#### Request Body:
```json
{
  "amount": 1200.00,
  "bankAccountId": 1
}
```

#### Response (200 OK):
```json
{
  "success": true,
  "message": "Cashout request initiated. Transferred via instant banking gateway.",
  "data": {
    "cashoutId": 18,
    "transferCode": "TRF-8F921B",
    "amount": 1200.00,
    "fee": 0.00,
    "netTransferred": 1200.00,
    "currency": "ETB",
    "bankName": "Commercial Bank of Ethiopia (CBE)",
    "accountNumberMasked": "••••••••4829",
    "remainingWalletBalance": 2280.00,
    "status": "completed",
    "transferredAt": "2026-11-17T05:25:00+00:00"
  }
}
```

---

### [API 42] List Linked Bank Accounts
- **Method:** `GET`
- **Endpoint:** `/driver/wallet/bank-accounts`
- **Auth Required:** Yes

#### Response (200 OK):
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "bankAccountId": "bank_acc_1",
      "bankName": "Commercial Bank of Ethiopia",
      "accountNumber": "••••••••4829",
      "ifscCode": "CBETETAA",
      "isPrimary": true,
      "isVerified": true
    }
  ]
}
```

---

### [API 43] Link New Bank Account
- **Method:** `POST`
- **Endpoint:** `/driver/wallet/bank-accounts`
- **Auth Required:** Yes

#### Request Body:
```json
{
  "bankName": "Awash Bank",
  "accountNumber": "1000294829104",
  "ifscCode": "AWASHTAA",
  "isPrimary": false
}
```

#### Response (201 Created):
```json
{
  "success": true,
  "message": "Bank account saved successfully.",
  "data": {
    "id": 2,
    "bankAccountId": "bank_acc_2",
    "bankName": "Awash Bank",
    "accountNumber": "••••••••9104",
    "ifscCode": "AWASHTAA",
    "isPrimary": false,
    "isVerified": false
  }
}
```

---

### [API 44] Delete Linked Bank Account
- **Method:** `DELETE`
- **Endpoint:** `/driver/wallet/bank-accounts/{id}`
- **Auth Required:** Yes

#### Response (200 OK):
```json
{
  "success": true,
  "message": "Linked bank account removed successfully.",
  "remainingAccounts": 1
}
```

---

### [API 45] Printable Statement Breakdown
- **Method:** `GET`
- **Endpoint:** `/driver/wallet/statement?range=month`
- **Query Params:** `range=today` | `week` | `month` | `year`
- **Auth Required:** Yes

#### Response (200 OK):
```json
{
  "success": true,
  "message": "Statement breakdown fetched successfully.",
  "range": "month",
  "period": "Nov 01, 2026 - Nov 17, 2026",
  "summary": {
    "grossEarnings": 12450.00,
    "commissionDeducted": 1867.50,
    "incentivesEarned": 500.00,
    "tipsCollected": 350.00,
    "netPayout": 11432.50,
    "totalTrips": 68,
    "totalOnlineHours": 102.0,
    "currency": "ETB"
  },
  "breakdown": [
    { "category": "Completed Ride Fares", "count": 68, "amount": 12450.0, "type": "credit" },
    { "category": "Milestone Incentive Bonuses", "count": 3, "amount": 500.0, "type": "credit" },
    { "category": "Passenger Tips", "count": 8, "amount": 350.0, "type": "credit" },
    { "category": "Platform Service Commission (15%)", "count": 68, "amount": -1867.5, "type": "debit" }
  ],
  "downloadPdfUrl": "https://api.etiop.in/api/v1/driver/wallet/statement/print?range=month"
}
```

---

### [API 46] Download Statement PDF
- **Method:** `GET`
- **Endpoint:** `/driver/wallet/statement/print?range=month`
- **Auth Required:** Yes
- **Response:** Binary PDF Stream (`application/pdf`)

---

### [API 47] Wallet Passbook Transactions (Statement History)
- **Method:** `GET`
- **Endpoint:** `/driver/wallet/transactions?page=1&limit=20`
- **Auth Required:** Yes

#### Response (200 OK):
```json
{
  "success": true,
  "data": [
    {
      "id": "TXN-101",
      "type": "credit",
      "title": "Ride Completed - RAP-10491",
      "amount": 180.00,
      "balanceAfter": 3480.00,
      "referenceType": "ride",
      "referenceId": "RAP-10491",
      "createdAt": "2026-11-17T03:30:00+00:00"
    },
    {
      "id": "TXN-102",
      "type": "debit",
      "title": "Instant Cashout to Bank Account",
      "amount": 1200.00,
      "balanceAfter": 3300.00,
      "referenceType": "cashout",
      "referenceId": "TRF-A9F41E",
      "createdAt": "2026-11-16T15:00:00+00:00"
    }
  ],
  "meta": {
    "currentPage": 1,
    "lastPage": 5,
    "total": 92
  }
}
```

---

## 10. Incentives & Performance Ratings

### [API 48] Daily Milestone Target Tiers
- **Method:** `GET`
- **Endpoint:** `/driver/incentives/daily-targets`
- **Auth Required:** Yes

#### Response (200 OK):
```json
{
  "success": true,
  "message": "Daily incentive milestone targets retrieved successfully.",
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
    },
    {
      "id": 2,
      "tier": 2,
      "name": "Tier 2 Milestone",
      "requiredTrips": 8,
      "completedTrips": 5,
      "rewardAmount": 250.00,
      "currency": "ETB",
      "isCompleted": false,
      "isClaimed": false,
      "canClaim": false
    },
    {
      "id": 3,
      "tier": 3,
      "name": "Tier 3 Milestone",
      "requiredTrips": 12,
      "completedTrips": 5,
      "rewardAmount": 450.00,
      "currency": "ETB",
      "isCompleted": false,
      "isClaimed": false,
      "canClaim": false
    }
  ]
}
```

---

### [API 49] Claim Completed Milestone Reward Bonus
- **Method:** `POST`
- **Endpoint:** `/driver/incentives/claim-tier`
- **Auth Required:** Yes

#### Request Body:
```json
{
  "tier": 1
}
```

#### Response (200 OK):
```json
{
  "success": true,
  "message": "Milestone reward bonus credited directly into your wallet.",
  "data": {
    "claimId": 4,
    "tier": 1,
    "tierName": "Tier 1 Milestone",
    "claimedBonus": 100.00,
    "newWalletBalance": 3580.00,
    "currency": "ETB",
    "transactionId": "TXN-108",
    "claimedAt": "2026-11-17T05:30:00+00:00"
  }
}
```

---

### [API 50] Captain Ratings & Performance Scorecard
- **Method:** `GET`
- **Endpoint:** `/driver/incentives/ratings`
- **Auth Required:** Yes

#### Response (200 OK):
```json
{
  "success": true,
  "data": {
    "overallRating": 4.90,
    "totalRatingsCount": 148,
    "onTimePickupRate": "98%",
    "completionRate": "99%",
    "acceptanceRate": "96.4%",
    "cancellationRate": "1.8%",
    "ratingBreakdown": {
      "5_star": 134,
      "4_star": 11,
      "3_star": 2,
      "2_star": 1,
      "1_star": 0
    },
    "badges": [
      { "title": "Top Rated", "icon": "⭐", "description": "Maintained 4.8+ rating over 100+ rides" },
      { "title": "Punctual Pro", "icon": "⏱️", "description": "98% on-time arrival rate at pickup point" },
      { "title": "Clean & Safe", "icon": "🛡️", "description": "Zero safety violations & sanitized vehicle" }
    ],
    "customerComments": [
      {
        "rating": 5.0,
        "riderName": "Dawit K.",
        "tags": ["Polite", "Punctual", "Safe Driving"],
        "comment": "Very smooth and comfortable ride across Bole.",
        "timeAgo": "1 day ago"
      }
    ]
  }
}
```

---

## 11. Support, Helpdesk & Ticket Tracking

### [API 51] Get Helpdesk Articles & Categorized FAQs
- **Method:** `GET`
- **Endpoint:** `/driver/support/faqs`
- **Auth Required:** Yes

#### Response (200 OK):
```json
{
  "success": true,
  "categories": [
    "Payments & Payouts",
    "Account & KYC Documents",
    "Safety & Emergency",
    "Rides & Trips"
  ],
  "faqs": [
    {
      "id": 1,
      "category": "Payments & Payouts",
      "question": "How does instant bank cashout work?",
      "answer": "You can request instant cashout from your wallet anytime. Payouts are transferred directly into your CBE or Awash bank account within minutes via IMPS gateway."
    }
  ]
}
```

---

### [API 52] Create Support Ticket
- **Method:** `POST`
- **Endpoint:** `/driver/support/ticket`
- **Auth Required:** Yes

#### Request Body:
```json
{
  "category": "Fare Dispute",
  "tripId": "RAP-10491",
  "description": "Passenger refused to pay the toll charge."
}
```

#### Response (201 Created):
```json
{
  "success": true,
  "message": "Issue report submitted successfully. Our helpdesk team will review it within 15 minutes.",
  "data": {
    "ticketId": "TCK-A92B1C",
    "category": "Fare Dispute",
    "tripId": "RAP-10491",
    "description": "Passenger refused to pay the toll charge.",
    "status": "open",
    "statusLabel": "In Review",
    "createdAt": "2026-11-17T05:32:00+00:00"
  }
}
```

---

### [API 53] Get Submitted Tickets History
- **Method:** `GET`
- **Endpoint:** `/driver/support/tickets`
- **Auth Required:** Yes

#### Response (200 OK):
```json
{
  "success": true,
  "data": [
    {
      "ticketId": "TCK-A92B1C",
      "category": "Fare Dispute",
      "tripId": "RAP-10491",
      "description": "Passenger refused to pay the toll charge.",
      "status": "open",
      "statusLabel": "In Review",
      "createdAt": "2026-11-17T05:32:00+00:00",
      "formattedDate": "Nov 17, 2026 05:32 AM",
      "resolvedAt": null
    }
  ]
}
```

---

## 12. Expense Ledger (Fuel, Toll, Maintenance)

### [API 54] Get Monthly Ledger Entries & Summary
- **Method:** `GET`
- **Endpoint:** `/driver/tools/ledger`
- **Auth Required:** Yes

#### Response (200 OK):
```json
{
  "success": true,
  "summary": {
    "totalExpensesThisMonth": 1050.00,
    "fuelTotal": 600.00,
    "tollTotal": 50.00,
    "maintenanceTotal": 400.00,
    "currency": "ETB"
  },
  "entries": [
    {
      "id": 1,
      "category": "Fuel",
      "amount": 600.00,
      "currency": "ETB",
      "notes": "Total Oil Station Kazanchis",
      "date": "2026-11-17",
      "formattedDate": "Nov 17, 2026"
    }
  ]
}
```

---

### [API 55] Log New Expense Entry
- **Method:** `POST`
- **Endpoint:** `/driver/tools/ledger/entry`
- **Auth Required:** Yes

#### Request Body:
```json
{
  "category": "Fuel",
  "amount": 450.00,
  "notes": "Full tank petrol Bole station"
}
```

#### Response (201 Created):
```json
{
  "success": true,
  "message": "Expense entry logged successfully.",
  "data": {
    "id": 4,
    "category": "Fuel",
    "amount": 450.00,
    "currency": "ETB",
    "notes": "Full tank petrol Bole station",
    "date": "2026-11-17"
  }
}
```

---

## 13. Safety & Emergency SOS Dispatch

### [API 56] Emergency Assistance Directory & Kin Contact
- **Method:** `GET`
- **Endpoint:** `/driver/safety/emergency-contacts`
- **Auth Required:** Yes

#### Response (200 OK):
```json
{
  "success": true,
  "data": {
    "roadsideAssistance": {
      "title": "Etiop 24x7 Roadside Assistance",
      "phone": "+251911002233",
      "shortCode": "8822",
      "available": "24/7 Toll-Free & Towing Desk",
      "services": [
        "Flat Tyre Replacement",
        "Emergency Fuel Delivery",
        "Battery Jumpstart",
        "Mechanical Breakdown & Towing"
      ]
    },
    "nationalPolice": {
      "title": "Federal Police Emergency Dispatch",
      "phone": "991",
      "available": "24/7 Immediate Police Control"
    },
    "medicalAmbulance": {
      "title": "Addis Ababa Medical EMS & Ambulance",
      "phone": "907",
      "available": "24/7 Red Cross & City EMS"
    },
    "customEmergencyContact": {
      "name": "Nominated Emergency Kin",
      "phone": "+251911223344",
      "isConfigured": true
    }
  }
}
```

---

### [API 57] Trigger Emergency SOS Panic Button
- **Method:** `POST`
- **Endpoint:** `/driver/safety/sos-trigger`
- **Auth Required:** Yes

#### Request Body:
```json
{
  "latitude": 8.9950,
  "longitude": 38.7880,
  "batteryLevel": 78,
  "bookingId": "RAP-10492",
  "reason": "Threatening behavior / accident",
  "speed": 0.0
}
```

#### Response (200 OK):
```json
{
  "success": true,
  "message": "Emergency SOS triggered! Real-time telemetry broadcasted to Etiop Control Room and Federal Police (991).",
  "data": {
    "alertId": "SOS-00012",
    "status": "DISPATCHED_TO_CONTROL_ROOM",
    "timestamp": "2026-11-17T05:35:00+00:00",
    "telemetry": {
      "latitude": 8.995,
      "longitude": 38.788,
      "batteryLevel": 78,
      "speedKmh": 0.0,
      "bookingId": "RAP-10492",
      "emergencyReason": "Threatening behavior / accident"
    }
  }
}
```

---

## 14. Real-Time Push Events & WebSockets

### Channel Architecture
- **Private Channel:** `private-driver.{driverId}`
- **Radar Hotzones:** `driver.radar`
- **Scheduled Rides:** `driver.scheduled`

### [Event: `ride.incoming`]
*Dispatched to captain's device when a new booking is allocated. Triggers the 15-second countdown bottom sheet in Flutter.*

```json
{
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
    "paymentMethod": "CASH",
    "expiresInSeconds": 15,
    "acceptEndpoint": "/api/v1/driver/trips/RAP-10492/accept",
    "rejectEndpoint": "/api/v1/driver/trips/RAP-10492/reject",
    "timestamp": "2026-11-17T05:35:00Z"
  }
}
```

---

## 15. In-App Notifications Feed

### [API 58] Notifications Feed
- **Method:** `GET`
- **Endpoint:** `/driver/notifications`
- **Auth Required:** Yes

#### Response (200 OK):
```json
{
  "success": true,
  "unreadCount": 2,
  "data": [
    {
      "id": 101,
      "title": "Tier 1 Milestone Unlocked!",
      "message": "You completed 4 rides today! Claim your 100 ETB bonus from the incentives tab.",
      "type": "driver",
      "is_read": false,
      "created_at": "2026-11-17T05:10:00+00:00"
    }
  ],
  "meta": {
    "currentPage": 1,
    "lastPage": 2,
    "total": 24
  }
}
```

---

### [API 59] Mark All Notifications Read
- **Method:** `PATCH`
- **Endpoint:** `/driver/notifications/mark-read`
- **Auth Required:** Yes

#### Response (200 OK):
```json
{
  "success": true,
  "message": "All notifications marked as read.",
  "unreadCount": 0
}
```
