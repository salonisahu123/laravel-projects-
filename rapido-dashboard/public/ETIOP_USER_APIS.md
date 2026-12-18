# Etiop Passenger / User Mobile Application – Master Backend API Specification & Contract
**Client Target:** Flutter User/Passenger Mobile Application (Client Version 2.4.0 Production Build)  
**Base URL (Production):** `https://api.etiop.in/api/v1`  
**Base URL (Local Testing):** `http://localhost:8000/api/v1` (Android Emulator: `http://10.0.2.2:8000/api/v1`)  
**Protocol:** RESTful HTTPS + JSON + WebSocket / SSE Telemetry  
**Authentication:** JWT Bearer Token (`Authorization: Bearer <accessToken>`)  
**Guard:** `user-api`  
**Total Documented Endpoints:** 55 Endpoints across 9 Core Modules  

---

## 🛠️ Global Standards for Flutter Developers

### 1. HTTP Headers
```http
Content-Type: application/json
Accept: application/json
Authorization: Bearer <JWT_ACCESS_TOKEN>
```
*Note: For multipart uploads (Avatar, Evidence Photos), omit `Content-Type: application/json` so Flutter's `FormData` sets the boundary automatically.*

### 2. Standard Success Response Envelope
Every User Mobile API returns a uniform envelope:
```json
{
  "success": true,
  "statusCode": 200,
  "message": "Operation completed successfully",
  "data": { ... },
  "metadata": {
    "serverEpochMs": 1731821400000
  }
}
```

### 3. Standard Error Response Envelope
```json
{
  "success": false,
  "statusCode": 400,
  "error": "VALIDATION_FAILED",
  "message": "Human-readable description of error.",
  "details": [
    {
      "field": "phoneNumber",
      "issue": "The phone number field is required."
    }
  ]
}
```

---

## 📋 Master Endpoints Summary Table

| ID | Method | Endpoint Path | Module | Primary Flutter Screen |
|:---:|:---:|:---|:---|:---|
| **01** | `POST` | `/auth/send-otp` | Module 1: Auth | `phone_number_screen.dart` |
| **02** | `POST` | `/auth/verify-otp` | Module 1: Auth | `otp_verification_screen.dart` |
| **03** | `POST` | `/auth/register` | Module 1: Auth | `user_registration_screen.dart` |
| **04** | `POST` | `/auth/refresh-token` | Module 1: Auth | `auth_interceptor.dart` |
| **05** | `POST` | `/auth/logout` | Module 1: Auth | `profile_screen.dart` |
| **06** | `DELETE`| `/users/me` | Module 1: Auth | `account_settings_screen.dart` |
| **07** | `GET` | `/cities/available` | Module 2: Home | `home_screen.dart` |
| **08** | `GET` | `/telemetry/city-fleet` | Module 2: Home | `home_screen.dart` |
| **09** | `GET` | `/routes/popular` | Module 2: Home | `home_screen.dart` |
| **10** | `GET` | `/locations/autocomplete` | Module 2: Geolocation | `location_search_screen.dart` |
| **11** | `GET` | `/locations/reverse-geocode` | Module 2: Geolocation | `location_picker_screen.dart` |
| **12** | `POST` | `/rides/fare-estimate` | Module 3: Rides | `ride_selection_screen.dart` |
| **13** | `POST` | `/promos/validate` | Module 3: Rides | `promo_code_sheet.dart` |
| **14** | `POST` | `/rides/book-instant` | Module 3: Rides | `ride_booking_sheet.dart` |
| **15** | `POST` | `/rides/{bookingId}/cancel-search` | Module 3: Rides | `driver_search_radar_screen.dart` |
| **16** | `GET` | `/rides/{bookingId}/active` | Module 3: Rides | `active_trip_screen.dart` |
| **17** | `GET` | `/rides/{bookingId}/stream` | Module 3: Rides | `active_trip_screen.dart` |
| **18** | `GET` | `/rides/{bookingId}/driver-location` | Module 3: Rides | `active_trip_screen.dart` |
| **19** | `GET` | `/rides/{bookingId}/chat-history` | Module 3: Rides | `chat_screen.dart` |
| **20** | `POST` | `/rides/{bookingId}/chat` | Module 3: Rides | `chat_screen.dart` |
| **21** | `POST` | `/safety/sos` | Module 3: Safety | `safety_sos_dialog.dart` |
| **22** | `POST` | `/rides/{bookingId}/rate-and-tip` | Module 3: Rides | `trip_rating_screen.dart` |
| **23** | `GET` | `/rides/{bookingId}/invoice-pdf` | Module 3: Rides | `ride_invoice_screen.dart` |
| **24** | `POST` | `/rides/schedule-reservation` | Module 4: Schedule | `scheduled_reservation_screen.dart` |
| **25** | `GET` | `/rides/scheduled-list` | Module 4: Schedule | `scheduled_rides_screen.dart` |
| **26** | `PATCH`| `/rides/{bookingId}/reschedule` | Module 4: Schedule | `scheduled_rides_screen.dart` |
| **27** | `POST` | `/rides/{bookingId}/cancel` | Module 4: Schedule | `scheduled_rides_screen.dart` |
| **28** | `POST` | `/parcels/route-matrix` | Module 5: Parcel | `parcel_location_search_screen.dart` |
| **29** | `GET` | `/parcels/config-matrix` | Module 5: Parcel | `parcel_package_details_screen.dart` |
| **30** | `POST` | `/parcels/book-order` | Module 5: Parcel | `parcel_order_summary_screen.dart` |
| **31** | `POST` | `/parcels/{bookingId}/cancel` | Module 5: Parcel | `parcel_order_details_screen.dart` |
| **32** | `GET` | `/parcels/{bookingId}/track` | Module 5: Parcel | `parcel_tracking_screen.dart` |
| **33** | `POST` | `/parcels/{bookingId}/generate-share-link` | Module 5: Parcel | `parcel_tracking_screen.dart` |
| **34** | `GET` | `/parcels/{bookingId}/pod-slip` | Module 5: Parcel | `parcel_order_details_screen.dart` |
| **35** | `GET` | `/parcels/{bookingId}/invoice-pdf` | Module 5: Parcel | `parcel_order_details_screen.dart` |
| **36** | `POST` | `/parcels/{bookingId}/rate` | Module 5: Parcel | `parcel_rating_screen.dart` |
| **37** | `GET` | `/users/me` | Module 6: Profile | `profile_screen.dart` |
| **38** | `PUT` | `/users/me` | Module 6: Profile | `edit_profile_screen.dart` |
| **39** | `POST` | `/users/avatar` | Module 6: Profile | `edit_profile_screen.dart` |
| **40** | `GET` | `/users/saved-addresses` | Module 6: Profile | `profile_screen.dart` |
| **41** | `POST` | `/users/saved-addresses` | Module 6: Profile | `profile_screen.dart` |
| **42** | `DELETE`| `/users/saved-addresses/{addressId}` | Module 6: Profile | `profile_screen.dart` |
| **43** | `POST` | `/wallet/topup/initiate` | Module 6: Wallet | `profile_screen.dart` |
| **44** | `POST` | `/wallet/topup/verify` | Module 6: Wallet | `profile_screen.dart` |
| **45** | `GET` | `/wallet/transactions` | Module 6: Wallet | `profile_screen.dart` |
| **46** | `GET` | `/users/active-bookings` | Module 7: Recovery | `main_navigation_screen.dart` |
| **47** | `GET` | `/orders/history` | Module 7: Orders | `orders_history_screen.dart` |
| **48** | `POST` | `/safety/share-trip` | Module 8: Safety | `safety_insurance_screen.dart` |
| **49** | `POST` | `/insurance/claims` | Module 8: Safety | `safety_insurance_screen.dart` |
| **50** | `GET` | `/insurance/claims/{claimId}` | Module 8: Safety | `safety_insurance_screen.dart` |
| **51** | `GET` | `/notifications` | Module 9: Support | `notifications_screen.dart` |
| **52** | `PATCH`| `/notifications/{id}/read` | Module 9: Support | `notifications_screen.dart` |
| **53** | `GET` | `/support/faqs` | Module 9: Support | `customer_support_screen.dart` |
| **54** | `POST` | `/support/tickets` | Module 9: Support | `customer_support_screen.dart` |
| **55** | `POST` | `/support/upload-evidence` | Module 9: Support | `customer_support_screen.dart` |

