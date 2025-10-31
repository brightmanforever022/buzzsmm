@extends('admin.layouts.app')
@section('style')
<style>
    div#kt_app_toolbar {
        display: none;
    }
</style>
@endsection
@section('content')
    <div id="kt_app_content_container" class="app-container container-fluid" data-bs-backdrop='static'>
        <div class="card my-5">

            <div class="card-header border-0 pt-6">
                <div class="card-title">
                    Default Currency
                </div>
            </div>
            <div class="card-body">
                @php
                    $currency_detail = current_currency();
                @endphp

                <a href="#" data-bs-toggle="modal" data-bs-animation="effect-scale" class="nav__language dropdown-toggle"
                    data-bs-target="#currency">
                    <input type="hidden" value="<?php echo $currency_detail['currency_symbol']; ?>">
                    <span>
                        <?php echo $currency_detail['currency_symbol']; ?>&nbsp;-&nbsp;<?php echo $currency_detail['currency_get']; ?>
                        <?php $_SESSION['setcurrency'] = $currency_detail['currency_id']; ?>
                    </span>
                </a>
            </div>
        </div>
    </div>
@endsection
