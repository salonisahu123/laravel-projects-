<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Captain Earnings Statement - {{ $statementNo }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Plus Jakarta Sans', sans-serif; }
        body { background: #f8fafc; color: #1e293b; padding: 32px 16px; }
        .statement-card { max-width: 800px; margin: 0 auto; background: #ffffff; border-radius: 16px; box-shadow: 0 4px 20px -2px rgba(0,0,0,0.08); padding: 40px; border: 1px solid #e2e8f0; }
        .header { display: flex; justify-content: space-between; align-items: flex-start; padding-bottom: 24px; border-bottom: 2px solid #f1f5f9; }
        .brand-logo { display: flex; align-items: center; gap: 12px; }
        .brand-badge { width: 44px; height: 44px; background: #e11d48; color: #fff; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 20px; }
        .brand-name { font-size: 22px; font-weight: 800; color: #0f172a; letter-spacing: -0.5px; }
        .brand-sub { font-size: 11px; text-transform: uppercase; color: #64748b; font-weight: 700; letter-spacing: 1px; }
        .doc-meta { text-align: right; }
        .doc-title { font-size: 18px; font-weight: 800; color: #e11d48; text-transform: uppercase; letter-spacing: 0.5px; }
        .doc-number { font-size: 13px; font-weight: 600; color: #475569; margin-top: 4px; }
        .doc-period { font-size: 12px; color: #64748b; margin-top: 2px; }

        .driver-info { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin: 28px 0; padding: 20px; background: #f8fafc; border-radius: 12px; border: 1px solid #e2e8f0; }
        .info-group label { display: block; font-size: 11px; text-transform: uppercase; font-weight: 700; color: #64748b; margin-bottom: 4px; }
        .info-group p { font-size: 14px; font-weight: 700; color: #0f172a; }

        .metric-cards { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin-bottom: 28px; }
        .metric-box { padding: 16px; border-radius: 12px; background: #f8fafc; border: 1px solid #e2e8f0; text-align: center; }
        .metric-box.highlight { background: #fff1f2; border-color: #fecdd3; }
        .metric-label { font-size: 11px; text-transform: uppercase; font-weight: 700; color: #64748b; }
        .metric-val { font-size: 20px; font-weight: 800; color: #0f172a; margin-top: 6px; }
        .metric-box.highlight .metric-val { color: #e11d48; }

        .table-section { margin-bottom: 28px; }
        .section-title { font-size: 14px; font-weight: 800; color: #0f172a; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 12px; }
        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        th { text-align: left; padding: 10px 12px; background: #f1f5f9; color: #475569; font-weight: 700; text-transform: uppercase; font-size: 11px; }
        td { padding: 12px; border-bottom: 1px solid #f1f5f9; color: #1e293b; }
        td.amount { text-align: right; font-weight: 700; }
        td.amount.credit { color: #16a34a; }
        td.amount.debit { color: #dc2626; }

        .net-payout-box { display: flex; justify-content: space-between; align-items: center; padding: 20px; background: #0f172a; color: #ffffff; border-radius: 12px; margin-bottom: 32px; }
        .payout-title { font-size: 14px; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; color: #94a3b8; }
        .payout-val { font-size: 28px; font-weight: 800; color: #38bdf8; }

        .footer { text-align: center; color: #94a3b8; font-size: 11px; border-top: 1px solid #f1f5f9; padding-top: 20px; line-height: 1.6; }
        .actions-bar { max-width: 800px; margin: 0 auto 20px auto; display: flex; justify-content: flex-end; gap: 12px; }
        .btn { padding: 10px 18px; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: pointer; text-decoration: none; border: none; }
        .btn-print { background: #e11d48; color: #fff; }
        .btn-print:hover { background: #be123c; }

        @media print {
            body { background: #fff; padding: 0; }
            .statement-card { box-shadow: none; border: none; padding: 0; max-width: 100%; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>

    <div class="actions-bar no-print">
        <button class="btn btn-print" onclick="window.print()">🖨️ Print / Save as PDF</button>
    </div>

    <div class="statement-card">
        <!-- Header -->
        <div class="header">
            <div class="brand-logo">
                <div class="brand-badge">E</div>
                <div>
                    <h1 class="brand-name">Etiop Rapido</h1>
                    <p class="brand-sub">Captain Operations Network</p>
                </div>
            </div>
            <div class="doc-meta">
                <h2 class="doc-title">Earnings Statement</h2>
                <p class="doc-number">#{{ $statementNo }}</p>
                <p class="doc-period">Period: {{ $periodLabel }}</p>
            </div>
        </div>

        <!-- Driver Info -->
        <div class="driver-info">
            <div class="info-group">
                <label>Captain Name</label>
                <p>{{ $driver->name }}</p>
            </div>
            <div class="info-group">
                <label>Contact Phone</label>
                <p>{{ $driver->phone }}</p>
            </div>
            <div class="info-group">
                <label>Assigned Vehicle</label>
                <p>{{ $driver->vehicle_type }} ({{ $driver->vehicle_number }})</p>
            </div>
            <div class="info-group">
                <label>License Number</label>
                <p>{{ $driver->license_number }}</p>
            </div>
        </div>

        <!-- Metrics -->
        <div class="metric-cards">
            <div class="metric-box">
                <p class="metric-label">Completed Rides</p>
                <p class="metric-val">{{ $totalTrips }}</p>
            </div>
            <div class="metric-box">
                <p class="metric-label">Online Duty Hours</p>
                <p class="metric-val">{{ $totalOnlineHours }}h</p>
            </div>
            <div class="metric-box highlight">
                <p class="metric-label">Rating Score</p>
                <p class="metric-val">⭐ {{ number_format($driver->rating, 2) }}</p>
            </div>
        </div>

        <!-- Table Breakdown -->
        <div class="table-section">
            <h3 class="section-title">Earnings & Deductions Summary</h3>
            <table>
                <thead>
                    <tr>
                        <th>Description / Category</th>
                        <th>Type</th>
                        <th style="text-align: right;">Amount (ETB)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Gross Fares (Trip & Parcel Deliveries)</td>
                        <td><span style="color: #16a34a; font-weight: 700;">EARNING</span></td>
                        <td class="amount credit">+ {{ number_format($grossEarnings, 2) }}</td>
                    </tr>
                    <tr>
                        <td>Milestone Target Incentive Bonuses</td>
                        <td><span style="color: #16a34a; font-weight: 700;">BONUS</span></td>
                        <td class="amount credit">+ {{ number_format($incentivesEarned, 2) }}</td>
                    </tr>
                    <tr>
                        <td>Rider Tips & Gratuities</td>
                        <td><span style="color: #16a34a; font-weight: 700;">TIPS</span></td>
                        <td class="amount credit">+ {{ number_format($tipsCollected, 2) }}</td>
                    </tr>
                    <tr>
                        <td>Platform Service Commission (15%)</td>
                        <td><span style="color: #dc2626; font-weight: 700;">DEDUCTION</span></td>
                        <td class="amount debit">- {{ number_format($commissionDeducted, 2) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Net Payout -->
        <div class="net-payout-box">
            <div>
                <p class="payout-title">Total Net Payout (Direct Bank Transfer)</p>
                <p style="font-size: 12px; color: #94a3b8; margin-top: 4px;">Dispatched to linked verified bank account</p>
            </div>
            <p class="payout-val">{{ number_format($netPayout, 2) }} ETB</p>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>This is a computer-generated statement and does not require a physical signature.</p>
            <p>Etiop Rapido Technologies PLC • Addis Ababa, Ethiopia • Support: help@etioprapido.com</p>
        </div>
    </div>

</body>
</html>