---

## Module 1: Authentication & User Onboarding

### [API 00] App Remote Config & Force Update Check
- **Method:** `GET`
- **Endpoint:** `/app/config` (Alias: `/config`)
- **Auth Required:** No (Public)
- **Primary Screen:** `splash_screen.dart` / App Launch
- **Description:** Checks minimum app version, force update, maintenance mode, and customer support contact details before splash dismisses.

#### Response (200 OK):
```json
{
  "success": true,
  "statusCode": 200,
  "data": {
    "minAppVersion": "2.0.0",
    "latestAppVersion": "2.4.0",
    "forceUpdate": false,
    "maintenanceMode": false,
    "supportPhone": "+918000000000",
    "whatsappSupport": "+919876543210",
    "privacyPolicyUrl": "https://etiopraftar.acttconnect.com/privacy",
    "termsUrl": "https://etiopraftar.acttconnect.com/terms"
  }
}
```

---

### [API 01] Send Mobile OTP
- **Method:** `POST`
- **Endpoint:** `/auth/send-otp`
- **Auth Required:** No
- **Primary Screen:** `phone_number_screen.dart`

#### Request Body:
```json
{
  "phoneNumber": "9876543210",
  "countryCode": "+91",
  "appSignature": "ETIOP_SMS_HASH_STRING"
}
```

#### Response (200 OK):
```json
{
  "success": true,
  "statusCode": 200,
  "message": "OTP dispatched successfully",
  "data": {
    "sessionId": "otp_sess_9826_xyz",
    "isRegistered": true,
    "resendAvailableAfterSeconds": 60,
    "expiresInSeconds": 300,
    "debugOtp": "4829"
  },
  "metadata": {
    "serverEpochMs": 1731821400000
  }
}
```

---

### [API 02] Verify OTP & Authenticate
- **Method:** `POST`
- **Endpoint:** `/auth/verify-otp`
- **Auth Required:** No
- **Primary Screen:** `otp_verification_screen.dart`

#### Request Body:
```json
{
  "sessionId": "otp_sess_9826_xyz",
  "otp": "4829",
  "fcmToken": "fcm_token_string_here"
}
```

#### Response (200 OK):
```json
{
  "success": true,
  "statusCode": 200,
  "data": {
    "accessToken": "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...",
    "refreshToken": "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...",
    "expiresIn": 86400,
    "isRegistered": true,
    "user": {
      "id": 1,
      "name": "Alex Mercer",
      "phone": "+919876543210",
      "email": "alex@etiop.in",
      "avatarUrl": "https://api.etiop.in/storage/avatars/usr_1.jpg",
      "role": "user"
    }
  },
  "metadata": {
    "serverEpochMs": 1731821400000
  }
}
```

---

### [API 03] Complete User Registration (Onboarding)
- **Method:** `POST`
- **Endpoint:** `/auth/register`
- **Auth Required:** No
- **Primary Screen:** `user_registration_screen.dart`

#### Request Body:
```json
{
  "name": "Alex Mercer",
  "email": "alex@etiop.in",
  "phoneNumber": "9876543210",
  "referralCode": "ETIOPFREE"
}
```

#### Response (201 Created):
```json
{
  "success": true,
  "statusCode": 201,
  "data": {
    "user": {
      "id": 1,
      "name": "Alex Mercer",
      "email": "alex@etiop.in",
      "phone": "+919876543210"
    },
    "accessToken": "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...",
    "refreshToken": "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9..."
  },
  "metadata": {
    "serverEpochMs": 1731821400000
  }
}
```

---

### [API 04] Refresh Access Token
- **Method:** `POST`
- **Endpoint:** `/auth/refresh-token`
- **Auth Required:** No
- **Primary Screen:** `auth_interceptor.dart`

#### Request Body:
```json
{
  "refreshToken": "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9..."
}
```

#### Response (200 OK):
```json
{
  "success": true,
  "statusCode": 200,
  "data": {
    "accessToken": "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...",
    "expiresIn": 86400
  },
  "metadata": {
    "serverEpochMs": 1731821400000
  }
}
```

---

### [API 04b] Device FCM Push Token Sync & Refresh
- **Method:** `POST`
- **Endpoint:** `/users/fcm-token` (Alias: `/auth/fcm-token`)
- **Auth Required:** Yes
- **Primary Screen:** `app_lifecycle_observer.dart`
- **Description:** Syncs or refreshes Firebase Cloud Messaging device push token on app launch or token refresh.

#### Request Body:
```json
{
  "fcmToken": "eX_91abCd...firebase_token",
  "deviceType": "android",
  "deviceModel": "Pixel 7 / Samsung SM-G998B",
  "appVersion": "2.4.0"
}
```

#### Response (200 OK):
```json
{
  "success": true,
  "statusCode": 200,
  "message": "FCM device token synced successfully",
  "data": {
    "fcmToken": "eX_91abCd...firebase_token",
    "deviceType": "android",
    "deviceModel": "Pixel 7 / Samsung SM-G998B",
    "appVersion": "2.4.0"
  }
}
```

---

### [API 05] User Logout
- **Method:** `POST`
- **Endpoint:** `/auth/logout`
- **Auth Required:** Yes
- **Primary Screen:** `profile_screen.dart`

#### Response (200 OK):
```json
{
  "success": true,
  "statusCode": 200,
  "message": "Logged out successfully",
  "metadata": {
    "serverEpochMs": 1731821400000
  }
}
```

---

### [API 06] Delete Account (GDPR Compliance)
- **Method:** `DELETE`
- **Endpoint:** `/users/me`
- **Auth Required:** Yes
- **Primary Screen:** `account_settings_screen.dart`

#### Response (200 OK):
```json
{
  "success": true,
  "statusCode": 200,
  "message": "User account permanently removed",
  "metadata": {
    "serverEpochMs": 1731821400000
  }
}
```

---

## Module 2: Home Screen & Geolocation Services

### [API 07] Get Operational Service Cities
- **Method:** `GET`
- **Endpoint:** `/cities/available`
- **Auth Required:** Yes
- **Primary Screen:** `home_screen.dart`

#### Response (200 OK):
```json
{
  "success": true,
  "statusCode": 200,
  "data": [
    {
      "cityId": "city_bhopal",
      "cityName": "Bhopal",
      "state": "Madhya Pradesh",
      "lat": 23.2599,
      "lng": 77.4126,
      "servicesAvailable": ["bike_taxi", "auto", "cab_comfort", "parcel"],
      "isActive": true
    },
    {
      "cityId": "city_indore",
      "cityName": "Indore",
      "state": "Madhya Pradesh",
      "lat": 22.7196,
      "lng": 75.8577,
      "servicesAvailable": ["bike_taxi", "auto", "cab_comfort", "parcel"],
      "isActive": true
    }
  ],
  "metadata": {
    "serverEpochMs": 1731821400000
  }
}
```

