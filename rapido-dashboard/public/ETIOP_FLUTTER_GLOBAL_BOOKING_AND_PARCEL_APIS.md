# Etiop Rapido — Flutter Developer API Guide (Global GPS Booking, Ride & Dual-OTP Parcel Flow)

**Updated:** December 5, 2026  
**Base URL (Live):** `https://etiopraftar.acttconnect.com/api/v1`  
**Base URL (Local Laragon):** `http://127.0.0.1:8000/api/v1`

---

## Common Headers

For all JSON endpoints:

```http
Accept: application/json
Content-Type: application/json
```

For authenticated routes (`user-api` or `driver-api`):

```http
Authorization: Bearer <ACCESS_TOKEN>
```

---

## Key Backend Updates Summary

1. **Global GPS Nearby-Driver Matching (No City/Area Restriction):**
   - Users can book Rides or Parcels from **any GPS coordinate globally**.
   - `UserRideController::bookInstant()`, `UserRideController::availableFleet()`, `UserParcelController::bookOrder()`, `UserTripController::book()`, and `UserHomeController::nearbyDrivers()` calculate **Haversine GPS distance** and prioritize the **closest online drivers** within a `15 km` pickup radius (with fallback to nearest available online drivers).
2. **Ride + Parcel Unified Compatibility:**
   - Booking endpoints accept `ETP-xxxx`, `ETR-xxxx`, and numeric `id` across Driver endpoints (`accept`, `status`, `collect-cash`, `rate-rider`, `invoice`, `cancel`, `verify-pickup`, `verify-delivery`).
   - If `isParcel: true`, `orderType: "parcel"`, or parcel `serviceType`/`vehicleType` (`parcel`, `courier`, `2_wheeler`, `3_wheeler_cargo`) is sent to `/rides/book-instant` or `/trips/book`, it automatically creates a Parcel consignment (`ETP-xxxx`).
3. **Driver Pending Offers Fix:**
   - `GET /api/v1/driver/trips/pending-offers` now compares Ride & Parcel recency and GPS proximity so newly created Parcel bookings are **never** blocked by older pending Rides. It returns both `offer` (primary) and `offers` (array).
4. **Driver Profile Image (`avatar`) Upload:**
   - `POST|PUT /api/v1/driver/profile` supports multipart `avatar` / `profileImage` upload (`jpg, jpeg, png, webp`, max 5 MB).

---

## Part 1: User App APIs (Auth, Nearby Drivers, Ride & Parcel Booking)

### 1.1 Send User OTP
`POST /api/v1/auth/send-otp`

**Request Body:**
```json
{
  "phoneNumber": "9876543210",
  "countryCode": "+91"
}
```

**Response (`200 OK`):**
```json
{
  "success": true,
  "statusCode": 200,
  "message": "OTP dispatched successfully",
  "data": {
    "sessionId": "otp_sess_a1b2c3d4e5f6g7h8",
    "isRegistered": true,
    "resendAvailableAfterSeconds": 60,
    "expiresInSeconds": 300,
    "debugOtp": "4829"
  },
  "metadata": {
    "serverEpochMs": 1796472000000
  }
}
```
> *Note:* `debugOtp` is returned only when `APP_DEBUG=true` in non-production environments.

---

### 1.2 Verify User OTP (Get `USER_TOKEN`)
`POST /api/v1/auth/verify-otp`

**Request Body:**
```json
{
  "phoneNumber": "9876543210",
  "otp": "4829",
  "sessionId": "otp_sess_a1b2c3d4e5f6g7h8",
  "fcmToken": "optional_user_fcm_token"
}
```

**Response (`200 OK` - Existing User):**
```json
{
  "success": true,
  "statusCode": 200,
  "message": "Authentication successful",
  "data": {
    "accessToken": "<USER_JWT_TOKEN>",
    "refreshToken": "ref_xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx",
    "user": {
      "id": "USR-0001",
      "name": "Pooja Verma",
      "phone": "9876543210",
      "email": "pooja.verma@etiop.in",
      "city": "Bhopal",
      "walletBalance": 500
    }
  },
  "metadata": {
    "serverEpochMs": 1796472005000
  }
}
```

