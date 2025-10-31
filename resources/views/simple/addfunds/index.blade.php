@extends('layouts.app')
@section('style')
<style>
    .card .card-header,
    .card .card-body {
        padding: 10px;
    }

    .card-title {
        margin-right: 0px !important;
    }

    div#kt_app_content_container {
        padding: 10px !important;
    }
</style>
@endsection
@section('content')
<!--begin::Content wrapper-->
<div class="d-flex flex-column flex-column-fluid">
    <!--begin::Content-->
    <div id="kt_content_container" class="container">
        @if (isset($pageContent) &&
        !is_null($pageContent) &&
        ($pageContent->content_place == 'both' || $pageContent->content_place == 'top'))
        <div class="mx-auto my-4 well">
            {!! $pageContent->page_content_top !!}
        </div>
        @endif
        <div class="card mt-5">
            <div class="card-header border-0">
                <h3 class="card-title align-items-start flex-column">
                    <span class="card-label fw-bolder fs-3 mb-1">Add Funds</span>
                </h3>
            </div>
            <div class="card-body py-3">
                @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
                @endif
                @if (session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
                @endif
                <ul class="nav nav-tabs nav-line-tabs mb-5 fs-6">
                    <li class="nav-item">
                        <a class="nav-link active" data-bs-toggle="tab" href="#kt_tab_pane_1">Add Funds</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_2">Transactions</a>
                    </li>
                </ul>
                <div class="tab-content" id="myTabContent">
                    <div class="tab-pane fade show active" id="kt_tab_pane_1" role="tabpanel">
                    <div class="col-lg-12" id="stripe_card_element" style="display: none;">
                        <div class="py-3">
                            <label for="card-element" class="form-label">Credit or Debit Card</label>
                            <div id="card-element"></div> 
                        </div>
                    </div>

                        <form class="kt-form" action="{{ route('addfunds.makePayment') }}" name="payment_form" id="profile_form" method="POST">
                            @csrf
                            @method('POST')
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="py-3">
                                        <label for="category" class="form-label">Payment Method</label>
                                        <select name="payment_type" class="form-control" id="payment_type" required onchange="fun_paytmqr();">
                                            <option value="">Select Payment Method</option>
                                            @foreach ($paymentsList as $payment)
                                            <option value="{{ $payment->method_name }}"
                                                data-content="{{ $payment->method_name }}">
                                                {{ $payment->method_name }}
                                            </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-12" id="payTM_qr_orderID" style="display: none;">
                                    <div class="py-3">
                                        <label for="orderid" class="form-label">Order ID</label>
                                        <input type="text" name="order_id" class="form-control">
                                    </div>
                                </div>
                                <div class="col-lg-12" id="responseMessage" style="display: none;">
                                </div>
                                <div class="col-lg-12" id="amount">
                                    <div class="py-3">
                                        <label for="amount" class="form-label">Amount</label>
                                        <input type="number" name="payment_amount" id="payment_amount" class="form-control">
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="py-3">
                                        <div class="mb-10">
                                            <button type="submit" class="btn btn-sm btn-warning">
                                                Submit
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="tab-pane fade" id="kt_tab_pane_2" role="tabpanel">
                        <table class="table table-bordered">
                            <thead>
                                <tr class="fw-bold fs-6 text-gray-800">
                                    <th>#</th>
                                    <th>Date</th>
                                    <th>Method</th>
                                    <th>Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if (!empty($transactions))
                                @foreach ($transactions as $transaction)


                                <tr>
                                    <td>{{ $transaction->payment_id }}</td>
                                    <td>{{ $transaction->payment_create_date }}</td>
                                    <td>{{ $transaction->method_name }}</td>
                                    <td>
                                        @php
                                        $currentCurrency = current_currency();

                                        if($currentCurrency->currency_get != "USD"){
                                        $transaction->payment_amount = round($transaction->payment_amount * $currency_detail->currency_value,4);
                                        } else {
                                        $transaction->payment_amount = round($transaction->payment_amount,4);
                                        }
                                        @endphp
                                        {{ $transaction->payment_amount }}
                                    </td>
                                </tr>
                                @endforeach
                                @endif

                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
        @if (isset($pageContent->page_content_bottom) && isset($pageContent) && ($pageContent->content_place == 'both' || $pageContent->content_place == 'bottom'))
        <div class="mx-auto my-4 well">
            {!! $pageContent->page_content_bottom !!}
        </div>
        @endif
    </div>
    <!--end::Content-->
</div>
<!--end::Content wrapper-->
<!--begin::Footer-->
@include('layouts.footer')
<!--end::Footer-->
@endsection
@section('script')
<script src="https://js.stripe.com/v3/"></script>
<script async src="https://pay.google.com/gp/p/js/pay.js"></script>
<script type="text/javascript" src="https://cdn.omise.co/omise.js"></script>
<script src="https://sdk.cashfree.com/js/v3/cashfree.js"></script>

<script>
    $(document).ready(function() {
        $('select#category').on('change', function() {
            getServiceByCategoryId(this.value);
        });

        $('select#neworder_services').on('change', function() {
            getServiceDetailsById(this.value);
        });
        getServiceByCategoryId($('select#category').val());
    });

    function getServiceByCategoryId(categoryId) {
        var data = new FormData();
        data.append('category_id', categoryId);
        $.ajax({
            type: 'POST',
            processData: false, // important
            contentType: false, // important
            data: data,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: "{{ route('getServicesByCategory') }}",
            dataType: 'json',
            success: function(response) {
                if (response?.services?.length) {
                    var html = "";
                    $.each(response?.services, function(index, value) {
                        html += '<option value="' + value?.service_id + '">' + value?.service_name +
                            '</option>'
                    });
                    $("#neworder_services").html(html);
                    getServiceDetailsById(response?.services[0]?.service_id);
                }
            },
        });
    }

    function getServiceDetailsById(service_id) {
        var data = new FormData();
        data.append('service_id', service_id);
        $.ajax({
            type: 'POST',
            processData: false, // important
            contentType: false, // important
            data: data,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: "{{ route('getServiceDetailsById') }}",
            dataType: 'json',
            success: function(response) {
                var html = "";
                if (response?.service_description != "") {
                    html += '<div class="col-lg-12">';
                    html += '<div class="py-3">';
                    html += '<label for="service_description" class="form-label">Description</label>';
                    html +=
                        '<input type="text" readonly name="service_description" id="service_description" class="form-control form-control-solid" placeholder="Description" value="' +
                        response?.service_description + '" />';
                    html += '</div>';
                    html += '</div>';
                }

                if (response?.service_package == 1 || response?.service_package == 2 || response
                    ?.service_package == 3 || response?.service_package == 4) {
                    var link_type = "Link";
                    if (response?.service_package == 2) {
                        link_type = "Username";
                    } else {
                        link_type = "Link";
                    }
                    html += '<div class="col-lg-12">';
                    html += '<div class="py-3">';
                    html += '<label for="field-orderform-fields-link" class="form-label">' + link_type +
                        '</label>';
                    html +=
                        '<input type="text" name="link" id="field-orderform-fields-link" class="form-control form-control-solid" placeholder="Link" value="" />';
                    html += '</div>';
                    html += '</div>';
                }

                if (response?.service_package == 1) {
                    html += '<div class="col-lg-12">';
                    html += '<div class="py-3">';
                    html +=
                        '<label for="field-orderform-fields-quantity" class="form-label">Quantity</label>';
                    html +=
                        '<input type="number" name="quantity" id="field-orderform-fields-quantity" class="form-control form-control-solid" placeholder="Quantity" value="" />';
                    html += '</div>';
                    html += '<small class="help-block min-max">Min: ' + response?.service_min + ' - Max: ' +
                        response?.service_max + '</small>';
                    html += '</div>';
                }

                if (response?.service_package == 11 || response?.service_package == 12 || response
                    ?.service_package == 13 || response?.service_package == 14 || response
                    ?.service_package == 15) {
                    html += '<div class="col-lg-12">';
                    html += '<div class="py-3">';
                    html += '<label for="field-orderform-fields-link" class="form-label">Username</label>';
                    html +=
                        '<input type="text" name="username" id="field-orderform-fields-link" class="form-control form-control-solid" placeholder="Username" value="" />';
                    html += '</div>';
                    html += '</div>';
                }

                if (response?.service_package == 3) {
                    html += '<div class="col-lg-12">';
                    html += '<div class="py-3">';
                    html +=
                        '<label for="field-orderform-fields-quantity" class="form-label">Quantity</label>';
                    html +=
                        '<input type="number" name="quantity" id="field-orderform-fields-quantity" class="form-control form-control-solid" placeholder="Quantity" value="" />';
                    html += '</div>';
                    html += '<small class="help-block min-max">Min: ' + response?.service_min + ' - Max: ' +
                        response?.service_max + '</small>';
                    html += '</div>';
                }

                if (response?.service_package == 11 || response?.service_package == 12 || response
                    ?.service_package == 13) {
                    html += '<div class="col-lg-12">';
                    html += '<div class="py-3">';
                    html +=
                        '<label for="field-orderform-fields-link" class="form-label">How many posts limit would you like?</label>';
                    html +=
                        '<input type="text" name="posts" id="field-orderform-fields-link" class="form-control form-control-solid" placeholder="How many posts limit would you like?" value="" />';
                    html += '</div>';
                    html += '</div>';

                    html += '<div class="col-lg-12">';
                    html += '<div class="form-group">';
                    html += '<label for="order_count" class="form-label">Quantity</label>';
                    html += '<div class="row">';
                    html += '<div class="col">';
                    html +=
                        '<input type="text" name="min" id="order_count_min" class="form-control form-control-solid" placeholder="Minimum" value="" />';
                    html += '</div>';
                    html += '<div class="col">';
                    html +=
                        '<input type="text" name="max" id="order_count_max" class="form-control form-control-solid" placeholder="Maximum" value="" />';
                    html += '</div>';
                    html += '</div>';
                    html += '</div>';
                    html += '<small class="help-block min-max">Min: ' + response?.service_min + ' - Max: ' +
                        response?.service_max + '</small>';
                    html += '</div>';
                    var session_delay = 0;
                    var selectedOption = "";
                    if (session_delay == 0) {
                        selectedOption = "selected";
                    } else if (session_delay == 300) {
                        selectedOption = "selected";
                    } else if (session_delay == 600) {
                        selectedOption = "selected";
                    } else if (session_delay == 900) {
                        selectedOption = "selected";
                    } else if (session_delay == 1800) {
                        selectedOption = "selected";
                    } else if (session_delay == 3600) {
                        selectedOption = "selected";
                    } else if (session_delay == 5400) {
                        selectedOption = "selected";
                    }

                    html += '<div class="col-lg-12">';
                    html += '<div class="py-3">';
                    html +=
                        '<label for="field-orderform-fields-delay" class="form-label">How long order delay do you want?</label>';
                    html +=
                        '<select name="delay" class="form-select form-select-solid" id="field-orderform-fields-delay">';
                    html += '<option value="0" ' + selectedOption + '>No delay</option>';
                    html += '<option value="300" ' + selectedOption + '>5 minutes</option>';
                    html += '<option value="600" ' + selectedOption + '>10 minutes</option>';
                    html += '<option value="900" ' + selectedOption + '>15 minutes</option>';
                    html += '<option value="1800" ' + selectedOption + '>30 minutes</option>';
                    html += '<option value="3600" ' + selectedOption + '>60 minutes</option>';
                    html += '<option value="5400" ' + selectedOption + '>90 minutes</option>';
                    html += '</select>';
                    html += '</div>';
                    html += '</div>';

                    html += '<div class="col-lg-12">';
                    html += '<div class="py-3">';
                    html +=
                        '<label for="field-orderform-fields-expiry" class="form-label">End Date</label>';
                    html +=
                        '<input type="text" name="expiry" id="field-orderform-fields-expiry" class="form-control form-control-solid datetime" placeholder="End Date" value="" autocomplete="off" />';
                    html += '</div>';
                    html += '</div>';
                }

                if (response?.service_dripfeed == 2) {
                    html += '<div class="col-lg-12">';
                    html += '<div class="py-3">';
                    html += '<label for="dripfeedcheckbox" class="form-label">';
                    html +=
                        '<input type="checkbox" name="check" id="dripfeedcheckbox" class="form-control form-control-solid" />';
                    html += 'Drip-feed Order</label>';
                    html += '</div>';
                    html += '</div>';

                    html += '<div class="col-lg-12">';
                    html += '<div class="py-3">';
                    html +=
                        '<label for="dripfeed-runs" class="form-label">How many times should the process be repeated?</label>';
                    html +=
                        '<input type="text" name="runs" id="dripfeed-runs" class="form-control form-control-solid" placeholder="How many times should the process be repeated?" value="" />';
                    html += '</div>';
                    html += '</div>';

                    html += '<div class="col-lg-12">';
                    html += '<div class="py-3">';
                    html +=
                        '<label for="dripfeed-interval" class="form-label">How many minutes interval? (60*24 = 1440 for daily shipping)</label>';
                    html +=
                        '<input type="text" name="interval" id="dripfeed-interval" class="form-control form-control-solid" placeholder="How many minutes interval? (60*24 = 1440 for daily shipping)" value="" />';
                    html += '</div>';
                    html += '</div>';

                    html += '<div class="col-lg-12">';
                    html += '<div class="py-3">';
                    html +=
                        '<label for="dripfeed-totalquantity" class="form-label">Total Quantity to be Sent</label>';
                    html +=
                        '<input type="text" name="total_quantity" id="dripfeed-totalquantity" class="form-control form-control-solid" placeholder="Total Quantity to be Sent" value="" />';
                    html += '</div>';
                    html += '</div>';
                }

                $("#dynamic-fields").html(html);
            },
        });
    }

    function fun_paytmqr() {
        $('#profile_form').attr('action', '{{ route("addfunds.makePayment") }}');
        $('#payTM_qr_orderID').css('display', 'none');
        $('#responseMessage').css('display', 'block');
        var paymentType = document.getElementById("payment_type").value;

        $.ajax({
            url: "{{url('/')}}/addfunds/get-details",
            data: {
                "id": paymentType
            },
            success: function(result) {
                var notice = JSON.parse(result).notice;
                $('#responseMessage').html('<b>Notice: </b>' + notice);
            }
        });

        if (paymentType == 'PayTM QR') {
            $('#payTM_qr_orderID').css('display', 'block');
        }
        if (paymentType == 'Paypal') {
            $('#profile_form').attr('action', '{{ route("processTransaction") }}');
        }
        if (paymentType == 'Stripe') {
            $('#stripe_card_element').css('display', 'block');  // Show the Stripe card element
            
            <?php
                $method = App\Models\PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
                    ->where("payment_methods_details.method_id", 74)
                    ->where("payment_methods_details.website_id", WEBSITE_ID)
                    ->first();
                $extra = isset($method->method_extras) ? json_decode($method->method_extras, true) : null;
                // $extra = json_decode($method->method_extras, true);
            ?>
            const methodExtras = {
                "method_type": "1",
                "name": "Stripe",
                "min": "1",
                "max": "1000",
                "stripe_key": "pk_test_4TbuDO9XoFxlXU1vYH1v3H9y2Jx6Wwpdsd",
                "secret_key": null,
                "webhooks_secret": null,
                "fee": null,
                "notice": "<p>stripe method</p>"
            };

            if (methodExtras && methodExtras.stripe_key) {
                var stripe = Stripe(methodExtras.stripe_key);
                var elements = stripe.elements();

                var cardElement = elements.create('card');
                cardElement.mount('#card-element');  // This is where you mount the card input field
            }
        }
        if(paymentType == 'Square Pay'){
            window.location.href = "{{url('/square-payment')}}";
        }
        if(paymentType == 'G-Pay'){
            $('#profile_form').attr('action', 'javascript:void(0)');
            // window.location.href = "{{route('addfunds.gpay')}}";
        }
        if(paymentType == 'Omise.co'){
            $('#profile_form').attr('action', 'javascript:void(0)');
            // window.location.href = "{{route('omise.index')}}";
        }
    }

    $('#profile_form').submit(function(event) {
        event.preventDefault();

        var price = $('#payment_amount').val();
        var paymentType = document.getElementById("payment_type").value;
        if(paymentType == "G-Pay"){
            onGooglePayButtonClicked(price);
        }
        if (paymentType === "Omise.co") {
            OmiseCard.configure({
                publicKey: '{{ $public_key }}',
                currency: 'thb',
                amount: price,
                name: 'Your Name',
                description: 'Payment for Order',
                image: 'https://cdn.omise.co/assets/dashboard/images/omise-logo.png',
            });

            // OmiseCard.open();
            OmiseCard.open({
                amount: price,
                currency: "THB",
                // defaultPaymentMethod: "credit_card",
                onCreateTokenSuccess: (nonce) => {
                    console.log("token----", nonce)
                    if (nonce.startsWith("tokn_")) {
                        form.omiseToken.value = nonce;
                    } else {
                        form.omiseSource.value = nonce;
                    };
                    form.submit();
                }
            });
        } else {
            this.submit();
        }
    });

    // OmiseCard.onFormSubmit(function (token) {
    //     $.ajax({
    //         url: "{{route('omise.create')}}",
    //         method: 'POST',
    //         data: {
    //             token: token.id,
    //             amount: $('#payment_amount').val(),
    //         },
    //         success: function (response) {
    //             console.log('Payment successful:', response);
    //         },
    //         error: function (error) {
    //             console.error('Payment failed:', error);
    //         }
    //     });
    // });

    function onGooglePayButtonClicked(price) {
        const paymentDataRequest = {
            apiVersion: 2,
            apiVersionMinor: 0,
            allowedPaymentMethods: [{
                type: 'CARD',
                parameters: {
                    allowedAuthMethods: ['PAN_ONLY', 'CRYPTOGRAM_3DS'],
                    allowedCardNetworks: ['VISA', 'MASTERCARD']
                },
                tokenizationSpecification: {
                    type: 'PAYMENT_GATEWAY',
                    parameters: {
                        'gateway': 'example',
                        'gatewayMerchantId': 'exampleMerchantId'
                    }
                }
            }],
            merchantInfo: {
                merchantName: 'Example Merchant',
                merchantId: 'your_merchant_id'
            },
            transactionInfo: {
                totalPriceStatus: 'FINAL',
                totalPrice: price,
                currencyCode: 'USD'
            }
        };

        const googlePayClient = new google.payments.api.PaymentsClient({environment: 'TEST'});
        googlePayClient.loadPaymentData(paymentDataRequest).then(function(paymentData) {
            processPayment(paymentData);
        }).catch(function(error) {
            console.error('Error loading payment data:', error);
        });
    }

    function processPayment(paymentData) {
        fetch('/process-google-pay-payment', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                paymentData: paymentData
            })
        }).then(response => response.json())
        .then(data => {
            console.log('Payment successful:', data);
        })
        .catch(error => {
            console.error('Error processing payment:', error);
        });
    }
</script>
@endsection