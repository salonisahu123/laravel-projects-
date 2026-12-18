@extends('layouts.master')

@section('content')

<link rel="stylesheet" href="{{ asset('assets/admin/css/sap-export.css') }}">
<link href="https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css" rel="stylesheet">

<div class="sap-export-page">

    <!-- Breadcrumb -->
    <div class="breadcrumb-container">
        <a href="{{ route('report') }}" class="breadcrumb-back">
            <i class="ri-arrow-left-s-line"></i> Reports
        </a>
        <span class="breadcrumb-sep">/</span>
        <span>Salary Reports</span>
        <span class="breadcrumb-sep">/</span>
        <span>SAP Export</span>
    </div>

    <!-- Header -->
    <div class="page-head">
        <div>
            <h4 class="page-title">SAP Export</h4>
        <p class="page-subtitle">
            Export salary details to import in SAP
        </p>
        </div>
        <div>
            <a href="{{ route('report') }}" class="btn-back-reports">
                <i class="ri-arrow-left-line"></i> Back to Reports
            </a>
        </div>
    </div>

    <!-- Form -->
    <form action="{{ route('sap_export.download') }}" method="POST" id="sapExportForm">
        @csrf

        <div class="filter-row">
            <!-- Period Month Picker -->
            <div class="month-box-wrap">
                <label>Period</label>
                <div class="month-action">
                    <button type="button" class="month-btn" id="prevMonth" title="Previous Month">
                        <i class="ri-arrow-left-s-line"></i>
                    </button>

                    <div class="month-display" id="monthDisplay">{{ $monthDisplay }}</div>
                    <input type="hidden" name="month" id="salaryMonth" value="{{ $month }}">

                    <button type="button" class="month-btn" id="nextMonth" title="Next Month">
                        <i class="ri-arrow-right-s-line"></i>
                    </button>
                </div>
            </div>

            <!-- Format Dropdown -->
            <div class="format-box">
                <label>Format</label>
                <select name="format" id="formatSelect">
                    <option value="Excel" selected>Excel</option>
                    <option value="Text">Text</option>
                </select>
            </div>
        </div>

        <!-- Components & Deductions Selection -->
        <div class="component-row">

            <!-- Left Box: Select Components -->
            <div class="component-box">
                <div class="box-header-wrap">
                    <label>Select Components</label>
                    <a href="javascript:void(0)" class="toggle-all-link" id="toggleAllComponents">Select All</a>
                </div>

                <div class="scroll-card">
                    @foreach($components as $comp)
                    <label class="switch-line">
                        <input type="checkbox" name="components[]" value="{{ $comp }}" class="comp-checkbox">
                        <span class="mini-switch"></span>
                        <span class="switch-label">{{ $comp }}</span>
                    </label>
                    @endforeach
                </div>
            </div>

            <!-- Right Box: Deductions -->
            <div class="component-box">
                <div class="box-header-wrap">
                    <label>Deductions</label>
                    <a href="javascript:void(0)" class="toggle-all-link" id="toggleAllDeductions">Select All</a>
                </div>

                <div class="scroll-card">
                    @foreach($deductions as $ded)
                    <label class="switch-line">
                        <input type="checkbox" name="deductions[]" value="{{ $ded }}" class="ded-checkbox">
                        <span class="mini-switch"></span>
                        <span class="switch-label">{{ $ded }}</span>
                    </label>
                    @endforeach
                </div>
            </div>

        </div>

        <!-- Action Button -->
        <div class="action-btn-row">
            <button type="submit" class="download-btn">
                <i class="ri-download-2-line"></i> Download
            </button>
        </div>

        <!-- Info Alert -->
        <div class="info-alert">
            <i class="ri-information-fill"></i>
            <span>Make sure you have updated SAP Mappings in <a href="{{ route('setup') }}" target="_blank">settings <i class="ri-external-link-line"></i></a></span>
        </div>

    </form>

</div>

@endsection

@section('script')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const monthInput = document.getElementById('salaryMonth');
    const monthDisplay = document.getElementById('monthDisplay');

    const months = ['JAN', 'FEB', 'MAR', 'APR', 'MAY', 'JUN', 'JUL', 'AUG', 'SEP', 'OCT', 'NOV', 'DEC'];

    function updateMonthDisplay() {
        if (!monthInput.value) return;
        const parts = monthInput.value.split('-');
        if (parts.length === 2) {
            const y = parts[0];
            const m = parseInt(parts[1], 10) - 1;
            if (m >= 0 && m < 12) {
                monthDisplay.textContent = months[m] + '-' + y;
            }
        }
    }

    document.getElementById('prevMonth').addEventListener('click', function () {
        let parts = monthInput.value.split('-');
        let y = parseInt(parts[0], 10);
        let m = parseInt(parts[1], 10);
        m--;
        if (m < 1) {
            m = 12;
            y--;
        }
        monthInput.value = y + '-' + String(m).padStart(2, '0');
        updateMonthDisplay();
    });

    document.getElementById('nextMonth').addEventListener('click', function () {
        let parts = monthInput.value.split('-');
        let y = parseInt(parts[0], 10);
        let m = parseInt(parts[1], 10);
        m++;
        if (m > 12) {
            m = 1;
            y++;
        }
        monthInput.value = y + '-' + String(m).padStart(2, '0');
        updateMonthDisplay();
    });

    // Toggle All Components
    let allCompChecked = false;
    document.getElementById('toggleAllComponents').addEventListener('click', function () {
        allCompChecked = !allCompChecked;
        document.querySelectorAll('.comp-checkbox').forEach(cb => {
            cb.checked = allCompChecked;
        });
        this.textContent = allCompChecked ? 'Deselect All' : 'Select All';
    });

    // Toggle All Deductions
    let allDedChecked = false;
    document.getElementById('toggleAllDeductions').addEventListener('click', function () {
        allDedChecked = !allDedChecked;
        document.querySelectorAll('.ded-checkbox').forEach(cb => {
            cb.checked = allDedChecked;
        });
        this.textContent = allDedChecked ? 'Deselect All' : 'Select All';
    });
});
</script>
@endsection