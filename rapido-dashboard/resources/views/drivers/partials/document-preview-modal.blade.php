<!-- Centered Transparent Lightbox Preview Modal for KYC Documents -->
<div class="modal fade" id="kycDocPreviewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered justify-content-center" style="max-width: 90vw;">
        <div class="modal-content bg-transparent border-0 shadow-none">
            <div class="d-flex flex-column align-items-center justify-content-center p-2">
                <!-- Floating Top Control Bar -->
                <div class="d-flex align-items-center justify-content-between gap-3 px-4 py-2 mb-3 rounded-pill shadow"
                     style="background: rgba(15, 23, 42, 0.85); backdrop-filter: blur(8px); color: #ffffff; min-width: 320px; max-width: 820px; width: 100%;">
                    <div class="d-flex align-items-center gap-2 text-truncate">
                        <i class="fa-solid fa-file-image text-danger"></i>
                        <span id="kycPreviewTitle" class="fw-semibold small text-truncate">Document Preview</span>
                    </div>
                    <div class="d-flex align-items-center gap-2 flex-shrink-0">
                        <a id="kycPreviewDownload" href="#" download class="btn btn-sm btn-outline-light py-0 px-2 rounded-pill" style="font-size: 0.75rem;" title="Download Document">
                            <i class="fa-solid fa-download me-1"></i> Save
                        </a>
                        <button type="button" class="btn btn-sm btn-danger py-0 px-2 rounded-pill" data-bs-dismiss="modal" style="font-size: 0.75rem;" aria-label="Close">
                            <i class="fa-solid fa-xmark"></i> Close
                        </button>
                    </div>
                </div>

                <!-- Centered Balanced Image Preview Container -->
                <div id="kycPreviewImageWrap" class="text-center">
                    <img id="kycPreviewImage"
                         src=""
                         alt="KYC Document Preview"
                         class="img-fluid rounded-3"
                         style="max-width: min(820px, 84vw); max-height: 75vh; width: auto; height: auto; object-fit: contain; background: transparent; box-shadow: 0 22px 55px rgba(0, 0, 0, 0.48); border: 2px solid rgba(255, 255, 255, 0.35);">
                </div>

                <!-- Centered PDF Preview Container -->
                <div id="kycPreviewPdfWrap" class="d-none">
                    <iframe id="kycPreviewPdf"
                            src=""
                            class="rounded-3 border-0 shadow-lg"
                            style="width: 820px; max-width: 86vw; height: 76vh; background: #ffffff;"></iframe>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    #kycDocPreviewModal.modal .modal-dialog {
        margin: 0 auto;
    }
    .modal-backdrop.show.kyc-transparent-backdrop {
        background-color: rgba(15, 23, 42, 0.65);
        backdrop-filter: blur(4px);
        opacity: 1 !important;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const modalEl = document.getElementById('kycDocPreviewModal');
    if (!modalEl) return;

    const previewImg = document.getElementById('kycPreviewImage');
    const previewImgWrap = document.getElementById('kycPreviewImageWrap');
    const previewPdf = document.getElementById('kycPreviewPdf');
    const previewPdfWrap = document.getElementById('kycPreviewPdfWrap');
    const previewTitle = document.getElementById('kycPreviewTitle');
    const previewDownload = document.getElementById('kycPreviewDownload');

    const bsModal = new bootstrap.Modal(modalEl);

    modalEl.addEventListener('shown.bs.modal', function () {
        document.querySelectorAll('.modal-backdrop').forEach(el => {
            el.classList.add('kyc-transparent-backdrop');
        });
    });

    modalEl.addEventListener('hidden.bs.modal', function () {
        previewImg.src = '';
        previewPdf.src = '';
    });

    document.querySelectorAll('.js-doc-preview').forEach(link => {
        link.addEventListener('click', function (e) {
            e.preventDefault();
            const url = this.getAttribute('href');
            const title = this.getAttribute('data-doc-title') || 'Document Preview';
            const ext = (this.getAttribute('data-doc-ext') || '').toLowerCase();

            previewTitle.textContent = title;
            previewDownload.setAttribute('href', url);

            if (ext === 'pdf') {
                previewImgWrap.classList.add('d-none');
                previewPdfWrap.classList.remove('d-none');
                previewPdf.src = url;
            } else {
                previewPdfWrap.classList.add('d-none');
                previewImgWrap.classList.remove('d-none');
                previewImg.src = url;
            }

            bsModal.show();
        });
    });
});
</script>
