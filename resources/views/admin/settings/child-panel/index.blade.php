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
<!--begin::Card-->
<div class="card">

    </div>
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
    <form class="kt-form" action="{{ route('admin.updatechildPanelSetting') }}" name="order_form" id="order_form" method="POST" enctype="multipart/form-data">
        @csrf
        @method('POST')
        <div class="row">
            <div class="col-lg-12">
                <div class="py-3">
                    <label for="childpanel_price" class="form-label">Childpanel price</label>
                    <input type="text" value="{{ old('childpanel_price',$settingModel->childpanel_price) }}" name="childpanel_price" id="childpanel_price" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" />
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
