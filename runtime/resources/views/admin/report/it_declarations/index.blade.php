@extends('layouts.master')

@section('content')

<link rel="stylesheet" href="{{ asset('assets/admin/css/it-declarations.css') }}">
<link href="https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css" rel="stylesheet">

<div class="it-declarations-page">

    <!-- Breadcrumb -->
    <div class="breadcrumb-container">
        <a href="{{ route('report') }}" class="breadcrumb-back">
            <i class="ri-arrow-left-s-line"></i> Reports
        </a>
        <span class="breadcrumb-sep">/</span>
        <span>Statutory Reports</span>
        <span class="breadcrumb-sep">/</span>
        <span>Income Tax Declarations</span>
    </div>

    <!-- Header -->
    <div class="page-head">
        <div>
            <h4 class="page-title">Income Tax Declarations</h4>
            <p class="page-subtitle">
                Check income tax declarations by employees for a given financial year.
            </p>
        </div>
        <div>
            <a href="{{ route('report') }}" class="btn-back-reports">
                <i class="ri-arrow-left-line"></i> Back to Reports
            </a>
        </div>
    </div>

    <!-- Filter Form -->
    <form method="GET" action="{{ route('it_declarations') }}" id="itDecForm">
        <div class="filter-row">
            <!-- Location -->
            <div class="filter-box">
                <label>Location</label>
                <select name="location_id" class="form-select">
                    <option value="All">All Locations</option>
                    @foreach($locations as $loc)
                        <option value="{{ $loc->id }}" {{ request('location_id') == $loc->id ? 'selected' : '' }}>
                            {{ $loc->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Financial Year -->
            <div class="filter-box">
                <label>Financial Year</label>
                <select name="financial_year" class="form-select">
                    @foreach($financialYears as $fy)
                        <option value="{{ $fy }}" {{ $selectedFy === $fy ? 'selected' : '' }}>
                            {{ $fy }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Toggle Row -->
        <div class="toggle-row">
            <label class="toggle-switch">
                <input type="checkbox" name="active_only" value="1" {{ $activeOnly ? 'checked' : '' }}>
                <span class="slider"></span>
                <span class="toggle-label">Active Employee Only</span>
            </label>

            <label class="toggle-switch">
                <input type="checkbox" name="exclude_no_declarations" value="1" {{ $excludeNoDeclarations ? 'checked' : '' }}>
                <span class="slider"></span>
                <span class="toggle-label">Exclude records with no declarations</span>
            </label>
        </div>

        <!-- Action Row -->
        <div class="action-row">
            <button type="submit" name="action" value="view" class="action-btn">
                <i class="ri-table-line"></i> View
            </button>

            <button type="submit" name="export" value="excel" class="action-btn">
                <i class="ri-download-2-line"></i> Download
            </button>
        </div>
    </form>

    <!-- Table Wrap -->
    <div class="it-table-wrap">
        <table class="it-table">
            <thead>
                <tr>
                    <th>EMPLOYEE DETAILS</th>
                    <th>LAST UPDATED</th>
                    <th>CHAPTER VI-A</th>
                    <th>RENT PAID</th>
                    <th>TAX REGIME</th>
                    <th style="width: 120px;">DOWNLOAD</th>
                </tr>
            </thead>
            <tbody>
                @if(!$hasSearched)
                    <tr>
                        <td colspan="6" class="empty-cell-text">
                            Click 'View' above to generate report
                        </td>
                    </tr>
                @elseif(count($employees) === 0)
                    <tr>
                        <td colspan="6" class="empty-cell-text">
                            No declaration records found for the selected criteria.
                        </td>
                    </tr>
                @else
                    @foreach($employees as $item)
                        <tr>
                            <td>
                                <div class="emp-name">{{ $item['employee']->first_name }} {{ $item['employee']->last_name }}</div>
                                <div class="emp-sub">
                                    <span class="emp-code">{{ $item['employee']->employee_code }}</span>
                                    @if(!empty($item['department_name']))
                                        <span class="emp-dept">&bull; {{ $item['department_name'] }}</span>
                                    @endif
                                </div>
                            </td>
                            <td>{{ $item['last_updated'] }}</td>
                            <td class="amount-cell">
                                {{ $item['chapter_vi_a'] > 0 ? '₹ ' . number_format($item['chapter_vi_a'], 2) : '0.00' }}
                            </td>
                            <td class="amount-cell">
                                {{ $item['rent_paid'] > 0 ? '₹ ' . number_format($item['rent_paid'], 2) : '0.00' }}
                            </td>
                            <td>
                                <span class="regime-text">{{ $item['regime'] }}</span>
                            </td>
                            <td>
                                <button type="button" class="btn-download-record" title="Download Declaration">
                                    <i class="ri-download-line"></i>
                                </button>
                            </td>
                        </tr>
                    @endforeach
                @endif
            </tbody>
            @if($hasSearched && count($employees) > 0)
            <tfoot>
                <tr class="table-total-row">
                    <td colspan="2" style="font-weight: 700; text-align: right;">TOTAL:</td>
                    <td class="amount-cell" style="font-weight: 700; color: #1e293b;">
                        {{ $totalChapterViA > 0 ? '₹ ' . number_format($totalChapterViA, 2) : '0.00' }}
                    </td>
                    <td class="amount-cell" style="font-weight: 700; color: #1e293b;">
                        {{ $totalRentPaid > 0 ? '₹ ' . number_format($totalRentPaid, 2) : '0.00' }}
                    </td>
                    <td colspan="2"></td>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>

</div>

@endsection
