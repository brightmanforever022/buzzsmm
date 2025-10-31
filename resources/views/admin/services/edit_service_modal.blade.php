<input type="hidden" name="service_sync_status" id="service_sync_status" value="1"/>
<div class="form-group mb-4">
    <label class="form-group__service-name">Service name</label>
    <input type="text" class="form-control" name="name" value="{{ $serviceInfo->service_name }}">
</div>
<div class="service-mode__block">
    <div class="form-group mb-4">
        <label>Service Category</label>
        <select class="form-control" name="category">
            <option value="0">Please select a category..</option>

            @if ($categories->count() > 0)
                @foreach ($categories as $category)
                    <option value="{{ $category->category_id }}" @if ($serviceInfo->category_id == $category->category_id) selected @endif>
                        {{ $category->category_name }}</option>
                @endforeach
            @endif
        </select>
    </div>
</div>
<div id="auto_wrapper" class="service-mode__wrapper">
    <div class="service-mode__block">
    <div class="form-group mb-4" id="servicemode_block">
        <label>Mode</label>
        <select class="form-control" name="mode" id="serviceMode">
            <option value="1" @if ($serviceInfo->service_api == 0) selected @endif>Manual</option>
            <option value="2" @if ($serviceInfo->service_api != 0) selected @endif>Automatic (API)
                </option>
            </select>
        </div>
    </div>
    <input type="hidden" name="package" value="{{isset($serviceInfo->service_package) ? $serviceInfo->service_package : null}}" />
    <!-- @if(!isset($serviceInfo->api_name) && $serviceInfo->api_name == null)
    @endif -->
    <div class="service-mode__block">
        <div class="form-group mb-4" id="package_block">
            <label>Service type</label>
            <select class="form-control" name="package" id="package">
                <option value="1" @if ($serviceInfo->service_package == 1) selected @endif>Service</option>
                <option value="2" @if ($serviceInfo->service_package == 2) selected @endif>Package</option>
                <option value="3" @if ($serviceInfo->service_package == 3) selected @endif>Custom Comments</option>
                <option value="4" @if ($serviceInfo->service_package == 4) selected @endif>Custom Comments Package</option>
                <option value="5" @if ($serviceInfo->service_package == 5) selected @endif>Mentions</option>
                <option value="6" @if ($serviceInfo->service_package == 6) selected @endif>Mentions hashtag</option>
                <option value="7" @if ($serviceInfo->service_package == 7) selected @endif>Mentions custom list</option>
                <option value="9" @if ($serviceInfo->service_package == 9) selected @endif>Mentions user followers</option>
                <option value="10" @if ($serviceInfo->service_package == 10) selected @endif>Mentions media likers</option>
                <option value="11" @if ($serviceInfo->service_package == 11) selected @endif>Subscription</option>
                <option value="16" @if ($serviceInfo->service_package == 16) selected @endif>Mentions with hashtags</option>
                <option value="19" @if ($serviceInfo->service_package == 19) selected @endif>SEO</option>
                <option value="20" @if ($serviceInfo->service_package == 20) selected @endif>Poll</option>
                <option value="21" @if ($serviceInfo->service_package == 21) selected @endif>Comment Replies</option>
                <option value="22" @if ($serviceInfo->service_package == 22) selected @endif>Comment Likes</option>
                <option value="23" @if ($serviceInfo->service_package == 23) selected @endif>Invites From Groups</option>
            </select>
        </div>
    </div>
    <div class="service-mode__block" id="dripfeed_block">
        <div class="form-group mb-4">
            <label>Dripfeed</label>
            <select class="form-control" name="dripfeed">
                <option value="1" @if ($serviceInfo->service_dripfeed == 1) selected @endif>Inactive</option>
                <option value="2" @if ($serviceInfo->service_dripfeed == 2) selected @endif>Active</option>
            </select>
        </div>
    </div>
    <div id="autoMode">
        <div class="service-mode__block">
            <div class="form-group mb-4">
                <label>Service Provider</label>
                <select class="form-control provider" name="provider" id="provider">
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
            // if($providerCurrency->currency_value > $currency->currency_value){
            //     $USDPrice = ($currency->currency_value/$providerCurrency->currency_value)*$serviceInfo->service_price;
            // }else{
            //     $USDPrice = getCurrentCurrencyExchnage($serviceInfo->service_price, $currency->currency_value); 
            // }
            // $rate = $USDPrice;
            // $serviceInfo->service_price = $USDPrice;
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
        <input type="hidden" id="refill" value="{{ $serviceInfo->service_refill }}" />
        <input type="hidden" id="refill_minimal_quantity" value="{{ $refill_details['refill_minimal_quantity'] }}" />
        <input type="hidden" id="refill_days" value="{{ $refill_details['refill_days'] }}" />
        <div class="provider_service" id="provider_service">
            <div class="service-mode__block">
                <div class="form-group mb-4">
                    <label>Service</label>
                    <select class="form-control select-chosen" name="service">
                        @if (!empty($services))
                            @foreach ($services as $service)
								@php
                                    $currency = current_currency();

                                    if ($serviceInfo->currency != $currency->currency_get) {
                                        if ($providerCurrency && $providerCurrency->currency_value > 0) {
                                            $service->rate = round(($currency->currency_value / $providerCurrency->currency_value) * $service->rate, 4);
                                        } else {
                                            // Optionally handle the missing currency value
                                            $service->rate = 0; // or skip calculation
                                        }
                                    } else {
                                        $service->rate = getCurrentCurrencyExchnage($service->rate, $currency->currency_value);
                                    }
                                @endphp
                                    <option value="{{ $service->service }}" data-price="{{ getCurrentCurrencyExchnage($service->rate,$currency->currency_value) }}"
                                        data-min="{{ $service->min }}" data-max="{{ $service->max }}"
                                        @if ($serviceInfo->api_service == $service->service) selected @endif>{{ $service->service }}
                                        - {{ $service->name }} - {{ $service->rate }}</option>
                            @endforeach
                        @endif
                    </select>
                </div>
            </div>
        </div>
        <div class="service-mode__block" style="display: none">
            <div class="form-group mb-4">
                <label>Pricing over the purchase price</label>
                <select class="form-control" name="saleprice_cal" id="saleprice_cal">
                    <option value="normal">No</option>
                    <option value="percent">Add % to the purchase price </option>
                    <option value="amount">Add amount to the purchase price </option>
                </select>
            </div>
        </div>
        <div class="form-group mb-4" style="display: none">
            <label class="form-group__service-name">Price</label>
            <input type="text" class="form-control" name="saleprice" value="">
        </div>
        <!-- <div class="service-mode__block">
            <div class="form-group mb-4">
                <label>Dripfeed</label>
                <select class="form-control" name="dripfeed">
                    <option value="1" @if ($serviceInfo->service_dripfeed == 1) selected @endif>Inactive</option>
                    <option value="2" @if ($serviceInfo->service_dripfeed == 2) selected @endif>Active</option>
                </select>
            </div>
        </div> -->
    </div>