---

### [API 08] Get City Fleet Telemetry (Active Captains on Map)
- **Method:** `GET`
- **Endpoint:** `/telemetry/city-fleet?lat=23.2599&lng=77.4126&radiusKm=5`
- **Auth Required:** Yes
- **Primary Screen:** `home_screen.dart`

#### Response (200 OK):
```json
{
  "success": true,
  "statusCode": 200,
  "data": {
    "captains": [
      {
        "id": "cap_101",
        "vehicleType": "bike",
        "lat": 23.2610,
        "lng": 77.4150,
        "bearing": 92.5
      },
      {
        "id": "cap_102",
        "vehicleType": "auto",
        "lat": 23.2580,
        "lng": 77.4100,
        "bearing": 180.0
      }
    ],
    "count": 2
  },
  "metadata": {
    "serverEpochMs": 1731821400000
  }
}
```

---

### [API 09] Get Popular Shortcut Destinations
- **Method:** `GET`
- **Endpoint:** `/routes/popular`
- **Auth Required:** Yes
- **Primary Screen:** `home_screen.dart`

#### Response (200 OK):
```json
{
  "success": true,
  "statusCode": 200,
  "data": [
    {
      "id": "pop_01",
      "title": "Bhopal Railway Station",
      "address": "Platform 1, Hamidia Road, Bhopal",
      "lat": 23.2682,
      "lng": 77.4124,
      "tag": "Transit Hub"
    },
    {
      "id": "pop_02",
      "title": "Raja Bhoj International Airport",
      "address": "Gandhi Nagar, Bhopal",
      "lat": 23.2875,
      "lng": 77.3378,
      "tag": "Airport"
    }
  ],
  "metadata": {
    "serverEpochMs": 1731821400000
  }
}
```

---

### [API 10] Locations Autocomplete Suggestions
- **Method:** `GET`
- **Endpoint:** `/locations/autocomplete?query=Arera&lat=23.2332&lng=77.4343`
- **Auth Required:** Yes (`Bearer <USER_TOKEN>`)
- **Primary Screen:** `location_search_screen.dart`

#### Response (200 OK):
```json
{
  "success": true,
  "statusCode": 200,
  "data": [
    {
      "placeId": "plc_arera_e7",
      "primaryText": "Arera Colony",
      "title": "Arera Colony",
      "mainText": "Arera Colony",
      "secondaryText": "Sector E-7, Bhopal, Madhya Pradesh",
      "address": "Sector E-7, Bhopal, Madhya Pradesh",
      "details": "Sector E-7, Bhopal, Madhya Pradesh",
      "city": "Bhopal",
      "latitude": 23.2156,
      "longitude": 77.4412,
      "lat": 23.2156,
      "lng": 77.4412
    }
  ],
  "metadata": {
    "serverEpochMs": 1796295140822
  }
}
```

---

### [API 11] Reverse Geocode Coordinates to Address
- **Method:** `GET`
- **Endpoint:** `/locations/reverse-geocode?lat=23.2332&lng=77.4343`
- **Auth Required:** Yes (`Bearer <USER_TOKEN>`)
- **Primary Screen:** `location_picker_screen.dart`

#### Response (200 OK):
```json
{
  "success": true,
  "statusCode": 200,
  "data": {
    "formattedAddress": "MP Nagar Zone-1, Bhopal, Madhya Pradesh 462011",
    "address": "MP Nagar Zone-1, Bhopal, Madhya Pradesh 462011",
    "shortAddress": "MP Nagar Zone-1, Bhopal",
    "city": "Bhopal",
    "lat": 23.2332,
    "lng": 77.4343
  },
  "metadata": {
    "serverEpochMs": 1796295140846
  }
}
```

---

## Module 3: Ride Booking, Radar Dispatch & Live Telemetry

### [API 11b] Location-Based Dynamic Ride Available Fleet
- **Method:** `POST`
- **Endpoint:** `/rides/available-fleet`
- **Auth Required:** Yes
- **Primary Screen:** `home_screen.dart` / `ride_selection_screen.dart`
- **Description:** Returns available operational ride options for user's pickup latitude/longitude.

#### Request Body:
```json
{
  "pickupLat": 23.2599,
  "pickupLng": 77.4126,
  "dropLat": 23.2332,
  "dropLng": 77.4343
}
```

#### Response (200 OK):
```json
{
  "success": true,
  "statusCode": 200,
  "data": {
    "city": "Bhopal",
    "availableServices": [
      "bike_taxi",
      "auto_rickshaw",
      "cab_comfort",
      "commercial_taxi"
    ],
    "surgeMultiplier": 1.0
  }
}
```

---

### [API 12] Fare Estimate & Service Comparison
- **Method:** `POST`
- **Endpoint:** `/rides/fare-estimate`
- **Auth Required:** Yes
- **Primary Screen:** `ride_selection_screen.dart`

#### Request Body:
```json
{
  "pickupLat": 23.2156,
  "pickupLng": 77.4412,
  "dropLat": 23.2682,
  "dropLng": 77.4124,
  "pickupAddress": "Arera Colony, Bhopal",
  "dropoffAddress": "Bhopal Junction Railway Station"
}
```

#### Response (200 OK):
```json
{
  "success": true,
  "statusCode": 200,
  "data": {
    "distanceKm": 8.4,
    "durationMinutes": 22,
    "services": [
      {
        "serviceType": "bike_taxi",
        "title": "Bike Taxi (Solo)",
        "etaMinutes": 3,
        "fare": 74.00,
        "discountedFare": 64.00,
        "capacity": 1
      },
      {
        "serviceType": "auto",
        "title": "Auto Rickshaw",
        "etaMinutes": 5,
        "fare": 135.00,
        "discountedFare": 120.00,
        "capacity": 3
      },
      {
        "serviceType": "cab_comfort",
        "title": "Cab Comfort AC",
        "etaMinutes": 6,
        "fare": 245.00,
        "discountedFare": 225.00,
        "capacity": 4
      }
    ]
  },
  "metadata": {
    "serverEpochMs": 1731821400000
  }
}
```

---

### [API 13] Validate Coupon / Promo Code
- **Method:** `POST`
- **Endpoint:** `/promos/validate`
- **Auth Required:** Yes
- **Primary Screen:** `promo_code_sheet.dart`

#### Request Body:
```json
{
  "code": "ETIOPRIDE",
  "fareAmount": 245.00,
  "serviceType": "cab_comfort"
}
```

#### Response (200 OK):
```json
{
  "success": true,
  "statusCode": 200,
  "data": {
    "code": "ETIOPRIDE",
    "isValid": true,
    "discountAmount": 30.00,
    "finalFare": 215.00,
    "description": "Flat ₹30 OFF on airport & city rides"
  },
  "metadata": {
    "serverEpochMs": 1731821400000
  }
}
```

---

### [API 14] Book Instant Ride (Radar Broadcast)
- **Method:** `POST`
- **Endpoint:** `/rides/book-instant`
- **Auth Required:** Yes
- **Primary Screen:** `ride_booking_sheet.dart`

#### Request Body:
```json
{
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
}
```

