<div class="row mb-3">

    <div class="col-md-2">
        <div class="card shadow-sm border-0">
            <div class="card-body text-center">
                <h6>Total</h6>
                <h3>{{ $total ?? 0 }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-2">
        <div class="card shadow-sm border-0">
            <div class="card-body text-center">
                <h6>Uploaded</h6>
                <h3>{{ $uploaded ?? 0 }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-2">
        <div class="card shadow-sm border-0">
            <div class="card-body text-center">
                <h6>Verified</h6>
                <h3>{{ $verified ?? 0 }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-2">
        <div class="card shadow-sm border-0">
            <div class="card-body text-center">
                <h6>Rejected</h6>
                <h3>{{ $rejected ?? 0 }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-2">
        <div class="card shadow-sm border-0">
            <div class="card-body text-center">
                <h6>Pending</h6>
                <h3>{{ $pending ?? 0 }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-2">
        <div class="card shadow-sm border-0">
            <div class="card-body text-center">
                <h6>Verified %</h6>
                <h3>{{ $percent ?? 0 }}%</h3>
            </div>
        </div>
    </div>

</div>