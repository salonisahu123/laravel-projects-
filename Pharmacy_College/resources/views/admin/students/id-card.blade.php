<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student ID Card | {{ $student->enrollment_no }}</title>
  <link rel="stylesheet" href="{{ asset('css/design-tokens.css') }}">
  <style>
    body { font-family: var(--font-sans); background: var(--color-bg-page); display: flex; flex-direction: column; align-items: center; justify-content: center; min-height: 100vh; margin: 0; color: var(--color-text-body); }
    .id-card { width: 350px; background: var(--color-bg-surface); border-radius: var(--radius-lg); overflow: hidden; box-shadow: var(--shadow-lg); border: 1px solid var(--color-border-strong); }
    .id-head { background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-primary-dark) 100%); color: var(--color-text-inverse); padding: 14px var(--space-4); display: flex; align-items: center; gap: 10px; border-bottom: 4px solid var(--color-accent); }
    .id-head img { width: 42px; height: 42px; background: var(--color-bg-surface); border-radius: 6px; padding: 2px; }
    .id-head h4 { margin: 0; font-family: var(--font-heading); font-size: 0.92rem; color: var(--color-text-inverse); }
    .id-head small { font-size: 0.72rem; color: var(--color-accent); font-weight: var(--fw-semibold); }
    .id-body { padding: 18px; text-align: center; }
    .id-body h3 { margin: 4px 0; font-family: var(--font-heading); color: var(--color-primary-dark); }
    .id-meta { text-align: left; font-size: 0.85rem; margin: 14px 0; line-height: var(--lh-relaxed); color: var(--color-text-body); }
    .barcode-box { background: var(--color-bg-subtle); border: 1px dashed var(--color-primary); padding: 10px; border-radius: var(--radius-sm); }
    .print-btn { margin-top: 18px; padding: 9px 18px; border: none; background: var(--color-primary); color: var(--color-text-inverse); border-radius: var(--radius-sm); font-weight: var(--fw-bold); cursor: pointer; transition: background var(--transition-fast); }
    .print-btn:hover { background: var(--color-primary-dark); }
    @media print { .print-btn { display: none; } body { background: var(--color-bg-surface); } }
  </style>
  <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"></script>
</head>
<body>
  <div class="id-card">
    <div class="id-head">
      <img src="{{ asset('assets/pharmacy_logo.png') }}" alt="Logo">
      <div>
        <h4>PIMR Bhopal — Dept. of Pharmacy</h4>
        <small>PCI Approved &bull; RGPV Affiliated</small>
      </div>
    </div>
    <div class="id-body">
      <h3>{{ $student->name }}</h3>
      <span style="background:#e0f2fe; color:#0369a1; padding:3px 10px; border-radius:999px; font-size:0.78rem; font-weight:700;">
        {{ $student->course->short_name ?? '' }} &bull; Sem {{ $student->current_semester }}
      </span>
      <div class="id-meta">
        <div><strong>Enrollment No:</strong> {{ $student->enrollment_no }}</div>
        <div><strong>Batch:</strong> {{ $student->batch->batch_name ?? '-' }}</div>
        <div><strong>RGPV Roll No:</strong> {{ $student->university_roll_no ?? 'Pending' }}</div>
        <div><strong>Mobile:</strong> {{ $student->phone }}</div>
      </div>
      <div class="barcode-box">
        <svg id="studentBarcode"></svg>
      </div>
    </div>
  </div>
  <button class="print-btn" onclick="window.print()">Print Student ID Card</button>
  <script>
    JsBarcode("#studentBarcode", "{{ $student->barcode }}", {
      format: "CODE128",
      width: 1.6,
      height: 45,
      displayValue: true,
      fontSize: 12
    });
  </script>
</body>
</html>
