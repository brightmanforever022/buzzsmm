@extends('admin.layouts.app')
@section('style')
<style>
    div#kt_app_toolbar {
        display: none;
    }
    .form-select.form-select-solid, .form-control[type=file]:not(:disabled):not([readonly]), .form-control.form-control-solid{
        background-color: unset;
        border-color: #e1e3ea;
        box-shadow: unset;
    }

    .card .card-header{
        min-height: auto;
    }

    .card-title{
        margin: 0;
    }
    @media screen and (max-width: 600px) {
        .pagination_display{
            justify-content: space-around;
        }
    }
</style>
@endsection
@section('content')
<!--begin::Content container-->
<div class="card">

    <!--begin::Card header-->
    <div class="card-body p-0">
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif
    <form class="kt-form" action="{{ route('admin.updateTicketsSetting') }}" name="order_form" id="order_form" method="POST" enctype="multipart/form-data">
        @csrf
        @method('POST')
        <div class="row">

            <div class="col-lg-12">
                <div class="py-3">
                    <label for="max_open_tickets" class="form-label">Max pending tickets per user</label>
                    <select name="max_open_tickets" id="max_open_tickets" class="form-select form-select-solid">
                        @for ($i = 1; $i <= 10; $i++)
                            <option value="{{$i}}" @if($i == $settingModel->max_open_tickets) selected @endif>{{$i}}</option>
                        @endfor
                    </select>
                </div>
            </div>

            {{-- <div class="col-lg-12">
                <div class="py-3">
                    <label for="tickets_auto_reply" class="form-label">Auto Respond</label>
                    <select name="tickets_auto_reply" id="tickets_auto_reply" class="form-select form-select-solid">
                        <option value="2" @if("1" == $settingModel->tickets_auto_reply) selected @endif>Disabled</option>
                        <option value="1" @if("2" == $settingModel->tickets_auto_reply) selected @endif>Enabled</option>
                    </select>
                </div>
            </div>

            <div class="col-lg-12">
                <div class="py-3">
                    <label for="order_refill" class="form-label">Order: Refill</label>
                    <textarea id="order_refill" rows="10" name="order_refill" class="form-control form-control-solid" placeholder="<style type=&quot;text/css&quot;>...</style>">
                        @if ( !empty($replies->order_refill) )
                            {{$replies->order_refill}}
                        @else
                        Dear Customer,
                        Your Query has been forwarded to the concerned team and will be addressed shorty.
                        Thank you
                        @endif
                    </textarea>
                </div>
            </div>

            <div class="col-lg-12">
                <div class="py-3">
                    <label for="order_cancel" class="form-label">Order: Cancel</label>
                    <textarea id="order_cancel" rows="10" name="order_cancel" class="form-control form-control-solid" placeholder="<style type=&quot;text/css&quot;>...</style>">
                        @if ( !empty($replies->order_cancel) )
                            {{$replies->order_cancel}}
                        @else
                        Dear Customer,
                        Your Query has been forwarded to the concerned team and will be addressed shorty.
                        Thank you
                        @endif
                    </textarea>
                </div>
            </div>

            <div class="col-lg-12">
                <div class="py-3">
                    <label for="order_restart" class="form-label">Order: Restart</label>
                    <textarea id="order_restart" rows="10" name="order_restart" class="form-control form-control-solid" placeholder="<style type=&quot;text/css&quot;>...</style>">
                        @if ( !empty($replies->order_restart) )
                            {{$replies->order_restart}}
                        @else
                        Dear Customer,
                        Your Query has been forwarded to the concerned team and will be addressed shorty.
                        Thank you
                        @endif
                    </textarea>
                </div>
            </div>

            <div class="col-lg-12">
                <div class="py-3">
                    <label for="order_not_started" class="form-label">Order: Not Started</label>
                    <textarea id="order_not_started" rows="10" name="order_not_started" class="form-control form-control-solid" placeholder="<style type=&quot;text/css&quot;>...</style>">
                        @if ( !empty($replies->order_not_started) )
                            {{$replies->order_not_started}}
                        @else
                        Dear Customer,
                        Your Query has been forwarded to the concerned team and will be addressed shorty.
                        Thank you
                        @endif
                    </textarea>
                </div>
            </div>

            <div class="col-lg-12">
                <div class="py-3">
                    <label for="order_false_completed" class="form-label">Order: False Completed</label>
                    <textarea id="order_false_completed" rows="10" name="order_false_completed" class="form-control form-control-solid" placeholder="<style type=&quot;text/css&quot;>...</style>">
                        @if ( !empty($replies->order_false_completed) )
                            {{$replies->order_false_completed}}
                        @else
                        Dear Customer,
                        Your Query has been forwarded to the concerned team and will be addressed shorty.
                        Thank you
                        @endif
                    </textarea>
                </div>
            </div>

            <div class="col-lg-12">
                <div class="py-3">
                    <label for="order_others" class="form-label">Order: Others</label>
                    <textarea id="order_others" rows="10" name="order_others" class="form-control form-control-solid" placeholder="<style type=&quot;text/css&quot;>...</style>">
                        @if ( !empty($replies->order_others) )
                            {{$replies->order_others}}
                        @else
                        Dear Customer,
                        Your Query has been forwarded to the concerned team and will be addressed shorty.
                        Thank you
                        @endif
                    </textarea>
                </div>
            </div>
            <hr>
            <h5>Subject Type: Payment</h5>
            <div class="col-lg-12">
                <div class="py-3">
                    <label for="payment_query" class="form-label">Payment Query</label>
                    <textarea id="payment_query" rows="10" name="payment_query" class="form-control form-control-solid" placeholder="<style type=&quot;text/css&quot;>...</style>">
                        @if ( !empty($replies->payment_query) )
                            {{$replies->payment_query}}
                        @else
                        Dear Customer,
                        Your Query has been forwarded to the concerned team and will be addressed shorty.
                        Thank you
                        @endif
                    </textarea>
                </div>
            </div>
            <hr>
            <h5>Subject Type: Others</h5>
            <div class="col-lg-12">
                <div class="py-3">
                    <label for="others" class="form-label">Others</label>
                    <textarea id="others" rows="10" name="others" class="form-control form-control-solid" placeholder="<style type=&quot;text/css&quot;>...</style>">
                        @if ( !empty($replies->others) )
                            {{$replies->others}}
                        @else
                        Dear Customer,
                        Your Query has been forwarded to the concerned team and will be addressed shorty.
                        Thank you
                        @endif
                    </textarea>
                </div>
            </div> --}}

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
</div> -->

@endsection

@section('script')
<script>
    function removeExtraWhiteSpace() {
            var textarea = document.getElementById('site_description');
            textarea.value = textarea.value.trim();
    }
    removeExtraWhiteSpace();
</script>
@endsection
