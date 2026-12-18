<div class="tab-pane fade" id="messages">

    <div class="card shadow-sm border-0">

        <div class="card-header bg-white d-flex justify-content-between align-items-center">

            <strong>Client Messages</strong>

            <span class="badge badge-primary">
                {{ $projects->count() }} Project(s)
            </span>

        </div>

        <div class="card-body">

            @forelse($projects as $project)

                <div class="card mb-3 border">

                    <div class="card-header bg-light">

                        <div class="d-flex justify-content-between">

                            <div>
                                <strong>
                                    {{ $project->project_name }}
                                </strong>
                            </div>

                            <div>
                                <span class="badge badge-info">
                                    {{ $project->project_type }}
                                </span>
                            </div>

                        </div>

                    </div>

                    <div class="card-body">

                        <p class="mb-2">
                            <strong>Project Status:</strong>
                            {{ ucfirst($project->status) }}
                        </p>

                        <p class="mb-2">
                            <strong>Current Stage:</strong>
                            {{ $project->stageRelation->stage_name ?? '-' }}
                        </p>

                        <p class="mb-3">
                            <strong>Last Updated:</strong>
                            {{ $project->updated_at->format('d M Y h:i A') }}
                        </p>

                        <a href="#"
                           class="btn btn-primary btn-sm">
                            Open Conversation
                        </a>

                    </div>

                </div>

            @empty

                <div class="alert alert-info">
                    No projects available for messaging.
                </div>

            @endforelse

        </div>

    </div>

</div>