<div class="tab-pane fade" id="credentials">

@php
    $isProjectLocked = in_array($project->status, ['completed', 'rejected']);
@endphp


    <div class="card shadow-sm border-0">

        <div class="card-header bg-white d-flex justify-content-between align-items-center">

            <div>
                <h5 class="mb-0">Portal Credentials</h5>
                <small class="text-muted">
                    Government portal login details for this project
                </small>
            </div>
            
            @if(
            \App\Helpers\PermissionHelper::hasPermission('Portal Credentials', 'add') &&
            !$isProjectLocked
        )
            <button type="button" class="btn btn-dark btn-sm" id="addCredentialBtn">
                <i class="fa fa-plus"></i> Add Credential
            </button>
            @endif

        </div>

        <div class="card-body">

            @if(isset($credentials) && $credentials->count())

                <div class="table-responsive">
                    
                    @php
                    $hasCredentialActions =
                        \App\Helpers\PermissionHelper::hasPermission('Portal Credentials', 'reveal_credentials') ||
                        \App\Helpers\PermissionHelper::hasPermission('Portal Credentials', 'edit') ||
                        \App\Helpers\PermissionHelper::hasPermission('Portal Credentials', 'delete');
                    @endphp

                    <table class="table table-bordered align-middle">

                        <thead class="bg-light">
                            <tr>
                                <th>#</th>
                                <th>Portal</th>
                                <th>Login ID</th>
                                <th>Mobile</th>
                                <th>Password</th>
                                <th width="260">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($credentials as $key => $credential)
                                <tr>
                                    <td>{{ $key + 1 }}</td>

                                    <td>
                                        {{ strtoupper(str_replace('_', ' ', $credential->portal_name)) }}
                                    </td>

                                    <td>{{ $credential->login_id }}</td>

                                    <td>{{ $credential->registered_mobile ?? '-' }}</td>

                                    <td>
                                        <span id="passwordText{{ $credential->id }}">********</span>
                                    </td>

                                    <td class="text-nowrap">
                                        
                                        @if(\App\Helpers\PermissionHelper::hasPermission('Portal Credentials', 'reveal_credentials'))
                                        <button type="button"
                                                class="btn btn-info btn-sm reveal-password"
                                                data-id="{{ $credential->id }}"
                                                data-url="{{ route('admin.projects.credentials.reveal', $credential->id) }}">
                                            Reveal
                                        </button>
                                        @endif
                                        
                                        @if(
                                        \App\Helpers\PermissionHelper::hasPermission('Portal Credentials', 'edit') &&
                                        !$isProjectLocked
                                    )
                                        <button type="button"
                                                class="btn btn-warning btn-sm editCredentialBtn"
                                                data-id="{{ $credential->id }}"
                                                data-portal="{{ $credential->portal_name }}"
                                                data-login="{{ $credential->login_id }}"
                                                data-mobile="{{ $credential->registered_mobile }}">
                                            Edit
                                        </button>
                                        @endif
                                        
                                        @if(
                                            \App\Helpers\PermissionHelper::hasPermission('Portal Credentials', 'delete') &&
                                            !$isProjectLocked
                                        )
                                        <form action="{{ route('admin.projects.credentials.delete', $credential->id) }}"
                                              method="POST"
                                              class="d-inline">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Delete credential?')">
                                                Delete
                                            </button>
                                        </form>
                                        @endif
                                        
                                        @if(!$hasCredentialActions)
                                            <span class="text-muted">No Actions</span>
                                        @endif

                                    </td>
                                </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>

            @else

                <div class="text-center py-5">
                    <i class="fa fa-key fa-3x text-muted mb-3"></i>

                    <h6 class="text-muted">No Portal Credentials Found</h6>

                    <small class="text-muted">
                        Add PARIVESH or MPPCB portal credentials.
                    </small>
                </div>

            @endif

        </div>

    </div>

</div>

{{-- ADD CREDENTIAL MODAL --}}
@if(
    \App\Helpers\PermissionHelper::hasPermission('Portal Credentials', 'add') &&
    !$isProjectLocked
)
<div class="modal fade" id="credentialModal" tabindex="-1">

    <div class="modal-dialog">

        <form action="{{ route('admin.projects.credentials.store', $project->id) }}"
              method="POST">
            @csrf

            <div class="modal-content">

                <div class="modal-header d-flex justify-content-between align-items-center">

                    <h5 class="modal-title mb-0">Add Portal Credential</h5>

                    <button type="button"
                            id="closeCredentialModal"
                            style="border:none;background:none;font-size:28px;font-weight:bold;line-height:1;cursor:pointer;margin-left:auto;">
                        &times;
                    </button>

                </div>

                <div class="modal-body">

                    <div class="form-group">
                        <label>Portal</label>

                        <select name="portal_name"
                                class="form-control"
                                required>
                            <option value="">Select Portal</option>
                            <option value="parivesh">PARIVESH</option>
                            <option value="mppcb_xgn">MPPCB XGN</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Login ID</label>

                        <input type="text"
                               name="login_id"
                               class="form-control"
                               required>
                    </div>

                    <div class="form-group">
                        <label>Password</label>

                        <input type="text"
                               name="password"
                               class="form-control"
                               required>
                    </div>

                    <div class="form-group">
                        <label>Registered Mobile</label>

                        <input type="text"
                               name="registered_mobile"
                               class="form-control">
                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button"
                            class="btn btn-light border"
                            id="cancelCredentialModal">
                        Cancel
                    </button>

                    <button type="submit"
                            class="btn btn-dark">
                        Save Credential
                    </button>

                </div>

            </div>

        </form>

    </div>

</div>
@endif

