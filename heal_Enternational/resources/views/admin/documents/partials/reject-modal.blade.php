<div class="modal fade"
     id="rejectModal"
     tabindex="-1"
     aria-labelledby="rejectModalLabel"
     aria-hidden="true">

    <div class="modal-dialog">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title" id="rejectModalLabel">
                    Reject Document
                </h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close">
                </button>

            </div>

            <div class="modal-body">

                <input type="hidden" id="reject_id">

                <div class="form-group mb-3">

                    <label class="mb-2">
                        Rejection Reason
                        <span class="text-danger">*</span>
                    </label>

                    <textarea
                        class="form-control"
                        id="reject_reason"
                        rows="4"
                        placeholder="Enter rejection reason..."></textarea>

                </div>


            </div>

            <div class="modal-footer">

                <button type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">
                    Cancel
                </button>

                <button type="button"
                        id="submitReject"
                        class="btn btn-danger">
                    Reject Document
                </button>

            </div>

        </div>

    </div>

</div>