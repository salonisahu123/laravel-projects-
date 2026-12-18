<!DOCTYPE html>
<html lang="en">
<body class="">
  <div class="wrapper ">
    <x-admin-sidebar />
    <div class="main-panel">
      <!-- Navbar -->
      <x-admin-header />
      <!-- End Navbar -->
      <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card main-card">
                        <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
                            <div>
                                <h4 class="card-title mb-1">
                                    <i class="fa fa-video mr-2"></i>Auto Zoom Recordings
                                </h4>
                                <p class="text-muted small mb-0">List of all automatic recordings saved from Zoom Webhooks & Cloud</p>
                            </div>
                            <div class="mt-2 mt-sm-0">
                                <a href="{{ route('admin.zoom.sync_recordings') }}" class="btn btn-primary btn-sm" onclick="return confirm('Do you want to fetch and sync latest recordings from Zoom Cloud?');">
                                    <i class="fa fa-refresh mr-1"></i> Sync from Zoom Cloud
                                </a>
                            </div>
                        </div>
                        <div class="card-body">
                            @if(session('success'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    {{ session('success') }}
                                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                                </div>
                            @endif
                            @if(session('error'))
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    {{ session('error') }}
                                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                                </div>
                            @endif
                            <div class="table-responsive">
                                <table class="table unified-table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Class Name</th>
                                            <th>Schedule Date</th>
                                            <th>Schedule Time</th>
                                            <th>Upload Date</th>
                                            <th style="width: 100px; text-align: center;">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($recordings as $recording)
                                        <tr>
                                            <td><strong class="text-dark">{{ $recording->class_name }}</strong></td>
                                            <td>{{ $recording->schedule_date }}</td>
                                            <td>{{ $recording->schedule_time }}</td>
                                            <td>{{ $recording->zoom_recording_uploaded_at }}</td>
                                            <td style="text-align: center; white-space: nowrap;">
                                                @php
                                                    $finalRecUrl = str_starts_with($recording->zoom_recording_url, 'http') ? $recording->zoom_recording_url : url($recording->zoom_recording_url);
                                                @endphp
                                                <a href="{{ $finalRecUrl }}" target="_blank" class="btn btn-action action-view mr-1" title="Watch Recording">
                                                    <i class="fa fa-play"></i>
                                                </a>
                                                <button type="button" class="btn btn-action action-view" title="Copy URL" onclick="copyToClipboard('{{ $finalRecUrl }}', this)">
                                                    <i class="fa fa-copy"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        @endforeach
                                        @if($recordings->isEmpty())
                                        <tr>
                                            <td colspan="5" class="text-center text-muted py-4">No automatic recordings found yet.</td>
                                        </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
      </div>
      <x-admin-footer />
    </div>
  </div>
  <script>
    function copyToClipboard(text, buttonElement) {
        navigator.clipboard.writeText(text).then(function() {
            // Find the icon inside the button
            var icon = buttonElement.querySelector('i');
            if (icon) {
                // Change icon to a checkmark
                icon.className = 'fa fa-check';
                
                // Change it back to copy icon after 2 seconds
                setTimeout(function() {
                    icon.className = 'fa fa-copy';
                }, 2000);
            }
        });
    }
  </script>
</body>
</html>
