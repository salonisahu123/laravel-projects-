# Etiop Mobile APIs Master Specification & Contract
**Date:** 25 November 2026  
**Base URL (Localhost):** `http://localhost:8000/api/v1`  
**Base URL (Production):** `https://etiopraftar.acttconnect.com/api/v1`  
**Status:** 100% Tested & Verified (PHPUnit: 251 Tests Passed, 0 Failures)  

---

## [API 1] Update Device Push Token (FCM Token Sync)
- **Method:** `POST`
- **Endpoint:** `/api/v1/users/fcm-token`
- **Auth:** `Bearer <USER_TOKEN>`
- **Description:** User mobile app khulte hi ya token refresh hone par FCM token backend ke sath sync karta hai taaki push notifications smoothly receive ho sakein.

### Request Body (JSON):
```json
{
    "fcmToken": "c2x_abcd1234efgh5678ijkl9012mnop_fcm_token_example",
    "deviceType": "android",
    "deviceModel": "Samsung Galaxy S22",
    "appVersion": "2.4.0"
}
```

### Response (200 OK):
```json
{
    "success": true,
    "statusCode": 200,
    "message": "FCM device token synced successfully",
    "data": {
        "fcmToken": "c2x_abcd1234efgh5678ijkl9012mnop_fcm_token_example",
        "deviceType": "android",
        "deviceModel": "Samsung Galaxy S22",
        "appVersion": "2.4.0"
    }
}
```

---

## [API 2] Get Unread Notifications Count
- **Method:** `GET`
- **Endpoint:** `/api/v1/notifications/unread-count`
- **Auth:** `Bearer <USER_TOKEN>`
- **Description:** App bar ya notification bell icon ke upar unread notification badge count (e.g. 0, 1, 5) display karne ke liye.

### Response (200 OK):
```json
{
    "success": true,
    "statusCode": 200,
    "message": "Unread notifications count fetched successfully",
    "data": {
        "unreadCount": 0
    }
}
```

---

## [API 3] Mark All Notifications As Read
- **Method:** `PATCH`
- **Endpoint:** `/api/v1/notifications/read-all`
- **Auth:** `Bearer <USER_TOKEN>`
- **Description:** Ek click mein user ke inbox ke saare unread notifications ko read (isRead: true) mark karta hai.

### Response (200 OK):
```json
{
    "success": true,
    "statusCode": 200,
    "message": "All notifications marked as read"
}
```

---

## [API 4] Delete Single Notification
- **Method:** `DELETE`
- **Endpoint:** `/api/v1/notifications/{id}`
- **Auth:** `Bearer <USER_TOKEN>`
- **Description:** Notification screen se kisi ek specific notification ko ID (e.g. notif_01 ya numeric id) ke through permanently remove karta hai.

### Response (200 OK):
```json
{
    "success": true,
    "statusCode": 200,
    "message": "Notification deleted successfully"
}
```

---

## [API 5] Clear All Notifications (Empty Inbox)
- **Method:** `DELETE`
- **Endpoint:** `/api/v1/notifications`
- **Auth:** `Bearer <USER_TOKEN>`
- **Description:** User ka pura notification inbox ek sath khali (empty) karta hai.

### Response (200 OK):
```json
{
    "success": true,
    "statusCode": 200,
    "message": "All notifications cleared successfully"
}
```

---

## [API 6] Ride Cancellation Reasons List
- **Method:** `GET`
- **Endpoint:** `/api/v1/rides/cancellation-reasons`
- **Auth:** `Bearer <USER_TOKEN>`
- **Description:** Ride cancel popup bottom sheet mein dikhane ke liye database/backend se dynamic cancellation reasons fetch karta hai.

### Response (200 OK):
```json
{
    "success": true,
    "statusCode": 200,
    "data": [
        {
            "id": "driver_delayed",
            "title": "Captain is not moving or delayed"
        },
        {
            "id": "driver_demanded_cash",
            "title": "Captain asked extra offline cash"
        },
        {
            "id": "wrong_address",
            "title": "Booked wrong pickup or drop location"
        },
        {
            "id": "driver_asked_cancel",
            "title": "Captain requested to cancel ride"
        },
        {
            "id": "change_of_plans",
            "title": "Change of plans / Emergency"
        },
        {
            "id": "other",
            "title": "Other reason"
        }
    ]
}
```

---

## [API 7] Cancel Active Ride (Post Captain Assignment / Arrival)
- **Method:** `POST`
- **Endpoint:** `/api/v1/rides/{bookingId}/cancel`
- **Auth:** `Bearer <USER_TOKEN>`
- **Description:** Captain assign hone ya location par pahunchne ke baad ride cancel karta hai. Penalty (cancellation fee) waiving calculation return karta hai.

