@extends('layouts.app')
@section('title')
    @lang('translation.kanbanboard')
@endsection

@section('css')
    <link href="{{ URL::asset('build/libs/dragula/dragula.min.css') }}" rel="stylesheet">
@endsection

@section('content')
    @component('components.breadcrumb')
        @slot('li_1') Tasks @endslot
        @slot('title') Kanban Board @endslot
    @endcomponent

    <!-- Search & Filter -->
    <div class="card">
        <div class="card-body">
            <div class="row g-2">
                <!-- Search -->
                <div class="col-lg-3 col-auto">
                    <div class="search-box position-relative">
                        <input type="text" class="form-control search" id="search-task-options" placeholder="Search for project, tasks...">
                        <i class="ri-search-line search-icon position-absolute" style="top: 50%; right: 10px; transform: translateY(-50%); pointer-events: none;"></i>
                    </div>
                </div>

                <!-- Status Filter -->
                <div class="col-lg-3 col-auto">
                    <select class="form-select" id="status-filter">
                        <option value="">All Statuses</option>
                        @foreach($statuses as $status)
                            <option value="{{ Str::slug($status) }}">{{ $status }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>

    <!-- Kanban Board -->
    <div class="tasks-board mb-3" id="kanbanboard">
        @foreach($statuses as $status)
            <div class="tasks-list">
                <div class="d-flex mb-3">
                    <div class="flex-grow-1">
                        <h6 class="fs-14 text-uppercase fw-semibold mb-0 mt-2">
                            {{ $status }}
                            <small class="badge bg-{{ $loop->index % 2 == 0 ? 'primary' : 'secondary' }} align-bottom ms-1 totaltask-badge">
                                {{ $tasksByStatus[$status]->count() }}
                            </small>
                        </h6>
                    </div>
                </div>

                <div data-simplebar class="tasks-wrapper px-3 mx-n3">
                    <div id="status-{{ Str::slug($status) }}" class="tasks">
                        @foreach($tasksByStatus[$status] as $task)
                            <div class="card tasks-box mb-3"
                                 data-title="{{ strtolower($task->title) }}"
                                 data-description="{{ strtolower(strip_tags($task->description)) }}">
                                <div class="card-body">
                                   <div class="d-flex mb-2">
    <div class="flex-grow-1" style="min-width: 0;">
        <h6 class="fs-15 mb-0 text-truncate task-title">
            <a href="{{ url('tasks/' . $task->id) }}" class="d-block text-truncate" style="max-width: 100%;">
                {{ $task->title }}
            </a>
        </h6>
    </div>
</div>


                                    <p class="text-muted">{!! $task->description !!}</p>

                                    @if($task->assignee)
                                        <div class="mt-3">
                                            <span class="text-muted">Assigned to:</span>
                                            <div class="avatar-group mt-1 d-flex align-items-center">
                                                <a href="javascript:void(0);" class="avatar-group-item me-2" data-bs-toggle="tooltip" data-bs-placement="top" title="{{ $task->assignee->name }}">
                                                    <img src="{{ $task->assignee->image ? asset('uploads/employees/' . $task->assignee->image) : URL::asset('build/images/users/avatar-1.jpg') }}"
                                                         alt="{{ $task->assignee->name }}" class="rounded-circle avatar-xxs" style="width: 50px;">
                                                </a>
                                                @if($task->label)
                                                    <span class="badge ms-1" style="background-color: {{ $task->label->color ?? '#0d6efd' }};">
                                                        {{ $task->label->label_name }}
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    @endif
                                </div>

                                <div class="card-footer border-top-dashed">
                                    <div class="d-flex">
                                        <div class="flex-grow-1">
                                            <span class="text-muted">
                                                <i class="ri-time-line align-bottom"></i> 
                                                {{ $task->created_at->format('d M, Y') }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="my-3">
                    <a href="{{ route('tasks.create') }}">
                        <button class="btn btn-soft-info w-100">Add More</button>
                    </a>
                </div>
            </div>
        @endforeach
    </div>
@endsection

@section('script')
    <script src="{{ URL::asset('build/libs/dragula/dragula.min.js') }}"></script>
    <script src="{{ URL::asset('build/libs/dom-autoscroller/dom-autoscroller.min.js') }}"></script>
    <script src="{{ URL::asset('build/js/pages/tasks-kanban.init.js') }}"></script>
    <script src="{{ URL::asset('build/js/app.js') }}"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const searchInput = document.getElementById("search-task-options");
            const statusFilter = document.getElementById("status-filter");

            searchInput.addEventListener("input", function () {
                const searchTerm = this.value.toLowerCase().trim();
                const taskCards = document.querySelectorAll(".tasks-box");

                taskCards.forEach(card => {
                    const title = card.getAttribute("data-title") || "";
                    const desc = card.getAttribute("data-description") || "";
                    const match = title.includes(searchTerm) || desc.includes(searchTerm);
                    card.style.display = match ? "block" : "none";
                });
            });

            statusFilter.addEventListener("change", function () {
                const selectedStatus = this.value;
                const statusColumns = document.querySelectorAll(".tasks-list");

                statusColumns.forEach(column => {
                    const tasksWrapper = column.querySelector(".tasks");
                    const statusId = tasksWrapper ? tasksWrapper.id.replace("status-", "") : "";
                    column.style.display = (selectedStatus === "" || statusId === selectedStatus) ? "block" : "none";
                });
            });
        });
    </script>
@endsection
