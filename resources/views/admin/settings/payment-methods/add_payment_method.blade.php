<div class="edit_payment_method_errors"></div>
<div class="edit_payment_method_success"></div>
@csrf
@method('POST')
<div class="scrollbar force-overflow" id="style-3" style="background-color: transparent;">
    <div class="search_bar_div mb-3">
        <input type="text" name="search_bar" id="search_bar_text" class="form-control" />
    </div>
    @foreach($methodListData as $key => $payment)
    <div class="form-group">
        <label class="label-title"><b>{{$key}}</b></label>
        @foreach($payment as $p)
        <label class="form-group__service-name">
            <input name="payment_method" type="radio" value="{{$p['id']}}" class="ckkBox val" @if($p['isChecked'] == "checked") disabled @endif/>
            <span>{{$p['method_name']}}</span>
        </label>
        @endforeach
    </div>
    @endforeach
</div>
<!-- <div class="form-group">
    <label class="label-title"><b>Select Payment Method</b></label>
    <select name="payment_method" class="form-control select2" style="width: 100%;">
        @foreach($methodListData as $key => $payment)
            <optgroup label="{{ $key }}">
                @foreach($payment as $p)
                    <option value="{{ $p['id'] }}" @if($p['isChecked'] == "checked") disabled @endif>
                        {{ $p['method_name'] }}
                    </option>
                @endforeach
            </optgroup>
        @endforeach
    </select>
</div> -->
<!-- <select name="payment_method" id="payment_method" class="js-states form-control">
    @foreach($methodListData as $key => $payment)
        <optgroup label="{{ $key }}">
            @foreach($payment as $p)
                <option value="{{ $p['id'] }}" @if($p['isChecked'] == "checked") disabled @endif>
                    <span>
                        {{ $p['method_name'] }}
                    </span>
                </option>
            @endforeach
        </optgroup>
    @endforeach
</select> -->
<!-- <select name="payment_method" id="payment_method" class="form-control select2">
    @foreach($methodListData as $key => $payment)
        <optgroup label="{{ $key }}">
            @foreach($payment as $p)
                <option value="{{ $p['id'] }}" @if($p['isChecked'] == "checked") disabled @endif>
                    {{ $p['method_name'] }}
                </option>
            @endforeach
        </optgroup>
    @endforeach
</select> -->
<style>
    .scrollbar
    {
        margin-left: 30px;
        height: 300px;
        background: #F5F5F5;
        overflow-y: scroll;
        margin-bottom: 25px;
    }
    .force-overflow
    {
        min-height: 350px;
    }
    #style-3::-webkit-scrollbar-track
    {
        -webkit-box-shadow: inset 0 0 6px rgba(0,0,0,0.3);
        background-color: #F5F5F5;
    }

    #style-3::-webkit-scrollbar
    {
        width: 6px;
        background-color: #F5F5F5;
    }

    #style-3::-webkit-scrollbar-thumb
    {
        background-color: #000000;
    }
</style>
