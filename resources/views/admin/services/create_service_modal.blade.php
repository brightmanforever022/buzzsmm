<input type="hidden" name="service_sync_status" id="service_sync_status" value="1"/>
<div class="form-group mb-4">
    <label class="form-group__service-name"><b>Service name</b></label>
    <input type="text" class="form-control" name="name" value="">
</div>
<div class="service-mode__block">
    <div class="form-group mb-4">
        <label><b>Service category</b></label>
        <select class="form-select" name="category">
            <option value="">Please select a category..</option>
            @if(!empty($categories))
                @foreach ($categories as $category)
                    <option value="{{$category->category_id}}">{{$category->category_name}}</option>
                @endforeach
            @endempty
        </select>
    </div>
</div>

<div id="auto_wrapper" class="service-mode__wrapper">
    <div class="service-mode__block">
        <div class="form-group mb-4">
            <label><b>Mode</b></label>
            <select class="form-select" name="mode" id="serviceMode">
                <option value="1">Manual</option>
                <option value="2">Automatic (API)</option>
            </select>
        </div>
    </div>
    <div class="service-mode__block" id="service_provider" style="position: relative;">
        <div class="form-group mb-4">
            <label><b>Provider</b></label>
            <select class="form-select" name="provider" id="provider">
                <option value="0">Please select a service provider..</option>
                @if($providers->count() > 0)
                    @foreach ($providers as $provider)
                        <option value="{{$provider->id}}">{{$provider->api_name}}</option>
                    @endforeach
                @endif
            </select>
            <img id="loader_input" src="https://i.gifer.com/VAyR.gif" alt="Loading..." style="display:none; margin-top: 15px;width: 30px;height: 30px;">
        </div>
        <div id="provider_service">
            <!-- <select class="form-control select-chosen" name="service" id="service_select2"></select> -->
        </div>
    </div>
    <div id="autoMode" style="display:none">
        <div class="service-mode__block">
            <div class="form-group mb-4">
                <label><b>Service type</b></label>
                <select class="form-select" name="package" id="package">
                    <option value="1">Service</option>
                    <option value="2">Package</option>
                    <option value="3">Custom Comments</option>
                    <option value="4">Custom Comments Package</option>
                    <option value="5">Mentions</option>
                    <option value="6">mentions hashtag</option>
                    <option value="7">Mentions custom list</option>
                    <option value="9">Mentions user followers</option>
                    <option value="10">Mentions media likers</option>
                    <option value="11">Subscription</option>
                    <option value="16">Mentions with hashtag</option>
                    <option value="19">SEO</option>
                    <option value="20">Poll</option>
                    <option value="21">Comment Replies</option>
                    <option value="22">Comment Likes</option>
                    <option value="23">Invites From Groups</option>
                </select>
            </div>
        </div>
        <div class="service-mode__block">
            <div class="form-group mb-4">
                <label><b>Dripfeed</b></label>
                <select class="form-select" name="dripfeed">
                    <option value="1">Inactive</option>
                    <option value="2">Active</option>
                </select>
            </div>
        </div>
        <!-- <div class="service-mode__block">
            <div class="form-group mb-4">
                <label><b>Cancel</b></label>
                <select class="form-select" name="cancel">
                    <option value="1">Allow</option>
                    <option value="0">Disallow</option>
                </select>
            </div>
        </div> -->
        
        <div class="service-mode__block" style="display:none">
            <div class="form-group mb-4">
                <label><b>Pricing over the purchase price</b></label>
                <select class="form-select" name="saleprice_cal" id="saleprice_cal">
                    <option value="normal">No</option>
                    <option value="percent">Add % to the purchase price </option>
                    <option value="amount">Add amount to the purchase price </option>
                </select>
            </div>
        </div>
        <div class="form-group mb-4" style="display:none">
            <label class="form-group__service-name">Price</label>
            <input type="text" class="form-control" name="saleprice" value="">
        </div>
        <!-- <div class="service-mode__block">
            <div class="form-group mb-4">
                <label><b>Dripfeed</b></label>
                <select class="form-select" name="dripfeed">
                    <option value="1">Inactive</option>
                    <option value="2">Active</option>
                </select>
            </div>
        </div> -->
    </div>
