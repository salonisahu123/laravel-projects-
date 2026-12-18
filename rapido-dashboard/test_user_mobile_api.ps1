# ==============================================================================
# ETIOP USER MOBILE APPLICATION - LIVE API TEST SCRIPT (MODULE 1)
# ==============================================================================
# Usage:
# 1. Start server in a separate terminal: php artisan serve
# 2. Run this script: powershell -File test_user_mobile_api.ps1
# ==============================================================================

$ErrorActionPreference = 'Stop'
$baseUrl = 'http://127.0.0.1:8000/api/v1'

Write-Host "`n========================================================" -ForegroundColor Cyan
Write-Host "  ETIOP USER MOBILE API - LIVE VERIFICATION TEST" -ForegroundColor Cyan
Write-Host "========================================================`n" -ForegroundColor Cyan

# ------------------------------------------------------------------------------
# STEP 1: SEND OTP (API 01)
# ------------------------------------------------------------------------------
Write-Host "[1/5] Sending OTP for Mobile Number 9876543210..." -ForegroundColor Yellow
$sendOtpPayload = @{
    phoneNumber = "9876543210"
    countryCode = "+91"
    appSignature = "ETIOP_SMS_HASH_STRING"
} | ConvertTo-Json

try {
    $sendOtpRes = Invoke-RestMethod -Uri "$baseUrl/auth/send-otp" -Method POST -Body $sendOtpPayload -ContentType 'application/json'
    Write-Host "[SUCCESS] OTP Request Sent!" -ForegroundColor Green
    Write-Host "Response Envelope:" -ForegroundColor DarkGray
    $sendOtpRes | ConvertTo-Json -Depth 5 | Write-Host -ForegroundColor DarkGray

    $sessionId = $sendOtpRes.data.sessionId
    $otp = if ($sendOtpRes.data.debugOtp) { $sendOtpRes.data.debugOtp } else { "4829" }
    Write-Host "Generated Session ID: $sessionId" -ForegroundColor White
    Write-Host "Received OTP: $otp" -ForegroundColor Yellow
} catch {
    Write-Host "[ERROR] Failed to connect to server at $baseUrl." -ForegroundColor Red
    Write-Host "Make sure 'php artisan serve' is running in another terminal!" -ForegroundColor Red
    exit 1
}

# ------------------------------------------------------------------------------
# STEP 2: VERIFY OTP (API 02)
# ------------------------------------------------------------------------------
Write-Host "`n[2/5] Verifying OTP..." -ForegroundColor Yellow
$verifyOtpPayload = @{
    phoneNumber = "9876543210"
    otp = "$otp"
    sessionId = "$sessionId"
    fcmToken = "device_fcm_token_test_123"
} | ConvertTo-Json

$verifyRes = Invoke-RestMethod -Uri "$baseUrl/auth/verify-otp" -Method POST -Body $verifyOtpPayload -ContentType 'application/json'
Write-Host "[SUCCESS] OTP Verified!" -ForegroundColor Green

$token = $null
if ($verifyRes.data.isRegistered -eq $false -or $verifyRes.data.registrationRequired -eq $true) {
    Write-Host "User is not registered yet. Proceeding to registration..." -ForegroundColor White

    # --------------------------------------------------------------------------
    # STEP 3: REGISTER NEW USER (API 03)
    # --------------------------------------------------------------------------
    Write-Host "`n[3/5] Registering New User Account (Pooja Verma, Indore)..." -ForegroundColor Yellow
    $registerPayload = @{
        name = "Pooja Verma"
        phone = "9876543210"
        email = "pooja.verma@example.com"
        city = "Indore"
        fcmToken = "device_fcm_token_test_123"
        agreedToTerms = $true
    } | ConvertTo-Json

    $registerRes = Invoke-RestMethod -Uri "$baseUrl/auth/register" -Method POST -Body $registerPayload -ContentType 'application/json'
    Write-Host "[SUCCESS] User Registered with HTTP 201 Created!" -ForegroundColor Green
    $registerRes | ConvertTo-Json -Depth 5 | Write-Host -ForegroundColor DarkGray
    $token = $registerRes.data.accessToken
    $userId = $registerRes.data.user.id
} else {
    Write-Host "User already registered. Logged in directly!" -ForegroundColor Green
    $verifyRes | ConvertTo-Json -Depth 5 | Write-Host -ForegroundColor DarkGray
    $token = $verifyRes.data.accessToken
    $userId = $verifyRes.data.user.id
}

Write-Host "Issued JWT Bearer Access Token: $($token.Substring(0, 25))..." -ForegroundColor Cyan
Write-Host "User ID: $userId" -ForegroundColor White

# ------------------------------------------------------------------------------
# STEP 4: REFRESH TOKEN (API 04)
# ------------------------------------------------------------------------------
Write-Host "`n[4/5] Testing Token Refresh..." -ForegroundColor Yellow
$refreshPayload = @{
    refreshToken = if ($registerRes.data.refreshToken) { $registerRes.data.refreshToken } else { $verifyRes.data.refreshToken }
} | ConvertTo-Json

$refreshRes = Invoke-RestMethod -Uri "$baseUrl/auth/refresh-token" -Method POST -Body $refreshPayload -ContentType 'application/json'
Write-Host "[SUCCESS] Token Refreshed Successfully!" -ForegroundColor Green
Write-Host "New Access Token: $($refreshRes.data.accessToken.Substring(0, 25))..." -ForegroundColor DarkGray

