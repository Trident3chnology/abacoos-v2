<div class="modal fade" id="modal-transaction" tabindex="-1" role="dialog" aria-labelledby="modal-transaction" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered" role="document">
        <style>
            /* Pure Neumorphic Modal Type Pills */
            .type-pill-label {
                height: 48px !important;
                border-radius: 50px !important;
                background: #e6e7ee !important;
                box-shadow: 4px 4px 10px #b8b9be, -4px -4px 10px #ffffff !important;
                transition: all 0.2s cubic-bezier(0.23, 1, 0.32, 1) !important;
                border: none !important;
                cursor: pointer !important;
                user-select: none !important;
            }

            .type-pill-label:hover:not(.active-pill) {
                box-shadow: 2px 2px 6px #b8b9be, -2px -2px 6px #ffffff !important;
                transform: translateY(-1px);
            }

            .type-pill-label:active {
                transform: scale(0.97) !important;
            }

            /* Active State: Pressed Down / Inset Well */
            .type-pill-label.active-pill {
                background: #e6e7ee !important;
                box-shadow: inset 2px 2px 5px #b8b9be, inset -3px -3px 7px #ffffff !important;
                border: none !important;
                transform: none !important;
            }

            .btn-close-neu {
                width: 34px !important;
                height: 34px !important;
                border-radius: 50% !important;
                background: #e6e7ee !important;
                box-shadow: 3px 3px 8px #b8b9be, -3px -3px 8px #ffffff !important;
                display: flex !important;
                align-items: center !important;
                justify-content: center !important;
                border: none !important;
                outline: none !important;
                transition: transform 0.16s cubic-bezier(0.23, 1, 0.32, 1), box-shadow 0.16s cubic-bezier(0.23, 1, 0.32, 1) !important;
                color: #64748b !important;
                cursor: pointer !important;
            }

            .btn-close-neu:hover,
            .btn-close-neu:active {
                box-shadow: inset 2px 2px 5px #b8b9be, inset -2px -2px 5px #ffffff !important;
                transform: scale(0.94) translate3d(0, 1px, 0) !important;
                color: #1e293b !important;
            }

            body.dark-mode .type-pill-label {
                background: #141416 !important;
                border: 1px solid rgba(255, 255, 255, 0.08) !important;
                box-shadow: none !important;
            }

            body.dark-mode .type-pill-label.active-pill {
                background: #18191c !important;
                box-shadow: none !important;
            }

            /* DEBIT active - green border */
            body.dark-mode #label-type-debit.active-pill {
                border: 1px solid #21AC4D !important;
            }

            /* CREDIT active - red border */
            body.dark-mode #label-type-credit.active-pill {
                border: 1px solid #dc2626 !important;
            }

            body.dark-mode .type-pill-label:hover:not(.active-pill) {
                background: #1e2024 !important;
                box-shadow: none !important;
            }

            body.dark-mode .btn-close-neu {
                background: #141416 !important;
                border: 1px solid rgba(255, 255, 255, 0.08) !important;
                color: #94a3b8 !important;
                box-shadow: none !important;
            }

            body.dark-mode .btn-close-neu:hover {
                background: #202226 !important;
                color: #f8fafc !important;
            }

            body.dark-mode .custom-file-dropzone {
                background-color: #141416 !important;
                border-color: rgba(255, 255, 255, 0.1) !important;
                box-shadow: none !important;
            }

            body.dark-mode .custom-file-dropzone:hover:not(.has-preview) {
                background-color: #1c1d21 !important;
                border-color: #21AC4D !important;
                box-shadow: none !important;
            }

            body.dark-mode .dropzone-content .text-gray-700 {
                color: #e2e8f0 !important;
            }

            body.dark-mode .dropzone-content .text-gray-500 {
                color: #94a3b8 !important;
            }

            .image-viewer,
            #imageViewer {
                position: fixed !important;
                z-index: 105000 !important;
            }

            /* Dropzone Full-Cover Preview Styling */
            .custom-file-dropzone {
                background-color: #e6e7ee;
                border: 2px dashed #a3b1c6;
                border-radius: 1rem;
                cursor: pointer;
                position: relative;
                overflow: hidden;
                min-height: 130px;
                transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
            }

            .custom-file-dropzone:hover:not(.has-preview) {
                background-color: #dbe0ea !important;
                border-color: #21AC4D !important;
            }

            .custom-file-dropzone.has-preview {
                padding: 0 !important;
                border: 2px solid rgba(255, 255, 255, 0.75) !important;
                box-shadow: inset 2px 2px 4px #b8b9be, inset -2px -2px 4px #ffffff, 0 4px 14px rgba(0, 0, 0, 0.08) !important;
                cursor: default;
                background-color: #0f172a !important;
            }

            .dropzone-cover-wrapper {
                position: relative;
                width: 100%;
                height: 200px;
                border-radius: calc(1rem - 2px);
                overflow: hidden;
                background-color: #0f172a;
            }

            .dropzone-cover-img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                display: block;
                cursor: pointer;
                transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            }

            .dropzone-cover-wrapper:hover .dropzone-cover-img {
                transform: scale(1.02);
            }

            .dropzone-bottom-bar {
                position: absolute;
                bottom: 0;
                left: 0;
                right: 0;
                background-color: rgba(15, 23, 42, 0.9);
                padding: 8px 14px;
                display: flex;
                align-items: center;
                justify-content: space-between;
                z-index: 20;
            }

            /* Solid, Non-Gradient Dropzone Action Buttons */
            .btn-dropzone-action {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                padding: 6px 14px;
                border-radius: 50px;
                font-size: 0.75rem;
                font-weight: 700;
                letter-spacing: 0.02em;
                cursor: pointer;
                outline: none !important;
                border: 1px solid #cbd5e1;
                background-color: #ffffff !important;
                color: #1e293b;
                box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
                transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease, transform 0.1s ease;
                user-select: none;
                z-index: 25;
            }

            .btn-dropzone-preview {
                background-color: #ffffff !important;
                color: #1e293b !important;
                border-color: #cbd5e1 !important;
            }

            .btn-dropzone-preview:hover {
                background-color: #21AC4D !important;
                color: #ffffff !important;
                border-color: #21AC4D !important;
                transform: translateY(-1px);
                box-shadow: 0 4px 10px rgba(33, 172, 77, 0.3);
            }

            .btn-dropzone-remove {
                background-color: #ffffff !important;
                color: #dc2626 !important;
                border-color: #fca5a5 !important;
            }

            .btn-dropzone-remove:hover {
                background-color: #dc2626 !important;
                color: #ffffff !important;
                border-color: #dc2626 !important;
                transform: translateY(-1px);
                box-shadow: 0 4px 10px rgba(220, 38, 38, 0.3);
            }

            .btn-dropzone-action:active {
                transform: translateY(1px) scale(0.96);
            }

            /* Transaction Amount Input Typography (matching Transfer Amount) */
            .currency-peso {
                font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif !important;
                font-size: 0.92rem !important;
                font-weight: 800 !important;
                vertical-align: super !important;
                line-height: 1 !important;
                margin-right: 4px !important;
                display: inline-block !important;
                transform: translateY(-0.25em) !important;
                opacity: 0.95 !important;
                transition: color 180ms ease;
            }

            #transactionAmount,
            #quickTransferAmount {
                color: #000000 !important;
                font-weight: 800 !important;
                box-shadow: none !important;
                background: transparent !important;
            }

            #transactionAmount::placeholder,
            #quickTransferAmount::placeholder {
                color: #94a3b8 !important;
                font-weight: 800 !important;
                opacity: 1 !important;
            }

            #transactionAmount:focus,
            #quickTransferAmount:focus {
                color: #000000 !important;
                box-shadow: none !important;
            }

            body.dark-mode #transactionAmount,
            body.dark-mode #quickTransferAmount {
                color: #f8fafc !important;
            }

            body.dark-mode #transactionAmount:focus,
            body.dark-mode #quickTransferAmount:focus {
                color: #f8fafc !important;
            }

            body.dark-mode #lbl-transaction-peso-symbol,
            body.dark-mode #lbl-transfer-peso-symbol {
                color: #cbd5e1 !important;
            }

            /* Datepicker cursor & indicator */
            #transactionDate {
                cursor: pointer;
            }
            #transactionDate::-webkit-calendar-picker-indicator {
                cursor: pointer;
                opacity: 0.85;
            }
            body.dark-mode #transactionDate::-webkit-calendar-picker-indicator {
                filter: invert(0.85);
            }

            /* Fast Switch Tab (Centered Segmented Control) */
            .tx-modal-header {
                position: relative;
                display: flex;
                align-items: center;
                justify-content: center;
                min-height: 44px;
            }
            .tx-modal-header .btn-close-neu {
                position: absolute;
                right: 0;
                top: 50%;
                transform: translateY(-50%);
            }
            .tx-modal-header .btn-close-neu:hover,
            .tx-modal-header .btn-close-neu:active {
                transform: translateY(-50%) scale(0.94) !important;
            }
            .tx-mode-switch {
                display: inline-grid;
                grid-template-columns: repeat(2, minmax(114px, 1fr));
                align-items: center;
                padding: 4px;
                border-radius: 999px;
                background: #e6e7ee;
                box-shadow: inset 2px 2px 5px #b8b9be, inset -2px -2px 5px #ffffff;
                gap: 4px;
            }
            .tx-mode-switch.single-mode {
                grid-template-columns: 1fr;
            }
            .tx-mode-tab {
                border: none;
                background: transparent;
                color: #64748b;
                font-size: 0.84rem;
                font-weight: 800;
                padding: 8px 16px;
                border-radius: 999px;
                cursor: pointer;
                transition: all 0.18s ease;
                outline: none !important;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 7px;
                white-space: nowrap;
            }
            .tx-mode-tab:hover:not(.active) {
                color: #0f172a;
            }
            .tx-mode-tab.active {
                background: #21AC4D;
                color: #ffffff !important;
                box-shadow: 0 3px 8px rgba(33, 172, 77, 0.3);
            }
            body.dark-mode .tx-mode-switch {
                background: #141416 !important;
                border: 1px solid rgba(255, 255, 255, 0.08) !important;
                box-shadow: none !important;
            }
            body.dark-mode .tx-mode-tab {
                color: #94a3b8;
            }
            body.dark-mode .tx-mode-tab:hover:not(.active) {
                color: #f8fafc;
            }
            body.dark-mode .tx-mode-tab.active {
                background: #21AC4D !important;
                color: #ffffff !important;
                box-shadow: none !important;
            }

            /* Transfer Swap Button & Balance Pill */
            .transfer-route-card {
                background: #e6e7ee;
                border-radius: 1rem;
                padding: 14px 16px;
                box-shadow: inset 2px 2px 5px #b8b9be, inset -2px -2px 5px #ffffff;
                border: 1px solid rgba(255, 255, 255, 0.55);
            }
            body.dark-mode .transfer-route-card {
                background: #141416 !important;
                border: 1px solid rgba(255, 255, 255, 0.08) !important;
                box-shadow: none !important;
            }
            /* Divider-Integrated Swap Button */
            .transfer-swap-divider {
                display: flex;
                align-items: center;
                gap: 10px;
                margin: 10px 0;
            }
            .transfer-swap-line {
                flex: 1;
                height: 1px;
                background: rgba(163, 177, 198, 0.38);
            }
            body.dark-mode .transfer-swap-line {
                background: rgba(255, 255, 255, 0.08);
            }
            .btn-swap-accounts {
                height: 28px;
                padding: 0 12px;
                border-radius: 999px;
                background: #e6e7ee;
                box-shadow: 2px 2px 5px #b8b9be, -2px -2px 5px #ffffff;
                border: 1px solid rgba(255, 255, 255, 0.65);
                color: #15803d;
                font-size: 0.72rem;
                font-weight: 700;
                letter-spacing: 0.02em;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 5px;
                cursor: pointer;
                transition: transform 0.16s ease, color 0.16s ease, border-color 0.16s ease;
                outline: none !important;
            }
            .btn-swap-accounts:hover {
                transform: translateY(-1px);
                border-color: #21AC4D;
            }
            .btn-swap-accounts:active {
                transform: scale(0.96);
            }
            body.dark-mode .btn-swap-accounts {
                background: #18191c !important;
                border: 1px solid rgba(255, 255, 255, 0.1) !important;
                box-shadow: none !important;
                color: #4ade80 !important;
            }
            body.dark-mode .btn-swap-accounts:hover {
                border-color: #21AC4D !important;
            }
            body.dark-mode #quickTransferAmount {
                color: #f8fafc !important;
            }
            body.dark-mode #quickTransferDate::-webkit-calendar-picker-indicator {
                filter: invert(0.85);
            }

            .tx-transfer-svg-icon {
                display: inline-block;
                width: 1em;
                height: 1em;
                flex-shrink: 0;
                vertical-align: middle;
            }
            @media (max-width: 575.98px) {
                #modal-transaction .modal-content {
                    padding: 1.25rem !important;
                }
                .tx-modal-header {
                    justify-content: space-between;
                    gap: 10px;
                }
                .tx-modal-header .btn-close-neu {
                    position: static;
                    transform: none;
                    flex-shrink: 0;
                }
                .tx-modal-header .btn-close-neu:hover,
                .tx-modal-header .btn-close-neu:active {
                    transform: scale(0.94) !important;
                }
                .tx-mode-switch {
                    flex: 1;
                    min-width: 0;
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                }
                .tx-mode-switch.single-mode {
                    grid-template-columns: 1fr;
                    flex: 0 1 auto;
                }
                .tx-mode-tab {
                    padding: 7px 10px;
                    font-size: 0.78rem;
                    gap: 5px;
                }
                .transfer-route-card {
                    padding: 12px;
                }
                #quickTransferFrom,
                #quickTransferTo {
                    font-size: 0.84rem;
                    text-overflow: ellipsis;
                }
            }

            /* Quick Transfer Confirm & Processing Modal (Matches main transfer page) */
            #modal-quick-transfer-process {
                font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
            }
            #modal-quick-transfer-process .modal-content {
                background-color: #e6e7ee;
                border: 1px solid rgba(255, 255, 255, 0.8);
                box-shadow: none !important;
                border-radius: 1.25rem !important;
            }
            body.dark-mode #modal-quick-transfer-process .modal-content {
                background-color: #18191c !important;
                background: #18191c !important;
                border: 1px solid rgba(255, 255, 255, 0.08) !important;
                box-shadow: none !important;
                color: #f8fafc !important;
            }
            #modal-quick-transfer-process .qt-receipt-box {
                background: #e6e7ee;
                border: 1px solid rgba(255, 255, 255, 0.6);
            }
            body.dark-mode #modal-quick-transfer-process .qt-receipt-box,
            body.dark-mode #modal-quick-transfer-process .shadow-inset {
                background: #141416 !important;
                background-color: #141416 !important;
                border: 1px solid rgba(255, 255, 255, 0.08) !important;
                box-shadow: none !important;
            }
            #quick-transfer-content-wrapper {
                transition: opacity 220ms ease-in-out, transform 220ms ease-in-out !important;
            }
            #modal-quick-transfer-process .modal-content-fade-out {
                opacity: 0 !important;
                transform: scale(0.96) !important;
            }
            #modal-quick-transfer-process .modal-content-fade-in {
                opacity: 1 !important;
                transform: scale(1) !important;
            }
            #quick-transfer-lottie-container {
                width: 160px !important;
                height: 160px !important;
                min-height: 160px !important;
                margin: 0 auto !important;
            }
            #modal-quick-transfer-process .qt-modal-title {
                font-family: 'Outfit', sans-serif !important;
                font-weight: 800 !important;
                font-size: 1.45rem !important;
                color: #0f172a !important;
                letter-spacing: -0.02em !important;
            }
            #modal-quick-transfer-process .qt-modal-subtitle {
                font-family: 'Plus Jakarta Sans', sans-serif !important;
                font-weight: 600 !important;
                font-size: 0.88rem !important;
                color: #475569 !important;
            }
            body.dark-mode #modal-quick-transfer-process h4,
            body.dark-mode #modal-quick-transfer-process .qt-modal-title {
                color: #f8fafc !important;
            }
            body.dark-mode #modal-quick-transfer-process p,
            body.dark-mode #modal-quick-transfer-process .qt-modal-subtitle {
                color: #94a3b8 !important;
            }
            #modal-quick-transfer-process .qt-receipt-header-label {
                font-family: 'Plus Jakarta Sans', sans-serif !important;
                font-weight: 800 !important;
                font-size: 0.72rem !important;
                color: #334155 !important;
                letter-spacing: 0.05em !important;
            }
            #modal-quick-transfer-process .qt-receipt-row-label {
                font-family: 'Plus Jakarta Sans', sans-serif !important;
                font-weight: 700 !important;
                font-size: 0.78rem !important;
                color: #475569 !important;
            }
            #modal-quick-transfer-process .qt-receipt-row-value {
                font-family: 'Plus Jakarta Sans', sans-serif !important;
                font-weight: 800 !important;
                font-size: 0.82rem !important;
                color: #0f172a !important;
            }
            body.dark-mode #modal-quick-transfer-process .qt-receipt-header-label,
            body.dark-mode #modal-quick-transfer-process .qt-receipt-row-label {
                color: #94a3b8 !important;
            }
            body.dark-mode #modal-quick-transfer-process .qt-receipt-row-value {
                color: #f8fafc !important;
            }
            body.dark-mode #modal-quick-transfer-process .border-bottom {
                border-color: rgba(255, 255, 255, 0.08) !important;
            }
            #btn-quick-cancel-transfer,
            #btn-quick-proceed-transfer,
            #btn-quick-transfer-done {
                font-family: 'Outfit', sans-serif !important;
                font-weight: 800 !important;
                letter-spacing: 0.03em !important;
                transition: transform 220ms cubic-bezier(0.16, 1, 0.3, 1), box-shadow 220ms cubic-bezier(0.16, 1, 0.3, 1), filter 200ms ease !important;
            }
            #btn-quick-proceed-transfer:hover,
            #btn-quick-transfer-done:hover {
                transform: translateY(-2px) !important;
                filter: brightness(1.08) !important;
                box-shadow: 0 10px 24px -4px rgba(33, 172, 77, 0.45) !important;
            }
            #btn-quick-proceed-transfer:active,
            #btn-quick-transfer-done:active {
                transform: translateY(1px) scale(0.97) !important;
            }
            body.dark-mode #modal-quick-transfer-process #btn-quick-proceed-transfer,
            body.dark-mode #modal-quick-transfer-process #btn-quick-transfer-done {
                box-shadow: none !important;
            }
        </style>
        <!-- Ultra-Clean Neumorphic Modal Surface (No Outer Box Shadow) -->
        <div class="modal-content border-0 rounded-2xl p-4 p-md-5 shadow-none" style="box-shadow: none !important;">
            
            <!-- Modal Header with Centered Fast Switch Tab -->
            <?php
            $canQuickTransfer = function_exists('canUser') && canUser('transfer_add');
            $transferSvgPath = 'M20,14 C20.5523,14 21,14.4477 21,15 C21,15.51285 20.613973,15.9355092 20.1166239,15.9932725 L20,16 L6.41421,16 L8.70711,18.2929 C9.09763,18.6834 9.09763,19.3166 8.70711,19.7071 C8.34662077,20.0675615 7.77939355,20.0952893 7.38709848,19.7902834 L7.29289,19.7071 L3.4636,15.8778 C2.7983584,15.212616 3.2240608,14.0940048 4.12621381,14.0055802 L4.24142,14 L20,14 Z M15.2929,4.29289 C15.6533615,3.93241 16.2206207,3.90468077 16.6128973,4.20970231 L16.7071,4.29289 L20.5364,8.12218 C21.20168,8.7874312 20.7759699,9.90599901 19.8738074,9.99442003 L19.7586,10 L4,10 C3.44772,10 3,9.55228 3,9 C3,8.48716857 3.38604429,8.06449347 3.88337975,8.0067278 L4,8 L17.5858,8 L15.2929,5.70711 C14.9024,5.31658 14.9024,4.68342 15.2929,4.29289 Z';
            ?>
            <div class="tx-modal-header mb-4 pb-3 border-bottom border-gray-300/40">
                <div class="tx-mode-switch<?= $canQuickTransfer ? '' : ' single-mode'; ?>" role="tablist" aria-label="Entry Mode">
                    <button type="button" class="tx-mode-tab active" data-mode="transaction" role="tab" aria-selected="true">
                        <i class="fas fa-receipt"></i>
                        <span>Transaction</span>
                    </button>
                    <?php if ($canQuickTransfer): ?>
                    <button type="button" class="tx-mode-tab" data-mode="transfer" role="tab" aria-selected="false">
                        <svg class="tx-transfer-svg-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="<?= $transferSvgPath; ?>" fill="currentColor"/></svg>
                        <span>Transfer</span>
                    </button>
                    <?php endif; ?>
                </div>
                <button type="button" class="btn-close-neu" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" style="font-size: 1.3rem; line-height: 1;">&times;</span>
                </button>
            </div>

            <div id="tx-tab-pane">
            <!-- Transaction Form -->
            <form class="form-submit-loader" method="post" action="process.php?action=add_transaction" enctype="multipart/form-data" name="form" id="form">

                <!-- Equal Height Dual Neumorphic Pills (IN (Debit) vs OUT (Credit)) -->
                <div class="row mb-4">
                    <div class="col-6 pr-2">
                        <label class="type-pill-label active-pill text-center d-flex align-items-center justify-content-center w-100 cursor-pointer mb-0" id="label-type-debit">
                            <input type="radio" name="transactionType" id="transactionTypeIn" value="0" checked class="d-none">
                            <span class="d-inline-flex align-items-center tracking-wider text-success">
                                <strong class="font-weight-black" style="font-weight: 900; font-size: 0.85rem; letter-spacing: 0.04em;">IN (Debit)</strong>
                            </span>
                        </label>
                    </div>
                    <div class="col-6 pl-2">
                        <label class="type-pill-label text-center d-flex align-items-center justify-content-center w-100 cursor-pointer mb-0" id="label-type-credit">
                            <input type="radio" name="transactionType" id="transactionTypeOut" value="1" class="d-none">
                            <span class="d-inline-flex align-items-center tracking-wider text-danger">
                                <strong class="font-weight-black" style="font-weight: 900; font-size: 0.85rem; letter-spacing: 0.04em;">OUT (Credit)</strong>
                            </span>
                        </label>
                    </div>
                </div>

                <!-- Date & Category Selection -->
                <div class="row mb-3">
                    <div class="col-12 col-md-6 mb-3 mb-md-0">
                        <label class="text-xs font-weight-black text-gray-600 uppercase tracking-wider mb-2 block" for="transactionDate">Date</label>
                        <input class="form-control bg-primary border-0 shadow-inset font-weight-bold text-dark rounded-xl px-3 py-2 cursor-pointer" name="transactionDate" id="transactionDate" placeholder="Select date" type="date" value="<?= date('Y-m-d'); ?>" onclick="if (typeof this.showPicker === 'function') { this.showPicker(); }" required>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="text-xs font-weight-black text-gray-600 uppercase tracking-wider mb-2 block" for="transactionCategory">Category</label>
                        <select class="custom-select bg-primary border-0 shadow-inset font-weight-bold text-dark rounded-xl px-3 py-2" name="transactionCategory" id="transactionCategory" required>
                            <option value="" disabled selected>Choose category...</option>
                        </select>
                    </div>
                </div>

                <!-- Description Input -->
                <div class="form-group mb-3">
                    <label class="text-xs font-weight-black text-gray-600 uppercase tracking-wider mb-2 block" for="transactionDescription">Description / Reference</label>
                    <input type="text" class="form-control bg-primary border-0 shadow-inset font-weight-bold text-dark rounded-xl px-3 py-2" name="transactionDescription" id="transactionDescription" placeholder="Enter description" autocomplete="off" required>
                </div>

                <!-- Amount Input -->
                <div class="form-group mb-4">
                    <label class="text-xs font-weight-black text-gray-600 uppercase tracking-wider mb-2 block" for="transactionAmount">Amount</label>
                    <div class="d-flex align-items-center bg-primary border-0 shadow-inset rounded-pill px-3 py-2">
                        <div class="d-flex align-items-center flex-grow-1 position-relative">
                            <span class="font-weight-black mr-1 currency-peso text-contrast-title" id="lbl-transaction-peso-symbol">₱</span>
                            <input type="text" class="form-control bg-transparent border-0 font-weight-black mb-0 p-0 outline-none shadow-none w-100 font-fira-code" name="transactionAmount" id="transactionAmount" placeholder="0.00" style="font-size: 1.45rem; height: auto; background-color: transparent !important; border: 0 !important; box-shadow: none !important; letter-spacing: 0.02em;" autocomplete="off" onkeyup="formatNumber(this)" required>
                        </div>
                    </div>
                </div>

                <!-- Attachments Dropzone Box -->
                <div class="form-group mb-4">
                    <label class="text-xs font-weight-black text-gray-600 uppercase tracking-wider mb-2 block">Attachments / Receipts</label>
                    <div class="custom-file-dropzone shadow-inset rounded-xl p-3 text-center position-relative">
                        <input type="file" class="custom-file-input-hidden" name="transactionAttachment[]" id="transactionAttachment" multiple style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; opacity: 0; cursor: pointer; z-index: 10;" accept="image/*,application/pdf">
                        <div class="dropzone-content py-2">
                            <i class="fas fa-cloud-upload-alt mb-2" style="font-size: 1.8rem; color: #21AC4D;"></i>
                            <div class="font-weight-bold text-gray-700 text-sm">Click or drag file to upload</div>
                            <span class="text-xs text-gray-500 uppercase tracking-wider">PNG, JPG, PDF up to 5MB (Converts to WebP)</span>
                        </div>
                        <div id="transactionPreview" class="position-relative w-100" style="z-index: 12;"></div>
                    </div>
                </div>

                <!-- Hidden Parameters -->
                <input type="hidden" name="ttType" value="0" readonly>
                <input type="hidden" name="aId" id="transaction-a-id" readonly>
                <input type="hidden" name="saId" id="transaction-sa-id" readonly>

                <!-- Action Button -->
                <button type="submit" id="submitBtn" class="btn btn-block btn-primary submitBtn shadow-soft border-0 py-3 font-weight-black text-white rounded-pill uppercase tracking-wider" style="background-color: #21AC4D; font-size: 0.95rem;">
                    <i class="fas fa-save mr-2"></i> Save Transaction
                </button>

                <button type="button" id="loadingBtn" class="btn btn-block btn-primary loadingBtn shadow-soft d-none py-3 font-weight-black text-white rounded-pill uppercase tracking-wider" disabled style="background-color: #21AC4D; font-size: 0.95rem;">
                    <span class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></span>
                    <span>Processing...</span>
                </button>
            </form>
            </div><!-- /#tx-tab-pane -->

            <?php if ($canQuickTransfer): ?>
            <div id="transfer-tab-pane" class="d-none">
                <form id="quick-transfer-form" autocomplete="off">
                    <div id="quickTransferError" class="alert alert-danger d-none rounded-xl py-2 px-3 mb-3 text-xs font-weight-bold" role="alert"></div>

                    <!-- From -> To Account Route -->
                    <div class="transfer-route-card mb-3">
                        <div class="form-group mb-2">
                            <div class="d-flex align-items-center justify-content-between mb-1">
                                <label class="text-xs font-weight-black text-gray-600 uppercase tracking-wider mb-0" for="quickTransferFrom">From Account</label>
                                <span id="quickTransferFromBal" class="text-xs font-weight-bold text-success"></span>
                            </div>
                            <select class="custom-select bg-primary border-0 shadow-inset font-weight-bold text-dark rounded-xl px-3 py-2" id="quickTransferFrom" name="fromAccount" required>
                                <option value="" disabled selected>Loading accounts...</option>
                            </select>
                        </div>

                        <div class="transfer-swap-divider">
                            <span class="transfer-swap-line"></span>
                            <button type="button" id="quickTransferSwapBtn" class="btn-swap-accounts" title="Swap accounts" aria-label="Swap From and To accounts">
                                <svg class="tx-transfer-svg-icon" style="transform: rotate(90deg);" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="<?= $transferSvgPath; ?>" fill="currentColor"/></svg>
                                <span>Swap</span>
                            </button>
                            <span class="transfer-swap-line"></span>
                        </div>

                        <div class="form-group mb-0">
                            <label class="text-xs font-weight-black text-gray-600 uppercase tracking-wider mb-1 block" for="quickTransferTo">To Account</label>
                            <select class="custom-select bg-primary border-0 shadow-inset font-weight-bold text-dark rounded-xl px-3 py-2" id="quickTransferTo" name="toAccount" required>
                                <option value="" disabled selected>Select destination account...</option>
                            </select>
                        </div>
                    </div>

                    <!-- Date & Category Selection (Mirrors Transaction Tab) -->
                    <div class="row mb-3">
                        <div class="col-12 col-md-6 mb-3 mb-md-0">
                            <label class="text-xs font-weight-black text-gray-600 uppercase tracking-wider mb-2 block" for="quickTransferDate">Date</label>
                            <input class="form-control bg-primary border-0 shadow-inset font-weight-bold text-dark rounded-xl px-3 py-2 cursor-pointer" name="transferDate" id="quickTransferDate" type="date" value="<?= date('Y-m-d'); ?>" onclick="if (typeof this.showPicker === 'function') { this.showPicker(); }" required>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="text-xs font-weight-black text-gray-600 uppercase tracking-wider mb-2 block" for="quickTransferCategory">Category</label>
                            <select class="custom-select bg-primary border-0 shadow-inset font-weight-bold text-dark rounded-xl px-3 py-2" name="transferCategory" id="quickTransferCategory">
                                <option value="0" selected>Default Category</option>
                            </select>
                        </div>
                    </div>

                    <!-- Amount Input (Mirrors Transaction Tab) -->
                    <div class="form-group mb-4">
                        <label class="text-xs font-weight-black text-gray-600 uppercase tracking-wider mb-2 block" for="quickTransferAmount">Amount</label>
                        <div class="d-flex align-items-center bg-primary border-0 shadow-inset rounded-pill px-3 py-2">
                            <div class="d-flex align-items-center flex-grow-1 position-relative">
                                <span class="font-weight-black mr-1 currency-peso text-contrast-title" id="lbl-transfer-peso-symbol">₱</span>
                                <input type="text" class="form-control bg-transparent border-0 font-weight-black mb-0 p-0 outline-none shadow-none w-100 font-fira-code" name="transferAmount" id="quickTransferAmount" placeholder="0.00" style="font-size: 1.45rem; height: auto; background-color: transparent !important; border: 0 !important; box-shadow: none !important; letter-spacing: 0.02em;" autocomplete="off" onkeyup="formatNumber(this)" required>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <button type="submit" id="quickTransferSubmitBtn" class="btn btn-block btn-primary shadow-soft border-0 py-3 font-weight-black text-white rounded-pill uppercase tracking-wider d-inline-flex align-items-center justify-content-center" style="background-color: #21AC4D; font-size: 0.95rem; gap: 8px;">
                        <svg class="tx-transfer-svg-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="<?= $transferSvgPath; ?>" fill="currentColor"/></svg>
                        <span>Transfer Funds</span>
                    </button>
                    <button type="button" id="quickTransferLoadingBtn" class="btn btn-block btn-primary shadow-soft d-none py-3 font-weight-black text-white rounded-pill uppercase tracking-wider" disabled style="background-color: #21AC4D; font-size: 0.95rem;">
                        <span class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></span>
                        <span>Transferring...</span>
                    </button>
                </form>
            </div>
            <?php endif; ?>

        </div>
    </div>
</div>

<?php if ($canQuickTransfer): ?>
<!-- Quick Transfer Confirmation & Lottie Animation Modal (Matches main transfer page) -->
<div class="modal fade" id="modal-quick-transfer-process" tabindex="-1" role="dialog" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-md" role="document" style="max-width: 440px;">
        <div class="modal-content border-0 rounded-2xl p-4 p-md-5 text-center position-relative overflow-hidden">
            <div id="quick-transfer-content-wrapper"></div>
        </div>
    </div>
</div>
<?php endif; ?>

<div id="imageViewer" class="image-viewer" tabindex="-1" role="dialog" aria-modal="true">
    <div class="image-viewer-dialog">
        <div class="image-viewer-header">
            <div class="d-flex align-items-center">
                <div class="image-viewer-icon-badge">
                    <i class="fas fa-receipt"></i>
                </div>
                <div class="ml-2 text-left">
                    <div class="image-viewer-title">Receipt Preview</div>
                    <small class="text-muted" style="font-size: 0.75rem;">Attached transaction document</small>
                </div>
            </div>
            <div class="d-flex align-items-center">
                <a id="viewerDownload" href="#" target="_blank" rel="noopener noreferrer" class="image-viewer-action-btn" title="Open full size in new tab">
                    <i class="fas fa-external-link-alt"></i>
                </a>
                <button type="button" id="closeViewer" class="image-viewer-close-btn ml-2" title="Close preview (Esc)" aria-label="Close">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
        <div class="image-viewer-body">
            <div class="image-viewer-frame">
                <img id="viewerImg" alt="Receipt Preview">
            </div>
        </div>
        <div class="image-viewer-footer">
            <span class="text-xs text-muted d-flex align-items-center">
                <i class="fas fa-info-circle mr-1 text-primary"></i> Click outside or press <kbd class="viewer-kbd ml-1 mr-1">ESC</kbd> to close
            </span>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const modalTx = document.getElementById('modal-transaction');
    if (!modalTx) return;
    const typePills = modalTx.querySelectorAll('.type-pill-label');
    const radioInputs = modalTx.querySelectorAll('input[name="transactionType"]');
    
    function setType(val) {
        typePills.forEach(label => {
            const input = label.querySelector('input[name="transactionType"]');
            if (input && input.value === String(val)) {
                input.checked = true;
                label.classList.add('active-pill');
            } else {
                label.classList.remove('active-pill');
            }
        });
    }

    typePills.forEach(pill => {
        pill.addEventListener('click', function(e) {
            e.preventDefault();
            const input = this.querySelector('input[name="transactionType"]');
            if (input) {
                setType(input.value);
            }
        });
    });

    radioInputs.forEach(radio => {
        radio.addEventListener('change', function() {
            setType(this.value);
        });
    });

    // Fast Switch Tab (Transaction / Transfer)
    const modeTabs = modalTx.querySelectorAll('.tx-mode-tab');
    const txPane = document.getElementById('tx-tab-pane');
    const transferPane = document.getElementById('transfer-tab-pane');
    const fromSelect = document.getElementById('quickTransferFrom');
    const toSelect = document.getElementById('quickTransferTo');
    const fromBalEl = document.getElementById('quickTransferFromBal');
    const swapBtn = document.getElementById('quickTransferSwapBtn');
    const transferCatSelect = document.getElementById('quickTransferCategory');
    const transferForm = document.getElementById('quick-transfer-form');
    const transferErr = document.getElementById('quickTransferError');
    let cachedTransferAccounts = null;
    let cachedTransferCategories = null;

    function switchModalMode(mode) {
        modeTabs.forEach(tab => {
            const isActive = tab.getAttribute('data-mode') === mode;
            tab.classList.toggle('active', isActive);
            tab.setAttribute('aria-selected', isActive ? 'true' : 'false');
        });
        if (mode === 'transfer' && transferPane) {
            txPane.classList.add('d-none');
            transferPane.classList.remove('d-none');
            loadQuickTransferAccounts();
            loadQuickTransferCategories();
        } else {
            if (transferPane) transferPane.classList.add('d-none');
            txPane.classList.remove('d-none');
        }
    }

    modeTabs.forEach(tab => {
        tab.addEventListener('click', function() {
            switchModalMode(this.getAttribute('data-mode'));
        });
    });

    function formatPesoBalance(val) {
        const num = parseFloat(val || 0);
        return '₱' + num.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function populateTransferSelects(accounts) {
        if (!fromSelect || !toSelect) return;
        const currentSaId = String((document.getElementById('transaction-sa-id') || {}).value || '');
        const prevFrom = fromSelect.value || currentSaId;

        fromSelect.innerHTML = '<option value="" disabled selected>Select source account...</option>';
        toSelect.innerHTML = '<option value="" disabled selected>Select destination account...</option>';

        accounts.forEach(acc => {
            const label = `${acc.account_name} (${acc.sub_account_name || 'Main'}) — ${formatPesoBalance(acc.balance)}`;
            if (acc.can_transfer_from !== false) {
                const optFrom = document.createElement('option');
                optFrom.value = acc.sa_id;
                optFrom.dataset.balance = acc.balance ?? 0;
                optFrom.textContent = label;
                if (prevFrom && String(acc.sa_id) === String(prevFrom)) {
                    optFrom.selected = true;
                }
                fromSelect.appendChild(optFrom);
            }

            const optTo = document.createElement('option');
            optTo.value = acc.sa_id;
            optTo.textContent = label;
            toSelect.appendChild(optTo);
        });

        syncTransferToOptions();
    }

    function updateFromBalanceLabel() {
        if (!fromBalEl || !fromSelect) return;
        const opt = fromSelect.options[fromSelect.selectedIndex];
        const bal = opt && opt.dataset && typeof opt.dataset.balance !== 'undefined' ? opt.dataset.balance : '';
        fromBalEl.textContent = bal !== '' ? `Available: ${formatPesoBalance(bal)}` : '';
    }

    function syncTransferToOptions() {
        if (!fromSelect || !toSelect) return;
        const selectedFrom = fromSelect.value;
        Array.from(toSelect.options).forEach(opt => {
            if (!opt.value) return;
            const same = selectedFrom && opt.value === selectedFrom;
            opt.disabled = same;
            if (same && toSelect.value === opt.value) {
                toSelect.value = '';
            }
        });
        updateFromBalanceLabel();
    }

    if (fromSelect) {
        fromSelect.addEventListener('change', syncTransferToOptions);
    }

    if (swapBtn && fromSelect && toSelect) {
        swapBtn.addEventListener('click', function() {
            const oldFrom = fromSelect.value;
            const oldTo = toSelect.value;
            if (!oldFrom && !oldTo) return;
            const canSetFrom = oldTo && Array.from(fromSelect.options).some(o => o.value === oldTo && !o.disabled);
            if (oldTo && !canSetFrom) return;
            if (oldTo) fromSelect.value = oldTo;
            syncTransferToOptions();
            if (oldFrom && Array.from(toSelect.options).some(o => o.value === oldFrom && !o.disabled)) {
                toSelect.value = oldFrom;
            }
        });
    }

    function loadQuickTransferCategories() {
        if (!transferCatSelect || cachedTransferCategories) return;
        const root = (typeof window.WEB_ROOT !== 'undefined' && window.WEB_ROOT) ? window.WEB_ROOT : '../';
        const cleanRoot = root.endsWith('/') ? root : (root + '/');
        fetch(`${cleanRoot}transfer/process.php?action=fetch_categories`)
            .then(r => r.json())
            .then(res => {
                if (res && res.status && Array.isArray(res.data)) {
                    cachedTransferCategories = res.data;
                    transferCatSelect.innerHTML = '<option value="0" selected>Default Category</option>';
                    res.data.forEach(cat => {
                        const opt = document.createElement('option');
                        opt.value = cat.c_id;
                        opt.textContent = cat.category_name || 'Category';
                        transferCatSelect.appendChild(opt);
                    });
                }
            })
            .catch(() => {});
    }

    function loadQuickTransferAccounts(force = false) {
        if (!fromSelect || !toSelect) return;
        if (cachedTransferAccounts && !force) {
            populateTransferSelects(cachedTransferAccounts);
            return;
        }
        const root = (typeof window.WEB_ROOT !== 'undefined' && window.WEB_ROOT) ? window.WEB_ROOT : '../';
        const cleanRoot = root.endsWith('/') ? root : (root + '/');
        fetch(`${cleanRoot}transfer/process.php?action=fetch_accounts_data`)
            .then(r => r.json())
            .then(res => {
                if (res && res.status && Array.isArray(res.data)) {
                    cachedTransferAccounts = res.data;
                    populateTransferSelects(res.data);
                }
            })
            .catch(() => {});
    }

    let skipResetOnReopen = false;

    if (typeof window.jQuery !== 'undefined') {
        window.jQuery(modalTx).on('show.bs.modal', function() {
            if (skipResetOnReopen) {
                skipResetOnReopen = false;
                return;
            }
            switchModalMode('transaction');
            cachedTransferAccounts = null;
            if (transferErr) transferErr.classList.add('d-none');
            if (transferForm) transferForm.reset();
            const qDate = document.getElementById('quickTransferDate');
            if (qDate) qDate.value = new Date().toISOString().slice(0, 10);
        });
    }

    function escapeQtHtml(str) {
        return String(str == null ? '' : str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function getCleanWebRoot() {
        const root = (typeof window.WEB_ROOT !== 'undefined' && window.WEB_ROOT) ? window.WEB_ROOT : '../';
        return root.endsWith('/') ? root : (root + '/');
    }

    function renderQuickTransferLottie(jsonRelativePath, loop = true) {
        const container = document.getElementById('quick-transfer-lottie-container');
        if (!container) return;
        container.innerHTML = '';

        const jsonUrl = getCleanWebRoot() + jsonRelativePath;

        if (typeof lottie !== 'undefined' && typeof lottie.loadAnimation === 'function') {
            lottie.loadAnimation({
                container: container,
                renderer: 'svg',
                loop: loop,
                autoplay: true,
                path: jsonUrl
            });
        } else {
            container.innerHTML = `<lottie-player src="${jsonUrl}" background="transparent" speed="1" style="width: 160px; height: 160px;" autoplay ${loop ? 'loop' : ''}></lottie-player>`;
        }
    }

    function showQuickTransferProcessModal(details) {
        const processModalEl = document.getElementById('modal-quick-transfer-process');
        if (!processModalEl || typeof window.jQuery === 'undefined') return;

        const $ = window.jQuery;
        const $processModal = $(processModalEl);
        const $wrapper = $('#quick-transfer-content-wrapper');

        const openConfirmModal = function() {
            $wrapper.removeClass('modal-content-fade-out modal-content-fade-in').html(`
                <div id="quick-transfer-lottie-container" class="mb-2 d-flex align-items-center justify-content-center"></div>
                <h4 class="qt-modal-title mb-1">Confirm Transfer?</h4>
                <p class="qt-modal-subtitle mb-4">Please review your transfer details before sending.</p>

                <div class="shadow-inset rounded-xl p-3.5 mb-4 text-left qt-receipt-box">
                    <div class="d-flex justify-content-between align-items-center mb-2.5 pb-2 border-bottom border-gray-300/50">
                        <span class="qt-receipt-header-label uppercase">Transfer Amount</span>
                        <span class="h5 mb-0 font-weight-black" style="font-family: 'Outfit', sans-serif; font-size: 1.4rem; color: #21AC4D !important;">${escapeQtHtml(formatPesoBalance(details.amount))}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="qt-receipt-row-label">From Source</span>
                        <span class="qt-receipt-row-value text-truncate" style="max-width: 210px;">${escapeQtHtml(details.sourceLabel)}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="qt-receipt-row-label">To Target</span>
                        <span class="qt-receipt-row-value text-truncate" style="max-width: 210px;">${escapeQtHtml(details.targetLabel)}</span>
                    </div>
                </div>

                <div class="row">
                    <div class="col-6 pr-2">
                        <button type="button" class="btn btn-primary shadow-soft btn-pill w-100 py-2.5 text-secondary neu-btn-press" id="btn-quick-cancel-transfer">
                            Cancel
                        </button>
                    </div>
                    <div class="col-6 pl-2">
                        <button type="button" class="btn btn-primary shadow-soft btn-pill w-100 py-2.5 text-white neu-btn-press" id="btn-quick-proceed-transfer" style="background: linear-gradient(135deg, #21AC4D 0%, #178338 100%);">
                            Confirm Send
                        </button>
                    </div>
                </div>
            `);

            $processModal.modal({ backdrop: 'static', keyboard: false });
            renderQuickTransferLottie('assets/animation/SbUEdyd89J.json', true);

            $(document).off('click', '#btn-quick-cancel-transfer').on('click', '#btn-quick-cancel-transfer', function() {
                skipResetOnReopen = true;
                $processModal.one('hidden.bs.modal', function() {
                    $(modalTx).modal('show');
                });
                $processModal.modal('hide');
            });

            $(document).off('click', '#btn-quick-proceed-transfer').on('click', '#btn-quick-proceed-transfer', function() {
                $wrapper.addClass('modal-content-fade-out');

                setTimeout(() => {
                    $wrapper.html(`
                        <div class="text-center py-4">
                            <div id="quick-transfer-lottie-container" class="mb-3 d-flex align-items-center justify-content-center"></div>
                            <h4 class="qt-modal-title mb-1">Processing Transfer...</h4>
                            <p class="qt-modal-subtitle mb-0">Executing secure internal transfer</p>
                        </div>
                    `);
                    $wrapper.removeClass('modal-content-fade-out').addClass('modal-content-fade-in');
                    renderQuickTransferLottie('assets/animation/SbUEdyd89J.json', true);

                    const cleanRoot = getCleanWebRoot();
                    const fd = new FormData(transferForm);

                    fetch(`${cleanRoot}transfer/process.php?action=process_transfer`, {
                        method: 'POST',
                        body: fd
                    })
                    .then(r => r.json())
                    .then(res => {
                        setTimeout(() => {
                            $wrapper.addClass('modal-content-fade-out');

                            setTimeout(() => {
                                if (res && res.status === true) {
                                    cachedTransferAccounts = null;
                                    $wrapper.html(`
                                        <div class="text-center py-4">
                                            <div id="quick-transfer-lottie-container" class="mb-3 d-flex align-items-center justify-content-center"></div>
                                            <h4 class="qt-modal-title mb-1">Transfer Successful!</h4>
                                            <p class="qt-modal-subtitle mb-4">${escapeQtHtml(res.message || 'Funds successfully moved.')}</p>
                                            <button type="button" class="btn btn-primary shadow-soft font-weight-black px-4 py-2.5 rounded-pill text-white neu-btn-press" id="btn-quick-transfer-done" style="background: linear-gradient(135deg, #21AC4D 0%, #178338 100%); min-width: 140px;">
                                                Done
                                            </button>
                                        </div>
                                    `);
                                    renderQuickTransferLottie('assets/animation/Success.json', false);
                                } else {
                                    $wrapper.html(`
                                        <div class="text-center py-4">
                                            <div class="rounded-circle bg-danger text-white d-inline-flex align-items-center justify-content-center mb-3 shadow-soft" style="width: 70px; height: 70px;">
                                                <i class="fa-solid fa-triangle-exclamation" style="font-size: 2rem;"></i>
                                            </div>
                                            <h4 class="font-weight-black text-danger mb-1" style="font-family: 'Outfit', sans-serif;">Transfer Failed</h4>
                                            <p class="qt-modal-subtitle mb-4">${escapeQtHtml((res && res.message) ? res.message : 'An error occurred during transfer.')}</p>
                                            <button type="button" class="btn btn-secondary shadow-soft font-weight-bold px-4 py-2 rounded-pill" id="btn-quick-transfer-error-close">
                                                Close
                                            </button>
                                        </div>
                                    `);
                                }

                                $wrapper.removeClass('modal-content-fade-out').addClass('modal-content-fade-in');

                                $(document).off('click', '#btn-quick-transfer-done').on('click', '#btn-quick-transfer-done', function() {
                                    $processModal.modal('hide');
                                    if (transferForm) transferForm.reset();
                                    if (typeof window.loadTransactionTable === 'function') {
                                        window.loadTransactionTable();
                                    } else {
                                        window.location.reload();
                                    }
                                });

                                $(document).off('click', '#btn-quick-transfer-error-close').on('click', '#btn-quick-transfer-error-close', function() {
                                    skipResetOnReopen = true;
                                    $processModal.one('hidden.bs.modal', function() {
                                        $(modalTx).modal('show');
                                    });
                                    $processModal.modal('hide');
                                });
                            }, 220);
                        }, 800);
                    })
                    .catch(() => {
                        $wrapper.html(`
                            <div class="text-center py-4">
                                <div class="rounded-circle bg-danger text-white d-inline-flex align-items-center justify-content-center mb-3 shadow-soft" style="width: 70px; height: 70px;">
                                    <i class="fa-solid fa-triangle-exclamation" style="font-size: 2rem;"></i>
                                </div>
                                <h4 class="font-weight-black text-danger mb-1" style="font-family: 'Outfit', sans-serif;">Server Error</h4>
                                <p class="qt-modal-subtitle mb-4">Network or server error encountered.</p>
                                <button type="button" class="btn btn-secondary shadow-soft font-weight-bold px-4 py-2 rounded-pill" id="btn-quick-transfer-error-close">
                                    Close
                                </button>
                            </div>
                        `);
                        $wrapper.removeClass('modal-content-fade-out').addClass('modal-content-fade-in');

                        $(document).off('click', '#btn-quick-transfer-error-close').on('click', '#btn-quick-transfer-error-close', function() {
                            skipResetOnReopen = true;
                            $processModal.one('hidden.bs.modal', function() {
                                $(modalTx).modal('show');
                            });
                            $processModal.modal('hide');
                        });
                    });
                }, 200);
            });
        };

        $(modalTx).one('hidden.bs.modal', openConfirmModal);
        $(modalTx).modal('hide');
    }

    if (transferForm) {
        transferForm.addEventListener('submit', function(e) {
            e.preventDefault();
            if (transferErr) transferErr.classList.add('d-none');

            const submitBtn = document.getElementById('quickTransferSubmitBtn');
            const loadBtn = document.getElementById('quickTransferLoadingBtn');
            if (submitBtn) submitBtn.classList.add('d-none');
            if (loadBtn) loadBtn.classList.remove('d-none');
            const fromVal = fromSelect ? fromSelect.value : '';
            const toVal = toSelect ? toSelect.value : '';
            const amtEl = document.getElementById('quickTransferAmount');
            const rawAmt = amtEl ? String(amtEl.value).replace(/,/g, '').trim() : '0';
            const parsedAmt = parseFloat(rawAmt);

            const root = (typeof window.WEB_ROOT !== 'undefined' && window.WEB_ROOT) ? window.WEB_ROOT : '../';
            const cleanRoot = root.endsWith('/') ? root : (root + '/');
            const fd = new FormData(transferForm);

            fetch(`${cleanRoot}transfer/process.php?action=process_transfer`, {
                method: 'POST',
                body: fd
            })
            .then(r => r.json())
            .then(res => {
                if (submitBtn) submitBtn.classList.remove('d-none');
                if (loadBtn) loadBtn.classList.add('d-none');

                if (res && res.status) {
                    cachedTransferAccounts = null;
                    if (typeof window.jQuery !== 'undefined') {
                        window.jQuery(modalTx).modal('hide');
                    }
                    if (typeof showLottieSuccessAlert === 'function') {
                        showLottieSuccessAlert('Transfer Completed', res.message || 'Funds transferred successfully!');
                    } else if (typeof Swal !== 'undefined') {
                        Swal.fire({ icon: 'success', title: 'Transfer Completed', text: res.message || 'Funds transferred successfully!' });
                    }
                    if (typeof window.loadTransactionTable === 'function') {
                        window.loadTransactionTable();
                    } else {
                        setTimeout(() => window.location.reload(), 900);
                    }
                } else {
                    const msg = (res && res.message) ? res.message : 'Unable to process transfer.';
                    if (transferErr) {
                        transferErr.textContent = msg;
                        transferErr.classList.remove('d-none');
                    }
                }
            })
            .catch(() => {
                if (submitBtn) submitBtn.classList.remove('d-none');
                if (loadBtn) loadBtn.classList.add('d-none');
            const showValidationError = function(msg) {
                if (transferErr) {
                    transferErr.textContent = 'Network error. Please try again.';
                    transferErr.textContent = msg;
                    transferErr.classList.remove('d-none');
                }
            };

            if (!fromVal || !toVal) {
                showValidationError('Please select both source and destination accounts.');
                return;
            }
            if (fromVal === toVal) {
                showValidationError('Source and destination accounts cannot be the same.');
                return;
            }
            if (!parsedAmt || isNaN(parsedAmt) || parsedAmt <= 0) {
                showValidationError('Please enter a valid transfer amount greater than 0.');
                return;
            }

            const fromOpt = fromSelect.options[fromSelect.selectedIndex];
            const toOpt = toSelect.options[toSelect.selectedIndex];
            const availBal = fromOpt && fromOpt.dataset && typeof fromOpt.dataset.balance !== 'undefined'
                ? parseFloat(fromOpt.dataset.balance)
                : NaN;

            if (!isNaN(availBal) && parsedAmt > availBal) {
                showValidationError(`Insufficient balance. Available: ${formatPesoBalance(availBal)}`);
                return;
            }

            const cleanOptionLabel = (opt) => {
                if (!opt) return '--';
                return opt.textContent.split('—')[0].trim() || opt.textContent.trim();
            };

            showQuickTransferProcessModal({
                amount: parsedAmt,
                sourceLabel: cleanOptionLabel(fromOpt),
                targetLabel: cleanOptionLabel(toOpt)
            });
        });
    }
});
</script>