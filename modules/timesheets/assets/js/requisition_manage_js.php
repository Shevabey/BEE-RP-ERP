<script>
  var addnewkpi;
  var table_registration_leave = $('table.table-table_registration_leave');
  var table_additional_timesheets  = $('table.table-table_additional_timesheets');
  var table_need_approval  = $('table.table-table_need_approval');
  var rest_time = 0;
  var time = 0;
  var hour_working;
  var number_day_off = <?php echo html_entity_decode($number_day_off); ?>;

  (function(){
    "use strict";

    $('.fc-datetimepicker').datetimepicker();

    var requisitionServerParams = {
      "status_filter": "[name='status_filter[]']",
      "rel_type_filter": "[name='rel_type_filter[]']",
      "chose": "[name='chose']",
      "department_filter": "[name='department_filter']",
    };    

    var table_contract = $('.table-table_contract');
    initDataTable(table_registration_leave,admin_url + 'timesheets/table_registration_leave', undefined, undefined,requisitionServerParams, [1, 'desc']);
    
    //hide first column
    var hidden_columns = [0];
    $(table_registration_leave).DataTable().columns(hidden_columns).visible(false, false);
    $.each(requisitionServerParams, function() {
      $('#status_filter').on('change', function() {
        table_registration_leave.DataTable().ajax.reload()
        .columns.adjust();
      });
      
      $('#rel_type_filter').on('change', function() {
        table_registration_leave.DataTable().ajax.reload()
        .columns.adjust();
      });
      
      $('#chose').on('change', function() {
        table_registration_leave.DataTable().ajax.reload()
        .columns.adjust();
      });
      
      $('#department_filter').on('change', function() {
        table_registration_leave.DataTable().ajax.reload()
        .columns.adjust();
      });
    });

    var needApproveServerParams = {
      "approve_rel_type_filter": "[name='approve_rel_type_filter[]']",
      "need_approval_department_filter": "[name='need_approval_department_filter']",
    }; 
    initDataTable(table_need_approval,admin_url + 'timesheets/table_need_approval', undefined, undefined,needApproveServerParams, [1, 'desc']);
    $.each(needApproveServerParams, function() {
      $('#approve_rel_type_filter').on('change', function() {
        table_need_approval.DataTable().ajax.reload()
        .columns.adjust();
      });
      $('#need_approval_department_filter').on('change', function() {
        table_need_approval.DataTable().ajax.reload()
        .columns.adjust();
      });
    });

    
    var addtimesheetServerParams = {
      "status_filter_ats": "[name='status_filter_ats[]']",
      "rel_type_filter_ats": "[name='rel_type_filter_ats[]']",
      "chose_ats": "[name='chose_ats']",
      "department_ats": "[name='department_ats']",
    };

    initDataTable(table_additional_timesheets,admin_url + 'timesheets/table_additional_timesheets', undefined, undefined,addtimesheetServerParams, [3, 'desc']); 
    $.each(addtimesheetServerParams, function() {
      $('#status_filter_ats').on('change', function() {
        table_additional_timesheets.DataTable().ajax.reload()
        .columns.adjust();
      });

      $('#rel_type_filter_ats').on('change', function() {
        table_additional_timesheets.DataTable().ajax.reload()
        .columns.adjust();
      });

      $('#chose_ats').on('change', function() {
        table_additional_timesheets.DataTable().ajax.reload()
        .columns.adjust();
      });

      $('#department_ats').on('change', function() {
        table_additional_timesheets.DataTable().ajax.reload()
        .columns.adjust();
      });
    });

    // ^^^ FILTER ADN DATA TABLE^^^ \\

    $('#type_of_leave').on('change', function() {
      var value = $('select[name="type_of_leave"]').val();
      if(value != ''){
        $('div[id="number_days_off_2"]').removeClass('hide');
        var number_day_off = <?php echo html_entity_decode($number_day_off); ?>;
        if(($('input[name="number_of_leaving_day"]').val() > number_day_off)){
          $('button[type="submit"]').attr('disabled', 'true');
        }else{
          $('button[type="submit"]').removeAttr('disabled');
        }
      }else{
        $('div[id="number_days_off_2"]').addClass('hide');
        $('button[type="submit"]').removeAttr('disabled');
      }
    });

    $('#rel_type').on('change', function() {
      checkStaffShiftAvailability();
      $("#requisition-form").validate().destroy()
      var validationRules = {
        rel_type: 'required',
        start_time: 'required',
        end_time: 'required',
        subject: 'required',
      };
      var value = $(this).children("option:selected").val();
      $('.btn-submit').removeAttr('disabled');    

      if (value == 8){
        $('div[id="type_of_leave"]').removeClass('hide');
        $('div[id="type"]').removeClass('col-md-12').addClass('col-md-6');
        $.extend(validationRules, {
          type_of_leave:  'required',
        });

        $('select[name="type_of_leave"]').change(function(){
          get_day_from_date();
        });
      } else {
        $('div[id="type_of_leave"]').addClass('hide');
        $('div[id="type"]').removeClass('col-md-6').addClass('col-md-12');
      }

      if(value == 1 || value == 8 || value == 9)
      {
        $.extend(validationRules, {
          number_of_leaving_day:  'required',
        });

        $('.approx-fr').removeClass('hide');
        $('#number_of_leaving_day').trigger('input');
        $('div[id="number_days_off_2"]').removeClass('hide');
        get_day_from_date();
        // $('div[id="number_days_off"]').removeClass('hide');
      }else{
        // $('div[id="number_days_off"]').addClass('hide');
        $('div[id="number_days_off_2"]').addClass('hide');
        $('.approx-fr').addClass('hide');
      }

      // LATE FOR WORK AND EARLY GO HOME
      if(value == 2 || value == 6){
        $("#requisition-form").validate().destroy()
        var validationRules = {
          rel_type: 'required',
          start_time_s: 'required',
          subject: 'required',
        };
        $('.date_input').addClass('hide');
        $('.datetime_input').removeClass('hide');
        $("div.end_time").addClass('hide');
        $('#requisition-form input[name="end_time"]').val("<?php echo html_entity_decode($current_date) ?>");
        $("div.start_time").removeClass('col-md-6');
        $("div.start_time").addClass('col-md-12');
      } else {
        $('.date_input').removeClass('hide');
        $('.datetime_input').addClass('hide');
        $("div.end_time").removeClass('hide');
        $('#requisition-form input[name="end_time"]').val('');
        $("div.start_time").addClass('col-md-6');
        $("div.start_time").removeClass('col-md-12');
      }

      /*GO ON BUSSINESS*/
      if(value == 4)
      {
        $('div[id="div_according_to_the_plan"]').removeClass('hide');
        $('div[id="advance_payment_rq"]').removeClass('hide');
        // $("div.start_time").removeClass('hide');
      }else{
        $('div[id="div_according_to_the_plan"]').addClass('hide');
        $('div[id="advance_payment_rq"]').addClass('hide');
      }

      /*nghi viêc*/
      // if(value == 5){
      //   /*set date value because input is required*/
      //   $('#requisition-form input[name="start_time"]').val("<?php echo html_entity_decode($current_date) ?>");
      //   $('#requisition-form input[name="end_time"]').val("<?php echo html_entity_decode($current_date) ?>");

      //   $("div.start_time ").addClass('hide');
      //   $("div.end_time").addClass('hide'); 
      // }
      appValidateForm($('#requisition-form'), validationRules);
    });

    appValidateForm($('#requisition-form'), {
      subject: 'required',
      start_time:  'required',
      end_time: 'required',
      rel_type:'required',
    });

    <?php if(isset($additional_timesheets_id)){ ?>
      view_additional_timesheets(<?php echo html_entity_decode($additional_timesheets_id); ?>);
    <?php } ?>

    addnewkpi = $('.new-kpi-al').children().length;

    $("body").on('click', '.new_kpi', function() {
      //get position row
      var idrow = $(this).parents('.new-kpi-al').find('.get_id_row').attr("value");
      if ($(this).hasClass('disabled')) { return false; }

      var newkpi = $(this).parents('.new-kpi-al').find('#new_kpi').eq(0).clone().appendTo($(this).parents('.new-kpi-al'));

      newkpi.find('button[data-toggle="dropdown"]').remove();


      newkpi.find('label[for="used_to[0]"]').remove();
      newkpi.find('input[id="used_to[0]"]').attr('name', 'used_to[' + addnewkpi + ']').val('');
      newkpi.find('input[id="used_to[0]"]').attr('id', 'used_to[' + addnewkpi + ']').val('');


      newkpi.find('input[id="amoun_of_money[0]"]').attr('name', 'amoun_of_money[' + addnewkpi + ']').val('');
      newkpi.find('input[id="amoun_of_money[0]"]').attr('id', 'amoun_of_money[' + addnewkpi + ']').val('');
      newkpi.find('label[for="amoun_of_money[0]"]').remove();

      newkpi.find('div[name="button_add_kpi"]').removeAttr("style");

      newkpi.find('button[name="add"] i').removeClass('fa-plus').addClass('fa-minus');
      newkpi.find('button[name="add"]').removeClass('new_kpi').addClass('remove_kpi').removeClass('btn-success').addClass('btn-danger');

      newkpi.find('select').selectpicker('val', '');
      addnewkpi++;

      $("input[data-type='currency']").on({
        keyup: function() {        
          formatCurrency($(this));
        },
        blur: function() { 
          formatCurrency($(this), "blur");
        }
      });
    });

    $("body").on('click', '.remove_kpi', function() {
      $(this).parents('#new_kpi').remove();
    });

    $("input[data-type='currency']").on({
      keyup: function() {        
        formatCurrency($(this));
      },
      blur: function() { 
        formatCurrency($(this), "blur");
      }
    });


    $("#additional_day").change(function(){
      $.post(admin_url + 'timesheets/get_time_working',{date:$("#additional_day").val()}).done(function(response){
       response = JSON.parse(response);
       rest_time = parseInt(response.rest_time);
       hour_working = parseFloat(response.hour_working);
     });
    });


    $("#time_in").change(function(){
      var time_in = $("#time_in").val();
      var time_out = $("#time_out").val();
      if(time_out != '' && time_in != ''){

        if($('#timekeeping_type').val() == 'W'){
          if(timeToSeconds(time_in+':00') >= timeToSeconds('12:00:00') && timeToSeconds(time_in+':00') <= timeToSeconds('13:00:00')){
            time = (timeToSeconds(time_out+':00') - timeToSeconds('13:00:00')) / 3600;
          }else if(timeToSeconds(time_in+':00') >= timeToSeconds('13:00:00')){
            time = (timeToSeconds(time_out+':00') - timeToSeconds(time_in+':00')) / 3600;
          }else{
            time = (timeToSeconds(time_out+':00') - timeToSeconds(time_in+':00') - rest_time) / 3600;
          }
        }else{
          time = (timeToSeconds(time_out+':00') - timeToSeconds(time_in+':00')) / 3600;
        }
        if(time > hour_working){
          $('#timekeeping_value').val(hour_working);
        }else{
          if(time < 0){
            $('#timekeeping_value').val(0);
          }else{
            $('#timekeeping_value').val(time.toFixed(2));
          }
        }
      }
    });



    $("#time_out").change(function(){
      var time_in = $("#time_in").val();
      var time_out = $("#time_out").val();
      if(time_out != '' && time_in != ''){
        if($('#timekeeping_type').val() == 'W'){      
          if(timeToSeconds(time_in+':00') >= timeToSeconds('12:00:00') && timeToSeconds(time_in+':00') <= timeToSeconds('13:00:00')){
           time = (timeToSeconds(time_out+':00') - timeToSeconds('13:00:00')) / 3600;
         }else if(timeToSeconds(time_in+':00') >= timeToSeconds('13:00:00') || timeToSeconds(time_out+':00') <= timeToSeconds('12:00:00')){
           time = (timeToSeconds(time_out+':00') - timeToSeconds(time_in+':00')) / 3600;
         }else{
           time = (timeToSeconds(time_out+':00') - timeToSeconds(time_in+':00') - rest_time) / 3600;
         }
       }else{
         time = (timeToSeconds(time_out+':00') - timeToSeconds(time_in+':00')) / 3600;
       }
       if(time > hour_working){
        $('#timekeeping_value').val(hour_working);
      }else{
        if(time < 0){
          $('#timekeeping_value').val(0);
        }else{
          $('#timekeeping_value').val(time.toFixed(2));
        }
      }
      }
    });

    $("#start_time").change(function(){
      if(verifyShiftDate($(this))){
        get_day_from_date();
      }
    });

    $("#end_time").change(function(){
      if(verifyShiftDate($(this))){
        get_day_from_date();
      }
    });

    function get_day_from_date(){
      var data = {};
      let sisaCuti = 0;
      data.start_time = $("#start_time").val();
      data.end_time = $("#end_time").val();
      data.number_of_leaving_day = $("#number_of_leaving_day").val();
      data.staffid = $('input[name="userid"]').val();
      
      data.rel_type = $('select[name="rel_type"]').val();
      data.value = $('select[name="type_of_leave"]').val();

      $.post(admin_url + 'timesheets/calculate_number_days_off',data).done(function(response){
       response = JSON.parse(response);
       console.log(response);
       if(response.count == 0 && data.end_time && data.start_time){
        alert_float('danger', 'Your daily shift schedule is empty');
       }
       $('input[name="number_of_leaving_day"]').val(response.count);
       $('#number_days_off label').text('<?php echo _l('Number_of_leaving_day'); ?>: '+response.count);
      var number_of_leave_days_allowed = response.maxLeaveDay - response.leaveDay;
      if(( number_of_leave_days_allowed - response.count) > 0){
        sisaCuti = number_of_leave_days_allowed - response.count;
      };
      
      $('#number_of_max_leave').text('<?php echo _l('number_of_max_leave'); ?>: '+ response.maxLeaveDay );
      $('#number_of_days_off').text('<?php echo _l('number_of_days_off'); ?>: '+ response.leaveDay );
      $('#number_of_leave_days_allowed').text('<?php echo _l('number_of_leave_days_allowed'); ?>: '+ number_of_leave_days_allowed );
      $('#calculated_reamining_leave').text('<?php echo _l('number_of_calculated_reamining_leave'); ?>: '+ sisaCuti );

      if((response.count > number_of_leave_days_allowed) || (response.count < 1)){
        $('button[type="submit"]').attr('disabled', data.rel_type == 7 ? false : true);
      }else{
        $('button[type="submit"]').removeAttr('disabled');
      }
      });
    }

    $("#timekeeping_type").change(function(){
      var value = $("#timekeeping_type").val();
      if(value == 'OT'){
        $("#overtime_setting").removeClass('hide');
      }else{
        $("#overtime_setting").addClass('hide');
      }
    });

    var data_send_mail = {};
    <?php if(isset($send_mail_approve)){ ?>
      var sendMailApprove = <?php echo json_encode($send_mail_approve); ?>;
      data_send_mail = sendMailApprove; 
      data_send_mail.rel_id = sendMailApprove.rel_id;
      data_send_mail.rel_type = sendMailApprove.rel_type;
      data_send_mail.addedfrom = sendMailApprove.addedfrom;
      $.post(admin_url+'timesheets/send_mail', data_send_mail).done(function(response){
      });
    <?php } ?>
  })(jQuery);


  function btn_additional_timesheets(){
    "use strict";
    $('#additional_timesheets_modalss').modal();   
  }

  function new_requisition(){
    "use strict";
    $('#requisition_m').modal('show');
    checkStaffShiftAvailability();
    $('#leaveApplicationId').val('');
    $('button[type="submit"]').removeClass('hide');
    $('.edit-title').addClass('hide');
    $('.add-title').removeClass('hide');
    $("#subject").val('');
    $("#rel_type").val('').selectpicker('refresh').trigger('change');
    $('select[name="type_of_leave"]').val('').selectpicker('refresh').trigger('change');
    $("#followers_id").val('').selectpicker('refresh');
    $("#handover_recipients").val('').selectpicker('refresh');
    $("#reason").val('');
    $("#file").val('');
    $('#file-upload-container').removeClass('hide');
    $('#contract_attachments').addClass('hide').html('');
  }

  function validateFile(fileInput) {
    var fileError = document.getElementById('file-error');
    var maxSize = 2 * 1024 * 1024; 
    var validExtensions = ['pdf', 'jpg', 'jpeg', 'png'];
    
    fileError.style.display = 'none';
    fileError.textContent = '';
    
    if (fileInput.files.length > 0) {
        var file = fileInput.files[0];
        var fileSize = file.size;
        var fileName = file.name;
        var fileExtension = fileName.split('.').pop().toLowerCase();
        
        if (fileSize > maxSize) {
            fileError.textContent = "File size is too large. Please upload a file maximum 2 MB";
            fileError.style.display = 'block';
            fileInput.value = ''; 
            return false;
        }
      
    }
    
    return true;
}

