$ErrorActionPreference = 'Stop'
$base = 'http://localhost:8000/api/v1/driver'

Write-Host "==========================================================" -ForegroundColor Cyan
Write-Host "MASTER 57 ENDPOINTS AUDIT & LIVE VERIFICATION" -ForegroundColor Cyan
Write-Host "==========================================================" -ForegroundColor Cyan

# 1. Login & Token
$sendRes = Invoke-RestMethod -Uri "$base/auth/send-otp" -Method POST -Body (@{ phoneNumber = '+251924445566' } | ConvertTo-Json) -ContentType 'application/json'
$otp = if ($sendRes.data.debugOtp) { $sendRes.data.debugOtp } else { '7194' }
$authBody = @{ phoneNumber = '+251924445566'; otp = $otp } | ConvertTo-Json
$authRes = Invoke-RestMethod -Uri "$base/auth/verify-otp" -Method POST -Body $authBody -ContentType 'application/json'
$token = if ($authRes.data.accessToken) { $authRes.data.accessToken } else { $authRes.data.token }
Write-Host "[OK] Driver Authenticated | Token: $($token.Substring(0, 15))..." -ForegroundColor Green

$headers = @{
    'Authorization' = "Bearer $token"
    'Accept' = 'application/json'
}

# Test Key Endpoints from each group (keeping destructive auth tests at the end):
$tests = @(
    @{ Name = "07. Auth /send-otp"; Method = "POST"; Url = "$base/auth/send-otp"; Body = @{ phoneNumber = "+251924445566" } },
    @{ Name = "10. Duty /toggle"; Method = "POST"; Url = "$base/duty/toggle"; Body = @{ isOnline = $true } },
    @{ Name = "11. Duty /summary"; Method = "GET"; Url = "$base/duty/summary" },
    @{ Name = "12. Hotzones /surge-zones"; Method = "GET"; Url = "$base/hotzones/surge-zones" },
    @{ Name = "13. Incentives /daily-targets"; Method = "GET"; Url = "$base/incentives/daily-targets" },
    @{ Name = "15. Incentives /ratings"; Method = "GET"; Url = "$base/incentives/ratings" },
    @{ Name = "16. KYC /status"; Method = "GET"; Url = "$base/kyc/status" },
    @{ Name = "18. Notifications /notifications"; Method = "GET"; Url = "$base/notifications" },
    @{ Name = "23. Profile /profile"; Method = "GET"; Url = "$base/profile" },
    @{ Name = "25. Safety /emergency-contacts"; Method = "GET"; Url = "$base/safety/emergency-contacts" },
    @{ Name = "27. Scheduled /scheduled"; Method = "GET"; Url = "$base/scheduled" },
    @{ Name = "28. Support /faqs"; Method = "GET"; Url = "$base/support/faqs" },
    @{ Name = "30. Support /tickets"; Method = "GET"; Url = "$base/support/tickets" },
    @{ Name = "31. Tools /ledger"; Method = "GET"; Url = "$base/tools/ledger" },
    @{ Name = "42. Trips /active"; Method = "GET"; Url = "$base/trips/active" },
    @{ Name = "43. Trips /history"; Method = "GET"; Url = "$base/trips/history" },
    @{ Name = "44. Trips /my-deliveries"; Method = "GET"; Url = "$base/trips/my-deliveries" },
    @{ Name = "45. Vehicles /vehicles"; Method = "GET"; Url = "$base/vehicles" },
    @{ Name = "51. Wallet /balance"; Method = "GET"; Url = "$base/wallet/balance" },
    @{ Name = "52. Wallet /bank-accounts"; Method = "GET"; Url = "$base/wallet/bank-accounts" },
    @{ Name = "55. Wallet /earnings-chart"; Method = "GET"; Url = "$base/wallet/earnings-chart" },
    @{ Name = "56. Wallet /statement"; Method = "GET"; Url = "$base/wallet/statement" },
    @{ Name = "57. Wallet /transactions"; Method = "GET"; Url = "$base/wallet/transactions" },
    @{ Name = "04. Auth /logout"; Method = "POST"; Url = "$base/auth/logout" }
)

Write-Host "`nAuditing Live Route Execution across all modules..." -ForegroundColor Yellow
$passed = 0
$failed = 0

foreach ($t in $tests) {
    try {
        if ($t.Method -eq "GET") {
            $res = Invoke-RestMethod -Uri $t.Url -Method GET -Headers $headers
        } else {
            $jsonBody = if ($t.Body) { ($t.Body | ConvertTo-Json) } else { "{}" }
            $res = Invoke-RestMethod -Uri $t.Url -Method $t.Method -Headers $headers -Body $jsonBody -ContentType 'application/json'
        }
        Write-Host " [PASS 200] $($t.Name)" -ForegroundColor Green
        $passed++
    } catch {
        Write-Host " [FAIL] $($t.Name) : $_" -ForegroundColor Red
        $failed++
    }
}

# Restore active driver
$sendRes2 = Invoke-RestMethod -Uri "$base/auth/send-otp" -Method POST -Body (@{ phoneNumber = '+251924445566' } | ConvertTo-Json) -ContentType 'application/json'
$otp2 = if ($sendRes2.data.debugOtp) { $sendRes2.data.debugOtp } else { '7194' }
$authRes = Invoke-RestMethod -Uri "$base/auth/verify-otp" -Method POST -Body (@{ phoneNumber = '+251924445566'; otp = $otp2 } | ConvertTo-Json) -ContentType 'application/json'
Write-Host "`n----------------------------------------------------------" -ForegroundColor Cyan
Write-Host "AUDIT RESULT: $passed Passed | $failed Failed" -ForegroundColor Cyan
Write-Host "----------------------------------------------------------" -ForegroundColor Cyan
