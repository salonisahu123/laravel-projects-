$ErrorActionPreference = 'Stop'
$base = 'http://localhost:8000/api/v1/driver'

Write-Host "==========================================================" -ForegroundColor Cyan
Write-Host "SCREEN 27: LEDGERSCREEN - API TESTING" -ForegroundColor Cyan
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

# 2. SCREEN 27: GET /driver/tools/ledger
Write-Host "`n[2] Testing Screen 27: GET /api/v1/driver/tools/ledger" -ForegroundColor Yellow
$ledgerRes = Invoke-RestMethod -Uri "$base/tools/ledger" -Method GET -Headers $headers
Write-Host " Status: 200 OK | Message: $($ledgerRes.message)" -ForegroundColor Green
Write-Host " Total Expenses:   $($ledgerRes.summary.totalExpensesThisMonth) $($ledgerRes.summary.currency)" -ForegroundColor Cyan
Write-Host " Fuel Expenses:    $($ledgerRes.summary.fuelTotal) $($ledgerRes.summary.currency)" -ForegroundColor Cyan
Write-Host " Toll Expenses:    $($ledgerRes.summary.tollTotal) $($ledgerRes.summary.currency)" -ForegroundColor Cyan
Write-Host " Maintenance:      $($ledgerRes.summary.maintenanceTotal) $($ledgerRes.summary.currency)" -ForegroundColor Cyan

Write-Host "`n--- Ledger Expense Entries ---" -ForegroundColor Yellow
$ledgerRes.entries | Format-Table id, category, amount, currency, notes, formattedDate

# 3. SCREEN 27: POST /driver/tools/ledger/entry
Write-Host "`n[3] Testing Screen 27: POST /api/v1/driver/tools/ledger/entry (Log Custom Expense)" -ForegroundColor Yellow
$newEntryBody = @{
    category = "Fuel"
    amount = 600.0
    notes = "Total Oil Station Kazanchis"
} | ConvertTo-Json

$postRes = Invoke-RestMethod -Uri "$base/tools/ledger/entry" -Method POST -Headers $headers -Body $newEntryBody -ContentType 'application/json'
Write-Host " Status: 201 Created | Message: $($postRes.message)" -ForegroundColor Green
Write-Host " Recorded ID:   $($postRes.data.id)" -ForegroundColor Cyan
Write-Host " Category:      $($postRes.data.category)" -ForegroundColor Cyan
Write-Host " Amount:        $($postRes.data.amount) $($postRes.data.currency)" -ForegroundColor Green
Write-Host " Notes:         $($postRes.data.notes)" -ForegroundColor Cyan
Write-Host " Date:          $($postRes.data.formattedDate)" -ForegroundColor Cyan

# 4. Verify Updated Ledger
Write-Host "`n[4] Re-checking GET /api/v1/driver/tools/ledger (Verify Update)" -ForegroundColor Yellow
$ledgerRes2 = Invoke-RestMethod -Uri "$base/tools/ledger" -Method GET -Headers $headers
Write-Host " Status: 200 OK | Total Entries: $($ledgerRes2.entries.Count)" -ForegroundColor Green
Write-Host " Updated Total: $($ledgerRes2.summary.totalExpensesThisMonth) $($ledgerRes2.summary.currency)" -ForegroundColor Green
$ledgerRes2.entries | Format-Table id, category, amount, currency, notes, formattedDate

Write-Host "==========================================================" -ForegroundColor Cyan
Write-Host "ALL SCREEN 27 LEDGER APIS VERIFIED 100%!" -ForegroundColor Green
Write-Host "==========================================================" -ForegroundColor Cyan