{{-- REVEAL PASSWORD MODAL --}}
@if(\App\Helpers\PermissionHelper::hasPermission('Portal Credentials', 'reveal_credentials'))
<div class="modal fade" id="revealPasswordModal" tabindex="-1">

    <div class="modal-dialog">

        <div class="modal-content">

            <div class="modal-header d-flex justify-content-between align-items-center">

                <h5 class="modal-title mb-0">Portal Password</h5>

                <button type="button"
                        id="closeRevealPasswordModal"
                        style="border:none;background:none;font-size:28px;font-weight:bold;line-height:1;cursor:pointer;margin-left:auto;">
                    &times;
                </button>

            </div>

            <div class="modal-body">

                <label class="fw-bold">Password</label>

                <div class="input-group">
                    <input type="text"
                           id="revealedPassword"
                           class="form-control"
                           readonly>

                    <button type="button"
                            class="btn btn-dark"
                            id="copyPasswordBtn">
                        Copy
                    </button>
                </div>

                <small class="text-muted d-block mt-2">
                    Use this password only for official portal login.
                </small>

            </div>

            <div class="modal-footer">
                <button type="button"
                        class="btn btn-light border"
                        id="cancelRevealPasswordModal">
                    Close
                </button>
            </div>

        </div>

    </div>

</div>
@endif

{{-- EDIT CREDENTIAL MODAL --}}
@if(
    \App\Helpers\PermissionHelper::hasPermission('Portal Credentials', 'edit') &&
    !$isProjectLocked
)
<div class="modal fade" id="editCredentialModal" tabindex="-1">

    <div class="modal-dialog">

        <form id="editCredentialForm" method="POST">
            @csrf
            @method('PUT')

            <div class="modal-content">

                <div class="modal-header d-flex justify-content-between align-items-center">

                    <h5 class="modal-title mb-0">Edit Credential</h5>

                    <button type="button"
                            id="closeEditCredentialModal"
                            style="border:none;background:none;font-size:28px;font-weight:bold;line-height:1;cursor:pointer;margin-left:auto;">
                        &times;
                    </button>

                </div>

                <div class="modal-body">

                    <div class="form-group">
                        <label>Portal</label>

                        <select name="portal_name"
                                id="editPortal"
                                class="form-control"
                                required>
                            <option value="">Select Portal</option>
                            <option value="parivesh">PARIVESH</option>
                            <option value="mppcb_xgn">MPPCB XGN</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Login ID</label>

                        <input type="text"
                               name="login_id"
                               id="editLogin"
                               class="form-control"
                               required>
                    </div>

                    <div class="form-group">
                        <label>Password</label>

                        <input type="text"
                               name="password"
                               id="editPassword"
                               class="form-control"
                               placeholder="Leave blank if unchanged">
                    </div>

                    <div class="form-group">
    <label>Registered Mobile</label>

    <input type="text"
           name="registered_mobile"
           id="editMobile"
           class="form-control"
           maxlength="10">

    <small class="text-danger d-none"
           id="mobileError">
    </small>
</div>

                </div>

                <div class="modal-footer">

                    <button type="button"
                            class="btn btn-light border"
                            id="cancelEditCredentialModal">
                        Cancel
                    </button>

                    <button type="submit"
                            class="btn btn-dark">
                        Update Credential
                    </button>

                </div>

            </div>

        </form>

    </div>

</div>
@endif

@push('scripts')
<script>
$(document).on('click', '#addCredentialBtn', function () {
    $('#credentialModal').modal('show');
});

$(document).on('click', '#closeCredentialModal, #cancelCredentialModal', function () {
    $('#credentialModal').modal('hide');
});

$(document).on('click', '.reveal-password', function () {

    let url = $(this).attr('data-url');

    $.ajax({
        url: url,
        type: 'POST',
        data: {
            _token: '{{ csrf_token() }}'
        },
        success: function (response) {
            if (response.status === true) {
                $('#revealedPassword').val(response.password);
                $('#revealPasswordModal').modal('show');
            } else {
                alert('Password not found.');
            }
        },
        error: function (xhr) {
            alert('Reveal failed. Check route/controller.');
            console.log(xhr.responseText);
        }
    });

});

$(document).on('click', '#closeRevealPasswordModal, #cancelRevealPasswordModal', function () {
    $('#revealPasswordModal').modal('hide');
    $('#revealedPassword').val('');
});

$(document).on('click', '#copyPasswordBtn', function () {
    let password = $('#revealedPassword').val();

    navigator.clipboard.writeText(password);

    $(this).text('Copied');

    setTimeout(() => {
        $('#copyPasswordBtn').text('Copy');
    }, 1200);
});

$(document).on('click', '.editCredentialBtn', function () {

    let id = $(this).attr('data-id');
    let portal = $(this).attr('data-portal').trim().toLowerCase();
    let login = $(this).attr('data-login');
    let mobile = $(this).attr('data-mobile');

    $('#editPortal').val(portal);

    $('#editLogin').val(login);
    $('#editMobile').val(mobile);
    $('#editPassword').val('');

    $('#editCredentialForm').attr('action', '/admin/credentials/' + id);

    $('#editCredentialModal').modal('show');
});

$('#editCredentialForm').submit(function(e){

    let mobile = $('#editMobile').val().trim();

    $('#mobileError').addClass('d-none').text('');

    if(mobile !== '' && !/^\d{10}$/.test(mobile))
    {
        e.preventDefault();

        $('#mobileError')
            .removeClass('d-none')
            .text('Mobile number must be exactly 10 digits.');

        return false;
    }
});

$(document).on('click', '#closeEditCredentialModal, #cancelEditCredentialModal', function () {
    $('#editCredentialModal').modal('hide');
});
</script>
@endpush