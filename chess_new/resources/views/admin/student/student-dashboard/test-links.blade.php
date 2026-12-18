<!DOCTYPE html>
<html lang="en">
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
            <div class="card">
              <div class="card-header">
                <h4 class="card-title">My Test Links <span class="badge badge-info ml-2">{{ $level }}</span></h4>
                <p class="text-muted">Links for your weekly tests and assessments.</p>
              </div>
              <div class="card-body">
                @if(session('success'))
                  <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                  <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <div class="table-responsive">
                  <table class="table table-hover">
                    <thead class="text-primary">
                      <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Date Posted</th>
                        <th class="text-center">Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      @forelse($testLinks as $index => $link)
                      <tr>
                        <td>{{ $index + 1 }}</td>
                        <td><strong>{{ $link->title }}</strong></td>
                        <td>{{ $link->created_at->format('d M, Y') }}</td>
                        <td class="text-center">
                          <a href="{{ $link->test_link }}" target="_blank" class="btn btn-primary btn-sm">
                            <i class="fa fa-external-link"></i> Start Test
                          </a>
                        </td>
                      </tr>
                      @empty
                      <tr>
                        <td colspan="4" class="text-center text-muted py-4">
                          No test links available for your level currently.
                        </td>
                      </tr>
                      @endforelse
                    </tbody>
                  </table>
                </div>

              </div>
            </div>
          </div>
        </div>
      </div>

      <x-admin-footer />
    </div>
  </div>
</body>
</html>
