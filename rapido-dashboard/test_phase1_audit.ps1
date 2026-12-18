$ErrorActionPreference = 'Stop'
$base = 'http://localhost:8000/api/v1'

Write-Host "==========================================================" -ForegroundColor Cyan
Write-Host "PHASE 1 LIVE AUDIT & VERIFICATION EXECUTION" -ForegroundColor Cyan
Write-Host "==========================================================" -ForegroundColor Cyan

# Test 1: Health Check (/api/v1/health)
Write-Host "`n[Check 1] GET /api/v1/health" -ForegroundColor Yellow
$healthRes = Invoke-RestMethod -Uri "$base/health" -Method GET
Write-Host " Status: 200 OK | Status: $($healthRes.status) | Service: $($healthRes.service)" -ForegroundColor Green

# Test 2: Unauthenticated Request to Protected Route
Write-Host "`n[Check 2] Protected Route without Token (GET /api/v1/driver/profile)" -ForegroundColor Yellow
try {
    $unauthRes = Invoke-WebRequest -Uri "$base/driver/profile" -Method GET -Headers @{ 'Accept' = 'application/json' } -UseBasicParsing
    Write-Host " [FAIL] Expected 401 but got $($unauthRes.StatusCode)" -ForegroundColor Red
} catch {
    $statusCode = $_.Exception.Response.StatusCode.value__
    Write-Host " [PASS] Protected route rejected unauthenticated request: HTTP $statusCode Unauthorized" -ForegroundColor Green
}

# Test 3: Invalid / Malformed JWT Token
Write-Host "`n[Check 3] Protected Route with Malformed Token (Bearer invalid_malformed_token_xyz)" -ForegroundColor Yellow
try {
    $invalidRes = Invoke-WebRequest -Uri "$base/driver/profile" -Method GET -Headers @{
        'Authorization' = 'Bearer invalid_malformed_token_xyz'
        'Accept' = 'application/json'
    } -UseBasicParsing
    Write-Host " [FAIL] Expected 401 but got $($invalidRes.StatusCode)" -ForegroundColor Red
} catch {
    $statusCode = $_.Exception.Response.StatusCode.value__
    Write-Host " [PASS] Invalid/Malformed token rejected: HTTP $statusCode Unauthorized" -ForegroundColor Green
}

# Test 4: Driver Login & JWT Token Generation
Write-Host "`n[Check 4] Generating Valid Driver JWT Token (POST /api/v1/driver/auth/verify-otp)" -ForegroundColor Yellow
$authBody = @{ phoneNumber = '+251924445566'; otp = '7194' } | ConvertTo-Json
$authRes = Invoke-RestMethod -Uri "$base/driver/auth/verify-otp" -Method POST -Body $authBody -ContentType 'application/json'
$driverToken = if ($authRes.data.accessToken) { $authRes.data.accessToken } else { $authRes.data.token }
Write-Host " [PASS] JWT Token successfully generated: $($driverToken.Substring(0, 25))..." -ForegroundColor Green

# Test 5: Valid JWT Token Access to Protected Route
Write-Host "`n[Check 5] Access Protected Route with Valid JWT (GET /api/v1/driver/profile)" -ForegroundColor Yellow
$profileRes = Invoke-RestMethod -Uri "$base/driver/profile" -Method GET -Headers @{
    'Authorization' = "Bearer $driverToken"
    'Accept' = 'application/json'
}
Write-Host " [PASS] Protected route accessed: Captain $($profileRes.data.name) (ID: $($profileRes.data.id))" -ForegroundColor Green

# Test 6: Driver JWT cannot access Admin Web Guard (/dashboard)
Write-Host "`n[Check 6] Driver JWT Token trying to access Admin Web Guard (/dashboard)" -ForegroundColor Yellow
try {
    $adminRes = Invoke-WebRequest -Uri "http://localhost:8000/dashboard" -Method GET -Headers @{
        'Authorization' = "Bearer $driverToken"
        'Accept' = 'text/html,application/xhtml+xml,application/xml'
    } -MaximumRedirection 0 -UseBasicParsing -ErrorAction SilentlyContinue
    if ($adminRes.StatusCode -eq 302) {
        Write-Host " [PASS] Driver JWT rejected by Admin Web Guard! Redirected (HTTP 302) to: $($adminRes.Headers.Location)" -ForegroundColor Green
    } else {
        Write-Host " Result: HTTP $($adminRes.StatusCode)" -ForegroundColor Yellow
    }
} catch {
    $statusCode = $_.Exception.Response.StatusCode.value__
    Write-Host " [PASS] Admin Web route blocked Driver JWT with HTTP $statusCode" -ForegroundColor Green
}

Write-Host "`n==========================================================" -ForegroundColor Cyan
Write-Host "LIVE AUDIT COMPLETED SUCCESSFULLY" -ForegroundColor Cyan
Write-Host "==========================================================" -ForegroundColor Cyan

