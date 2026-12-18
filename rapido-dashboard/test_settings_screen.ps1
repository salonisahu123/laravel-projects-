$ErrorActionPreference = 'Stop'
$base = 'http://localhost:8000/api/v1/driver'

Write-Host "==========================================================" -ForegroundColor Cyan
Write-Host "SCREEN 29: SETTINGSSCREEN - API TESTING" -ForegroundColor Cyan
Write-Host "==========================================================" -ForegroundColor Cyan

# 1. Login & Token
Write-Host "`n[1] Authenticating Driver..." -ForegroundColor Yellow
$authBody = @{ phoneNumber = '+251924445566'; otp = '7194'; fcmToken = 'test-device-fcm-token-xyz' } | ConvertTo-Json
$authRes = Invoke-RestMethod -Uri "$base/auth/verify-otp" -Method POST -Body $authBody -ContentType 'application/json'
$token = if ($authRes.data.accessToken) { $authRes.data.accessToken } else { $authRes.data.token }
Write-Host " Token obtained: $($token.Substring(0, 20))..." -ForegroundColor Green

$headers = @{
    'Authorization' = "Bearer $token"
    'Accept' = 'application/json'
}

# 2. SCREEN 29: POST /driver/auth/logout (Clears credentials & unbinds device token)
Write-Host "`n[2] Testing Screen 29: POST /api/v1/driver/auth/logout" -ForegroundColor Yellow
$logoutRes = Invoke-RestMethod -Uri "$base/auth/logout" -Method POST -Headers $headers
Write-Host " Success: $($logoutRes.success)" -ForegroundColor Green
Write-Host " Message: $($logoutRes.message)" -ForegroundColor Cyan
Write-Host ($logoutRes | ConvertTo-Json -Depth 5) -ForegroundColor Cyan

# 3. Re-authenticating for Delete Account Test
Write-Host "`n[3] Re-authenticating Driver for Account Deletion Test..." -ForegroundColor Yellow
$authRes2 = Invoke-RestMethod -Uri "$base/auth/verify-otp" -Method POST -Body $authBody -ContentType 'application/json'
$token2 = if ($authRes2.data.accessToken) { $authRes2.data.accessToken } else { $authRes2.data.token }
Write-Host " Fresh token obtained: $($token2.Substring(0, 20))..." -ForegroundColor Green

$headers2 = @{
    'Authorization' = "Bearer $token2"
    'Accept' = 'application/json'
}

# 4. SCREEN 29: POST /driver/auth/delete-account (App store compliant account deletion)
Write-Host "`n[4] Testing Screen 29: POST /api/v1/driver/auth/delete-account" -ForegroundColor Yellow
$deleteBody = @{
    reason = "Relocating to another city"
    feedback = "Smooth navigation, great app."
} | ConvertTo-Json

$delRes = Invoke-RestMethod -Uri "$base/auth/delete-account" -Method POST -Headers $headers2 -Body $deleteBody -ContentType 'application/json'
Write-Host " Success: $($delRes.success)" -ForegroundColor Green
Write-Host " Message: $($delRes.message)" -ForegroundColor Cyan
Write-Host ($delRes | ConvertTo-Json -Depth 5) -ForegroundColor Cyan

# 5. Cleanup / Restore Driver
Write-Host "`n[5] Restoring Driver Active State via OTP Verification..." -ForegroundColor Yellow
$restoreRes = Invoke-RestMethod -Uri "$base/auth/verify-otp" -Method POST -Body $authBody -ContentType 'application/json'
Write-Host " Restored Captain: $($restoreRes.data.captain.name) | Status: $($restoreRes.data.captain.verificationStatus)" -ForegroundColor Green

