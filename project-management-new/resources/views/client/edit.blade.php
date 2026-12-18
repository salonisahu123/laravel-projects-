@extends('layouts.app')
@section('title') Edit Client @endsection

@section('content')

@component('components.breadcrumb')
    @slot('li_1') Client @endslot
    @slot('title') Edit Client @endslot
@endcomponent

@php
$permission = DB::table('permissions')
    ->where('role_id', Auth::user()->role_id)
    ->first();
@endphp

<div class="row">
    <div class="col-xl-12">
        <div class="card">

            <div class="card-header">
                <h4 class="card-title mb-0">Edit Client</h4>
            </div>

            <div class="card-body">

                {{-- 🔥 PERMISSION CHECK --}}
                @if(Auth::user()->is_admin == 'ADM' || ($permission && $permission->client_edit == 2))

                    <form action="{{ route('clients.update', $client->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row">

                            <!-- NAME -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Name <span class="text-danger">*</span></label>
                                <input type="text" name="name"
                                       class="form-control @error('name') is-invalid @enderror"
                                       value="{{ old('name', $client->name) }}">
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <!-- EMAIL -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" name="email"
                                       class="form-control @error('email') is-invalid @enderror"
                                       value="{{ old('email', $client->email) }}">
                                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                        </div>

                        <div class="row">

                            <!-- MOBILE -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Mobile No <span class="text-danger">*</span></label>
                                <input type="text" name="mobile_no"
                                       class="form-control @error('mobile_no') is-invalid @enderror"
                                       value="{{ old('mobile_no', $client->mobile_no) }}">
                                @error('mobile_no') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <!-- ROLE -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Role</label>
                                <input type="text" class="form-control" value="Client (Auto Assigned)" readonly>
                            </div>

                        </div>

                        <div class="row">

                            <!-- ADDRESS -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Address</label>
                                <input type="text" name="address"
                                       class="form-control @error('address') is-invalid @enderror"
                                       value="{{ old('address', $client->address) }}">
                                @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <!-- IMAGE -->
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Image</label>
                                <input type="file" name="image" class="form-control" id="imageInput">

                                @if($client->image)
                                    <img src="{{ asset('uploads/client/' . $client->image) }}"
                                         width="80" height="80"
                                         class="rounded mt-2"
                                         id="currentImage">
                                @endif

                                <img id="imagePreview"
                                     src=""
                                     width="80" height="80"
                                     class="rounded mt-2"
                                     style="display:none; object-fit:cover;">
                            </div>

                            <!-- PASSWORD -->
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Password <small>(optional)</small></label>

                                <div class="input-group">
                                    <input type="password" name="password" id="password"
                                           class="form-control"
                                           placeholder="Enter new password">

                                    <span class="input-group-text" onclick="togglePassword()" style="cursor:pointer;">
                                        <i class="ri-eye-line" id="toggleIcon"></i>
                                    </span>
                                </div>
                            </div>

                        </div>

                        <div class="row">

                            <div class="col-md-12 mb-3">
                                <label class="form-label">Bio</label>

                                <textarea name="bio"
                                    class="form-control @error('bio') is-invalid @enderror"
                                    rows="3">{{ old('bio', $client->bio) }}</textarea>

                                @error('bio')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>

                        <!-- CLIENT & EMPLOYEE DOCUMENTS MANAGEMENT -->
                        <div class="card border rounded-3 p-3 mb-4 bg-light">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h6 class="fw-bold text-dark mb-0">
                                    <i class="ri-file-upload-line text-primary me-1"></i> Client &amp; Employee Documents
                                </h6>
                                <span class="badge bg-primary-subtle text-primary">{{ count($clientDocuments ?? []) }} Document(s)</span>
                            </div>
                            <p class="text-muted small mb-3">View existing files or upload additional contracts, employee/staff verification docs, KYC, GST, or project files.</p>

                            {{-- Existing Documents List --}}
                            @if(isset($clientDocuments) && count($clientDocuments) > 0)
                                <div class="table-responsive bg-white rounded-2 border mb-3">
                                    <table class="table table-sm table-hover align-middle mb-0 small">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Document Title</th>
                                                <th>Type</th>
                                                <th>File</th>
                                                <th>Uploaded</th>
                                                <th class="text-end">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($clientDocuments as $doc)
                                                <tr id="doc-row-{{ $doc->id }}">
                                                    <td>
                                                        <div class="fw-semibold text-dark">
                                                            <i class="{{ $doc->icon_class }} me-1 fs-6"></i>
                                                            {{ $doc->document_title }}
                                                        </div>
                                                        @if($doc->notes)
                                                            <small class="text-muted d-block" style="font-size:11px;">{{ $doc->notes }}</small>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <span class="badge {{ $doc->badge_class }}">{{ $doc->formatted_type }}</span>
                                                    </td>
                                                    <td>
                                                        <span class="text-muted" style="font-size:11.5px;">{{ $doc->original_name }} ({{ $doc->file_size }})</span>
                                                    </td>
                                                    <td>
                                                        <span class="text-muted" style="font-size:11.5px;">{{ $doc->created_at ? $doc->created_at->format('d M Y') : '-' }}</span>
                                                    </td>
                                                    <td class="text-end">
                                                        <div class="d-inline-flex align-items-center gap-1">
                                                            <button type="button"
                                                                    class="btn btn-sm btn-info py-0 px-2 btn-preview-doc text-white"
                                                                    data-id="{{ $doc->id }}"
                                                                    data-title="{{ $doc->document_title }}"
                                                                    data-type="{{ $doc->formatted_type }}"
                                                                    data-client-name="{{ $client->name }}"
                                                                    data-client-mobile="{{ $client->mobile_no }}"
                                                                    data-file-name="{{ $doc->original_name }}"
                                                                    data-file-size="{{ $doc->file_size }}"
                                                                    data-url="{{ asset($doc->file_path) }}"
                                                                    data-ext="{{ strtolower($doc->file_extension ?: pathinfo($doc->file_path, PATHINFO_EXTENSION)) }}"
                                                                    title="View Document Photo / File">
                                                                <i class="ri-eye-line me-1"></i> View
                                                            </button>
                                                            <button type="button"
                                                                    class="btn btn-sm btn-primary py-0 px-1.5 btn-share-chat shadow-none"
                                                                    data-id="{{ $doc->id }}"
                                                                    data-title="{{ $doc->document_title }}"
                                                                    data-type="{{ $doc->formatted_type }}"
                                                                    data-client-name="{{ $client->name }}"
                                                                    data-file-name="{{ $doc->original_name }}"
                                                                    data-file-size="{{ $doc->file_size }}"
                                                                    data-url="{{ asset($doc->file_path) }}"
                                                                    data-ext="{{ strtolower($doc->file_extension ?: pathinfo($doc->file_path, PATHINFO_EXTENSION)) }}"
                                                                    title="Share / Forward Document">
                                                                <i class="ri-share-forward-line"></i>
                                                            </button>
                                                            <a href="{{ asset($doc->file_path) }}" target="_blank" download class="btn btn-sm btn-outline-secondary py-0 px-1.5" title="Download Document">
                                                                <i class="ri-download-2-line"></i>
                                                            </a>
                                                            <button type="button" class="btn btn-sm btn-outline-danger py-0 px-1.5 btn-delete-doc" data-id="{{ $doc->id }}" title="Delete Document">
                                                                <i class="ri-delete-bin-line"></i>
                                                            </button>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif

                            {{-- Upload Additional Documents --}}
                            <div class="p-3 bg-white rounded-2 border">
                                <h6 class="small fw-bold text-dark mb-2"><i class="ri-add-circle-line text-success me-1"></i> Upload Additional Document(s):</h6>
                                <div class="row">
                                    <div class="col-md-4 mb-2">
                                        <label class="form-label small fw-semibold text-dark">Document Title</label>
                                        <input type="text" name="document_title" class="form-control form-control-sm" placeholder="e.g. Employee ID, GST, NDA">
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <label class="form-label small fw-semibold text-dark">Document Category</label>
                                        <select name="document_type" class="form-select form-select-sm">
                                            <option value="employee_doc">👤 Employee / Staff Document</option>
                                            <option value="agreement">📄 Service Agreement</option>
                                            <option value="contract">📜 Contract / SOW</option>
                                            <option value="kyc">🪪 KYC / ID Proof</option>
                                            <option value="gst">🏢 GST / Company Registration</option>
                                            <option value="proposal">💼 Proposal / Quotation</option>
                                            <option value="general" selected>📁 General Attachment</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <label class="form-label small fw-semibold text-dark">Select File(s)</label>
                                        <input type="file" name="documents[]" multiple class="form-control form-control-sm" accept=".pdf,.doc,.docx,.xls,.xlsx,.png,.jpg,.jpeg,.zip">
                                        <small class="text-muted" style="font-size:11px;">PDF, Word, Excel, Images, Zip up to 25MB (multiple allowed)</small>
                                    </div>
                                    <div class="col-md-12 mt-1">
                                        <label class="form-label small fw-semibold text-dark">Notes (Optional)</label>
                                        <input type="text" name="document_notes" class="form-control form-control-sm" placeholder="Brief note about the document(s)...">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn btn-primary">Update Client</button>
                            <a href="{{ route('clients.index') }}" class="btn btn-secondary">Back</a>
                        </div>

                    </form>

                    {{-- ================= MODAL: PREVIEW DOCUMENT PHOTO / FILE ================= --}}
                    <div class="modal fade" id="modalPreviewDoc" tabindex="-1" aria-labelledby="modalPreviewDocLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-lg">
                            <div class="modal-content border-0 shadow-lg" style="border-radius:16px; overflow:hidden;">
                                <div class="modal-header bg-white border-bottom py-3 px-4" style="border-top-left-radius:16px; border-top-right-radius:16px;">
                                    <div class="d-flex align-items-center gap-3 text-truncate">
                                        <div class="rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center shadow-sm me-3" style="width:40px; height:40px; flex-shrink:0;">
                                            <i class="ri-image-line fs-5"></i>
                                        </div>
                                        <div>
                                            <h6 class="modal-title fw-bold text-dark mb-0 text-truncate" id="modalPreviewDocTitle">Document Photo Preview</h6>
                                            <small class="text-muted" style="font-size:11px;">Document Preview</small>
                                        </div>
                                    </div>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body p-4 text-center" style="min-height:350px; background-color:#f8fafc; display:flex; align-items:center; justify-content:center;">
                                    <div id="modalPreviewContent" class="w-100 d-flex flex-column align-items-center justify-content-center">
                                        <!-- Dynamic preview loaded here -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- WhatsApp Forward Modal (Exact WhatsApp Design) --}}
                    @include('chat.partials.whatsapp_forward_modal')

                @else

                    {{-- ❌ NO PERMISSION --}}
                    <div class="alert alert-danger text-center">
                        You do not have permission to edit client.
                    </div>

                @endif

            </div>
        </div>
    </div>
