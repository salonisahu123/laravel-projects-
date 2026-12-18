<div class="modal fade"
     id="reuploadModal"
     tabindex="-1"
     aria-labelledby="reuploadModalLabel"
     aria-hidden="true">

    <div class="modal-dialog">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title" id="reuploadModalLabel">
                    Re-upload Document
                </h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close">
                </button>

            </div>

            <div class="modal-body">

                <input type="hidden" id="reupload_id">

                <div class="form-group mb-3">

                    <label>
                        Select File
                        <span class="text-danger">*</span>
                    </label>

                    <input type="file"
                           class="form-control"
                           id="reupload_file"
                           accept=".pdf,.jpg,.jpeg,.png">

                    <small class="text-muted">
                        Allowed: PDF, JPG, JPEG, PNG (Max 25 MB)
                    </small>

                </div>

                <div class="alert alert-info mb-0">

                    Re-uploaded document

                    <strong>staff will review it again.</strong>

                </div>

            </div>

            <div class="modal-footer">

                <button type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">
                    Cancel
                </button>

                <button type="button"
                        id="submitReupload"
                        class="btn btn-primary">
                    Upload File
                </button>

            </div>

        </div>

    </div>

</div>