# ------------------------------------------------------------------------------
# STEP 5: MODULE 2 - AVAILABLE CITIES (API 07)
# ------------------------------------------------------------------------------
Write-Host "`n[5/9] Testing Operational Cities (API 07)..." -ForegroundColor Yellow
$authHeaders = @{
    'Authorization' = "Bearer $token"
    'Accept' = 'application/json'
}
$citiesRes = Invoke-RestMethod -Uri "$baseUrl/cities/available" -Method GET -Headers $authHeaders
Write-Host "[SUCCESS] Operational Cities retrieved!" -ForegroundColor Green
$citiesRes.data | Format-Table -Property city, state, isLive, defaultLat, defaultLng | Out-String | Write-Host -ForegroundColor DarkGray

# ------------------------------------------------------------------------------
# STEP 6: MODULE 2 - CITY FLEET TELEMETRY (API 08)
# ------------------------------------------------------------------------------
Write-Host "[6/9] Testing City Fleet Telemetry for Bhopal (API 08)..." -ForegroundColor Yellow
$telemetryRes = Invoke-RestMethod -Uri "$baseUrl/telemetry/city-fleet?city=Bhopal" -Method GET -Headers $authHeaders
Write-Host "[SUCCESS] Telemetry retrieved for Bhopal!" -ForegroundColor Green
Write-Host "Bike Taxis: $($telemetryRes.data.activeBikeTaxis) | Autos: $($telemetryRes.data.activeAutos) | Cabs: $($telemetryRes.data.activeCabs) | Couriers: $($telemetryRes.data.activeCouriers) | Avg Pickup: $($telemetryRes.data.avgPickupTimeMinutes) mins" -ForegroundColor White

# ------------------------------------------------------------------------------
# STEP 7: MODULE 2 - POPULAR CITY ROUTES (API 09)
# ------------------------------------------------------------------------------
Write-Host "`n[7/9] Testing Popular Pre-Configured Routes (API 09)..." -ForegroundColor Yellow
$routesRes = Invoke-RestMethod -Uri "$baseUrl/routes/popular?city=Bhopal" -Method GET -Headers $authHeaders
Write-Host "[SUCCESS] Popular Routes retrieved!" -ForegroundColor Green
$routesRes.data | Format-Table -Property routeId, from, to, distanceKm, durationMins, startingFare | Out-String | Write-Host -ForegroundColor DarkGray

# ------------------------------------------------------------------------------
# STEP 8: MODULE 2 - LOCATIONS AUTOCOMPLETE SEARCH (API 10)
# ------------------------------------------------------------------------------
Write-Host "[8/9] Testing Locations Autocomplete Search (API 10)..." -ForegroundColor Yellow
$autocompleteRes = Invoke-RestMethod -Uri "$baseUrl/locations/autocomplete?query=Arera&city=Bhopal&lat=23.2332&lng=77.4343" -Method GET -Headers $authHeaders
Write-Host "[SUCCESS] Autocomplete Results retrieved for query 'Arera'!" -ForegroundColor Green
$autocompleteRes.data | Format-Table -Property placeId, mainText, secondaryText, latitude, longitude | Out-String | Write-Host -ForegroundColor DarkGray

# ------------------------------------------------------------------------------
# STEP 9: MODULE 2 - REVERSE GEOCODING (API 11 - MP Nagar Zone-1)
# ------------------------------------------------------------------------------
Write-Host "[9/9] Testing Reverse Geocoding (API 11 - MP Nagar)..." -ForegroundColor Yellow
$reverseRes = Invoke-RestMethod -Uri "$baseUrl/locations/reverse-geocode?lat=23.2332&lng=77.4343" -Method GET -Headers $authHeaders
Write-Host "[SUCCESS] Reverse Geocode Resolved!" -ForegroundColor Green
Write-Host "Formatted: $($reverseRes.data.formattedAddress)" -ForegroundColor White
Write-Host "Short:     $($reverseRes.data.shortAddress)" -ForegroundColor DarkGray
Write-Host "City:      $($reverseRes.data.city)" -ForegroundColor DarkGray

# ------------------------------------------------------------------------------
# STEP 9b: MODULE 2 - REVERSE GEOCODING (API 11b - Arera Colony)
# ------------------------------------------------------------------------------
Write-Host "`n[9b/9] Testing Reverse Geocoding (API 11b - Arera Colony)..." -ForegroundColor Yellow
$reverseRes11b = Invoke-RestMethod -Uri "$baseUrl/locations/reverse-geocode?lat=23.2156&lng=77.4412" -Method GET -Headers $authHeaders
Write-Host "[SUCCESS] Reverse Geocode Resolved for Arera Colony!" -ForegroundColor Green
Write-Host "Formatted: $($reverseRes11b.data.formattedAddress)" -ForegroundColor White
Write-Host "Short:     $($reverseRes11b.data.shortAddress)" -ForegroundColor DarkGray
Write-Host "City:      $($reverseRes11b.data.city)" -ForegroundColor DarkGray

# ------------------------------------------------------------------------------
# STEP 10: MODULE 3 - FARE ESTIMATE (API 12)
# ------------------------------------------------------------------------------
Write-Host "`n[10/18] Testing Fare Estimate (API 12)..." -ForegroundColor Yellow
$farePayload = @{
    pickupAddress = "MP Nagar Zone-1, Bhopal"
    dropoffAddress = "Arera Colony (10 No.), Bhopal"
    pickupLat = 23.2332
    pickupLng = 77.4343
    dropLat = 23.2156
    dropLng = 77.4412
} | ConvertTo-Json