</div>
<div class="service-mode__wrapper" style="display:none;">
    <div class="row">
        <div class="col-md-6 service-mode__block ">
            <div class="form-group mb-4">
                <label>Check Instagram profile privacy?</label>
                <select class="form-control" name="instagram_private">
                    <option value="1" @if ($serviceInfo->instagram_private == 1) selected @endif>No</option>
                    <option value="2" @if ($serviceInfo->instagram_private == 2) selected @endif>Yes</option>
                </select>
            </div>
        </div>
        <div class="col-md-12 service-mode__block ">
            <div class="form-group mb-4">
                <label>Start count</label>
                <select class="form-control" name="start_count">
                    <option value="none" @if ($serviceInfo->start_count == 'none') selected @endif>No</option>
                    <option value="instagram_follower" @if ($serviceInfo->start_count == 'instagram_follower') selected @endif>
                        Instagram follower count</option>
                    <option value="instagram_photo" @if ($serviceInfo->start_count == 'instagram_photo') selected @endif>
                        Instagram post likes count</option>
                    <option value="instagram_comments" @if ($serviceInfo->start_count == 'instagram_comments') selected @endif>
                        Instagram comments count</option>
                    <option value="instagram_views" @if ($serviceInfo->start_count == 'instagram_views') selected @endif>
                        Instagram views count</option>
                    <option value="instagram_story_views" @if ($serviceInfo->start_count == 'instagram_story_views') selected @endif>
                        Instagram story views count</option>
                    <option value="facebook_post_likes" @if ($serviceInfo->start_count == 'facebook_post_likes') selected @endif>
                        Facebook post likes</option>
                    <option value="facebook_post_comments" @if ($serviceInfo->start_count == 'facebook_post_comments') selected @endif>
                        Facebook post comments count</option>
                    <option value="facebook_page_likes" @if ($serviceInfo->start_count == 'facebook_page_likes') selected @endif>
                        Facebook Page likes</option>
                    <option value="twitter_likes" @if ($serviceInfo->start_count == 'twitter_likes') selected @endif>Twitter
                        Likes</option>
                    <option value="twitter_followers" @if ($serviceInfo->start_count == 'twitter_followers') selected @endif>
                        Twitter Followers</option>
                    <option value="twitter_retweets" @if ($serviceInfo->start_count == 'twitter_retweets') selected @endif>
                        Twitter Re-tweets</option>
                    <option value="twitter_comments" @if ($serviceInfo->start_count == 'twitter_comments') selected @endif>
                        Twitter Comments</option>
                    <option value="youtube_subscribers" @if ($serviceInfo->start_count == 'youtube_subscribers') selected @endif>
                        Youtube Subscribers</option>
                    <option value="youtube_likes" @if ($serviceInfo->start_count == 'youtube_likes') selected @endif>Youtube
                        Likes</option>
                    <option value="youtube_comments" @if ($serviceInfo->start_count == 'youtube_comments') selected @endif>
                        Youtube Comments</option>
                    <option value="youtube_views" @if ($serviceInfo->start_count == 'youtube_views') selected @endif>Youtube
                        Views</option>
                </select>
            </div>
        </div>
    </div>