function add_requisition(){
    "use strict";
    
    var fileInput = document.getElementById('file');
    var fileError = document.getElementById('file-error');
    var maxSize = 2 * 1024 * 1024;
    var validExtensions = ['pdf', 'jpg', 'jpeg', 'png'];
    var isFileValid = true;
    
    fileError.style.display = 'none';
    fileError.textContent = '';
    
    if (fileInput.files.length > 0) {
        var file = fileInput.files[0];
        var fileSize = file.size;
        var fileName = file.name;
        var fileExtension = fileName.split('.').pop().toLowerCase();
        
        if (fileSize > maxSize) {
            fileError.textContent = "File size is too large. Please upload a file maximum 2 MB";
            fileError.style.display = 'block';
            isFileValid = false;
            return false;
        }
    }
    
    if (!isFileValid) {
        return false;
    }
    
    $subject  = $('#subject').val();
    $approver_id = $('select[name="staff[]"]').val();
    $rel_type = $('select[name="rel_type"]').val();
    $type_of_leave = $('select[name="type_of_leave"]').val();
    $start_date = $("#start_date").val();
    $end_date = $("#end_date").val();
    $file = $("#file").val();
    $leaveApplicationId = $('#leaveApplicationId').val();
    // console.log('new leaveApplicationId', $leaveApplicationId);
    if(typeof $end_date === 'undefined') {
      $end_date = $start_date;
    } else {
      $end_date = $("#end_date").val();
    }
    
    $reason = $("#reason").val();
    $followers_id = $('select[name="follower[]"]').val();

    if($approver_id != '' && $followers_id != ''){

      var formData = new FormData();
      formData.append("subject", $subject);
      formData.append("approver_id", $approver_id);
      formData.append("followers_id", $followers_id);
      formData.append("rel_type", $rel_type);
      formData.append("type_of_leave", $type_of_leave);
      formData.append("start_time", $start_date);
      formData.append("end_time", $end_date);
      formData.append("reason", $reason);
      if (fileInput.files.length > 0) {
        formData.append("file", fileInput.files[0]);
      }
      formData.append("leaveApplicationId", $leaveApplicationId);
      formData.append("csrf_token_name", $('input[name="csrf_token_name"]').val());
      

      $.ajax({ 
        url: admin_url + 'timesheets/add_requisition_ajax', 
        method: 'post', 
        data: formData, 
        contentType: false, 
        processData: false

      }).done(function(response) {
        response = JSON.parse(response);
        console.log(response);

        if(response.success == true){
         alert_float('success', "<?php echo _l('Add_requisition_success') ; ?>");
         $('#requisition_m').removeClass('sidebar-open');
         table_registration_leave.DataTable().ajax.reload().columns.adjust().responsive.recalc();

       } else if(response.success == false){
         alert_float('danger', "<?php echo _l('Add_requisition_success') ; ?>");
         $('#requisition_m').removeClass('sidebar-open');
         table_registration_leave.DataTable().ajax.reload().columns.adjust().responsive.recalc();
       } else {
         alert_float('warning', "<?php echo _l('Requisition_information_already_exists') ; ?>");
       }
      });
      return false;
    } else {
      console.log('ll')
      alert_float('danger', "<?php echo _l('please_check_again') ; ?>");
    }
  }

  function staff_bulk_actions(){
    "use strict";
    $('#table_registration_leave_bulk_actions').modal('show');
  }

  // Leads bulk action
  function staff_delete_bulk_action(event) {
    "use strict";
    if (confirm_delete()) {
      var mass_delete = $('#mass_delete').prop('checked');

      if(mass_delete == true){
        var ids = [];
        var data = {};

        data.mass_delete = true;
        data.rel_type = 'timesheets_requisition';

        var rows = $('#table-table_registration_leave').find('tbody tr');
        $.each(rows, function() {
          var checkbox = $($(this).find('td').eq(0)).find('input');
          if (checkbox.prop('checked') === true) {
            ids.push(checkbox.val());
          }
        });

        data.ids = ids;
        $(event).addClass('disabled');
        setTimeout(function() {
          $.post(admin_url + 'timesheets/timesheets_delete_bulk_action', data).done(function() {
            window.location.reload();
          }).fail(function(data) {
            $('#table_registration_leave_bulk_actions').modal('hide');
            alert_float('danger', data.responseText);
          });
        }, 200);
      }else{
        window.location.reload();
      }
    }
  }

  function view_additional_timesheets(id){
    "use strict";
    $.post(admin_url+'timesheets/get_data_additional_timesheets/'+id).done(function(response){
      response = JSON.parse(response);
      $('#additional_timesheets_modal').html('');

      $('#additional_timesheets_modal').append(response.html);

      $('#additional_timesheets_modal').modal('show');
      $('select[name="approver_c"]').selectpicker('refresh');
    });
  }


  function formatNumber(n) {
    "use strict";
    return n.replace(/\D/g, "").replace(/\B(?=(\d{3})+(?!\d))/g, ",");
  }
  function formatCurrency(input, blur) {
    "use strict";

    var input_val = input.val();

    if (input_val === "") { return; }

    var original_len = input_val.length;

    var caret_pos = input.prop("selectionStart");

    if (input_val.indexOf(".") >= 0) {

      var decimal_pos = input_val.indexOf(".");
      var left_side = input_val.substring(0, decimal_pos);
      var right_side = input_val.substring(decimal_pos);

      left_side = formatNumber(left_side);

      right_side = formatNumber(right_side);

      right_side = right_side.substring(0, 2);
      input_val = left_side + "." + right_side;

    } 
    else {
      input_val = formatNumber(input_val);
      input_val = input_val;
    }
    input.val(input_val);
    var updated_len = input_val.length;
    caret_pos = updated_len - original_len + caret_pos;
    input[0].setSelectionRange(caret_pos, caret_pos);
  }

  function timeToSeconds(time) {
    "use strict";
    time = time.split(/:/);
    var Seconds = parseInt(time[0] * 3600) + parseInt(time[1] * 60) + parseInt(time[2]);
    return Seconds;
  }
  function input_method(){
    "use strict";
    $('#input_method_modal').modal('show');
  }



  function approve_request(id, rel_type, requester){
    "use strict";
    change_request_approval_status(id,1,rel_type, requester);
  }

  function deny_request(id, rel_type, requester){
    "use strict";
    change_request_approval_status(id,2,rel_type, requester);
  }

  $(document).ready(function () {
    // Saat tombol approve diklik

    $(document).on("click", ".open-approve-modal", function () {

        var requestId = $(this).data("id");
        var relType = $(this).data("rel");
        var requester = $(this).data("addedfrom");

        $("#approveRequestId").val(requestId);
        $("#approveRelType").val(relType);
        $("#requesterId").val(requester);
      });
      
      // Saat tombol deny diklik
    $(document).on("click", ".open-deny-modal", function () {
      
      var requestId = $(this).data("id");
      var relType = $(this).data("rel");
      var requester = $(this).data("addedfrom");

      $("#denyRequestId").val(requestId);
      $("#denyRelType").val(relType);
      $("#requesterId").val(requester);
    });
    

    // Saat tombol "Ya, Setujui" di modal diklik
    $("#confirmApprove").click(function () {
        var requestId = $("#approveRequestId").val();
        var relType = $("#approveRelType").val();
        var addedfrom = $("#requesterId").val();
        change_request_approval_status(requestId, 1, relType, addedfrom);
        $("#approveModal").modal("hide");
      });
      
      // Saat tombol "Ya, Tolak" di modal diklik
      $("#confirmDeny").click(function () {
        var requestId = $("#denyRequestId").val();
        var relType = $("#denyRelType").val();
        var addedfrom = $("#requesterId").val();
        change_request_approval_status(requestId, 2, relType, addedfrom);
        $("#denyModal").modal("hide");
    });
    
});

  function change_request_approval_status(id, status, rel_type, addedfrom){
    "use strict";
    var data = {};
    data.rel_id = Number(id);
    data.approve = status;
    data.rel_type = rel_type;
    data.note = '';
    data.addedfrom = addedfrom;
    $.post(admin_url + 'timesheets/approve_request/' + id, data).done(function(response){
      response = JSON.parse(response); 
      if (response.success === true || response.success == 'true') {
        alert_float('success', response.message);
        window.location.reload();
      }
    });
  }

  function change_approx(el, next){
    "use strict";
    var date1 = $(el).val();
    var date2 = $('input[name="'+next+'"]').val();
    var arr_date1 = date1.split(" ");
    var arr_date2 = date2.split(" ");
    var dates1 = arr_date1[0].split("-");
    var dates2 = arr_date2[0].split("-");
    var check = 0;
  }

  function get_date(el){
    "use strict";
    var val = $(el).val();
    if(val < 1){
      $(el).closest('.form-group').addClass('has-error');
      alert_float('warning', '<?php echo _l('please_enter_a_value_greater_than_or_equal_to_0.5') ?>');
      $("#end_time").val('').trigger('change');
      $('.btn-submit').attr('disabled', true);    
      return ;
    }
    else{
      $(el).closest('.form-group').removeClass('has-error');
      $('.btn-submit').removeAttr('disabled');    
    }
    var data = {};
    data.staffid = $('input[name="userid"]').val();
    data.startdate = $('input[name="start_time"]').val();
    data.enddate = $('input[name="end_time"]').val();
    data.number_of_days = $('input[name="number_of_leaving_day"]').val();
    $.post(admin_url+'timesheets/get_date_leave',data).done(function(response){
      response = JSON.parse(response);
      $('input[name="end_time"]').val(response.end_date).trigger('change');
    });
  }

  function send_request_approve(id, addedfrom){
    "use strict";
    var data = {};
    data.rel_id = id;
    data.rel_type = 'additional_timesheets';
    data.addedfrom = addedfrom;
    $("body").append('<div class="dt-loader"></div>');
    $.post(admin_url + 'timesheets/send_request_approve', data).done(function(response){
      response = JSON.parse(response);
      if(response.type == 'choose'){
        $("body").find('.dt-loader').remove();
        if (response.success === true || response.success == 'true') {
          alert_float('success', response.message);
          window.location.reload();
        }else{
          alert_float('warning', response.message);
          window.location.reload();
        }
      }else if(response.type == 'not_choose'){
        $("body").find('.dt-loader').remove();
        $('#choose_approver').html('');
        alert_float('success', response.message);
        $('#choose_approver').append(response.html);
        $('.selectpicker').selectpicker({});
      }
    });
  }
  function choose_approver(id, addedfrom){
    "use strict";
    var data = {};
    data.rel_id = id;
    data.rel_type = 'additional_timesheets';
    data.addedfrom = addedfrom;
    data.staffid = $('#approver_c').val();
    if(data.staffid != ''){
      $("body").append('<div class="dt-loader"></div>');
      $.post(admin_url + 'timesheets/choose_approver', data).done(function(response){
        response = JSON.parse(response);
        $("body").find('.dt-loader').remove();
        if (response.success === true || response.success == 'true') {
          alert_float('success', response.message);
          window.location.reload();
        }else{
          alert_float('warning', response.message);
          window.location.reload();
        }

      });
    }else if(data.staffid == ''){
      alert_float('warning', '<?php echo _l('please_choose_approver'); ?>');
    }
  }

  $("#requisition-form").submit(function (e) {
    "use strict";
    var $btnSubmit = $(".btn-submit");
    if ($("#requisition-form").valid()) {
      $btnSubmit.text("Processing ...").attr("disabled", true);
    }
  });


  $("#edit_timesheets-form").submit(function(e) {
    "use strict";
    if($("#edit_timesheets-form").valid()){
      $('.btn-additional-timesheets').text('Processing ...');   
      $('.btn-additional-timesheets').attr('disabled', true); 
    }
  });
  appValidateForm($('#edit_timesheets-form'), {
    additional_day: 'required'
  });

  $('input[name="start_time_s"]').change(function(){
    var rel_type = $('select[name="rel_type"]').val();
    if(rel_type == 3 || rel_type == 2 || rel_type == 6){
      return false;
    }
    var fit_start_time  = $(this).val(); 
    var fit_end_time    = $('input[name="end_time_s"]').val(); 
    if(new Date(datetimeToDate(fit_start_time)).getTime() > new Date(datetimeToDate(fit_end_time)).getTime())
    {
      alert_float('warning', 'From Date must be less than or equal to To Date');
      $(this).val(fit_end_time);
    }
  });
  $('input[name="end_time_s"]').change(function(){
    var rel_type = $('select[name="rel_type"]').val();
    if(rel_type == 3 || rel_type == 2 || rel_type == 6){
      return false;
    }
    var fit_start_time    = $('input[name="start_time_s"]').val(); 
    var fit_end_time  = $(this).val();
    if(new Date(datetimeToDate(fit_start_time)).getTime() > new Date(datetimeToDate(fit_end_time)).getTime())
    {
      alert_float('warning', 'To Date must be greater than or equal to From Date');
      $(this).val(fit_start_time);
    }
  });

