@extends('layouts.master')

@section('title')
Locations
@endsection

@section('css')

<link rel="stylesheet" href="{{ asset('/assets/admin/css/business.css') }}">

<link href="https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css" rel="stylesheet">

<link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet">

<link href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.dataTables.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
@endsection

@section('content')

<div class="helpdesk-header">


<div class="breadcrumb-section">
    <span>Setup</span>
    <i class="ri-arrow-right-s-line"></i>
    <span>Master Setup</span>
    <i class="ri-arrow-right-s-line"></i>
    <span>Locations</span>
</div>

<div class="header-content">

    <div class="header-left">
        <h4>Locations</h4>
    </div>

    <div class="header-buttons">

        <a href="{{ route('locations.create') }}" class="btn-add">
            <i class="ri-add-line"></i>
            Add New
        </a>

    </div>

</div>


</div>

@if(session('success'))

<div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button"
            class="btn-close"
            data-bs-dismiss="alert">
    </button>
</div>
@endif

<div class="row">

    @forelse($locations as $location)
    <div class="col-md-4 mb-4">
        <div class="card h-100" style="background-color: {{ $location->is_default ? '#f4f9fd' : '#fff' }}; border: 1px solid {{ $location->is_default ? '#b9dbf7' : '#eaebf0' }}; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.04); {{ $location->is_default ? 'box-shadow: 0 4px 12px rgba(13, 110, 253, 0.08);' : '' }}">
            <div class="card-body p-4 d-flex flex-column">
                
                <!-- Icon and Status -->
                <div class="text-center mb-4">
                    <div class="d-inline-flex justify-content-center align-items-center mb-3" style="width: 80px; height: 80px; background: {{ $location->is_default ? '#e0f0fd' : '#f8f9fa' }}; border-radius: 12px; position: relative;">
                        @if($location->latitude && $location->longitude)
                            <i class="ri-map-pin-2-fill text-success" style="font-size: 32px;"></i>
                            <i class="ri-checkbox-circle-fill text-success" style="position: absolute; bottom: 15px; right: 15px; font-size: 16px; background: #fff; border-radius: 50%;"></i>
                        @else
                            <i class="ri-map-pin-line text-muted" style="font-size: 32px; opacity: 0.5;"></i>
                            <i class="ri-error-warning-fill text-warning" style="position: absolute; bottom: 15px; right: 15px; font-size: 16px; background: #fff; border-radius: 50%;"></i>
                        @endif
                    </div>
                    
                    @if($location->latitude && $location->longitude)
                        <div class="text-muted fs-13">Map location set.</div>
                        <div class="text-muted fs-13" style="font-size: 11px;">{{ substr($location->latitude, 0, 8) }}, {{ substr($location->longitude, 0, 8) }}</div>
                    @else
                        <div class="text-muted fs-13">Map location not set.</div>
                        <div class="text-muted fs-13">Click the green icon below to set</div>
                    @endif
                </div>

                <!-- Location Info -->
                <div class="text-start mb-3">
                    <h6 class="fw-bold mb-1 text-uppercase text-dark" style="font-size: 14px; letter-spacing: 0.5px;">
                        {{ $location->name }} 
                        @if($location->is_default) 
                            <span class="badge rounded-pill ms-2" style="background-color: #0d6efd; color: #fff; font-size: 10px; font-weight: 600; padding: 4px 8px;">DEFAULT</span> 
                        @endif
                    </h6>
                    <div class="text-muted" style="font-size: 13px;">{{ $location->work_profiles_count ?? 0 }} employee(s)</div>
                </div>

                <!-- Heads -->
                <div class="d-flex justify-content-between text-start mb-4">
                    <div>
                        <div class="text-muted" style="font-size: 12px;">Location Head</div>
                        <div class="text-dark fw-medium mt-1" style="font-size: 13px;">{{ $location->site_head ?: 'Not Defined' }}</div>
                    </div>
                    <div class="text-end">
                        <div class="text-muted" style="font-size: 12px;">Deputy Head</div>
                        <div class="text-dark fw-medium mt-1" style="font-size: 13px;">{{ $location->deputy_head ?: 'Not Defined' }}</div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="d-flex justify-content-center mt-auto" style="gap: 12px;">
                    <a href="{{ route('locations.edit', $location->id) }}" class="btn btn-icon rounded-circle d-flex align-items-center justify-content-center" style="width: 35px; height: 35px; background-color: #8c98a4; color: white; border: none;" title="Edit">
                        <i class="ri-pencil-fill" style="font-size: 15px;"></i>
                    </a>
                    <button type="button" class="btn btn-icon rounded-circle d-flex align-items-center justify-content-center" style="width: 35px; height: 35px; background-color: #00c9a7; color: white; border: none;" title="Set Map Location" onclick="openMapModal({{ $location->id }}, '{{ $location->latitude }}', '{{ $location->longitude }}', '{{ addslashes($location->name) }}')">
                        <i class="ri-map-pin-2-fill" style="font-size: 15px;"></i>
                    </button>
                    <form action="{{ route('locations.destroy', $location->id) }}" method="POST" class="m-0 p-0" onsubmit="return confirm('Are you sure you want to delete this Location?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-icon rounded-circle d-flex align-items-center justify-content-center" style="width: 35px; height: 35px; background-color: #de4463; color: white; border: none;" title="Delete">
                            <i class="ri-delete-bin-fill" style="font-size: 15px;"></i>
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="alert alert-info text-center border-0 rounded-3 shadow-sm">No Locations Found</div>
    </div>
    @endforelse

