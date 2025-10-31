@extends('bootstrap.layouts.app')

@section('content')
    <!--begin::Content wrapper-->
    <div class="wrapper-content">
        <div class="wrapper-content__header">
        </div>
        <div class="wrapper-content__body">
            <div class="d-flex flex-column flex-column-fluid">
                <!--begin::Content-->
                <div id="kt_content_container1212" class="container">
                    {{-- <form action="{{ url('addfunds/paytm-qr-payment')}} " method="POST">



			<input type="hidden" custom="Hidden Element" name="ORDERID" value='{{ $icid }}'>
		<input type="hidden" custom="Hidden Element" name="amount" value='{{ $amount }}'>
		<input type="hidden" value="{{csrf_token()}}" name="_token" id="token">
	</form>
	
	<p>test page</p> --}}

                    <div class="card mb-5 mb-xl-8">
                        <div class="card-header border-0 pt-5">
                            <h3 class="card-title align-items-start flex-column">
                                <span class="card-label fw-bolder fs-3 mb-1">Paytm QR</span>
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
                        </div>
                        <div class="card-body py-3">

                            <form class="kt-form" action="{{ url('addfunds/check-paytm-qr-orderid') }}" name="payment_form"
                                id="profile_form" method="POST">
                                @csrf
                                @method('POST')
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="py-3">
                                            <label for="category" class="form-label">Payment </label>
                                            <select name="payment_type" class="form-control" id="payment_type" required>
                                                <!-- <option value="PayTM QR">Paytm QR</option> -->
                                                @foreach ($paymentsList as $payment)
                                                    <option value="{{ $payment->method_name }}"
                                                        data-content="{{ $payment->method_name }}"
                                                        @if ($payment->method_name == 'PayTM QR') selected @endif>
                                                        {{ $payment->method_name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="py-3">
                                            <label for="orderid" class="form-label">Order ID</label>
                                            <input type="text" name="order_id" class="form-control" required>
                                        </div>
                                    </div>
                                    <!--<div class="col-lg-12">
                                                <div class="py-3">
                                                    <label for="amount" class="form-label">Amount</label>
                                                    <input type="number" name="payment_amount" class="form-control" required>
                                                </div>
                                            </div> -->

                                    <div class="col-lg-12">
                                        <div class="py-3">
                                            <label for="Instruction" class="form-label">Instruction</label>
                                            <!--{{--     <img src="{{url('assets/media/svg/payment-methods/.jpeg')}}" height="500" width="600" alt="patmqr" /> --}}-->
                                            {!! $notice !!}
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="py-3">
                                            <div class="mb-10">
                                                <button type="submit" class="btn btn-big-primary">
                                                    Submit
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>

                        </div>
                    </div>



                </div>
            </div>
        </div>
    </div>
@endsection