### Request Body (JSON):
```json
{
    "reasonId": "driver_delayed",
    "reason": "Captain is not moving towards pickup"
}
```

### Response (200 OK):
```json
{
    "success": true,
    "statusCode": 200,
    "message": "Ride cancelled successfully",
    "data": {
        "cancellationFee": 0,
        "feeWaived": true
    }
}
```

---

## [API 8] Tip Captain Post-Trip (From History / Invoice)
- **Method:** `POST`
- **Endpoint:** `/api/v1/rides/{bookingId}/tip`
- **Auth:** `Bearer <USER_TOKEN>`
- **Description:** Ride complete hone ke baad order history (invoice) screen se captain ko alag se tip bhejna aur user wallet se balance deduct karna.

### Request Body (JSON):
```json
{
    "tipAmount": 30,
    "paymentMethod": "wallet"
}
```

### Response (200 OK):
```json
{
    "success": true,
    "statusCode": 200,
    "message": "Tip of ₹30 sent successfully to your captain."
}
```

---

## [API 9A] Emergency Contacts - Get List
- **Method:** `GET`
- **Endpoint:** `/api/v1/users/emergency-contacts`
- **Auth:** `Bearer <USER_TOKEN>`
- **Description:** SOS alert aur safety feature ke liye user ke saved emergency family contacts fetch karta hai.

### Response (200 OK):
```json
{
    "success": true,
    "statusCode": 200,
    "data": [
        {
            "id": 1,
            "name": "Rohan Sharma",
            "phone": "+919876500000",
            "relationship": "Brother",
            "isSosPrimary": true
        }
    ]
}
```

---

## [API 9B] Emergency Contacts - Add New Contact
- **Method:** `POST`
- **Endpoint:** `/api/v1/users/emergency-contacts`
- **Auth:** `Bearer <USER_TOKEN>`
- **Description:** SOS trigger par live tracking SMS/Alert bhejne ke liye naya family emergency contact add karta hai.

### Request Body (JSON):
```json
{
    "name": "Rohan Sharma",
    "phone": "+919876500000",
    "relationship": "Brother"
}
```

### Response (200 OK / 201 Created):
```json
{
    "success": true,
    "statusCode": 200,
    "message": "Emergency contact added successfully",
    "data": {
        "id": 1,
        "name": "Rohan Sharma",
        "phone": "+919876500000",
        "relationship": "Brother"
    }
}
```

---

## [API 9C] Emergency Contacts - Delete Contact
- **Method:** `DELETE`
- **Endpoint:** `/api/v1/users/emergency-contacts/{id}`
- **Auth:** `Bearer <USER_TOKEN>`
- **Description:** Emergency contacts list se kisi contact ko remove karta hai.

### Response (200 OK):
```json
{
    "success": true,
    "statusCode": 200,
    "message": "Emergency contact deleted successfully"
}
```

---

## [API 10A] Dynamic Available Fleet - Rides Radar
- **Method:** `POST`
- **Endpoint:** `/api/v1/rides/available-fleet`
- **Auth:** `Bearer <USER_TOKEN>`
- **Description:** Pickup coordinates ke aadhar par sirf wahi gadiyan (Bike, Auto, Cab) return karta hai jo actively online hain, sath hi unka ETA aur radar coordinates return karta hai.

### Request Body (JSON):
```json
{
    "pickupLat": 23.2599,
    "pickupLng": 77.4126,
    "dropLat": 23.2332,
    "dropLng": 77.4343
}
```

### Response (200 OK):
```json
{
    "success": true,
    "data": {
        "fleet": [
            {
                "serviceType": "bike",
                "title": "Bike Taxi",
                "available": true,
                "etaMinutes": 3,
                "estimatedFare": 35,
                "nearbyCaptains": [
                    {
                        "lat": 23.2612,
                        "lng": 77.4135,
                        "bearing": 45
                    },
                    {
                        "lat": 23.2585,
                        "lng": 77.411,
                        "bearing": 120
                    }
                ]
            },
            {
                "serviceType": "auto",
                "title": "Auto Rickshaw",
                "available": true,
                "etaMinutes": 5,
                "estimatedFare": 60,
                "nearbyCaptains": [
                    {
                        "lat": 23.262,
                        "lng": 77.414,
                        "bearing": 90
                    }
                ]
            },
            {
                "serviceType": "cab",
                "title": "Cab Comfort AC",
                "available": true,
                "etaMinutes": 6,
                "estimatedFare": 110,
                "nearbyCaptains": [
                    {
                        "lat": 23.257,
                        "lng": 77.41,
                        "bearing": 180
                    }
                ]
            }
        ]
    }
}
```