</div>

<!-- Map Modal -->
<div class="modal fade" id="mapModal" tabindex="-1" aria-labelledby="mapModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header border-bottom-0 pb-0">
        <h5 class="modal-title" id="mapModalLabel">Set Map Location - <span id="modalLocationName"></span></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p class="text-muted mb-2 fs-13">Drag the marker or click on the map to set the location.</p>
        <p id="fetchedAddress" class="text-primary mb-2 fs-13 fw-medium"></p>
        <div id="map" style="height: 400px; width: 100%; border-radius: 8px;"></div>
        <input type="hidden" id="currentLocationId">
        <input type="hidden" id="currentLat">
        <input type="hidden" id="currentLng">
      </div>
      <div class="modal-footer border-top-0 pt-0">
        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn btn-success" id="saveLocationBtn">
            <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
            Save Location
        </button>
      </div>
    </div>
  </div>
</div>

@endsection

@section('script')

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
let map = null;
let marker = null;
let defaultLat = 22.7196; // Indore roughly
let defaultLng = 75.8577;

function openMapModal(id, lat, lng, name) {
    $('#currentLocationId').val(id);
    $('#modalLocationName').text(name);
    $('#fetchedAddress').text('');
    
    let initialLat = lat ? parseFloat(lat) : defaultLat;
    let initialLng = lng ? parseFloat(lng) : defaultLng;

    $('#currentLat').val(initialLat);
    $('#currentLng').val(initialLng);

    var myModal = new bootstrap.Modal(document.getElementById('mapModal'), {
        keyboard: false
    });
    myModal.show();
}

function getAddressFromLatLng(lat, lng) {
    $('#fetchedAddress').text('Fetching address...');
    $.ajax({
        url: `https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`,
        type: 'GET',
        success: function(data) {
            if (data && data.display_name) {
                $('#fetchedAddress').text(data.display_name);
            } else {
                $('#fetchedAddress').text('Address not found');
            }
        },
        error: function() {
            $('#fetchedAddress').text('Error fetching address');
        }
    });
}

document.getElementById('mapModal').addEventListener('shown.bs.modal', function () {
    let lat = parseFloat($('#currentLat').val());
    let lng = parseFloat($('#currentLng').val());

    if (!map) {
        map = L.map('map').setView([lat, lng], 13);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        marker = L.marker([lat, lng], { draggable: true }).addTo(map);
        
        getAddressFromLatLng(lat, lng);

        // Update inputs on marker drag
        marker.on('dragend', function(e) {
            var position = marker.getLatLng();
            $('#currentLat').val(position.lat);
            $('#currentLng').val(position.lng);
            getAddressFromLatLng(position.lat, position.lng);
        });

        // Update marker on map click
        map.on('click', function(e) {
            marker.setLatLng(e.latlng);
            $('#currentLat').val(e.latlng.lat);
            $('#currentLng').val(e.latlng.lng);
            getAddressFromLatLng(e.latlng.lat, e.latlng.lng);
        });
    } else {
        map.setView([lat, lng], 13);
        marker.setLatLng([lat, lng]);
        map.invalidateSize(); // Fix gray tiles issue
        getAddressFromLatLng(lat, lng);
    }
});

$('#saveLocationBtn').click(function() {
    let id = $('#currentLocationId').val();
    let lat = $('#currentLat').val();
    let lng = $('#currentLng').val();
    let fetchedAddress = $('#fetchedAddress').text(); // Get the fetched address
    
    let btn = $(this);
    
    btn.prop('disabled', true);
    btn.find('.spinner-border').removeClass('d-none');

    let updateUrl = "{{ route('locations.update_map', ':id') }}".replace(':id', id);

    $.ajax({
        url: updateUrl,
        type: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            latitude: lat,
            longitude: lng,
            name: fetchedAddress && fetchedAddress !== 'Fetching address...' && fetchedAddress !== 'Address not found' && fetchedAddress !== 'Error fetching address' ? fetchedAddress : null
        },
        success: function(response) {
            if(response.success) {
                location.reload();
            } else {
                alert('Failed to save location.');
                btn.prop('disabled', false);
                btn.find('.spinner-border').addClass('d-none');
            }
        },
        error: function(xhr) {
            console.error(xhr);
            alert('An error occurred while saving the location.');
            btn.prop('disabled', false);
            btn.find('.spinner-border').addClass('d-none');
        }
    });
});

</script>

@endsection
