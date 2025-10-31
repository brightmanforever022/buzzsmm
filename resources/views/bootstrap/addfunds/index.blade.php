@extends('bootstrap.layouts.app')
<style>
    button.btn.btn-block.btn-big-primary {
        height: 40px;
        border-radius: 8px;
    }
    img {
        max-width: 100%;
    }
</style>
@section('content')
<div class="wrapper-content">
    <div class="wrapper-content__header">
    </div>
    <div class="wrapper-content__body">
        <div class="container-fluid">
            @if (isset($pageContent) && !is_null($pageContent) && ($pageContent->content_place == 'both' || $pageContent->content_place == 'top'))
                <div class="card mt-5 notification_block">
                    {!! $pageContent->page_content_top !!}
                </div>
            @endif
        </div>
        <div id="block_83">
            <div class="block-bg"></div>
            <div class="container">
                <div class="add-funds__form">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="component_card">
                                <div class="card">
                                    <div class="card-body py-3">
                                        <!--@if(session('payment_success'))-->
                                        <!--    <script>-->
                                        <!--        document.addEventListener("DOMContentLoaded", function() {-->
                                        <!--            toastr.success("{{ session('payment_success.message') }}", "Success");-->
                                        <!--        });-->
                                        <!--    </script>-->
                                        <!--@endif-->
                                        @if (session('success'))
                                    <div class="alert alert-success alert-dismissible fade show mt-2">
                                        {{ session('success') }}
                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                    </div>
                                    @endif
                                       @if(session('error'))
                                            <script>
                                                document.addEventListener("DOMContentLoaded", function() {
                                                    toastr.error("{{ session('error') }}", "Error");
                                                });
                                            </script>
                                        @endif
                                    </div>
                                    <form class="component_form_group kt-form" name="payment_form" id="payment_form" method="POST" action="{{ route('addfunds.initiate') }}">
                                        @csrf
                                        <div class="form-group">
                                            <label for="method_id" class="control-label">Method</label>
                                            <select class="form-control" id="method_id" name="method_id" onchange="updateNotice()">
                                                @foreach ($paymentsList as $payment)
                                                    <option value="{{ $payment->method_id }}" 
        data-name="{{ $payment->method_extras['name'] ?? '' }}" 
        data-notice="{{ $payment->method_extras['notice'] ?? '' }}">
                                                        {{ $payment->method_extras['visible_name'] ?? '' }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group" id="responseMessage" style="display: none;">
                                            <b>Notice: </b><span id="noticeText"></span>
                                        </div>
                                        <div class="form-group">
                                            <label for="amount" class="control-label">Amount ({{ $currency->currency_symbol }})</label>
                                            <input type="number" class="form-control" name="amount" id="amount" min="1" step="0.01" required>
                                        </div>
                                        <div class="component_button_submit">
                                            <button type="submit" class="btn btn-block btn-big-primary">Pay</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div id="block_101">
            <div class="block-bg"></div>
            <div class="container">
                <div class="add-funds__list">
                    <div class="row mb-3">
                        <div class="col-lg-12">
                            <div class="table-bg component_table">
                                <div class="table-wr table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr>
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
                                                        <td><span class="nowrap">{{ $transaction->payment_create_date }}</span></td>
                                                        <td><span class="nowrap">{{ $transaction->get_payment_method ? $transaction->get_payment_method->method_name : 'Unknown' }}</span></td>
                                                        <td>{{ change_currency_user($transaction->payment_amount) }}</td>
                                                    </tr>
                                                @endforeach
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container-fluid">
            @if (isset($pageContent) && !is_null($pageContent) && ($pageContent->content_place == 'both' || $pageContent->content_place == 'bottom'))
                <div class="card notification_block">
                    {!! $pageContent->page_content_bottom !!}
                </div>
            @endif
        </div>
    </div>
    <div class="wrapper-content__footer">
        @include('layouts.footer')
    </div>
</div>
@endsection
@section('script')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>






<script>
toastr.options = {
    closeButton: true,
    progressBar: true,
    positionClass: 'toast-top-right',
    timeOut: 5000
};

function updateNotice() {
    const selectedOption = document.querySelector('#method_id option:checked');
    const notice = selectedOption ? selectedOption.dataset.notice : '';
    const responseMessage = document.getElementById('responseMessage');
    const noticeText = document.getElementById('noticeText');
    if (notice) {
        responseMessage.style.display = 'block';
        noticeText.innerHTML = notice;
    } else {
        responseMessage.style.display = 'none';
    }
}

document.getElementById('payment_form').addEventListener('submit', async function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    const gatewayName = document.querySelector('#method_id option:checked').dataset.name;

    try {
        const response = await fetch('{{ route('addfunds.initiate') }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: formData,
        });
        const result = await response.json();

        if (result.success) {
            if (result.sdk_url) {
                const script = document.createElement('script');
                script.src = result.sdk_url;
                script.async = true;
                script.onload = () => {
                    if (result.script) {
                         eval(result.script);
                     }
                };
                script.onerror = () => {
                    toastr.error('Failed to load payment gateway SDK.');
                };
                document.head.appendChild(script);
            } else if (result.script) {
                eval(result.script);
            } else {
                toastr.error('No payment initiation script provided.');
            }
        } else {
            toastr.error(result.message);
        }
    } catch (error) {
        toastr.error('Payment initiation failed. Try another gateway.');
    }
});