---

## [API 10B] Dynamic Available Fleet - Parcels Radar
- **Method:** `POST`
- **Endpoint:** `/api/v1/parcels/available-fleet`
- **Auth:** `Bearer <USER_TOKEN>`
- **Description:** Doorstep parcel pickup ke liye nearest online 2-wheeler aur 3-wheeler cargo couriers ki live availability aur ETA return karta hai.

### Request Body (JSON):
```json
{
    "pickupLat": 23.2599,
    "pickupLng": 77.4126,
    "dropLat": 23.2332,
    "dropLng": 77.4343
}
```

### Response (200 OK):
```json
{
    "success": true,
    "data": {
        "fleet": [
            {
                "vehicleType": "2_wheeler",
                "title": "2-Wheeler Bike Courier",
                "available": true,
                "etaMinutes": 4,
                "nearbyCouriers": [
                    {
                        "lat": 23.2605,
                        "lng": 77.413,
                        "bearing": 30
                    }
                ]
            }
        ]
    }
}
```

---

## [API 11] App Remote Config & Force Update Check
- **Method:** `GET`
- **Endpoint:** `/api/v1/app/config`
- **Auth:** `Public (No Auth Required)`
- **Description:** App launch hote hi version compatibility, PlayStore force update requirement, maintenance mode flag aur customer support WhatsApp number check karne ke liye.

### Response (200 OK):
```json
{
    "success": true,
    "data": {
        "minAppVersion": "2.0.0",
        "latestAppVersion": "2.4.0",
        "forceUpdate": false,
        "maintenanceMode": false,
        "whatsappSupport": "+919876543210"
    }
}
```

---

## [API 12] Instant Ride Booking (Radar Dispatch)
- **Method:** `POST`
- **Endpoint:** `/api/v1/rides/book-instant`
- **Auth:** `Bearer <USER_TOKEN>`
- **Description:** User jab "Book" button press kare toh backend Booking ID aur Start OTP generate karta hai. `driver_id` shuru me **NULL** rehta hai. Silent FCM Push broadcast sirf matching vehicle type (Bike ke liye Bike, Auto ke liye Auto) ke verified aur online captains ko hi dispatch hota hai.

### Request Body (JSON):
```json
{
    "serviceType": "bike",
    "pickupAddress": "Arera Hills, Bhopal",
    "dropAddress": "MP Nagar Zone 1, Bhopal",
    "pickupLat": 23.2332,
    "pickupLng": 77.4343,
    "dropLat": 23.2156,
    "dropLng": 77.4412,
    "totalFare": 45,
    "paymentMode": "cash"
}
```

### Response (200 OK):
```json
{
    "success": true,
    "data": {
        "bookingId": "ETR-INST-9412",
        "status": "Searching",
        "searchTimeoutSeconds": 45,
        "startOtp": "5124"
    }
}
```

---

## [API 13] Instant Parcel Booking (Order Dispatch)
- **Method:** `POST`
- **Endpoint:** `/api/v1/parcels/book-order`
- **Auth:** `Bearer <USER_TOKEN>`
- **Description:** Dual-OTP doorstep parcel booking create karta hai (pickup OTP sender ke liye aur delivery OTP receiver ke liye). Courier assign hone tak order status `Booking Confirmed` rehta hai.

### Request Body (JSON):
```json
{
    "pickupAddress": "Arera Hills, Bhopal",
    "dropoffAddress": "MP Nagar Zone 1, Bhopal",
    "receiverName": "Sunil Gupta",
    "receiverPhone": "+919876543210",
    "packageCategory": "Documents & Books",
    "weight": "1-3 kg",
    "vehicleType": "2_wheeler",
    "paymentMode": "Cash"
}
```

### Response (201 Created):
```json
{
    "success": true,
    "data": {
        "bookingId": "ETR-PARCEL-8421",
        "status": "Booking Confirmed",
        "startOtp": "4491",
        "pickupOtp": "4491",
        "deliveryOtp": "8821",
        "price": 55,
        "createdAt": 1764069800000
    }
}
```

---

