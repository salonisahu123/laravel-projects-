<body class="">
  <div class="wrapper ">
    <x-admin-sidebar />
    <div class="main-panel">
      <!-- Navbar -->
      <x-admin-header />
      <!-- End Navbar -->
      <div class="content">
        <div class="row">
          <div class="col-md-12">
            <div class="card main-card">
              <div class="card-header">
                <h4 class="card-title mb-1">
                  <i class="fa fa-envelope mr-2"></i>Contact Enquiries
                </h4>
                <p class="text-muted small mb-0">View messages and inquiries submitted via contact form</p>
              </div>
              <div class="card-body">
                <div class="table-responsive">
                  <table class="table unified-table table-hover">
                    <thead>
                      <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Mobile No</th>
                        <th>Message</th>
                        <th style="width: 100px; text-align: center;">Action</th>
                      </tr>
                    </thead>
                    <tbody>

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