window.onload = updateNotice;
</script>



<!--@if (request()->has('icid') && request()->has('gateway'))-->
<!--<script>-->
<!--    (function () {-->
<!--        const icid = "{{ request()->get('icid') }}";-->
<!--        const gateway = "{{ request()->get('gateway') }}";-->

<!--        // Remove sensitive params from URL immediately-->
<!--        const cleanUrl = new URL(window.location.href);-->
<!--        cleanUrl.searchParams.delete('icid');-->
<!--        cleanUrl.searchParams.delete('gateway');-->
<!--        window.history.replaceState({}, document.title, cleanUrl.pathname);-->

<!--        let alreadyHandled = false;-->

<!--        const handleResult = (type, message) => {-->
<!--            if (alreadyHandled) return;-->
<!--            alreadyHandled = true;-->

<!--            if (type === 'success') {-->
<!--                toastr.success(message);-->
<!--            } else {-->
<!--                toastr.error(message);-->
<!--            }-->

<!--            // Full reload with clean page to refresh wallet/history-->
<!--            setTimeout(() => {-->
<!--                location.reload();-->
<!--            }, 2000);-->
<!--        };-->

<!--        const verifyPayment = async () => {-->
<!--            try {-->
<!--                const res = await fetch(`/addfunds/callback/${gateway}?icid=${icid}`, {-->
<!--                    headers: {-->
<!--                        'X-Requested-With': 'XMLHttpRequest',-->
<!--                        'Accept': 'application/json',-->
<!--                    }-->
<!--                });-->

<!--                const data = await res.json();-->

<!--                if (data.success && data.status === 'captured') {-->
<!--                    const txid = data.transaction_id ?? icid;-->
<!--                    const amount = data.amount ?? 'Unknown';-->
<!--                    handleResult('success', `💸 Payment Successful!<br>Amount: ${data.currency_symbol || ''}${amount}`);-->
<!--                } else {-->
<!--                    handleResult('error', '❌ Payment failed or not confirmed.');-->
<!--                }-->
<!--            } catch (e) {-->
<!--                handleResult('error', '⚠️ Payment verification error. Try again.');-->
<!--            }-->
<!--        };-->

<!--        window.onload = () => verifyPayment();-->
<!--       })();-->
<!--</script>-->
<!--@endif-->