---

### 1.3 Get Nearby Online Drivers (Map Radar)
`GET /api/v1/user/nearby-drivers?lat=23.2332&lng=77.4343&radiusKm=10`  
**Header:** `Authorization: Bearer <USER_TOKEN>`

**Response (`200 OK`):**
```json
{
  "success": true,
  "statusCode": 200,
  "message": "Nearby drivers retrieved successfully",
  "data": {
    "drivers": [
      {
        "id": 12,
        "name": "Dawit Kebede",
        "vehicleType": "Bike",
        "vehicleModel": "TVS Apache RTR 160",
        "vehiclePlate": "ET-AA-2-10492",
        "rating": 4.9,
        "lat": 23.2335,
        "lng": 77.4345,
        "latitude": 23.2335,
        "longitude": 77.4345,
        "bearing": 45.0,
        "heading": 45.0,
        "distanceKm": 0.04,
        "etaMinutes": 2
      }
    ],
    "nearbyDrivers": [ "...same list..." ],
    "count": 1
  },
  "metadata": {
    "serverEpochMs": 1796472010000
  }
}
```

---

### 1.4 Book Instant Ride
`POST /api/v1/rides/book-instant`  
**Header:** `Authorization: Bearer <USER_TOKEN>`

**Request Body:**
```json
{
  "serviceType": "bike_taxi",
  "serviceTitle": "Bike Taxi (Solo)",
  "pickupAddress": "MP Nagar Zone-1, Bhopal",
  "dropoffAddress": "Arera Colony (E-7), Bhopal",
  "pickupLat": 23.2332,
  "pickupLng": 77.4343,
  "dropLat": 23.2156,
  "dropLng": 77.4412,
  "distanceKm": 4.8,
  "durationMins": 16,
  "paymentMode": "Cash",
  "totalFare": 51.5
}
```

**Response (`200 OK`):**
```json
{
  "success": true,
  "statusCode": 200,
  "message": null,
  "data": {
    "bookingId": "ETR-INST-4812",
    "status": "Searching",
    "searchTimeoutSeconds": 45,
    "startOtp": "7391"
  },
  "metadata": {
    "serverEpochMs": 1796472020000
  }
}
```

---

### 1.5 Book Parcel Order (Dual-OTP Dispatch)
`POST /api/v1/parcels/book-order` *(also works via `/rides/book-instant` or `/trips/book` when `isParcel: true` / `orderType: "parcel"`)*  
**Header:** `Authorization: Bearer <USER_TOKEN>`

**Request Body:**
```json
{
  "pickupAddress": "Bhanpur, Bhopal",
  "dropoffAddress": "MP Nagar Zone 1, Bhopal",
  "pickupLat": 23.2332,
  "pickupLng": 77.4343,
  "dropLat": 23.2156,
  "dropLng": 77.4412,
  "vehicleType": "2_wheeler",
  "packageCategory": "Documents",
  "weight": "2 kg",
  "senderName": "Karan",
  "senderPhone": "9876543210",
  "receiverName": "Shivani",
  "receiverPhone": "9123456789",
  "packageNotes": "Handle with care",
  "insuranceOpted": true,
  "price": 65.0,
  "paymentMode": "Cash"
}
```
> *Supported Vehicle Aliases:* `2_wheeler`, `2_wheeler_scooter`, `bike`, `scooter`, `rapido_bike`, `3_wheeler_cargo`, `3_wheeler`, `auto`, `bajaj`.  
> *Supported Contact/Location Aliases:* `recipientName`, `recipientPhone`, `pickupLocation`, `dropLocation`, `totalFare`.