</div>

@endsection

@section('script')

<script>

// PASSWORD TOGGLE
function togglePassword(){
    let input = document.getElementById('password');
    let icon = document.getElementById('toggleIcon');

    if(input.type === 'password'){
        input.type = 'text';
        icon.classList.remove('ri-eye-line', 'fa-eye');
        icon.classList.add('ri-eye-off-line', 'fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('ri-eye-off-line', 'fa-eye-slash');
        icon.classList.add('ri-eye-line', 'fa-eye');
    }
}

// IMAGE PREVIEW
document.getElementById('imageInput').addEventListener('change', function(e){

    let file = e.target.files[0];

    if(file){
        let reader = new FileReader();

        reader.onload = function(e){
            let img = document.getElementById('imagePreview');
            img.src = e.target.result;
            img.style.display = 'block';

            let current = document.getElementById('currentImage');
            if(current) current.style.display = 'none';
        }

        reader.readAsDataURL(file);
    }
});

// DOCUMENT PREVIEW HANDLER (PHOTO / PDF / FILE)
document.addEventListener('click', function(e) {
    const btn = e.target.closest('.btn-preview-doc');
    if (!btn) return;

    const title = btn.getAttribute('data-title') || 'Document Preview';
    const url = btn.getAttribute('data-url');
    let ext = (btn.getAttribute('data-ext') || '').toLowerCase().replace('.', '');
    if (!ext && url) {
        ext = url.split('.').pop().split(/[#?]/)[0].toLowerCase();
    }

    const titleEl = document.getElementById('modalPreviewDocTitle');
    const container = document.getElementById('modalPreviewContent');

    if (titleEl) titleEl.textContent = title;

    const imageExts = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg', 'bmp'];

    if (container) {
        if (imageExts.includes(ext)) {
            container.innerHTML = `
                <div class="text-center w-100 p-2">
                    <img src="${url}" alt="${title}" class="img-fluid rounded-3 shadow-sm bg-white p-1" style="max-height:75vh; max-width:100%; object-fit:contain; border:1px solid #e2e8f0;">
                    <div class="mt-2 text-dark fw-bold small">${title}</div>
                </div>
            `;
        } else if (ext === 'pdf') {
            container.innerHTML = `
                <iframe src="${url}" style="width:100%; height:75vh; border:none; border-radius:12px;" class="shadow-sm bg-white"></iframe>
            `;
        } else {
            container.innerHTML = `
                <div class="py-5 text-center bg-white rounded-3 p-4 shadow-sm border w-100" style="max-width:500px;">
                    <div class="mb-3 text-secondary" style="font-size:3.5rem;">
                        <i class="ri-file-text-line"></i>
                    </div>
                    <h6 class="fw-bold text-dark mb-1">${title}</h6>
                    <p class="text-muted small mb-3">Direct inline preview is not supported for <code>.${ext || 'this'}</code> format. You can download or open it in a new tab.</p>
                    <a href="${url}" target="_blank" download class="btn btn-primary px-4 shadow-sm">
                        <i class="ri-download-2-line me-1"></i> Open / Download File
                    </a>
                </div>
            `;
        }
    }

    const modalEl = document.getElementById('modalPreviewDoc');
    if (modalEl) {
        modalEl.setAttribute('data-current-id', btn.getAttribute('data-id') || '');
        modalEl.setAttribute('data-current-title', title);
        modalEl.setAttribute('data-current-type', btn.getAttribute('data-type') || 'Document');
        modalEl.setAttribute('data-current-client-name', btn.getAttribute('data-client-name') || '');
        modalEl.setAttribute('data-current-client-mobile', btn.getAttribute('data-client-mobile') || '');
        modalEl.setAttribute('data-current-file-name', btn.getAttribute('data-file-name') || '');
        modalEl.setAttribute('data-current-file-size', btn.getAttribute('data-file-size') || '');
        modalEl.setAttribute('data-current-url', url);

        const previewModal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
        previewModal.show();
    }
});

// ==========================================
// 💬 CHAT MODULE SHARE (EXACT WHATSAPP FORWARD MODAL)
// ==========================================
document.addEventListener('click', function(e) {
    const btn = e.target.closest('.btn-share-chat');
    if (!btn) return;
    e.preventDefault();
    openWhatsAppForwardModal({
        id: btn.getAttribute('data-id'),
        title: btn.getAttribute('data-title') || 'Document',
        type: btn.getAttribute('data-type') || 'Document',
        clientName: btn.getAttribute('data-client-name') || '',
        fileName: btn.getAttribute('data-file-name') || '',
        fileSize: btn.getAttribute('data-file-size') || '',
        url: btn.getAttribute('data-url') || '',
        ext: btn.getAttribute('data-ext') || ''
    });
});

// DELETE DOCUMENT HANDLER
document.querySelectorAll('.btn-delete-doc').forEach(btn => {
    btn.addEventListener('click', function() {
        const docId = this.getAttribute('data-id');
        if (!confirm('Are you sure you want to delete this document?')) return;
        
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || document.querySelector('input[name="_token"]')?.value;
        fetch(`/clients/documents/${docId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                const row = document.getElementById(`doc-row-${docId}`);
                if (row) row.remove();
            } else {
                alert(data.message || 'Failed to delete document.');
            }
        })
        .catch(err => {
            console.error(err);
            alert('An error occurred while deleting the document.');
        });
    });
});
</script>

@endsection