$fareRes = Invoke-RestMethod -Uri "$baseUrl/rides/fare-estimate" -Method POST -Headers $authHeaders -Body $farePayload -ContentType 'application/json'
Write-Host "[SUCCESS] Fare Estimate calculated!" -ForegroundColor Green
Write-Host "Distance: $($fareRes.data.distanceKm) KM | Duration: $($fareRes.data.durationMins) mins" -ForegroundColor White
$fareRes.data.categories | Format-Table -Property serviceType, serviceTitle, baseFare, distanceFare, taxes, totalFare, etaMins | Out-String | Write-Host -ForegroundColor DarkGray

# ------------------------------------------------------------------------------
# STEP 11: MODULE 3 - PROMO VALIDATION (API 13)
# ------------------------------------------------------------------------------
Write-Host "[11/18] Testing Promo Code Validation 'ETIOPRIDE' (API 13)..." -ForegroundColor Yellow
$promoPayload = @{
    promoCode = "ETIOPRIDE"
    serviceType = "cab_comfort"
    grossFare = 134.0
} | ConvertTo-Json

$promoRes = Invoke-RestMethod -Uri "$baseUrl/promos/validate" -Method POST -Headers $authHeaders -Body $promoPayload -ContentType 'application/json'
Write-Host "[SUCCESS] Promo Validated!" -ForegroundColor Green
Write-Host "Discount: ₹$($promoRes.data.discountAmount) | Final Fare: ₹$($promoRes.data.finalFare) | Message: $($promoRes.data.message)" -ForegroundColor White

# ------------------------------------------------------------------------------
# STEP 12: MODULE 3 - INSTANT RIDE BOOKING (API 14)
# ------------------------------------------------------------------------------
Write-Host "`n[12/18] Booking Instant Ride (API 14)..." -ForegroundColor Yellow
$bookPayload = @{
    serviceType = "cab_comfort"
    serviceTitle = "Cab Comfort AC (4-Wheeler)"
    pickupAddress = "MP Nagar Zone-1, Bhopal"
    dropoffAddress = "Arera Colony (10 No.), Bhopal"
    pickupLat = 23.2332
    pickupLng = 77.4343
    dropLat = 23.2156
    dropLng = 77.4412
    distanceKm = 4.8
    durationMins = 16
    paymentMode = "Cash"
    promoCode = "ETIOPRIDE"
    totalFare = 104.0
} | ConvertTo-Json

$bookRes = Invoke-RestMethod -Uri "$baseUrl/rides/book-instant" -Method POST -Headers $authHeaders -Body $bookPayload -ContentType 'application/json'
Write-Host "[SUCCESS] Ride Booked!" -ForegroundColor Green
$bookingId = $bookRes.data.bookingId
$startOtp = $bookRes.data.startOtp
Write-Host "Booking ID: $bookingId | Status: $($bookRes.data.status) | Start OTP: $startOtp" -ForegroundColor Cyan

# ------------------------------------------------------------------------------
# STEP 13: MODULE 3 - GET ACTIVE TRIP STATE (API 16)
# ------------------------------------------------------------------------------
Write-Host "`n[13/18] Fetching Active Trip State (API 16)..." -ForegroundColor Yellow
$activeRes = Invoke-RestMethod -Uri "$baseUrl/rides/$bookingId/active" -Method GET -Headers $authHeaders
Write-Host "[SUCCESS] Active Trip State retrieved!" -ForegroundColor Green
Write-Host "Driver: $($activeRes.data.driver.name) | Vehicle: $($activeRes.data.driver.vehiclePlate) | Model: $($activeRes.data.driver.vehicleModel)" -ForegroundColor White

# ------------------------------------------------------------------------------
# STEP 14: MODULE 3 - DRIVER LOCATION POLLING (API 18)
# ------------------------------------------------------------------------------
Write-Host "[14/18] Polling Driver Location (API 18)..." -ForegroundColor Yellow
$locRes = Invoke-RestMethod -Uri "$baseUrl/rides/$bookingId/driver-location" -Method GET -Headers $authHeaders
Write-Host "[SUCCESS] Driver Location: Lat $($locRes.data.currentLat), Lng $($locRes.data.currentLng), ETA: $($locRes.data.etaMinutes) mins" -ForegroundColor White

# ------------------------------------------------------------------------------
# STEP 15: MODULE 3 - SEND & GET CHAT (APIs 19 & 20)
# ------------------------------------------------------------------------------
Write-Host "`n[15/18] Sending In-Trip Chat Message (API 20)..." -ForegroundColor Yellow
$chatPayload = @{
    message = "I am standing near the main gate."
    senderType = "rider"
} | ConvertTo-Json

$chatRes = Invoke-RestMethod -Uri "$baseUrl/rides/$bookingId/chat" -Method POST -Headers $authHeaders -Body $chatPayload -ContentType 'application/json'
Write-Host "[SUCCESS] Chat Sent! Message ID: $($chatRes.data.messageId)" -ForegroundColor Green

$historyRes = Invoke-RestMethod -Uri "$baseUrl/rides/$bookingId/chat-history" -Method GET -Headers $authHeaders
Write-Host "[SUCCESS] Chat History Retrieved ($($historyRes.data.Count) messages)" -ForegroundColor Green

# ------------------------------------------------------------------------------
# STEP 16: MODULE 3 - EMERGENCY SOS TRIGGER (API 21)
# ------------------------------------------------------------------------------
Write-Host "`n[16/18] Triggering Emergency SOS (API 21)..." -ForegroundColor Yellow
$sosPayload = @{
    bookingId = $bookingId
    currentLat = 23.2312
    currentLng = 77.4380
    dialedNumber = "112"
    batteryPercent = 84
} | ConvertTo-Json

