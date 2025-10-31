<div class="edit_user_errors"></div>
<div class="edit_user_success"></div>
<div class="modal fade" id="editUser" tabindex="-1" role="dialog" aria-labelledby="editUserTitle" aria-hidden="true" data-bs-backdrop='static'>
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form action="{{ route('admin.manager.update') }}" method="POST" id="editUserForm">
                <div class="modal-header">
                    <h2>Edit Manager</h2>
                    <div class="btn btn-sm btn-icon btn-active-color-primary" data-dismiss="modal" aria-label="Close">
                        <!--begin::Svg Icon | path: icons/duotune/arrows/arr061.svg-->
                        <span class="svg-icon svg-icon-1">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1" transform="rotate(-45 6 17.3137)" fill="currentColor" />
                                <rect x="7.41422" y="6" width="16" height="2" rx="1" transform="rotate(45 7.41422 6)" fill="currentColor" />
                            </svg>
                        </span>
                        <!--end::Svg Icon-->
                    </div>
                </div>
                <div class=" py-lg-10 px-lg-10">
                    <div class="form-group">
                        <label class="form-group__service-name">Name</label>
                        <input type="hidden" name="id" id="managerId">
                        <input type="text" class="form-control" required id="managerName" name="name" value="">
                    </div>
                    <div class="form-group">
                        <label>E-mail</label>
                        <input type="text" name="email" value="" required id="managerEmail" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Username</label>
                        <p id="managerUsername"></p>
                    </div>
                    <div class="service-mode__block">
                        <div class="form-group">
                            <label>Manager Access</label>
                            <div class="form-group">
                                <label class="checkbox-inline">
                                    <input type="checkbox" class="access" name="manager_access[dashboard]" id="managerDashboard" value="1"> Dashboard
                                </label>
                                <hr>
                                <label class="checkbox-inline">
                                    <input type="checkbox" class="access" name="manager_access[user]" id="managerUser" value="1"> User
                                </label>
                                <br>
                                <label class="checkbox-inline">
                                    <input type="checkbox" class="access" name="manager_access[user_add_user]" id="managerUserAddUser" value="1"> Add User
                                </label>
                                <label class="checkbox-inline">
                                    <input type="checkbox" class="access" name="manager_access[user_export_user]" id="managerUserExportUser" value="1"> Export User
                                </label>
                                <label class="checkbox-inline">
                                    <input type="checkbox" class="access" name="manager_access[user_send_broadcast]" id="managerUserSendBroadcast" value="1"> Send Broadcast
                                </label>
                                <hr>
                                <label class="checkbox-inline">
                                    <input type="checkbox" class="access" name="manager_access[orders]" value="1" id="managerOrders"> Orders
                                </label>
                                <br>
                                <label class="checkbox-inline">
                                    <input type="checkbox" class="access" name="manager_access[orders_all_orders]" value="1" id="managerOrdersAllOrders"> All Orders
                                </label>
                                <label class="checkbox-inline">
                                    <input type="checkbox" class="access" name="manager_access[orders_subscriptions]" value="1" id="managerOrdersSubscriptions"> Subscriptions
                                </label>
                                <label class="checkbox-inline">
                                    <input type="checkbox" class="access" name="manager_access[orders_dripfeeds]" value="1" id="managerOrdersDripfeeds"> Deepfeeds
                                </label>
                                <label class="checkbox-inline">
                                    <input type="checkbox" class="access" name="manager_access[orders_refills]" value="1" id="managerOrdersRefills"> Refills
                                </label>
                                <hr>
                                <label class="checkbox-inline">
                                    <input type="checkbox" class="access" name="manager_access[services]" value="1" id="managerServices"> Services
                                </label>
                                <br>
                                <label class="checkbox-inline">
                                    <input type="checkbox" class="access" name="manager_access[services_add_services]" value="1" id="managerServicesAddServices"> Add Services
                                </label>
                                <label class="checkbox-inline">
                                    <input type="checkbox" class="access" name="manager_access[services_add_subscription]" value="1" id="managerServicesAddSubscription"> Add Subscription
                                </label>
                                <label class="checkbox-inline">
                                    <input type="checkbox" class="access" name="manager_access[services_add_category]" value="1" id="managerServicesAddCategory"> Add Category
                                </label>
                                <label class="checkbox-inline">
                                    <input type="checkbox" class="access" name="manager_access[services_import_service]" value="1" id="managerServicesImportService"> Import Service
                                </label>
                                <hr><label class="checkbox-inline">
                                    <input type="checkbox" class="access" name="manager_access[payments]" value="1" id="managerPayments"> Payments
                                </label>
                                <br><label class="checkbox-inline">
                                    <input type="checkbox" class="access" name="manager_access[payments_add_payments]" value="1" id="managerPaymentsAddPayments"> Add Payments
                                </label>
                                <hr>
                                <label class="checkbox-inline">
                                    <input type="checkbox" class="access" name="manager_access[tickets]" value="1" id="managerTickets"> Tickets
                                </label>
                                <br>
                                <label class="checkbox-inline">
                                    <input type="checkbox" class="access" name="manager_access[tickets_add_tickets]" value="1" id="managerTicketsAddTickets"> Add Tickets
                                </label>
                                <hr>
                                <label class="checkbox-inline">
                                    <input type="checkbox" class="access" name="manager_access[additionals]" value="1" id="managerAdditionals"> Additionals
                                </label>
                                <br>
                                <label class="checkbox-inline">
                                    <input type="checkbox" class="access" name="manager_access[additionals_reports]" value="1" id="managerAdditionalsReports"> Reports
                                </label>
                                <label class="checkbox-inline">
                                    <input type="checkbox" class="access" name="manager_access[additionals_bulk_tasks]" value="1" id="managerAdditionalsBulkTasks"> Bulk Tasks
                                </label>
                                <label class="checkbox-inline">
                                    <input type="checkbox" class="access" name="manager_access[additionals_affiliates]" value="1" id="managerAdditionalsAffiliates"> Affiliates
                                </label>
                                <label class="checkbox-inline">
                                    <input type="checkbox" class="access" name="manager_access[additionals_child_panels]" value="1" id="managerAdditionalsChildPanels"> Child Panels
                                </label>
                                <hr>
                                <label class="checkbox-inline">
                                    <input type="checkbox" class="access" name="manager_access[appearance]" value="1" id="managerAppearance"> Appearance
                                </label>
                                <br>
                                <label class="checkbox-inline">
                                    <input type="checkbox" class="access" name="manager_access[appearance_integrations]" value="1" id="managerAppearanceIntegrations"> Integrations
                                </label>
                                <label class="checkbox-inline">
                                    <input type="checkbox" class="access" name="manager_access[appearance_files]" value="1" id="managerAppearanceFiles"> Files
                                </label>
                                <label class="checkbox-inline">
                                    <input type="checkbox" class="access" name="manager_access[appearance_pages]" value="1" id="managerAppearancePages"> Pages
                                </label>
                                <label class="checkbox-inline">
                                    <input type="checkbox" class="access" name="manager_access[appearance_notices]" value="1" id="managerAppearanceNotices"> Notices
                                </label>
                                <label class="checkbox-inline">
                                    <input type="checkbox" class="access" name="manager_access[appearance_blog]" value="1" id="managerAppearanceBlog"> Blog
                                </label>
                                <hr>
                                <label class="checkbox-inline">
                                    <input type="checkbox" class="access" name="manager_access[settings]" value="1" id="managerSettings"> Settings
                                </label>
                                <br>
                                <label class="checkbox-inline">
                                    <input type="checkbox" class="access" name="manager_access[settings_general]" value="1" id="managerSettingsGeneral"> General
                                </label>
                                <label class="checkbox-inline">
                                    <input type="checkbox" class="access" name="manager_access[settings_currency]" value="1" id="managerSettingsCurrency"> Currency
                                </label>
                                <label class="checkbox-inline">
                                    <input type="checkbox" class="access" name="manager_access[settings_seo]" value="1" id="managerSettingsSeo"> SEO
                                </label>
                                <label class="checkbox-inline">
                                    <input type="checkbox" class="access" name="manager_access[settings_payment_method]" value="1" id="managerSettingsPaymentMethod"> Payment Method
                                </label>
                                <label class="checkbox-inline">
                                    <input type="checkbox" class="access" name="manager_access[settings_bonuses]" value="1" id="managerSettingsBonuses"> Bounses
                                </label>
                                <label class="checkbox-inline">
                                    <input type="checkbox" class="access" name="manager_access[settings_providers]" value="1" id="managerSettingsProviders"> Providers
                                </label>
                                <label class="checkbox-inline">
                                    <input type="checkbox" class="access" name="manager_access[settings_notifications]" value="1" id="managerSettingsNotifications"> Notifications
                                </label>
                                <label class="checkbox-inline">
                                    <input type="checkbox" class="access" name="manager_access[settings_ticket_settings]" value="1" id="managerSettingsTicketSettings"> Ticket Settings
                                </label>
                                <label class="checkbox-inline">
                                    <input type="checkbox" class="access" name="manager_access[settings_page_settings]" value="1" id="managerSettingsPageSettings"> Page Settings
                                </label>
                                <label class="checkbox-inline">
                                    <input type="checkbox" class="access" name="manager_access[settings_affiliate]" value="1" id="managerSettingsAffiliate"> affiliate
                                </label>
                                <label class="checkbox-inline">
                                    <input type="checkbox" class="access" name="manager_access[settings_child_panel]" value="1" id="managerSettingsChildPanel"> Child Panel
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-dark">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
