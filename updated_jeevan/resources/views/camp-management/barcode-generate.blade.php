
<style>
    .fa{
       color: #fff;
    }
</style>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
<body>
    <div id="main-wrapper" data-theme="light" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full" data-sidebar-position="fixed" data-header-position="fixed" data-boxed-layout="full">
        <x-header />
        <x-sidebar />
        <div class="page-wrapper">
            <div class="page-breadcrumb">
                <div class="row">
                    <div class="col-7 align-self-center">
                        <h4 class="page-title text-truncate text-dark font-weight-medium mb-1">Generate Barcodes</h4>
                    </div>
                </div>
            </div>
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <h3 class="card-title">Camp Barcode Generation</h3>
                                <hr>
                                <form action="{{ route('camp.barcode.print', ['company' => $company]) }}" method="POST" target="_blank">
                                    @csrf
                                    <div class="row mb-3">

                                        <div class="col-md-3">
                                            <label class="form-label fw-bold">Quantity (Number of Donors)</label>
                                            <input type="number" name="quantity" class="form-control" placeholder="50" min="1" max="500" required>
                                            <small class="text-muted">How many unique donors?</small>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label fw-bold">Copies per Donor</label>
                                            <input type="number" name="copies" class="form-control" value="3" min="1" max="10" required>
                                            <small class="text-muted">E.g., 3 or 4 copies</small>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-12 text-end">
                                            <button type="submit" class="btn btn-primary"><i class="fa fa-print"></i> Generate & Print Barcodes</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <x-footer />
        </div>
    </div>
</body>
