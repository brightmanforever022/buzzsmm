@extends('layouts.app')
@section('style')
    <style>
        .card .card-header, .card .card-body{
            padding: 10px;
        }
        .card-title {
            margin-right: 0px !important;
        }
        div#kt_app_content_container {
            padding-left: 15px !important;
            padding-right: 15px !important;
        }
    </style>
@endsection
@section('content')
    <div id="kt_app_content_container" class="app-container container-fluid" data-bs-backdrop='static'>
        @if (isset($pageContent) &&
                !is_null($pageContent) &&
                ($pageContent->content_place == 'both' || $pageContent->content_place == 'top'))
            <div class="mx-auto my-4 well">
                {!! $pageContent->page_content_top !!}
            </div>
        @endif
        <div class="card mt-5">
            @if (session('status') == '0')
                <div class="alert alert-danger alert-dismissible fade show mt-2">
                    {{ session('message') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if (session('status') == '1')
                <div class="alert alert-success alert-dismissible fade show mt-2">
                    {{ session('message') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table align-middle table-row-dashed fs-6 gy-5" id="kt_table_orders">
                        <tbody class="text-gray-600 fw-semibold">
                            <tr>
                                <td style="font-weight:bold">Referral Link</td>
                                <td>{{ url('') }}?referral={{ $user->affiliate_id }}</td>
                            </tr>
                            <tr>
                                <td style="font-weight:bold">Commission Rate</td>
                                <td>
                                    {{getCurrentCurrencyExchnage($settings->affiliate_commission, $currency_detail->currency_value) }} %
                                </td>
                            </tr>
                            <tr>
                                <td style="font-weight:bold">Minimum payout</td>
                                <td>
                                    {{ $currency_detail->currency_symbol . ' ' . getCurrentCurrencyExchnage($settings->affiliate_payout, $currency_detail->currency_value) }}
                                </td>
                            </tr>
                            <tr>
                                <td style="font-weight:bold">Total visits</td>
                                <td>{{ $user->total_visits }}</td>
                            </tr>
                            <tr>
                                <td style="font-weight:bold">Pending referrals</td>
                                <td>{{ $user->pending_referrals }}</td>
                            </tr>
                            <tr>
                                <td style="font-weight:bold">Successful referrals</td>
                                <td>{{ $user->successful_referrals }}</td>
                            </tr>
                            <!--<tr>-->
                            <!--    <td style="font-weight:bold">Commission rate</td>-->
                            <!--    <td>-->
                            <!--        {{ $currency_detail->currency_symbol . ' ' . getCurrentCurrencyExchnage($settings->affiliate_commission, $currency_detail->currency_value) }}-->
                            <!--    </td>-->
                            <!--</tr>-->
                            <tr>
                                <td style="font-weight:bold">Total earnings</td>
                                <td>
                                    {{ $currency_detail->currency_symbol . ' ' . getCurrentCurrencyExchnage($user->total_earnings, $currency_detail->currency_value) }}
                                </td>
                            </tr>
                            <tr>
                                <td style="font-weight:bold">Available earnings</td>
                                <td>
                                    {{ $currency_detail->currency_symbol . ' ' . getCurrentCurrencyExchnage($user->available_earnings, $currency_detail->currency_value) }}
                                    @if ($user->available_earnings >= $user->minimum_payout && $user->available_earnings > 0)
                                        <form method="post" action="{{ route('withdraw') }}">
                                            <input type="hidden" name="withdraw" value="1" />
                                            <button type="submit" class="btn btn-primary btn-sm">Withdraw</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>

                        </tbody>
                        <!--end::Table body-->
                    </table>
                </div>
                <!--end::Table-->
            </div>
            <!--end::Card body-->
        </div>
        <!--end::Card-->
        @if (isset($pageContent) && isset($pageContent->page_content_bottom) && ($pageContent->content_place == 'both' || $pageContent->content_place == 'bottom'))
            <div class="mx-auto my-4 well">
                {!! $pageContent->page_content_bottom !!}
            </div>
        @endif
    </div>
    <!--end::Content container-->
@endsection