#### Response (201 Created):
```json
{
  "success": true,
  "statusCode": 201,
  "data": {
    "bookingId": "ETR-INST-8821",
    "status": "Searching",
    "searchTimeoutSeconds": 45,
    "startOtp": "7194",
    "fareAmount": 64.00
  },
  "metadata": {
    "serverEpochMs": 1731821400000
  }
}
```

---

### [API 15] Cancel Active Radar Search
- **Method:** `POST`
- **Endpoint:** `/rides/{bookingId}/cancel-search`
- **Auth Required:** Yes
- **Primary Screen:** `driver_search_radar_screen.dart`

#### Response (200 OK):
```json
{
  "success": true,
  "statusCode": 200,
  "message": "Ride search cancelled without penalty",
  "metadata": {
    "serverEpochMs": 1731821400000
  }
}
```

---

### [API 15b] Ride Cancellation Reasons List
- **Method:** `GET`
- **Endpoint:** `/rides/cancellation-reasons`
- **Auth Required:** Yes
- **Primary Screen:** `cancel_ride_bottom_sheet.dart`
- **Description:** Returns the standard configured cancellation reasons shown in the ride cancellation dialog.

#### Response (200 OK):
```json
{
  "success": true,
  "statusCode": 200,
  "data": [
    { "id": "driver_delayed", "title": "Captain is not moving or delayed" },
    { "id": "driver_asked_cancel", "title": "Captain asked me to cancel" },
    { "id": "driver_demanded_cash", "title": "Captain asked extra offline cash" },
    { "id": "wrong_pickup", "title": "Incorrect pickup location entered" },
    { "id": "changed_mind", "title": "Change of plans / No longer needed" }
  ]
}
```

---

### [API 15c] Cancel Active Ride (After Captain Assignment)
- **Method:** `POST`
- **Endpoint:** `/rides/{bookingId}/cancel`
- **Auth Required:** Yes
- **Primary Screen:** `cancel_ride_bottom_sheet.dart`
- **Description:** Cancels an ongoing assigned or arrived trip with selected cancellation reason.

#### Request Body:
```json
{
  "reasonId": "driver_delayed",
  "reason": "Captain is not moving towards pickup"
}
```

#### Response (200 OK):
```json
{
  "success": true,
  "statusCode": 200,
  "message": "Ride cancelled successfully",
  "data": {
    "cancellationFee": 0.0,
    "feeWaived": true
  }
}
```

---

### [API 16] Get Active Ongoing Ride Telemetry
- **Method:** `GET`
- **Endpoint:** `/rides/{bookingId}/active`
- **Auth Required:** Yes
- **Primary Screen:** `active_trip_screen.dart`

#### Response (200 OK):
```json
{
  "success": true,
  "statusCode": 200,
  "data": {
    "bookingId": "ETR-INST-8821",
    "status": "Confirmed",
    "startOtp": "7194",
    "captain": {
      "name": "Captain Dawit",
      "phone": "+919876543210",
      "rating": 4.90,
      "vehicleModel": "TVS Apache RTR",
      "vehicleNumber": "MP-04-AB-1049",
      "lat": 23.2180,
      "lng": 77.4430
    },
    "etaMinutes": 4,
    "fareAmount": 64.00
  },
  "metadata": {
    "serverEpochMs": 1731821400000
  }
}
```

---

### [API 18] Poll Driver Live Location
- **Method:** `GET`
- **Endpoint:** `/rides/{bookingId}/driver-location`
- **Auth Required:** Yes
- **Primary Screen:** `active_trip_screen.dart`

#### Response (200 OK):
```json
{
  "success": true,
  "statusCode": 200,
  "data": {
    "lat": 23.2180,
    "lng": 77.4430,
    "bearing": 185.0,
    "etaMinutes": 3
  },
  "metadata": {
    "serverEpochMs": 1731821400000
  }
}
```

---

### [API 19] Get Chat Messages
- **Method:** `GET`
- **Endpoint:** `/rides/{bookingId}/chat-history`
- **Auth Required:** Yes
- **Primary Screen:** `chat_screen.dart`

#### Response (200 OK):
```json
{
  "success": true,
  "statusCode": 200,
  "data": [
    {
      "id": 1,
      "sender": "captain",
      "message": "I am standing near the yellow gate.",
      "timestamp": "2026-11-17T05:30:00Z"
    }
  ],
  "metadata": {
    "serverEpochMs": 1731821400000
  }
}
```

---

### [API 20] Send In-Trip Chat Message
- **Method:** `POST`
- **Endpoint:** `/rides/{bookingId}/chat`
- **Auth Required:** Yes
- **Primary Screen:** `chat_screen.dart`

#### Request Body:
```json
{
  "message": "Yes, I am wearing a blue jacket."
}
```

#### Response (201 Created):
```json
{
  "success": true,
  "statusCode": 201,
  "data": {
    "id": 2,
    "sender": "passenger",
    "message": "Yes, I am wearing a blue jacket.",
    "timestamp": "2026-11-17T05:31:00Z"
  },
  "metadata": {
    "serverEpochMs": 1731821400000
  }
}
```

---

### [API 21] Trigger Emergency SOS Alert
- **Method:** `POST`
- **Endpoint:** `/safety/sos`
- **Auth Required:** Yes
- **Primary Screen:** `safety_sos_dialog.dart`

#### Request Body:
```json
{
  "bookingId": "ETR-INST-8821",
  "lat": 23.2200,
  "lng": 77.4450,
  "reason": "Vehicle breakdown in dark alley"
}
```

#### Response (200 OK):
```json
{
  "success": true,
  "statusCode": 200,
  "message": "Emergency SOS triggered! Police (112) and Etiop 24x7 control team notified.",
  "data": {
    "sosId": "SOS-98214",
    "status": "DISPATCHED"
  },
  "metadata": {
    "serverEpochMs": 1731821400000
  }
}
```

---

### [API 22] Rate Captain & Add Tip
- **Method:** `POST`
- **Endpoint:** `/rides/{bookingId}/rate-and-tip`
- **Auth Required:** Yes
- **Primary Screen:** `trip_rating_screen.dart`

#### Request Body:
```json
{
  "rating": 5,
  "feedbackTags": ["Punctual", "Polite", "Safe Driving"],
  "tipAmount": 20.00
}
```

#### Response (200 OK):
```json
{
  "success": true,
  "statusCode": 200,
  "message": "Thank you! Your feedback and tip have been recorded.",
  "metadata": {
    "serverEpochMs": 1731821400000
  }
}
```

---

### [API 22b] Tip Captain Post-Trip (Separately)
- **Method:** `POST`
- **Endpoint:** `/rides/{bookingId}/tip`
- **Auth Required:** Yes
- **Primary Screen:** `order_history_screen.dart` / `ride_details_screen.dart`
- **Description:** Allows user to tip the captain separately after trip completion from order history.

#### Request Body:
```json
{
  "tipAmount": 30.0,
  "paymentMethod": "wallet"
}
```

#### Response (200 OK):
```json
{
  "success": true,
  "statusCode": 200,
  "message": "Tip sent successfully",
  "data": {
    "newWalletBalance": 220.0
  }
}
```

---

### [API 23] Download Tax Invoice (PDF)
- **Method:** `GET`
- **Endpoint:** `/rides/{bookingId}/invoice-pdf`
- **Auth Required:** Yes
- **Primary Screen:** `ride_invoice_screen.dart`
- **Response:** Binary Stream (`application/pdf`) with `Content-Disposition: inline; filename="Invoice-ETR-INST-8821.pdf"`

---

## Module 4: Advance Scheduled Reservations

