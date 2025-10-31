<div class="modal fade" id="kt_modal_create_user" tabindex="-1" aria-hidden="true" data-bs-backdrop='static'>
    <!--begin::Modal dialog-->
    <div class="modal-dialog modal-dialog-centered mw-900px">
        <!--begin::Modal content-->
        <div class="modal-content">
            <!--begin::Modal header-->
            <div class="modal-header">
                <!--begin::Modal title-->
                <h2>Create Manager</h2>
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
            <div class="modal-body py-lg-10 px-lg-10">
                <div class="create_user_errors"></div>
                <div class="create_user_success"></div>
                <form class="form" action="{{ route('admin.manager.create') }}" method="POST" id="createUserForm"
                    data-xhr="true">
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="form-group__service-name">Name</label>
                            <input type="text" class="form-control" required name="name" value="">
                        </div>
                        <div class="form-group">
                            <label>E-mail</label>
                            <input type="text" name="email" value="" required class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Username</label>
                            <input type="text" name="username" required class="form-control" value="">
                        </div>
                        <div class="form-group">
                            <label>Password</label>
                            <div class="input-group">
                                <input type="text" class="form-control" required name="password" value=""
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
                        <div class="service-mode__block">
                            <div class="form-group">
                                <label>Manager Access</label>
                                <div class="form-group">
                                <label class="checkbox-inline">
                                                <input type="checkbox" class="access"
                                                    name="manager_access[dashboard]" value="1"
                                                    > Dashboard
                                            </label>
                                            <hr>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" class="access"
                                                    name="manager_access[user]" value="1"
                                                    > User
                                            </label>
                                            <br>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" class="access"
                                                    name="manager_access[user_add_user]" value="1"
                                                    > Add User
                                            </label>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" class="access"
                                                    name="manager_access[user_export_user]" value="1"
                                                    > Export User
                                            </label>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" class="access"
                                                    name="manager_access[user_send_broadcast]" value="1"
                                                    > Send Broadcast
                                            </label>
                                            <hr>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" class="access"
                                                    name="manager_access[orders]" value="1"
                                                    > Orders
                                            </label>
                                            <br>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" class="access"
                                                    name="manager_access[orders_all_orders]" value="1"
                                                    > All Orders
                                            </label>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" class="access"
                                                    name="manager_access[orders_subscriptions]" value="1"
                                                    > Subscriptions
                                            </label>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" class="access"
                                                    name="manager_access[orders_dripfeeds]" value="1"
                                                    > Deepfeeds
                                            </label>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" class="access"
                                                    name="manager_access[orders_refills]" value="1"
                                                    > Refills
                                            </label>
                                            <hr>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" class="access"
                                                    name="manager_access[services]" value="1"
                                                    > Services
                                            </label>
                                            <br>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" class="access"
                                                    name="manager_access[services_add_services]" value="1"
                                                    > Add Services
                                            </label>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" class="access"
                                                    name="manager_access[services_add_subscription]" value="1"
                                                    > Add Subscription
                                            </label>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" class="access"
                                                    name="manager_access[services_add_category]" value="1"
                                                    > Add Category
                                            </label>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" class="access"
                                                    name="manager_access[services_import_service]" value="1"
                                                    > Import Service
                                            </label>
                                            <hr><label class="checkbox-inline">
                                                <input type="checkbox" class="access"
                                                    name="manager_access[payments]" value="1"
                                                    > Payments
                                            </label>
                                            <br><label class="checkbox-inline">
                                                <input type="checkbox" class="access"
                                                    name="manager_access[payments_add_payments]" value="1"
                                                    > Add Payments
                                            </label>
                                            <hr>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" class="access"
                                                    name="manager_access[tickets]" value="1"
                                                    > Tickets
                                            </label>
                                            <br>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" class="access"
                                                    name="manager_access[tickets_add_tickets]" value="1"
                                                    > Add Tickets
                                            </label>
                                            <hr>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" class="access"
                                                    name="manager_access[additionals]" value="1"
                                                    > Additionals
                                            </label>
                                            <br>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" class="access"
                                                    name="manager_access[additionals_reports]" value="1"
                                                    > Reports
                                            </label>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" class="access"
                                                    name="manager_access[additionals_bulk_tasks]" value="1"
                                                    > Bulk Tasks
                                            </label>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" class="access"
                                                    name="manager_access[additionals_affiliates]" value="1"
                                                    > Affiliates
                                            </label>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" class="access"
                                                    name="manager_access[additionals_child_panels]" value="1"
                                                    > Child Panels
                                            </label>
                                            <hr>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" class="access"
                                                    name="manager_access[appearance]" value="1"
                                                    > Appearance
                                            </label>
                                            <br>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" class="access"
                                                    name="manager_access[appearance_integrations]" value="1"
                                                    > Integrations
                                            </label>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" class="access"
                                                    name="manager_access[appearance_files]" value="1"
                                                    > Files
                                            </label>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" class="access"
                                                    name="manager_access[appearance_pages]" value="1"
                                                    > Pages
                                            </label>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" class="access"
                                                    name="manager_access[appearance_notices]" value="1"
                                                    > Notices
                                            </label>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" class="access"
                                                    name="manager_access[appearance_blog]" value="1"
                                                    > Blog
                                            </label>
                                            <hr>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" class="access"
                                                    name="manager_access[settings]" value="1"
                                                    > Settings
                                            </label>
                                            <br>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" class="access"
                                                    name="manager_access[settings_general]" value="1"
                                                    > General
                                            </label>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" class="access"
                                                    name="manager_access[settings_currency]" value="1"
                                                    > Currency
                                            </label>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" class="access"
                                                    name="manager_access[settings_seo]" value="1"
                                                    > SEO
                                            </label>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" class="access"
                                                    name="manager_access[settings_payment_method]" value="1"
                                                    > Payment Method
                                            </label>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" class="access"
                                                    name="manager_access[settings_bonuses]" value="1"
                                                    > Bounses
                                            </label>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" class="access"
                                                    name="manager_access[settings_providers]" value="1"
                                                    > Providers
                                            </label>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" class="access"
                                                    name="manager_access[settings_notifications]" value="1"
                                                    > Notifications
                                            </label>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" class="access"
                                                    name="manager_access[settings_ticket_settings]" value="1"
                                                    > Ticket Settings
                                            </label>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" class="access"
                                                    name="manager_access[settings_page_settings]" value="1"
                                                    > Page Settings
                                            </label>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" class="access"
                                                    name="manager_access[settings_affiliate]" value="1"
                                                    > affiliate
                                            </label>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" class="access"
                                                    name="manager_access[settings_child_panel]" value="1"
                                                    > Child Panel
                                            </label>
                                    <!-- @if (!empty($payment_methods))
                                        @foreach ($payment_methods as $payment_method)
                                            <label class="checkbox-inline">
                                                <input type="checkbox" class="access"
                                                    name="methods[{{ $payment_method->method_get }}]" value="1"
                                                    checked> {{ $payment_method->method_name }} [ Min :
                                                {{ $payment_method->method_min }} ]
                                            </label>
                                        @endforeach
                                    @endif -->
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-dark">Create</button>
                    </div>
                </form>
            </div>
            <!--end::Modal body-->
        </div>
        <!--end::Modal content-->
    </div>
    <!--end::Modal dialog-->
</div>
