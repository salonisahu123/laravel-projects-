<body class="">
    <div class="wrapper">
        <x-admin-sidebar />

        <div class="main-panel">
            <!-- Navbar -->
            <x-admin-header />
            <!-- End Navbar -->

            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
            <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap4.min.css">

            <style>
                /* DataTables custom styling for Schedule Table */
                #scheduleClassesTable_wrapper > .row {
                    margin-left: 0;
                    margin-right: 0;
                }
                #scheduleClassesTable_wrapper > .row > [class*="col-"] {
                    padding-left: 0;
                    padding-right: 0;
                }
                #scheduleClassesTable_wrapper,
                .schedule-table-scroll {
                    width: 100%;
                    min-width: 0;
                }
                .schedule-table-scroll {
                    overflow-x: hidden !important;
                }
                #scheduleClassesTable {
                    width: 100% !important;
                    min-width: 0 !important;
                    table-layout: fixed;
                }
                #scheduleClassesTable th:nth-child(1),
                #scheduleClassesTable td:nth-child(1) { width: 4% !important; }
                #scheduleClassesTable th:nth-child(2),
                #scheduleClassesTable td:nth-child(2) { width: 15% !important; }
                #scheduleClassesTable th:nth-child(3),
                #scheduleClassesTable td:nth-child(3) { width: 15% !important; }
                #scheduleClassesTable th:nth-child(4),
                #scheduleClassesTable td:nth-child(4) { width: 13% !important; }
                #scheduleClassesTable th:nth-child(5),
                #scheduleClassesTable td:nth-child(5) { width: 12% !important; }
                #scheduleClassesTable th:nth-child(6),
                #scheduleClassesTable td:nth-child(6) { width: 10% !important; }
                #scheduleClassesTable th:nth-child(7),
                #scheduleClassesTable td:nth-child(7) { width: 14% !important; }
                #scheduleClassesTable th:nth-child(8),
                #scheduleClassesTable td:nth-child(8) { width: 17% !important; }
                #scheduleClassesTable tbody td:nth-child(2),
                #scheduleClassesTable tbody td:nth-child(8) {
                    white-space: normal;
                    overflow-wrap: anywhere;
                }
                #scheduleClassesTable thead th:nth-child(3),
                #scheduleClassesTable tbody td:nth-child(3) {
                    padding-left: 4px !important;
                    padding-right: 4px !important;
                }
                #scheduleClassesTable tbody td:nth-child(6) .small {
                    display: block;
                    max-width: 100%;
                    white-space: normal;
                    overflow-wrap: anywhere;
                    word-break: break-all;
                }
                .schedule-table .passcode-toggle {
                    display: inline-flex;
                    align-items: flex-start;
                    gap: 5px;
                    max-width: 100%;
                    padding: 3px 5px;
                    border: 1px solid #fed7aa;
                    border-radius: 6px;
                    background: #fff7ed;
                    color: #9a3412;
                    font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
                    font-size: 11px !important;
                    font-weight: 700;
                    line-height: 1.4;
                    text-align: left;
                    cursor: pointer;
                }
                .schedule-table .passcode-toggle i {
                    flex: 0 0 auto;
                    margin-top: 2px;
                    color: #b45309 !important;
                }
                .schedule-table .passcode-value {
                    min-width: 0;
                    overflow-wrap: anywhere;
                    word-break: break-all;
                }
                .schedule-table .passcode-toggle:hover {
                    background: #ffedd5;
                    border-color: #fdba74;
                }
                .schedule-table .passcode-toggle:focus-visible {
                    outline: 2px solid #2563eb;
                    outline-offset: 2px;
                }
                #scheduleClassesTable .batch-badge {
                    max-width: 100%;
                }
                #scheduleClassesTable tbody td:nth-child(8) > span {
                    display: block;
                    white-space: normal;
                    overflow-wrap: anywhere;
                }
                @media (max-width: 991.98px) {
                    .schedule-table-scroll {
                        overflow-x: auto !important;
                        -webkit-overflow-scrolling: touch;
                    }
                    #scheduleClassesTable {
                        min-width: 980px !important;
                    }
                }
                #scheduleClassesTable_wrapper .dataTables_length select {
                    border-radius: 6px;
                    border: 1px solid #cbd5e1;
                    padding: 4px 24px 4px 10px;
                    font-size: 0.85rem;
                    min-width: 64px;
                    height: 32px;
                }
                #scheduleClassesTable_wrapper .dataTables_filter input {
                    border-radius: 6px;
                    border: 1px solid #cbd5e1;
                    padding: 4px 10px;
                    font-size: 0.85rem;
                    margin-left: 6px;
                }
                #scheduleClassesTable_wrapper .pagination .page-item.active .page-link {
                    background-color: #2563eb;
                    border-color: #2563eb;
                }
                #scheduleClassesTable_wrapper .pagination .page-link {
                    border-radius: 6px;
                    margin: 0 2px;
                    color: #475569;
                    font-size: 0.85rem;
                }
                #scheduleClassesTable_wrapper .dataTables_info {
                    font-size: 0.84rem;
                    color: #64748b;
                    padding-top: 10px;
                }
                #scheduleClassesTable_wrapper .dataTables_paginate {
                    padding-top: 8px;
                }

                .schedule-card {
                    border: none;
                    border-radius: 14px;
                    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
                    background: #ffffff;
                }
                .filter-box {
                    background: #f8fafc;
                    border: 1px solid #e2e8f0;
                    border-radius: 12px;
                    padding: 18px 20px;
                    margin-bottom: 22px;
                }
                .filter-label {
                    font-size: 0.75rem;
                    font-weight: 700;
                    text-transform: uppercase;
                    letter-spacing: 0.5px;
                    color: #4a5568;
                    margin-bottom: 5px;
                    display: block;
                }
                .filter-input {
                    height: 38px !important;
                    border-radius: 8px !important;
                    border: 1px solid #cbd5e0 !important;
                    font-size: 0.86rem !important;
                    background-color: #fff !important;
                }
                .table-responsive .schedule-table thead th,
                .schedule-table thead th {
                    font-size: 0.71rem !important;
                    text-transform: uppercase;
                    letter-spacing: 0.4px;
                    font-weight: 700;
                    color: #4a5568;
                    background: #f8fafc;
                    border-top: none;
                    border-bottom: 2px solid #edf2f7;
                    padding: 10px 8px !important;
                    white-space: nowrap;
                }
                .table-responsive .schedule-table tbody td,
                .schedule-table tbody td {
                    padding: 10px 8px !important;
                    vertical-align: middle;
                    font-size: 0.83rem !important;
                    border-bottom: 1px solid #edf2f7;
                }
                .schedule-table .batch-badge {
                    background-color: #e0f2fe;
                    color: #0369a1;
                    border-radius: 6px;
                    font-weight: 600;
                    font-size: 0.76rem;
                    padding: 4px 7px;
                    white-space: normal;
                    text-align: left;
                    line-height: 1.3;
                    display: inline-block;
                    word-break: break-word;
                }
                .coach-avatar {
                    width: 28px;
                    height: 28px;
                    border-radius: 50%;
                    background: #e0f2fe;
                    color: #0284c7;
                    font-weight: 700;
                    font-size: 0.75rem;
                    display: inline-flex;
                    align-items: center;
                    justify-content: center;
                    margin-right: 6px;
                    flex-shrink: 0;
                }
                .badge-today {
                    background-color: #dcfce7;
                    color: #15803d;
                    font-weight: 700;
                    font-size: 0.72rem;
                    padding: 4px 8px;
                    border-radius: 6px;
                }
                .badge-tomorrow {
                    background-color: #dbeafe;
                    color: #1d4ed8;
                    font-weight: 700;
                    font-size: 0.72rem;
                    padding: 4px 8px;
                    border-radius: 6px;
                }
                .badge-future {
                    background-color: #e0e7ff;
                    color: #4338ca;
                    font-weight: 700;
                    font-size: 0.72rem;
                    padding: 4px 8px;
                    border-radius: 6px;
                }
                .badge-past {
                    background-color: #f1f5f9;
                    color: #64748b;
                    font-weight: 600;
                    font-size: 0.72rem;
                    padding: 4px 8px;
                    border-radius: 6px;
                }
                .timeframe-pill {
                    padding: 6px 14px;
                    border-radius: 20px;
                    font-size: 0.82rem;
                    font-weight: 600;
                    text-decoration: none !important;
                    margin-right: 6px;
                    display: inline-block;
                    transition: all 0.2s;
                }
                .timeframe-pill.active {
                    background-color: #2563eb;
                    color: #fff !important;
                    box-shadow: 0 2px 8px rgba(37, 99, 235, 0.3);
                }
                .timeframe-pill:not(.active) {
                    background-color: #f1f5f9;
                    color: #475569;
                }
                .timeframe-pill:not(.active):hover {
                    background-color: #e2e8f0;
                }
                .pulse-dot {
                    display: inline-block;
                    width: 8px;
                    height: 8px;
                    border-radius: 50%;
                    background: #fff;
                    margin-right: 5px;
                    animation: pulseDot 1s infinite;
                }
                @keyframes pulseDot {
                    0% { opacity: .4; transform: scale(.8); }
                    50% { opacity: 1; transform: scale(1.2); }
                    100% { opacity: .4; transform: scale(.8); }
                }
                .btn-start-ready {
                    background: #16a34a !important;
                    color: #fff !important;
                    border: none !important;
                    font-weight: 700;
                }

                /* ====================================================================
                   BUTTON STABILITY: 100% STATIC (ZERO FLOAT / SHADOW / TRANSLATE / JITTER)
                   ==================================================================== */
                /* Global static lockdown: zero transforms, zero box-shadows, zero transitions */
                button,
                .btn,
                a.btn,
                .timeframe-pill,
                .filter-box .btn,
                .schedule-card .btn,
                .schedule-table .btn,
                .schedule-table a.btn,
                .schedule-table button,
                .modal .btn,
                #editScheduleModal .btn,
                #manualScheduleModal .btn,
                #scheduleModal .btn,
                button:hover,
                button:focus,
                button:active,
                .btn:hover,
                .btn:focus,
                .btn:active,
                a.btn:hover,
                a.btn:focus,
                a.btn:active,
                .timeframe-pill:hover,
                .timeframe-pill:focus,
                .timeframe-pill:active,
                .filter-box .btn:hover,
                .filter-box .btn:focus,
                .filter-box .btn:active,
                .schedule-card .btn:hover,
                .schedule-card .btn:focus,
                .schedule-card .btn:active,
                .schedule-table .btn:hover,
                .schedule-table .btn:focus,
                .schedule-table .btn:active,
                .modal .btn:hover,
                .modal .btn:focus,
                .modal .btn:active,
                #editScheduleModal .btn:hover,
                #editScheduleModal .btn:focus,
                #editScheduleModal .btn:active {
                    transform: none !important;
                    -webkit-transform: none !important;
                    -moz-transform: none !important;
                    -ms-transform: none !important;
                    transition: none !important;
                    -webkit-transition: none !important;
                    -moz-transition: none !important;
                    animation: none !important;
                    -webkit-animation: none !important;
                    box-shadow: none !important;
                    -webkit-box-shadow: none !important;
                }

                /* Table cell and layout alignment locks */
                .schedule-table td {
                    vertical-align: middle !important;
                }
                .schedule-table td .btn,
                .schedule-table td a.btn,
                .schedule-table td button {
                    margin-top: 0 !important;
                    margin-bottom: 0 !important;
                    box-sizing: border-box !important;
                    transform: none !important;
                    -webkit-transform: none !important;
                    box-shadow: none !important;
                    -webkit-box-shadow: none !important;
                    transition: none !important;
                    -webkit-transition: none !important;
                }
                .schedule-table td form {
                    display: inline-flex !important;
                    align-items: center !important;
                    margin: 0 !important;
                    padding: 0 !important;
                    vertical-align: middle !important;
                    flex-shrink: 0 !important;
                }
                .schedule-table td .d-inline-flex {
                    display: inline-flex !important;
                    align-items: center !important;
                    justify-content: center !important;
                    vertical-align: middle !important;
                }

                /* Filter & Reset Buttons (Static) */
                .btn-apply-filter,
                .btn-apply-filter:hover,
                .btn-apply-filter:focus,
                .btn-apply-filter:active {
                    background-color: #2563eb !important;
                    color: #ffffff !important;
                    transform: none !important;
                    -webkit-transform: none !important;
                    box-shadow: none !important;
                    -webkit-box-shadow: none !important;
                    transition: none !important;
                }
                .btn-reset-filter,
                .btn-reset-filter:hover,
                .btn-reset-filter:focus,
                .btn-reset-filter:active {
                    background-color: #475569 !important;
                    color: #ffffff !important;
                    transform: none !important;
                    -webkit-transform: none !important;
                    box-shadow: none !important;
                    -webkit-box-shadow: none !important;
                    transition: none !important;
                }

                /* Header Buttons (Static) */
                .schedule-card .card-header .btn-primary,
                .schedule-card .card-header .btn-primary:hover,
                .schedule-card .card-header .btn-primary:focus,
                .schedule-card .card-header .btn-primary:active,
                .schedule-card .card-header .btn-success,
                .schedule-card .card-header .btn-success:hover,
                .schedule-card .card-header .btn-success:focus,
                .schedule-card .card-header .btn-success:active {
                    transform: none !important;
                    -webkit-transform: none !important;
                    box-shadow: none !important;
                    -webkit-box-shadow: none !important;
                    transition: none !important;
                }

                /* Zoom Info: Join button (Static Icon-Only) */
                .schedule-table .btn-zoom-join,
                .schedule-table a.btn-outline-primary {
                    background-color: #eff6ff !important;
                    border: 1px solid #bfdbfe !important;
                    color: #1d4ed8 !important;
                    font-weight: 600 !important;
                    font-size: 0.78rem !important;
                    width: 28px !important;
                    height: 28px !important;
                    min-width: 28px !important;
                    max-width: 28px !important;
                    padding: 0 !important;
                    display: inline-flex !important;
                    align-items: center !important;
                    justify-content: center !important;
                    border-radius: 6px !important;
                    margin: 0 !important;
                    text-decoration: none !important;
                    box-shadow: none !important;
                    -webkit-box-shadow: none !important;
                    transform: none !important;
                    -webkit-transform: none !important;
                    transition: none !important;
                    flex-shrink: 0 !important;
                }
                .schedule-table .btn-zoom-join:hover,
                .schedule-table .btn-zoom-join:focus,
                .schedule-table .btn-zoom-join:active,
                .schedule-table a.btn-outline-primary:hover,
                .schedule-table a.btn-outline-primary:focus,
                .schedule-table a.btn-outline-primary:active {
                    background-color: #2563eb !important;
                    border-color: #2563eb !important;
                    color: #ffffff !important;
                    box-shadow: none !important;
                    -webkit-box-shadow: none !important;
                    transform: none !important;
                    -webkit-transform: none !important;
                    transition: none !important;
                    padding: 0 !important;
                    margin: 0 !important;
                }

                /* Zoom Info: Refresh button (Static Icon-Only) */
                .schedule-table .btn-refresh-zoom,
                .schedule-table button.btn-light.border {
                    background-color: #f8fafc !important;
                    border: 1px solid #cbd5e1 !important;
                    color: #64748b !important;
                    width: 28px !important;
                    height: 28px !important;
                    min-width: 28px !important;
                    max-width: 28px !important;
                    padding: 0 !important;
                    display: inline-flex !important;
                    align-items: center !important;
                    justify-content: center !important;
                    border-radius: 6px !important;
                    margin: 0 !important;
                    box-shadow: none !important;
                    -webkit-box-shadow: none !important;
                    transform: none !important;
                    -webkit-transform: none !important;
                    transition: none !important;
                    flex-shrink: 0 !important;
                }
                .schedule-table .btn-refresh-zoom:hover,
                .schedule-table .btn-refresh-zoom:focus,
                .schedule-table .btn-refresh-zoom:active,
                .schedule-table button.btn-light.border:hover,
                .schedule-table button.btn-light.border:focus,
                .schedule-table button.btn-light.border:active {
                    background-color: #e2e8f0 !important;
                    border-color: #94a3b8 !important;
                    color: #0f172a !important;
                    box-shadow: none !important;
                    -webkit-box-shadow: none !important;
                    transform: none !important;
                    -webkit-transform: none !important;
                    transition: none !important;
                    padding: 0 !important;
                    margin: 0 !important;
                }
                .schedule-table .btn-refresh-zoom:hover i,
                .schedule-table button.btn-light.border:hover i {
                    color: #0f172a !important;
                }

                /* Zoom Info: Generate Link button (Static Icon-Only) */
                .schedule-table .btn-generate-zoom {
                    background-color: #fef3c7 !important;
                    color: #b45309 !important;
                    border: 1px solid #fde68a !important;
                    border-radius: 6px !important;
                    font-size: 0.78rem !important;
                    font-weight: 700 !important;
                    width: 28px !important;
                    height: 28px !important;
                    min-width: 28px !important;
                    max-width: 28px !important;
                    padding: 0 !important;
                    display: inline-flex !important;
                    align-items: center !important;
                    justify-content: center !important;
                    margin: 0 !important;
                    box-shadow: none !important;
                    -webkit-box-shadow: none !important;
                    transform: none !important;
                    -webkit-transform: none !important;
                    transition: none !important;
                    flex-shrink: 0 !important;
                }
                .schedule-table .btn-generate-zoom:hover,
                .schedule-table .btn-generate-zoom:focus,
                .schedule-table .btn-generate-zoom:active {
                    background-color: #fde68a !important;
                    border-color: #fcd34d !important;
                    color: #92400e !important;
                    box-shadow: none !important;
                    -webkit-box-shadow: none !important;
                    transform: none !important;
                    -webkit-transform: none !important;
                    transition: none !important;
                    padding: 0 !important;
                    margin: 0 !important;
                }

                /* Actions: Edit Time button (Static Icon-Only) */
                .schedule-table .editScheduleBtn,
                .schedule-table .btn-info.editScheduleBtn {
                    background-color: #0284c7 !important;
                    border: 1px solid #0284c7 !important;
                    color: #ffffff !important;
                    font-weight: 600 !important;
                    font-size: 0.78rem !important;
                    width: 28px !important;
                    height: 28px !important;
                    min-width: 28px !important;
                    max-width: 28px !important;
                    padding: 0 !important;
                    line-height: 1 !important;
                    display: inline-flex !important;
                    align-items: center !important;
                    justify-content: center !important;
                    border-radius: 6px !important;
                    margin: 0 !important;
                    box-shadow: none !important;
                    -webkit-box-shadow: none !important;
                    transform: none !important;
                    -webkit-transform: none !important;
                    transition: none !important;
                    -webkit-transition: none !important;
                    flex-shrink: 0 !important;
                }
                .schedule-table .editScheduleBtn:hover,
                .schedule-table .btn-info.editScheduleBtn:hover,
                .schedule-table .editScheduleBtn:focus,
                .schedule-table .btn-info.editScheduleBtn:focus,
                .schedule-table .editScheduleBtn:active,
                .schedule-table .btn-info.editScheduleBtn:active {
                    background-color: #0369a1 !important;
                    border-color: #0369a1 !important;
                    color: #ffffff !important;
                    box-shadow: none !important;
                    -webkit-box-shadow: none !important;
                    transform: none !important;
                    -webkit-transform: none !important;
                    transition: none !important;
                    -webkit-transition: none !important;
                    margin: 0 !important;
                    padding: 0 !important;
                }

                /* Actions: Countdown Timer button (Fixed width & Tabular digits prevent horizontal shifting) */
                .schedule-table .countdown-timer {
                    display: inline-flex !important;
                    align-items: center !important;
                    justify-content: center !important;
                    margin: 0 !important;
                    width: 82px !important;
                    min-width: 82px !important;
                    max-width: 82px !important;
                    flex-shrink: 0 !important;
                }
                .schedule-table .countdown-timer .btn {
                    width: 100% !important;
                    min-width: 100% !important;
                    max-width: 100% !important;
                    height: 24px !important;
                    padding: 2px 4px !important;
                    font-size: 0.72rem !important;
                    border-radius: 5px !important;
                    margin: 0 !important;
                    background-color: #1e40af !important;
                    border: 1px solid #1e3a8a !important;
                    color: #ffffff !important;
                    font-weight: 700 !important;
                    opacity: 1 !important;
                    display: inline-flex !important;
                    align-items: center !important;
                    justify-content: center !important;
                    box-shadow: none !important;
                    -webkit-box-shadow: none !important;
                    transform: none !important;
                    -webkit-transform: none !important;
                    transition: none !important;
                    -webkit-transition: none !important;
                    cursor: default !important;
                    font-variant-numeric: tabular-nums !important;
                    font-feature-settings: "tnum" !important;
                    flex-shrink: 0 !important;
                }
                .schedule-table .countdown-timer .btn:hover,
                .schedule-table .countdown-timer .btn:focus,
                .schedule-table .countdown-timer .btn:active {
                    background-color: #1e40af !important;
                    border-color: #1e3a8a !important;
                    color: #ffffff !important;
                    opacity: 1 !important;
                    box-shadow: none !important;
                    -webkit-box-shadow: none !important;
                    transform: none !important;
                    -webkit-transform: none !important;
                    transition: none !important;
                    padding: 2px 4px !important;
                    margin: 0 !important;
                }
                .schedule-table .countdown-timer .timer-text {
                    font-variant-numeric: tabular-nums !important;
                    font-feature-settings: "tnum" !important;
                    display: inline-block !important;
                    min-width: 52px !important;
                    text-align: center !important;
                    letter-spacing: 0.3px !important;
                }

                /* Actions: Start Class button (Static) */
                .schedule-table .btn-start-ready {
                    background-color: #16a34a !important;
                    border: 1px solid #16a34a !important;
                    color: #ffffff !important;
                    font-weight: 700 !important;
                    height: 24px !important;
                    padding: 2px 8px !important;
                    font-size: 0.72rem !important;
                    border-radius: 5px !important;
                    display: inline-flex !important;
                    align-items: center !important;
                    justify-content: center !important;
                    margin: 0 !important;
                    box-shadow: none !important;
                    -webkit-box-shadow: none !important;
                    transform: none !important;
                    -webkit-transform: none !important;
                    transition: none !important;
                    flex-shrink: 0 !important;
                }
                .schedule-table .btn-start-ready:hover,
                .schedule-table .btn-start-ready:focus,
                .schedule-table .btn-start-ready:active {
                    background-color: #15803d !important;
                    border-color: #15803d !important;
                    color: #ffffff !important;
                    box-shadow: none !important;
                    -webkit-box-shadow: none !important;
                    transform: none !important;
                    -webkit-transform: none !important;
                    transition: none !important;
                    padding: 2px 8px !important;
                    margin: 0 !important;
                }

                /* Actions: Cancel Class button (Static Icon-Only) */
                .schedule-table .btn-cancel-class,
                .schedule-table button.btn-outline-danger {
                    width: 28px !important;
                    height: 28px !important;
                    min-width: 28px !important;
                    max-width: 28px !important;
                    padding: 0 !important;
                    display: inline-flex !important;
                    align-items: center !important;
                    justify-content: center !important;
                    border-radius: 6px !important;
                    background-color: #fef2f2 !important;
                    border: 1px solid #fecaca !important;
                    color: #dc2626 !important;
                    margin: 0 !important;
                    box-shadow: none !important;
                    -webkit-box-shadow: none !important;
                    transform: none !important;
                    -webkit-transform: none !important;
                    transition: none !important;
                    flex-shrink: 0 !important;
                }
                .schedule-table .btn-cancel-class:hover,
                .schedule-table .btn-cancel-class:focus,
                .schedule-table .btn-cancel-class:active,
                .schedule-table button.btn-outline-danger:hover,
                .schedule-table button.btn-outline-danger:focus,
                .schedule-table button.btn-outline-danger:active {
                    background-color: #dc2626 !important;
                    border-color: #dc2626 !important;
                    color: #ffffff !important;
                    box-shadow: none !important;
                    -webkit-box-shadow: none !important;
                    transform: none !important;
                    -webkit-transform: none !important;
                    transition: none !important;
                    padding: 0 !important;
                    margin: 0 !important;
                }

                /* Actions: Complete Class button (Static Icon-Only) */
                .schedule-table .btn-admin-complete {
                    background-color: #16a34a !important;
                    border: 1px solid #16a34a !important;
                    color: #ffffff !important;
                    font-weight: 600 !important;
                    font-size: 0.78rem !important;
                    width: 28px !important;
                    height: 28px !important;
                    min-width: 28px !important;
                    max-width: 28px !important;
                    padding: 0 !important;
                    line-height: 1 !important;
                    display: inline-flex !important;
                    align-items: center !important;
                    justify-content: center !important;
                    border-radius: 6px !important;
                    margin: 0 !important;
                    box-shadow: none !important;
                    -webkit-box-shadow: none !important;
                    transform: none !important;
                    -webkit-transform: none !important;
                    transition: none !important;
                    -webkit-transition: none !important;
                    flex-shrink: 0 !important;
                }
                .schedule-table .btn-admin-complete:hover,
                .schedule-table .btn-admin-complete:focus,
                .schedule-table .btn-admin-complete:active {
                    background-color: #15803d !important;
                    border-color: #15803d !important;
                    color: #ffffff !important;
                    box-shadow: none !important;
                    -webkit-box-shadow: none !important;
                    transform: none !important;
                    -webkit-transform: none !important;
                    transition: none !important;
                    -webkit-transition: none !important;
                    margin: 0 !important;
                    padding: 0 !important;
                }

                /* Header: Export Excel Button (Static) */
                .btn-export-excel {
                    background-color: #10b981 !important;
                    border: 1px solid #10b981 !important;
                    color: #ffffff !important;
                    font-weight: 600 !important;
                    font-size: 0.85rem !important;
                    padding: 8px 16px !important;
                    border-radius: 20px !important;
                    box-shadow: none !important;
                    transform: none !important;
                    transition: none !important;
                    display: inline-flex !important;
                    align-items: center !important;
                    justify-content: center !important;
                    text-decoration: none !important;
                }
                .btn-export-excel:hover,
                .btn-export-excel:focus,
                .btn-export-excel:active {
                    background-color: #059669 !important;
                    border-color: #059669 !important;
                    color: #ffffff !important;
                    box-shadow: none !important;
                    transform: none !important;
                    text-decoration: none !important;
                }

                /* Header: Always align buttons to top right */
                .schedule-card .schedule-header-container {
                    display: flex !important;
                    align-items: center !important;
                    justify-content: space-between !important;
                    flex-wrap: nowrap !important;
                    gap: 15px !important;
                }
                .schedule-card .schedule-header-text {
                    min-width: 0 !important;
                    flex: 1 1 auto !important;
                }
                .schedule-card .schedule-header-actions {
                    display: flex !important;
                    align-items: center !important;
                    justify-content: flex-end !important;
                    flex-shrink: 0 !important;
                    margin-left: auto !important;
                    gap: 10px !important;
                }
                @media (max-width: 767px) {
                    .schedule-card .schedule-header-container {
                        flex-wrap: wrap !important;
                    }
                    .schedule-card .schedule-header-actions {
                        width: 100% !important;
                        justify-content: flex-end !important;
                        margin-top: 8px !important;
                    }
                }
            </style>

            <div class="content">
                <div class="row">
                    <div class="col-md-12">

                        <div class="card schedule-card">
                            
                            <!-- Card Header -->
                            <div class="card-header bg-white py-3 border-bottom schedule-header-container">
                                <div class="schedule-header-text">
                                    <h4 class="card-title mb-0 font-weight-bold" style="color: #1e293b; font-size: 1.25rem;">
                                        📅 Scheduled Classes Lineup
                                    </h4>
                                    <small class="text-muted d-block mt-1" style="font-size: 0.84rem; line-height: 1.4;">
                                        View coach class lineups (Today & Future), edit class timings, and sync Zoom meeting times.
                                    </small>
                                </div>
                                <div class="schedule-header-actions">
                                    @if($isAdmin && !$isCoach)
                                    <a href="{{ route('admin.schedule.export_excel', request()->query()) }}" class="btn btn-export-excel" title="Export all scheduled classes to Excel (.xlsx) format">
                                        <i class="fa fa-file-excel-o mr-1"></i> Export Excel
                                    </a>
                                    @endif
                                    @if(!$isCoach)
                                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#adminManualScheduleModal" style="border-radius: 20px; font-weight: 600; font-size: 0.85rem; padding: 8px 18px; box-shadow: none !important; white-space: nowrap;">
                                        <i class="fa fa-plus-circle mr-1"></i> Schedule Special Class
                                    </button>
                                    @endif
                                </div>
                            </div>

                            <div class="card-body p-4">

                                <!-- Alert Messages -->
                                @if(session('success'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius: 10px;">
                                    <i class="fa fa-check-circle mr-2"></i> {{ session('success') }}
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                @endif

                                @if(session('error'))
                                <div class="alert alert-danger alert-dismissible fade show" role="alert" style="border-radius: 10px;">
                                    <i class="fa fa-exclamation-triangle mr-2"></i> {{ session('error') }}
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                @endif

                                <!-- Timeframe Quick Tabs -->
                                <div class="d-flex flex-wrap align-items-center mb-3">
                                    <span class="font-weight-bold text-muted small text-uppercase mr-3">Timeframe:</span>
                                    <a href="{{ route('coach.scheduleClass', array_merge(request()->except('timeframe', 'page'), ['timeframe' => 'today'])) }}" 
                                       class="timeframe-pill {{ ($timeframe ?? 'today') == 'today' ? 'active' : '' }}">
                                        <i class="fa fa-sun-o mr-1"></i> Today Only
                                    </a>
                                    <a href="{{ route('coach.scheduleClass', array_merge(request()->except('timeframe', 'page'), ['timeframe' => 'lineup'])) }}" 
                                       class="timeframe-pill {{ ($timeframe ?? '') == 'lineup' ? 'active' : '' }}">
                                        <i class="fa fa-calendar-check-o mr-1"></i> Today & Future Lineup
                                    </a>
                                    <a href="{{ route('coach.scheduleClass', array_merge(request()->except('timeframe', 'page'), ['timeframe' => 'future'])) }}" 
                                       class="timeframe-pill {{ ($timeframe ?? '') == 'future' ? 'active' : '' }}">
                                        <i class="fa fa-forward mr-1"></i> Future Only
                                    </a>
                                    <a href="{{ route('coach.scheduleClass', array_merge(request()->except('timeframe', 'page'), ['timeframe' => 'past'])) }}" 
                                       class="timeframe-pill {{ ($timeframe ?? '') == 'past' ? 'active' : '' }}">
                                        <i class="fa fa-history mr-1"></i> Past Classes
                                    </a>
                                    <a href="{{ route('coach.scheduleClass', array_merge(request()->except('timeframe', 'page'), ['timeframe' => 'all'])) }}" 
                                       class="timeframe-pill {{ ($timeframe ?? '') == 'all' ? 'active' : '' }}">
                                        <i class="fa fa-list mr-1"></i> All Classes
                                    </a>
                                </div>

                                <!-- Filter Controls Box -->
                                <div class="filter-box">
                                    <form method="GET" action="{{ route('coach.scheduleClass') }}">
                                        <input type="hidden" name="timeframe" value="{{ $timeframe ?? 'today' }}">
                                        <div class="row">
                                            
                                            <!-- Coach Filter (Visible to Admin/Staff) -->
                                            @if(!$isCoach)
                                            <div class="col-lg-3 col-md-6 col-12 mb-3 mb-lg-0">
                                                <label class="filter-label"><i class="fa fa-user mr-1 text-primary"></i> Coach Filter</label>
                                                <select name="coach_id" class="form-control filter-input">
                                                    <option value="">All Coaches</option>
                                                    @foreach($allCoaches as $c)
                                                        <option value="{{ $c->user_id }}" {{ request('coach_id') == $c->user_id ? 'selected' : '' }}>
                                                            {{ $c->full_name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            @endif

                                            <!-- Batch Filter -->
                                            <div class="col-lg-3 col-md-6 col-12 mb-3 mb-lg-0">
                                                <label class="filter-label"><i class="fa fa-cube mr-1 text-info"></i> Batch Filter</label>
                                                <select name="batch_id" class="form-control filter-input">
                                                    <option value="">All Batches</option>
                                                    @foreach($batches as $b)
                                                        <option value="{{ $b->id }}" {{ request('batch_id') == $b->id ? 'selected' : '' }}>
                                                            {{ $b->batch_name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <!-- Specific Date Filter -->
                                            <div class="col-lg-3 col-md-6 col-12 mb-3 mb-lg-0">
                                                <label class="filter-label"><i class="fa fa-calendar mr-1 text-danger"></i> Specific Date</label>
                                                <input type="date" name="date" class="form-control filter-input" value="{{ request('date') }}">
                                            </div>

                                            <!-- Filter Action Buttons -->
                                            <div class="col-lg-3 col-md-6 col-12 d-flex align-items-end">
                                                <div class="d-flex w-100" style="gap: 10px;">
                                                    <button type="submit" class="btn btn-apply-filter flex-grow-1" style="border-radius: 8px !important; margin: 0 !important;">
                                                        <i class="fa fa-filter mr-1"></i> Filter
                                                    </button>
                                                    <a href="{{ route('coach.scheduleClass') }}" class="btn btn-reset-filter flex-grow-1 text-center" style="border-radius: 8px !important; margin: 0 0 0 10px !important;">
                                                        <i class="fa fa-refresh mr-1"></i> Reset
                                                    </a>
                                                </div>
                                            </div>

                                        </div>
                                    </form>
                                </div>

                                <!-- Schedules Table -->
                                <div class="table-responsive schedule-table-scroll">
                                    <table class="table schedule-table table-hover" id="scheduleClassesTable" style="width: 100%;">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Coach</th>
                                                <th class="text-center">Actions</th>
                                                <th>Time & Timer</th>
                                                <th>Date</th>
                                                <th>Status</th>
                                                <th>Batch</th>
                                                <th>Class / Topic</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($schedules as $index => $schedule)
                                            @php
                                                $classDate = \Carbon\Carbon::parse($schedule->schedule_date)->startOfDay();
                                                $today = \Carbon\Carbon::today();
                                                $diffDays = (int) $today->diffInDays($classDate, false);
                                                $isToday = $diffDays === 0;
                                                
                                                $classDateTime = \Carbon\Carbon::parse($schedule->schedule_date . ' ' . $schedule->schedule_time);
                                                $minutesUntilStart = now()->diffInMinutes($classDateTime, false);
                                                
                                                // Coach name resolution
                                                $coachName = $schedule->coach?->full_name ?? $schedule->user?->name ?? 'Unassigned';
                                            @endphp
                                            <tr class="{{ $isToday ? 'table-warning' : '' }}">
                                                <td class="text-muted font-weight-bold">{{ $index + 1 }}</td>
                                                
                                                <!-- Coach Name -->
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="coach-avatar">
                                                            {{ strtoupper(substr($coachName, 0, 1)) }}
                                                        </div>
                                                        <div style="line-height: 1.25;">
                                                            <div class="font-weight-bold text-dark">{{ $coachName }}</div>
                                                            @if($schedule->standbyCoach)
                                                                <small class="text-muted" title="Standby Coach">
                                                                    <i class="fa fa-user-clock text-warning"></i> {{ $schedule->standbyCoach->name }}
                                                                </small>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </td>

                                                <!-- Actions (Icon-only buttons) -->
                                                <td class="text-center" style="white-space: nowrap;">
                                                    <div class="d-inline-flex align-items-center justify-content-center" style="gap: 4px;">

                                                        {{-- Complete Class & Attach Recording Button (Admin & Assigned/Standby Coach) --}}
                                                        @php
                                                            $canCompleteThisClass = !$isCoach || $schedule->user_id == auth()->id() || $schedule->standby_coach_id == auth()->id();
                                                        @endphp
                                                        @if($canCompleteThisClass && $schedule->status != 'completed')
                                                        <button type="button" 
                                                                class="btn btn-sm btn-success btn-admin-complete"
                                                                data-id="{{ $schedule->id }}"
                                                                data-class-name="{{ $schedule->class_name ?? ($schedule->class?->class_name ?? 'Class') }}"
                                                                data-batch-name="{{ $schedule->batch_name ?? ($schedule->batch?->batch_name ?? '—') }}"
                                                                data-coach-name="{{ $schedule->coach?->full_name ?? ($schedule->user?->name ?? '—') }}"
                                                                data-date="{{ \Carbon\Carbon::parse($schedule->schedule_date)->format('d M Y') }}"
                                                                data-time="{{ \Carbon\Carbon::parse($schedule->schedule_time)->format('h:i A') }}"
                                                                data-meeting-id="{{ $schedule->zoom_meeting_id }}"
                                                                title="Complete Class"
                                                                style="width: 28px; height: 28px; padding: 0; display: inline-flex; align-items: center; justify-content: center; border-radius: 6px; font-size: 0.78rem;">
                                                            <i class="fa fa-check-circle"></i>
                                                        </button>
                                                        @endif

                                                        {{-- Edit Date & Time Button (Admin & Coach) --}}
                                                        @if(!$schedule->is_started && $schedule->status != 'completed' && !in_array($schedule->status, ['cancelled_by_coach', 'cancelled_by_student', 'admin_cancelled']))
                                                        <button type="button" 
                                                                class="btn btn-sm btn-info editScheduleBtn"
                                                                data-id="{{ $schedule->id }}"
                                                                data-date="{{ $schedule->schedule_date }}"
                                                                data-time="{{ $schedule->schedule_time }}"
                                                                data-batch="{{ $schedule->batch_id }}"
                                                                data-batch-name="{{ $schedule->batch_name ?? $schedule->batch?->batch_name ?? '—' }}"
                                                                data-class="{{ $schedule->class_id }}"
                                                                data-class-name="{{ $schedule->class_name ?? ($schedule->class?->class_name ?? '—') }}"
                                                                data-coach="{{ $schedule->user_id }}"
                                                                data-standby="{{ $schedule->standby_coach_id }}"
                                                                data-url="{{ $schedule->zoom_start_url }}"
                                                                title="Edit Class Timing"
                                                                style="width: 28px; height: 28px; padding: 0; display: inline-flex; align-items: center; justify-content: center; border-radius: 6px; font-size: 0.78rem;">
                                                            <i class="fa fa-pencil"></i>
                                                        </button>
                                                        @endif

                                                        {{-- Zoom Join / Generate Link --}}
                                                        @if(!empty($schedule->zoom_join_url))
                                                            <a href="{{ $schedule->zoom_join_url }}" target="_blank" class="btn btn-sm btn-outline-primary btn-zoom-join" title="Join Zoom Meeting" style="width: 28px; height: 28px; padding: 0; display: inline-flex; align-items: center; justify-content: center; border-radius: 6px; font-size: 0.78rem;">
                                                                <i class="fa fa-video-camera"></i>
                                                            </a>
                                                            @if(!$isCoach)
                                                                <form action="{{ route('admin.schedule.regenerate_zoom', $schedule->id) }}" method="POST" class="d-inline mb-0" onsubmit="return confirm('Re-generate Zoom link for this class?');">
                                                                    @csrf
                                                                    <button type="submit" class="btn btn-sm btn-light border btn-refresh-zoom text-muted" title="Refresh Zoom Link" style="width: 28px; height: 28px; padding: 0; display: inline-flex; align-items: center; justify-content: center; border-radius: 6px; font-size: 0.78rem;">
                                                                        <i class="fa fa-refresh text-secondary"></i>
                                                                    </button>
                                                                </form>
                                                            @endif
                                                        @else
                                                            <form action="{{ route('admin.schedule.regenerate_zoom', $schedule->id) }}" method="POST" class="d-inline mb-0">
                                                                @csrf
                                                                <button type="submit" class="btn btn-sm btn-warning text-dark btn-generate-zoom" title="Generate Zoom Link" style="width: 28px; height: 28px; padding: 0; display: inline-flex; align-items: center; justify-content: center; border-radius: 6px; font-size: 0.78rem;">
                                                                    <i class="fa fa-refresh"></i>
                                                                </button>
                                                            </form>
                                                        @endif

                                                        {{-- Admin Cancel Button --}}
                                                        @if($schedule->status == 'pending' && !$schedule->is_started && !$isCoach)
                                                        <form action="{{ route('schedule.cancel', $schedule->id) }}" method="POST" class="d-inline mb-0" onsubmit="return confirm('Are you sure you want to cancel this scheduled class?');">
                                                            @csrf
                                                            <button type="submit" class="btn btn-outline-danger btn-sm btn-cancel-class" title="Cancel Class" style="width: 28px; height: 28px; padding: 0; display: inline-flex; align-items: center; justify-content: center; border-radius: 6px; font-size: 0.78rem;">
                                                                <i class="fa fa-times"></i>
                                                            </button>
                                                        </form>
                                                        @endif

                                                    </div>
                                                </td>

                                                <!-- Scheduled Time & Class Timer (Combined Column) -->
                                                <td style="white-space: nowrap;">
                                                    <div>
                                                        <span class="badge badge-light border py-1 px-2 font-weight-bold text-dark" style="font-size: 0.78rem;">
                                                            <i class="fa fa-clock-o mr-1 text-muted"></i> {{ \Carbon\Carbon::parse($schedule->schedule_time)->format('h:i A') }}
                                                        </span>
                                                    </div>
                                                    @if($schedule->status == 'pending' && !$schedule->is_started)
                                                        <div style="margin-top: 4px;">
                                                            @if($minutesUntilStart <= 0)
                                                                <a href="{{ route('coach.classroom', $schedule->id) }}" class="btn btn-start-ready btn-sm" style="font-size: 0.72rem; padding: 2px 8px; border-radius: 5px;">
                                                                    ▶ Start
                                                                </a>
                                                            @else
                                                                <div class="countdown-timer d-inline-block"
                                                                     data-date="{{ \Carbon\Carbon::parse($classDateTime)->toIso8601String() }}"
                                                                     data-url="{{ route('coach.classroom', $schedule->id) }}"
                                                                     data-role="{{ $isCoach ? 'coach' : 'admin' }}">
                                                                    <button type="button" class="btn btn-dark btn-sm" disabled style="font-size: 0.72rem; padding: 2px 7px; border-radius: 5px;">
                                                                        <i class="fa fa-clock-o"></i> <span class="timer-text">--:--:--</span>
                                                                    </button>
                                                                </div>
                                                            @endif
                                                        </div>
                                                    @endif
                                                </td>

                                                <!-- Scheduled Date -->
                                                <td style="white-space: nowrap;">
                                                    <div class="d-flex flex-column align-items-start" style="gap: 3px;">
                                                        <span class="font-weight-bold text-dark" style="font-size: 0.8rem;">{{ $classDate->format('d M Y') }}</span>
                                                        @if($diffDays === 0)
                                                            <span class="badge-today" style="font-size: 0.66rem; padding: 2px 6px;">TODAY</span>
                                                        @elseif($diffDays === 1)
                                                            <span class="badge-tomorrow" style="font-size: 0.66rem; padding: 2px 6px;">TOMORROW</span>
                                                        @elseif($diffDays > 1)
                                                            <span class="badge-future" style="font-size: 0.66rem; padding: 2px 6px;">In {{ $diffDays }} Days</span>
                                                        @elseif($diffDays === -1)
                                                            <span class="badge-past" style="font-size: 0.66rem; padding: 2px 6px;">YESTERDAY</span>
                                                        @else
                                                            <span class="badge-past" style="font-size: 0.66rem; padding: 2px 6px;">{{ abs($diffDays) }} Days Ago</span>
                                                        @endif
                                                    </div>
                                                </td>

                                                <!-- Status -->
                                                <td style="white-space: nowrap;">
                                                    @if($schedule->status == 'completed')
                                                        <span class="badge badge-success py-1 px-2" style="border-radius: 6px; font-size: 0.72rem;">Completed</span>
                                                        @if(!$isCoach && !empty($schedule->zoom_recording_url))
                                                            <div class="mt-1">
                                                                <a href="{{ str_starts_with($schedule->zoom_recording_url, 'http') ? $schedule->zoom_recording_url : url($schedule->zoom_recording_url) }}" class="badge badge-dark py-1 px-2 text-white" style="font-size: 10px; border-radius: 4px; text-decoration: none;" title="Watch Recording">
                                                                    <i class="fa fa-play-circle text-danger mr-1"></i> Recording
                                                                </a>
                                                                @if(!empty($schedule->zoom_recording_password))
                                                                    <div class="small">
                                                                        <button type="button"
                                                                                class="passcode-toggle"
                                                                                data-passcode="{{ $schedule->zoom_recording_password }}"
                                                                                aria-label="Show full recording passcode"
                                                                                aria-haspopup="dialog"
                                                                                title="Click to view the full passcode">
                                                                            <i class="fa fa-key text-warning"></i>
                                                                            <span class="passcode-value">{{ \Illuminate\Support\Str::substr($schedule->zoom_recording_password, 0, 4) }}••••</span>
                                                                        </button>
                                                                    </div>
                                                                @endif
                                                            </div>
                                                        @endif
                                                    @elseif($schedule->status == 'cancelled_by_coach' || $schedule->status == 'cancelled_by_student' || $schedule->status == 'admin_cancelled')
                                                        <span class="badge badge-danger py-1 px-2" style="border-radius: 6px; font-size: 0.72rem;">Cancelled</span>
                                                    @elseif($schedule->is_started)
                                                        <span class="badge badge-primary py-1 px-2" style="border-radius: 6px; font-size: 0.72rem;">
                                                            <span class="pulse-dot"></span> Ongoing
                                                        </span>
                                                    @else
                                                        <span class="badge badge-warning text-dark py-1 px-2" style="border-radius: 6px; font-size: 0.72rem;">Scheduled</span>
                                                    @endif
                                                </td>

                                                <!-- Batch -->
                                                <td style="max-width: 165px;">
                                                    <span class="batch-badge">
                                                        <i class="fa fa-cube mr-1 text-primary"></i>{{ $schedule->batch_name ?? $schedule->batch?->batch_name ?? '—' }}
                                                    </span>
                                                </td>

                                                <!-- Class Topic -->
                                                <td style="line-height: 1.35;">
                                                    <span class="font-weight-bold text-dark" style="font-size: 0.82rem;">{{ $schedule->class_name ?? '—' }}</span>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <!-- ======================================================== -->
            <!-- Edit Schedule & Zoom Timing Modal                        -->
            <!-- ======================================================== -->
            <div class="modal fade" id="editScheduleModal" tabindex="-1" role="dialog" aria-labelledby="editScheduleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                    <div class="modal-content" style="border-radius: 14px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.15);">
                        
                        <div class="modal-header bg-light py-3 border-bottom">
                            <div>
                                <h5 class="modal-title font-weight-bold text-dark mb-0" id="editScheduleModalLabel">
                                    🕒 Edit Class Schedule & Zoom Timing
                                </h5>
                                <small class="text-muted">
                                    Updating Date & Time will automatically synchronize the meeting time on Zoom.
                                </small>
                            </div>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>

                        <form id="editScheduleForm" method="POST">
                            @csrf
                            <div class="modal-body p-4">
                                
                                <div class="alert alert-info py-2 px-3 small mb-3" style="border-radius: 8px;">
                                    <i class="fa fa-info-circle mr-1"></i>
                                    <strong>Zoom Sync:</strong> When you change the Date or Time, the Zoom meeting's scheduled start time will be updated automatically via the Zoom API.
                                </div>

                                <div class="row">
                                    
                                    <!-- Schedule Date -->
                                    <div class="form-group col-md-6 mb-3">
                                        <label for="edit_schedule_date" class="font-weight-bold text-dark">
                                            <i class="fa fa-calendar mr-1 text-primary"></i> Class Date <span class="text-danger">*</span>
                                        </label>
                                        <input type="date" name="schedule_date" id="edit_schedule_date" class="form-control" required style="border-radius: 8px; height: 42px;">
                                    </div>

                                    <!-- Schedule Time -->
                                    <div class="form-group col-md-6 mb-3">
                                        <label for="edit_schedule_time" class="font-weight-bold text-dark">
                                            <i class="fa fa-clock-o mr-1 text-primary"></i> Class Time <span class="text-danger">*</span>
                                        </label>
                                        <input type="time" name="schedule_time" id="edit_schedule_time" class="form-control" required style="border-radius: 8px; height: 42px;">
                                    </div>

                                    <!-- Assigned Coach -->
                                    @if(!$isCoach)
                                    <div class="form-group col-md-6 mb-3">
                                        <label for="edit_coach_user_id" class="font-weight-bold text-dark">
                                            <i class="fa fa-user mr-1 text-info"></i> Assigned Coach
                                        </label>
                                        <select name="coach_user_id" id="edit_coach_user_id" class="form-control" style="border-radius: 8px; height: 42px;">
                                            @foreach($allCoaches as $c)
                                                <option value="{{ $c->user_id }}">{{ $c->full_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    @endif

                                    <!-- Batch -->
                                    @if($isCoach)
                                    <div class="form-group col-md-12 mb-3">
                                        <label for="edit_batch_name_display" class="font-weight-bold text-dark">
                                            <i class="fa fa-cube mr-1 text-info"></i> Batch
                                        </label>
                                        <input type="text" id="edit_batch_name_display" class="form-control" readonly 
                                               style="border-radius: 8px; height: 42px; background-color: #f8fafc; color: #1e293b; font-weight: 600; cursor: not-allowed;" 
                                               placeholder="Batch">
                                        <input type="hidden" name="batch_id" id="edit_batch_id">
                                    </div>
                                    @else
                                    <div class="form-group col-md-6 mb-3">
                                        <label for="edit_batch_id" class="font-weight-bold text-dark">
                                            <i class="fa fa-cube mr-1 text-info"></i> Batch
                                        </label>
                                        <select name="batch_id" id="edit_batch_id" class="form-control" style="border-radius: 8px; height: 42px;">
                                            @foreach($batches as $batch)
                                                <option value="{{ $batch->id }}">{{ $batch->batch_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    @endif

                                    <!-- Class Topic / Selection -->
                                    @if($isCoach)
                                    <div class="form-group col-md-12 mb-3">
                                        <label for="edit_class_name_display" class="font-weight-bold text-dark">
                                            <i class="fa fa-book mr-1 text-secondary"></i> Class Topic
                                        </label>
                                        <input type="text" id="edit_class_name_display" class="form-control" readonly 
                                               style="border-radius: 8px; height: 42px; background-color: #f8fafc; color: #1e293b; font-weight: 600; cursor: not-allowed;" 
                                               placeholder="Class Topic">
                                        <input type="hidden" name="class_id" id="edit_class_id">
                                    </div>
                                    @else
                                    <div class="form-group col-md-12 mb-3">
                                        <label for="edit_class_id" class="font-weight-bold text-dark">
                                            <i class="fa fa-book mr-1 text-secondary"></i> Class Topic
                                        </label>
                                        <select name="class_id" id="edit_class_id" class="form-control" style="border-radius: 8px; height: 42px;">
                                            <option value="0">Default Class Topic</option>
                                            @foreach($classes as $class)
                                                <option value="{{ $class->id }}">{{ $class->class_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    @endif

                                </div>
                            </div>
                            
                            <div class="modal-footer bg-light py-3 border-top">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal" style="border-radius: 8px;">Cancel</button>
                                <button type="submit" class="btn btn-success font-weight-bold" style="border-radius: 8px;">
                                    <i class="fa fa-check mr-1"></i> Update & Sync Zoom
                                </button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>

            <!-- Admin Manual Schedule Special Class Modal -->
            @if(!$isCoach)
            <div class="modal fade" id="adminManualScheduleModal" tabindex="-1" role="dialog" aria-labelledby="adminManualScheduleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                    <div class="modal-content" style="border-radius: 14px; box-shadow: 0 10px 30px rgba(0,0,0,0.15);">
                        <div class="modal-header bg-primary text-white border-bottom py-3" style="border-radius: 14px 14px 0 0;">
                            <div>
                                <h5 class="modal-title font-weight-bold mb-0 text-white" id="adminManualScheduleModalLabel">
                                    <i class="fa fa-calendar-plus-o mr-2"></i> Schedule Special / Manual Class
                                </h5>
                                <small class="text-white-50" style="font-size: 0.82rem;">
                                    Manually create and schedule extra classes for a batch and assign to any coach
                                </small>
                            </div>
                            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close" style="opacity: 0.9;">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <form action="{{ route('admin.schedule.manual_store') }}" method="POST" id="adminManualScheduleForm">
                            @csrf
                            <div class="modal-body p-4">
                                
                                <div class="alert alert-info py-2 px-3 mb-3 d-flex align-items-center" style="border-radius: 8px; font-size: 0.84rem;">
                                    <i class="fa fa-info-circle mr-2 fa-lg"></i>
                                    <div>
                                        Class name automatically follows <code>adm-class-[batch]-[serial]</code> format upon selecting a Batch, and Zoom meeting will be configured.
                                    </div>
                                </div>

                                <div class="row">
                                    <!-- Select Batch -->
                                    <div class="form-group col-md-6 mb-3">
                                        <label class="font-weight-bold text-dark" for="manual_batch_id">
                                            <i class="fa fa-cube mr-1 text-primary"></i> Select Batch <span class="text-danger">*</span>
                                        </label>
                                        <select name="batch_id" id="manual_batch_id" class="form-control" required style="border-radius: 8px; height: 42px;">
                                            <option value="">-- Select Batch --</option>
                                            @foreach($batches as $batch)
                                                <option value="{{ $batch->id }}" data-name="{{ $batch->batch_name }}">{{ $batch->batch_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <!-- Class Name (Non-Editable / Auto-Generated for Recording System Accuracy) -->
                                    <div class="form-group col-md-6 mb-3">
                                        <label class="font-weight-bold text-dark" for="manual_class_name">
                                            <i class="fa fa-lock mr-1 text-secondary"></i> Class Name (Auto-Generated) <span class="text-danger">*</span>
                                        </label>
                                        <div class="input-group">
                                            <input type="text" 
                                                   name="class_name" 
                                                   id="manual_class_name" 
                                                   class="form-control font-weight-bold text-primary" 
                                                   placeholder="Auto-generated: adm-class-[batch]-[serial]" 
                                                   readonly 
                                                   style="border-radius: 8px 0 0 8px; height: 42px; background-color: #f1f5f9; cursor: not-allowed;">
                                            <div class="input-group-append">
                                                <span class="input-group-text bg-light" id="manual_class_name_loading" style="display: none; border-radius: 0 8px 8px 0;">
                                                    <i class="fa fa-spinner fa-spin text-primary"></i>
                                                </span>
                                                <span class="input-group-text bg-light text-muted" id="manual_class_name_lock" style="border-radius: 0 8px 8px 0;" title="Locked for recording sync">
                                                    <i class="fa fa-lock text-muted"></i>
                                                </span>
                                            </div>
                                        </div>
                                        <small class="text-muted" id="manual_class_name_hint">
                                            <i class="fa fa-shield text-info mr-1"></i> Auto-locked in <code>adm-class-[batch]-[serial]</code> format for recording accuracy
                                        </small>
                                    </div>

                                    <!-- Assign Coach -->
                                    <div class="form-group col-md-6 mb-3">
                                        <label class="font-weight-bold text-dark" for="manual_coach_user_id">
                                            <i class="fa fa-user mr-1 text-success"></i> Assigned Coach <span class="text-danger">*</span>
                                        </label>
                                        <select name="coach_user_id" id="manual_coach_user_id" class="form-control" required style="border-radius: 8px; height: 42px;">
                                            <option value="">-- Select Coach --</option>
                                            @foreach($allCoaches as $c)
                                                <option value="{{ $c->user_id }}">{{ $c->full_name }}</option>
                                            @endforeach
                                        </select>
                                        <small class="text-muted" id="manual_coach_hint">Defaults to batch's assigned coach</small>
                                    </div>

                                    <!-- Standby Coach -->
                                    <div class="form-group col-md-6 mb-3">
                                        <label class="font-weight-bold text-dark" for="manual_standby_coach_id">
                                            <i class="fa fa-user-clock mr-1 text-warning"></i> Standby Coach (Optional)
                                        </label>
                                        <select name="standby_coach_id" id="manual_standby_coach_id" class="form-control" style="border-radius: 8px; height: 42px;">
                                            <option value="">-- None / No Standby --</option>
                                            @foreach($coaches as $coach)
                                                <option value="{{ $coach->id }}">{{ $coach->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <!-- Schedule Date -->
                                    <div class="form-group col-md-6 mb-3">
                                        <label class="font-weight-bold text-dark" for="manual_schedule_date">
                                            <i class="fa fa-calendar mr-1 text-danger"></i> Schedule Date <span class="text-danger">*</span>
                                        </label>
                                        <input type="date" 
                                               name="schedule_date" 
                                               id="manual_schedule_date" 
                                               class="form-control" 
                                               required 
                                               value="{{ date('Y-m-d') }}"
                                               style="border-radius: 8px; height: 42px;">
                                    </div>

                                    <!-- Schedule Time -->
                                    <div class="form-group col-md-6 mb-3">
                                        <label class="font-weight-bold text-dark" for="manual_schedule_time">
                                            <i class="fa fa-clock-o mr-1 text-danger"></i> Schedule Time <span class="text-danger">*</span>
                                        </label>
                                        <input type="time" 
                                               name="schedule_time" 
                                               id="manual_schedule_time" 
                                               class="form-control" 
                                               required 
                                               value="{{ date('H:i') }}"
                                               style="border-radius: 8px; height: 42px;">
                                    </div>

                                </div>
                            </div>
                            <div class="modal-footer bg-light py-3 border-top" style="border-radius: 0 0 14px 14px;">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal" style="border-radius: 8px;">Cancel</button>
                                <button type="submit" class="btn btn-primary font-weight-bold px-4" style="border-radius: 8px;">
                                    <i class="fa fa-paper-plane mr-1"></i> Create & Schedule Class
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            @endif

            <!-- Complete Class & Upload Recording Modal (Admin & Coach) -->
            <div class="modal fade" id="adminCompleteClassModal" tabindex="-1" role="dialog" aria-labelledby="adminCompleteClassModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                    <div class="modal-content" style="border-radius: 14px; box-shadow: 0 10px 30px rgba(0,0,0,0.15);">
                        <div class="modal-header bg-success text-white border-bottom py-3" style="border-radius: 14px 14px 0 0;">
                            <div>
                                <h5 class="modal-title font-weight-bold mb-0 text-white" id="adminCompleteClassModalLabel">
                                    <i class="fa fa-check-circle mr-2"></i> {{ $isCoach ? 'Complete Class' : 'Manually Complete Class & Attach Recording' }}
                                </h5>
                                <small class="text-white-50" style="font-size: 0.82rem;">
                                    {{ $isCoach ? 'Mark this scheduled class as Completed.' : 'Mark this scheduled class as Completed and upload an offline recording file or provide a Zoom cloud recording URL.' }}
                                </small>
                            </div>
                            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close" style="opacity: 0.9;">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <form method="POST" id="adminCompleteClassForm" enctype="multipart/form-data">
                            @csrf
                            <div class="modal-body p-4">

                                <!-- Class Details Summary Card -->
                                <div class="p-3 mb-4 rounded" style="background-color: #f1f5f9; border: 1px solid #e2e8f0;">
                                    <div class="row small text-dark">
                                        <div class="col-sm-6 mb-2">
                                            <strong class="text-muted text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.5px;">Class Name:</strong>
                                            <div class="font-weight-bold text-primary" id="complete_modal_class_name">—</div>
                                        </div>
                                        <div class="col-sm-6 mb-2">
                                            <strong class="text-muted text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.5px;">Batch:</strong>
                                            <div class="font-weight-bold" id="complete_modal_batch_name">—</div>
                                        </div>
                                        <div class="col-sm-6 mb-1">
                                            <strong class="text-muted text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.5px;">Coach:</strong>
                                            <div class="font-weight-bold" id="complete_modal_coach_name">—</div>
                                        </div>
                                        <div class="col-sm-6 mb-1">
                                            <strong class="text-muted text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.5px;">Schedule Date & Time:</strong>
                                            <div class="font-weight-bold text-dark" id="complete_modal_datetime">—</div>
                                        </div>
                                        <div class="col-12 mt-2 pt-2 border-top">
                                            <strong class="text-muted text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.5px;">Scheduled Zoom Meeting ID:</strong>
                                            <span class="badge badge-secondary ml-1" id="complete_modal_meeting_id">None Assigned</span>
                                        </div>
                                    </div>
                                </div>

                                @if(!$isCoach)
                                <div class="alert alert-info py-2 px-3 mb-3" style="border-radius: 8px; font-size: 0.84rem;">
                                    <div class="d-flex align-items-center">
                                        <i class="fa fa-magic mr-2 fa-lg text-primary"></i>
                                        <div>
                                            <strong>Automatic Zoom Recording Fetch:</strong> Agar class ke time server band tha ya class kisi aur Zoom meeting me hui, toh meeting ka <strong>Meeting ID</strong> ya <strong>Link</strong> niche daalein. System automatic Zoom se recording download karke attach kar dega!
                                        </div>
                                    </div>
                                </div>

                                <!-- Option A: Video File Upload -->
                                <div class="form-group mb-4">
                                    <label class="font-weight-bold text-dark" for="recording_file">
                                        <i class="fa fa-upload mr-1 text-success"></i> Option 1: Direct Video File Upload (.mp4, .webm, .mkv)
                                    </label>
                                    <div class="custom-file">
                                        <input type="file" 
                                               name="recording_file" 
                                               id="recording_file" 
                                               class="custom-file-input" 
                                               accept="video/mp4,video/webm,video/mkv,video/quicktime,video/x-msvideo">
                                        <label class="custom-file-label" for="recording_file" style="border-radius: 8px; height: 42px; line-height: 28px;">Choose video file...</label>
                                    </div>
                                    <small class="form-text text-muted">
                                        Agar aapke paas recorded file offline save hai, toh yahan se direct upload kar sakte hain.
                                    </small>
                                </div>

                                <div class="text-center my-3 position-relative">
                                    <hr style="border-top: 1px dashed #cbd5e1; margin: 0;">
                                    <span class="badge badge-light px-3 py-1 font-weight-bold text-muted position-absolute" style="top: -12px; left: 50%; transform: translateX(-50%); background-color: #ffffff; border: 1px solid #cbd5e1; font-size: 0.75rem;">
                                        OR
                                    </span>
                                </div>

                                <!-- Option B: Zoom Meeting ID / Link / Recording URL -->
                                <div class="form-group mb-3">
                                    <label class="font-weight-bold text-dark" for="recording_url">
                                        <i class="fa fa-video-camera mr-1 text-primary"></i> Option 2: Zoom Meeting ID / Meeting Link or Cloud Recording URL
                                    </label>
                                    <input type="text" 
                                           name="recording_url" 
                                           id="recording_url" 
                                           class="form-control" 
                                           placeholder="e.g. 84712345678, or https://zoom.us/j/..., or https://zoom.us/rec/share/..." 
                                           style="border-radius: 8px; height: 42px;">
                                    <small class="form-text text-muted">
                                        <i class="fa fa-cloud-download text-success mr-1"></i> Zoom Meeting ID (jaise 84712345678) ya Meeting Link paste karne par system Zoom API se automatic MP4 recording download kar lega.
                                    </small>
                                </div>

                                <!-- Recording Passcode (Optional) -->
                                <div class="form-group mb-2">
                                    <label class="font-weight-bold text-dark" for="recording_password">
                                        <i class="fa fa-key mr-1 text-warning"></i> Recording Passcode (Optional)
                                    </label>
                                    <input type="text" 
                                           name="recording_password" 
                                           id="recording_password" 
                                           class="form-control" 
                                           placeholder="e.g. Pass123 (if required to view Zoom recording)" 
                                           style="border-radius: 8px; height: 42px;">
                                </div>
                                @endif

                            </div>
                            <div class="modal-footer bg-light py-3 border-top" style="border-radius: 0 0 14px 14px;">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal" style="border-radius: 8px;">Cancel</button>
                                <button type="submit" class="btn btn-success font-weight-bold px-4" style="border-radius: 8px;">
                                    <i class="fa fa-check mr-1"></i> Confirm & Complete Class
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="recordingPasscodeModal" tabindex="-1" role="dialog" aria-labelledby="recordingPasscodeModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content" style="border-radius: 12px; border: 0;">
                        <div class="modal-header">
                            <h5 class="modal-title font-weight-bold" id="recordingPasscodeModalLabel">
                                <i class="fa fa-key text-warning mr-2"></i>Recording Passcode
                            </h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <code id="recordingPasscodeValue" class="d-block p-3" style="background: #fff7ed; border: 1px solid #fed7aa; border-radius: 8px; color: #7c2d12; font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; font-size: 1rem; line-height: 1.6; white-space: normal; overflow-wrap: anywhere; word-break: break-all; user-select: all;"></code>
                        </div>
                    </div>
                </div>
            </div>

            <x-admin-footer />
        </div>
    </div>

    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap4.min.js"></script>

    <!-- Scripts -->
    <script>
        $(document).ready(function() {

            // Initialize DataTables with persistent pagination (stateSave: true)
            var scheduleTable = $('#scheduleClassesTable').DataTable({
                pageLength: 10,
                lengthMenu: [10, 25, 50, 100],
                ordering: false, // Keep server query date/time order
                stateSave: true, // Persists page number across reloads/form submissions!
                bStateSave: true,
                autoWidth: false,
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search classes...",
                    lengthMenu: "Show _MENU_ entries",
                    info: "Showing _START_ to _END_ of _TOTAL_ classes",
                    emptyTable: "No scheduled classes found for this timeframe.",
                    zeroRecords: "No matching classes found.",
                    paginate: {
                        previous: "<i class='fa fa-chevron-left'></i>",
                        next: "<i class='fa fa-chevron-right'></i>"
                    }
                }
            });

            // Re-trigger countdown timer when page changes in DataTables
            scheduleTable.on('draw.dt', function() {
                startCountdownTimers();
            });

            $(document).on('click', '.passcode-toggle', function() {
                $('#recordingPasscodeValue').text($(this).attr('data-passcode') || '');
                $('#recordingPasscodeModal').modal('show');
            });

            // Batch selection change listener for Admin Manual Schedule Modal
            $('#manual_batch_id').on('change', function() {
                var batchId = $(this).val();
                if (!batchId) {
                    $('#manual_class_name').val('');
                    $('#manual_class_name_hint').text('Auto-generated upon batch selection');
                    $('#manual_coach_hint').text('Defaults to batch\'s assigned coach');
                    return;
                }

                $('#manual_class_name_loading').show();
                var url = "{{ route('admin.batch.next_manual_class', ['id' => ':id']) }}".replace(':id', batchId);

                $.ajax({
                    url: url,
                    type: 'GET',
                    dataType: 'json',
                    success: function(res) {
                        $('#manual_class_name_loading').hide();
                        if (res.success) {
                            $('#manual_class_name').val(res.suggested_name);
                            $('#manual_class_name_hint').html('<span class="text-success font-weight-bold"><i class="fa fa-check"></i> Suggested format ready (Serial #' + res.serial_number + ')</span>');

                            if (res.default_coach_id) {
                                $('#manual_coach_user_id').val(res.default_coach_id);
                                $('#manual_coach_hint').html('<span class="text-success"><i class="fa fa-check-circle"></i> ' + (res.default_coach_name || 'Assigned Coach') + ' pre-selected</span>');
                            } else {
                                $('#manual_coach_hint').html('<span class="text-warning"><i class="fa fa-exclamation-circle"></i> No default coach assigned to this batch. Please select one.</span>');
                            }
                        }
                    },
                    error: function() {
                        $('#manual_class_name_loading').hide();
                        var selectedText = $('#manual_batch_id option:selected').data('name') || 'Batch';
                        var cleanSlug = selectedText.replace(/[^a-zA-Z0-9]/g, '-').toLowerCase();
                        $('#manual_class_name').val('adm-class-' + cleanSlug + '-1');
                    }
                });
            });

            // Handle Edit Modal trigger
            $(document).on('click', '.editScheduleBtn', function() {
                var id = $(this).data('id');
                var scheduleDate = $(this).data('date');
                var scheduleTime = $(this).data('time');
                var batchId = $(this).data('batch');
                var batchName = $(this).data('batch-name');
                var classId = $(this).data('class');
                var className = $(this).data('class-name');
                var coachId = $(this).data('coach');

                var updateUrl = "{{ route('schedule.update', ['id' => ':id']) }}".replace(':id', id);

                $('#edit_schedule_date').val(scheduleDate);
                $('#edit_schedule_time').val(scheduleTime);
                if (batchId) $('#edit_batch_id').val(batchId);
                if (batchName) {
                    $('#edit_batch_name_display').val(batchName);
                } else if (batchId) {
                    var foundOpt = $('#edit_batch_id option[value="' + batchId + '"]').text();
                    if (foundOpt) $('#edit_batch_name_display').val(foundOpt);
                }
                if (classId !== undefined && classId !== null) $('#edit_class_id').val(classId);
                if (className) {
                    $('#edit_class_name_display').val(className);
                } else if (classId) {
                    var foundClassOpt = $('#edit_class_id option[value="' + classId + '"]').text();
                    if (foundClassOpt) $('#edit_class_name_display').val(foundClassOpt);
                }
                if (coachId) $('#edit_coach_user_id').val(coachId);

                $('#editScheduleForm').attr('action', updateUrl);

                // Show modal safely using jQuery/Bootstrap
                $('#editScheduleModal').modal('show');
            });

            // Handle Admin Complete Class Modal trigger
            $(document).on('click', '.btn-admin-complete', function() {
                var id = $(this).data('id');
                var className = $(this).data('class-name') || '—';
                var batchName = $(this).data('batch-name') || '—';
                var coachName = $(this).data('coach-name') || '—';
                var scheduleDate = $(this).data('date') || '';
                var scheduleTime = $(this).data('time') || '';
                var meetingId = $(this).data('meeting-id') || '';

                $('#complete_modal_class_name').text(className);
                $('#complete_modal_batch_name').text(batchName);
                $('#complete_modal_coach_name').text(coachName);
                $('#complete_modal_datetime').text(scheduleDate + (scheduleTime ? ' at ' + scheduleTime : ''));

                if (meetingId) {
                    $('#complete_modal_meeting_id').text(meetingId).removeClass('badge-secondary').addClass('badge-primary');
                    $('#recording_url').attr('placeholder', 'Leave empty to auto-fetch for ' + meetingId + ', or enter different Meeting ID / Link');
                } else {
                    $('#complete_modal_meeting_id').text('None Assigned').removeClass('badge-primary').addClass('badge-secondary');
                    $('#recording_url').attr('placeholder', 'e.g. 84712345678, or https://zoom.us/j/..., or https://zoom.us/rec/share/...');
                }

                var actionUrl = "{{ route('admin.schedule.complete', ['id' => ':id']) }}".replace(':id', id);
                $('#adminCompleteClassForm').attr('action', actionUrl);
                $('#adminCompleteClassForm')[0].reset();
                $('#adminCompleteClassForm .custom-file-label').text('Choose video file...');

                $('#adminCompleteClassModal').modal('show');
            });

            // Update file input label when file selected
            $(document).on('change', '#recording_file', function(e) {
                var fileName = e.target.files && e.target.files.length ? e.target.files[0].name : 'Choose video file...';
                $(this).next('.custom-file-label').text(fileName);
            });

            // Countdown Timer Logic
            function startCountdownTimers() {
                $('.countdown-timer').each(function() {
                    const el = $(this);
                    if (el.data('timer-started')) return;
                    el.data('timer-started', true);

                    const dateStr = el.data('date');
                    const url = el.data('url');
                    
                    const classDate = new Date(dateStr);
                    
                    const timerInterval = setInterval(function() {
                        const now = new Date();
                        const distance = classDate.getTime() - now.getTime();
                        
                        if (distance <= 0) {
                            clearInterval(timerInterval);
                            el.replaceWith('<a href="' + url + '" class="btn btn-start-ready btn-sm" style="font-size: 0.72rem; padding: 2px 8px; border-radius: 5px;">▶ Start</a>');
                        } else {
                            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                            const seconds = Math.floor((distance % (1000 * 60)) / 1000);
                            
                            const formatted = 
                                String(hours).padStart(2, '0') + ":" + 
                                String(minutes).padStart(2, '0') + ":" + 
                                String(seconds).padStart(2, '0');
                            
                            el.find('.timer-text').text(formatted);
                        }
                    }, 1000);
                });
            }

            startCountdownTimers();
        });
    </script>
</body>