**Response (`201 Created`):**
```json
{
  "success": true,
  "statusCode": 201,
  "message": "Parcel order created successfully",
  "data": {
    "id": 15,
    "bookingId": "ETP-6482",
    "status": "Booking Confirmed",
    "isParcel": true,
    "totalFare": 65,
    "price": 65,
    "startOtp": "5764",
    "pickupOtp": "5764",
    "deliveryOtp": "2349",
    "vehicleType": "2_wheeler",
    "paymentMethod": "Cash",
    "createdAt": 1796472050000
  },
  "metadata": {
    "serverEpochMs": 1796472050000
  }
}
```

**Validation Error Example (`400 Bad Request`):**
```json
{
  "success": false,
  "statusCode": 400,
  "message": "Invalid parcel booking payload.",
  "error": "VALIDATION_FAILED",
  "details": {
    "receiverName": ["The receiver name field is required."]
  }
}
```

---

## Part 2: Driver / Captain App APIs (Auth, GPS Telemetry, Offers, Accept & Complete)

### 2.1 Send & Verify Driver OTP (Get `DRIVER_TOKEN`)
1. `POST /api/v1/driver/auth/send-otp`
```json
{
  "phoneNumber": "+251924445566"
}
```
**Response (`200 OK`):**
```json
{
  "success": true,
  "message": "6-digit OTP sent successfully to +251924445566",
  "data": {
    "phoneNumber": "+251924445566",
    "resendTimeoutSeconds": 60,
    "debugOtp": "582914"
  }
}
```

2. `POST /api/v1/driver/auth/verify-otp`
```json
{
  "phoneNumber": "+251924445566",
  "otp": "582914",
  "fcmToken": "optional_driver_fcm_token"
}
```
> *Local Debug Demo OTPs:* `7194`, `1147`, `1234`, `123456` also work when `APP_DEBUG=true`.

**Response (`200 OK`):**
```json
{
  "success": true,
  "message": "Authentication successful.",
  "data": {
    "tokenType": "Bearer",
    "accessToken": "<DRIVER_JWT_TOKEN>",
    "expiresIn": 3600,
    "captain": {
      "id": 10,
      "name": "Meron Assefa",
      "phone": "+251924445566",
      "email": "meron@etioprapido.com",
      "verificationStatus": "verified",
      "kycStep": 4,
      "isOnline": true,
      "rating": 4.9
    }
  }
}
```

---

### 2.2 Toggle Duty Online
`POST /api/v1/driver/duty/toggle`  
**Header:** `Authorization: Bearer <DRIVER_TOKEN>`

**Request Body:**
```json
{
  "isOnline": true
}
```

**Response (`200 OK`):**
```json
{
  "success": true,
  "message": "You are now ONLINE and ready for ride requests.",
  "data": {
    "isOnline": true,
    "activeVehicleId": null
  }
}
```
> *Note:* If driver's `verification_status` is not `"verified"`, returns `403 Forbidden`.

---

### 2.3 Update Driver Live GPS Location
`POST /api/v1/driver/location` *(alias: `POST /api/v1/driver/duty/telemetry`)*  
**Header:** `Authorization: Bearer <DRIVER_TOKEN>`

**Request Body:**
```json
{
  "lat": 23.2335,
  "lng": 77.4345,
  "bearing": 90,
  "speed": 22.5
}
```

**Response (`200 OK`):**
```json
{
  "success": true,
  "message": "Telemetry acknowledged.",
  "timestamp": "2026-12-05T12:40:00+00:00",
  "data": {
    "latitude": 23.2335,
    "longitude": 77.4345,
    "lat": 23.2335,
    "lng": 77.4345,
    "bearing": 90,
    "acknowledged": true
  }
}
```

---

### 2.4 Fetch Pending Offers (Rides + Parcels, Closest & Newest First)
`GET /api/v1/driver/trips/pending-offers`  
**Header:** `Authorization: Bearer <DRIVER_TOKEN>`