$('input[name="start_time"]').change(function(){
    var rel_type = $('select[name="rel_type"]').val();
    if(rel_type == 3 || rel_type == 2 || rel_type == 6){
      return false;
    }
    var fit_start_time  = $(this).val(); 
    var fit_end_time    = $('input[name="end_time"]').val(); 
    if(new Date(datetimeToDate(fit_start_time)).getTime() > new Date(datetimeToDate(fit_end_time)).getTime())
    {
      alert_float('warning', 'From Date must be less than or equal to To Date');
      $(this).val(fit_end_time);
    }
  });
  $('input[name="end_time"]').change(function(){
    var rel_type = $('select[name="rel_type"]').val();
    if(rel_type == 3 || rel_type == 2 || rel_type == 6){
      return false;
    }
    var fit_start_time    = $('input[name="start_time"]').val(); 
    var fit_end_time  = $(this).val();
    if(new Date(datetimeToDate(fit_start_time)).getTime() > new Date(datetimeToDate(fit_end_time)).getTime())
    {
      alert_float('warning', 'To Date must be greater than or equal to From Date');
      $(this).val(fit_start_time);
    }
  });

  function datetimeToDate(datetime){
    var currentTime = new Date(datetime);
    var month = currentTime.getMonth() + 1;
    var date = currentTime.getDate();
    var year = currentTime.getFullYear();
    return year + '-' + month + '-' + date;
  }

  function edit_requisition(leaveApplicationId){
    console.log(leaveApplicationId);
    $.get({
      url: admin_url + 'timesheets/requisition_detail/' + leaveApplicationId,
      dataType: 'json',
      success: function(response){
        if(response.success) {
          const leaveApplicationData = response.data;
          console.log(leaveApplicationData);
          $('#requisition_m').modal('show');
          $('#leaveApplicationId').val(leaveApplicationId);
          $('.edit-title').removeClass('hide');
          $('.add-title').addClass('hide');
          $("#subject").val(leaveApplicationData.leave_request.subject);
          $("#rel_type").val(leaveApplicationData.leave_request.rel_type).selectpicker('refresh').trigger('change');
          $('select[name="type_of_leave"]').val(leaveApplicationData.leave_request.type_of_leave).selectpicker('refresh').trigger('change');
          $("#start_time").val(moment(leaveApplicationData.leave_request.start_time).format('DD-MM-YYYY'));
          $("#end_time").val(moment(leaveApplicationData.leave_request.end_time).format('DD-MM-YYYY')).trigger('change');
          $("#followers_id").val(leaveApplicationData.leave_request.followers_id).selectpicker('refresh');
          $("#handover_recipients").val(leaveApplicationData.leave_request.handover_recipients).selectpicker('refresh');
          $("#reason").val(leaveApplicationData.leave_request.reason);
          $('#file-upload-container').addClass('hide');
          if(leaveApplicationData.leave_request.attachments && leaveApplicationData.leave_request.attachments.length > 0){
            $.ajax({
                url: admin_url + 'timesheets/renderApplyLeaveAttachment',
                type: "POST",
                data: { attachments: JSON.stringify(leaveApplicationData.leave_request.attachments)},
                dataType: "json",
                success: function(response) {
                    if (response.html) {
                      $('#contract_attachments').html(response.html).removeClass('hide');
                      $('#file-upload-container').addClass('hide');
                    } else {
                      $('#contract_attachments').addClass('hide').html('');
                      $('#file-upload-container').removeClass('hide');
                      $('#file').val('');
                    }
                },
                error: function(xhr, status, error) {
                  console.error("Error loading attachments:", error);
                }
            });
          } else {
            $('#file-upload-container').removeClass('hide');
            $('#file').val('');
            $('#contract_attachments').addClass('hide').html('');
          }
        }
      },
      error: function(xhr, status, error) {
          alert_float('danger', 'Error loading requisition details');
      }
    })
  }

  function delete_requisition_attachment(wrapper, id) {
    "use strict";
    if (confirm_delete()) {
      $.get(admin_url + 'timesheets/delete_timesheets_attachment_file/' + id, function (response) {
        if (response.success == true) {
          $(wrapper).parents('.contract-attachment-wrapper').remove();
          $('#file').val('');
          $('#file-upload-container').removeClass('hide');
        } else {
          alert_float('danger', response.message);
        }
      }, 'json');
    }
    return false;
  }

  function checkStaffShiftAvailability(){
    let currentDate = parseDate(<?php echo json_encode(_d(date('Y-m-d'))) ?>);
    const earliestShiftDate = parseDate(<?php echo json_encode(_d($staffShift['earliest_from_date'])); ?>);
    const latestShiftDate = parseDate(<?php echo json_encode(_d($staffShift['latest_to_date'])); ?>);
    // console.log('Parsed Dates:', earliestShiftDate, latestShiftDate, '|| Current:', currentDate);
    let $startTime = $("#start_time");
    let $endTime = $("#end_time");
    if (!earliestShiftDate || !latestShiftDate) {
        $startTime.val('').attr('disabled', true).closest('.form-group').addClass('has-error');
        $endTime.val('').attr('disabled', true).trigger('change').closest('.form-group').addClass('has-error');
        alert_float('danger', "No shift schedule is set for staff");
      } else if (earliestShiftDate < currentDate && latestShiftDate < currentDate) {
        $startTime.val('').attr('disabled', true).closest('.form-group').addClass('has-error');
        $endTime.val('').attr('disabled', true).trigger('change').closest('.form-group').addClass('has-error');
        alert_float('danger', "Shift schedule set for staff is outdated.");
    } else {
        $startTime.val(formatDate(currentDate));
        $endTime.val('');
    }
  }

  function verifyShiftDate($inputElement) {
    const earliestShiftDate = parseDate(<?php echo json_encode(_d($staffShift['earliest_from_date'])); ?>);
    const latestShiftDate = parseDate(<?php echo json_encode(_d($staffShift['latest_to_date'])); ?>);
    const selectedDate = parseDate($inputElement.val());
    if (selectedDate) {
        if (selectedDate < earliestShiftDate || selectedDate > latestShiftDate) {
            $inputElement.val('').closest('.form-group').addClass('has-error');
            alert_float('warning', "Please select a date within the assigned shift schedule.");
            return false;
        } else {
            $inputElement.closest('.form-group').removeClass('has-error');
            return true;
        }
    }
  }

  function parseDate(dateStr) {
    if (!dateStr) return null;
    let parts = dateStr.split("-");
    return new Date(parts[2], parts[1] - 1, parts[0]);  
  }

  function formatDate(dateObj) {
    if (!dateObj) return "";
    let dd = String(dateObj.getDate()).padStart(2, "0");
    let mm = String(dateObj.getMonth() + 1).padStart(2, "0");
    let yyyy = dateObj.getFullYear();
    return `${dd}-${mm}-${yyyy}`;
  }
</script>