<!--@if (request()->has('icid') && request()->has('gateway'))-->
<!--<script>-->
<!--    (function () {-->
<!--        const icid = "{{ request()->get('icid') }}";-->
<!--        const gatewayName = "{{ request()->get('gateway') }}";-->

<!--        // Immediately clean the URL-->
<!--        const cleanUrl = new URL(window.location.href);-->
<!--        cleanUrl.searchParams.delete('icid');-->
<!--        cleanUrl.searchParams.delete('gateway');-->
<!--        window.history.replaceState({}, document.title, cleanUrl.pathname);-->

<!--        let hasShownToastr = false;-->
<!--        let completed = false;-->

<!--        const showToastr = (type, message) => {-->
<!--            if (hasShownToastr || completed) return;-->
<!--            if (type === 'success') {-->
<!--                toastr.success(message);-->
<!--            } else {-->
<!--                toastr.error(message);-->
<!--            }-->
<!--            hasShownToastr = true;-->
<!--            completed = true;-->
<!--        };-->

<!--        const checkPaymentStatus = async () => {-->
<!--            try {-->
<!--                const response = await fetch(`/addfunds/callback/${gatewayName}?icid=${icid}`, {-->
<!--                    headers: {-->
<!--                        'X-Requested-With': 'XMLHttpRequest',-->
<!--                        'Accept': 'application/json',-->
<!--                    }-->
<!--                });-->

<!--                const data = await response.json();-->

<!--                if (data.success && data.status === 'captured') {-->
<!--                    const txid = data.transaction_id ?? icid;-->
<!--                    const amount = data.amount ?? 'Unknown';-->
<!--                    showToastr('success', `💸 Payment Successful!<br>Amount: ₹${amount}<br>ID: ${txid}`);-->

<!--                    // Optional: reload balance or transaction table-->
<!--                    setTimeout(() => {-->
<!--                        location.reload(); // Or reload only wallet section via AJAX-->
<!--                    }, 2000);-->
<!--                } else {-->
<!--                    showToastr('error', '❌ Payment failed or not confirmed.');-->
<!--                }-->
<!--            } catch (err) {-->
<!--                showToastr('error', '⚠️ Error verifying payment. Please try again.');-->
<!--            }-->
<!--        };-->

<!--        window.onload = checkPaymentStatus;-->
<!--    })();-->
<!--</script>-->
<!--@endif-->





<!--@if(request()->has('success'))-->
<!--<script>-->
<!--    const txid = data.transaction_id ?? icid;-->
<!--    const amount = data.amount ?? 'Unknown';-->

<!--toastr.success(`💸 Payment Successful!<br>Amount: ₹${amount}<br>ID: ${txid}`);-->
<!--</script>-->
<!--@endif-->

<!--@if(request()->has('error'))-->
<!--<script>-->
<!--    toastr.error('Payment failed or timed out. Please try again.');-->
<!--</script>-->
<!--@endif-->



<!--@if(request()->has('icid'))-->
<!--    <script>-->
<!--        fetch('/addfunds/callback/heleket?icid={{ request()->icid }}', {-->
<!--            method: 'GET',-->
<!--            headers: {-->
<!--                'X-Requested-With': 'XMLHttpRequest',-->
<!--                'Accept': 'application/json'-->
<!--            }-->
<!--        })-->
<!--        .then(res => res.json())-->
<!--        .then(res => {-->
<!--            if (res.success) {-->
<!--                window.location.href = '/addfunds?success=1';-->
<!--            } else {-->
<!--                console.error('Payment failed:', res.message);-->
<!--            }-->
<!--        });-->
<!--    </script>-->
<!--@endif-->

<!--@if (request()->has('icid'))-->
<!--<script>-->
<!--    const icid = "{{ request()->get('icid') }}";-->
<!--    const checkInterval = 5000; // 5 seconds-->
<!--    let attempts = 0;-->
<!--    const maxAttempts = 12; // Total 1 minute-->

<!--    async function checkPaymentStatus() {-->
<!--        try {-->
<!--            const response = await fetch(`/addfunds/callback/heleket?icid=${icid}`, {-->
<!--                headers: {-->
<!--                    'X-Requested-With': 'XMLHttpRequest',-->
<!--                    'Accept': 'application/json',-->
<!--                }-->
<!--            });-->

<!--            const data = await response.json();-->

<!--            if (data.success && data.status === 'captured') {-->
<!--                toastr.success('Payment successful! Redirecting...');-->
<!--                window.location.href = "/addfunds?success=1";-->
<!--            } else {-->
<!--                console.log(`Heleket: Payment not completed yet [attempt ${attempts + 1}]`);-->
<!--            }-->
<!--        } catch (err) {-->
<!--            console.error("Heleket payment check error:", err);-->
<!--        }-->

<!--        attempts++;-->
<!--        if (attempts < maxAttempts) {-->
<!--            setTimeout(checkPaymentStatus, checkInterval);-->
<!--        } else {-->
<!--            toastr.error('Payment not confirmed after multiple attempts. Please contact support.');-->
<!--        }-->
<!--    }-->

<!--    window.onload = function () {-->
<!--        toastr.info('Waiting for payment confirmation...');-->
<!--        checkPaymentStatus();-->
<!--    };-->
<!--</script>-->
<!--@endif-->
@endsection