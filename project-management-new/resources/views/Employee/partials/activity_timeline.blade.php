@php
    $groupedActivities = $activities->groupBy(function($item) {
        return $item->created_at ? $item->created_at->format('Y-m-d') : 'unknown';
    });
@endphp

@if($activities->count() > 0)
<div class="activity-timeline-wrapper position-relative">
    <div class="timeline-vertical-line position-absolute top-0 bottom-0" style="left: 20px; width: 2px; background: #e2e8f0; z-index: 1;"></div>

    @foreach($groupedActivities as $dateStr => $dayActs)
        @php
            if ($dateStr !== 'unknown') {
                $cDate = \Carbon\Carbon::parse($dateStr);
                if ($cDate->isToday()) {
                    $dateTitle = 'Today, ' . $cDate->format('d M Y');
                    $dateBadgeClass = 'bg-primary text-white';
                } elseif ($cDate->isYesterday()) {
                    $dateTitle = 'Yesterday, ' . $cDate->format('d M Y');
                    $dateBadgeClass = 'bg-secondary text-white';
                } else {
                    $dateTitle = $cDate->format('l, d M Y');
                    $dateBadgeClass = 'bg-light text-dark border';
                }
            } else {
                $dateTitle = 'Undated Logs';
                $dateBadgeClass = 'bg-light text-dark border';
            }
        @endphp

        {{-- Date Group Sticky Header --}}
        <div class="d-flex align-items-center mb-3 mt-4 first:mt-0" style="position: relative; z-index: 2;">
            <div class="d-flex align-items-center justify-content-center bg-white rounded-circle shadow-sm border" style="width: 42px; height: 42px; margin-right: 12px; border-color: #cbd5e1 !important;">
                <i class="ri-calendar-check-line text-primary fs-5"></i>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="badge {{ $dateBadgeClass }} px-3 py-2 fw-semibold fs-7 shadow-xs">
                    {{ $dateTitle }}
                </span>
                <span class="badge bg-light text-muted border px-2 py-1" style="font-size: 11px;">
                    {{ $dayActs->count() }} {{ \Illuminate\Support\Str::plural('action', $dayActs->count()) }}
                </span>
            </div>
        </div>

        {{-- Activity Items in Date Group --}}
        <div class="timeline-items-group ms-4 ps-3 pb-2" style="border-left: 2px solid transparent;">
            @foreach($dayActs as $act)
                @php
                    $table = strtolower($act->table_name ?? 'general');
                    $op = strtolower($act->operation ?? 'action');

                    // Module icon & colors
                    $moduleIcon = 'ri-record-circle-line';
                    $moduleColor = 'secondary';
                    $moduleLabel = ucfirst($table);
                    $recordUrl = null;

                    if (in_array($table, ['task', 'tasks'])) {
                        $moduleIcon = 'ri-task-line';
                        $moduleColor = 'primary';
                        $moduleLabel = 'Task';
                    } elseif (in_array($table, ['project', 'projects'])) {
                        $moduleIcon = 'ri-folder-shared-line';
                        $moduleColor = 'info';
                        $moduleLabel = 'Project';
                        if ($act->table_id) {
                            $recordUrl = route('projects.show', $act->table_id);
                        }
                    } elseif (in_array($table, ['timesheet', 'timesheets'])) {
                        $moduleIcon = 'ri-time-line';
                        $moduleColor = 'success';
                        $moduleLabel = 'Timesheet';
                    } elseif (in_array($table, ['ticket', 'tickets'])) {
                        $moduleIcon = 'ri-customer-service-2-line';
                        $moduleColor = 'warning';
                        $moduleLabel = 'Ticket';
                        if ($act->table_id) {
                            $recordUrl = route('ticket.show', $act->table_id);
                        }
                    } elseif (in_array($table, ['lead', 'leads', 'lead_follows'])) {
                        $moduleIcon = 'ri-user-star-line';
                        $moduleColor = 'purple';
                        $moduleLabel = 'Lead';
                        if ($act->table_id) {
                            $recordUrl = route('leads.show', $act->table_id);
                        }
                    } elseif (in_array($table, ['meeting', 'meetings'])) {
                        $moduleIcon = 'ri-calendar-event-line';
                        $moduleColor = 'danger';
                        $moduleLabel = 'Meeting';
                    } elseif (in_array($table, ['company', 'companies'])) {
                        $moduleIcon = 'ri-building-line';
                        $moduleColor = 'dark';
                        $moduleLabel = 'Company';
                    }

                    // Operation badge
                    $opBadgeClass = 'bg-light text-secondary border';
                    $opIcon = 'ri-flashlight-line';
                    $opLabel = ucfirst(str_replace('_', ' ', $op));

                    if (str_contains($op, 'status')) {
                        $opBadgeClass = 'bg-primary-subtle text-primary border border-primary-subtle';
                        $opIcon = 'ri-arrow-left-right-line';
                        $opLabel = 'Status Updated';
                    } elseif ($op === 'create') {
                        $opBadgeClass = 'bg-success-subtle text-success border border-success-subtle';
                        $opIcon = 'ri-add-circle-line';
                        $opLabel = 'Created';
                    } elseif ($op === 'update') {
                        $opBadgeClass = 'bg-warning-subtle text-warning-emphasis border border-warning-subtle';
                        $opIcon = 'ri-edit-line';
                        $opLabel = 'Updated';
                    } elseif ($op === 'delete') {
                        $opBadgeClass = 'bg-danger-subtle text-danger border border-danger-subtle';
                        $opIcon = 'ri-delete-bin-line';
                        $opLabel = 'Deleted';
                    } elseif (str_contains($op, 'assign')) {
                        $opBadgeClass = 'bg-info-subtle text-info border border-info-subtle';
                        $opIcon = 'ri-user-shared-line';
                        $opLabel = 'Assigned';
                    }
                @endphp

                <div class="card border shadow-xs mb-3 timeline-item-card transition-all" style="border-radius: 12px; border-color: #e2e8f0; position: relative;">
                    {{-- Mini left indicator line matching operation --}}
                    <div class="card-body p-3">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                            <div class="d-flex flex-wrap align-items-center gap-2">
                                {{-- Module Badge --}}
                                <span class="badge bg-light text-dark border px-2 py-1 fw-semibold" style="font-size: 11.5px;">
                                    <i class="{{ $moduleIcon }} me-1 text-{{ $moduleColor }}"></i> {{ $moduleLabel }}
                                </span>

                                {{-- Operation Badge --}}
                                <span class="badge {{ $opBadgeClass }} px-2 py-1 fw-semibold" style="font-size: 11px;">
                                    <i class="{{ $opIcon }} me-1"></i> {{ $opLabel }}
                                </span>

                                @if($act->table_id)
                                <span class="badge bg-secondary-subtle text-muted" style="font-size: 10.5px;">
                                    #{{ $act->table_id }}
                                </span>
                                @endif
                            </div>

                            {{-- Time & Time-Ago --}}
                            <div class="text-end text-muted small d-flex align-items-center gap-1" style="font-size: 12px;">
                                <i class="ri-time-line text-muted"></i>
                                <span class="fw-semibold text-dark">{{ $act->created_at ? $act->created_at->format('h:i A') : '--:--' }}</span>
                                <span class="text-muted">({{ $act->created_at ? $act->created_at->diffForHumans() : '-' }})</span>
                            </div>
                        </div>

                        {{-- Activity Description --}}
                        <div class="text-dark fw-medium mb-1" style="font-size: 13.5px; line-height: 1.5;">
                            {{ $act->description ?: 'Activity recorded' }}
                        </div>

                        {{-- Remarks Callout (if present) --}}
                        @if(!empty($act->remark))
                        <div class="mt-2 p-2 px-3 rounded-2 border-start border-3 border-primary bg-light text-secondary small d-flex align-items-start gap-2" style="background-color: #f8fafc !important;">
                            <i class="ri-chat-quote-line text-primary fs-6 mt-1 flex-shrink-0"></i>
                            <div>
                                <span class="fw-bold text-dark me-1" style="font-size: 11.5px;">Remark / Update Note:</span>
                                <span style="font-size: 12.5px;">{{ $act->remark }}</span>
                            </div>
                        </div>
                        @endif

                        {{-- Quick Link to Record if URL exists --}}
                        @if($recordUrl)
                        <div class="mt-2 text-end">
                            <a href="{{ $recordUrl }}" target="_blank" class="btn btn-outline-primary btn-sm py-0 px-2 fw-semibold" style="font-size: 11px; border-radius: 6px;">
                                <i class="ri-external-link-line me-1"></i> View Record
                            </a>
                        </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endforeach
