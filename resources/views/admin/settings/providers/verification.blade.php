<div class="edit_user_payment_errors"></div>
<div class="edit_user_payment_success"></div>
@csrf
@method('POST')

<div class="col-lg-12">
    <div class="py-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" name="password" id="password" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" />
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