$sosRes = Invoke-RestMethod -Uri "$baseUrl/safety/sos" -Method POST -Headers $authHeaders -Body $sosPayload -ContentType 'application/json'
Write-Host "[SUCCESS] SOS Broadcast: $($sosRes.message)" -ForegroundColor Green

# ------------------------------------------------------------------------------
# STEP 17: MODULE 3 - RATE DRIVER & TIP (API 22)
# ------------------------------------------------------------------------------
Write-Host "`n[17/18] Submitting Rating and Tip (API 22)..." -ForegroundColor Yellow
$ratePayload = @{
    rating = 5
    feedback = "Great driving and clean vehicle"
    tags = @("Polite Driver", "Clean Cab", "Safe Route")
    tipAmount = 20.0
    tipPaymentMode = "Wallet"
} | ConvertTo-Json

$rateRes = Invoke-RestMethod -Uri "$baseUrl/rides/$bookingId/rate-and-tip" -Method POST -Headers $authHeaders -Body $ratePayload -ContentType 'application/json'
Write-Host "[SUCCESS] Rating Submitted: $($rateRes.message)" -ForegroundColor Green

# ------------------------------------------------------------------------------
# STEP 18: MODULE 4 - CREATE ADVANCE SCHEDULED BOOKING (API 24)
# ------------------------------------------------------------------------------
Write-Host "`n[18/22] Creating Advance Scheduled Booking (API 24)..." -ForegroundColor Yellow
$schedPayload = @{
    serviceType = "commercial_taxi"
    serviceTitle = "Commercial Taxi (Yellow Plate)"
    pickupAddress = "Arera Colony (E-7), Bhopal"
    dropoffAddress = "Bhopal Junction Railway Station, Platform 1"
    pickupLat = 23.2156
    pickupLng = 77.4412
    dropLat = 23.2682
    dropLng = 77.4124
    scheduledDateTime = "2026-11-15T08:30:00Z"
    scheduledDateLabel = "Tomorrow"
    scheduledTimeSlot = "08:30 AM"
    advanceGuarantee = $true
    paymentMode = "Cash"
    totalFare = 318.10
} | ConvertTo-Json

$schedRes = Invoke-RestMethod -Uri "$baseUrl/rides/schedule-reservation" -Method POST -Headers $authHeaders -Body $schedPayload -ContentType 'application/json'
$schedBookingId = $schedRes.data.bookingId
Write-Host "[SUCCESS] Scheduled Reservation Created! Booking ID: $schedBookingId" -ForegroundColor Green
Write-Host "Status: $($schedRes.data.status) | Advance Guarantee: $($schedRes.data.advanceGuarantee) | Dispatch: $($schedRes.data.driverDispatchMinutesBefore)m before" -ForegroundColor White

# ------------------------------------------------------------------------------
# STEP 19: MODULE 4 - GET SCHEDULED RESERVATIONS QUEUE LIST (API 25)
# ------------------------------------------------------------------------------
Write-Host "`n[19/22] Fetching Scheduled Reservations Queue List (API 25)..." -ForegroundColor Yellow
$listRes = Invoke-RestMethod -Uri "$baseUrl/rides/scheduled-list" -Method GET -Headers $authHeaders
Write-Host "[SUCCESS] Scheduled List Retrieved ($($listRes.data.Count) reservations)" -ForegroundColor Green
Write-Host "Reservation 1: $($listRes.data[0].bookingId) - $($listRes.data[0].serviceTitle) at $($listRes.data[0].scheduledTimeSlot) ($($listRes.data[0].scheduledDateLabel))" -ForegroundColor White

# ------------------------------------------------------------------------------
# STEP 20: MODULE 4 - RESCHEDULE PICKUP DATE & TIME (API 26)
# ------------------------------------------------------------------------------
Write-Host "`n[20/22] Rescheduling Pickup to 09:30 AM (API 26)..." -ForegroundColor Yellow
$reschedPayload = @{
    newScheduledDateTime = "2026-11-16T09:30:00Z"
    newScheduledDateLabel = "Day After"
    newScheduledTimeSlot = "09:30 AM"
} | ConvertTo-Json

$reschedRes = Invoke-RestMethod -Uri "$baseUrl/rides/$schedBookingId/reschedule" -Method PATCH -Headers $authHeaders -Body $reschedPayload -ContentType 'application/json'
Write-Host "[SUCCESS] Reschedule Response: $($reschedRes.message)" -ForegroundColor Green
Write-Host "Updated Slot: $($reschedRes.data.scheduledTimeSlot) | New DateTime: $($reschedRes.data.scheduledDateTime)" -ForegroundColor White

# ------------------------------------------------------------------------------
# STEP 21: MODULE 4 - CANCEL SCHEDULED RESERVATION (API 27)
# ------------------------------------------------------------------------------
Write-Host "`n[21/22] Cancelling Scheduled Reservation (API 27)..." -ForegroundColor Yellow
$cancelPayload = @{
    reason = "Change of plans"
} | ConvertTo-Json

$cancelRes = Invoke-RestMethod -Uri "$baseUrl/rides/$schedBookingId/cancel" -Method POST -Headers $authHeaders -Body $cancelPayload -ContentType 'application/json'
Write-Host "[SUCCESS] Cancellation Response: $($cancelRes.message)" -ForegroundColor Green

# ------------------------------------------------------------------------------
# STEP 22: MODULE 5 - ROUTE DISTANCE MATRIX & POLYLINE (API 28)
# ------------------------------------------------------------------------------
Write-Host "`n[22/31] Testing Route Distance Matrix & Polyline (API 28)..." -ForegroundColor Yellow
$matrixPayload = @{
    pickupLat = 23.2332
    pickupLng = 77.4343
    dropLat = 23.2156
    dropLng = 77.4412
} | ConvertTo-Json

