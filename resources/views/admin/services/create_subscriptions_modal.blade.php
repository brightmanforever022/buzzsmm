<div class="form-group mb-4 aaaaa">
    <label class="form-group__service-name"><b>Service name</b></label>
    <input type="text" class="form-control" name="name" value="">
</div>
<div class="service-mode__block">
    <div class="form-group mb-4">
        <label><b>Service Category</b></label>
        <select class="form-control" name="category">
            <option value="0">Please select a category..</option>
            @if (!empty($categories))
                @foreach ($categories as $category)
                    <option value="{{ $category->category_id }}">{{ $category->category_name }}</option>
                @endforeach
            @endif
        </select>
    </div>
</div>
<input type="hidden" name="package" value="11" />
<div class="service-mode__block" id="service_type">
    <div class="form-group mb-4">
        <label><b>Subscription type</b></label>
        <select class="form-control" name="subscription_type" id="subscription_package">
            <option value="1">Instagram Automatic (Like, Comments, Saves, Impressions) - Unlimited</option>
            <option value="2">Instagram Automatic (Views) - Unlimited</option>
            <option value="3">TikTok Auto (Likes, Shares, Comments, Views)</option>
            <option value="4">Threads Auto (Likes, Comments, Shares, Reshares) Beta</option>
            <option value="5">Telegram Auto (Views, Reactions, Comments, Shares)</option>
            <option value="6">Facebook Auto (Likes, Comments, Shares - For pages only)</option>
            <option value="7">VK Posts Auto (Likes, Comments, Shares, Views)</option>
            <option value="8">Youtube Auto (Views, Likes, Dislikes, Comments)</option>
            <option value="9">YouTube Streams Auto (Views, Likes, Dislikes, Comments)</option>
            <option value="10">Youtube Shorts Auto (Views, Likes, Dislikes, Comments)</option>
            <option value="11">Twitter Auto (Likes, Tweets, Retweets, Comments)</option>
            <option value="12">Twitter Auto (Views)</option>
            <!-- <option value="14">Instagram Automatic Like - Timed</option>
            <option value="15">Instagram Automatic View - Timed</option> -->
            <!-- <option value="15">Twitter Auto (Views)</option> -->
        </select>
    </div>
</div>
<div id="auto_wrapper" class="service-mode__wrapper">
    <div class="service-mode__block">
        <div class="form-group mb-4">
            <label><b>Mode</b></label>
            <select class="form-control" name="mode" id="serviceMode">
                <option selected value="1">Manual</option>
                <option value="2">Automatic (API)</option>
            </select>
        </div>
    </div>
    <div id="autoMode" style="display: none">
        <div class="service-mode__block" style="position: relative;">
            <div class="form-group mb-4">
                <label><b>Service Provider</b></label>
                <select class="form-control" name="provider" id="provider">
                    <option value="0">Please select a service provider..</option>
                    @if (!empty($providers))
                        @foreach ($providers as $provider)
                            <option value="{{ $provider->id }}">{{ $provider->api_name }}</option>
                        @endforeach
                    @endif
                    $return .= '
                </select>
            </div>
        </div>
        <img id="loader_input" src="https://i.gifer.com/VAyR.gif" alt="Loading..." style="display:none; margin-top: 15px;width: 30px;height: 30px;">
        <div id="provider_service">
        </div>
    </div>
</div>
<div id="auto_sync_details">
    <div class="form-group mb-4">
        <label class="form-group__service-name"><b>Service price (Rate per 1000)</b></label>
        <input type="text" class="form-control" name="price" value="">
    </div>
    <div class="row mb-4">
        <div class="col-md-6 form-group">
            <label class="form-group__service-name"><b>Minimum order</b></label>
            <input type="text" class="form-control" name="min" value="">
        </div>
        <div class="col-md-6 form-group">
            <label class="form-group__service-name"><b>Maximum order</b></label>
            <input type="text" class="form-control" name="max" value="">
        </div>
    </div>
</div>
<!-- <div id="limited">
    <div class="form-group mb-4">
        <label class="form-group__service-name"><b>Service price</b></label>
        <input type="text" class="form-control" name="limited_price" value="">
    </div>
    <div class="row mb-4">
        <div class="col-md-6 form-group">
            <label class="form-group__service-name"><b>Post limit</b></label>
            <input type="text" class="form-control" name="autopost" value="">
        </div>
        <div class="col-md-6 form-group">
            <label class="form-group__service-name"><b>Order Quantity</b></label>
            <input type="text" class="form-control" name="limited_min" value="">
        </div>
    </div>
    <div class="form-group mb-4">
        <label class="form-group__service-name"><b>Package Time <small>(day)</small></b></label>
        <input type="text" class="form-control" name="autotime" value="">
    </div>
</div> -->
<hr>
<!-- <div class="service-mode__block">
    <div class="form-group mb-4">
        <label><b>Hidden Service</b></label>
        <select class="form-control" name="service_secret">
            <option value="2">No</option>
            <option value="1">Yes</option>
        </select>
    </div>
</div>
<div class="service-mode__block">
    <div class="form-group mb-4">
        <label><b>Service Speed</b></label>
        <select class="form-control" name="service_speed">
            <option value="1">Slow</option>
            <option value="2">Sometimes Slow</option>
            <option value="3">Normal</option>
            <option value="4">Fast</option>
        </select>
    </div>
</div> -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="form-group">
            <label for="bonus_add_amount"><b>Overflow</b></label>
            <div class="input-group">
                <input name="overflow" value="" id="bonus_add_amount" class="form-control" type="number">
                <div class="input-group-addon">%</div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <label for="downflow"><b>Downflow</b></label>
        <div class="input-group">
            <input name="downflow" value="" id="downflow" class="form-control" type="number">
            <div class="input-group-addon">%</div>
        </div>
    </div>
</div>
<div class="container-fluid">
    <div class="row mb-4">
        <div class="pull-right" style="text-align: right;width: 100%;">
            <a onclick="secret_note_display()" style="color: #3485f6;cursor: pointer;"><i class="fa fa-edit"></i>
                Add admin secrete note</a>
        </div>
    </div>
</div>
<div class="form-group form-md-line-input" id="admin_note_div" style="display: none;">
    <label for="admin_note"><b>Admin note</b></label>
    <textarea name="admin_note" id="admin_note" class="form-control"></textarea>
</div>
