$(document).on("change", "#provider_service", function() {
    var service_price  = $(this).find(':selected').data('price');
    var service_provider_price  = $(this).find(':selected').data('price');
    var service_min    = $(this).find(':selected').data('min');
    var service_max    = $(this).find(':selected').data('max');

    $("#auto_sync_details").html('<div id="rate_type" class="form-group form-group__provider-block"><label>Rate per 1000</label><div class="synchronization-block"><div class="synchronization-block__left"><div class="synchronization-block__left-percent"><div class="synchronization-block__left-title">Fixed, 1.00</div><input type="number" class="synchronization-block__left-input" id="auto_rate_fixed" name="auto_rate_fixed" placeholder="0" value="0"></div><div class="synchronization-block__left-fixed"><div class="synchronization-block__left-title">Percent, %</div><input type="number" class="synchronization-block__left-input" id="auto_rate_percent" name="auto_rate_percent" placeholder="0" value="0"></div></div><div class="synchronization-block__right"><div class="synchronization-block__right-price"><input type="hidden" name="price" value="'+service_price+'" id="rate"/> <div class="synchronization-block__right-price-total">'+service_price+'</div><div class="synchronization-block__right-price-provider"><span>'+service_provider_price+'</span></div></div><div class="synchronization-block__right-switch"><label class="switch"><input type="checkbox" id="auto_rate_checkbox" name="sync_rate" checked="" value="1"><span class="slider round"></span></label></div></div></div></div><div class="row"><div class="col-md-6"><div class="form-group form-group__provider-block"><label>Min order</label><div class="form-group__provider-value">'+service_min+'</div><div class="form-group"><div class="input-group"><input type="number" class="form-control" id="min" name="min" readonly="" value="'+service_min+'"><div class="input-group-addon"><label class="switch"><input type="checkbox" id="auto_min" name="sync_min" checked="" value="1"><span class="slider round"></span></label></div></div></div></div></div><div class="col-md-6"><div class="form-group form-group__provider-block"><label>Max order</label><div class="form-group__provider-value">'+service_max+'</div><div class="form-group"><div class="input-group"><input type="number" class="form-control" id="max" name="max" readonly="" value="'+service_max+'"><div class="input-group-addon"><label class="switch"><input type="checkbox" id="auto_max" name="sync_max" checked="" value="1"><span class="slider round"></span></label></div></div></div></div></div></div><div class="switch-form__group" style="margin-bottom: 10px;"><label class="switch-form"><input type="checkbox" name="sync_status" id="sync-status-switch" value="1" checked=""><span class="slider-form round"></span></label><label for="sync-status-switch" class="switch-form-label">Sync service status with provider</label></div>');
    //   $("#auto_min").val(service_min).prop('readonly', true);
    //   $("#auto_max").val(service_max).prop('readonly', true);

});

$(document).on('change', '#auto_rate_checkbox', function (e) {
    var service_price  = $("#provider_service").find(':selected').data('price');
    // var service_provider_price  = $("#provider_service").find(':selected').data('price');
    var service_provider_price  = $("#provider_service").find(':selected').data('api_price');
    if($(this).is(":checked")){
        $('#rate_type').html('<label>Rate per 1000</label><div class="synchronization-block"><div class="synchronization-block__left"><div class="synchronization-block__left-percent"><div class="synchronization-block__left-title">Fixed, 1.00</div><input type="number" class="synchronization-block__left-input" id="auto_rate_fixed" name="auto_rate_fixed" placeholder="0" value="0"></div><div class="synchronization-block__left-fixed"><div class="synchronization-block__left-title">Percent, %</div><input type="number" class="synchronization-block__left-input" id="auto_rate_percent" name="auto_rate_percent" placeholder="0" value="0"></div></div><div class="synchronization-block__right"> <input type="hidden" name="price" value="'+service_price+'" id="rate"/> <div class="synchronization-block__right-price"><div class="synchronization-block__right-price-total">'+service_price+'</div><div class="synchronization-block__right-price-provider"><span>'+service_provider_price+'</span></div></div><div class="synchronization-block__right-switch"><label class="switch"><input type="checkbox" id="auto_rate_checkbox" name="sync_rate" checked="" value="1"><span class="slider round"></span></label></div></div></div>');
    }else if($(this).is(":not(:checked)")){
        $('#rate_type').html('<label>Rate per 1000</label><div class="form-group__provider-value"><span>'+service_price+'</span></div><div class="form-group"><div class="input-group"><input type="number" class="form-control" min="0" step="0.001" name="price" value=""><div class="input-group-addon"><label class="switch"><input type="checkbox" id="auto_rate_checkbox" name="sync_rate" value="0"><span class="slider round"></span></label></div></div></div>');
    }
});

  $(document).on('change', '#auto_min', function (e) {
    e.preventDefault();
    var service_min    = $("#provider_service").find(':selected').data('min');
     if($(this).is(":checked")){
         $("#min").val(service_min);
         $("#min").prop('readonly', true);
      }
      else if($(this).is(":not(:checked)")){
          $("#min").prop('readonly', false);
      }
  });

  $(document).on('change', '#auto_max', function (e) {
    var service_max    = $("#provider_service").find(':selected').data('max');
     if($(this).is(":checked")){
         $("#max").val(service_max);
         $("#max").prop('readonly', true);
      }
      else if($(this).is(":not(:checked)")){
          $("#max").prop('readonly', false);
      }
  });
  