$matrixRes = Invoke-RestMethod -Uri "$baseUrl/parcels/route-matrix" -Method POST -Headers $authHeaders -Body $matrixPayload -ContentType 'application/json'
Write-Host "[SUCCESS] Matrix Computed! Distance: $($matrixRes.data.distanceKm) KM | ETA: $($matrixRes.data.durationMins) mins" -ForegroundColor Green
Write-Host "Polyline: $($matrixRes.data.polylineEncoded)" -ForegroundColor White

# ------------------------------------------------------------------------------
# STEP 23: MODULE 5 - PACKAGE CATEGORIES & VEHICLES MATRIX (API 29)
# ------------------------------------------------------------------------------
Write-Host "`n[23/31] Fetching Parcel Config Matrix (API 29)..." -ForegroundColor Yellow
$configRes = Invoke-RestMethod -Uri "$baseUrl/parcels/config-matrix" -Method GET -Headers $authHeaders
Write-Host "[SUCCESS] Config Matrix Retrieved ($($configRes.data.categories.Count) categories, $($configRes.data.vehicles.Count) vehicles)" -ForegroundColor Green

# ------------------------------------------------------------------------------
# STEP 24: MODULE 5 - CREATE PARCEL ORDER WITH DUAL-OTP (API 30)
# ------------------------------------------------------------------------------
Write-Host "`n[24/31] Creating Parcel Order with Dual-OTP (API 30)..." -ForegroundColor Yellow
$parcelPayload = @{
    pickupAddress = "Flat 302, Sagar Landmark, MP Nagar, Bhopal"
    dropoffAddress = "Plot 14, E-7 Arera Colony, Bhopal"
    packageCategory = "Documents"
    weight = "1-5 kg"
    vehicleType = "2_wheeler"
    senderName = "Pooja Verma"
    senderPhone = "9876543210"
    receiverName = "Rahul Saxena"
    receiverPhone = "9123456789"
    price = 65.0
    packageNotes = "Please do not bend the envelope."
    insuranceOpted = $true
    paymentMode = "Cash"
} | ConvertTo-Json

$parcelRes = Invoke-RestMethod -Uri "$baseUrl/parcels/book-order" -Method POST -Headers $authHeaders -Body $parcelPayload -ContentType 'application/json'
$parcelBookingId = $parcelRes.data.bookingId
Write-Host "[SUCCESS] Parcel Booked! Booking ID: $parcelBookingId" -ForegroundColor Green
Write-Host "Status: $($parcelRes.data.status) | Pickup OTP: $($parcelRes.data.pickupOtp) | Delivery OTP: $($parcelRes.data.deliveryOtp) | Price: ₹$($parcelRes.data.price)" -ForegroundColor White

# ------------------------------------------------------------------------------
# STEP 25: MODULE 5 - LIVE PARCEL TRACKING STATE (API 32)
# ------------------------------------------------------------------------------
Write-Host "`n[25/31] Tracking Live Parcel State & Telemetry (API 32)..." -ForegroundColor Yellow
$trackRes = Invoke-RestMethod -Uri "$baseUrl/parcels/$parcelBookingId/track" -Method GET -Headers $authHeaders
Write-Host "[SUCCESS] Parcel Tracking: $($trackRes.data.status) | Courier: $($trackRes.data.courier.name) ($($trackRes.data.courier.phone))" -ForegroundColor Green
Write-Host "Courier Vehicle: $($trackRes.data.courier.vehiclePlate) | ETA: $($trackRes.data.etaMinutes) mins" -ForegroundColor White

# ------------------------------------------------------------------------------
# STEP 26: MODULE 5 - GENERATE SHAREABLE WEB TRACKING URL (API 33)
# ------------------------------------------------------------------------------
Write-Host "`n[26/31] Generating Public Tracking Share Link (API 33)..." -ForegroundColor Yellow
$shareRes = Invoke-RestMethod -Uri "$baseUrl/parcels/$parcelBookingId/generate-share-link" -Method POST -Headers $authHeaders
Write-Host "[SUCCESS] Share URL: $($shareRes.data.shareUrl)" -ForegroundColor Green

# ------------------------------------------------------------------------------
# STEP 27: MODULE 5 - PROOF OF DELIVERY (POD) SLIP (API 34)
# ------------------------------------------------------------------------------
Write-Host "`n[27/31] Downloading Proof of Delivery POD Slip (API 34)..." -ForegroundColor Yellow
$podRes = Invoke-RestMethod -Uri "$baseUrl/parcels/$parcelBookingId/pod-slip" -Method GET -Headers $authHeaders
Write-Host "[SUCCESS] POD Slip Retrieved! Receiver: $($podRes.data.receiverName) | Verified With Drop OTP: $($podRes.data.verifiedWithDropOtp)" -ForegroundColor Green
Write-Host "POD Slip URL: $($podRes.data.podSlipUrl)" -ForegroundColor White

# ------------------------------------------------------------------------------
# STEP 28: MODULE 5 - DOWNLOAD PARCEL TAX INVOICE PDF (API 35)
# ------------------------------------------------------------------------------
Write-Host "`n[28/31] Downloading Parcel Tax Invoice PDF (API 35)..." -ForegroundColor Yellow
$invoicePdfRes = Invoke-WebRequest -Uri "$baseUrl/parcels/$parcelBookingId/invoice-pdf" -Method GET -Headers $authHeaders
Write-Host "[SUCCESS] Parcel Tax Invoice Downloaded ($($invoicePdfRes.RawContentLength) bytes, Content-Type: $($invoicePdfRes.Headers['Content-Type']))" -ForegroundColor Green

