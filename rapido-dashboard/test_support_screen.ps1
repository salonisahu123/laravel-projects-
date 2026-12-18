$ErrorActionPreference = 'Stop'
$base = 'http://localhost:8000/api/v1/driver'

Write-Host "==========================================================" -ForegroundColor Cyan
Write-Host "SCREEN 26: SUPPORTSCREEN - API TESTING" -ForegroundColor Cyan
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

# 2. SCREEN 26: GET /driver/support/faqs
Write-Host "`n[2] Testing Screen 26: GET /api/v1/driver/support/faqs" -ForegroundColor Yellow
$faqsRes = Invoke-RestMethod -Uri "$base/support/faqs" -Method GET -Headers $headers
Write-Host " Status: 200 OK | Message: $($faqsRes.message)" -ForegroundColor Green
Write-Host " Categories Found: $($faqsRes.categories -join ', ')" -ForegroundColor Cyan
Write-Host " Total FAQ Articles: $($faqsRes.faqs.Count)" -ForegroundColor Cyan

Write-Host "`n--- Sample FAQ Topics ---" -ForegroundColor Yellow
$faqsRes.faqs | Select-Object id, category, question | Format-Table -AutoSize

# 3. SCREEN 26: POST /driver/support/ticket
Write-Host "`n[3] Testing Screen 26: POST /api/v1/driver/support/ticket (Submit Issue Report)" -ForegroundColor Yellow
$ticketBody = @{
    category = "Trip Issue"
    tripId = "RAP-10491"
    description = "Customer refused to pay extra toll charge across Bole ring road."
} | ConvertTo-Json

$ticketRes = Invoke-RestMethod -Uri "$base/support/ticket" -Method POST -Headers $headers -Body $ticketBody -ContentType 'application/json'
Write-Host " Status: 201 Created | Message: $($ticketRes.message)" -ForegroundColor Green
Write-Host " Ticket Code:   $($ticketRes.data.ticketId)" -ForegroundColor Cyan
Write-Host " Category:      $($ticketRes.data.category)" -ForegroundColor Cyan
Write-Host " Linked Trip:   $($ticketRes.data.tripId)" -ForegroundColor Cyan
Write-Host " Status:        $($ticketRes.data.status) ($($ticketRes.data.statusLabel))" -ForegroundColor Green
Write-Host " Submitted At:  $($ticketRes.data.formattedDate)" -ForegroundColor Cyan

# 4. SCREEN 26: GET /driver/support/tickets
Write-Host "`n[4] Testing Screen 26: GET /api/v1/driver/support/tickets (Previously Submitted Tickets)" -ForegroundColor Yellow
$listRes = Invoke-RestMethod -Uri "$base/support/tickets" -Method GET -Headers $headers
Write-Host " Status: 200 OK | Message: $($listRes.message)" -ForegroundColor Green
Write-Host " Total Tickets Found: $($listRes.data.Count)" -ForegroundColor Cyan

Write-Host "`n--- Captain Support Tickets History ---" -ForegroundColor Yellow
$listRes.data | Format-Table ticketId, category, tripId, status, statusLabel, formattedDate

Write-Host "==========================================================" -ForegroundColor Cyan
Write-Host "ALL SCREEN 26 SUPPORT APIS VERIFIED 100%!" -ForegroundColor Green
Write-Host "==========================================================" -ForegroundColor Cyan

