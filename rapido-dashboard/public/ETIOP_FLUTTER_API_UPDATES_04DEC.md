# Etiop Mobile APIs Update — Flutter User & Driver App Fixes (04 Dec 2026)

**Date:** `04 December 2026`  
**Base URL (Production):** `https://etiopraftar.acttconnect.com/api/v1`  
**Base URL (Localhost):** `http://localhost:8000/api/v1`  
**Status:** 100% Verified (PHPUnit: **262 / 262 Passed**, 1,654 Assertions)

---

## Summary of Fixes
1. **Added Missing Endpoints (404 Fixed):**
   - `GET /api/v1/user/nearby-drivers` (User App Map)
   - `POST /api/v1/driver/location` (Driver Live GPS Location — supports both `lat`/`lng` & `latitude`/`longitude`)
2. **Fixed `No query results for model [App\Models\Ride]` Across All Driver Trip Endpoints:**
   - All `/driver/trips/{tripId}/*` endpoints (`show`, `accept`, `reject`, `status`, `collect-cash`, `rate-rider`, `cancel`, `invoice`) now match by **numeric `id`, `ride_code` (`ETR-xxxx`), optional `booking_id`, AND parcel `consignment_code` (`ETP-xxxx`)**.
   - Responses now return **both numeric `id` and string `bookingId`** (plus `isParcel`).
3. **Parcel Booking Dispatch to Drivers (`isParcel: true`):**
   - `POST /api/v1/parcels/book-order` triggers FCM push strictly to matching online drivers (`2_wheeler` → Bike/Scooter drivers, `3_wheeler_cargo` → Auto/3-wheeler drivers).
   - `GET /api/v1/driver/trips/active` and `GET /api/v1/driver/trips/my-deliveries?tab=active` now include pending/assigned parcel orders with `isParcel: true`.
   - Driver `accept`, `status`, `verify-pickup`, and `verify-delivery` endpoints all support `ETP-xxxx` and numeric `id`.

---

## 1. Missing Endpoints (User Map & Driver Location)

### 1.1 Get Nearby Online Drivers (User App)
- **Method:** `GET`
- **Endpoint:** `/api/v1/user/nearby-drivers`
- **Auth:** `Bearer <USER_JWT_TOKEN>`
- **Query Params (Optional):** `lat`, `lng`, `vehicleType`, `radiusKm`

#### Example Request:
`GET /api/v1/user/nearby-drivers?lat=23.2332&lng=77.4343`

#### Verified Response (`200 OK`):
```json
{
  "success": true,
  "statusCode": 200,
  "message": "Nearby drivers retrieved successfully",
  "data": {
    "drivers": [
      {
        "id": 4,
        "name": "Meron Assefa",
        "vehicleType": "Bike",
        "vehicleModel": "Yamaha YBR 125",
        "vehiclePlate": "ET-AA-2-33120",
        "rating": 4.6,
        "lat": 23.2332,
        "lng": 77.4343,
        "latitude": 23.2332,
        "longitude": 77.4343,
        "bearing": 0,
        "heading": 0,
        "distanceKm": 0,
        "etaMinutes": 2
      }
    ],
    "nearbyDrivers": [
      {
        "id": 4,
        "name": "Meron Assefa",
        "vehicleType": "Bike",
        "vehicleModel": "Yamaha YBR 125",
        "vehiclePlate": "ET-AA-2-33120",
        "rating": 4.6,
        "lat": 23.2332,
        "lng": 77.4343,
        "latitude": 23.2332,
        "longitude": 77.4343,
        "bearing": 0,
        "heading": 0,
        "distanceKm": 0,
        "etaMinutes": 2
      }
    ],
    "count": 1
  },
  "metadata": {
    "serverEpochMs": 1796363422351
  }
}
```

---

### 1.2 Update Driver Live Location
- **Method:** `POST`
- **Endpoint:** `/api/v1/driver/location` *(alias of `/api/v1/driver/duty/telemetry`)*
- **Auth:** `Bearer <DRIVER_JWT_TOKEN>`

