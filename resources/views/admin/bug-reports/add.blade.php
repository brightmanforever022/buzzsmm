<div class="edit_user_payment_errors"></div>
<div class="edit_user_payment_success"></div>
@csrf
@method('POST')

<div class="col-lg-12">
    <div class="py-3">
        <label for="title" class="form-label">Bug or Features Title</label>
        <input type="text" name="title" id="title" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" />
    </div>
</div>

<div class="col-lg-12">
    <div class="py-3">
        <label for="desc" class="form-label">Breafly explain the bug issue you are facing or Feature that you are requesting.</label>
        <textarea name="desc" id="desc" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" >
        </textarea>
    </div>
</div>

<div class="col-lg-12">
    <div class="py-3">
        <label for="screenshot" class="form-label">
            Screenshot Link<br><span class="tx-color-03 tx-12">(Upload the screenshot to files section or anywhere else and paste the link)</span>
        </label>
        <input type="text" name="screenshot" id="screenshot" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" />
    </div>
</div>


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