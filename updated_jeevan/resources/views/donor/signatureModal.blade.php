<!-- ================= SIGNATURE PAD MODAL ================= -->
<div class="modal fade" id="signatureModal" tabindex="-1" role="dialog" aria-labelledby="signatureModalLabel" aria-hidden="true" data-bs-backdrop="static" data-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content shadow-lg border-0" style="border-radius: 12px; overflow: hidden;">
            <div class="modal-header text-white" style="background: linear-gradient(135deg, #072643, #0d3b66); padding: 16px 24px;">
                <div>
                    <h5 class="modal-title font-weight-bold mb-0 text-white" id="signatureModalLabel">
                        <i class="fa fa-pen mr-2"></i> Donor Digital Signature
                    </h5>
                    <small class="text-light" style="opacity: 0.85;">
                        <span id="modalDonorName" class="font-weight-bold"></span> 
                        <span id="modalDonorUidBadge" class="badge bg-light text-dark ml-2"></span>
                    </small>
                </div>
                <button type="button" class="btn-close btn-close-white close text-white" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close" style="background: none; border: none; font-size: 24px; opacity: 0.9;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            
            <div class="modal-body p-4" style="background-color: #f8fafc;">
                <!-- Optional notice -->
                <div class="alert alert-info py-2 px-3 mb-3 d-flex align-items-center" style="font-size: 13px; border-radius: 6px;">
                    <i class="fa fa-info-circle mr-2 text-info" style="font-size: 16px;"></i>
                    <span><strong>Note:</strong> Donor signature is optional. Capture signature if available, otherwise it can be left blank.</span>
                </div>

                <!-- Existing Signature Preview Section (Hidden if not signed) -->
                <div id="existingSignatureSection" style="display: none;" class="mb-3 p-3 bg-white border rounded text-center">
                    <p class="font-weight-bold mb-2 text-muted" style="font-size: 13px;">CURRENT SAVED SIGNATURE</p>
                    <div style="background: #ffffff; border: 1px dashed #cbd5e1; border-radius: 8px; padding: 12px; display: inline-block;">
                        <img id="existingSignatureImg" src="" alt="Donor Signature" style="max-height: 120px; max-width: 100%; object-fit: contain;">
                    </div>
                    <div class="mt-2">
                        <button type="button" class="btn btn-sm btn-outline-danger" id="btnDeleteSignature">
                            <i class="fa fa-trash"></i> Remove Signature
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-primary ml-2" id="btnShowReSign">
                            <i class="fa fa-redo"></i> Re-sign / Update
                        </button>
                    </div>
                </div>

                <!-- Drawing Canvas Container -->
                <div id="padContainer" class="p-3 bg-white border rounded shadow-sm">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="font-weight-bold text-dark" style="font-size: 13px;">
                            <i class="fa fa-pencil-alt text-primary mr-1"></i> Sign on screen / tablet using finger, pen, or mouse:
                        </span>
                        <div>
                            <button type="button" class="btn btn-sm btn-secondary" id="btnClearPad" title="Clear canvas to re-sign">
                                <i class="fa fa-eraser"></i> Clear Pad
                            </button>
                        </div>
                    </div>

                    <div style="position: relative; width: 100%; height: 230px; background: #ffffff; border: 2px dashed #072643; border-radius: 8px; overflow: hidden; touch-action: none;">
                        <canvas id="signatureCanvas" style="width: 100%; height: 100%; display: block; cursor: crosshair;"></canvas>
                        <div style="position: absolute; bottom: 35px; left: 10%; right: 10%; height: 1px; background: #e2e8f0; pointer-events: none; border-bottom: 1px dashed #cbd5e1;"></div>
                        <div style="position: absolute; bottom: 8px; left: 0; right: 0; text-align: center; color: #94a3b8; font-size: 12px; pointer-events: none; user-select: none;">
                            Sign above this line
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer bg-light px-4 py-3 d-flex justify-content-between">
                <button type="button" class="btn btn-dark" data-dismiss="modal" data-bs-dismiss="modal">
                    Close
                </button>
                <button type="button" class="btn btn-primary px-4 font-weight-bold" id="btnSaveSignature">
                    <i class="fa fa-save mr-1"></i> Save Signature
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Signature Pad Script -->
<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>
<script>
let signaturePadInstance = null;
let currentDonorId = null;

function initSignaturePad() {
    const canvas = document.getElementById('signatureCanvas');
    if (!canvas) return;

    if (!signaturePadInstance) {
        signaturePadInstance = new SignaturePad(canvas, {
            backgroundColor: 'rgba(255, 255, 255, 0)',
            penColor: 'rgb(7, 38, 67)', // Dark Navy Blue ink
            minWidth: 1.5,
            maxWidth: 3.5
        });
    }
}

function resizeSignatureCanvas() {
    const canvas = document.getElementById('signatureCanvas');
    if (!canvas) return;

    const ratio = Math.max(window.devicePixelRatio || 1, 1);
    const rect = canvas.getBoundingClientRect();
    if (rect.width === 0 || rect.height === 0) return;

    canvas.width = rect.width * ratio;
    canvas.height = rect.height * ratio;
    const ctx = canvas.getContext('2d');
    ctx.scale(ratio, ratio);

    if (signaturePadInstance) {
        signaturePadInstance.clear();
    }
}