**Response (`200 OK` - Parcel Offer Example):**
```json
{
  "success": true,
  "has_active_offer": true,
  "offer": {
    "offer_id": "OFFER-P-A1B2C3",
    "id": 15,
    "bookingId": "ETP-6482",
    "trip_id": "ETP-6482",
    "isParcel": true,
    "orderType": "parcel",
    "service_type": "PARCEL",
    "remaining_seconds": 25,
    "pickup_address": "Bhanpur, Bhopal",
    "dropoff_address": "MP Nagar Zone 1, Bhopal",
    "fare": 65,
    "pickupOtp": "5764",
    "deliveryOtp": "2349"
  },
  "offers": [
    {
      "offer_id": "OFFER-P-A1B2C3",
      "id": 15,
      "bookingId": "ETP-6482",
      "trip_id": "ETP-6482",
      "isParcel": true,
      "orderType": "parcel",
      "service_type": "PARCEL",
      "remaining_seconds": 25,
      "pickup_address": "Bhanpur, Bhopal",
      "dropoff_address": "MP Nagar Zone 1, Bhopal",
      "fare": 65,
      "pickupOtp": "5764",
      "deliveryOtp": "2349"
    }
  ]
}
```

> Also use `GET /api/v1/driver/trips/active` and `GET /api/v1/driver/trips/my-deliveries?tab=active` — both return active/unassigned Parcels with `"isParcel": true`.

---

### 2.5 Accept Ride or Parcel
`POST /api/v1/driver/trips/{bookingId}/accept` *(accepts `ETP-6482`, `ETR-INST-4812`, or numeric `id`)*  
**Header:** `Authorization: Bearer <DRIVER_TOKEN>`

**Parcel Accept Response (`200 OK`):**
```json
{
  "success": true,
  "message": "Parcel delivery accepted successfully. Proceed to pickup location.",
  "data": {
    "id": 15,
    "bookingId": "ETP-6482",
    "consignmentId": "ETP-6482",
    "rideCode": "ETP-6482",
    "isParcel": true,
    "orderType": "parcel",
    "serviceType": "parcel",
    "status": "accepted",
    "pickupAddress": "Bhanpur, Bhopal",
    "dropoffAddress": "MP Nagar Zone 1, Bhopal",
    "pickupLat": 23.2332,
    "pickupLng": 77.4343,
    "dropLat": 23.2156,
    "dropLng": 77.4412,
    "fareAmount": 65,
    "totalFare": 65,
    "vehicleType": "2_wheeler",
    "pickupOtp": "5764",
    "deliveryOtp": "2349",
    "paymentMethod": "Cash",
    "paymentStatus": "pending"
  }
}
```

**Ride Accept Response (`200 OK`):**
```json
{
  "success": true,
  "message": "Ride accepted successfully. Proceed to pickup location.",
  "data": {
    "id": 22,
    "bookingId": "ETR-INST-4812",
    "rideCode": "ETR-INST-4812",
    "isParcel": false,
    "status": "accepted",
    "pickupAddress": "MP Nagar Zone-1, Bhopal"
  }
}
```

---

### 2.6 Parcel Pickup Verification (Pickup OTP)
`POST|PATCH /api/v1/driver/parcels/{bookingId}/verify-pickup`  
**Header:** `Authorization: Bearer <DRIVER_TOKEN>`

**Request Body:**
```json
{
  "otp": "5764"
}
```

**Response (`200 OK`):**
```json
{
  "success": true,
  "message": "Parcel picked up and confirmed into transit.",
  "data": {
    "id": 15,
    "bookingId": "ETP-6482",
    "consignmentId": "ETP-6482",
    "isParcel": true,
    "status": "in_transit",
    "pickedUpAt": "2026-12-05T12:42:00+00:00"
  }
}
```

---

### 2.7 Cash Collection Confirmation (Ride or Parcel)
`POST /api/v1/driver/trips/{bookingId}/collect-cash`  
**Header:** `Authorization: Bearer <DRIVER_TOKEN>`

