<!-- Modal Logout Confirmation -->
<div class="modal fade" id="modal-logout-confirm" tabindex="-1" role="dialog" aria-labelledby="modal-logout-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 420px; margin: 1.25rem auto;">
        <div class="modal-content border-0 rounded-2xl position-relative overflow-hidden logout-modal-card">
            <div class="modal-body p-4 p-sm-5">
                <!-- Header with Clean Emblem & Title -->
                <div class="d-flex align-items-center mb-3">
                    <div class="logout-badge-wrap d-flex align-items-center justify-content-center rounded-circle mr-3" style="width: 44px; height: 44px; background: rgba(239, 68, 68, 0.12); flex-shrink: 0;">
                        <i class="fa-solid fa-arrow-right-from-bracket" style="font-size: 1.15rem; color: #ef4444;"></i>
                    </div>
                    <div>
                        <h3 class="mb-0 font-weight-black text-dark" id="modal-logout-title" style="font-family: 'Outfit', sans-serif; font-size: 1.35rem; letter-spacing: -0.02em;">Log Out</h3>
                        <p class="text-xs text-muted mb-0 font-weight-bold" id="modal-logout-subtitle">Are you sure you want to quit Abacoos?</p>
                    </div>
                </div>

                <!-- Body Text -->
                <p class="mb-4 font-weight-normal logout-desc-text" style="font-size: 0.92rem; line-height: 1.5; color: #64748b;">
                    You will need to sign back in to access your dashboard and records.
                </p>

                <!-- Action Buttons: Cancel & Log Out -->
                <div class="d-flex align-items-center logout-modal-actions" style="gap: 12px;">
                    <button type="button" class="btn m-0 font-weight-bold rounded-pill modal-logout-btn-cancel d-flex align-items-center justify-content-center text-center p-0" data-dismiss="modal">
                        Cancel
                    </button>
                    <a href="<?= WEB_ROOT; ?>?logout" id="btn-modal-confirm-logout" class="btn m-0 text-white font-weight-bold rounded-pill text-decoration-none d-flex align-items-center justify-content-center modal-logout-btn-confirm">
                        Log Out
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Seamless modal dismissal with zero page stutter / reload
    $(document).on('click', '#modal-logout-confirm [data-dismiss="modal"], #modal-logout-confirm .modal-logout-btn-cancel', function (e) {
        e.preventDefault();
        e.stopPropagation();
        $('#modal-logout-confirm').modal('hide');
    });
</script>