## [API 14] Active Ride Status Polling (Search Radar & Live State)
- **Method:** `GET`
- **Endpoint:** `/api/v1/rides/{bookingId}/active`
- **Auth:** `Bearer <USER_TOKEN>`
- **Description:** Search radar screen par (har 3 seconds me) driver acceptance check karne ke liye hit ki jaati hai. 
  - **State A (Radar Searching):** Jab tak driver accept nahi karta, `status: "Searching"` aur `driver: null` return hoga.
  - **State B (Driver Assigned):** Jaise hi real captain accept karega, `status: "Driver Assigned"` aur captain ki live details return hongi.

### Response State A: While Searching on Radar (200 OK):
```json
{
    "success": true,
    "statusCode": 200,
    "message": "Searching for nearby captains",
    "data": {
        "bookingId": "ETR-INST-9412",
        "status": "Searching",
        "startOtp": "5124",
        "driver": null
    }
}
```

### Response State B: When Captain Accepts (200 OK):
```json
{
    "success": true,
    "statusCode": 200,
    "data": {
        "bookingId": "ETR-INST-9412",
        "status": "Driver Assigned",
        "startOtp": "5124",
        "driverName": "Ramesh Sharma",
        "driverPhone": "+919876543210",
        "driverPhoneMasked": "+91 98****3210",
        "driverRating": 4.88,
        "vehiclePlate": "MP 04 AZ 3657",
        "vehicleModel": "Hero Splendor Plus",
        "currentLat": 23.2355,
        "currentLng": 77.436,
        "driver": {
            "name": "Ramesh Sharma",
            "rating": 4.88,
            "vehiclePlate": "MP 04 AZ 3657",
            "vehicleModel": "Hero Splendor Plus",
            "etaMinutes": 3
        }
    }
}
```

---

## [API 15] Active Parcel Status Tracking
- **Method:** `GET`
- **Endpoint:** `/api/v1/parcels/{bookingId}/track`
- **Auth:** `Bearer <USER_TOKEN>`
- **Description:** Active parcel order ka status, assigned courier location aur verification OTPs return karta hai.

### Response (200 OK):
```json
{
    "success": true,
    "data": {
        "bookingId": "ETR-PARCEL-8421",
        "status": "In Transit",
        "pickupOtp": "4491",
        "deliveryOtp": "8821",
        "courierName": "Vikas Patel",
        "courierPhone": "+91 98765 11223",
        "courierRating": 4.85,
        "vehiclePlate": "MP 04 CB 8812",
        "currentLat": 23.224,
        "currentLng": 77.438,
        "etaMinutes": 8
    }
}
```

---

## [API 16] FCM Push Notification Payload (Driver Assigned / Arrived / Parcel)
- **Method:** `FCM HTTP v1 Event`
- **Endpoint:** `Firebase Cloud Messaging (Background / Killed State Alert)`
- **Auth:** `Handled by Backend -> User Device FCM Token`
- **Description:** Jab bhi Captain order accept kare ya pickup par arrive ho, toh backend user ke FCM Token par ye payload dispatch karta hai jisse click par live tracking map open ho jaye.

### Request Body (JSON):
```json
{
    "message": {
        "token": "USER_FCM_TOKEN_HERE",
        "notification": {
            "title": "Driver Assigned! 🚗",
            "body": "Ramesh Sharma is arriving in 5 mins. OTP: 5124"
        },
        "data": {
            "type": "ride",
            "action": "ride",
            "bookingId": "ETR-INST-9412"
        },
        "android": {
            "priority": "HIGH",
            "notification": {
                "channel_id": "etiop_updates_channel",
                "sound": "default",
                "click_action": "FLUTTER_NOTIFICATION_CLICK"
            }
        }
    }
}
```

### Response (Dispatched automatically on Driver Accept & Arrive):
```json
{
    "success": true,
    "messageId": "projects/etiop-app-production/messages/498a123f...",
    "simulated": false
}
```

---

## [API 17] Real-Time Trip Telemetry (WebSocket / SSE Stream)
- **Method:** `GET / WSS`
- **Endpoint:** `/api/v1/ws/v1/rides/{bookingId}  (or  /rides/{bookingId}/stream)`
- **Auth:** `Bearer <USER_TOKEN>`
- **Description:** Google Map ke upar car/bike ka marker bina kisi delay ya lag ke smoothly aage badhane aur rotate karne ke liye streaming telemetry event.

### Response (200 OK (text/event-stream)):
```json
{
    "event": "DRIVER_LOCATION",
    "data": {
        "bookingId": "ETR-INST-9412",
        "currentLat": 23.2355,
        "currentLng": 77.436,
        "heading": 182,
        "etaMinutes": 2,
        "status": "Arriving"
    }
}
```

---

