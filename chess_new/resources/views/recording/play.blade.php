<!DOCTYPE html>
<html lang="en">
<x-admin-header />
<x-admin-sidebar />

<div class="main-panel">
    <div class="content">
        <div class="container-fluid">

            <div class="row mb-3 align-items-center">
                <div class="col-md-8">
                    <h4 class="font-weight-bold text-dark mb-1">
                        <i class="fa fa-play-circle text-info"></i> Recording Playback
                    </h4>
                    <p class="text-muted mb-0" style="font-size: 14px;">
                        {{ $schedule->class_name ?? $schedule->batch_name ?? 'Class Recording' }} &mdash;
                        {{ \Carbon\Carbon::parse($schedule->schedule_date)->format('d M Y') }}
                    </p>
                </div>
                @php
                    $userType = Auth::user()->user_type ?? 'student';
                    if ($userType == 'student') {
                        $defaultBack = route('student.completeClass');
                    } elseif ($userType == 'coach') {
                        $defaultBack = route('coach.completeClass');
                    } else {
                        $defaultBack = url('/admin/completed-classes');
                    }
                    $prev = url()->previous();
                    $backUrl = ($prev && $prev != url()->current()) ? $prev : $defaultBack;
                @endphp
                <div class="col-md-4 text-right">
                    <button type="button" onclick="handleGoBack('{{ $backUrl }}')" class="btn btn-secondary btn-sm">
                        <i class="fa fa-arrow-left"></i> Go Back
                    </button>
                </div>
            </div>

            <div class="row justify-content-center">
                <div class="col-md-10">
                    <div class="card shadow border-0">
                        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center py-2">
                            <h5 class="mb-0"><i class="fa fa-lock"></i> Secure Recording Playback</h5>
                            <span class="badge badge-primary" style="font-size: 13px;">
                                {{ $schedule->class_name ?? $schedule->batch_name ?? 'Class' }}
                            </span>
                        </div>
                        <div class="card-body p-0 bg-black text-center" style="position: relative; user-select: none;">

                            @php
                                $recordingUrl = $schedule->zoom_recording_url ?? '';
                                $isExternalUrl = str_starts_with($recordingUrl, 'http');
                            @endphp

                            @if($isExternalUrl)
                                {{-- Zoom Cloud Share URL - open in new tab (can't embed due to Zoom restrictions) --}}
                                <div class="p-5 text-white text-center">
                                    <i class="fa fa-play-circle fa-4x mb-3 text-info"></i>
                                    <h5>This recording is hosted on Zoom Cloud</h5>
                                    <p class="text-muted mb-3">Click below to watch the recording on Zoom.</p>
                                    @if($schedule->shouldShowRecordingPasscodeTo(Auth::user()->user_type ?? null))
                                        <p><strong>Passcode:</strong> <code style="background:#333;padding:4px 10px;border-radius:4px;">{{ $schedule->zoom_recording_password }}</code></p>
                                    @endif
                                    <a href="{{ $recordingUrl }}" class="btn btn-info btn-lg mt-2">
                                        <i class="fa fa-external-link"></i> Watch Recording on Zoom
                                    </a>
                                </div>
                            @else
                                {{-- Local MP4 File --}}
                                <video id="securePlayer" controls controlsList="nodownload" disablePictureInPicture
                                    style="width: 100%; max-height: 70vh; background: #000;">
                                    <source src="{{ asset($recordingUrl) }}" type="video/mp4">
                                    Your browser does not support HTML5 video.
                                </video>
                                <!-- Overlay to prevent right click on video area -->
                                <div id="videoOverlay" style="position: absolute; top: 0; left: 0; right: 0; bottom: 60px; z-index: 10;"></div>
                            @endif

                        </div>
                        <div class="card-footer text-muted text-center" style="font-size: 0.85rem;">
                            <i class="fa fa-shield"></i> Protected Content. Screen recording and downloading are strictly prohibited.
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <x-admin-footer />
</div>

<style>
    body { -webkit-user-select: none; -moz-user-select: none; -ms-user-select: none; user-select: none; }
    @media print { body { display: none !important; } }
</style>

<script>
    function handleGoBack(fallbackUrl) {
        if (window.opener && !window.opener.closed && window.history.length <= 1) {
            window.close();
            setTimeout(function() {
                window.location.href = fallbackUrl;
            }, 200);
        } else if (document.referrer && document.referrer !== window.location.href && window.history.length > 1) {
            window.history.back();
        } else {
            window.location.href = fallbackUrl;
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const video = document.getElementById('securePlayer');
        const overlay = document.getElementById('videoOverlay');

        document.addEventListener('contextmenu', event => event.preventDefault());

        overlay.addEventListener('click', function() {
            if (video.paused) { video.play(); } else { video.pause(); }
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'F12' || e.keyCode === 123) { e.preventDefault(); return false; }
            if (e.ctrlKey && (e.key === 'I' || e.key === 'i' || e.key === 'J' || e.key === 'j' || e.key === 'U' || e.key === 'u' || e.key === 'S' || e.key === 's')) {
                e.preventDefault(); return false;
            }
            if (e.key === 'PrintScreen') { navigator.clipboard.writeText(''); alert("Screenshots are disabled."); e.preventDefault(); }
        });

        window.addEventListener('blur', function() { if (!video.paused) { video.pause(); } });
    });
</script>
</html>