</div>
<div id="auto_sync_details">
    <div class="form-group mb-4">
        <label class="form-group__service-name">Service price (Rate per 1000)</label>
        <input type="text" class="form-control" name="price" value="{{ $serviceInfo->service_price }}">
    </div>
    <div class="form-group mb-4">
        <label class="form-group__service-name">Service Description</label>
        <textarea class="form-control" name="description" rows="4">{{ $serviceInfo->service_description }}</textarea>
    </div>
    <div class="row mb-4" id="min_max_order_div">
        <div class="col-md-6 form-group">
            <label class="form-group__service-name">Minimum order</label>
            <input type="text" class="form-control" name="min" value="{{ $serviceInfo->service_min }}">
        </div>
        <div class="col-md-6 form-group">
            <label class="form-group__service-name">Maximum order</label>
            <input type="text" class="form-control" name="max" value="{{ $serviceInfo->service_max }}">
        </div>
    </div>
</div>
<hr>
<!-- <div class="service-mode__block">
    <div class="form-group mb-4">
        <label>How should the order be? With:</label>
        <select class="form-control" name="want_username">
            <option value="1" @if ($serviceInfo->want_username == 1) selected @endif>Link</option>
            <option value="2" @if ($serviceInfo->want_username == 2) selected @endif>Username</option>
        </select>
    </div>
</div>
<div class="service-mode__block">
    <div class="form-group mb-4">
        <label>Hidden Service</label>
        <select class="form-control" name="service_secret">
            <option value="2" @if ($serviceInfo->service_secret == 2) selected @endif>No</option>
            <option value="1" @if ($serviceInfo->service_secret == 1) selected @endif>Yes</option>
        </select>
    </div>
</div>
<div class="service-mode__block">
    <div class="form-group mb-4">
        <label>Service Speed</label>
        <select class="form-control" name="service_speed">
            <option value="1" @if ($serviceInfo->service_speed == 1) selected @endif>Slow</option>
            <option value="2" @if ($serviceInfo->service_speed == 2) selected @endif>Sometimes Slow</option>
            <option value="3" @if ($serviceInfo->service_speed == 3) selected @endif>Normal</option>
            <option value="4" @if ($serviceInfo->service_speed == 4) selected @endif>Fast</option>
        </select>
    </div>
</div> -->
<div class="row">
    <div class="form-group mb-4">
        <label>Enter multiple order to the same link?</label>
        <select class="form-control" name="instagram_second">
            <option value="2" @if ($serviceInfo->instagram_second == 2) selected @endif>Yes</option>
            <option value="1" @if ($serviceInfo->instagram_second == 1) selected @endif>No</option>
        </select>
    </div>
