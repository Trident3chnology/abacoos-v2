<!-- Modal Edit Transaction -->
<div class="modal fade" id="modal-edit-transaction" tabindex="-1" role="dialog" aria-labelledby="modal-edit-transaction" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <style>
            /* Edit Modal Active Pill Styles */
            body.dark-mode #edit-label-type-debit.active-pill {
                border: 1px solid #21AC4D !important;
            }

            body.dark-mode #edit-label-type-credit.active-pill {
                border: 1px solid #dc2626 !important;
            }

            /* Edit Submit & Loading Buttons - Solid Green matching Save Transaction */
            #editSubmitBtn,
            body.dark-mode #editSubmitBtn,
            #editLoadingBtn,
            body.dark-mode #editLoadingBtn {
                background-color: #21AC4D !important;
                background: #21AC4D !important;
                color: #ffffff !important;
                border: none !important;
                box-shadow: 0 4px 14px rgba(33, 172, 77, 0.35) !important;
            }

            #editSubmitBtn:hover,
            body.dark-mode #editSubmitBtn:hover {
                background-color: #1a8a3e !important;
                background: #1a8a3e !important;
                color: #ffffff !important;
                box-shadow: 0 6px 18px rgba(33, 172, 77, 0.45) !important;
            }

            #editSubmitBtn:active,
            body.dark-mode #editSubmitBtn:active {
                transform: scale(0.98) !important;
            }

            body.dark-mode #editTransactionAmount {
                color: #f8fafc !important;
            }

            body.dark-mode #editTransactionAmount:focus {
                color: #f8fafc !important;
            }

            body.dark-mode #lbl-edit-transaction-peso-symbol {
                color: #cbd5e1 !important;
            }

            body.dark-mode #editTransactionDate::-webkit-calendar-picker-indicator {
                filter: invert(0.85);
            }

            body.dark-mode .existing-att-item {
                background: #0f172a !important;
                border: 1px solid #334155 !important;
            }

            body.dark-mode .existing-att-item .text-dark {
                color: #e2e8f0 !important;
            }

            /* Existing Attachments Remove Button - Solid Red with White Icon */
            .btn-remove-existing-att,
            body.dark-mode .btn-remove-existing-att {
                background-color: #dc2626 !important;
                background: #dc2626 !important;
                color: #ffffff !important;
                border: none !important;
                box-shadow: 0 2px 6px rgba(220, 38, 38, 0.4) !important;
                display: inline-flex !important;
                align-items: center !important;
                justify-content: center !important;
                transition: all 0.16s cubic-bezier(0.23, 1, 0.32, 1) !important;
            }

            .btn-remove-existing-att i,
            body.dark-mode .btn-remove-existing-att i {
                color: #ffffff !important;
            }

            .btn-remove-existing-att:hover,
            body.dark-mode .btn-remove-existing-att:hover {
                background-color: #b91c1c !important;
                background: #b91c1c !important;
                color: #ffffff !important;
                box-shadow: 0 4px 12px rgba(220, 38, 38, 0.5) !important;
                transform: translateY(-1px) scale(1.05) !important;
            }

            .btn-remove-existing-att:active,
            body.dark-mode .btn-remove-existing-att:active {
                transform: scale(0.95) !important;
            }
        </style>
        <!-- Ultra-Clean Neumorphic Modal Surface (No Outer Box Shadow) -->
        <div class="modal-content border-0 rounded-2xl p-4 p-md-5 shadow-none" style="box-shadow: none !important;">

            <!-- Modal Header -->
            <div class="d-flex align-items-center justify-content-between mb-4 pb-3 border-bottom border-gray-300/40">
                <div>
                    <h4 class="font-weight-black mb-1 text-contrast-title" style="font-size: 1.5rem; letter-spacing: -0.02em;">Edit Transaction</h4>
                    <p class="text-xs text-contrast-muted font-weight-bold mb-0" style="font-size: 0.85rem;">Update income or expense details</p>
                </div>
                <button type="button" class="btn-close-neu" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" style="font-size: 1.3rem; line-height: 1;">&times;</span>
                </button>
            </div>

            <!-- Transaction Edit Form -->
            <form method="post" action="process.php?action=edit_transaction" enctype="multipart/form-data" name="editTransactionForm" id="editTransactionForm">
                <input type="hidden" name="tt_id" id="edit-tt-id" value="">
                <input type="hidden" name="deleted_attachment_ids" id="edit-deleted-attachment-ids" value="">
                <input type="hidden" name="is_ajax" value="1">

                <!-- Equal Height Dual Neumorphic Pills (IN (Debit) vs OUT (Credit)) -->
                <div class="row mb-4">
                    <div class="col-6 pr-2">
                        <label class="type-pill-label active-pill text-center d-flex align-items-center justify-content-center w-100 cursor-pointer mb-0" id="edit-label-type-debit">
                            <input type="radio" name="transactionType" id="editTransactionTypeIn" value="0" checked class="d-none">
                            <span class="d-inline-flex align-items-center tracking-wider text-success">
                                <strong class="font-weight-black" style="font-weight: 900; font-size: 0.85rem; letter-spacing: 0.04em;">IN (Debit)</strong>
                            </span>
                        </label>
                    </div>
                    <div class="col-6 pl-2">
                        <label class="type-pill-label text-center d-flex align-items-center justify-content-center w-100 cursor-pointer mb-0" id="edit-label-type-credit">
                            <input type="radio" name="transactionType" id="editTransactionTypeOut" value="1" class="d-none">
                            <span class="d-inline-flex align-items-center tracking-wider text-danger">
                                <strong class="font-weight-black" style="font-weight: 900; font-size: 0.85rem; letter-spacing: 0.04em;">OUT (Credit)</strong>
                            </span>
                        </label>
                    </div>
                </div>

                <!-- Date & Category Selection -->
                <div class="row mb-3">
                    <div class="col-12 col-md-6 mb-3 mb-md-0">
                        <label class="text-xs font-weight-black text-gray-600 uppercase tracking-wider mb-2 block" for="editTransactionDate">Date</label>
                        <input class="form-control bg-primary border-0 shadow-inset font-weight-bold text-dark rounded-xl px-3 py-2 cursor-pointer" name="transactionDate" id="editTransactionDate" placeholder="Select date" type="date" value="<?= date('Y-m-d'); ?>" onclick="if (typeof this.showPicker === 'function') { this.showPicker(); }" required>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="text-xs font-weight-black text-gray-600 uppercase tracking-wider mb-2 block" for="editTransactionCategory">Category</label>
                        <select class="custom-select bg-primary border-0 shadow-inset font-weight-bold text-dark rounded-xl px-3 py-2" name="transactionCategory" id="editTransactionCategory" required>
                            <option value="" disabled selected>Choose category...</option>
                        </select>
                    </div>
                </div>

                <!-- Description Input -->
                <div class="form-group mb-3">
                    <label class="text-xs font-weight-black text-gray-600 uppercase tracking-wider mb-2 block" for="editTransactionDescription">Description / Reference</label>
                    <input type="text" class="form-control bg-primary border-0 shadow-inset font-weight-bold text-dark rounded-xl px-3 py-2" name="transactionDescription" id="editTransactionDescription" placeholder="Enter description" autocomplete="off" required>
                </div>

                <!-- Amount Input -->
                <div class="form-group mb-4">
                    <label class="text-xs font-weight-black text-gray-600 uppercase tracking-wider mb-2 block" for="editTransactionAmount">Amount</label>
                    <div class="d-flex align-items-center bg-primary border-0 shadow-inset rounded-pill px-3 py-2">
                        <div class="d-flex align-items-center flex-grow-1 position-relative">
                            <span class="font-weight-black mr-1 currency-peso text-contrast-title" id="lbl-edit-transaction-peso-symbol">₱</span>
                            <input type="text" class="form-control bg-transparent border-0 font-weight-black mb-0 p-0 outline-none shadow-none w-100 font-fira-code" name="transactionAmount" id="editTransactionAmount" placeholder="0.00" style="font-size: 1.45rem; height: auto; background-color: transparent !important; border: 0 !important; box-shadow: none !important; letter-spacing: 0.02em;" autocomplete="off" onkeyup="formatNumber(this)" required>
                        </div>
                    </div>
                </div>

                <!-- Existing Attachments Section (if any) -->
                <div class="form-group mb-3 d-none" id="edit-existing-attachments-container">
                    <label class="text-xs font-weight-black text-gray-600 uppercase tracking-wider mb-2 block">Current Attachments</label>
                    <div id="edit-existing-attachments-list" class="d-flex flex-column gap-2" style="gap: 8px;"></div>
                </div>

                <!-- Add New Attachments Dropzone Box -->
                <div class="form-group mb-4">
                    <label class="text-xs font-weight-black text-gray-600 uppercase tracking-wider mb-2 block">Add Attachments / Receipts</label>
                    <div class="custom-file-dropzone shadow-inset rounded-xl p-3 text-center position-relative" id="editDropzone">
                        <input type="file" class="custom-file-input-hidden" name="editTransactionAttachment[]" id="editTransactionAttachment" multiple style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; opacity: 0; cursor: pointer; z-index: 10;" accept="image/*,application/pdf">
                        <div class="dropzone-content py-2">
                            <i class="fas fa-cloud-upload-alt mb-2" style="font-size: 1.8rem; color: #21AC4D;"></i>
                            <div class="font-weight-bold text-gray-700 text-sm">Click or drag file to upload</div>
                            <span class="text-xs text-gray-500 uppercase tracking-wider">PNG, JPG, PDF up to 5MB (Converts to WebP)</span>
                        </div>
                        <div id="editTransactionPreview" class="position-relative w-100" style="z-index: 12;"></div>
                    </div>
                </div>

                <!-- Action Button -->
                <button type="submit" id="editSubmitBtn" class="btn btn-block btn-primary submitBtn shadow-soft border-0 py-3 font-weight-black text-white rounded-pill uppercase tracking-wider" style="background-color: #21AC4D !important; font-size: 0.95rem;">
                    <i class="fas fa-save mr-2"></i> Update Transaction
                </button>

                <button type="button" id="editLoadingBtn" class="btn btn-block btn-primary loadingBtn shadow-soft d-none py-3 font-weight-black text-white rounded-pill uppercase tracking-wider" disabled style="background-color: #21AC4D !important; font-size: 0.95rem;">
                    <span class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></span>
                    <span>Saving Changes...</span>
                </button>
            </form>

        </div>
    </div>
</div>
