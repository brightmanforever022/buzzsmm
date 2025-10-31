@extends('admin.layouts.app')
<style>
    /* Apply modern font & adaptive styling to Modules list */
    .list-group-item {
        font-family: "Helvetica Neue", Helvetica, Arial, sans-serif !important;
        font-size: 14px !important;
        line-height: 1.5 !important;
        border: 1px solid var(--bs-border-color) !important;
        padding: 10px 12px !important;
        background-color: transparent !important; /* remove white bubble */
    }

    /* Active modules (light mode) */
    [data-bs-theme=light] .list-group-item.active-module {
        background-color: #f8f8f8 !important;
        color: #333 !important;
        font-weight: 500 !important;
    }

    /* Active modules (dark mode) */
    [data-bs-theme=dark] .list-group-item.active-module {
        background-color: #2a2a3c !important;
        color: #fff !important;
    }

    /* Inactive modules (light mode) */
    [data-bs-theme=light] .list-group-item.inactive-module {
        background-color: #fff !important;
        color: #6c757d !important; /* muted gray */
    }

    /* Inactive modules (dark mode) */
    [data-bs-theme=dark] .list-group-item.inactive-module {
        background-color: #1e1e2d !important;
        color: #9ca3af !important; /* gray-300 */
    }

    /* Ensure button contrast stays visible */
    .list-group-item .btn {
        font-size: 13px !important;
    }
    
    
    /* === Custom Action Button Styling === */
.action-btn.btn.btn-sm.btn-secondary.btn-active-light-primary.opacity_1.btn-border-outline {
    background-color: #ffffff !important;   /* white base */
    color: #404040 !important;              /* dark text */
    font-size: 12px !important;             /* smaller font */
    font-weight: 500 !important;            /* semi-bold */
    text-transform: capitalize !important;  /* Capitalize words */
    border: 1px solid #cfcfcf !important;   /* light border */
    border-radius: 0.35rem !important;      /* subtle rounding */
    padding: 4px 8px !important;            /* compact padding */
    box-shadow: none !important;            /* flat, no shadow */
    transition: all 0.2s ease-in-out;
    opacity: 1 !important;                  /* force opacity */
}

/* Hover State */
.action-btn.btn.btn-sm.btn-secondary.btn-active-light-primary.opacity_1.btn-border-outline:hover {
    background-color: #f1f1f1 !important;   /* light gray hover */
    border-color: #bbb !important;          /* darker border */
    color: #000 !important;                 /* stronger text */
}

/* Active/Focus State */
.action-btn.btn.btn-sm.btn-secondary.btn-active-light-primary.opacity_1.btn-border-outline:active,
.action-btn.btn.btn-sm.btn-secondary.btn-active-light-primary.opacity_1.btn-border-outline:focus {
    background-color: #f1f1f1 !important;   /* match secondary tone */
    border-color: #aaa !important;
    color: #000 !important;
}

    
</style>

@section('content')
<div class="container fw-semibold" style="color: var(--bs-body-color);">
    <div class="row justify-content-center">
        <div class="col-md-8">

            {{-- Active Modules --}}
            @if($settingModel->affiliates_page == 1 || $settingModel->childpanels_page == 1 || $settingModel->google_login_enabled == 1)
                <h4 class="mb-3">Active</h4>
                <div class="list-group mb-4">

                    {{-- Affiliate --}}
                    @if($settingModel->affiliates_page == 1)
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-bold">Affiliate system</div>
                                <div style="color: var(--bs-secondary-color);">
                                    Existing users (affiliates) invite new users (referrals) 
                                    and get commissions from all their payments.
                                </div>
                            </div>
                            <button class="action-btn btn btn-sm btn-secondary btn-active-light-primary opacity_1 btn-border-outline" 
                                    data-bs-toggle="modal" data-bs-target="#affiliateModal">
                                Edit
                            </button>
                        </div>
                    @endif

                    {{-- Child Panel --}}
                    @if($settingModel->childpanels_page == 1)
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-bold">Child panels selling</div>
                                <div style="color: var(--bs-secondary-color);">
                                    A panel with limited features that can only use your panel 
                                    as a service provider.
                                </div>
                            </div>
                            <button class="action-btn btn btn-sm btn-secondary btn-active-light-primary opacity_1 btn-border-outline" 
                                    data-bs-toggle="modal" data-bs-target="#childPanelModal">
                                Edit
                            </button>
                        </div>
                    @endif

                    {{-- Google Login --}}
                    @if($settingModel->google_login_enabled == 1)
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-bold">Google Login</div>
                                <div style="color: var(--bs-secondary-color);">
                                    Allow users to sign up and login directly using their Google account.
                                </div>
                            </div>
                            <button class="action-btn btn btn-sm btn-secondary btn-active-light-primary opacity_1 btn-border-outline" 
                                    data-bs-toggle="modal" data-bs-target="#googleLoginModal">
                                Edit
                            </button>
                        </div>
                    @endif

                </div>
            @endif

           {{-- Available Modules --}}
            <h4 class="mb-3">Others</h4>
            <div class="list-group">
            
                {{-- Affiliate --}}
                @if(isset($access->settings_affiliate) && $access->settings_affiliate == 1 && $settingModel->affiliates_page != 1)
                    <div class="list-group-item d-flex justify-content-between align-items-center text-muted">
                        <div>
                            <div class="fw-bold">Affiliate system</div>
                            <div>Invite new users and earn commissions.</div>
                        </div>
                        <button class="action-btn btn btn-sm btn-secondary btn-active-light-primary opacity_1 btn-border-outline" 
                                data-bs-toggle="modal" data-bs-target="#affiliateModal">
                            Activate
                        </button>
                    </div>
                @endif
            
                {{-- Child Panel --}}
                @if(isset($access->settings_child_panel) && $access->settings_child_panel == 1 && $panelDetails->type != 'child' && $settingModel->childpanels_page != 1)
                    <div class="list-group-item d-flex justify-content-between align-items-center text-muted">
                        <div>
                            <div class="fw-bold">Child panels selling</div>
                            <div>A limited panel where your panel is the only provider.</div>
                        </div>
                        <button class="action-btn btn btn-sm btn-secondary btn-active-light-primary opacity_1 btn-border-outline" 
                                data-bs-toggle="modal" data-bs-target="#childPanelModal">
                            Activate
                        </button>
                    </div>
                @endif
            
                {{-- Google Login --}}
                @if($settingModel->google_login_enabled != 1)
                    <div class="list-group-item d-flex justify-content-between align-items-center text-muted">
                        <div>
                            <div class="fw-bold">Google Login</div>
                            <div>Allows users to use Google for quick sign-up and sign-in if their account email matches the email address from Google.
                            </div>
                        </div>
                        <button class="action-btn btn btn-sm btn-secondary btn-active-light-primary opacity_1 btn-border-outline" 
                                data-bs-toggle="modal" data-bs-target="#googleLoginModal">
                            Activate
                        </button>
                    </div>
                @endif
            
                {{-- Example --}}
                <div class="list-group-item d-flex justify-content-between align-items-center text-muted">
                    <div>
                        <div class="fw-bold">User level system</div>
                        <div>Offer benefits based on how much clients spend.</div>
                    </div>
                    <button class="action-btn btn btn-sm btn-secondary btn-active-light-primary opacity_1 btn-border-outline">Activate</button>
                </div>
            
            </div>

            </div>

        </div>
    </div>
</div>

{{-- Modals --}}
@include('admin.settings.modules.modals.affiliate')
@include('admin.settings.modules.modals.childpanel')
@include('admin.settings.modules.modals.googlelogin')

@endsection
