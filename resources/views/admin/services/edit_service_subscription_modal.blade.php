<div class="form-group mb-4 ">
    <label class="form-group__service-name"><b>Service name</b></label>
    <input type="text" class="form-control" name="name" value="{{ $serviceInfo->service_name }}">
</div>
<div class="service-mode__block">
    <div class="form-group mb-4 ">
        <label class="form-group__service-name"><b>Service Category</b></label>
        <select class="form-control" name="category">
            <option value="0">Please select a category..</option>
            @if ($categories->count() > 0)
                @foreach ($categories as $category)
                    <option value="{{ $category->category_id }}" @if ($serviceInfo->category_id == $category->category_id) selected @endif>
                        {{ $category->category_name }}
                    </option>
                @endforeach
            @endif
        </select>
    </div>
</div>
<input type="hidden" name="package" value="11" />
<div class="service-mode__block" id="service_type">
    <div class="form-group mb-4">
        <label><b>Subscription type</b></label>
        <select class="form-control" name="subscription_type" id="subscription_package" disabled>
            <option value="1" @if ($serviceInfo->subscription_type == 1) selected @endif>Instagram Automatic (Like, Comments, Saves, Impressions) - Unlimited</option>
            <option value="2" @if ($serviceInfo->subscription_type == 2) selected @endif>Instagram Automatic (Views) - Unlimited</option>
            <option value="3" @if ($serviceInfo->subscription_type == 3) selected @endif>TikTok Auto (Likes, Shares, Comments, Views)</option>
            <option value="4" @if ($serviceInfo->subscription_type == 4) selected @endif>Threads Auto (Likes, Comments, Shares, Reshares) Beta</option>
            <option value="5" @if ($serviceInfo->subscription_type == 5) selected @endif>Telegram Auto (Views, Reactions, Comments, Shares)</option>
            <option value="6" @if ($serviceInfo->subscription_type == 6) selected @endif>Facebook Auto (Likes, Comments, Shares - For pages only)</option>
            <option value="7" @if ($serviceInfo->subscription_type == 7) selected @endif>VK Posts Auto (Likes, Comments, Shares, Views)</option>
            <option value="8" @if ($serviceInfo->subscription_type == 8) selected @endif>Youtube Auto (Views, Likes, Dislikes, Comments)</option>
            <option value="9" @if ($serviceInfo->subscription_type == 9) selected @endif>YouTube Streams Auto (Views, Likes, Dislikes, Comments)</option>
            <option value="10" @if ($serviceInfo->subscription_type == 10) selected @endif>Youtube Shorts Auto (Views, Likes, Dislikes, Comments)</option>
            <option value="11" @if ($serviceInfo->subscription_type == 11) selected @endif>Twitter Auto (Likes, Tweets, Retweets, Comments)</option>
            <option value="12" @if ($serviceInfo->subscription_type == 12) selected @endif>Twitter Auto (Views)</option>
            <!-- <option value="15" @if ($serviceInfo->service_package == 15) selected @endif>Instagram Automatic View - Timed</option> -->
        </select>
    </div>