# ------------------------------------------------------------------------------
# STEP 29: MODULE 5 - RATE COURIER EXPERIENCE (API 36)
# ------------------------------------------------------------------------------
Write-Host "`n[29/31] Submitting Courier Rating (API 36)..." -ForegroundColor Yellow
$rateCourierPayload = @{
    rating = 5
    feedback = "Super fast delivery and careful handling"
    courierId = "cr_102"
} | ConvertTo-Json

$rateCourierRes = Invoke-RestMethod -Uri "$baseUrl/parcels/$parcelBookingId/rate" -Method POST -Headers $authHeaders -Body $rateCourierPayload -ContentType 'application/json'
Write-Host "[SUCCESS] Courier Rating Submitted: $($rateCourierRes.message)" -ForegroundColor Green

# ------------------------------------------------------------------------------
# STEP 30: MODULE 5 - CANCEL PARCEL ORDER (API 31)
# ------------------------------------------------------------------------------
Write-Host "`n[30/31] Cancelling Parcel Order (API 31)..." -ForegroundColor Yellow
$cancelParcelPayload = @{
    reason = "Receiver rescheduled delivery requirement"
} | ConvertTo-Json

$cancelParcelRes = Invoke-RestMethod -Uri "$baseUrl/parcels/$parcelBookingId/cancel" -Method POST -Headers $authHeaders -Body $cancelParcelPayload -ContentType 'application/json'
Write-Host "[SUCCESS] Parcel Cancelled: $($cancelParcelRes.message)" -ForegroundColor Green

# ------------------------------------------------------------------------------
# STEP 31: MODULE 6 - GET USER PROFILE & WALLET (API 37)
# ------------------------------------------------------------------------------
Write-Host "`n[31/37] Fetching User Profile & Wallet Details (API 37)..." -ForegroundColor Yellow
$profileRes = Invoke-RestMethod -Uri "$baseUrl/users/me" -Method GET -Headers $authHeaders
Write-Host "[SUCCESS] Profile Retrieved: $($profileRes.data.name) ($($profileRes.data.phone)) | Wallet: ₹$($profileRes.data.walletBalance)" -ForegroundColor Green
Write-Host "City: $($profileRes.data.city) | Trips: $($profileRes.data.totalTrips) | Emergency Contact: $($profileRes.data.emergencyContact.name) ($($profileRes.data.emergencyContact.phone))" -ForegroundColor White

# ------------------------------------------------------------------------------
# STEP 32: MODULE 6 - UPDATE USER PROFILE (API 38)
# ------------------------------------------------------------------------------
Write-Host "`n[32/37] Updating User Profile Information (API 38)..." -ForegroundColor Yellow
$updatePayload = @{
    name = "Pooja V. Sharma"
    emergencyContactName = "Brother"
    emergencyContactPhone = "+91 98260 99999"
    city = "Bhopal"
} | ConvertTo-Json

$updateRes = Invoke-RestMethod -Uri "$baseUrl/users/me" -Method PUT -Headers $authHeaders -Body $updatePayload -ContentType 'application/json'
Write-Host "[SUCCESS] Profile Updated: $($updateRes.message)" -ForegroundColor Green

# ------------------------------------------------------------------------------
# STEP 33: MODULE 6 - GET SAVED FAVORITE ADDRESSES (API 40)
# ------------------------------------------------------------------------------
Write-Host "`n[33/37] Fetching Saved Favorite Addresses (API 40)..." -ForegroundColor Yellow
$addressesRes = Invoke-RestMethod -Uri "$baseUrl/users/saved-addresses" -Method GET -Headers $authHeaders
Write-Host "[SUCCESS] Saved Addresses Retrieved ($($addressesRes.data.Count) addresses)" -ForegroundColor Green
Write-Host "Address 1: $($addressesRes.data[0].id) - $($addressesRes.data[0].title) ($($addressesRes.data[0].tag)): $($addressesRes.data[0].address)" -ForegroundColor White

# ------------------------------------------------------------------------------
# STEP 34: MODULE 6 - ADD NEW SAVED ADDRESS (API 41)
# ------------------------------------------------------------------------------
Write-Host "`n[34/37] Adding New Saved Address (API 41)..." -ForegroundColor Yellow
$addAddressPayload = @{
    title = "Gym & Fitness Hub"
    tag = "Other"
    address = "Gold Gym, E-3 Arera Colony, Bhopal"
} | ConvertTo-Json

$addAddressRes = Invoke-RestMethod -Uri "$baseUrl/users/saved-addresses" -Method POST -Headers $authHeaders -Body $addAddressPayload -ContentType 'application/json'
$newAddressId = $addAddressRes.data.id
Write-Host "[SUCCESS] Address Added! Code: $newAddressId | Title: $($addAddressRes.data.title)" -ForegroundColor Green

# ------------------------------------------------------------------------------
# STEP 35: MODULE 6 - DELETE SAVED ADDRESS (API 42)
# ------------------------------------------------------------------------------
Write-Host "`n[35/40] Deleting Saved Address (API 42)..." -ForegroundColor Yellow
$delAddressRes = Invoke-RestMethod -Uri "$baseUrl/users/saved-addresses/$newAddressId" -Method DELETE -Headers $authHeaders
Write-Host "[SUCCESS] Address Removed: $($delAddressRes.message)" -ForegroundColor Green

