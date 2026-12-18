<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
.hidden { display: none; }

/* Increase Select2 input height */
.select2-container .select2-selection--single {
    height: 35px !important;
    display: flex;
    align-items: center;
    font-size: 16px;  
    color: black;
}
.select2-results__option {
    padding: 4px;
    user-select: none;
    color: black !important;
    -webkit-user-select: none;
}
.select2-container--default .select2-selection--single .select2-selection__arrow b {
    margin-top: -5px !important;
}
/* Adjust the rendered text */
.select2-container--default .select2-selection--single .select2-selection__rendered {
    line-height: 38px !important;
}
/* Adjust the arrow position */
.select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 40px !important;
}
.select2-container--default .select2-results__option--highlighted.select2-results__option--selectable {
    background-color: #e7211c !important; 
    color: white !important;
}
.select2-container .select2-search--inline .select2-search__field {
    box-sizing: border-box;
    border: none;
    font-size: 100%;
    margin-top: 5px !important;
    margin-left: 5px;
    padding: 5px !important;
    max-width: 100%;
    resize: none;
    height: 26px !important;
    vertical-align: bottom;
    font-family: sans-serif;
    overflow: hidden;
    word-break: keep-all;
}
.select2-container--default .select2-selection--single .select2-selection__clear {
    margin-top:5px !important;
}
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

      <div class="card">
        <div class="card-body">
          <h4 class="card-title">Create Component and Testing Price</h4>

          <form method="POST"
                action="{{ route('pricing.storePricing', ['company' => $company]) }}">
            @csrf

            <div class="row">

              {{-- Blood Bank --}}
              <div class="form-group col-md-4">
                <label>Blood Bank <span class="text-danger">*</span></label>
                <select name="blood_bank_name" id="bloodBankSelect"
                        class="form-control" required>
                  <option value="">-- Select Blood Bank --</option>
                  @foreach($bloodBanks as $bank)
                    <option value="{{ $bank->blood_bank_name }}">
                      {{ $bank->blood_bank_name }}
                    </option>
                  @endforeach
                </select>
              </div>

              {{-- Type --}}
              <div class="form-group col-md-4">
                <label>Type <span class="text-danger">*</span></label>
                <select name="type" id="typeSelect" class="form-control">
                  <option value="">-- Select Type --</option>
                  <option value="component">Component</option>
                  <option value="testing">Testing</option>
                </select>
              </div>

              {{-- Name --}}
             <div class="form-group col-md-4" id="nameWrapper" hidden>
  <label>Name <span class="text-danger">*</span></label>
  
  <div class="input-group" id="componentSelectWrapper" style="display:none;">
      <select id="componentSelect" class="form-control hospital-select" style="width: 80%;">
        <option value="" data-id="">-- Select Component --</option>
        @foreach($masterComponents as $c)
        <option value="{{ $c->name }}" data-id="{{ $c->id }}">{{ $c->name }}</option>
        @endforeach
      </select>
      <div class="input-group-append">
          <button type="button" class="btn btn-danger" onclick="openAddModal()" title="Add">
              <i class="fa fa-plus text-white"></i>
          </button>
      </div>
  </div>

  <div class="input-group" id="testingSelectWrapper" style="display:none;">
      <select id="testingSelect" class="form-control hospital-select" style="width: 80%;">
        <option value="" data-id="">-- Select Testing --</option>
        @foreach($masterTestings as $t)
        <option value="{{ $t->name }}" data-id="{{ $t->id }}">{{ $t->name }}</option>
        @endforeach
      </select>
      <div class="input-group-append">
          <button type="button" class="btn btn-danger" onclick="openAddModal()" title="Add">
              <i class="fa fa-plus text-white"></i>
          </button>
      </div>
  </div>

</div>

