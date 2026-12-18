$ErrorActionPreference = 'Stop'
$base = 'http://localhost:8000/api/v1/driver'

Write-Host "==========================================================" -ForegroundColor Cyan
Write-Host "SCREEN 28: SAFETYSCREEN & SOSSCREEN - API TESTING" -ForegroundColor Cyan
Write-Host "==========================================================" -ForegroundColor Cyan

# 1. Login & Token
Write-Host "`n[1] Authenticating Driver..." -ForegroundColor Yellow
$authBody = @{ phoneNumber = '+251924445566'; otp = '7194' } | ConvertTo-Json
$authRes = Invoke-RestMethod -Uri "$base/auth/verify-otp" -Method POST -Body $authBody -ContentType 'application/json'
$token = if ($authRes.data.accessToken) { $authRes.data.accessToken } else { $authRes.data.token }
Write-Host " Token obtained: $($token.Substring(0, 20))..." -ForegroundColor Green

$headers = @{
    'Authorization' = "Bearer $token"
    'Accept' = 'application/json'
}

# 2. SCREEN 28: GET /driver/safety/emergency-contacts
Write-Host "`n[2] Testing Screen 28: GET /api/v1/driver/safety/emergency-contacts" -ForegroundColor Yellow
$contactsRes = Invoke-RestMethod -Uri "$base/safety/emergency-contacts" -Method GET -Headers $headers
Write-Host " Success: $($contactsRes.success)" -ForegroundColor Green
Write-Host ($contactsRes | ConvertTo-Json -Depth 5) -ForegroundColor Cyan

# 3. SCREEN 28: POST /driver/safety/sos-trigger
Write-Host "`n[3] Testing Screen 28: POST /api/v1/driver/safety/sos-trigger" -ForegroundColor Yellow
$sosBody = @{
    latitude = 9.0227
    longitude = 38.7468
    batteryLevel = 78
    bookingId = "RAP-10491"
} | ConvertTo-Json

$sosRes = Invoke-RestMethod -Uri "$base/safety/sos-trigger" -Method POST -Headers $headers -Body $sosBody -ContentType 'application/json'
Write-Host " Success: $($sosRes.success)" -ForegroundColor Green
Write-Host ($sosRes | ConvertTo-Json -Depth 5) -ForegroundColor Cyan