</div>
<div class="service-mode__wrapper">
    <div class="service-mode__block">
        <div class="form-group mb-4 ">
            <label class="form-group__service-name"><b>Mode</b></label>
            <select class="form-control" name="mode" id="serviceMode">
                <option value="1" @if ($serviceInfo->service_api == 0) selected @endif>Manual</option>
                <option value="2" @if ($serviceInfo->service_api != 0) selected @endif>Automatic (API)
                </option>
            </select>
        </div>
    </div>

    <div id="autoMode" style="display: none">
        <div class="service-mode__block">
            <div class="form-group mb-4 ">
                <label class="form-group__service-name"><b>Service Provider</b></label>
                <select class="form-control" name="provider" id="provider">
                    <option value="0">Please select a service provider..</option>

                    @if ($providers->count() > 0)
                        @foreach ($providers as $provider)
                            <option value="{{ $provider->id }}" @if ($serviceInfo->service_api == $provider->id) selected @endif>
                                {{ $provider->api_name }}
                            </option>
                        @endforeach
                    @endif
                </select>
            </div>
        </div>
		@php
		$currency = current_currency();
		<!-- $serviceInfo->service_price = $serviceInfo->service_price * $currency->currency_value; -->
		$serviceInfo->service_price = $serviceInfo->service_price;
		@endphp
        <input type="hidden" id="current_rate" value="{{ $serviceInfo->service_price }}" />
        <input type="hidden" id="current_min" value="{{ $serviceInfo->service_min }}" />
        <input type="hidden" id="current_max" value="{{ $serviceInfo->service_max }}" />
        <input type="hidden" id="current_percent" value="{{ $api_details['percent_inc'] }}" />
        <input type="hidden" id="current_fixed" value="{{ $api_details['fixed_inc'] }}" />
        <input type="hidden" id="sync_rate" value="{{ $api_details['sync_rate'] }}" />
        <input type="hidden" id="sync_min" value="{{ $api_details['sync_min'] }}" />
        <input type="hidden" id="sync_max" value="{{ $api_details['sync_max'] }}" />
        <input type="hidden" id="sync_status" value="{{ $api_details['sync_status'] }}" />
        <div id="provider_service">
            <div class="service-mode__block">
                <div class="form-group mb-4 ">
                    <label class="form-group__service-name"><b>Service</b></label>
                    <select class="form-control select-chosen" name="service">
                        @if (!empty($services))
                            @foreach ($services as $service)
								@php
                                    $currency = current_currency();
                                    <!-- $service->rate = $service->rate * $currency->currency_value; -->
                                    $service->rate = $service->rate;
								@endphp
                                <option value="{{ $service->service }}" data-price="{{ $service->rate }}" data-min="{{ $service->min }}" data-max="{{ $service->max }}" @if ($serviceInfo->api_service == $service->service) selected @endif>{{ $service->service }} - {{ $service->name }} - {{ $service->rate }}</option>
                            @endforeach
                        @endif
                    </select>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="unlimited">
    <div id="auto_sync_details">
        <div class="form-group mb-4 ">
            <label class="form-group__service-name"><b>Service price (Rate per 1000)</b></label>
			@php
                $currency = current_currency();
                // $serviceInfo->service_price = $serviceInfo->service_price * $currency->currency_value;
                if($serviceInfo->currency != $currency->currency_get){
                    if($providerCurrency->currency_value > $currency->currency_value){
                        $service->rate = round(($currency->currency_value / $providerCurrency->currency_value) * $service->rate,4);
                    }
                }else{
                    $service->rate =  getCurrentCurrencyExchnage($service->rate,$currency->currency_value);
                }
			@endphp
            <input type="text" class="form-control" name="price" value="{{ getCurrentCurrencyExchnage($service->rate,$currency->currency_value) }}">
        </div>
        
        <div class="row">
            <div class="col-md-6 form-group mb-4 ">
                <label class="form-group__service-name"><b>Minimum order</b></label>
                <input type="text" class="form-control" name="min" value="{{ $serviceInfo->service_min }}">
            </div>
            <div class="col-md-6 form-group mb-4 ">
                <label class="form-group__service-name"><b>Maximum order</b></label>
                <input type="text" class="form-control" name="max" value="{{ $serviceInfo->service_max }}">
            </div>
        </div>
    </div>
</div>
<div id="limited">
    <!-- <div class="form-group mb-4 ">
        <label class="form-group__service-name"><b>Service price</b></label>
        <input type="text" class="form-control" name="limited_price" value="{{ $serviceInfo->service_price }}">
    </div> -->
    <!-- <div class="row">
        <div class="col-md-6 form-group mb-4 ">
            <label class="form-group__service-name">Post limit</label>
            <input type="text" class="form-control" name="autopost"
                value="{{ $serviceInfo->service_autopost }}">
        </div>
        <div class="col-md-6 form-group mb-4 ">
            <label class="form-group__service-name">Order Quantity</label>
            <input type="text" class="form-control" name="limited_min" value="{{ $serviceInfo->service_min }}">
        </div>
    </div>
    <div class="form-group mb-4 ">
        <label class="form-group__service-name">Package Time <small>(day)</small></label>
        <input type="text" class="form-control" name="autotime" value="{{ $serviceInfo->service_autotime }}">
    </div> -->
