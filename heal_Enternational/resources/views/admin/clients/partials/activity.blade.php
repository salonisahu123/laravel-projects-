<div class="tab-pane fade" id="activity">

    <div class="card shadow-sm border-0">

        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0">Activity History</h5>
                <small class="text-muted">Client related latest activities</small>
            </div>

            <span class="badge badge-primary">
                {{ $activities->count() }} Activities
            </span>
        </div>

        <div class="card-body">

            @forelse($activities as $log)

                <div class="d-flex mb-4">

                    <div class="me-3">
                        <div style="
                            width:42px;
                            height:42px;
                            border-radius:50%;
                            background:#e8f5e9;
                            color:#198754;
                            display:flex;
                            align-items:center;
                            justify-content:center;
                            font-weight:bold;">
                            {{ substr($log->operation ?? 'A', 0, 1) }}
                        </div>
                    </div>

                    <div class="flex-grow-1 border-bottom pb-3">

                        <div class="d-flex justify-content-between align-items-start">

                            <div>
                                <h6 class="mb-1">
                                    {{ ucwords(str_replace('_', ' ', $log->operation ?? 'Activity')) }}
                                </h6>

                                <p class="mb-1 text-muted">
                                    {{ $log->description ?? '-' }}
                                </p>

                                <span class="badge badge-light border">
                                    {{ ucfirst($log->table_name ?? '-') }}
                                </span>
                            </div>

                            <small class="text-muted">
                                {{ $log->created_at ? $log->created_at->format('d M Y h:i A') : '-' }}
                            </small>

                        </div>

                    </div>

                </div>

            @empty

                <div class="text-center py-5">
                    <h6 class="text-muted mb-1">No activity found</h6>
                    <small class="text-muted">Client activity history will appear here.</small>
                </div>

            @endforelse

        </div>

    </div>

</div>