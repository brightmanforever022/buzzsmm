@extends('admin.layouts.app')

@section('style')
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">
    <style>
        div#kt_app_toolbar {
            display: none;
        }
        .form-select.form-select-solid,
        .form-control[type=file]:not(:disabled):not([readonly]),
        .form-control.form-control-solid {
            background-color: unset;
            border-color: #ccc;
            box-shadow: none;
        }
        .form-check-input[type=checkbox] {
            border-color: #7e7d7d;
        }
        .simple-form-wrapper {
            border: 1px solid #ddd;
            padding: 1rem;
            border-radius: 6px;
            max-width: 100%;
        }
        .form-label {
            font-weight: 500;
            margin-bottom: 0.4rem;
        }
        .form-control {
            padding: 0.4rem 0.75rem;
        }
        .site-logo-preview img {
            margin-top: 10px;
            width: 70px;
            height: auto;
        }
        @media (max-width: 576px) {
            .simple-form-wrapper {
                padding: 0.8rem;
            }
        }
        
        
         /* Make all form text black */
    .simple-form-wrapper label,
    .simple-form-wrapper .form-control,
    .simple-form-wrapper .form-check-label,
    .simple-form-wrapper input,
    .simple-form-wrapper select,
    .simple-form-wrapper textarea {
        color: #3f3f3f !important;
    }

    /* Optional: if placeholder text looks faded, make that black too */
    /*.simple-form-wrapper ::placeholder {*/
    /*    color: #000 !important;*/
    /*    opacity: 1;*/
    /*}*/
    
    .form-wrapper {
    max-width: 600px;
    margin: 40px auto;
    padding: 0 15px;
    border: 1px solid var(--bs-border-color, #ddd);
    border-radius: 6px;
    background: var(--bs-body-bg, #fff);
    padding-top: 20px;
    padding-bottom: 20px;
}

.form-wrapper .form-label {
    font-size: 14px;
    margin-bottom: 6px;
    font-weight: 500;
    color: var(--bs-gray-800, #3f3f3f);
}

.form-wrapper .form-control {
    font-size: 14px;
    padding: 0.4rem 0.65rem;
    border-radius: 4px;
}

.form-wrapper .form-control.form-control-solid {
    background-color: unset;
    border-color: #e1e3ea;
    color: #3f3f3f;
}

.form-wrapper .btn-primary {
    padding: 8px 20px;
    font-size: 14px;
    font-weight: 500;
    border-radius: 6px;
    min-width: 120px;
}

.form-wrapper img {
    width: 50px;
    margin-top: 10px;
}

@media (max-width: 600px) {
    .form-wrapper {
        margin: 20px auto;
        padding: 0 10px;
    }

    .form-wrapper .btn-primary {
        width: 100%;
    }

}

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


/* Tooltip background + text */
.custom-tooltip-black .tooltip-inner {
    background-color: #000 !important;
    color: #fff !important;
    font-weight: 500;
    font-size: 0.875rem;
}

.custom-tooltip-black.bs-tooltip-auto[data-popper-placement^=right] .tooltip-arrow::before,
.custom-tooltip-black.bs-tooltip-end .tooltip-arrow::before {
    border-right-color: #000 !important;
}

.custom-tooltip-black .tooltip-inner {
    background-color: #000 !important;
    color: #fff !important;
    font-weight: 500;
    font-size: 0.9rem;
}



    </style>
@endsection

@section('content')
@if (session('success'))
<div class="alert alert-success alert-dismissible fade show mt-2">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif
    <div class="form-wrapper">
        <form action="{{ route('admin.updateGeneralSetting') }}" method="POST" enctype="multipart/form-data" class="modal-content fw-semibold text-gray-900">
            @csrf
            @method('POST')
                <!--<div class="row">-->
                    <div class="col-lg-12">
                        <div class="py-3">
                            <label for="general_site_logo" class="form-label">Site Logo</label>
                            <input type="file" name="general_site_logo" id="general_site_logo" class="form-control text-gray-800" />
                            @if ($settingModel->site_logo)
                                <img style="margin-top: 15px; width: 70px;" src="{{ $settingModel->site_logo != '' ? asset('images/' . $settingModel->site_logo) : 'https://www.placehold.it/200x150/EFEFEF/AAAAAA&amp;text=no+image' }}" />
                            @endif

                            @error('general_site_logo')
                                <span class="error" aria-hidden="true">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <div class="py-3">
                            <label for="general_site_favicon" class="form-label">Site Favicon</label>
                            <input type="file" name="general_site_favicon" id="general_site_favicon"
                                class="form-control text-gray-800" />
                            @if ($settingModel->site_logo)
                                <img style="margin-top: 15px; width: 70px;" src="{{ $settingModel->favicon != '' ? asset('images/' . $settingModel->favicon) : 'https://www.placehold.it/200x150/EFEFEF/AAAAAA&amp;text=no+image' }}" />
                            @endif

                            @error('general_site_favicon')
                                <span class="error" aria-hidden="true">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                     <hr>

                    <div class="col-lg-12">
                        <div class="py-3">
                            <label for="general_maintenance_mode" class="form-label">Maintenance mode</label>
                            <select name="general_maintenance_mode" id="general_maintenance_mode"
                                class="form-select form-select-solid text-gray-800">
                                <option value="2" @if (2 == $settingModel->site_maintenance) selected @endif>Disabled
                                </option>
                                <option value="1" @if (1 == $settingModel->site_maintenance) selected @endif>Enabled
                                </option>
                            </select>
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <div class="py-3">
                            <label for="general_panel_name" class="form-label">Panel name</label>
                            <input type="text" value="{{ old('site_name', $settingModel->site_name) }}"
                                name="general_panel_name" id="general_panel_name"
                                class="form-control text-gray-800" />
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <div class="py-3">
                            <label for="general_homepage_title" class="form-label">Home Page Title</label>
                            <input type="text" value="{{ old('homepage_title', $settingModel->homepage_title) }}"
                                name="general_homepage_title" id="general_homepage_title"
                                class="form-control text-gray-800" />
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <div class="py-3">
                            <label for="general_homepage_desc" class="form-label">Home Page Description</label>
                            <input type="text" value="{{ old('homepage_desc', $settingModel->homepage_desc) }}"
                                name="general_homepage_desc" id="general_homepage_desc"
                                class="form-control text-gray-800" />
                        </div>
                    </div>

                     <hr>
                     
                    <div class="col-lg-12">
                        <div class="py-3">
                            <label for="general_currency_separator" class="form-label">Currency format</label>
                            <select name="general_currency_separator" id="general_currency_separator"
                                class="form-select form-select-solid text-gray-800">
                                <option value="comma" @if ('comma' == $settingModel->currency_separator) selected @endif>1,000 (Comma)
                                </option>
                                <option value="dot" @if ('dot' == $settingModel->currency_separator) selected @endif>1.000 (Dot)
                                </option>
                                <option value="space" @if ('space' == $settingModel->currency_separator) selected @endif>1 000 (Space)
                                </option>
                                <option value="star" @if ('star' == $settingModel->currency_separator) selected @endif>1*000 (Star)
                                </option>
                            </select>
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <div class="py-3">
                            <label for="general_decimal_separator" class="form-label">Balance format</label>
                            <select name="general_decimal_separator" id="general_decimal_separator"
                                class="form-select form-select-solid text-gray-800">
                                <option value="dot" @if ('dot' == $settingModel->decimal_separator) selected @endif>1000.00 (Dot)
                                </option>
                                <option value="comma" @if ('comma' == $settingModel->decimal_separator) selected @endif>1000,00
                                    (Comma)</option>
                                <option value="space" @if ('space' == $settingModel->decimal_separator) selected @endif>1000 00
                                    (Space)</option>
                                <option value="star" @if ('star' == $settingModel->decimal_separator) selected @endif>1000*00 (Star)
                                </option>
                            </select>
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <div class="py-3">
                            <label class="form-label">
                                Rates rounding
                                <i class="fas fa-info-circle text-black ms-1"
                                   data-bs-toggle="tooltip"
                                   data-bs-placement="top"
                                   data-bs-custom-class="custom-tooltip-black"
                                   title="Works for import and sync. Note: if you select another option, rates will be updated only after you or a provider changes the price of a service."></i>
                            </label>
                            <select name="general_rates_rounding" id="general_rates_rounding"
                                class="form-select form-select-solid text-gray-800">
                                <option value="0" @if (0 == $settingModel->currency_rounding) selected @endif>Zero (1)</option>
                                <option value="1" @if (1 == $settingModel->currency_rounding) selected @endif>One (1.1)</option>
                                <option value="2" @if (2 == $settingModel->currency_rounding) selected @endif>Two (1.11)</option>
                                <option value="3" @if (3 == $settingModel->currency_rounding) selected @endif>Three (1.111)</option>
                                <option value="4" @if (4 == $settingModel->currency_rounding) selected @endif>Four (1.1111)</option>
                            </select>
                        </div>
                    </div>

                    
                    <div class="col-lg-12">
                        <div class="py-3">
                            <label class="form-label">
                                New order search field
                                <i class="fas fa-info-circle text-black ms-1"
                                   data-bs-toggle="tooltip"
                                   data-bs-placement="top"
                                   data-bs-custom-class="custom-tooltip-black"
                                   title="Works for enable search br on new order from at top."></i>
                            </label>
                            <!--<label for="new_order_comman_search" class="form-label">New order search field</label>-->
                            <select name="new_order_comman_search" id="new_order_comman_search"
                                class="form-select form-select-solid text-gray-800">
                                <option value="on" @if($settingModel->new_order_comman_search == "on") selected @endif>Enabled</option>
                                <option value="off" @if($settingModel->new_order_comman_search != "on") selected @endif>Disabled</option>
                            </select>
                        </div>
                    </div>


                    <div class="col-lg-12">
                        <div class="py-3">
                            <label class="form-label">
                               Service name format
                                <i class="fas fa-info-circle text-black ms-1"
                                   data-bs-toggle="tooltip"
                                   data-bs-placement="top"
                                   data-bs-custom-class="custom-tooltip-black"
                                   title="This is how services are displayed on the New order and Services  page."></i>
                            </label>
                            <!--<label for="general_services_list_format" class="form-label">Service name format</label>-->
                            <select name="general_services_list_format" onchange="changeServicesList(this.value)"
                                id="general_services_list_format" class="form-select form-select-solid text-gray-800">
                                <option value="1" @if (0 == $settingModel->service_fromat_type) selected @endif>Service name
                                    | Min: [min] | Max: [max] </option>
                                <option value="2" @if (2 == $settingModel->service_fromat_type) selected @endif>Service name
                                    | Min: [min] | Max: [max] | Price: [Price] </option>
                                <option value="3" @if (3 == $settingModel->service_fromat_type) selected @endif>Service name
                                    | Price: [Price] </option>
                                <option value="4" @if (4 == $settingModel->service_fromat_type) selected @endif> Others
                                </option>
                            </select>
                        </div>
                    </div>

                    <div class="col-lg-12" id="general_custom_list_format_div"
                        @if ($settingModel->service_fromat_type == 4) style="display:block" @else style="display:none" @endif>
                        <div class="py-3">
                            <label for="general_custom_list_format" class="form-label">Custom list format</label>
                            <textarea id="general_custom_list_format" rows="10" name="general_custom_list_format"
                                class="form-control text-gray-800 form-control-solid" placeholder="[service.name] | Min: [service.min] | Max: [service.max] | Price: [service.price]"></textarea>
                        </div>
                    </div>
                    
                    <hr>

                    <div class="col-lg-12">
                        <div class="py-3">
                            <label for="general_recaptcha" class="form-label">Recaptcha</label>
                            <select name="general_recaptcha" id="general_recaptcha"
                                class="form-select form-select-solid text-gray-800">
                                <option value="2" @if (2 == $settingModel->recaptcha) selected @endif>Enabled
                                </option>
                                <option value="1" @if (1 == $settingModel->recaptcha) selected @endif>Disabled
                                </option>
                            </select>
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <div class="py-3">
                            <label for="general_recaptcha_site_key" class="form-label">Recaptcha site key</label>
                            <input type="text" value="{{ old('recaptcha_key', $settingModel->recaptcha_key) }}"
                                name="general_recaptcha_site_key" id="general_recaptcha_site_key"
                                class="form-control text-gray-800" />
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <div class="py-3">
                            <label for="general_recaptcha_secret_key" class="form-label">Recaptcha secret key</label>
                            <input type="text"
                                value="{{ old('recaptcha_secret', $settingModel->recaptcha_secret) }}"
                                name="general_recaptcha_secret_key" id="general_recaptcha_secret_key"
                                class="form-control text-gray-800" />
                        </div>
                    </div>

                    <hr>

                   {{--<div class="col-lg-12">
                        <div class="py-3">
                            <label for="general_i_forgot_my_password" class="form-label">I forgot my password</label>
                            <select name="general_i_forgot_my_password" id="general_i_forgot_my_password"
                                class="form-select form-select-solid text-gray-800">
                                <option value="2" @if (2 == $settingModel->resetpass_page) selected @endif>Enabled
                                </option>
                                <option value="1" @if (1 == $settingModel->resetpass_page) selected @endif>Disabled
                                </option>
                            </select>
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <div class="py-3">
                            <label for="general_send_my_password_to_my_phone" class="form-label">Send My Password To
                                My Phone</label>
                            <select name="general_send_my_password_to_my_phone"
                                id="general_send_my_password_to_my_phone" class="form-select form-select-solid text-gray-800">
                                <option value="2" @if (2 == $settingModel->resetpass_sms) selected @endif>Enabled
                                </option>
                                <option value="1" @if (1 == $settingModel->resetpass_sms) selected @endif>Disabled
                                </option>
                            </select>
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <div class="py-3">
                            <label for="general_send_my_password_to_my_mail" class="form-label">Send My Password To My
                                Mail</label>
                            <select name="general_send_my_password_to_my_mail"
                                id="general_send_my_password_to_my_mail" class="form-select form-select-solid text-gray-800">
                                <option value="2" @if (2 == $settingModel->resetpass_email) selected @endif>Enabled
                                </option>
                                <option value="1" @if (1 == $settingModel->resetpass_email) selected @endif>Disabled
                                </option>
                            </select>
                        </div>
                    </div>--}}
                      

                    <div class="col-lg-12">
                        <div class="py-3">
                            <label for="general_support_system" class="form-label">Ticket system</label>
                            <select name="general_support_system" id="general_support_system"
                                class="form-select form-select-solid text-gray-800">
                                <option value="2" @if (2 == $settingModel->ticket_system) selected @endif>Enabled
                                </option>
                                <option value="1" @if (1 == $settingModel->ticket_system) selected @endif>Disabled
                                </option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="col-lg-12">
                        <div class="py-3">
                            <label for="max_open_tickets" class="form-label">Max pending tickets per user</label>
                            <select name="max_open_tickets" id="max_open_tickets"
                                class="form-select form-select-solid text-gray-800">
                                @for ($i = 1; $i <= 10; $i++)
                                    <option value="{{ $i }}" @if($i == $settingModel->max_open_tickets) selected @endif>
                                        {{ $i }} {{ $i == 1 ? 'Ticket' : 'Tickets' }}
                                    </option>
                                @endfor
                            </select>
                        </div>
                    </div>

                     <hr>

                    <div class="col-lg-12">
                        <div class="py-3">
                            <div class="py-3">
                            <label class="form-label">
                                Signup page
                                <i class="fas fa-info-circle text-black ms-1"
                                   data-bs-toggle="tooltip"
                                   data-bs-placement="top"
                                   data-bs-custom-class="custom-tooltip-black"
                                   title="Allows user signup."></i>
                            </label>
                            <!--<label for="general_registration_page" class="form-label">Signup page</label>-->
                            <select name="general_registration_page" id="general_registration_page"
                                class="form-select form-select-solid text-gray-800">
                                <option value="2" @if (2 == $settingModel->register_page) selected @endif>Enabled
                                </option>
                                <option value="1" @if (1 == $settingModel->register_page) selected @endif>Disabled
                                </option>
                            </select>
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <div class="py-3">
                            <label class="form-label">
                                Service Page (Public)
                                <i class="fas fa-info-circle text-black ms-1"
                                   data-bs-toggle="tooltip"
                                   data-bs-placement="top"
                                   data-bs-custom-class="custom-tooltip-black"
                                   title="Allows user to display services publickly."></i>
                            </label>
                            <!--<label for="general_service_list" class="form-label">Service Page (Public)</label>-->
                            <select name="general_service_list" id="general_service_list"
                                class="form-select form-select-solid text-gray-800">
                                <option value="2" @if (2 == $settingModel->service_list) selected @endif>Enabled for
                                    everyone</option>
                                <option value="1" @if (1 == $settingModel->service_list) selected @endif>Disabled for
                                    everyone</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="col-lg-12">
                        <div class="py-3">
                            <div class="py-3">
                            <label class="form-label">
                                Reset password
                                <i class="fas fa-info-circle text-black ms-1"
                                   data-bs-toggle="tooltip"
                                   data-bs-placement="top"
                                   data-bs-custom-class="custom-tooltip-black"
                                   title="Allows user to reset password by Email."></i>
                            </label>
                            <!--<label for="general_send_my_password_to_my_mail" class="form-label">Reset password</label>-->
                            <select name="general_send_my_password_to_my_mail"
                                id="general_send_my_password_to_my_mail" class="form-select form-select-solid text-gray-800">
                                <option value="2" @if (2 == $settingModel->resetpass_email) selected @endif>Enabled
                                </option>
                                <option value="1" @if (1 == $settingModel->resetpass_email) selected @endif>Disabled
                                </option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="col-lg-12">
                        <div class="py-3">
                            <div class="py-3">
                            <label class="form-label">
                                Terms CheckBox
                                <i class="fas fa-info-circle text-black ms-1"
                                   data-bs-toggle="tooltip"
                                   data-bs-placement="top"
                                   data-bs-custom-class="custom-tooltip-black"
                                   title="User must agree with the terms of service before signup."></i>
                            </label>
                            <!--<label for="register_page_terms" class="form-label">Terms CheckBox</label>-->
                            <select name="register_page_terms" id="register_page_terms"
                                class="form-select form-select-solid text-gray-800">
                                <option value="1" @if($settingModel->register_page_terms == '1') selected @endif>Enabled</option>
                                <option value="0" @if($settingModel->register_page_terms == '0') selected @endif>Disabled</option>
                            </select>
                        </div>
                    </div>


                    {{-- <div class="col-lg-12">
                        <div class="py-3">
                            <label for="general_service_speed_indicator" class="form-label">Service speed
                                indicator</label>
                            <select name="general_service_speed_indicator" id="general_service_speed_indicator"
                                class="form-select form-select-solid text-gray-800">
                                <option value="2" @if ($settingModel->service_speed == 2) selected @endif>Enabled
                                </option>
                                <option value="1" @if ($settingModel->service_speed == 1) selected @endif>Disabled
                                </option>
                            </select>
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <div class="py-3">
                            <label for="general_service_updates_modal" class="form-label">Service updates
                                modal</label>
                            <select name="general_service_updates_modal" id="general_service_updates_modal"
                                class="form-select form-select-solid text-gray-800">
                                <option value="2" @if ($settingModel->service_updates_modal == 2) selected @endif>Enabled
                                </option>
                                <option value="1" @if ($settingModel->service_updates_modal == 1) selected @endif>Disabled
                                </option>
                            </select>
                        </div>
                    </div>--}}

                    
                {{--<div class="col-lg-12">
                            <div class="py-3">
                                <label for="general_header_codes" class="form-label">Header codes</label>
                                <textarea id="general_header_codes" rows="10" name="general_header_codes" class="form-control text-gray-800 form-control-solid" placeholder="<style type=&quot;text/css&quot;>...</style>">
                                    {{ $settingModel->custom_header }}
                                </textarea>
                            </div>
                        </div>--}} 

                {{--<div class="col-lg-12">
                        <div class="py-3">
                            <label for="general_footer_codes" class="form-label">Footer codes</label>
                            <textarea id="general_footer_codes" rows="10" name="general_footer_codes" class="form-control text-gray-800 form-control-solid" placeholder="<script>...</script>">
                            {{ $settingModel->custom_footer }}
                            </textarea>
                        </div>
                    </div>--}} 

                    <div class="col-lg-12">
                        <div class="py-3">
                            <label for="general_service_list" class="form-label">Terms and Policy</label>
                            <textarea type="text" rows="5" name="terms_policy" id="terms_policy"
                                class="form-control text-gray-800 form-control-lg mb-3 mb-lg-0 summernoteBreif">{{ old('terms_policy', isset($settingModel) && isset($settingModel->terms_policy) ? $settingModel->terms_policy : '') }}</textarea>
                        </div>
                    </div>

                    {{-- <div class="col-lg-12">
                        <div class="py-3">
                            <img src="{{ $qrCode }}" alt="QR Code" />
                            <br>
                            <br>
                            <p><strong>Secret Key:</strong> {{ $secret }}</p>
                        </div>
                    </div>--}} 

                    <!-- <div class="col-lg-12">
                        <div class="py-3">
                            <label class="form-label">2FA Set Here</label>
                            <a href="{{url('admin/google2fa/setup')}}">2FA Google Authenticator</a>
                        </div>
                    </div> -->

                    <div class="col-lg-12">
                        <div class="py-3">
                            <div class="mb-10">
                                <button type="submit" class="btn btn-sm btn-primary">
                                    Update Settings
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <!--end::Card body-->
    </div>
    <!-- <div id="kt_app_content_container" class="app-container container-xxl" data-bs-backdrop='static'>
        <div class="p-2"></div>
    </div>
    <style>
        .error {
            display: flex;
            color: red;
            margin-top: 5px;
        }
    </style> -->
@endsection

@section('script')
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.summernoteBreif').summernote({
                height: 200
            });
        });
    </script>
    <script>
        function changeServicesList(val) {
            var a = parseFloat(val);
            if (a == 4) {
                document.getElementById("general_custom_list_format_div").style.display = "block";
            } else {
                document.getElementById("general_custom_list_format_div").style.display = "none";
            }
        }

    </script>
@endsection
