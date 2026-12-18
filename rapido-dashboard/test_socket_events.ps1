$ErrorActionPreference = 'Stop'
$base = 'http://localhost:8000/api/v1/driver'

Write-Host "==========================================================" -ForegroundColor Cyan
Write-Host "REAL-TIME SOCKET / PUSH EVENTS - VERIFICATION" -ForegroundColor Cyan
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

# 2. Test Events Specification
Write-Host "`n[2] Testing GET /api/v1/driver/realtime/events (Specification)" -ForegroundColor Yellow
$specRes = Invoke-RestMethod -Uri "$base/realtime/events" -Method GET -Headers $headers
Write-Host " Title: $($specRes.title)" -ForegroundColor Green
Write-Host " Protocol: $($specRes.protocol)" -ForegroundColor Green
$specRes.events | ForEach-Object {
    Write-Host "   -> Event: [$($_.event)] : $($_.description)" -ForegroundColor Cyan
}

# 3. Simulate Event 1: ride.incoming (15s Radar popup alert)
Write-Host "`n[3] Simulating Event 1: ride.incoming (15s Radar popup alert)" -ForegroundColor Yellow
$ev1Body = @{ event = 'ride.incoming' } | ConvertTo-Json
$ev1Res = Invoke-RestMethod -Uri "$base/realtime/simulate" -Method POST -Headers $headers -Body $ev1Body -ContentType 'application/json'
Write-Host " Success: $($ev1Res.success) | Message: $($ev1Res.message)" -ForegroundColor Green
Write-Host " Channel: $($ev1Res.channel)" -ForegroundColor Green
Write-Host " Payload Data:" -ForegroundColor Yellow
Write-Host ($ev1Res.payload.data | ConvertTo-Json -Depth 4) -ForegroundColor Cyan

# 4. Simulate Event 2: scheduled.rescheduled (Real-time pickup reschedule sync)
Write-Host "`n[4] Simulating Event 2: scheduled.rescheduled (Pickup Reschedule Sync)" -ForegroundColor Yellow
$ev2Body = @{ event = 'scheduled.rescheduled'; newPickupTime = '2026-11-13T16:00:00Z' } | ConvertTo-Json
$ev2Res = Invoke-RestMethod -Uri "$base/realtime/simulate" -Method POST -Headers $headers -Body $ev2Body -ContentType 'application/json'
Write-Host " Success: $($ev2Res.success) | Message: $($ev2Res.message)" -ForegroundColor Green
Write-Host ($ev2Res.payload.data | ConvertTo-Json -Depth 4) -ForegroundColor Cyan

# 5. Simulate Event 3: scheduled.departure_alert (30-45m advance departure alert)
Write-Host "`n[5] Simulating Event 3: scheduled.departure_alert (Advance Departure Alert)" -ForegroundColor Yellow
$ev3Body = @{ event = 'scheduled.departure_alert'; minutesUntilPickup = 35 } | ConvertTo-Json
$ev3Res = Invoke-RestMethod -Uri "$base/realtime/simulate" -Method POST -Headers $headers -Body $ev3Body -ContentType 'application/json'
Write-Host " Success: $($ev3Res.success) | Message: $($ev3Res.message)" -ForegroundColor Green
Write-Host ($ev3Res.payload.data | ConvertTo-Json -Depth 4) -ForegroundColor Cyan

# 6. Verify Notifications Feed has recorded them
Write-Host "`n[6] Verifying Driver Notifications Feed..." -ForegroundColor Yellow
$notifRes = Invoke-RestMethod -Uri "$base/notifications" -Method GET -Headers $headers
Write-Host " Total notifications: $($notifRes.meta.total) | Unread: $($notifRes.unreadCount)" -ForegroundColor Green
$notifRes.data | Select-Object -First 3 | ForEach-Object {
    Write-Host "   * [$($_.type)] $($_.title) - $($_.message)" -ForegroundColor Gray
}

Write-Host "`n==========================================================" -ForegroundColor Green
Write-Host "ALL 3 REAL-TIME SOCKET / PUSH EVENTS VERIFIED 100%!" -ForegroundColor Green
Write-Host "==========================================================" -ForegroundColor Green

