@extends('admin.layouts.app')
@section('style')
<style>
    .btn-sky {
        border: 1px solid #cfcfcfab !important;
    }
    [data-bs-theme=dark] .btn-sky {
        border-color: #383838 !important;
        background: #141418 !important;
    }
    .btn.btn-secondary:hover:not(.btn-active) {
        background-color: #b5b5c31a !important;
    }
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
<!--begin::Card-->
<div class="card">
    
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
    <form class="kt-form" action="{{ route('admin.updateaffiliateSetting') }}" name="order_form" id="order_form" method="POST" enctype="multipart/form-data">
        @csrf
        @method('POST')
        <div class="row">

            <div class="col-lg-12">
                <div class="py-3">
                    <label for="affiliate_commission" class="form-label">Commission rate (%)</label>
                    <input type="text" value="{{ old('affiliate_commission',$settingModel->affiliate_commission) }}" name="affiliate_commission" id="affiliate_commission" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" />
                </div>
            </div>

            <div class="col-lg-12">
                <div class="py-3">
                    <label for="affiliate_payout" class="form-label">Minimum Payouts</label>
                    <input type="text" value="{{ old('affiliate_payout',$settingModel->affiliate_payout) }}" name="affiliate_payout" id="affiliate_payout" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" />
                </div>
            </div>

            <div class="col-lg-12">
                <div class="py-3">
                    <label for="affiliate_payout_type" class="form-label">Approve Payouts</label>
                    <select name="affiliate_payout_type" id="affiliate_payout_type" class="form-select form-select-solid">
                        <option value="auto" @if("auto" == $settingModel->affiliate_payout_type) selected @endif>Automatic</option>
                        <option value="manual" @if("manual" == $settingModel->affiliate_payout_type) selected @endif>Manual</option>
                    </select>
                </div>
            </div>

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
<!--end::Card-->
<!-- <div id="kt_app_content_container" class="app-container container-xxl" data-bs-backdrop='static'>
    <div class="p-2"></div>
</div> -->

@endsection

@section('script')

@endsection
