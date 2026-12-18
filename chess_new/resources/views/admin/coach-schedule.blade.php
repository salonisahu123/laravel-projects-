<body class="">
  <div class="wrapper">
    <x-admin-sidebar />

    <div class="main-panel">
      <!-- Navbar -->
      <x-admin-header />
      <!-- End Navbar -->

      <div class="content coach-schedule-page">
        <div class="row">
          <div class="col-md-12">
            <div class="main-card">

              <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center border-bottom">
                <div>
                  <h4 class="card-title mb-0 font-weight-bold" style="color: #1a202c; font-size: 1.25rem;">
                    📅 Coach Schedule
                  </h4>
                  <p class="card-category text-muted mb-0" style="font-size: 0.85rem;">
                    Manage coach availability, assigned batches and scheduled classes
                  </p>
                </div>
              </div>

              <div class="card-body p-4">

                {{-- ============ DATE NAVIGATION ============ --}}
                <div class="cs-date-nav">

                    <button type="button" class="btn cs-nav-btn" onclick="changeDate(-1)">
                        ‹ Previous Day
                    </button>

                    <button type="button" class="btn cs-nav-btn cs-nav-btn-today" onclick="goToday()">
                        Today
                    </button>

                    <button type="button" class="btn cs-nav-btn" onclick="changeDate(1)">
                        Next Day ›
                    </button>

                    <input
                        type="date"
                        id="datePicker"
                        class="form-control form-control-sm cs-date-input"
                        value="{{ $selectedDate ?? now()->format('Y-m-d') }}"
                        onchange="loadSchedule(this.value)"
                    >

                    <div class="cs-selected-date">
                        <span id="selectedDateText"></span>
                        <span id="todayBadge" class="cs-today-badge" style="display:none;">TODAY</span>
                    </div>

                </div>


                {{-- ============ STATS ============ --}}
                <div class="cs-stats-grid">

                    <div class="card cs-stat-card cs-stat-total">
                        <div class="card-body cs-stat-body d-flex align-items-center justify-content-between">
                            <div>
                                <div class="cs-stat-label">Total Coaches</div>
                                <div class="cs-stat-value" id="totalCoaches">0</div>
                            </div>
                            <div class="cs-stat-icon cs-stat-icon-total">
                                <i class="fa fa-users"></i>
                            </div>
                        </div>
                    </div>

                    <div class="card cs-stat-card cs-stat-available">
                        <div class="card-body cs-stat-body d-flex align-items-center justify-content-between">
                            <div>
                                <div class="cs-stat-label">Available Now</div>
                                <div class="cs-stat-value" id="availableCoaches">0</div>
                            </div>
                            <div class="cs-stat-icon cs-stat-icon-available">
                                <i class="fa fa-circle-check"></i>
                            </div>
                        </div>
                    </div>

                    <div class="card cs-stat-card cs-stat-busy">
                        <div class="card-body cs-stat-body d-flex align-items-center justify-content-between">
                            <div>
                                <div class="cs-stat-label">Busy / Scheduled</div>
                                <div class="cs-stat-value" id="busyCoaches">0</div>
                            </div>
                            <div class="cs-stat-icon cs-stat-icon-busy">
                                <i class="fa fa-calendar-check"></i>
                            </div>
                        </div>
                    </div>

                    <div class="card cs-stat-card cs-stat-unavailable">
                        <div class="card-body cs-stat-body d-flex align-items-center justify-content-between">
                            <div>
                                <div class="cs-stat-label">Unavailable Now</div>
                                <div class="cs-stat-value" id="unavailableCoaches">0</div>
                            </div>
                            <div class="cs-stat-icon cs-stat-icon-unavailable">
                                <i class="fa fa-ban"></i>
                            </div>
                        </div>
                    </div>

                </div>


                {{-- ============ FILTERS ============ --}}
                <div class="cs-filters">

                    <div class="cs-filter-group">
                        <label class="cs-filter-label">Coach</label>
                        <select id="coachFilter" class="form-control cs-coach-select" onchange="loadSchedule(currentDate)">
                            <option value="">All coaches</option>
                            @foreach($coaches as $coach)
                                <option value="{{ $coach->id }}">{{ $coach->full_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="cs-filter-group">
                        <label class="cs-filter-label">Status</label>
                        <div class="cs-status-group">
                            <button type="button" class="btn cs-status-btn active" data-status="all" onclick="setStatusFilter('all', this)">All</button>
                            <button type="button" class="btn cs-status-btn" data-status="scheduled" onclick="setStatusFilter('scheduled', this)">Scheduled</button>
                            <button type="button" class="btn cs-status-btn" data-status="unavailable" onclick="setStatusFilter('unavailable', this)">Unavailable</button>
                            <button type="button" class="btn cs-status-btn" data-status="conflicts" onclick="setStatusFilter('conflicts', this)">Conflicts</button>
                            <button type="button" class="btn cs-status-btn" data-status="cancelled" onclick="setStatusFilter('cancelled', this)">Cancelled</button>
                        </div>
                    </div>

                </div>


                {{-- ============ LEGEND ============ --}}
                <div class="cs-legend">
                    <span class="cs-legend-item"><span class="cs-legend-box cs-legend-available"></span>Available</span>
                    <span class="cs-legend-item"><span class="cs-legend-box cs-legend-scheduled"></span>Scheduled</span>
                    <span class="cs-legend-item"><span class="cs-legend-box cs-legend-unavailable"></span>Unavailable</span>
                    <span class="cs-legend-item"><span class="cs-legend-box cs-legend-conflict"></span>Conflict</span>
                    <span class="cs-legend-item"><span class="cs-legend-box cs-legend-cancelled"></span>Cancelled</span>
                    <span class="cs-legend-item"><span class="cs-legend-box cs-legend-completed"></span>Completed</span>
                </div>


                {{-- ============ CALENDAR ============ --}}
                <div class="cs-calendar-wrapper">
                    <div class="cs-calendar-scroll">
                        <div class="cs-calendar">

                            <div class="cs-time-header">
                                <div class="cs-coach-header">COACH</div>
                                <div class="cs-time-slots" id="timeHeader"></div>
                            </div>

                            <div id="coachRows"></div>

                        </div>
                    </div>
                </div>

              </div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>


{{-- ============ EVENT DETAILS MODAL (scoped, avoids clashing with Bootstrap's own .modal) ============ --}}
<div id="csEventModal" class="cs-modal-overlay" onclick="closeModal(event)">
    <div class="cs-modal card" onclick="event.stopPropagation()">
        <div class="card-body">
            <div id="csModalTitle" class="cs-modal-title">Event Details</div>
            <div id="csModalContent"></div>
            <button class="btn btn-dark w-100 mt-3" onclick="closeEventModal()">Close</button>
        </div>
    </div>
</div>


<style>
    /*
    |--------------------------------------------------------------------------
    | Coach Schedule — scoped styles
    |--------------------------------------------------------------------------
    | Everything below is prefixed with .coach-schedule-page / cs- so it can
    | never collide with the admin theme's own .card, .content, .wrapper etc.
    */

    /* Date navigation row */
    .coach-schedule-page .cs-date-nav {
        display: flex !important;
        align-items: center !important;
        flex-wrap: wrap !important;
        gap: 10px !important;
        margin-bottom: 22px !important;
    }
    .coach-schedule-page .cs-nav-btn {
        height: 38px !important;
        min-height: 38px !important;
        max-height: 38px !important;
        padding: 0 16px !important;
        border-radius: 8px !important;
        font-size: 0.80rem !important;
        font-weight: 700 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.4px !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        box-sizing: border-box !important;
        margin: 0 !important;
        cursor: pointer !important;
        background: #1e1e2f !important;
        border: 1px solid #1e1e2f !important;
        color: #ffffff !important;
        transition: all 0.2s ease !important;
    }
    .coach-schedule-page .cs-nav-btn:hover {
        background: #2b2b42 !important;
        border-color: #2b2b42 !important;
        color: #ffffff !important;
    }
    .coach-schedule-page .cs-nav-btn-today {
        background: #b3976d !important;
        border: 1px solid #b3976d !important;
        color: #ffffff !important;
    }
    .coach-schedule-page .cs-nav-btn-today:hover {
        background: #9d835b !important;
        border-color: #9d835b !important;
        color: #ffffff !important;
    }
    .coach-schedule-page .cs-date-input {
        height: 38px !important;
        min-height: 38px !important;
        max-height: 38px !important;
        max-width: 175px !important;
        padding: 0 12px !important;
        border-radius: 8px !important;
        border: 1px solid #cbd5e0 !important;
        font-size: 0.85rem !important;
        font-weight: 600 !important;
        color: #2d3748 !important;
        background-color: #ffffff !important;
        box-sizing: border-box !important;
        margin: 0 !important;
        display: inline-flex !important;
        align-items: center !important;
    }
    .coach-schedule-page .cs-selected-date {
        margin-left: auto !important;
        display: flex !important;
        align-items: center !important;
        gap: 12px !important;
    }
    .coach-schedule-page .cs-selected-date #selectedDateText {
        font-weight: 700 !important;
        font-size: 1.1rem !important;
        color: #1e293b !important;
        margin: 0 !important;
    }
    .coach-schedule-page .cs-today-badge {
        background: #b3976d !important;
        color: #ffffff !important;
        font-weight: 700 !important;
        padding: 6px 14px !important;
        border-radius: 20px !important;
        font-size: 0.72rem !important;
        letter-spacing: 0.5px !important;
        line-height: 1 !important;
        display: inline-block !important;
    }

    /* Stat cards — plain CSS grid with highlight borders and icons */
    .coach-schedule-page .cs-stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-bottom: 22px;
    }
    .coach-schedule-page .cs-stat-card {
        border: 1px solid #e2e8f0 !important;
        border-left: 4px solid #cbd5e0 !important;
        border-radius: 12px !important;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04) !important;
        background: #ffffff !important;
        margin: 0 !important;
        transition: transform 0.2s ease, box-shadow 0.2s ease !important;
    }
    .coach-schedule-page .cs-stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08) !important;
    }
    .coach-schedule-page .cs-stat-body {
        padding: 16px 20px !important;
    }
    .coach-schedule-page .cs-stat-total       { border-left-color: #2563eb !important; }
    .coach-schedule-page .cs-stat-available   { border-left-color: #16a34a !important; }
    .coach-schedule-page .cs-stat-busy        { border-left-color: #d97706 !important; }
    .coach-schedule-page .cs-stat-unavailable { border-left-color: #dc2626 !important; }

    .coach-schedule-page .cs-stat-label {
        color: #64748b;
        font-size: 11.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .5px;
    }
    .coach-schedule-page .cs-stat-value {
        font-size: 28px;
        font-weight: 700;
        margin-top: 4px;
        color: #1e293b;
        line-height: 1.1;
    }
    .coach-schedule-page .cs-stat-icon {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
        flex-shrink: 0;
    }
    .coach-schedule-page .cs-stat-icon-total {
        background: #eff6ff;
        color: #2563eb;
        border: 1px solid #dbeafe;
    }
    .coach-schedule-page .cs-stat-icon-available {
        background: #f0fdf4;
        color: #16a34a;
        border: 1px solid #dcfce7;
    }
    .coach-schedule-page .cs-stat-icon-busy {
        background: #fffbeb;
        color: #d97706;
        border: 1px solid #fef3c7;
    }
    .coach-schedule-page .cs-stat-icon-unavailable {
        background: #fef2f2;
        color: #dc2626;
        border: 1px solid #fee2e2;
    }

    /* Filters row */
    .coach-schedule-page .cs-filters {
        display: flex !important;
        flex-wrap: wrap !important;
        align-items: flex-end !important;
        gap: 24px !important;
        margin-bottom: 22px !important;
    }
    .coach-schedule-page .cs-filter-group {
        display: flex !important;
        flex-direction: column !important;
        justify-content: flex-end !important;
        margin: 0 !important;
    }
    .coach-schedule-page .cs-filter-label {
        color: #4a5568 !important;
        font-size: 0.75rem !important;
        font-weight: 700 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.5px !important;
        margin-bottom: 8px !important;
        display: block !important;
        line-height: 1.2 !important;
    }
    .coach-schedule-page .cs-coach-select {
        min-width: 240px !important;
        height: 38px !important;
        min-height: 38px !important;
        max-height: 38px !important;
        border-radius: 8px !important;
        border: 1px solid #cbd5e0 !important;
        padding: 0 12px !important;
        font-size: 0.88rem !important;
        color: #2d3748 !important;
        background-color: #ffffff !important;
        box-sizing: border-box !important;
        margin: 0 !important;
    }
    .coach-schedule-page .cs-status-group {
        display: flex !important;
        flex-wrap: wrap !important;
        gap: 8px !important;
        align-items: center !important;
    }

    /* Status filter buttons */
    .coach-schedule-page .cs-status-btn {
        height: 38px !important;
        min-height: 38px !important;
        max-height: 38px !important;
        padding: 0 16px !important;
        border-radius: 8px !important;
        font-size: 0.80rem !important;
        font-weight: 700 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.4px !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        box-sizing: border-box !important;
        margin: 0 !important;
        cursor: pointer !important;
        transition: all 0.2s ease !important;
        background: #f8fafc !important;
        border: 1px solid #cbd5e0 !important;
        color: #475569 !important;
        box-shadow: none !important;
    }
    .coach-schedule-page .cs-status-btn:hover {
        background: #e2e8f0 !important;
        border-color: #94a3b8 !important;
        color: #1e293b !important;
    }
    .coach-schedule-page .cs-status-btn.active {
        background: #1e1e2f !important;
        border: 1px solid #1e1e2f !important;
        color: #ffffff !important;
        box-shadow: 0 2px 8px rgba(30, 30, 47, 0.25) !important;
    }

    /* Legend */
    .coach-schedule-page .cs-legend {
        display: flex;
        flex-wrap: wrap;
        gap: 22px;
        margin-bottom: 20px;
        color: #71809a;
        font-size: 13px;
    }
    .coach-schedule-page .cs-legend-item {
        display: inline-flex;
        align-items: center;
        gap: 7px;
    }
    .coach-schedule-page .cs-legend-box {
        width: 20px;
        height: 11px;
        border-radius: 3px;
        display: inline-block;
    }
    .coach-schedule-page .cs-legend-available   { background: #dff4e9; }
    .coach-schedule-page .cs-legend-scheduled   { background: #4e7fe0; }
    .coach-schedule-page .cs-legend-unavailable { background: #ef8b22; }
    .coach-schedule-page .cs-legend-conflict    { background: #ef8b22; border: 2px solid #df3030; }
    .coach-schedule-page .cs-legend-cancelled   { background: #c8cdd5; }
    .coach-schedule-page .cs-legend-completed   { background: #8963d6; }

    /* Calendar shell */
    .coach-schedule-page .cs-calendar-wrapper {
        background: #fff;
        border: 1px solid #dce3ee;
        border-radius: 12px;
        overflow: hidden;
    }
    .coach-schedule-page .cs-calendar-scroll { overflow-x: auto; }
    .coach-schedule-page .cs-calendar { min-width: 1250px; }

    .coach-schedule-page .cs-time-header {
        display: grid;
        grid-template-columns: 240px 1fr;
        background: #111d31;
        color: #fff;
    }
    .coach-schedule-page .cs-coach-header {
        padding: 14px 18px;
        font-size: 13px;
        font-weight: 700;
    }
    .coach-schedule-page .cs-time-slots {
        display: grid;
        grid-template-columns: repeat(16, 1fr);
    }
    .coach-schedule-page .cs-time-slot {
        text-align: center;
        padding: 14px 4px;
        font-size: 12px;
        font-weight: 600;
        border-left: 1px solid rgba(255,255,255,.08);
    }

    .coach-schedule-page .cs-coach-row {
        display: grid;
        grid-template-columns: 240px 1fr;
        min-height: 96px;
        border-bottom: 1px solid #e5e9ef;
        transition: background .12s ease;
    }
    .coach-schedule-page .cs-coach-row:hover {
        background: #fbfcfe;
    }
    .coach-schedule-page .cs-coach-info {
        padding: 16px 18px;
        background: #fff;
        border-right: 1px solid #e0e5ed;
    }
    .coach-schedule-page .cs-coach-name { font-size: 15px; font-weight: 700; margin-bottom: 5px; }
    .coach-schedule-page .cs-coach-meta { color: #71809a; font-size: 12px; }

    .coach-schedule-page .cs-timeline {
        position: relative;
        min-height: 96px;
        background: #fff;
        overflow: hidden;
    }

    /* Available track: an inset rounded "pill" rather than an edge-to-edge
       block, so rows get breathing room top/bottom and don't feel packed. */
    .coach-schedule-page .cs-availability-bg {
        position: absolute;
        inset: 12px 0;
        background: #e5f6ec;
        border-radius: 8px;
    }

    /* Hour gridlines sit ON TOP of the availability track (not behind it)
       so they stay visible instead of washing out against the green fill. */
    .coach-schedule-page .cs-timeline-grid {
        position: absolute;
        inset: 12px 0;
        display: grid;
        grid-template-columns: repeat(16, 1fr);
        z-index: 1;
    }
    .coach-schedule-page .cs-timeline-cell {
        border-left: 1px solid #bcd6c5;
    }
    .coach-schedule-page .cs-timeline-cell:first-child {
        border-left: none;
    }

    /* Live "now" marker */
    .coach-schedule-page .cs-now-line {
        position: absolute;
        top: 0;
        bottom: 0;
        width: 2px;
        background: #d8b35d;
        z-index: 6;
        pointer-events: none;
    }
    .coach-schedule-page .cs-now-line::before {
        content: "";
        position: absolute;
        top: -4px;
        left: -3px;
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #d8b35d;
    }

    .coach-schedule-page .cs-event {
        position: absolute;
        top: 16px;
        bottom: 16px;
        min-width: 45px;
        border-radius: 7px;
        padding: 8px 10px;
        color: #fff;
        font-size: 12px;
        font-weight: 700;
        overflow: hidden;
        cursor: pointer;
        z-index: 5;
        box-shadow: 0 2px 5px rgba(0,0,0,.08);
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        white-space: nowrap;
        text-overflow: ellipsis;
    }
    .coach-schedule-page .cs-event-scheduled   { background: #4e7fe0; }
    .coach-schedule-page .cs-event-completed   { background: #8963d6; }
    .coach-schedule-page .cs-event-cancelled   { background: #c8cdd5; color: #283140; text-decoration: line-through; }
    .coach-schedule-page .cs-event-unavailable { background: #ef982f; }
    .coach-schedule-page .cs-event-batch       { background: #b9d2e5; }
    .coach-schedule-page .cs-event-conflict    { border: 3px solid #df3030; }
    .coach-schedule-page .cs-event-conflict::after {
        content: "CONFLICT";
        position: absolute;
        top: -1px;
        right: 4px;
        font-size: 8px;
        font-weight: 800;
    }

    .coach-schedule-page .cs-empty-state {
        padding: 40px;
        text-align: center;
        color: #71809a;
        font-size: 15px;
    }

    /* Modal — namespaced so it can't collide with Bootstrap's .modal */
    .cs-modal-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(12,20,35,.55);
        z-index: 9999;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }
    .cs-modal-overlay.show { display: flex; }
    .cs-modal {
        width: 100%;
        max-width: 500px;
        border-radius: 14px;
    }
    .cs-modal-title { font-size: 20px; font-weight: 700; margin-bottom: 16px; }
    .cs-modal-row {
        display: flex;
        justify-content: space-between;
        gap: 20px;
        padding: 10px 0;
        border-bottom: 1px solid #edf0f4;
        font-size: 14px;
    }
    .cs-modal-label { color: #71809a; font-weight: 600; }
    .cs-modal-value { text-align: right; font-weight: 600; }
</style>


<script>

    /*
    |--------------------------------------------------------------------------
    | Configuration
    |--------------------------------------------------------------------------
    */

    const eventsUrl = "{{ route('admin.coach-schedule.events') }}";
    const initialCoaches = @json($coaches);

    let currentDate = "{{ $selectedDate ?? now()->format('Y-m-d') }}";
    let currentStatus = "all";
    let allEvents = [];

    const START_HOUR = 6;
    const END_HOUR = 22;


    function createTimeHeader() {
        const header = document.getElementById('timeHeader');
        header.innerHTML = '';

        for (let hour = START_HOUR; hour < END_HOUR; hour++) {
            const slot = document.createElement('div');
            slot.className = 'cs-time-slot';
            slot.innerText = formatHour(hour);
            header.appendChild(slot);
        }
    }

    function formatHour(hour) {
        if (hour === 0) return '12 AM';
        if (hour === 12) return '12 PM';
        return hour > 12 ? `${hour - 12} PM` : `${hour} AM`;
    }

    function getLocalDateString(date) {
        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');
        return `${year}-${month}-${day}`;
    }

    function parseLocalDate(dateString) {
        const parts = String(dateString).split('-').map(Number);
        return new Date(parts[0], parts[1] - 1, parts[2]);
    }

    function formatDate(dateString) {
        const date = parseLocalDate(dateString);
        return date.toLocaleDateString('en-US', { weekday: 'long', day: '2-digit', month: 'long', year: 'numeric' });
    }

    function isToday(dateString) {
        return dateString === getLocalDateString(new Date());
    }

    function updateDateHeader() {
        document.getElementById('selectedDateText').innerText = formatDate(currentDate);
        document.getElementById('todayBadge').style.display = isToday(currentDate) ? 'inline-block' : 'none';
        document.getElementById('datePicker').value = currentDate;
    }

    function changeDate(days) {
        const date = parseLocalDate(currentDate);
        date.setDate(date.getDate() + days);
        currentDate = getLocalDateString(date);
        loadSchedule(currentDate);
    }

    function goToday() {
        currentDate = getLocalDateString(new Date());
        loadSchedule(currentDate);
    }


    /*
    |--------------------------------------------------------------------------
    | Load Schedule API
    |--------------------------------------------------------------------------
    */

    async function loadSchedule(date) {
        currentDate = date;
        updateDateHeader();

        const coachId = document.getElementById('coachFilter').value;
        const params = new URLSearchParams();
        params.append('date', currentDate);
        if (coachId) params.append('coach_id', coachId);

        try {
            const response = await fetch(`${eventsUrl}?${params.toString()}`, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            if (!response.ok) throw new Error('Failed to load schedule');

            const data = await response.json();
            allEvents = data.events || [];
            renderCalendar(data);

        } catch (error) {
            console.error(error);
            document.getElementById('coachRows').innerHTML = `
                <div class="cs-empty-state">
                    Unable to load coach schedule. Please refresh and try again.
                </div>
            `;
        }
    }


    /*
    |--------------------------------------------------------------------------
    | Render Calendar
    |--------------------------------------------------------------------------
    */

    function renderCalendar(data) {
        updateStats(data);

        const rows = document.getElementById('coachRows');
        rows.innerHTML = '';

        let coaches = data.coaches || [];

        // Fall back to the Blade-supplied coach list if the API doesn't return one.
        if (!coaches.length) {
            const selectedCoach = document.getElementById('coachFilter').value;

            initialCoaches.forEach(coach => {
                if (!selectedCoach || String(coach.id) === String(selectedCoach)) {
                    coaches.push(coach);
                }
            });
        }

        if (!coaches.length) {
            rows.innerHTML = `<div class="cs-empty-state">No coaches found.</div>`;
            return;
        }

        coaches.forEach(coach => {
            const coachEvents = allEvents.filter(event => String(event.coach_id) === String(coach.id));
            const filteredEvents = coachEvents.filter(eventPassesFilter);
            rows.appendChild(createCoachRow(coach, filteredEvents));
        });
    }


    function createCoachRow(coach, events) {
        const row = document.createElement('div');
        row.className = 'cs-coach-row';

        const info = document.createElement('div');
        info.className = 'cs-coach-info';

        const rating = coach.rating ? `Rating ${coach.rating}` : 'Coach';

        info.innerHTML = `
            <div class="cs-coach-name">${escapeHtml(coach.full_name || 'Unknown Coach')}</div>
            <div class="cs-coach-meta">${escapeHtml(rating)}</div>
        `;

        const timeline = document.createElement('div');
        timeline.className = 'cs-timeline';

        const availability = document.createElement('div');
        availability.className = 'cs-availability-bg';
        timeline.appendChild(availability);

        const grid = document.createElement('div');
        grid.className = 'cs-timeline-grid';
        for (let i = 0; i < END_HOUR - START_HOUR; i++) {
            const cell = document.createElement('div');
            cell.className = 'cs-timeline-cell';
            grid.appendChild(cell);
        }
        timeline.appendChild(grid);

        events.forEach(event => {
            timeline.appendChild(createEventElement(event, events));
        });

        const nowLine = createNowLine();
        if (nowLine) timeline.appendChild(nowLine);

        row.appendChild(info);
        row.appendChild(timeline);

        return row;
    }


    // The API's `type` field is the RECORD kind ("schedule" / "availability"),
    // not the display status. The actual status/color comes from
    // `color_type` (preferred — the backend built this specifically for
    // coloring) or `status` as a fallback. `type` is kept as a last resort
    // only in case some other endpoint doesn't send those fields.
    function getEventKind(event) {
        const raw = event.color_type || event.status || event.type || '';
        return String(raw).toLowerCase().trim();
    }


    function createEventElement(event, coachEvents) {
        const element = document.createElement('div');

        let type = getEventKind(event);
        let className = 'cs-event ';

        // The backend already computes conflicts (an unavailable period that
        // overlaps a real scheduled class) and sends status/color_type
        // "conflict" directly — so we just trust that instead of
        // re-deriving it here.
        const conflict = type === 'conflict';

        if (type === 'scheduled') className += 'cs-event-scheduled';
        else if (type === 'completed') className += 'cs-event-completed';
        else if (type === 'cancelled') className += 'cs-event-cancelled';
        else if (type === 'unavailable') className += 'cs-event-unavailable';
        else if (type === 'conflict') className += 'cs-event-unavailable';
        else if (type === 'batch_assigned' || type === 'batch') className += 'cs-event-batch';
        else className += 'cs-event-scheduled';

        if (conflict) {
            className += ' cs-event-conflict';
            event.is_conflict = true;
        }

        element.className = className;

        const start = timeToMinutes(event.start_time);
        let end = timeToMinutes(event.end_time);

        // Real schedules only have a start time in some cases — default to a 1 hour block.
        // (Note: checking `end === null` rather than `!end`, so a legitimate midnight
        // end time of "00:00" — which parses to 0 minutes — isn't treated as "missing".)
        if (end === null || end <= start) {
            end = start + 60;
        }

        const totalMinutes = (END_HOUR - START_HOUR) * 60;
        let left = ((start - START_HOUR * 60) / totalMinutes) * 100;
        let width = ((end - start) / totalMinutes) * 100;

        left = Math.max(0, left);
        width = Math.max(1, width);

        element.style.left = `${left}%`;
        element.style.width = `${width}%`;

        let title = event.title || event.batch_name || event.class_name || event.status_label || 'Event';
        if (conflict) title += ' · Conflict';
        element.innerText = title;

        element.onclick = () => showEventDetails(event);

        return element;
    }


    function createNowLine() {
        if (!isToday(currentDate)) return null;

        const now = new Date();
        const nowMinutes = now.getHours() * 60 + now.getMinutes();

        const startMinutes = START_HOUR * 60;
        const endMinutes = END_HOUR * 60;
        if (nowMinutes < startMinutes || nowMinutes > endMinutes) return null;

        const totalMinutes = endMinutes - startMinutes;
        const left = ((nowMinutes - startMinutes) / totalMinutes) * 100;

        const line = document.createElement('div');
        line.className = 'cs-now-line';
        line.style.left = `${left}%`;
        line.title = 'Now';

        return line;
    }


    function timeToMinutes(time) {
        if (!time) return null;
        const parts = String(time).split(':');
        if (parts.length < 2) return null;
        return parseInt(parts[0], 10) * 60 + parseInt(parts[1], 10);
    }


    function setStatusFilter(status, button) {
        currentStatus = status;

        document.querySelectorAll('.cs-status-btn').forEach(btn => {
            btn.classList.remove('active');
        });

        button.classList.add('active');

        loadSchedule(currentDate);
    }


    function eventPassesFilter(event) {
        if (currentStatus === 'all') return true;

        const kind = getEventKind(event);

        if (currentStatus === 'scheduled') {
            return kind === 'scheduled' || kind === 'batch_assigned' || kind === 'batch';
        }
        if (currentStatus === 'unavailable') {
            return kind === 'unavailable';
        }
        if (currentStatus === 'cancelled') {
            return kind === 'cancelled';
        }
        if (currentStatus === 'conflicts') {
            return kind === 'conflict';
        }

        return true;
    }


    /*
    |--------------------------------------------------------------------------
    | Stats
    |--------------------------------------------------------------------------
    */

    function updateStats(data) {
        const coaches = data.coaches && data.coaches.length ? data.coaches : initialCoaches;
        const total = coaches.length;

        const busyIds = new Set();
        const unavailableIds = new Set();

        allEvents.forEach(event => {
            if (!event.coach_id) return;

            const kind = getEventKind(event);

            if (kind === 'scheduled' || kind === 'batch_assigned' || kind === 'batch') {
                busyIds.add(String(event.coach_id));
            }
            if (kind === 'unavailable') {
                unavailableIds.add(String(event.coach_id));
            }
        });

        document.getElementById('totalCoaches').innerText = total;
        document.getElementById('busyCoaches').innerText = busyIds.size;
        document.getElementById('unavailableCoaches').innerText = unavailableIds.size;

        const available = Math.max(0, total - unavailableIds.size - busyIds.size);
        document.getElementById('availableCoaches').innerText = available;
    }


    /*
    |--------------------------------------------------------------------------
    | Event Modal
    |--------------------------------------------------------------------------
    */

    function showEventDetails(event) {
        document.getElementById('csModalTitle').innerText = event.title || event.batch_name || event.status_label || 'Schedule Details';

        const status = event.status_label || event.status || getEventKind(event) || '-';
        const timeRange = event.end_time
            ? `${escapeHtml(event.start_time || '-')} - ${escapeHtml(event.end_time)}`
            : `${escapeHtml(event.start_time || '-')} (1 hour, no end time set)`;

        let html = `
            <div class="cs-modal-row">
                <span class="cs-modal-label">Coach</span>
                <span class="cs-modal-value">${escapeHtml(event.coach_name || '-')}</span>
            </div>
            <div class="cs-modal-row">
                <span class="cs-modal-label">Batch</span>
                <span class="cs-modal-value">${escapeHtml(event.batch_name || '-')}</span>
            </div>
            <div class="cs-modal-row">
                <span class="cs-modal-label">Date</span>
                <span class="cs-modal-value">${escapeHtml(event.date || currentDate)}</span>
            </div>
            <div class="cs-modal-row">
                <span class="cs-modal-label">Time</span>
                <span class="cs-modal-value">${timeRange}</span>
            </div>
            <div class="cs-modal-row">
                <span class="cs-modal-label">Status</span>
                <span class="cs-modal-value">${escapeHtml(status)}</span>
            </div>
        `;

        if (event.class_name) {
            html += `
                <div class="cs-modal-row">
                    <span class="cs-modal-label">Class</span>
                    <span class="cs-modal-value">${escapeHtml(event.class_name)}</span>
                </div>
            `;
        }

        // Zoom details — only present on scheduled classes.
        if (event.zoom) {
            html += `
                <div class="cs-modal-row">
                    <span class="cs-modal-label">Zoom Meeting ID</span>
                    <span class="cs-modal-value">${escapeHtml(event.zoom.meeting_id || '-')}</span>
                </div>
                <div class="cs-modal-row">
                    <span class="cs-modal-label">Recording</span>
                    <span class="cs-modal-value">${event.zoom.recording_url ? `<a href="${escapeHtml(event.zoom.recording_url)}" target="_blank" rel="noopener">View recording</a>` : 'Not available'}</span>
                </div>
            `;
        }

        html += `
            <div class="cs-modal-row">
                <span class="cs-modal-label">Class Started</span>
                <span class="cs-modal-value">${event.is_started ? escapeHtml(event.started_at || 'Yes') : 'Not started yet'}</span>
            </div>
        `;

        // standby_coach can come through as an object ({name}/{full_name}) or a plain string.
        const standbyName = event.standby_coach && typeof event.standby_coach === 'object'
            ? (event.standby_coach.full_name || event.standby_coach.name)
            : event.standby_coach;

        if (standbyName) {
            html += `
                <div class="cs-modal-row">
                    <span class="cs-modal-label">Standby Coach</span>
                    <span class="cs-modal-value">${escapeHtml(standbyName)}</span>
                </div>
            `;
        }

        if (event.reason) {
            html += `
                <div class="cs-modal-row">
                    <span class="cs-modal-label">Reason</span>
                    <span class="cs-modal-value">${escapeHtml(event.reason)}</span>
                </div>
            `;
        }

        if (event.is_conflict) {
            html += `
                <div class="cs-modal-row">
                    <span class="cs-modal-label">Warning</span>
                    <span class="cs-modal-value" style="color:#df3030;">Coach has overlapping unavailable time</span>
                </div>
            `;
        }

        document.getElementById('csModalContent').innerHTML = html;

        // Join URL gets its own action button rather than a text row, since it's clickable.
        const existingJoinBtn = document.getElementById('csJoinBtn');
        if (existingJoinBtn) existingJoinBtn.remove();

        if (event.zoom && event.zoom.join_url) {
            const joinBtn = document.createElement('a');
            joinBtn.id = 'csJoinBtn';
            joinBtn.href = event.zoom.join_url;
            joinBtn.target = '_blank';
            joinBtn.rel = 'noopener';
            joinBtn.className = 'btn btn-sm btn-dark';
            joinBtn.style.marginTop = '12px';
            joinBtn.style.display = 'block';
            joinBtn.style.textAlign = 'center';
            joinBtn.innerText = 'Open Join URL';
            document.getElementById('csModalContent').appendChild(joinBtn);
        }

        document.getElementById('csEventModal').classList.add('show');
    }

    function closeEventModal() {
        document.getElementById('csEventModal').classList.remove('show');
    }

    function closeModal(event) {
        if (event.target.id === 'csEventModal') closeEventModal();
    }


    function escapeHtml(value) {
        if (value === null || value === undefined) return '';
        return String(value)
            .replaceAll('&', '&amp;')
            .replaceAll('<', '&lt;')
            .replaceAll('>', '&gt;')
            .replaceAll('"', '&quot;')
            .replaceAll("'", '&#039;');
    }


    document.addEventListener('DOMContentLoaded', function () {
        createTimeHeader();
        updateDateHeader();
        loadSchedule(currentDate);
    });

</script>