**Request Body:**
```json
{
  "cashCollected": 65,
  "isFullAmountReceived": true
}
```

**Response (`200 OK`):**
```json
{
  "success": true,
  "message": "Cash payment verified and parcel settled successfully.",
  "data": {
    "id": 15,
    "bookingId": "ETP-6482",
    "rideCode": "ETP-6482",
    "isParcel": true,
    "cashCollected": 65,
    "isPaid": true
  }
}
```

---

### 2.8 Parcel Delivery Verification (Delivery OTP)
`POST|PATCH /api/v1/driver/parcels/{bookingId}/verify-delivery`  
**Header:** `Authorization: Bearer <DRIVER_TOKEN>`

**Request Body:**
```json
{
  "otp": "2349"
}
```

**Response (`200 OK`):**
```json
{
  "success": true,
  "message": "Parcel delivered successfully to recipient.",
  "data": {
    "id": 15,
    "bookingId": "ETP-6482",
    "consignmentId": "ETP-6482",
    "isParcel": true,
    "status": "delivered",
    "deliveredAt": "2026-12-05T12:44:00+00:00",
    "settled": true
  }
}
```

---

### 2.9 Driver Status Update (Rides & Parcels)
`PATCH /api/v1/driver/trips/{bookingId}/status`  
**Header:** `Authorization: Bearer <DRIVER_TOKEN>`

**Request Body:**
```json
{
  "status": "completed"
}
```
*Accepted values:* `Arrived`, `In Progress`, `In Transit`, `Picked Up`, `Reached Destination`, `completed`, `delivered`, `in_progress`, `in_transit`.

**Parcel Response (`200 OK`):**
```json
{
  "success": true,
  "message": "Parcel status successfully updated to 'delivered'.",
  "data": {
    "id": 15,
    "bookingId": "ETP-6482",
    "rideCode": "ETP-6482",
    "isParcel": true,
    "status": "delivered"
  }
}
```

---

### 2.10 Upload Proof of Delivery (POD) Photo
`POST /api/v1/driver/parcels/{bookingId}/upload-pod`  
**Header:** `Authorization: Bearer <DRIVER_TOKEN>`  
**Body:** `multipart/form-data` (`pod_photo` file OR `pod_photo_url` string)

---

### 2.11 Update Driver Profile & Avatar Photo
`POST|PUT /api/v1/driver/profile`  
**Header:** `Authorization: Bearer <DRIVER_TOKEN>`  
**Body:** `multipart/form-data` (`name`, `email`, `emergencyContact`, `avatar` / `profileImage`)

**Response (`200 OK`):**
```json
{
  "success": true,
  "message": "Profile updated successfully.",
  "data": {
    "name": "Meron Assefa",
    "email": "meron@etioprapido.com",
    "emergencyContact": "+251911000000",
    "avatar": "https://etiopraftar.acttconnect.com/storage/documents/avatars/example.jpg"
  }
}
```

---

## Part 3: FCM Push Payloads Sent to Driver App

### Ride Incoming Offer (`event: "ride_incoming"`)
```json
{
  "event": "ride_incoming",
  "type": "ride_incoming",
  "bookingId": "ETR-INST-4812",
  "tripId": "ETR-INST-4812",
  "service_type": "bike_taxi",
  "pickup_address": "MP Nagar Zone-1, Bhopal",
  "dropoff_address": "Arera Colony (E-7), Bhopal",
  "total_fare": "51.50",
  "payment_method": "CASH"
}
```

### Parcel Incoming Offer (`event: "parcel_incoming"`)
```json
{
  "event": "parcel_incoming",
  "type": "parcel",
  "isParcel": "true",
  "bookingId": "ETP-6482",
  "pickupAddress": "Bhanpur, Bhopal",
  "dropoffAddress": "MP Nagar Zone 1, Bhopal",
  "totalFare": "65.00",
  "pickupOtp": "5764",
  "deliveryOtp": "2349"
}
```
