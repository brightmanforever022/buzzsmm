<!DOCTYPE html>
<html lang="en">
<head>
    <title>{{ env('APP_NAME') }}</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="shortcut icon" href="{{ asset('assets/admin/media/logos/Untitled.png') }}" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" />
    <link href="{{ asset('assets/admin/plugins/global/plugins.bundle.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/admin/css/style.bundle.css') }}" rel="stylesheet" />
</head>
<body id="kt_body" class="app-blank">
<div class="d-flex flex-column flex-root" id="kt_app_root">
    <div class="d-flex flex-column flex-lg-row flex-column-fluid">
        <div class="d-flex flex-column flex-lg-row-fluid w-lg-50 p-10 order-2 order-lg-1">
            <div class="d-flex flex-center flex-column flex-lg-row-fluid">
                <div class="w-lg-500px p-10">
                    <div class="login_errors"></div>
                    <div class="login_success"></div>

                    {{-- Login Form --}}
                    <form method="post" id="loginForm">
                        @csrf
                        <div class="fv-row mb-8">
                            <input type="text" placeholder="Email" name="email" class="form-control bg-transparent" required />
                        </div>
                        <div class="fv-row mb-3">
                            <input type="password" placeholder="Password" name="password" class="form-control bg-transparent" required minlength="6" />
                        </div>
                        <div class="d-grid mb-10">
                            <button type="submit" id="kt_sign_in_submit" class="btn btn-primary">
                                <span class="indicator-label">Sign In</span>
                                <span class="indicator-progress">Please wait... <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                            </button>
                        </div>
                    </form>

                    {{-- OTP Form --}}
                    <div id="otpFormWrapper" class="d-none">
                        <form id="otpForm">
                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                            <div class="mb-4">
                                <input type="text" name="otp" maxlength="6" class="form-control" placeholder="Enter OTP" required />
                            </div>
                            <div class="d-grid mb-2">
                                <button type="submit" class="btn btn-success">Verify OTP</button>
                            </div>
                            <div class="otp_errors"></div>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

{{-- Scripts --}}
<script src="{{ asset('assets/admin/plugins/global/plugins.bundle.js') }}"></script>
<script src="{{ asset('assets/admin/js/scripts.bundle.js') }}"></script>
<script src="{{ asset('assets/js/jquery.validate.min.js') }}"></script>
<script src="{{ asset('assets/js/additional-methods.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/gasparesganga-jquery-loading-overlay@2.1.7/dist/loadingoverlay.min.js"></script>

<script>
    let otpTimer;

    function startOtpTimeout() {
        const startTime = new Date().getTime();
        sessionStorage.setItem('otp_start', startTime);

        otpTimer = setTimeout(() => {
            sessionStorage.removeItem('otp_start');
            window.location.href = "{{ route('admin.login') }}";
        }, 4 * 60 * 1000); // 4 minutes
    }

    $(document).ready(function () {
        $.LoadingOverlaySetup({ size: '30', maxSize: '30', minSize: '30' });

        // Restore OTP screen on refresh
        const otpStart = sessionStorage.getItem('otp_start');
        if (otpStart) {
            const now = new Date().getTime();
            const diff = now - otpStart;
            if (diff < 4 * 60 * 1000) {
                $('#loginForm').hide();
                $('#otpFormWrapper').removeClass('d-none');
                otpTimer = setTimeout(() => {
                    sessionStorage.removeItem('otp_start');
                    window.location.href = "{{ route('admin.login') }}";
                }, 4 * 60 * 1000 - diff);
            } else {
                sessionStorage.removeItem('otp_start');
            }
        }

        // Prevent back navigation on OTP screen
        if (otpStart) {
            history.pushState(null, null, location.href);
            window.onpopstate = function () {
                history.go(1);
            };
        }

        // Login Submit
        $("#loginForm").validate({
            rules: {
                email: { required: true },
                password: { required: true, minlength: 6 }
            },
            submitHandler: function (form, event) {
                event.preventDefault();
                $.LoadingOverlay("show");
                $('.login_errors').html('');
                var formData = new FormData(form);

                $.ajax({
                    type: 'POST',
                    url: "{{ route('admin.login_post') }}",
                    data: formData,
                    dataType: 'JSON',
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (data) {
                        $.LoadingOverlay("hide");

                        if (data.status === 0) {
                            $('.login_errors').html('<div class="alert alert-danger">' + data.message + '</div>');
                            if (data.csrf_token) {
                                $('meta[name="csrf-token"]').attr('content', data.csrf_token);
                                $('#loginForm input[name="_token"]').val(data.csrf_token);
                                $('#otpForm input[name="_token"]').val(data.csrf_token);
                            }
                        } else if (data.status === 1) {
                            sessionStorage.removeItem('otp_start');
                            window.location.href = data.redirect;
                        } else if (data.status === 2) {
                            $('#loginForm').hide();
                            $('#otpFormWrapper').removeClass('d-none');
                            startOtpTimeout();
                        }
                    },
                    error: function () {
                        $.LoadingOverlay("hide");
                        $('.login_errors').html('<div class="alert alert-danger">Something went wrong. Please try again.</div>');
                    }
                });
            }
        });

        // OTP Submit
        $('#otpForm').on('submit', function (e) {
            e.preventDefault();
            $('.otp_errors').html('');
            $.LoadingOverlay("show");

            $.ajax({
                url: "{{ route('admin.verifyOtpPost') }}",
                type: 'POST',
                data: $('#otpForm').serialize(),
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (res) {
                    $.LoadingOverlay("hide");
                    if (res.redirect) {
                        clearTimeout(otpTimer);
                        sessionStorage.removeItem('otp_start');
                        window.location.href = res.redirect;
                    }
                },
             error: function (err) {
                    $.LoadingOverlay("hide");
                
                    if (err.status === 419) {
                        $('.otp_errors').html('<div class="alert alert-danger">Session expired. Please login again.</div>');
                        setTimeout(() => {
                            window.location.href = "{{ route('admin.login') }}";
                        }, 3000);
                    }
                
                
                    if (err.status === 422 && err.responseJSON && err.responseJSON.message) {
                        $('.otp_errors').html('<div class="alert alert-danger">' + err.responseJSON.message + '</div>');
                    } else if (err.responseJSON && err.responseJSON.message) {
                        $('.otp_errors').html('<div class="alert alert-danger">' + err.responseJSON.message + '</div>');
                    } else {
                        $('.otp_errors').html('<div class="alert alert-danger">Something went wrong. Please try again.</div>');
                    }
                
                    setTimeout(() => {
                        $('.otp_errors').html('');
                    }, 4000);
                }
            });
        });
    });
</script>
</body>
</html>