### [API 24] Create Advance Scheduled Booking
- **Method:** `POST`
- **Endpoint:** `/rides/schedule-reservation`
- **Auth Required:** Yes
- **Primary Screen:** `scheduled_reservation_screen.dart`

#### Request Body:
```json
{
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
}
```

#### Response (201 Created):
```json
{
  "success": true,
  "statusCode": 201,
  "data": {
    "bookingId": "ETR-SCHED-01",
    "status": "Scheduled",
    "advanceGuarantee": true,
    "driverDispatchMinutesBefore": 30
  },
  "metadata": {
    "serverEpochMs": 1731821400000
  }
}
```

---

### [API 25] Scheduled Reservations Queue List
- **Method:** `GET`
- **Endpoint:** `/rides/scheduled-list`
- **Auth Required:** Yes
- **Primary Screen:** `scheduled_rides_screen.dart`

#### Response (200 OK):
```json
{
  "success": true,
  "statusCode": 200,
  "data": [
    {
      "bookingId": "ETR-SCHED-01",
      "serviceType": "commercial_taxi",
      "serviceTitle": "Commercial Taxi (Yellow Plate)",
      "pickupAddress": "Arera Colony (E-7), Bhopal",
      "dropoffAddress": "Bhopal Junction Railway Station, Platform 1",
      "scheduledDateTime": "2026-11-18T08:30:00Z",
      "scheduledDateLabel": "Tomorrow",
      "scheduledTimeSlot": "08:30 AM",
      "startOtp": "7194",
      "totalFare": 318.10,
      "status": "Scheduled",
      "advanceGuarantee": true
    }
  ],
  "metadata": {
    "serverEpochMs": 1731821400000
  }
}
```

---

### [API 26] Reschedule Pickup Date & Clock Time
- **Method:** `PATCH`
- **Endpoint:** `/rides/{bookingId}/reschedule`
- **Auth Required:** Yes
- **Primary Screen:** `scheduled_rides_screen.dart`

#### Request Body:
```json
{
  "scheduledDateTime": "2026-11-18T10:00:00Z",
  "scheduledDateLabel": "Tomorrow",
  "scheduledTimeSlot": "10:00 AM"
}
```

#### Response (200 OK):
```json
{
  "success": true,
  "statusCode": 200,
  "message": "Ride successfully rescheduled",
  "metadata": {
    "serverEpochMs": 1731821400000
  }
}
```

---

### [API 27] Cancel Advance Scheduled Reservation
- **Method:** `POST`
- **Endpoint:** `/rides/{bookingId}/cancel`
- **Auth Required:** Yes
- **Primary Screen:** `scheduled_rides_screen.dart`

#### Response (200 OK):
```json
{
  "success": true,
  "statusCode": 200,
  "message": "Advance scheduled ride cancelled without cancellation charges",
  "metadata": {
    "serverEpochMs": 1731821400000
  }
}
```

---

## Module 5: Parcel Logistics & Dual-OTP Delivery

### [API 28] Route Distance Matrix & Polyline
- **Method:** `POST`
- **Endpoint:** `/parcels/route-matrix`
- **Auth Required:** Yes (`Bearer <USER_TOKEN>`)
- **Primary Screen:** `parcel_location_search_screen.dart`

#### Request Body:
```json
{
  "pickupLat": 23.2332,
  "pickupLng": 77.4343,
  "dropLat": 23.2156,
  "dropLng": 77.4412
}
```

#### Response (200 OK):
```json
{
  "success": true,
  "statusCode": 200,
  "message": "Route matrix calculated successfully",
  "data": {
    "distanceKm": 2.8,
    "durationMins": 11,
    "durationMinutes": 11,
    "polylineEncoded": "ovxlCk{rwMzr@mQby@uW"
  },
  "metadata": {
    "serverEpochMs": 1796295140860
  }
}
```

---

### [API 28b] Location-Based Dynamic Parcel Available Fleet
- **Method:** `POST`
- **Endpoint:** `/parcels/available-fleet`
- **Auth Required:** Yes (`Bearer <USER_TOKEN>`)
- **Primary Screen:** `parcel_service_selection_screen.dart`
- **Description:** Returns available parcel delivery vehicles (Bike, Scooter, Auto) along with live base/distance pricing, ETA, and nearby couriers.

#### Request Body:
```json
{
  "pickupLat": 23.2332,
  "pickupLng": 77.4343,
  "dropLat": 23.2156,
  "dropLng": 77.4412
}
```

#### Response (200 OK):
```json
{
  "success": true,
  "statusCode": 200,
  "message": "Available parcel fleet retrieved successfully",
  "data": {
    "city": "Bhopal",
    "distanceKm": 2.8,
    "vehicles": [
      {
        "id": "Bike",
        "type": "Bike",
        "vehicleType": "2_wheeler",
        "name": "Bike",
        "badge": "Recommended",
        "timing": "5 min away • Up to 5 kg",
        "eta": "5 mins",
        "etaMinutes": 5,
        "desc": "Small packets, documents, food items",
        "description": "Small packets, documents, food items",
        "maxWeightKg": 5,
        "baseFare": 40.0,
        "price": 40.0,
        "subBadge": "Fastest",
        "isAvailable": true
      },
      {
        "id": "Scooter",
        "type": "Scooter",
        "vehicleType": "2_wheeler_scooter",
        "name": "Scooter",
        "badge": "",
        "timing": "7 min away • Up to 15 kg",
        "eta": "7 mins",
        "etaMinutes": 7,
        "desc": "Medium boxes, clothes, multiple parcels",
        "description": "Medium boxes, clothes, multiple parcels",
        "maxWeightKg": 15,
        "baseFare": 65.0,
        "price": 65.0,
        "subBadge": "Most Popular",
        "isAvailable": true
      },
      {
        "id": "Auto",
        "type": "Auto",
        "vehicleType": "3_wheeler_cargo",
        "name": "Auto",
        "badge": "",
        "timing": "10 min away • Up to 50 kg",
        "eta": "10 mins",
        "etaMinutes": 10,
        "desc": "Large boxes, heavy goods, business deliveries",
        "description": "Large boxes, heavy goods, business deliveries",
        "maxWeightKg": 50,
        "baseFare": 120.0,
        "price": 120.0,
        "subBadge": "Heavy Load",
        "isAvailable": true
      }
    ],
    "nearbyCouriers": [
      {
        "id": 201,
        "name": "Courier Amit",
        "vehicleType": "Bike",
        "latitude": 23.2357,
        "longitude": 77.4312,
        "bearing": 90.0,
        "etaMinutes": 5
      }
    ]
  },
  "metadata": {
    "serverEpochMs": 1796295140870
  }
}
```

---

### [API 29] Package Config Matrix & Pricing
- **Method:** `GET`
- **Endpoint:** `/parcels/config-matrix`
- **Auth Required:** Yes (`Bearer <USER_TOKEN>`)
- **Primary Screen:** `parcel_package_details_screen.dart`

