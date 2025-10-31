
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
    
    /* light mode override for borders */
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

<div class="modal fade" id="googleLoginModal" tabindex="-1">
  <div class="modal-dialog">
    <form action="{{ route('admin.modules.update') }}" method="POST" class="modal-content fw-semibold text-gray-900">
        @csrf
        <div class="modal-header">
            <h5 class="modal-title fw-bold">Google Login Settings</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
            {{-- If module is not active, tell controller to activate --}}
            @if($settingModel->google_login_enabled != 1)
                <input type="hidden" name="activate_google_login" value="1">
            @endif

            <div class="mb-3">
                <label class="form-label fw-bold">Google Client ID</label>
                <input type="text"
                       name="google_client_id"
                       class="form-control text-gray-700"
                       value="{{ $settingModel->google_client_id }}">
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Google Client Secret</label>
                <input type="text"
                       name="google_client_secret"
                       class="form-control text-gray-700"
                       value="{{ $settingModel->google_client_secret }}">
            </div>

            <!--<div class="mb-2 text-muted" style="font-size: 0.9rem;">-->
            <!--    Redirect URI (set this in your Google Console):  -->
            <!--    <code>{{ url('/confirm_signup') }}</code>-->
            <!--</div>-->
<!--            <div class="mb-2 text-muted" style="font-size: 0.9rem;">-->
<!--    Redirect URI (set this in your Google Console):  -->
<!--    <code>{{ url('/confirm_signup') }}</code>-->
<!--</div>-->

        <hr class="my-3">

<div class="p-2 border rounded bg-light" style="font-size: 1rem; color: #333;">
    <h6 class="fw-bold mb-2">
        <a class="text-dark text-decoration-none" 
           style="font-size: 1.5rem"
           data-bs-toggle="collapse" 
           href="#googleSetupInstructions" 
           role="button" 
           aria-expanded="false" 
           aria-controls="googleSetupInstructions">
           📘 How to set up Google Login?
        </a>
    </h6>


    <div class="collapse mt-2" id="googleSetupInstructions">
        <ol class="mb-0 ps-3">
            <li>Sign in to the <a href="https://console.developers.google.com" target="_blank">Google Cloud Console</a>.</li>
            <li>Go to <b>Enabled APIs & Services</b> → click <b>Create Project</b>.</li>
            <li>Enter a <b>Project Name</b> and click <b>Create</b>.</li>
            <li>Next, go to <b>APIs & Services → OAuth consent screen</b>.</li>
            <li>Click <b>Get started</b> and fill in:
                <ul>
                    <li>App Name</li>
                    <li>User Support Email</li>
                    <li><b>External</b> as the Audience Type</li>
                    <li>Contact Information Email</li>
                </ul>
            </li>
            <li>Agree to the <i>Google API Services: User Data Policy</i> and click <b>Create</b>.</li>
            <li>On the Overview page, click <b>Create OAuth client</b>:
                <ul>
                    <li>Select <b>Web application</b> and enter a name</li>
                    <li>Leave Blank <b>Authorized JavaScript Origin</b></li>
                    <li>Add <b>Authorized Redirect URI</b>: <code>{{ url('/confirm_signup') }}</code></li>
                </ul>
            </li>
            <li>Click <b>Create</b>.</li>
            <li>Go to <b>Data Access → Add or Remove Scopes</b>:
                <ul>
                    <li>Enable <code>.../auth/userinfo.email</code></li>
                    <li>Enable <code>.../auth/userinfo.profile</code></li>
                </ul>
            </li>
            <li>Click <b>Update</b> and <b>Save</b>.</li>
            <li>Go to <b>Clients</b> and copy the <b>Client ID</b>.  
                Click the client name to view and copy the <b>Client Secret</b>.  
                Paste both values in the fields above.</li>
            <li>Finally, go to <b>Audience → Publishing Status</b> and click <b>Publish App</b>.</li>
        </ol>
    </div>
</div>

            
        </div>

        <div class="modal-footer d-flex justify-content-between">
            {{-- Left side: Deactivate link --}}
            @if($settingModel->google_login_enabled == 1)
                <div class="position-relative" id="deactivateWrapperGoogle">
                    <a href="javascript:void(0);" class="text-primary fw-semibold" style="color:#337ab7" id="deactivateLinkGoogle">Deactivate</a>

                    <div id="deactivateConfirmGoogle"
                         class="bg-white border rounded p-2 position-absolute bottom-100 start-0 mb-2 d-none"
                         style="z-index:1050; min-width: 180px; border:1px solid #ccc; box-shadow: 0 2px 6px rgba(0,0,0,0.08);">
                        <div class="fw-semibold mb-2 text-gray-800">Confirm deactivation?</div>
                        <div class="d-flex justify-content-between">
                            <button type="button" class="btn btn-sm btn-light" id="cancelDeactivateGoogle">Cancel</button>
                            <button type="button" class="btn btn-sm btn-danger" id="confirmDeactivateGoogle">Confirm</button>
                        </div>
                    </div>
                </div>
            @else
                <span></span>
            @endif

            {{-- Right side: Cancel + Save/Activate --}}
            <div>
                <button type="button" class="action-btn btn btn-sm btn-secondary btn-active-light-primary opacity_1 btn-border-outline" data-bs-dismiss="modal">Cancel</button>

                @if($settingModel->google_login_enabled == 1)
                    <button class="btn btn-primary " type="submit" name="update_google_login" value="1">Save</button>
                @else
                    <button class="btn btn-success " type="submit" name="activate_google_login" value="1">Activate</button>
                @endif
            </div>
        </div>
    </form>

    {{-- Separate form only for Deactivation --}}
    <form action="{{ route('admin.modules.update') }}" method="POST" id="deactivateGoogleForm" class="d-none">
        @csrf
        <input type="hidden" name="deactivate_google_login" value="0">
    </form>
  </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const deactivateLinkGoogle = document.getElementById("deactivateLinkGoogle");
    const deactivateConfirmGoogle = document.getElementById("deactivateConfirmGoogle");
    const cancelDeactivateGoogle = document.getElementById("cancelDeactivateGoogle");
    const confirmDeactivateGoogle = document.getElementById("confirmDeactivateGoogle");
    const deactivateFormGoogle = document.getElementById("deactivateGoogleForm");
    const deactivateWrapperGoogle = document.getElementById("deactivateWrapperGoogle");

    if (deactivateLinkGoogle) {
        deactivateLinkGoogle.addEventListener("click", () => {
            deactivateConfirmGoogle.classList.toggle("d-none");
        });
    }

    if (cancelDeactivateGoogle) {
        cancelDeactivateGoogle.addEventListener("click", () => {
            deactivateConfirmGoogle.classList.add("d-none");
        });
    }

    if (confirmDeactivateGoogle) {
        confirmDeactivateGoogle.addEventListener("click", () => {
            deactivateFormGoogle.submit();
        });
    }

    // Hide tooltip if click outside
    document.addEventListener("click", function (event) {
        if (
            deactivateWrapperGoogle &&
            deactivateConfirmGoogle &&
            !deactivateWrapperGoogle.contains(event.target) &&
            !deactivateConfirmGoogle.contains(event.target)
        ) {
            deactivateConfirmGoogle.classList.add("d-none");
        }
    });
});
</script>