function formatCurrency(total) {
    var neg = false;
    if (total < 0) {
        neg = true;
        total = Math.abs(total);
    }
    return parseFloat(total, 10).toFixed(3).replace(/(\d)(?=(\d{3})+\.)/g, "$1,").toString();
}

// $(document).on('keyup', '#auto_rate_fixed', function (e) {
//      console.log("fixed....")
//     if($('#auto_rate_fixed').val() === ""){
//         $('#auto_rate_fixed').val(0);
//     }
//     // var service_price  = $("#provider_service").find(':selected').data('price');
//     var service_price  = $('#selected_price').val();
//     var percentage = $('#auto_rate_percent').val();
//     var per_to_add = (service_price/100)*percentage;
//     var to_add = $('#auto_rate_fixed').val();
//     var total = service_price + parseInt(to_add) + per_to_add;
//     total = formatCurrency(total);
//     $('#rate').val(total);
//     $('.synchronization-block__right-price-total').html(total);
// });

// $(document).on('keyup', '#auto_rate_percent', function (e) {
//     console.log("percentage....")
//     if($('#auto_rate_percent').val() === ""){
//         $('#auto_rate_percent').val(0);
//     }
//     // var service_price  = $("#provider_service").find(':selected').data('price');
//     var service_price  = $('#selected_price').val();
//     var percentage = $('#auto_rate_percent').val();
//     var per_to_add = (service_price/100)*percentage;
//     var to_add = $('#auto_rate_fixed').val();
//     var total = service_price + parseInt(to_add) + per_to_add;
//     total = formatCurrency(total);
//     $('#rate').val(total);
//     $('.synchronization-block__right-price-total').html(total);
// });
$(document).on('keyup', '#auto_rate_fixed', function (e) {
    if($('#auto_rate_fixed').val() === ""){
        $('#auto_rate_fixed').val(0);
    }
    var service_price  = $('#selected_price').val();

    var percentage = $('#auto_rate_percent').val();
    
    var per_to_add = 0;
    if (percentage != 0) {
        per_to_add = (service_price / 100) * percentage;
    }

    var to_add = $('#auto_rate_fixed').val();

    var total = parseFloat(service_price) + parseFloat(to_add) + parseFloat(per_to_add);

    total = formatCurrency(total);
    $('#rate').val(total);
    $('.synchronization-block__right-price-total').html(total);
});

$(document).on('keyup', '#auto_rate_percent', function (e) {
    if($('#auto_rate_percent').val() === ""){
        $('#auto_rate_percent').val(0);
    }
    var service_price  = $('#selected_price').val();
    var percentage = $('#auto_rate_percent').val();
    var per_to_add = 0;
    if (percentage != 0) {
        per_to_add = (service_price / 100) * percentage;
    }
    var to_add = $('#auto_rate_fixed').val();
    var total = parseFloat(service_price) + parseFloat(to_add) + parseFloat(per_to_add);
    total = formatCurrency(total);
    $('#rate').val(total);
    $('.synchronization-block__right-price-total').html(total);
});
