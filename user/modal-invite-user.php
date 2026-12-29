<div class="modal fade" id="modal-invite-user" tabindex="-1" role="dialog" aria-labelledby="modal-invite-user" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered" role="document" style="max-width: 440px;">
        <div class="modal-content border-0 rounded-2xl position-relative overflow-hidden">
            <div class="modal-body p-4 p-md-5">
                <!-- Modal Header -->
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <div class="d-flex align-items-center">
                        <div class="d-flex align-items-center justify-content-center rounded-circle mr-3" style="width: 40px; height: 40px; background: #21AC4D; box-shadow: 0 4px 12px rgba(33, 172, 77, 0.3);">
                            <i class="fa-solid fa-user-plus text-white" style="font-size: 1.05rem;"></i>
                        </div>
                        <div>
                            <h3 class="mb-0 font-weight-black text-dark" style="font-family: 'Outfit', sans-serif; font-size: 1.35rem; letter-spacing: -0.02em;">Invite User</h3>
                            <p class="text-xs text-muted mb-0 font-weight-bold">Send an email invitation to collaborate</p>
                        </div>
                    </div>
                    <button type="button" class="close btn-modal-close d-flex align-items-center justify-content-center rounded-circle shadow-soft border border-white p-0" data-dismiss="modal" aria-label="Close" style="width: 32px; height: 32px; opacity: 0.85; transition: all 200ms ease; cursor: pointer;">
                        <span aria-hidden="true" style="font-size: 1.2rem; line-height: 1;">×</span>
                    </button>
                </div>

                <!-- Form -->
                <form class="form-submit-loader" method="post" action="process.php?action=invite" enctype="multipart/form-data" name="form" id="form">
                    <div class="form-group mb-4">
                        <label for="email" class="text-xs font-weight-black uppercase tracking-wider mb-2 display-block" style="font-size: 0.75rem;">Email Address</label>
                        <div class="d-flex align-items-center bg-primary shadow-inset rounded-pill px-3 py-1.5 position-relative">
                            <i class="fa-regular fa-envelope text-gray-400 mr-2.5 ml-1" style="font-size: 0.95rem;"></i>
                            <input type="email" class="form-control bg-transparent border-0 font-weight-bold text-dark p-0 shadow-none outline-none w-100" name="email" id="email" placeholder="Enter user's email address..." autocomplete="off" required style="height: 38px; background: transparent !important; border: 0 !important; box-shadow: none !important;">
                        </div>
                        <div id="emailFeedback" class="mt-1 font-weight-bold text-xs" style="font-size: 0.75rem; transition: opacity 0.2s ease;"></div>
                    </div>

                    <button type="submit" id="submitBtn" class="btn btn-block btn-primary submitBtn shadow-soft border-0 text-white font-weight-black py-3 rounded-pill uppercase tracking-wider neu-btn-press" style="background: linear-gradient(135deg, #21AC4D 0%, #178338 100%); font-size: 0.95rem; font-family: 'Outfit', sans-serif;">
                        <i class="fa-solid fa-paper-plane mr-2"></i> Send Invitation
                    </button>

                    <button type="button" id="loadingBtn" class="btn btn-block btn-primary loadingBtn rounded-pill py-3 font-weight-black d-none" disabled>
                        <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                        <span class="ml-1">Sending...</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>