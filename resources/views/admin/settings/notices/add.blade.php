<div class="edit_user_payment_errors"></div>
<div class="edit_user_payment_success"></div>
@csrf
@method('POST')

<div class="col-lg-12">
    <div class="py-3">
        <label for="notice_subject" class="form-label"><b>Notice Subject (Upto 100 Characters)</b></label>
        <input type="text" name="notice_subject" id="notice_subject" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" />
    </div>
</div>

<div class="col-lg-12">
    <div class="py-3">
        <label for="notice_msg" class="form-label"><b>Notice Message (EG: Twitter Fixed)</b></label>
        <textarea name="notice_msg" id="notice_msg" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" >
        </textarea>
    </div>
</div>

<div class="col-lg-12">
    <div class="py-3">
        <label for="method_type" class="form-label"><b>Registration page</b></label>
        <select name="method_type" id="method_type" class="form-select form-select-solid">
            <option value="success">✅ Success</option>
            <option value="warning">⚠️ Warning</option>
            <option value="info">ℹ️ Info</option>
            <option value="error">❌ Issue</option>
        </select>
    </div>
</div>

<div class="col-lg-12">
    <div class="py-3">
        <label for="notice_time_limit" class="form-label"><b>Notice Limit(Date till the notice will be shown)</b></label>
        <input type="date" name="notice_time_limit" id="notice_time_limit" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" />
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