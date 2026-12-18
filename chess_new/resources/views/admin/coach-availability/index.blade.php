<body class="">
    <div class="wrapper">
        <x-admin-sidebar />

        <div class="main-panel">
            <!-- Navbar -->
            <x-admin-header />
            <!-- End Navbar -->

            <div class="content">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card main-card">
                            <div class="card-header">
                                <h4 class="card-title mb-1">
                                    <i class="fa fa-calendar-alt mr-2"></i>Coach Availability Dashboard
                                </h4>
                                <p class="text-muted small mb-0">Monitor 24-hour availability timelines and schedule slots for coaches</p>
                            </div>

                            <div class="card-body">
                            
                            <div class="filter-container mb-4">
                                <form method="GET" action="{{ route('admin.coach.availability') }}">
                                    <div class="row align-items-end">
                                        <div class="col-md-4 mb-2">
                                            <label class="font-weight-bold small">Date</label>
                                            <input type="date" name="date" class="form-control" value="{{ $date }}">
                                        </div>
                                        <div class="col-md-4 mb-2">
                                            <label class="font-weight-bold small">Coach</label>
                                            <select name="coach_id" class="form-control">
                                                <option value="all" {{ $selectedCoachId === 'all' ? 'selected' : '' }}>All Coaches</option>
                                                @foreach($coaches as $c)
                                                    <option value="{{ $c->id }}" {{ (string)$selectedCoachId === (string)$c->id ? 'selected' : '' }}>
                                                        {{ $c->full_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-4 mb-2">
                                            <label class="d-none d-md-block" style="visibility: hidden;">&nbsp;</label>
                                            <div class="d-flex" style="gap: 10px;">
                                                <button type="submit" class="btn btn-apply-filter mr-2 flex-grow-1">
                                                    <i class="fa fa-filter mr-1"></i> Filter
                                                </button>
                                                <a href="{{ route('admin.coach.availability') }}" class="btn btn-reset-filter flex-grow-1 text-center">
                                                    <i class="fa fa-undo mr-1"></i> Reset
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>

                            <div class="availability-container">
                                @if($filteredCoaches->isEmpty())
                                    <div class="alert alert-info shadow-sm" style="font-weight: bold;"><i class="fa fa-info-circle"></i> No coaches found for the selected criteria.</div>
                                @else
                                    <div class="table-responsive">
                                        <table class="table unified-table table-bordered table-hover align-middle">
                                            <thead>
                                                <tr>
                                                    <th width="20%">COACH NAME</th>
                                                    <th>
                                                        AVAILABILITY TIMELINE (24 HOURS)
                                                        <div class="d-flex justify-content-between text-muted mt-2" style="font-weight: normal; font-size: 11px;">
                                                            <span>12:00 AM</span>
                                                            <span>03:00 AM</span>
                                                            <span>06:00 AM</span>
                                                            <span>09:00 AM</span>
                                                            <span>12:00 PM</span>
                                                            <span>03:00 PM</span>
                                                            <span>06:00 PM</span>
                                                            <span>09:00 PM</span>
                                                            <span>12:00 AM</span>
                                                        </div>
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($filteredCoaches as $coach)
                                                <tr>
                                                    <td style="font-weight: 700; color: #444;">
                                                        {{ $coach->full_name }}
                                                    </td>
                                                    <td>
                                                        <div class="position-relative w-100 bg-success shadow-sm" style="height: 35px; border-radius: 6px; overflow: hidden;" title="Available">
                                                            {{-- 3-hour vertical guidelines matching the labels above --}}
                                                            @for($h = 12.5; $h < 100; $h += 12.5)
                                                                <div style="position: absolute; left: {{ $h }}%; top: 0; bottom: 0; width: 1px; background: rgba(255,255,255,0.25); pointer-events: none; z-index: 1;"></div>
                                                            @endfor
                                                            @foreach($coach->availabilities as $av)
                                                                @if($av->width_percent > 0)
                                                                    <div class="position-absolute bg-danger h-100" 
                                                                         style="left: {{ $av->left_percent }}%; width: {{ $av->width_percent }}%; border-left: 2px solid #fff; border-right: 2px solid #fff; z-index: 2;"
                                                                         title="Not Available: {{ date('h:i A', strtotime($av->start_time)) }} - {{ date('h:i A', strtotime($av->end_time)) }}">
                                                                    </div>
                                                                @endif
                                                            @endforeach
                                                        </div>
                                                        @if($coach->availabilities->isNotEmpty())
                                                            <div class="mt-2 text-danger" style="font-size: 13px;">
                                                                <strong>Not Available Slots:</strong>
                                                                <ul class="mb-0 pl-3">
                                                                @foreach($coach->availabilities as $av)
                                                                    <li>{{ date('h:i A', strtotime($av->start_time)) }} - {{ date('h:i A', strtotime($av->end_time)) }}
                                                                        @if($av->reason) <span class="text-muted">({{ $av->reason }})</span> @endif
                                                                    </li>
                                                                @endforeach
                                                                </ul>
                                                            </div>
                                                        @endif
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                    
                                    <!-- Pagination Links -->
                                    <div class="d-flex justify-content-end mt-4">
                                        {{ $filteredCoaches->links() }}
                                    </div>

                                    <div class="d-flex mt-4 p-3 rounded" style="background-color: #f8f9fa; border: 1px solid #ddd;">
                                        <div class="d-flex align-items-center" style="margin-right: 30px;">
                                            <div style="width: 22px; height: 22px; background-color: #28a745; border-radius: 4px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); margin-right: 10px;"></div>
                                            <span style="font-weight: 700; color: #28a745;">Available</span>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <div style="width: 22px; height: 22px; background-color: #dc3545; border-radius: 4px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); margin-right: 10px;"></div>
                                            <span style="font-weight: 700; color: #dc3545;">Not Available</span>
                                        </div>
                                    </div>
                                @endif
                            </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <x-admin-footer />
        </div>
    </div>
</body>