#### Request Body (JSON):
*(Supports both `lat`/`lng`/`heading` and `latitude`/`longitude`/`bearing`)*
```json
{
  "lat": 23.235,
  "lng": 77.436,
  "heading": 90
}
```

#### Verified Response (`200 OK`):
```json
{
  "success": true,
  "message": "Telemetry acknowledged.",
  "timestamp": "2026-12-04T05:50:22+00:00",
  "data": {
    "latitude": 23.235,
    "longitude": 77.436,
    "lat": 23.235,
    "lng": 77.436,
    "bearing": 90,
    "acknowledged": true
  }
}
```

---

## 2. Driver Trip Endpoints Supporting `bookingId` (`ETR-xxxx` / `ETP-xxxx`) & Numeric `id`

### 2.1 Get Trip Details
- **Method:** `GET`
- **Endpoint:** `/api/v1/driver/trips/{tripId}` (e.g. `ETR-1954` or `19`)
- **Auth:** `Bearer <DRIVER_JWT_TOKEN>`

#### Verified Response (`200 OK`):
```json
{
  "success": true,
  "data": {
    "id": 19,
    "bookingId": "ETR-1954",
    "rideCode": "ETR-1954",
    "isParcel": false,
    "status": "accepted",
    "pickupAddress": "MP Nagar Zone-1, Bhopal",
    "dropoffAddress": "Arera Colony E-7, Bhopal",
    "distanceKm": 3.2,
    "fareAmount": 75,
    "totalFare": 75,
    "vehicleType": "Bike",
    "paymentMethod": "Cash",
    "paymentStatus": "pending",
    "createdAt": "2026-12-04T05:50:22+00:00",
    "customer": {
      "name": "Abebe Bikila",
      "phone": "+251 91 234 5678"
    }
  }
}
```

---

### 2.2 Update Trip / Parcel Status
- **Method:** `PATCH`
- **Endpoint:** `/api/v1/driver/trips/{tripId}/status`
- **Auth:** `Bearer <DRIVER_JWT_TOKEN>`

#### Request Body (JSON):
```json
{
  "status": "In Progress"
}
```

#### Verified Response (`200 OK`):
```json
{
  "success": true,
  "message": "Trip status successfully updated to 'In Progress'.",
  "data": {
    "id": 19,
    "bookingId": "ETR-1954",
    "rideCode": "ETR-1954",
    "isParcel": false,
    "status": "In Progress"
  }
}
```

---

### 2.3 Collect Cash Payment
- **Method:** `POST`
- **Endpoint:** `/api/v1/driver/trips/{tripId}/collect-cash`
- **Auth:** `Bearer <DRIVER_JWT_TOKEN>`

#### Request Body (JSON):
```json
{
  "cashCollected": 75.0,
  "isFullAmountReceived": true
}
```

#### Verified Response (`200 OK`):
```json
{
  "success": true,
  "message": "Cash payment verified and settled successfully.",
  "data": {
    "id": 19,
    "bookingId": "ETR-1954",
    "rideCode": "ETR-1954",
    "isParcel": false,
    "cashCollected": 75,
    "isPaid": true
  }
}
```

---

### 2.4 Rate Rider
- **Method:** `POST`
- **Endpoint:** `/api/v1/driver/trips/{tripId}/rate-rider`
- **Auth:** `Bearer <DRIVER_JWT_TOKEN>`

#### Request Body (JSON):
```json
{
  "rating": 5
}
```

#### Verified Response (`200 OK`):
```json
{
  "success": true,
  "message": "Rider rated successfully. Returning to Radar.",
  "data": {
    "id": 19,
    "bookingId": "ETR-1954",
    "rating": 5
  }
}
```

---

### 2.5 Get Trip Invoice
- **Method:** `GET`
- **Endpoint:** `/api/v1/driver/trips/{tripId}/invoice`
- **Auth:** `Bearer <DRIVER_JWT_TOKEN>`

