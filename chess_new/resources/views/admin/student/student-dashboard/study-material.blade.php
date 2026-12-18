<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
    <title>Study Material - Veerangna Chess Academy</title>
    <meta content='width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0, shrink-to-fit=no' name='viewport' />
    <!-- Fonts and icons -->
    <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700,200" rel="stylesheet" />
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/latest/css/font-awesome.min.css" rel="stylesheet">
    <!-- CSS Files -->
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('css/paper-dashboard.css?v=2.0.1') }}" rel="stylesheet" />
</head>
<body class="">
  <div class="wrapper">
    <x-admin-sidebar />

    <div class="main-panel">
      <!-- Navbar -->
      <x-admin-header />
      <!-- End Navbar -->

      <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="card shadow-sm border-0 rounded">
                    <div class="card-header bg-white border-bottom">
                        <h4 class="card-title font-weight-bold text-dark mb-0">
                            <i class="fa fa-book text-primary mr-2"></i> My Study Material
                        </h4>
                        <p class="text-muted mt-2 mb-0" style="font-size: 14px;">
                            Topics unlocked for your batch ({{ $student->batch->batch_name ?? 'Your Batch' }}).
                        </p>
                    </div>
                    
                    <div class="card-body">
                        <div class="row">
                            @forelse($studyMaterials as $material)
                                @php
                                    $isBatchUnlocked = $material->batches->contains('id', $student->batch_id);
                                    $isHomeworkUnlocked = in_array(trim($material->topic), $homeworkUnlockedTopics ?? []);
                                    $isUnlocked = $isBatchUnlocked || $isHomeworkUnlocked;
                                @endphp
                                
                                <div class="col-md-4 mb-4">
                                    <div class="card h-100 border-0 shadow-sm {{ $isUnlocked ? '' : 'bg-light' }}" style="border-radius: 10px; transition: transform 0.2s;">
                                        <div class="card-body text-center d-flex flex-column justify-content-center align-items-center">
                                            
                                            @if($isUnlocked)
                                                <div class="icon-circle bg-success-light mb-3" style="width: 60px; height: 60px; border-radius: 50%; background: #e8f5e9; display: flex; align-items: center; justify-content: center;">
                                                    <i class="fa fa-unlock text-success" style="font-size: 24px;"></i>
                                                </div>
                                                <h5 class="font-weight-bold text-dark mb-1">{{ $material->topic }}</h5>
                                                <span class="badge badge-info mb-2 font-weight-normal">{{ $material->level }}</span>
                                                <span class="badge badge-success mb-3"><i class="fa fa-check"></i> Unlocked</span>
                                                
                                                <div class="d-flex flex-wrap justify-content-center">
                                                    @if($material->puzzle_file)
                                                        <a href="{{ asset('assets/study_materials/'.$material->puzzle_file) }}" target="_blank" class="btn btn-outline-primary btn-sm btn-round px-3 m-1">
                                                            <i class="fa fa-puzzle-piece"></i> Puzzle
                                                        </a>
                                                    @endif
                                                    @if($material->solution_file)
                                                        <a href="{{ asset('assets/study_materials/'.$material->solution_file) }}" target="_blank" class="btn btn-outline-success btn-sm btn-round px-3 m-1">
                                                            <i class="fa fa-check-circle"></i> Solution
                                                        </a>
                                                    @endif
                                                    @if(!$material->puzzle_file && !$material->solution_file)
                                                        <span class="text-muted small">Content unlocked</span>
                                                    @endif
                                                </div>
                                            @else
                                                <div class="icon-circle bg-danger-light mb-3" style="width: 60px; height: 60px; border-radius: 50%; background: #ffebee; display: flex; align-items: center; justify-content: center;">
                                                    <i class="fa fa-lock text-danger" style="font-size: 24px;"></i>
                                                </div>
                                                <h5 class="font-weight-bold text-muted mb-1">{{ $material->topic }}</h5>
                                                <span class="badge badge-secondary mb-2 font-weight-normal">{{ $material->level }}</span>
                                                <span class="badge badge-danger mb-3">Locked</span>
                                                
                                                <button class="btn btn-secondary btn-sm btn-round px-4" disabled style="opacity: 0.6; cursor: not-allowed;">
                                                    <i class="fa fa-lock"></i> Locked
                                                </button>
                                            @endif
                                            
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="col-12 text-center py-5">
                                    <i class="fa fa-folder-open text-muted" style="font-size: 48px;"></i>
                                    <h5 class="mt-3 text-muted">No Study Materials found for your level.</h5>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
      </div>
      <x-admin-footer />
    </div>
  </div>
  <!--   Core JS Files   -->
  <script src="{{ asset('js/core/jquery.min.js') }}"></script>
  <script src="{{ asset('js/core/popper.min.js') }}"></script>
  <script src="{{ asset('js/core/bootstrap.min.js') }}"></script>
  <script src="{{ asset('js/plugins/perfect-scrollbar.jquery.min.js') }}"></script>
  <script src="{{ asset('js/paper-dashboard.min.js?v=2.0.1') }}" type="text/javascript"></script>
</body>
</html>