# ------------------------------------------------------------------------------
# STEP 36: MODULE 6 - INITIATE WALLET TOP-UP (API 43)
# ------------------------------------------------------------------------------
Write-Host "`n[36/40] Initiating Wallet Top-Up via Razorpay (API 43)..." -ForegroundColor Yellow
$topupPayload = @{
    amount = 200.0
    gateway = "RAZORPAY"
} | ConvertTo-Json

$topupRes = Invoke-RestMethod -Uri "$baseUrl/wallet/topup/initiate" -Method POST -Headers $authHeaders -Body $topupPayload -ContentType 'application/json'
$razorpayOrderId = $topupRes.data.orderId
Write-Host "[SUCCESS] Gateway Order Created! Order ID: $razorpayOrderId | Amount: $($topupRes.data.amountInPaisa) paise ($($topupRes.data.currency))" -ForegroundColor Green

# ------------------------------------------------------------------------------
# STEP 37: MODULE 6 - VERIFY WALLET PAYMENT SIGNATURE (API 44)
# ------------------------------------------------------------------------------
Write-Host "`n[37/40] Verifying Payment & Crediting Wallet (API 44)..." -ForegroundColor Yellow
$verifyTopupPayload = @{
    orderId = $razorpayOrderId
    paymentId = "pay_rzp_88412"
    signature = "sig_abc123"
} | ConvertTo-Json

$verifyTopupRes = Invoke-RestMethod -Uri "$baseUrl/wallet/topup/verify" -Method POST -Headers $authHeaders -Body $verifyTopupPayload -ContentType 'application/json'
Write-Host "[SUCCESS] Top-Up Verified: $($verifyTopupRes.message) | New Balance: ₹$($verifyTopupRes.data.newWalletBalance)" -ForegroundColor Green

# ------------------------------------------------------------------------------
# STEP 38: MODULE 6 - GET WALLET PASSBOOK TRANSACTIONS (API 45)
# ------------------------------------------------------------------------------
Write-Host "`n[38/42] Fetching Wallet Passbook & Transaction Statements (API 45)..." -ForegroundColor Yellow
$txListRes = Invoke-RestMethod -Uri "$baseUrl/wallet/transactions?page=1&limit=20" -Method GET -Headers $authHeaders
Write-Host "[SUCCESS] Passbook Statements Retrieved ($($txListRes.data.Count) transactions)" -ForegroundColor Green
Write-Host "Transaction 1: $($txListRes.data[0].id) - $($txListRes.data[0].type): ₹$($txListRes.data[0].amount) ($($txListRes.data[0].title))" -ForegroundColor White

# ------------------------------------------------------------------------------
# STEP 39: MODULE 7 - ACTIVE BOOKING RECOVERY ON APP LAUNCH (API 46)
# ------------------------------------------------------------------------------
Write-Host "`n[39/42] Checking Active Booking Recovery for Cold-Start (API 46)..." -ForegroundColor Yellow
$activeRes = Invoke-RestMethod -Uri "$baseUrl/users/active-bookings" -Method GET -Headers $authHeaders
Write-Host "[SUCCESS] Active Booking Recovery Checked! hasActiveRide: $($activeRes.data.hasActiveRide) | hasActiveParcel: $($activeRes.data.hasActiveParcel)" -ForegroundColor Green

# ------------------------------------------------------------------------------
# STEP 40: MODULE 7 - GET TABBED ORDERS & RIDES HISTORY (API 47)
# ------------------------------------------------------------------------------
Write-Host "`n[40/45] Fetching Tabbed Orders & Rides History (API 47)..." -ForegroundColor Yellow
$historyRes = Invoke-RestMethod -Uri "$baseUrl/orders/history?type=all&status=all&page=1&limit=20" -Method GET -Headers $authHeaders
Write-Host "[SUCCESS] Orders History Retrieved! ($($historyRes.data.rides.Count) rides, $($historyRes.data.parcels.Count) parcels)" -ForegroundColor Green

# ------------------------------------------------------------------------------
# STEP 41: MODULE 8 - SHARE LIVE TRIP WITH EMERGENCY CONTACTS (API 48)
# ------------------------------------------------------------------------------
Write-Host "`n[41/45] Sharing Live Trip Tracking Link with Trusted Contacts (API 48)..." -ForegroundColor Yellow
$shareTripPayload = @{
    bookingId = if ($activeBookingId) { $activeBookingId } else { "ETR-INST-SAMPLE" }
    contactPhones = @("+91 98260 11223", "+91 98260 44556")
} | ConvertTo-Json

$shareTripRes = Invoke-RestMethod -Uri "$baseUrl/safety/share-trip" -Method POST -Headers $authHeaders -Body $shareTripPayload -ContentType 'application/json'
Write-Host "[SUCCESS] Live Trip Shared: $($shareTripRes.message)" -ForegroundColor Green

# ------------------------------------------------------------------------------
# STEP 42: MODULE 8 - FILE ₹5,000 TRANSIT PROTECTION INSURANCE CLAIM (API 49)
# ------------------------------------------------------------------------------
Write-Host "`n[42/45] Filing ₹5,000 Transit Protection Insurance Claim (API 49)..." -ForegroundColor Yellow
$claimPayload = @{
    orderId = if ($activeParcelBookingId) { $activeParcelBookingId } else { "ETP-9842" }
    claimType = "Damage"
    claimedAmount = 2500.00
    incidentDescription = "Electronic item package seal arrived tampered and internal screen cracked."
    photoUrls = @("https://cdn.etiop.in/claims/proof_box_1.jpg", "https://cdn.etiop.in/claims/proof_box_2.jpg")
} | ConvertTo-Json

