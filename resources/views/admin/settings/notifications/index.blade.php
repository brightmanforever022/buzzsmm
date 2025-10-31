@extends('admin.layouts.app')

@section('style')
<style>
    div#kt_app_toolbar {
        display: none;
    }

    /* Wrapper for email form */
    .form-wrapper {
        max-width: 500px;
        margin: 40px auto;
        padding: 0 15px;
    }

    /* Section wrapper */
    .notification-section {
        max-width: 800px;
        margin: 0 auto 40px;
        padding: 0 15px;
    }

    /* Each row (dark/light adaptive) */
    .notification-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: var(--bs-body-bg) !important;   /* ✅ adapts */
        border-top: 1px solid var(--bs-border-color) !important;
        border-left: 1px solid var(--bs-border-color) !important;
        border-right: 1px solid var(--bs-border-color) !important;
        padding: 12px 16px;
        min-height: 52px;
        gap: 10px;
        flex-wrap: nowrap;
        color: var(--bs-body-color) !important;
    }

    .notification-row:last-child {
        border-bottom: 1px solid var(--bs-border-color) !important;
        border-radius: 0 0 6px 6px;
    }

    .notification-row:first-child {
        border-radius: 6px 6px 0 0;
    }

    .notification-text {
        flex-grow: 1;
        min-width: 0;
        overflow: hidden;
    }

    .notification-title {
        font-size: 14px;
        margin-bottom: 2px;
        color: var(--bs-body-color) !important;
        font-weight: 600;
    }

    .notification-desc {
        font-size: 12px;
        color: var(--bs-gray-600, #6c757d) !important;
        margin: 0;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    /* View button */
    .btn-view {
        font-size: 12px;
        padding: 5px 14px;
        background: var(--bs-body-bg) !important;
        border: 1px solid var(--bs-border-color) !important;
        color: var(--bs-body-color) !important;
        border-radius: 5px;
        white-space: nowrap;
        transition: all 0.25s ease;
    }

    .btn-view:hover {
        background: var(--bs-primary) !important;
        color: #fff !important;
        border-color: var(--bs-primary) !important;
    }

    /* Form labels */
    .form-label {
        font-weight: 500;
        color: var(--bs-body-color) !important;
    }

    /* Input fields */
    .form-control.form-control-solid {
        background-color: var(--bs-body-bg) !important;
        border-color: var(--bs-border-color) !important;
        color: var(--bs-body-color) !important;
    }

    .form-control.form-control-solid:focus {
        border-color: #03a0e0 !important;
        box-shadow: 0 4px 12px rgba(3, 160, 224, 0.25) !important;
    }

    /* Primary button */
    .btn-primary {
        padding: 10px 24px;
        font-size: 15px;
        font-weight: 500;
        border-radius: 6px;
        min-width: 160px;
        transition: background-color 0.3s ease;
    }

    .btn-primary:hover {
        background-color: var(--bs-primary) !important;
        opacity: 0.9;
    }

    /* Responsive */
    @media screen and (max-width: 600px) {
        .notification-section {
            margin-bottom: 30px;
            padding-top: 10px;
        }

        .notification-row {
            flex-direction: row;
            align-items: center;
        }

        .notification-title,
        .notification-desc {
            white-space: normal;
        }

        .btn-view {
            flex-shrink: 0;
        }

        .form-wrapper {
            margin: 20px auto;
            padding: 0 10px;
        }

        .btn-primary {
            width: 100%;
        }
    }

    /* =====================
       Modals (dark support)
       ===================== */
    .modal-content {
        background: var(--bs-body-bg) !important;
        color: var(--bs-body-color) !important;
        border: 1px solid var(--bs-border-color) !important;
        border-radius: 6px;
    }

    .modal-header,
    .modal-footer {
        background: var(--bs-body-bg) !important;
        border-color: var(--bs-border-color) !important;
    }

    .modal-title {
        font-weight: 600;
        color: var(--bs-body-color) !important;
    }
</style>

@endsection

@section('content')
<div class="notification-section">
    <h4 class="mb-3">User Notifications</h4>

    @php
        $notifications = [
            ['id' => 'modalEmailConfirm', 'title' => 'Email confirmation', 'desc' => 'Sent to users for email address confirmation.', 'body' => '<p>Hi John,</p><p>Thank you for registering. Please confirm your email address by clicking the button below:</p><p><a href="#">Confirm Email</a></p>'],
            ['id' => 'modalChangeEmail', 'title' => 'Change email', 'desc' => 'Sent to users for email address change confirmation.', 'body' => '<p>Hello John,</p><p>You requested to change your email. Please confirm by clicking the button below.</p>'],
            ['id' => 'modal2FA', 'title' => 'Two-factor authentication code', 'desc' => 'Sent to users with a 2FA code when they sign in.', 'body' => '<p>Your 2FA code is: <strong>829143</strong></p>'],
            ['id' => 'modalForgotPassword', 'title' => 'Forgot password', 'desc' => 'Sent to users when they request a password reset.', 'body' => '<p>Hi,</p><p>Click the link below to reset your password:</p><p><a href="#">Reset Password</a></p>'],
            ['id' => 'modalApiChanged', 'title' => 'API key changed', 'desc' => 'Sent to users when their API key is changed.', 'body' => '<p>Hello,</p><p>Your API key has been changed for security reasons.</p>'],
            ['id' => 'modalUserNewMessage', 'title' => 'New message', 'desc' => 'Sent to users when they receive a new message.', 'body' => '<p>Hello,</p><p>You have received a new message. Please check your inbox.</p>'],
        ];
    @endphp

    @foreach($notifications as $note)
        <div class="notification-row">
            <div class="notification-text">
                <div class="notification-title">{{ $note['title'] }}</div>
                <div class="notification-desc">{{ $note['desc'] }}</div>
            </div>
            <button class="btn btn-view" data-bs-toggle="modal" data-bs-target="#{{ $note['id'] }}">View</button>
        </div>
    @endforeach
</div>

<div class="notification-section">
    <h4 class="mb-3">Staff Notifications</h4>

    @php
        $staffNotifications = [
            ['id' => 'modalPaymentReceived', 'title' => 'Payment received', 'desc' => 'Sent to staff when a user adds funds automatically.', 'body' => '<p>Hello,</p><p>A user has successfully added funds to their account.</p>'],
            ['id' => 'modalManualOrders', 'title' => 'New manual orders', 'desc' => 'Periodically sent to staff if new manual orders are received.', 'body' => '<p>Hello,</p><p>New manual orders have been submitted and require processing.</p>'],
            ['id' => 'modalFailOrders', 'title' => 'Fail orders', 'desc' => 'Periodically sent to staff if some orders got the Fail status.', 'body' => '<p>Attention,</p><p>The following orders have failed and require review.</p>'],
            ['id' => 'modalNewMessagesStaff', 'title' => 'New messages', 'desc' => 'Periodically sent to staff if new messages are received.', 'body' => '<p>You have received new support messages.</p>'],
            ['id' => 'modalProviderLowBalance', 'title' => 'Provider low balance', 'desc' => 'Sent to staff when provider balance goes below the set limit.<br><strong>Note:</strong> The notification email will contain the provider URL.', 'body' => '<p>Warning,</p><p>The provider balance is low. Please check the provider dashboard at <a href="#">https://provider-url.com</a>.</p>'],
        ];
    @endphp

    @foreach($staffNotifications as $note)
        <div class="notification-row">
            <div class="notification-text">
                <div class="notification-title">{{ $note['title'] }}</div>
                <div class="notification-desc">{!! $note['desc'] !!}</div>
            </div>
            <button class="btn btn-view" data-bs-toggle="modal" data-bs-target="#{{ $note['id'] }}">View</button>
        </div>
    @endforeach
</div>

<!-- Email Update Form -->
<div class="container-fluid">
    <div class="form-wrapper">
        <h4 class="mb-4">Emails</h4>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <form action="{{ route('admin.updateNotificationsSetting') }}" method="POST">
            @csrf
            @method('POST')
            <div class="mb-3">
                <label for="admin_mail" class="form-label">Admin</label>
                <input type="email"
                       name="admin_mail"
                       id="admin_mail"
                       value="{{ old('admin_mail', $settingModel->admin_mail) }}"
                       class="form-control form-control-lg form-control-solid"
                       placeholder="Enter admin email"
                       required>
            </div>
            <div class="text-center mt-3">
                <button type="submit" class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Popups -->
@foreach(array_merge($notifications, $staffNotifications) as $note)
<div class="modal fade" id="{{ $note['id'] }}" tabindex="-1" aria-labelledby="{{ $note['id'] }}Label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ $note['title'] }} Template</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                {!! $note['body'] !!}
                <p style="margin-top: 20px;">Regards,<br>Team Support</p>
            </div>
        </div>
    </div>
</div>
@endforeach
@endsection

@section('script')
<!-- No additional scripts needed -->
@endsection