#### Response (200 OK):
```json
{
  "success": true,
  "statusCode": 200,
  "message": "Parcel configuration matrix retrieved successfully",
  "data": {
    "categories": [
      {
        "id": "doc",
        "title": "Documents & Books",
        "name": "Documents & Books",
        "minWeightKg": 0.1,
        "maxWeightKg": 5,
        "weightLabel": "Up to 5 kg",
        "supportedWeights": ["Under 1 kg", "1-2 kg", "2-5 kg"],
        "fragileAllowed": false
      },
      {
        "id": "elec",
        "title": "Electronics & Gadgets",
        "name": "Electronics & Gadgets",
        "minWeightKg": 0.5,
        "maxWeightKg": 20,
        "weightLabel": "Up to 20 kg",
        "supportedWeights": ["Under 1 kg", "1-5 kg", "5-10 kg", "10-20 kg"],
        "fragileAllowed": true
      },
      {
        "id": "clothes",
        "title": "Clothes & Personal Items",
        "name": "Clothes & Personal Items",
        "minWeightKg": 0.5,
        "maxWeightKg": 15,
        "weightLabel": "Up to 15 kg",
        "supportedWeights": ["Under 1 kg", "1-5 kg", "5-15 kg"],
        "fragileAllowed": false
      },
      {
        "id": "food",
        "title": "Packaged Food items",
        "name": "Packaged Food items",
        "minWeightKg": 0.2,
        "maxWeightKg": 10,
        "weightLabel": "Up to 10 kg",
        "supportedWeights": ["Under 1 kg", "1-3 kg", "3-5 kg", "5-10 kg"],
        "fragileAllowed": false
      }
    ],
    "vehicles": [
      { "id": "Bike", "type": "2_wheeler", "title": "2-Wheeler Bike Courier", "name": "2-Wheeler Bike Courier", "maxWeightKg": 15, "baseFare": 35.0, "perKmRate": 8.0 },
      { "id": "Auto", "type": "3_wheeler_cargo", "title": "3-Wheeler Cargo Auto", "name": "3-Wheeler Cargo Auto", "maxWeightKg": 100, "baseFare": 120.0, "perKmRate": 16.0 }
    ]
  },
  "metadata": {
    "serverEpochMs": 1796295140877
  }
}
```

---

### [API 30] Book Parcel Order (Dual OTP Generation)
- **Method:** `POST`
- **Endpoint:** `/parcels/book-order`
- **Auth Required:** Yes (`Bearer <USER_TOKEN>`)
- **Primary Screen:** `parcel_order_summary_screen.dart`

#### Request Body:
```json
{
  "pickupAddress": "MP Nagar Zone-1, Bhopal",
  "dropoffAddress": "Arera Colony E-7, Bhopal",
  "pickupLat": 23.2332,
  "pickupLng": 77.4343,
  "dropLat": 23.2156,
  "dropLng": 77.4412,
  "senderName": "Pooja Verma",
  "senderPhone": "9876543210",
  "receiverName": "Rahul Saxena",
  "receiverPhone": "9123456789",
  "packageCategory": "doc",
  "weight": "2 kg",
  "vehicleType": "Bike",
  "paymentMethod": "Cash",
  "totalFare": 45.0
}
```

#### Response (201 Created):
```json
{
  "success": true,
  "statusCode": 201,
  "message": "Parcel order created successfully",
  "data": {
    "bookingId": "ETP-7316",
    "status": "Booking Confirmed",
    "totalFare": 45.0,
    "price": 45.0,
    "startOtp": "8214",
    "pickupOtp": "8214",
    "deliveryOtp": "3998",
    "vehicleType": "Bike",
    "paymentMethod": "Cash",
    "createdAt": 1796295140000
  },
  "metadata": {
    "serverEpochMs": 1796295140974
  }
}
```

#### Failure Response (400 Bad Request - Validation Failed):
```json
{
  "success": false,
  "statusCode": 400,
  "error": "VALIDATION_FAILED",
  "message": "Invalid parcel booking payload.",
  "details": {
    "receiverName": ["The receiver name field is required."],
    "receiverPhone": ["The receiver phone field is required."]
  }
}
```

---

### [API 32] Track Parcel & Courier Telemetry
- **Method:** `GET`
- **Endpoint:** `/parcels/{bookingId}/track`
- **Auth Required:** Yes
- **Primary Screen:** `parcel_tracking_screen.dart`

#### Response (200 OK):
```json
{
  "success": true,
  "statusCode": 200,
  "data": {
    "bookingId": "ETP-9842",
    "status": "In Transit",
    "pickupOtp": "4491",
    "deliveryOtp": "8821",
    "courier": {
      "name": "Captain Dawit",
      "phone": "+919876543210",
      "rating": 4.90,
      "currentLat": 23.2250,
      "currentLng": 77.4380
    },
    "etaMinutes": 8
  },
  "metadata": {
    "serverEpochMs": 1731821400000
  }
}
```

---

### [API 33] Generate Shareable Web Tracking URL
- **Method:** `POST`
- **Endpoint:** `/parcels/{bookingId}/generate-share-link`
- **Auth Required:** Yes
- **Primary Screen:** `parcel_tracking_screen.dart`

#### Response (200 OK):
```json
{
  "success": true,
  "statusCode": 200,
  "data": {
    "shareUrl": "https://track.etiop.com/p/ETP-9842"
  },
  "metadata": {
    "serverEpochMs": 1731821400000
  }
}
```

---

### [API 34] Download Proof of Delivery (POD) Slip
- **Method:** `GET`
- **Endpoint:** `/parcels/{bookingId}/pod-slip`
- **Auth Required:** Yes
- **Primary Screen:** `parcel_order_details_screen.dart`

#### Response (200 OK):
```json
{
  "success": true,
  "statusCode": 200,
  "data": {
    "bookingId": "ETP-9842",
    "deliveredAt": "2026-11-17T06:15:00Z",
    "receiverName": "Pooja Sharma",
    "podSignatureUrl": "https://api.etiop.in/storage/signatures/pod_9842.png"
  },
  "metadata": {
    "serverEpochMs": 1731821400000
  }
}
```

---

## Module 6: User Profile, Saved Addresses & Wallet Services

### [API 37] Get User Profile & Wallet Balance
- **Method:** `GET`
- **Endpoint:** `/users/me`
- **Auth Required:** Yes
- **Primary Screen:** `profile_screen.dart`

#### Response (200 OK):
```json
{
  "success": true,
  "statusCode": 200,
  "data": {
    "id": "usr_01",
    "name": "Alex Mercer",
    "email": "alex@etiop.in",
    "phone": "+919876543210",
    "avatarUrl": "https://api.etiop.in/storage/avatars/usr_1.jpg",
    "walletBalance": 450.00,
    "totalTrips": 28,
    "emergencyContact": {
      "name": "Sarah Mercer",
      "phone": "+919826098765"
    }
  },
  "metadata": {
    "serverEpochMs": 1731821400000
  }
}
```

---

### [API 38] Update Profile Details
- **Method:** `PUT`
- **Endpoint:** `/users/me`
- **Auth Required:** Yes
- **Primary Screen:** `edit_profile_screen.dart`

#### Request Body:
```json
{
  "name": "Alex Mercer Jr.",
  "email": "alex.new@etiop.in",
  "emergencyContact": {
    "name": "Sarah Mercer",
    "phone": "+919826098765"
  }
}
```

#### Response (200 OK):
```json
{
  "success": true,
  "statusCode": 200,
  "message": "Profile updated successfully",
  "metadata": {
    "serverEpochMs": 1731821400000
  }
}
```

---

### [API 39] Upload Avatar (Multipart max 5MB)
- **Method:** `POST`
- **Endpoint:** `/users/avatar`
- **Auth Required:** Yes
- **Content-Type:** `multipart/form-data`
- **Primary Screen:** `edit_profile_screen.dart`
- **Form Field:** `avatar` (file JPEG, PNG, WEBP)

#### Response (200 OK):
```json
{
  "success": true,
  "statusCode": 200,
  "data": {
    "avatarUrl": "https://api.etiop.in/storage/avatars/usr_1_1731821400.jpg"
  },
  "metadata": {
    "serverEpochMs": 1731821400000
  }
}
```

