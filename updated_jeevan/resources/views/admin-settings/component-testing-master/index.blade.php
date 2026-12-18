
<style>
.hidden { display: none; }
</style>

<body>
<div id="main-wrapper" data-theme="light" data-layout="vertical"
     data-navbarbg="skin6" data-sidebartype="full"
     data-sidebar-position="fixed" data-header-position="fixed"
     data-boxed-layout="full">

  <x-header />
  <x-sidebar />

  <div class="page-wrapper">
    <div class="container-fluid">
        
      @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
      @endif

      <div class="card">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-3">
              <h4 class="card-title mb-0">Component & Testing Master</h4>
              <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal" onclick="$('#addModal').modal('show')">Add New</button>
          </div>

          <div class="table-responsive">
              <table class="table table-striped table-bordered" id="zero_config">
                  <thead>
                      <tr>
                          <th>SN</th>
                          <th>Type</th>
                          <th>Name</th>
                          <th>Action</th>
                      </tr>
                  </thead>
                  <tbody>
                      @foreach($items as $index => $item)
                      <tr>
                          <td>{{ $index + 1 }}</td>
                          <td><span class="badge bg-{{ $item->type === 'component' ? 'info' : 'warning' }} text-white text-uppercase" style="background-color: {{ $item->type === 'component' ? '#17a2b8' : '#ffc107' }}">{{ $item->type }}</span></td>
                          <td>{{ $item->name }}</td>
                          <td>
                              <button class="btn btn-sm btn-info" onclick="editItem({{ $item->id }}, '{{ $item->type }}', '{{ $item->name }}')"><i class="fa fa-edit text-white"></i></button>
                              <form action="{{ route('component-testing-master.destroy', ['company' => $company, 'id' => $item->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this item?');">
                                  @csrf
                                  @method('DELETE')
                                  <button type="submit" class="btn btn-sm btn-danger"><i class="fa fa-trash"></i></button>
                              </form>
                          </td>
                      </tr>
                      @endforeach
                  </tbody>
              </table>
          </div>
        </div>
      </div>

    </div>
    <x-footer />
  </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
        <form action="{{ route('component-testing-master.store', ['company' => $company]) }}" method="POST">
            @csrf
            <div class="modal-header bg-primary">
                <h5 class="modal-title text-white">Add New Name</h5>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Type <span class="text-danger">*</span></label>
                    <select name="type" class="form-control" required>
                        <option value="component">Component</option>
                        <option value="testing">Testing</option>
                    </select>
                </div>
                <div class="form-group mt-3">
                    <label>Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="name" placeholder="Enter name" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="$('#addModal').modal('hide')">Close</button>
                <button type="submit" class="btn btn-primary">Save</button>
            </div>
        </form>
    </div>
  </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
        <form id="editForm" method="POST">
            @csrf
            @method('PUT')
            <div class="modal-header bg-info">
                <h5 class="modal-title text-white">Edit Name</h5>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Type <span class="text-danger">*</span></label>
                    <select name="type" id="editType" class="form-control" required>
                        <option value="component">Component</option>
                        <option value="testing">Testing</option>
                    </select>
                </div>
                <div class="form-group mt-3">
                    <label>Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="name" id="editName" placeholder="Enter name" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="$('#editModal').modal('hide')">Close</button>
                <button type="submit" class="btn btn-info text-white">Update</button>
            </div>
        </form>
    </div>
  </div>
</div>

<script>
    function editItem(id, type, name) {
        document.getElementById('editForm').action = "/{{ $company }}/admin-index/component-testing-master/" + id;
        document.getElementById('editType').value = type;
        document.getElementById('editName').value = name;
        $('#editModal').modal('show');
    }
</script>
</body>
