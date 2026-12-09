<div class="row mb-2">

    {{-- Total tasks --}}
    <div class="col-12 col-md-4 mb-3">
        <div class="card dashboard-stat-card stat-total h-100">
            <div class="card-body">

                <div class="stat-label">
                    Total Tasks
                </div>

                <div
                    class="stat-value text-primary"
                    id="total-task-count"
                >
                    {{ $statistics['total'] }}
                </div>

                <small class="text-muted">
                    All tasks in your workspace
                </small>

            </div>
        </div>
    </div>

    {{-- Pending tasks --}}
    <div class="col-12 col-md-4 mb-3">
        <div class="card dashboard-stat-card stat-pending h-100">
            <div class="card-body">

                <div class="stat-label">
                    Pending Tasks
                </div>

                <div
                    class="stat-value stat-pending-value"
                    id="pending-task-count"
                >
                    {{ $statistics['pending'] }}
                </div>

                <small class="text-muted">
                    Tasks awaiting completion
                </small>

            </div>
        </div>
    </div>

    {{-- Completed tasks --}}
    <div class="col-12 col-md-4 mb-3">
        <div class="card dashboard-stat-card stat-completed h-100">
            <div class="card-body">

                <div class="stat-label">
                    Completed Tasks
                </div>

                <div
                    class="stat-value text-success"
                    id="completed-task-count"
                >
                    {{ $statistics['completed'] }}
                </div>

                <small class="text-muted">
                    Successfully finished tasks
                </small>

            </div>
        </div>
    </div>

</div>