</div>
<hr>
<!-- <div class="form-group mb-4 ">
    <label class="form-group__service-name"><b>Service Description</b></label>
    <textarea class="form-control" name="description" rows="4">{{ $serviceInfo->service_description }}</textarea>
</div>
<div class="service-mode__block">
    <div class="form-group mb-4 ">
        <label class="form-group__service-name"><b>Hidden Service</b></label>
        <select class="form-control" name="service_secret">
            <option value="2" @if ($serviceInfo->service_secret == 2) selected @endif>No</option>
            <option value="1" @if ($serviceInfo->service_secret == 1) selected @endif>Yes</option>
        </select>
    </div>
</div>
<div class="service-mode__block">
    <div class="form-group mb-4 ">
        <label class="form-group__service-name"><b>Service Speed</b></label>
        <select class="form-control" name="service_speed">
            <option value="1" @if ($serviceInfo->service_speed == 1) selected @endif>Slow</option>
            <option value="2" @if ($serviceInfo->service_speed == 2) selected @endif>Sometimes Slow</option>
            <option value="3"@if ($serviceInfo->service_speed == 3) selected @endif>Normal</option>
            <option value="4" @if ($serviceInfo->service_speed == 2) selected @endif>Fast</option>
        </select>
    </div>
</div> -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="form-group">
            <label for="bonus_add_amount"><b>Overflow</b></label>
            <div class="input-group">
                <input name="overflow" value="{{ $serviceInfo->overflow }}" id="bonus_add_amount" class="form-control" type="number">
                <div class="input-group-addon">%</div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <label for="downflow"><b>Downflow</b></label>
        <div class="input-group">
            <input name="downflow" value="{{ $serviceInfo->downflow }}" id="downflow" class="form-control" type="number">
            <div class="input-group-addon">%</div>
        </div>
    </div>
</div>
<input type="hidden" value="{{$serviceInfo->service_id}}" name="service_id" class="service_id" />
{{-- <script type="text/javascript">
    var site_url = $("head base").attr("href");
    $("#provider").change(function() {
        var provider = $(this).val();
        getProviderServices(provider, site_url);
    });
    getProvider();
    $("#serviceMode").change(function() {
        getProvider();
    });
    getSalePrice();
    $("#saleprice_cal").change(function() {
        getSalePrice();
    });
    getSubscription();
    $("#subscription_package").change(function() {
        getSubscription();
    });

    function getProviderServices(provider, site_url) {
        if (provider == 0) {
            $("#provider_service").hide();
        } else {
            $.post(site_url + "admin/ajax_data", {
                action: "providers_list",
                provider: provider
            }).done(function(data) {
                $("#provider_service").show();
                $("#provider_service").html(data);
            }).fail(function() {
                alert("Somethings went wrong!");
            });
        }
    }

    function getProvider() {
        var mode = $("#serviceMode").val();
        if (mode == 1) {
            $("#autoMode").hide();
        } else {
            $("#autoMode").show();
        }
    }

    function getSalePrice() {
        var type = $("#saleprice_cal").val();
        if (type == "normal") {
            $("#saleprice").hide();
            $("#servicePrice").show();
        } else {
            $("#saleprice").show();
            $("#servicePrice").hide();
        }
    }

    function getSubscription() {
        var type = $("#subscription_package").val();
        if (type == "11" || type == "12") {
            $("#unlimited").show();
            $("#limited").hide();
        } else {
            $("#unlimited").hide();
            $("#limited").show();
        }
    }
</script> --}}