<!-- Add Modal -->
<div class="modal fade" id="addNameModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header bg-danger">
        <h5 class="modal-title text-white">Add New Name</h5>
      </div>
      <div class="modal-body">
        <div class="form-group">
          <label>New Name <span class="text-danger">*</span></label>
          <input type="text" class="form-control" id="newNameInput" placeholder="Enter name">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" onclick="$('#addNameModal').modal('hide')">Close</button>
        <button type="button" class="btn btn-danger text-white" id="saveNameBtn">Add</button>
      </div>
    </div>
  </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editNameModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header bg-primary">
        <h5 class="modal-title text-white">Edit Name</h5>
      </div>
      <div class="modal-body">
        <div class="form-group">
          <label>Name <span class="text-danger">*</span></label>
          <input type="text" class="form-control" id="editNameInput" placeholder="Enter name">
          <input type="hidden" id="editMasterId">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" onclick="$('#editNameModal').modal('hide')">Close</button>
        <button type="button" class="btn btn-primary text-white" id="updateNameBtn">Update</button>
      </div>
    </div>
  </div>
</div>


              {{-- Price --}}
              <div class="form-group col-md-4">
                <label>Pricing (₹)</label>
                <input type="number" name="price" class="form-control">
              </div>

            </div>

            <div class="text-right mt-3">
              <button class="btn btn-primary">Save Pricing</button>
              <a href="{{ route('pricing.indexPricing',['company'=>$company]) }}"
                 class="btn btn-dark">Back</a>
            </div>

          </form>
        </div>
      </div>

    </div>
    <x-footer />
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {

  const bank = document.getElementById('bloodBankSelect');
  const type = document.getElementById('typeSelect');
  const wrapper = document.getElementById('nameWrapper');
  const componentWrapper = document.getElementById('componentSelectWrapper');
  const testingWrapper = document.getElementById('testingSelectWrapper');
  const component = document.getElementById('componentSelect');
  const testing = document.getElementById('testingSelect');

  // Initialize select2 with custom template
  function formatMasterOption(state) {
    if (!state.id || state.id === "") {
        return state.text;
    }
    const id = $(state.element).data('id');
    if (!id) return state.text;

    const $state = $(
        '<div style="display: flex; justify-content: space-between; align-items: center; width: 100%;">' +
          '<span style="padding-right: 15px;">' + state.text + '</span>' +
          '<div style="display:flex; gap: 4px;">' +
             '<button type="button" class="btn btn-primary btn-sm edit-master" style="padding: 2px 6px; font-size:12px; line-height:1;" data-id="'+id+'" data-name="'+state.text+'"><i class="fa fa-edit text-white"></i></button>' +
             '<button type="button" class="btn btn-danger btn-sm delete-master" style="padding: 2px 6px; font-size:12px; line-height:1;" data-id="'+id+'" data-name="'+state.text+'"><i class="fa fa-trash text-white"></i></button>' +
          '</div>' +
        '</div>'
    );
    return $state;
  }

  $('#componentSelect').select2({ templateResult: formatMasterOption });
  $('#testingSelect').select2({ templateResult: formatMasterOption });

  function resetOptions(select) {
    [...select.options].forEach(o => o.disabled = false);
    $(select).select2({ templateResult: formatMasterOption }); // Refresh select2
  }

  async function loadExisting(typeValue) {
    if (!bank.value || !typeValue) return;

    const res = await fetch(
      `{{ route('pricing.existingNames') }}?blood_bank_name=${bank.value}&type=${typeValue}`
    );
    const used = await res.json();

    const active = typeValue === 'component' ? component : testing;
    resetOptions(active);

    [...active.options].forEach(o => {
      if (used.includes(o.value)) o.disabled = true;
    });
    $(active).select2({ templateResult: formatMasterOption }); // Refresh select2
  }

  function toggle() {
    // HARD RESET
    wrapper.hidden = true;
    componentWrapper.style.display = 'none';
    testingWrapper.style.display = 'none';
    component.removeAttribute('name');
    testing.removeAttribute('name');

    if (!type.value) return;

    wrapper.hidden = false;

    if (type.value === 'component') {
      componentWrapper.style.display = 'flex';
      component.name = 'name';
      loadExisting('component');
    } 
    else if (type.value === 'testing') {
      testingWrapper.style.display = 'flex';
      testing.name = 'name';
      loadExisting('testing');
    }
  }

  type.addEventListener('change', toggle);
  bank.addEventListener('change', () => {
    if (type.value) loadExisting(type.value);
  });

  window.openAddModal = function() {
    if (!type.value) {
        alert("Please select a Type first (Component or Testing).");
        return;
    }
    $('#addNameModal').modal('show');
  };

  document.getElementById('saveNameBtn').addEventListener('click', function() {
    const newName = document.getElementById('newNameInput').value.trim();
    if (!newName) {
      alert("Please enter a name");
      return;
    }
    
    const typeValue = type.value;
    const activeSelect = typeValue === 'component' ? component : testing;
    
    // Send AJAX request to save to database
    fetch("{{ route('component-testing-master.store', ['company' => $company]) }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}",
            "Accept": "application/json"
        },
        body: JSON.stringify({ type: typeValue, name: newName })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            if (activeSelect) {
                const option = new Option(newName, newName, true, true);
                option.setAttribute('data-id', data.id);
                activeSelect.add(option);
                $(activeSelect).trigger('change');
            }
            $('#addNameModal').modal('hide');
            document.getElementById('newNameInput').value = "";
        } else {
            alert("Error saving item.");
        }
    })
    .catch(err => alert("Something went wrong"));
  });
  
  // Prevent Select2 from closing when interacting with buttons
  $(document).on('mousedown click', '.edit-master, .delete-master', function(e) {
      e.preventDefault();
      e.stopPropagation();
  });

  $(document).on('mouseup', '.edit-master', function(e) {
    e.preventDefault();
    e.stopPropagation();
    
    const id = $(this).attr('data-id');
    const name = $(this).attr('data-name');
    
    document.getElementById('editNameInput').value = name;
    document.getElementById('editMasterId').value = id;
    
    $('#componentSelect').select2('close');
    $('#testingSelect').select2('close');
    
    $('#editNameModal').modal('show');
  });

  document.getElementById('updateNameBtn').addEventListener('click', function() {
    const newName = document.getElementById('editNameInput').value.trim();
    const id = document.getElementById('editMasterId').value;
    const typeValue = type.value;
    const activeSelect = typeValue === 'component' ? component : testing;
    
    if (!newName) {
      alert("Please enter a name");
      return;
    }
    
    fetch(`{{ url($company.'/admin-index/component-testing-master') }}/${id}`, {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}",
            "Accept": "application/json"
        },
        body: JSON.stringify({ _method: "PUT", type: typeValue, name: newName })
    })
    .then(res => {
        if(res.ok) {
            // Update the option text and value
            const optionToUpdate = Array.from(activeSelect.options).find(opt => opt.getAttribute('data-id') == id);
            if (optionToUpdate) {
                optionToUpdate.value = newName;
                optionToUpdate.text = newName;
            }
            $(activeSelect).select2({ templateResult: formatMasterOption }).trigger('change');
            $('#editNameModal').modal('hide');
        } else {
            alert("Error updating item.");
        }
    })
    .catch(err => alert("Something went wrong"));
  });

  $(document).on('mouseup', '.delete-master', function(e) {
    e.preventDefault();
    e.stopPropagation();
    
    const id = $(this).attr('data-id');
    const name = $(this).attr('data-name');
    
    if (!confirm(`Are you sure you want to delete '${name}'?`)) {
        return;
    }
    
    const typeValue = type.value;
    const activeSelect = typeValue === 'component' ? component : testing;
    
    fetch(`{{ url($company.'/admin-index/component-testing-master') }}/${id}`, {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}",
            "Accept": "application/json"
        },
        body: JSON.stringify({ _method: "DELETE" })
    })
    .then(res => {
        if(res.ok) {
            // Remove the option
            const optionToRemove = Array.from(activeSelect.options).find(opt => opt.getAttribute('data-id') == id);
            if (optionToRemove) {
                activeSelect.removeChild(optionToRemove);
            }
            $(activeSelect).val(null).select2({ templateResult: formatMasterOption }).trigger('change');
            $('#componentSelect').select2('close');
            $('#testingSelect').select2('close');
        } else {
            alert("Error deleting item.");
        }
    })
    .catch(err => alert("Something went wrong"));
  });
});
</script>