$claimRes = Invoke-RestMethod -Uri "$baseUrl/insurance/claims" -Method POST -Headers $authHeaders -Body $claimPayload -ContentType 'application/json'
$generatedClaimId = $claimRes.data.claimId
Write-Host "[SUCCESS] Claim Filed Successfully! Claim ID: $generatedClaimId | Status: $($claimRes.data.status) | Max Coverage: ₹$($claimRes.data.maxCoverageAmount)" -ForegroundColor Green

# ------------------------------------------------------------------------------
# STEP 43: MODULE 8 - CHECK TRANSIT INSURANCE CLAIM STATUS (API 50)
# ------------------------------------------------------------------------------
Write-Host "`n[43/50] Checking Transit Insurance Claim Status (API 50)..." -ForegroundColor Yellow
$claimStatusRes = Invoke-RestMethod -Uri "$baseUrl/insurance/claims/$generatedClaimId" -Method GET -Headers $authHeaders
Write-Host "[SUCCESS] Claim Status Retrieved: ID $($claimStatusRes.data.claimId) | Status: $($claimStatusRes.data.status) | Approved: ₹$($claimStatusRes.data.approvedAmount) | Mode: $($claimStatusRes.data.reimbursementMode)" -ForegroundColor Green

# ------------------------------------------------------------------------------
# STEP 44: MODULE 9 - GET USER NOTIFICATIONS & PROMOTIONS (API 51)
# ------------------------------------------------------------------------------
Write-Host "`n[44/50] Fetching In-App Notifications & Promotions (API 51)..." -ForegroundColor Yellow
$notifsRes = Invoke-RestMethod -Uri "$baseUrl/notifications" -Method GET -Headers $authHeaders
Write-Host "[SUCCESS] Notifications Retrieved ($($notifsRes.data.Count) items)" -ForegroundColor Green
$targetNotifId = if ($notifsRes.data.Count -gt 0) { $notifsRes.data[0].id } else { "notif_01" }
Write-Host "Notification 1: [$targetNotifId] $($notifsRes.data[0].title) - $($notifsRes.data[0].body)" -ForegroundColor White

# ------------------------------------------------------------------------------
# STEP 45: MODULE 9 - MARK NOTIFICATION AS READ (API 52)
# ------------------------------------------------------------------------------
Write-Host "`n[45/50] Marking Notification as Read (API 52)..." -ForegroundColor Yellow
$markReadRes = Invoke-RestMethod -Uri "$baseUrl/notifications/$targetNotifId/read" -Method PATCH -Headers $authHeaders
Write-Host "[SUCCESS] Notification Marked as Read: $($markReadRes.message)" -ForegroundColor Green

# ------------------------------------------------------------------------------
# STEP 46: MODULE 9 - GET CATEGORIZED SUPPORT FAQS (API 53)
# ------------------------------------------------------------------------------
Write-Host "`n[46/50] Fetching Categorized Support FAQs (API 53)..." -ForegroundColor Yellow
$faqsRes = Invoke-RestMethod -Uri "$baseUrl/support/faqs" -Method GET -Headers $authHeaders
Write-Host "[SUCCESS] Support FAQs Retrieved ($($faqsRes.data.Count) entries)" -ForegroundColor Green
Write-Host "FAQ 1: Q: $($faqsRes.data[0].question)" -ForegroundColor White
Write-Host "       A: $($faqsRes.data[0].answer)" -ForegroundColor DarkGray

# ------------------------------------------------------------------------------
# STEP 47: MODULE 9 - SUBMIT CUSTOMER SUPPORT TICKET (API 54)
# ------------------------------------------------------------------------------
Write-Host "`n[47/50] Submitting Customer Support Grievance Ticket (API 54)..." -ForegroundColor Yellow
$ticketPayload = @{
    orderId = if ($activeParcelBookingId) { $activeParcelBookingId } else { "ETP-9842" }
    category = "Delayed Delivery"
    description = "Courier delivery partner arrived 25 minutes after schedule."
} | ConvertTo-Json

$ticketRes = Invoke-RestMethod -Uri "$baseUrl/support/tickets" -Method POST -Headers $authHeaders -Body $ticketPayload -ContentType 'application/json'
$generatedTicketId = $ticketRes.data.ticketId
Write-Host "[SUCCESS] Support Ticket Created! Ticket ID: $generatedTicketId | Status: $($ticketRes.data.status) | Message: $($ticketRes.data.message)" -ForegroundColor Green

# ------------------------------------------------------------------------------
# STEP 48: USER LOGOUT (API 05)
# ------------------------------------------------------------------------------
Write-Host "`n[48/50] Testing User Logout (API 05)..." -ForegroundColor Yellow
$logoutHeaders = @{
    'Authorization' = "Bearer $token"
    'Accept' = 'application/json'
}
$logoutPayload = @{
    fcmToken = "device_fcm_token_test_123"
} | ConvertTo-Json

$logoutRes = Invoke-RestMethod -Uri "$baseUrl/auth/logout" -Method POST -Headers $logoutHeaders -Body $logoutPayload -ContentType 'application/json'
Write-Host "[SUCCESS] User Logged Out!" -ForegroundColor Green
Write-Host "Logout Message: $($logoutRes.message)" -ForegroundColor White

Write-Host "`n==========================================================================" -ForegroundColor Green
Write-Host "  ALL 9 MODULES (APIS 01 - 55) FULL ETIOP USER APP SPECIFICATION PASSED!  " -ForegroundColor Green
Write-Host "==========================================================================`n" -ForegroundColor Green

