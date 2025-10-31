<div class="modal fade" id="kt_modal_create_user" tabindex="-1" aria-hidden="true" role="dialog" data-bs-backdrop='static'>
    <!--begin::Modal dialog-->
    <div class="modal-dialog modal-dialog-centered mw-500px">
        <!--begin::Modal content-->
        <div class="modal-content">
            <!--begin::Modal header-->
            <div class="modal-header">
                <!--begin::Modal title-->
                <h2>Create User</h2>
                <!--end::Modal title-->
                <!--begin::Close-->
                <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                    <!--begin::Svg Icon | path: icons/duotune/arrows/arr061.svg-->
                    <span class="svg-icon svg-icon-1">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1"
                                transform="rotate(-45 6 17.3137)" fill="currentColor" />
                            <rect x="7.41422" y="6" width="16" height="2" rx="1"
                                transform="rotate(45 7.41422 6)" fill="currentColor" />
                        </svg>
                    </span>
                    <!--end::Svg Icon-->
                </div>
                <!--end::Close-->
            </div>
            <!--end::Modal header-->
            <!--begin::Modal body-->
            <div class="create_user_errors"></div>
            <div class="create_user_success"></div>
            <form class="form" action="{{ route('admin.users.create') }}" method="post" id="createUserForm"
                data-xhr="true">
                <div class="modal-body">
                    <div class="form-group mb-4">
                        <label class="form-group__service-name"><b>Name</b></label>
                        <input type="text" class="form-control" name="name" value="">
                    </div>
                    <div class="form-group mb-4">
                        <label class="form-group__service-name"><b>E-mail</b></label>
                        <input type="text" name="email" value="" class="form-control">
                    </div>
                    <div class="form-group mb-4">
                        <label class="form-group__service-name"><b>Username</b></label>
                        <input type="text" name="username" class="form-control" value="">
                    </div>
                    <div class="form-group mb-4">
                        <label class="form-group__service-name"><b>Password</b></label>
                        <div class="input-group">
                            <input type="text" class="form-control" name="password" value=""
                                id="user_password">
                            <span class="input-group-btn">
                                <button class="btn btn-default" onclick="UserPassword('user_password')"
                                    type="button">
                                    <span class="fa fa-random" data-toggle="tooltip" data-placement="bottom"
                                        title="" aria-hidden="true"
                                        data-original-title="Create password"></span></button>
                            </span>
                        </div>
                    </div>
                    <div class="form-group mb-4">
                        <label class="form-group__service-name"><b>Phone</b></label>
                        <input type="text" name="telephone" class="form-control" value="">
                    </div>
                    <!-- <div class="service-mode__block">
                        <div class="form-group mb-4">
                            <label><b>Debt status</b></label>
                            <select class="form-control" id="debit_create_user" name="balance_type">
                                <option value="2">Can not make a debt</option>
                                <option value="1">Can make a debt</option>
                            </select>
                        </div>
                    </div> -->
                    <!--<div class="form-group mb-4" id="debit_limit_create_user" style="display: none;">-->
                    <!--    <label>Debit Limit</label>-->
                    <!--    <input type="text" name="debit_limit" class="form-control" value="">-->
                    <!--</div>-->
                    <!--<div class="service-mode__block">-->
                    <!--    <div class="form-group mb-4">-->
                    <!--        <label>SMS Verification</label>-->
                    <!--        <select class="form-control" name="tel_type">-->
                    <!--            <option value="1">Unverified</option>-->
                    <!--            <option value="2">Verified</option>-->
                    <!--        </select>-->
                    <!--    </div>-->
                    <!--</div>-->
                    <!--<div class="service-mode__block">-->
                    <!--    <div class="form-group mb-4">-->
                    <!--        <label>E-mail Verification</label>-->
                    <!--        <select class="form-control" name="email_type">-->
                    <!--            <option value="1">Unverified</option>-->
                    <!--            <option value="2">Verified</option>-->
                    <!--        </select>-->
                    <!--    </div>-->
                    <!--</div>-->
                    <div class="service-mode__block">
                        <div class="form-group mb-4 inline-text">
                            <label class="form-group__service-name"><b>Payment Methods</b></label>
                            <div class="form-group mb-4 mt-4">
                                <div class="row">
                                    @if (!empty($payment_methods))
                                        @foreach ($payment_methods as $payment_method)
                                        <!-- <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                            <label class="switch">
                                                <input type="checkbox" class="access" name="methods[{{ $payment_method->method_get }}]" value="1" checked>
                                                <span class="slider round"></span>
                                            </label>
                                            <span> {{ $payment_method->method_name }} [ Min : 1 ]</span>
                                        </div> -->
                                        <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                                            <label class="checkbox-inline">
                                                <input type="checkbox" class="access" name="methods[{{ $payment_method->method_get }}]" value="1" checked> {{ $payment_method->method_name }} [ Min :
                                                {{ $payment_method->method_min }} ]
                                            </label>
                                        </div>
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Create</button>
                </div>
            </form>
            <!--end::Modal body-->
        </div>
        <!--end::Modal content-->
    </div>
    <!--end::Modal dialog-->
</div>