$(document).on('click', '.open-signature-pad', function() {
    currentDonorId = $(this).data('donor-id');
    const donorName = $(this).data('donor-name') || 'Donor';
    const donorUid = $(this).data('donor-uid') || '';
    const sigUrl = $(this).data('signature-url') || '';

    $('#modalDonorName').text(donorName);
    $('#modalDonorUidBadge').text(donorUid ? '#' + donorUid : '');

    if (sigUrl) {
        $('#existingSignatureImg').attr('src', sigUrl);
        $('#existingSignatureSection').show();
        $('#padContainer').hide();
        $('#btnSaveSignature').hide();
    } else {
        $('#existingSignatureImg').attr('src', '');
        $('#existingSignatureSection').hide();
        $('#padContainer').show();
        $('#btnSaveSignature').show();
    }

    if (window.bootstrap && bootstrap.Modal) {
        bootstrap.Modal.getOrCreateInstance(document.getElementById('signatureModal')).show();
    } else {
        $('#signatureModal').modal('show');
    }
});

$('#signatureModal').on('shown.bs.modal', function () {
    initSignaturePad();
    resizeSignatureCanvas();
});

$('#btnShowReSign').on('click', function() {
    $('#padContainer').slideDown();
    $('#btnSaveSignature').show();
    setTimeout(resizeSignatureCanvas, 150);
});

$('#btnClearPad').on('click', function() {
    if (signaturePadInstance) {
        signaturePadInstance.clear();
    }
});

$('#btnSaveSignature').on('click', function() {
    if (!signaturePadInstance || signaturePadInstance.isEmpty()) {
        Swal.fire({
            icon: 'warning',
            title: 'Empty Signature',
            text: 'Please provide a signature on the pad before saving.'
        });
        return;
    }

    const dataUrl = signaturePadInstance.toDataURL('image/png');
    const btn = $(this);
    btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Saving...');

    $.ajax({
        url: "{{ route('donors.save.signature', ['company' => $company ?? (request()->route('company') ?? (Auth::user()->blood_bank_name ? strtolower(str_replace(' ', '', Auth::user()->blood_bank_name)) : 'company'))]) }}",
        method: "POST",
        data: {
            _token: "{{ csrf_token() }}",
            donor_id: currentDonorId,
            signature: dataUrl
        },
        success: function(resp) {
            btn.prop('disabled', false).html('<i class="fa fa-save mr-1"></i> Save Signature');
            if (resp.success) {
                // Update table cell
                const cell = $('.donor-sig-status-' + currentDonorId);
                cell.html(`
                    <button type="button" 
                            class="btn btn-sm btn-success open-signature-pad" 
                            data-donor-id="${currentDonorId}" 
                            data-donor-name="${$('#modalDonorName').text()}"
                            data-donor-uid="${$('#modalDonorUidBadge').text().replace('#', '')}"
                            data-signature-url="${resp.signature}"
                            title="Signature Saved. Click to View or Re-sign">
                        <i class="fa fa-check"></i> Signed
                    </button>
                `);

                // Update action button if present
                const actBtn = $('.donor-sig-btn-' + currentDonorId);
                actBtn.removeClass('btn-warning text-white').addClass('btn-success')
                      .attr('data-signature-url', resp.signature)
                      .attr('title', 'View / Re-sign Signature');

                if (window.bootstrap && bootstrap.Modal) {
                    bootstrap.Modal.getOrCreateInstance(document.getElementById('signatureModal')).hide();
                } else {
                    $('#signatureModal').modal('hide');
                }

                Swal.fire({
                    icon: 'success',
                    title: 'Saved!',
                    text: resp.message || 'Donor signature saved successfully.',
                    timer: 2000,
                    showConfirmButton: false
                });
            }
        },
        error: function(xhr) {
            btn.prop('disabled', false).html('<i class="fa fa-save mr-1"></i> Save Signature');
            const msg = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Failed to save signature. Please try again.';
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: msg
            });
        }
    });
});

$('#btnDeleteSignature').on('click', function() {
    Swal.fire({
        title: 'Remove Signature?',
        text: 'Are you sure you want to remove the existing signature for this donor?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, remove it!'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: "{{ route('donors.delete.signature', ['company' => $company ?? (request()->route('company') ?? (Auth::user()->blood_bank_name ? strtolower(str_replace(' ', '', Auth::user()->blood_bank_name)) : 'company'))]) }}",
                method: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    donor_id: currentDonorId
                },
                success: function(resp) {
                    if (resp.success) {
                        const cell = $('.donor-sig-status-' + currentDonorId);
                        cell.html(`
                            <button type="button" 
                                    class="btn btn-sm btn-warning text-white open-signature-pad" 
                                    data-donor-id="${currentDonorId}" 
                                    data-donor-name="${$('#modalDonorName').text()}"
                                    data-donor-uid="${$('#modalDonorUidBadge').text().replace('#', '')}"
                                    data-signature-url=""
                                    title="Click to Add Signature (Optional)">
                                <i class="fa fa-pen"></i> Sign
                            </button>
                        `);

                        const actBtn = $('.donor-sig-btn-' + currentDonorId);
                        actBtn.removeClass('btn-success').addClass('btn-warning text-white')
                              .attr('data-signature-url', '')
                              .attr('title', 'Add Signature (Optional)');

                        if (window.bootstrap && bootstrap.Modal) {
                            bootstrap.Modal.getOrCreateInstance(document.getElementById('signatureModal')).hide();
                        } else {
                            $('#signatureModal').modal('hide');
                        }

                        Swal.fire({
                            icon: 'success',
                            title: 'Removed',
                            text: 'Signature removed successfully.',
                            timer: 2000,
                            showConfirmButton: false
                        });
                    }
                },
                error: function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Failed to remove signature.'
                    });
                }
            });
        }
    });
});
</script>
