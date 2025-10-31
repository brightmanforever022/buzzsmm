<style>
  .modal-footer {
    padding: 0.75rem 1rem !important;
}

.modal-header {
    padding: 1.3rem 1rem !important;
}

/* Base inputs + selects */
.form-control,
.form-select,
.form-control.text-gray-800,
.form-control.form-control-solid,
.form-select.form-select-solid {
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
}

/* Light mode override */
[data-bs-theme="light"] .form-control,
[data-bs-theme="light"] .form-select,
[data-bs-theme="light"] .form-control.text-gray-800,
[data-bs-theme="light"] .form-control.form-control-solid,
[data-bs-theme="light"] .form-select.form-select-solid {
    border-color: #ccc !important;  /* ✅ only in light mode */
}

/* Options inside selects also adapt */
.form-select option {
    background-color: var(--bs-body-bg) !important;
    color: var(--bs-body-color) !important;
}

/* Focus state */
.form-control:focus,
.form-select:focus,
.form-control.form-control-solid:focus,
.form-select.form-select-solid:focus {
    border-color: #03a0e0 !important;
    box-shadow: 0 4px 12px rgba(13, 110, 253, 0.15) !important;
    outline: none;
}

</style>

<div class="modal fade" id="childPanelModal" tabindex="-1">
  <div class="modal-dialog">
    <form action="{{ route('admin.modules.update') }}" method="POST" class="modal-content fw-semibold text-gray-900">
        @csrf
        <div class="modal-header">
            <h5 class="modal-title fw-bold">Child Panel Settings</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">

            {{-- If module is not active, tell controller to activate --}}
            @if($settingModel->childpanels_page != 1)
                <input type="hidden" name="activate_childpanel" value="1">
            @endif

            <div class="mb-3">
                <label class="form-label fw-bold">Child Panel Price per month</label>
                <input type="number" 
                       name="childpanel_price" 
                       class="form-control text-gray-700" 
                       value="{{ $settingModel->childpanel_price }}"
                       step="0.01" min="0">
            </div>
        </div>

        <div class="modal-footer d-flex justify-content-between">
            {{-- Left side: Deactivate link --}}
            @if($settingModel->childpanels_page == 1)
                <div class="position-relative" id="deactivateWrapperChild">
                    <a href="javascript:void(0);" 
                       class="text-primary fw-semibold" 
                       style="color:#337ab7" 
                       id="deactivateLinkChild">Deactivate</a>

                    {{-- Hidden confirm tooltip --}}
                    <div id="deactivateConfirmChild" 
                         class="bg-white border rounded p-2 position-absolute bottom-100 start-0 mb-2 d-none" 
                         style="z-index:1050; min-width: 180px; border:1px solid #ccc; box-shadow: 0 2px 6px rgba(0,0,0,0.08);">
                        <div class="fw-semibold mb-2 text-gray-800">Confirm deactivation?</div>
                        <div class="d-flex justify-content-between">
                            <button type="button" class="btn btn-sm btn-light" id="cancelDeactivateChild">Cancel</button>
                            <button type="button" class="btn btn-sm btn-danger" id="confirmDeactivateChild">Confirm</button>
                        </div>
                    </div>
                </div>
            @else
                <span></span>
            @endif

            {{-- Right side: Cancel + Save/Activate --}}
            <div>
                <button type="button" class="action-btn btn btn-sm btn-secondary btn-active-light-primary opacity_1 btn-border-outline" data-bs-dismiss="modal">Cancel</button>

                @if($settingModel->childpanels_page == 1)
                    <button class="btn btn-primary" type="submit" name="update_childpanel" value="1">Save</button>
                @else
                    <button class="btn btn-success" type="submit" name="activate_childpanel" value="1">Activate</button>
                @endif
            </div>
        </div>
    </form>

    {{-- 🚨 Separate form only for Deactivation --}}
    <form action="{{ route('admin.modules.update') }}" method="POST" id="deactivateChildForm" class="d-none">
        @csrf
        <input type="hidden" name="deactivate_childpanel" value="2">
    </form>
  </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const deactivateLinkChild = document.getElementById("deactivateLinkChild");
    const deactivateConfirmChild = document.getElementById("deactivateConfirmChild");
    const cancelDeactivateChild = document.getElementById("cancelDeactivateChild");
    const confirmDeactivateChild = document.getElementById("confirmDeactivateChild");
    const deactivateForm = document.getElementById("deactivateChildForm");
    const deactivateWrapperChild = document.getElementById("deactivateWrapperChild"); // ✅ define wrapper

    if (deactivateLinkChild) {
        deactivateLinkChild.addEventListener("click", () => {
            deactivateConfirmChild.classList.toggle("d-none");
        });
    }

    if (cancelDeactivateChild) {
        cancelDeactivateChild.addEventListener("click", () => {
            deactivateConfirmChild.classList.add("d-none");
        });
    }

    if (confirmDeactivateChild) {
        confirmDeactivateChild.addEventListener("click", () => {
            deactivateForm.submit();
        });
    }

    // ✅ outside click handler
    document.addEventListener("click", function (event) {
        if (
            deactivateWrapperChild &&
            deactivateConfirmChild &&
            !deactivateWrapperChild.contains(event.target) &&
            !deactivateConfirmChild.contains(event.target)
        ) {
            deactivateConfirmChild.classList.add("d-none");
        }
    });
});
</script>