</div>

{{-- Pagination Links (handled via AJAX) --}}
@if($activities->hasPages())
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-4 pt-3 border-top">
    <div class="small text-muted">
        Showing <strong>{{ $activities->firstItem() }}</strong> to <strong>{{ $activities->lastItem() }}</strong> of <strong>{{ $activities->total() }}</strong> total activities
    </div>
    <div class="activity-pagination">
        {{ $activities->appends(request()->except('activity_page'))->links('pagination::bootstrap-5') }}
    </div>
</div>
@endif

@else
{{-- Empty State --}}
<div class="text-center py-5 bg-light rounded-3 border my-3">
    <div class="d-inline-flex align-items-center justify-content-center bg-white rounded-circle shadow-sm border mb-3" style="width: 64px; height: 64px;">
        <i class="ri-history-line fs-1 text-muted"></i>
    </div>
    <h5 class="fw-bold text-dark mb-1">No Activity Found For This Period</h5>
    <p class="text-muted small mb-3" style="max-width: 480px; margin: 0 auto;">
        No actions or logs were found for <strong>{{ $employee->name }}</strong> with the selected period or filters. Try switching the date/period filter or clearing the search.
    </p>
    <button type="button" class="btn btn-outline-primary btn-sm px-3" onclick="resetActivityFilters()">
        <i class="ri-refresh-line me-1"></i> Reset Filters to Today
    </button>
</div>
@endif
