<style>
.modal-header {
    padding: 1.3rem 1rem !important;
}

.modal-footer {
    padding: 0.75rem 1rem !important;
}

/* Base inputs + selects inside modals */
.modal .form-control,
.modal .form-select,
.modal .form-control.form-control-solid,
.modal .form-select.form-select-solid,
.modal textarea.form-control {
    display: block;
    width: 100%;
    padding: 0.5rem 0.75rem !important;
    font-size: 1rem;
    font-weight: 500;
    line-height: 1.5;
    background-color: var(--bs-body-bg) !important;   /* auto adapt */
    color: var(--bs-body-color) !important;           
    border: 1px solid var(--bs-border-color) !important; 
    transition: all 0.25s ease-in-out;
    border-radius: 4px;
}

/* ✅ Light mode override for borders */
[data-bs-theme="light"] .modal .form-control,
[data-bs-theme="light"] .modal .form-select,
[data-bs-theme="light"] .modal .form-control.form-control-solid,
[data-bs-theme="light"] .modal .form-select.form-select-solid,
[data-bs-theme="light"] .modal textarea.form-control {
    border-color: #ccc !important;
}

/* Dropdown options (select) */
.modal .form-select option {
    background-color: var(--bs-body-bg) !important;
    color: var(--bs-body-color) !important;
}

/* Focus styling (blue glow) */
.modal .form-control:focus,
.modal .form-select:focus,
.modal .form-control.form-control-solid:focus,
.modal .form-select.form-select-solid:focus {
    border-color: #03a0e0 !important;
    box-shadow: 0 4px 12px rgba(3, 160, 224, 0.25) !important;
    outline: none;
    background-color: var(--bs-body-bg) !important;
    color: var(--bs-body-color) !important;
}

/* Labels inside modals */
.modal .form-label {
    font-weight: 600;
    color: var(--bs-body-color) !important;
    margin-bottom: 0.4rem;
}
</style>
<div class="modal fade" id="affiliateModal" tabindex="-1">
  <div class="modal-dialog">
    <form action="{{ route('admin.modules.update') }}" method="POST" class="modal-content fw-semibold text-gray-900">
        @csrf
        <div class="modal-header">
            <h5 class="modal-title fw-bold">Affiliate Settings</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">

            {{-- If module is not active, this tells controller to activate --}}
            @if($settingModel->affiliates_page != 1)
                <input type="hidden" name="activate_affiliate" value="1">
            @endif

            <div class="mb-3">
                <label class="form-label fw-bold">Commission rate, %</label>
                <input type="number" step="0.01" 
                       name="affiliate_commission" 
                       class="form-control text-gray-700" 
                       value="{{ $settingModel->affiliate_commission }}" 
                       autofocus>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Minimum payout</label>
                <input type="number" step="0.01"
                       name="affiliate_payout" 
                       class="form-control text-gray-700" 
                       value="{{ $settingModel->affiliate_payout }}">
            </div>

            <div class="mb-3">
                <label for="affiliate_payout_type" class="form-label fw-semibold text-gray-800">Approve Payouts</label>
                <select name="affiliate_payout_type" id="affiliate_payout_type" 
                        class="form-select form-select-solid text-gray-700">
                    <option value="auto" @if("auto" == $settingModel->affiliate_payout_type) selected @endif>Auto</option>
                    <option value="manual" @if("manual" == $settingModel->affiliate_payout_type) selected @endif>Manual</option>
                </select>
            </div>

        </div>
        <div class="modal-footer d-flex justify-content-between">
            {{-- Left side: Deactivate link --}}
            @if($settingModel->affiliates_page == 1)
                <div class="position-relative" id="deactivateWrapperAffiliate">
                    <a href="javascript:void(0);" 
                       class="text-primary fw-semibold" 
                       style="color:#337ab7" 
                       id="deactivateLinkAffiliate">Deactivate</a>

                    {{-- Hidden confirm tooltip --}}
                    <div id="deactivateConfirmAffiliate" 
                         class="bg-white border rounded p-2 position-absolute bottom-100 start-0 mb-2 d-none" 
                         style="z-index:1050; min-width: 180px; border:1px solid #ccc; box-shadow: 0 2px 6px rgba(0,0,0,0.08);">
                        <div class="fw-semibold mb-2 text-gray-800">Confirm deactivation?</div>
                        <div class="d-flex justify-content-between">
                            <button type="button" class="btn btn-sm btn-light" id="cancelDeactivateAffiliate">Cancel</button>
                            <button type="button" class="btn btn-sm btn-danger" id="confirmDeactivateAffiliate">Confirm</button>
                        </div>
                    </div>
                </div>
            @else
                <span></span>
            @endif

            {{-- Right side: Cancel + Save/Activate --}}
            <div>
                <button type="button" class="action-btn btn btn-sm btn-secondary btn-active-light-primary opacity_1 btn-border-outline" data-bs-dismiss="modal">Cancel</button>

                @if($settingModel->affiliates_page == 1)
                    <button class="btn btn-primary" type="submit" name="update_affiliate" value="1">Save</button>
                @else
                    <button class="btn btn-success" type="submit" name="activate_affiliate" value="1">Activate</button>
                @endif
            </div>
        </div>
    </form>

    {{-- Separate form only for Deactivation --}}
    <form action="{{ route('admin.modules.update') }}" method="POST" id="deactivateAffiliateForm" class="d-none">
        @csrf
        <input type="hidden" name="deactivate_affiliate" value="2">
    </form>
  </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const deactivateLinkAffiliate = document.getElementById("deactivateLinkAffiliate");
    const deactivateConfirmAffiliate = document.getElementById("deactivateConfirmAffiliate");
    const cancelDeactivateAffiliate = document.getElementById("cancelDeactivateAffiliate");
    const confirmDeactivateAffiliate = document.getElementById("confirmDeactivateAffiliate");
    const deactivateFormAffiliate = document.getElementById("deactivateAffiliateForm");
    const deactivateWrapperAffiliate = document.getElementById("deactivateWrapperAffiliate");

    if (deactivateLinkAffiliate) {
        deactivateLinkAffiliate.addEventListener("click", () => {
            deactivateConfirmAffiliate.classList.toggle("d-none");
        });
    }

    if (cancelDeactivateAffiliate) {
        cancelDeactivateAffiliate.addEventListener("click", () => {
            deactivateConfirmAffiliate.classList.add("d-none");
        });
    }

    if (confirmDeactivateAffiliate) {
        confirmDeactivateAffiliate.addEventListener("click", () => {
            deactivateFormAffiliate.submit();
        });
    }

    // Hide tooltip if click outside
    document.addEventListener("click", function (event) {
        if (
            deactivateWrapperAffiliate &&
            deactivateConfirmAffiliate &&
            !deactivateWrapperAffiliate.contains(event.target) &&
            !deactivateConfirmAffiliate.contains(event.target)
        ) {
            deactivateConfirmAffiliate.classList.add("d-none");
        }
    });
});
</script>
