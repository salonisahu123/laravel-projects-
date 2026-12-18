@extends('layouts.app') 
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
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <h3 class="card-title">Manual Barcode Print / Edit</h3>
                                <hr>
                                <form action="{{ route('admin.barcode.print') }}" method="POST" target="_blank">
                                    @csrf
                                    <div class="row mb-3">
                                        <div class="col-md-4">
                                            <label class="form-label fw-bold">Barcode ID (Manual Override)</label>
                                            <input type="text" name="barcode_id" class="form-control" placeholder="Enter custom barcode ID" required>
                                            <small class="text-muted">Enter any ID you wish to generate</small>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label fw-bold">Number of Copies</label>
                                            <input type="number" name="copies" class="form-control" placeholder="3" min="1" max="10" required>
                                            <small class="text-muted">How many stickers to print?</small>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label fw-bold">Type</label>
                                            <select name="type" class="form-control" required>
                                                <option value="donor">Donor (Form, Bag, Sample)</option>
                                                <option value="patient">Patient (Prescription, Sample)</option>
                                                <option value="camp">Camp Barcode</option>
                                                <option value="other">Other / Custom</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-12 text-end">
                                            <button type="submit" class="btn btn-primary"><i class="fa fa-print"></i> Generate & Print</button>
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
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