---

### [API 40] Get Saved Addresses (Home / Work)
- **Method:** `GET`
- **Endpoint:** `/users/saved-addresses`
- **Auth Required:** Yes
- **Primary Screen:** `profile_screen.dart`

#### Response (200 OK):
```json
{
  "success": true,
  "statusCode": 200,
  "data": [
    {
      "id": "addr_01",
      "label": "Home",
      "address": "Flat 302, Arera Colony, Bhopal",
      "lat": 23.2156,
      "lng": 77.4412
    },
    {
      "id": "addr_02",
      "label": "Office",
      "address": "DB City Corporate Park, MP Nagar, Bhopal",
      "lat": 23.2320,
      "lng": 77.4320
    }
  ],
  "metadata": {
    "serverEpochMs": 1731821400000
  }
}
```

---

### [API 41] Add New Saved Address
- **Method:** `POST`
- **Endpoint:** `/users/saved-addresses`
- **Auth Required:** Yes
- **Primary Screen:** `profile_screen.dart`

#### Request Body:
```json
{
  "label": "Gym",
  "address": "Gold's Gym, Kolar Road, Bhopal",
  "lat": 23.1890,
  "lng": 77.4210
}
```

#### Response (201 Created):
```json
{
  "success": true,
  "statusCode": 201,
  "data": {
    "id": "addr_03",
    "label": "Gym",
    "address": "Gold's Gym, Kolar Road, Bhopal",
    "lat": 23.1890,
    "lng": 77.4210
  },
  "metadata": {
    "serverEpochMs": 1731821400000
  }
}
```

---

### [API 42b] Emergency Safety Contacts Directory (CRUD)
- **Endpoints:**
  - `GET /users/emergency-contacts` (Fetch user emergency contacts list)
  - `POST /users/emergency-contacts` (Add new emergency contact)
  - `DELETE /users/emergency-contacts/{id}` (Delete emergency contact)
- **Auth Required:** Yes
- **Primary Screen:** `safety_toolkit_screen.dart` / `emergency_contacts_screen.dart`

#### POST Request Body:
```json
{
  "name": "Rohan Sharma",
  "phone": "+919876500000",
  "relationship": "Brother"
}
```

#### GET Response (200 OK):
```json
{
  "success": true,
  "statusCode": 200,
  "data": [
    {
      "id": "emg_1",
      "name": "Rohan Sharma",
      "phone": "+919876500000",
      "relationship": "Brother"
    }
  ]
}
```

---

### [API 43] Initiate In-App Wallet Top-Up (Razorpay)
- **Method:** `POST`
- **Endpoint:** `/wallet/topup/initiate`
- **Auth Required:** Yes
- **Primary Screen:** `profile_screen.dart`

#### Request Body:
```json
{
  "amount": 500.00
}
```

#### Response (200 OK):
```json
{
  "success": true,
  "statusCode": 200,
  "data": {
    "orderId": "order_rzp_984128",
    "amountInPaisa": 50000,
    "currency": "INR",
    "razorpayKey": "rzp_test_placeholder"
  },
  "metadata": {
    "serverEpochMs": 1731821400000
  }
}
```

---

### [API 44] Verify Wallet Top-Up & Credit Balance
- **Method:** `POST`
- **Endpoint:** `/wallet/topup/verify`
- **Auth Required:** Yes
- **Primary Screen:** `profile_screen.dart`

#### Request Body:
```json
{
  "orderId": "order_rzp_984128",
  "paymentId": "pay_982147",
  "signature": "rzp_sig_string_valid"
}
```

#### Response (200 OK):
```json
{
  "success": true,
  "statusCode": 200,
  "data": {
    "newBalance": 950.00,
    "creditedAmount": 500.00,
    "transactionId": "tx_topup_984128"
  },
  "metadata": {
    "serverEpochMs": 1731821400000
  }
}
```

---

### [API 45] Wallet Transactions Statement (Passbook)
- **Method:** `GET`
- **Endpoint:** `/wallet/transactions`
- **Auth Required:** Yes
- **Primary Screen:** `profile_screen.dart`

#### Response (200 OK):
```json
{
  "success": true,
  "statusCode": 200,
  "data": [
    {
      "id": "tx_101",
      "type": "CREDIT",
      "amount": 500.00,
      "title": "Wallet Top-up via Razorpay",
      "timestamp": "2026-11-17T05:00:00Z"
    },
    {
      "id": "tx_102",
      "type": "DEBIT",
      "amount": 64.00,
      "title": "Ride Payment - ETR-INST-8821",
      "timestamp": "2026-11-17T03:30:00Z"
    }
  ],
  "metadata": {
    "serverEpochMs": 1731821400000
  }
}
```

---

## Module 7: Orders History & Cold-Start Session Recovery

### [API 46] Cold-Start Session Recovery (Active Bookings Detection)
- **Method:** `GET`
- **Endpoint:** `/users/active-bookings`
- **Auth Required:** Yes
- **Primary Screen:** `main_navigation_screen.dart` (Invoked on Flutter `initState()`)

#### Response (200 OK):
```json
{
  "success": true,
  "statusCode": 200,
  "data": {
    "hasActiveRide": true,
    "activeRide": {
      "bookingId": "ETR-INST-8821",
      "status": "Confirmed"
    },
    "hasActiveParcel": false,
    "activeParcel": null
  },
  "metadata": {
    "serverEpochMs": 1731821400000
  }
}
```

---

### [API 47] Tabbed Orders & Rides History
- **Method:** `GET`
- **Endpoint:** `/orders/history?type=all&status=all&page=1&limit=20`
- **Auth Required:** Yes
- **Primary Screen:** `orders_history_screen.dart`

#### Response (200 OK):
```json
{
  "success": true,
  "statusCode": 200,
  "data": {
    "rides": [
      {
        "bookingId": "ETR-INST-8821",
        "serviceType": "bike_taxi",
        "pickupAddress": "Arera Colony (E-7), Bhopal",
        "dropoffAddress": "Bhopal Junction Railway Station",
        "fareAmount": 64.00,
        "status": "completed",
        "date": "2026-11-16T18:30:00Z"
      }
    ],
    "parcels": [
      {
        "bookingId": "ETP-9842",
        "category": "documents",
        "pickupAddress": "Arera Colony, Bhopal",
        "dropoffAddress": "MP Nagar, Bhopal",
        "fareAmount": 85.00,
        "status": "delivered",
        "date": "2026-11-16T14:10:00Z"
      }
    ]
  },
  "metadata": {
    "serverEpochMs": 1731821400000
  }
}
```

---

## Module 8: Safety & Transit Protection Insurance Claims

### [API 48] Share Live Trip with Emergency Contacts
- **Method:** `POST`
- **Endpoint:** `/safety/share-trip`
- **Auth Required:** Yes
- **Primary Screen:** `safety_insurance_screen.dart`

#### Request Body:
```json
{
  "bookingId": "ETR-INST-8821",
  "contactPhones": ["+919826098765"]
}
```

#### Response (200 OK):
```json
{
  "success": true,
  "statusCode": 200,
  "message": "Live telemetry tracking SMS sent to trusted contacts",
  "metadata": {
    "serverEpochMs": 1731821400000
  }
}
```

---

### [API 49] File ₹5,000 Transit Protection Insurance Claim
- **Method:** `POST`
- **Endpoint:** `/insurance/claims`
- **Auth Required:** Yes
- **Primary Screen:** `safety_insurance_screen.dart`

