<!-- Modal Confirmation Dialog (Neumorphic Light & Charcoal Dark Mode) -->
<div class="modal fade" id="modal-delete-confirm" tabindex="-1" role="dialog" aria-labelledby="modal-delete-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-delete-confirm-dialog" role="document" style="max-width: 420px;">
        <div class="modal-content neu-confirm-content border-0 position-relative overflow-hidden">
            <div class="modal-body neu-confirm-body p-4">
                <!-- Header -->
                <div class="d-flex align-items-start justify-content-between mb-3" style="gap: 12px;">
                    <div class="d-flex align-items-center" style="gap: 12px;">
                        <div class="neu-confirm-icon-badge" aria-hidden="true">
                            <i class="fa-regular fa-trash-can"></i>
                        </div>
                        <div>
                            <h3 class="neu-confirm-title mb-0" id="modal-delete-title">Delete User</h3>
                            <p class="neu-confirm-subtitle mb-0" id="modal-delete-subtitle">Permanently remove from workspace</p>
                        </div>
                    </div>
                    <button type="button" class="neu-confirm-close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <!-- Recessed Confirmation Message -->
                <div class="neu-confirm-well mb-4">
                    <i class="fa-solid fa-circle-exclamation neu-confirm-well-icon" aria-hidden="true"></i>
                    <p class="neu-confirm-desc mb-0" id="modal-delete-desc">
                        Are you sure you want to delete this user? This action cannot be undone.
                    </p>
                </div>

                <!-- Action Button -->
                <div class="neu-confirm-actions">
                    <button type="button" id="btn-modal-confirm-delete" class="neu-confirm-btn-danger">
                        <i class="fa-regular fa-trash-can mr-1.5"></i> Delete User
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.neu-confirm-content {
    background: #e6e7ee !important;
    border: 1px solid rgba(255, 255, 255, 0.65) !important;
    border-radius: 18px !important;
    box-shadow: 10px 10px 24px rgba(15, 23, 42, 0.22), -6px -6px 16px rgba(255, 255, 255, 0.55) !important;
}

.neu-confirm-body {
    background: #e6e7ee;
}

.neu-confirm-icon-badge {
    width: 40px;
    height: 40px;
    border-radius: 12px;
    background: #e6e7ee;
    border: 1px solid rgba(255, 255, 255, 0.6);
    box-shadow: 3px 3px 6px #b8b9be, -3px -3px 6px #ffffff;
    color: #dc2626;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
    flex-shrink: 0;
}

.neu-confirm-title {
    font-family: 'Outfit', sans-serif;
    font-size: 1.15rem;
    font-weight: 700;
    letter-spacing: -0.02em;
    color: #0f172a;
    line-height: 1.25;
}

.neu-confirm-subtitle {
    font-size: 0.78rem;
    font-weight: 500;
    color: #64748b;
    margin-top: 2px;
}

.neu-confirm-close {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: #e6e7ee;
    border: 1px solid rgba(255, 255, 255, 0.65);
    box-shadow: 3px 3px 6px #b8b9be, -3px -3px 6px #ffffff;
    color: #475569;
    font-size: 1.15rem;
    line-height: 1;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    flex-shrink: 0;
    transition: all 0.15s ease;
    outline: none !important;
}

.neu-confirm-close:hover {
    color: #0f172a;
    transform: translateY(-1px);
}

.neu-confirm-close:active {
    box-shadow: inset 2px 2px 4px #b8b9be, inset -2px -2px 4px #ffffff;
    transform: translateY(0);
}

.neu-confirm-well {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 13px 15px;
    border-radius: 12px;
    background: #e6e7ee;
    border: 1px solid rgba(163, 177, 198, 0.25);
    box-shadow: inset 3px 3px 6px #b8b9be, inset -3px -3px 6px #ffffff;
}

.neu-confirm-well-icon {
    color: #dc2626;
    font-size: 0.95rem;
    margin-top: 2px;
    flex-shrink: 0;
}

.neu-confirm-desc {
    font-size: 0.84rem;
    font-weight: 500;
    color: #334155;
    line-height: 1.45;
}

.neu-confirm-actions {
    display: flex;
    align-items: center;
    justify-content: center;
}

.neu-confirm-btn-danger {
    height: 34px;
    padding: 0 14px;
    border-radius: 9px;
    background: #dc2626;
    border: 1px solid #b91c1c;
    box-shadow: 3px 3px 8px rgba(185, 28, 28, 0.28), -2px -2px 6px rgba(255, 255, 255, 0.55);
    color: #ffffff !important;
    font-family: 'Outfit', sans-serif;
    font-size: 0.78rem;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.15s ease;
    outline: none !important;
}

.neu-confirm-btn-danger:hover {
    background: #b91c1c;
    transform: translateY(-1px);
}

.neu-confirm-btn-danger:active {
    transform: scale(0.99);
}

/* Dark Mode Overrides */
body.dark-mode .neu-confirm-content {
    background: #18191c !important;
    border-color: rgba(255, 255, 255, 0.08) !important;
    box-shadow: 0 20px 45px rgba(0, 0, 0, 0.65) !important;
}

body.dark-mode .neu-confirm-body {
    background: #18191c;
}

body.dark-mode .neu-confirm-icon-badge {
    background: #141416;
    border-color: rgba(255, 255, 255, 0.08);
    box-shadow: none;
    color: #f87171;
}

body.dark-mode .neu-confirm-title {
    color: #f8fafc;
}

body.dark-mode .neu-confirm-subtitle {
    color: #94a3b8;
}

body.dark-mode .neu-confirm-close {
    background: #141416;
    border-color: rgba(255, 255, 255, 0.08);
    box-shadow: none;
    color: #94a3b8;
}

body.dark-mode .neu-confirm-close:hover {
    color: #f8fafc;
}

body.dark-mode .neu-confirm-well {
    background: #141416;
    border-color: rgba(255, 255, 255, 0.07);
    box-shadow: none;
}

body.dark-mode .neu-confirm-well-icon {
    color: #f87171;
}

body.dark-mode .neu-confirm-desc {
    color: #cbd5e1;
}

body.dark-mode .neu-confirm-btn-danger {
    box-shadow: none;
}
</style>