</div>

<div id="manual_mode" class="service-mode__wrapper" style="display: none;">
    <div class="row">
        <div class="col-md-6 service-mode__block ">
            <div style="display: none;" class="form-group mb-4">
                <label><b>Check Instagram profile privacy</b>?</label>
                <select class="form-select" name="instagram_private">
                    <option value="1">No</option>
                    <option value="2">Yes</option>
                </select>
            </div>
        </div>
        <!-- <div class="col-md-12 service-mode__block ">
            <div class="form-group mb-4">
                <label><b>Start count</b></label>
                <select class="form-select" name="start_count">
                    <option value="none" selected="">No</option>
                    <option value="instagram_follower">Instagram follower count</option>
                    <option value="instagram_photo">Instagram post likes count</option>
                    <option value="instagram_comments">Instagram comments count</option>
                    <option value="instagram_views">Instagram views count</option>
                    <option value="instagram_story_views">Instagram story views count</option>
                    <option value="facebook_post_likes">Facebook post likes</option>
                    <option value="facebook_post_comments">Facebook post comments count</option>
                    <option value="facebook_page_likes">Facebook Page likes</option>
                    <option value="twitter_likes">Twitter Likes</option>
                    <option value="twitter_followers">Twitter Followers</option>
                    <option value="twitter_retweets">Twitter Re-tweets</option>
                    <option value="twitter_comments">Twitter Comments</option>
                    <option value="youtube_subscribers">Youtube Subscribers</option>
                    <option value="youtube_likes">Youtube Likes</option>
                    <option value="youtube_comments">Youtube Comments</option>
                    <option value="youtube_views">Youtube Views</option>
                </select>
            </div>
        </div> -->
    </div>
    <div style="display: none;" class="row">
        <div style="display: none;" class="col-md-6 service-mode__block">
            <div style="display: none;" class="form-group mb-4">
                <label><b>Enter multiple order to the same link</b>?</label>
                <select class="form-select" name="instagram_second">
                    <option value="2">Yes</option>
                    <option value="1">No</option>
                </select>
            </div>
        </div>
    </div>
</div>

<div id="auto_sync_details">
    <div class="form-group mb-4">
        <label class="form-group__service-name"><b>Service price (Rate per 1000</b>)</label>
        <input id="auto_price" type="text" class="form-control" name="price" value="">
        <!-- <div class="input-group-addon">
            <label class="switch">
                <input type="checkbox" id="auto_rate_checkbox" name="sync_rate" value="0">
                <span class="slider round"></span>
            </label>
        </div> -->
    </div>

    <div class="form-group mb-4">
        <label class="form-group__service-name"><b>Service Description</b></label>
        <textarea class="form-control" name="description" rows="4"></textarea>
    </div>

    <div class="row mb-4" id="min_max_order_div">
        <div class="col-md-6 form-group">
            <label class="form-group__service-name"><b>Minimum order</b></label>
            <input id="auto_min" type="text" class="form-control" name="min" value="">
        </div>

        <div class="col-md-6 form-group">
            <label class="form-group__service-name"><b>Maximum order</b></label>
            <input type="text" id="auto_max" class="form-control" name="max" value="">
        </div>
    </div>

</div>

<hr>
<div class="service-mode__block">
    <div class="form-group mb-4">
        <label><b>How should the order be? With</b>:</label>
        <select class="form-select" name="want_username">
            <option value="1">Link</option>
            <option value="2">Username</option>
        </select>
    </div>
</div>

<!-- <div class="service-mode__block">
    <div class="form-group mb-4">
        <label>Hidden Service</label>
        <select class="form-select" name="secret">
            <option value="2">No</option>
            <option value="1">Yes</option>
        </select>
    </div>