#### Request Body:
```json
{
  "orderId": "ETP-9842",
  "claimType": "Damage",
  "claimedAmount": 2500.00,
  "incidentDescription": "Outer packaging was torn and inner contents damaged.",
  "photoUrls": [
    "https://cdn.etiop.com/claims/ETP-9842_damage1.jpg"
  ]
}
```

#### Response (201 Created):
```json
{
  "success": true,
  "statusCode": 201,
  "data": {
    "claimId": "CLM-9912",
    "status": "Under Review",
    "expectedReviewHours": 24,
    "maxCoverageAmount": 5000.00
  },
  "metadata": {
    "serverEpochMs": 1731821400000
  }
}
```

---

### [API 50] Check Transit Insurance Claim Status
- **Method:** `GET`
- **Endpoint:** `/insurance/claims/{claimId}`
- **Auth Required:** Yes
- **Primary Screen:** `safety_insurance_screen.dart`

#### Response (200 OK):
```json
{
  "success": true,
  "statusCode": 200,
  "data": {
    "claimId": "CLM-9912",
    "orderId": "ETP-9842",
    "status": "Approved",
    "approvedAmount": 2500.00,
    "reimbursementMode": "Wallet Credit"
  },
  "metadata": {
    "serverEpochMs": 1731821400000
  }
}
```

---

## Module 9: Notifications & Support Helpdesk

### [API 51b] Get Unread Notifications Count Badge
- **Method:** `GET`
- **Endpoint:** `/notifications/unread-count`
- **Auth Required:** Yes
- **Primary Screen:** `home_screen.dart` (Top app bar bell badge)
- **Description:** Returns the unread notification badge count without fetching entire payload list.

#### Response (200 OK):
```json
{
  "success": true,
  "statusCode": 200,
  "data": {
    "unreadCount": 3
  }
}
```

### [API 51] Get In-App Notifications & Promotions
- **Method:** `GET`
- **Endpoint:** `/notifications`
- **Auth Required:** Yes
- **Primary Screen:** `notifications_screen.dart`

#### Response (200 OK):
```json
{
  "success": true,
  "statusCode": 200,
  "data": [
    {
      "id": "notif_01",
      "title": "Flat 30% OFF on Cabs",
      "body": "Use code ETIOPRIDE to save ₹30 on airport rides.",
      "isRead": false,
      "type": "PROMO"
    }
  ],
  "metadata": {
    "serverEpochMs": 1731821400000
  }
}
```

---

### [API 52] Mark Notification As Read
- **Method:** `PATCH`
- **Endpoint:** `/notifications/{id}/read`
- **Auth Required:** Yes
- **Primary Screen:** `notifications_screen.dart`

#### Response (200 OK):
```json
{
  "success": true,
  "statusCode": 200,
  "message": "Notification marked as read",
  "metadata": {
    "serverEpochMs": 1731821400000
  }
}
```

---

### [API 52b] Mark All Notifications as Read
- **Method:** `PATCH` (Supported: `PATCH`, `POST`)
- **Endpoint:** `/notifications/read-all`
- **Auth Required:** Yes
- **Primary Screen:** `notifications_screen.dart` (Top "Mark all as read" button)
- **Description:** Marks all unread notifications of the authenticated user as read in a single action.

#### Response (200 OK):
```json
{
  "success": true,
  "statusCode": 200,
  "message": "All notifications marked as read"
}
```

---

### [API 52c] Delete Single Notification
- **Method:** `DELETE` (also accepts `POST`)
- **Endpoint:** `/notifications/{id}`
- **Auth Required:** Yes
- **Primary Screen:** `notifications_screen.dart` (Swipe to dismiss / trash action)
- **Description:** Deletes a specific notification item from the user's notification tray.

#### Response (200 OK):
```json
{
  "success": true,
  "statusCode": 200,
  "message": "Notification deleted successfully"
}
```

---

### [API 52d] Clear All Notifications
- **Method:** `DELETE` (also accepts `POST`)
- **Endpoint:** `/notifications` (Alias: `/notifications/clear-all`)
- **Auth Required:** Yes
- **Primary Screen:** `notifications_screen.dart` (Clear inbox action)
- **Description:** Deletes/clears all notifications from the authenticated user's inbox tray.

#### Response (200 OK):
```json
{
  "success": true,
  "statusCode": 200,
  "message": "All notifications cleared"
}
```

---

### [API 53] Get Categorized Support FAQs
- **Method:** `GET`
- **Endpoint:** `/support/faqs`
- **Auth Required:** Yes
- **Primary Screen:** `customer_support_screen.dart`

#### Response (200 OK):
```json
{
  "success": true,
  "statusCode": 200,
  "data": [
    {
      "question": "How long does it take for a delivery partner to arrive?",
      "answer": "On average, Etiop express couriers reach within 10-15 minutes across Bhopal and Indore."
    },
    {
      "question": "How does ₹5,000 Transit Protection work?",
      "answer": "Every verified parcel is automatically insured up to ₹5,000 against loss or damage."
    }
  ],
  "metadata": {
    "serverEpochMs": 1731821400000
  }
}
```

---

### [API 54] Submit Grievance / Support Ticket
- **Method:** `POST`
- **Endpoint:** `/support/tickets`
- **Auth Required:** Yes
- **Primary Screen:** `customer_support_screen.dart`

#### Request Body:
```json
{
  "orderId": "ETP-9842",
  "category": "Delayed Delivery",
  "description": "Courier arrived 20 minutes late."
}
```

#### Response (201 Created):
```json
{
  "success": true,
  "statusCode": 201,
  "data": {
    "ticketId": "TCK-8812",
    "status": "Open",
    "message": "Ticket created. An agent will respond shortly."
  },
  "metadata": {
    "serverEpochMs": 1731821400000
  }
}
```

---

### [API 55] Upload Support Evidence / Damage Photo
- **Method:** `POST`
- **Endpoint:** `/support/upload-evidence`
- **Auth Required:** Yes
- **Content-Type:** `multipart/form-data`
- **Primary Screen:** `customer_support_screen.dart`
- **Form Field:** `file` : binary JPEG/PNG/PDF (Max 10MB)

#### Response (200 OK):
```json
{
  "success": true,
  "statusCode": 200,
  "data": {
    "fileUrl": "https://api.etiop.in/uploads/evidence/evid_98124.jpg"
  },
  "metadata": {
    "serverEpochMs": 1731821400000
  }
}
```

---

## 4. Database Schema & Data Modeling Directives

```
[USERS] 1 ---> N [RIDE_BOOKINGS]
[USERS] 1 ---> N [PARCEL_ORDERS]
[USERS] 1 ---> N [WALLET_TRANSACTIONS]
[USERS] 1 ---> N [EMERGENCY_CONTACTS]
[USERS] 1 ---> N [SUPPORT_TICKETS]
[PARCEL_ORDERS] 1 ---> N [INSURANCE_CLAIMS]
```

1. **Dual OTP Security Implementation:**
   - `pickup_otp` is verified exclusively when driver picks up parcel from sender.
   - `delivery_otp` is shared only with recipient and entered by driver at drop-off location.
2. **Cold Start Session Recovery:**
   - `/users/active-bookings` (`API 46`) is called on Flutter app boot (`initState`) to re-sync active socket channels if app is killed during trip.
3. **Zero Dates Mandate:**
   - All database columns and API timestamps must be generated as pure Epoch Milliseconds (`bigint`) or ISO 8601 strings.