#### Verified Response (`200 OK`):
```json
{
  "success": true,
  "data": {
    "id": 19,
    "bookingId": "ETR-1954",
    "rideCode": "ETR-1954",
    "isParcel": false,
    "totalFare": 75,
    "currency": "ETB",
    "itemized": {
      "baseFare": 40,
      "distanceCharge": 52.5,
      "taxesAndFees": 3.75,
      "platformCommission": 11.25
    },
    "captainEarnings": 63.75,
    "paymentMethod": "Cash",
    "paymentStatus": "paid"
  }
}
```

---

## 3. Parcel Booking → Driver Dispatch & Delivery Lifecycle

### 3.1 Book Parcel Order (User App) + Driver FCM Push Payload
- **Method:** `POST`
- **Endpoint:** `/api/v1/parcels/book-order`
- **Auth:** `Bearer <USER_JWT_TOKEN>`

#### Request Body (JSON):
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
  "vehicleType": "2_wheeler",
  "orderType": "parcel",
  "isParcel": true,
  "serviceType": "parcel",
  "paymentMethod": "Cash",
  "totalFare": 55.0
}
```

#### Verified Response (`201 Created`):
```json
{
  "success": true,
  "statusCode": 201,
  "message": "Parcel order created successfully",
  "data": {
    "id": 10,
    "bookingId": "ETP-3091",
    "status": "Booking Confirmed",
    "isParcel": true,
    "totalFare": 55,
    "price": 55,
    "startOtp": "4713",
    "pickupOtp": "4713",
    "deliveryOtp": "2405",
    "vehicleType": "2_wheeler",
    "paymentMethod": "Cash",
    "createdAt": 1796363422000
  },
  "metadata": {
    "serverEpochMs": 1796363422575
  }
}
```

#### FCM Push Data Sent Automatically to Matching Online Drivers (`2_wheeler` → Bike/Scooter, `3_wheeler_cargo` → Auto):
```json
{
  "message": {
    "token": "<DRIVER_FCM_TOKEN>",
    "android": {
      "priority": "HIGH",
      "ttl": "25s",
      "notification": {
        "channel_id": "etiop_dispatch_channel",
        "title": "📦 NEW PARCEL DELIVERY (₹55.00 CASH)",
        "body": "📍 Pickup: MP Nagar Zone-1, Bhopal\n🏁 Drop: Arera Colony E-7, Bhopal",
        "sound": "default",
        "click_action": "FLUTTER_NOTIFICATION_CLICK"
      }
    },
    "data": {
      "event": "parcel_incoming",
      "type": "parcel",
      "orderType": "parcel",
      "serviceType": "parcel",
      "isParcel": "true",
      "bookingId": "ETP-3091",
      "tripId": "ETP-3091",
      "id": "10",
      "vehicleType": "2_wheeler",
      "pickupAddress": "MP Nagar Zone-1, Bhopal",
      "dropoffAddress": "Arera Colony E-7, Bhopal",
      "totalFare": "55.00",
      "pickupOtp": "4713",
      "deliveryOtp": "2405"
    }
  }
}
```

---

### 3.2 Get Driver Active Trip / Parcel
- **Method:** `GET`
- **Endpoint:** `/api/v1/driver/trips/active`
- **Auth:** `Bearer <DRIVER_JWT_TOKEN>`

#### Verified Response (`200 OK` when Parcel Active/Pending):
```json
{
  "success": true,
  "message": "Active parcel delivery retrieved successfully.",
  "hasActiveTrip": true,
  "isParcel": true,
  "data": {
    "id": 10,
    "bookingId": "ETP-3091",
    "consignmentId": "ETP-3091",
    "rideCode": "ETP-3091",
    "isParcel": true,
    "orderType": "parcel",
    "serviceType": "parcel",
    "status": "Booking Confirmed",
    "pickupAddress": "MP Nagar Zone-1, Bhopal",
    "dropoffAddress": "Arera Colony E-7, Bhopal",
    "pickupLat": 23.2332,
    "pickupLng": 77.4343,
    "dropLat": 23.2156,
    "dropLng": 77.4412,
    "fareAmount": 55,
    "totalFare": 55,
    "vehicleType": "2_wheeler",
    "packageCategory": "doc",
    "weightLabel": "2 kg",
    "pickupOtp": "4713",
    "deliveryOtp": "2405",
    "paymentMethod": "Cash",
    "paymentStatus": "pending",
    "sender": { "name": "Pooja Verma", "phone": "9876543210" },
    "receiver": { "name": "Rahul Saxena", "phone": "9123456789" },
    "customer": { "name": "Rahul Saxena", "phone": "9123456789" }
  }
}
```

---

### 3.3 Get Driver Active Deliveries (Rides + Parcels)
- **Method:** `GET`
- **Endpoint:** `/api/v1/driver/trips/my-deliveries?tab=active`
- **Auth:** `Bearer <DRIVER_JWT_TOKEN>`

#### Verified Response (`200 OK`):
```json
{
  "success": true,
  "tab": "active",
  "data": [
    {
      "id": 10,
      "bookingId": "ETP-3091",
      "consignmentId": "ETP-3091",
      "rideCode": "ETP-3091",
      "isParcel": true,
      "orderType": "parcel",
      "serviceType": "parcel",
      "status": "Booking Confirmed",
      "pickupAddress": "MP Nagar Zone-1, Bhopal",
      "dropoffAddress": "Arera Colony E-7, Bhopal",
      "fareAmount": 55,
      "totalFare": 55,
      "vehicleType": "2_wheeler",
      "pickupOtp": "4713",
      "deliveryOtp": "2405",
      "paymentMethod": "Cash",
      "sender": { "name": "Pooja Verma", "phone": "9876543210" },
      "receiver": { "name": "Rahul Saxena", "phone": "9123456789" }
    }
  ],
  "meta": {
    "currentPage": 1,
    "total": 1
  }
}
```

---

### 3.4 Driver Accept Parcel Order
- **Method:** `POST`
- **Endpoint:** `/api/v1/driver/trips/{bookingId}/accept` *(works with `ETP-3091` or numeric `10`)*
- **Auth:** `Bearer <DRIVER_JWT_TOKEN>`

#### Verified Response (`200 OK`):
```json
{
  "success": true,
  "message": "Parcel delivery accepted successfully. Proceed to pickup location.",
  "data": {
    "id": 10,
    "bookingId": "ETP-3091",
    "consignmentId": "ETP-3091",
    "rideCode": "ETP-3091",
    "isParcel": true,
    "orderType": "parcel",
    "serviceType": "parcel",
    "status": "accepted",
    "pickupAddress": "MP Nagar Zone-1, Bhopal",
    "dropoffAddress": "Arera Colony E-7, Bhopal",
    "fareAmount": 55,
    "totalFare": 55,
    "pickupOtp": "4713",
    "deliveryOtp": "2405"
  }
}
```

---

### 3.5 Verify Parcel Pickup OTP & Delivery OTP
- **Pickup Endpoint:** `POST|PATCH /api/v1/driver/parcels/{bookingId}/verify-pickup` *(supports `ETP-xxxx` or numeric `id`)*
- **Request:** `{ "otp": "4713" }`

#### Verified Pickup Response (`200 OK`):
```json
{
  "success": true,
  "message": "Parcel picked up and confirmed into transit.",
  "data": {
    "id": 10,
    "bookingId": "ETP-3091",
    "consignmentId": "ETP-3091",
    "isParcel": true,
    "status": "in_transit",
    "pickedUpAt": "2026-12-04T05:50:22+00:00"
  }
}
```

- **Delivery Endpoint:** `POST|PATCH /api/v1/driver/parcels/{bookingId}/verify-delivery` *(supports `ETP-xxxx` or numeric `id`)*
- **Request:** `{ "otp": "2405" }`

#### Verified Delivery Response (`200 OK`):
```json
{
  "success": true,
  "message": "Parcel delivered successfully to recipient.",
  "data": {
    "id": 10,
    "bookingId": "ETP-3091",
    "consignmentId": "ETP-3091",
    "isParcel": true,
    "status": "delivered",
    "deliveredAt": "2026-12-04T05:50:22+00:00",
    "settled": true
  }
}
```