</div>

<div class="service-mode__block">
    <div class="form-group mb-4">
        <label>Service Speed</label>
        <select class="form-select" name="speed">
            <option value="1">Slow</option>
            <option value="2">Sometimes Slow</option>
            <option value="3">Normal</option>
            <option value="4">Fast</option>
        </select>
    </div>
</div> -->
<div class="service-mode__wrapper">
    <div class="switch-form__group">
        <label class="switch-form">
            <input type="checkbox" name="refill" id="refill-new" value="1">
            <span class="slider-form round">
            </span></label>
        <label for="refill-new" class="switch-form-label">Refill </label>
    </div>
    <div id="refill_box">
        <div class="form-group refill_comman" style="margin-top: 15px;">
            <label>Refill type</label>
            <select class="form-control valid" name="refill_type" id="refill_type" aria-invalid="false">
                <option value="manual">Manual</option>
                <option value="provider" id="provider_option" >Provider</option>
                <option value="paid_order" id="paid_order_option" >Paid Order</option>
            </select>
        </div>   
        <div class="form-group mb-4 service_provider_div paid_order" id="service_provider_div">
            <label>Provider</label>
            <select class="form-control provider" name="refill_provider" id="refill_provider">
                <option value="0">Please select a service provider</option>
                @if($providers->count() > 0)
                    @foreach ($providers as $provider)
                        <option value="{{$provider->id}}">{{$provider->api_name}}</option>
                    @endforeach
                @endif
            </select>
        </div>
        <div class="refill_provider_service paid_order" id="refill_provider_service">
            <div class="form-group mb-4 service_div">
                <label>Service</label>
                <select class="form-control select-chosen" name="refill_service">
                </select>
            </div>
        </div>
        <div class="form-group mb-4 count_div paid_order" id="count_div">
            <div class="form-group mb-4 service_div">
                <label>Refill Percent (%)</label>
                <input type="text" placeholder="1" min="0" class="form-control" name="refill_percent">
            </div>
        </div>
        <div class="form-group refill_comman">
            <label>Minimum quantity to refill</label>
            <input type="text" placeholder="1" min="0" class="form-control" name="refill_minimal_quantity">
        </div>
        <div class="form-group refill_comman">
            <label>Refill days</label>
            <input type="text" placeholder="30" class="form-control" min="0" name="refill_days">
        </div>
    </div>
</div>
<div class="service-mode__wrapper">
    <div class="switch-form__group">
        <label class="switch-form"><input type="checkbox" name="cancel" id="cancel-new" value="1">
            <span class="slider-form round">
            </span>
        </label>
        <label for="cancel-new" class="switch-form-label">Cancel </label>
    </div>
</div>
<div class="row mb-4">
    <div class="col-md-6">
        <div class="form-group">
            <label for="bonus_add_amount"><b>Overflow</b></label>
            <div class="input-group">
                <input name="overflow" placeholder="0" value="" id="bonus_add_amount" class="form-control" type="number">
                <div class="input-group-addon">%</div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <label for="downflow"><b>Downflow</b></label>
        <div class="input-group">
            <input name="downflow" placeholder="0" value="" id="downflow" class="form-control"
                type="number">
            <div class="input-group-addon">%</div>
        </div>
    </div>
</div>
<div class="container-fluid">
    <div class="row">
        <div class="pull-right" style="text-align: right;width: 100%;">
            <a onclick="secret_note_display()" style="color: #3485f6;cursor: pointer;"><i class="fa fa-edit" aria-hidden="true"></i> Add admin secrete note</a>
        </div>
    </div>
</div>
<div class="form-group form-md-line-input mb-4" id="admin_note_div" style="display: none;">
    <label for="admin_note"><b>Admin note</b></label>
    <textarea name="admin_note" id="admin_note" class="form-control"></textarea>
</div>

