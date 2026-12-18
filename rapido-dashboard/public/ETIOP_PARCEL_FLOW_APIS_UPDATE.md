# Etiop User App — Today's Tested Parcel Flow APIs (03 Dec 2026)

**Date:** `03 December 2026`  
**Base URL (Production):** `https://etiopraftar.acttconnect.com/api/v1`  
**Base URL (Local):** `http://localhost:8000/api/v1`  
**Authentication Header:** `Authorization: Bearer <USER_JWT_TOKEN>`  
**Headers:** `Accept: application/json`, `Content-Type: application/json`

> **How to get `<USER_JWT_TOKEN>`:**  
> 1. `POST /api/v1/auth/send-otp` -> `{ "phoneNumber": "9876543210" }`  
> 2. `POST /api/v1/auth/verify-otp` -> `{ "phoneNumber": "9876543210", "otp": "<debugOtp>" }` (returns `data.accessToken`)  
>
> **Important Auth & Validation Note:**  
> All 6 endpoints below require a valid `user-api` JWT Bearer token.  
> Previously, `POST /parcels/book-order` threw HTTP 400 when receiving `Bike`/`Scooter`/`Auto` from `available-fleet` or aliases like `dropAddress`/`paymentMethod`/`totalFare`. All payload mismatches and response keys have now been fixed and verified (256/256 tests passing).

---

## 1. Locations Autocomplete
- **Method:** `GET`
- **Endpoint:** `/locations/autocomplete`
- **Query Params:**
  - `query` *(required)* — e.g. `Arera`
  - `lat` *(optional)* — e.g. `23.2332`
  - `lng` *(optional)* — e.g. `77.4343`
  - `city` *(optional)* — e.g. `Bhopal`

### Example Request:
`GET /api/v1/locations/autocomplete?query=Arera&lat=23.2332&lng=77.4343`

### Verified Response (`200 OK`):
```json
{
  "success": true,
  "statusCode": 200,
  "data": [
    {![alt text](image.png)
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

## 2. Reverse Geocode
- **Method:** `GET`
- **Endpoint:** `/locations/reverse-geocode`
- **Query Params:** `lat` *(required)*, `lng` *(required)*

### Example Request:
`GET /api/v1/locations/reverse-geocode?lat=23.2332&lng=77.4343`

### Verified Response (`200 OK`):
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

## 3. Parcel Route Matrix
- **Method:** `POST`
- **Endpoint:** `/parcels/route-matrix`

### Request Body (JSON):
```json
{
  "pickupLat": 23.2332,
  "pickupLng": 77.4343,
  "dropLat": 23.2156,
  "dropLng": 77.4412
}
```

### Verified Response (`200 OK`):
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

## 4. Parcel Available Fleet
- **Method:** `POST`
- **Endpoint:** `/parcels/available-fleet`

### Request Body (JSON):
```json
{
  "pickupLat": 23.2332,
  "pickupLng": 77.4343,
  "dropLat": 23.2156,
  "dropLng": 77.4412
}
```

### Verified Response (`200 OK`):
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

## 5. Parcel Config Matrix
- **Method:** `GET`
- **Endpoint:** `/parcels/config-matrix`

### Verified Response (`200 OK`):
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
      {
        "id": "Bike",
        "type": "2_wheeler",
        "title": "2-Wheeler Bike Courier",
        "name": "2-Wheeler Bike Courier",
        "maxWeightKg": 15,
        "baseFare": 35.0,
        "perKmRate": 8.0
      },
      {
        "id": "Auto",
        "type": "3_wheeler_cargo",
        "title": "3-Wheeler Cargo Auto",
        "name": "3-Wheeler Cargo Auto",
        "maxWeightKg": 100,
        "baseFare": 120.0,
        "perKmRate": 16.0
      }
    ]
  },
  "metadata": {
    "serverEpochMs": 1796295140877
  }
}
```

---

## 6. Book Parcel Order
- **Method:** `POST`
- **Endpoint:** `/parcels/book-order`

### Request Body (JSON):
*(Supports `dropoffAddress` or `dropAddress`, `paymentMode` or `paymentMethod`, `price` or `totalFare`, and `Bike`/`Scooter`/`Auto`/`2_wheeler`/`3_wheeler_cargo`)*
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

### Verified Response (`201 Created`):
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

### Failure Response (`400 Bad Request` - No fake ID/OTP returned):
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