</div>
<div class="service-mode__wrapper">
    <div class="switch-form__group">
        <label class="switch-form">
            <input type="checkbox" name="refill" id="refill-new" @if ($serviceInfo->service_refill == 1) checked @endif value="1">
            <span class="slider-form round">
            </span></label>
        <label for="refill-new" class="switch-form-label">Refill </label>
    </div>
    @php
        $jsonObject = '';
        if(isset($serviceInfo->refill_detail) && $serviceInfo->refill_detail != null){
            $jsonObject = json_decode($serviceInfo->refill_detail);
        }
    @endphp
    <div id="refill_box">
        <div class="form-group refill_comman" style="margin-top: 15px;">
            <label>Refill type</label>
            <select class="form-control valid" name="refill_type" id="refill_type" aria-invalid="false">
                <option value="manual" @selected(isset($jsonObject->refill_type) && $jsonObject->refill_type == "manual")>Manual</option>
                <option value="provider" id="provider_option" @selected(isset($jsonObject->refill_type) && $jsonObject->refill_type == "provider")>Provider</option>
                <option value="paid_order" id="paid_order_option" @selected(isset($jsonObject->refill_type) && $jsonObject->refill_type == "paid_order")>Paid Order</option>
            </select>
        </div> 
        
        <div class="form-group mb-4 service_provider_div paid_order" id="service_provider_div">
            <label>Service Provider</label>
            <select class="form-control provider" name="refill_provider" id="refill_provider">
                <option value="0">Please select a service provider..</option>
                @if ($providers->count() > 0)
                    @foreach ($providers as $provider)
                        <option value="{{ $provider->id }}" @if (isset($jsonObject->refill_provider) && $jsonObject->refill_provider == $provider->id) selected @endif>
                            {{ $provider->api_name }}
                        </option>
                    @endforeach
                @endif
            </select>
        </div>
        <div class="refill_provider_service paid_order" id="refill_provider_service">
            <div class="form-group mb-4 service_div">
                <label>Service</label>
                <select class="form-control select-chosen" name="refill_service">
                    @if (!empty($refill_services))
                        @foreach ($refill_services as $service)
                            @php
                            $currency = current_currency();
                            // $service->rate = $service->rate * $currency->currency_value;
                                
                            if($serviceInfo->currency != $currency->currency_get){
                                if($providerCurrency->currency_value>$currency->currency_value){
                                $service->rate = round(($currency->currency_value/$providerCurrency->currency_value)*$service->rate,4);
                                }}else{
                                    $service->rate = getCurrentCurrencyExchnage($service->rate,$currency->currency_value);
                                }
                                @endphp
                            <option value="{{ $service->service }}" data-price="{{ getCurrentCurrencyExchnage($service->rate,$currency->currency_value) }}"
                                data-min="{{ $service->min }}" data-max="{{ $service->max }}"
                                @if (isset($jsonObject->refill_service) && $jsonObject->refill_service == $service->service) selected @endif>{{ $service->service }} - {{ $service->name }} - {{ $service->rate }}</option>
                        @endforeach
                    @endif
                </select>
            </div>
        </div>
        <div class="form-group mb-4 count_div paid_order" id="count_div">
            <div class="form-group mb-4 service_div">
                <label>Refill Percent (%)</label>
                <input type="text" placeholder="1" min="0" class="form-control" name="refill_percent" value="{{isset($jsonObject->refill_percent) ? $jsonObject->refill_percent : 100}}">
            </div>
        </div>
        
        <!-- <div class="form-group mb-4 count_div paid_order">
            <label>Count</label>
        </div> -->
        <div class="form-group refill_comman">
            <label>Minimum quantity to refill</label>
            <input type="text" placeholder="1" min="0" class="form-control" name="refill_minimal_quantity" value="{{isset($jsonObject->refill_minimal_quantity) ? $jsonObject->refill_minimal_quantity : 0}}">
        </div>
        <div class="form-group refill_comman">
            <label>Refill days</label>
            <input type="text" placeholder="30" class="form-control" min="0" name="refill_days" value="{{isset($jsonObject->refill_days) ? $jsonObject->refill_days: 0}}">
        </div>
    </div>
</div>
<div class="service-mode__wrapper">
    <div class="switch-form__group">
        <label class="switch-form"><input type="checkbox" name="cancel" id="cancel-new" @if ($serviceInfo->service_cancel == 1) checked @endif value="1">
            <span class="slider-form round">
            </span></label>
        <label for="cancel-new" class="switch-form-label">Cancel </label>
    </div>
</div>
<div class="row">
    <div class="col-md-6">
        <div class="form-group mb-4">
            <label for="bonus_add_amount">Overflow</label>
            <div class="input-group">
                <input name="overflow" value="{{ $serviceInfo->overflow }}" id="bonus_add_amount"
                    class="form-control" type="number">
                <div class="input-group-addon">%</div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <label for="downflow">Downflow</label>
        <div class="input-group">
            <input name="downflow" value="{{ $serviceInfo->downflow }}" id="downflow" class="form-control"
                type="number">
            <div class="input-group-addon">%</div>
        </div>
    </div>
</div>
<div class="form-group form-md-line-input" id="admin_note_div" style="display: none;">
    <label for="admin_note">Admin note</label>
    <textarea name="admin_note" id="admin_note" class="form-control"></textarea>
</div>
<input type="hidden" value="{{$serviceInfo->service_id}}" name="service_id" class="service_id" />
