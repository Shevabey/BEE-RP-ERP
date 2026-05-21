<script>
  <?php if($group == 'manage_dayoff'){ ?>
    (function(){
      "use strict";
      $('#time_start_work').datetimepicker({
        datepicker: false,
        format: 'H:i'
      });
      $('#time_end_work').datetimepicker({
        datepicker: false,
        format: 'H:i'
      });
      $('#start_lunch_break_time').datetimepicker({
        datepicker: false,
        format: 'H:i'
      });
      $('#end_lunch_break_time').datetimepicker({
        datepicker: false,
        format: 'H:i'
      });
      $('#late_latency_allowed').datetimepicker({
        datepicker: false,
        format: 'H:i'
      });

      $('.date-picker').datepicker( {
        changeMonth: true,
        changeYear: true,
        showButtonPanel: true,
        dateFormat: 'mm/yy',
        onClose: function(dateText, inst) { 
          $(this).datepicker('setDate', new Date(inst.selectedYear, inst.selectedMonth, 1));
        }
      });
    })(jQuery);

    function new_leave(){
      "use strict";
      $('input[name="id"]').val();
      $('#leave_modal').modal('show');
      $('.edit-title').addClass('hide');
      $('.add-title').removeClass('hide');
      $('#leave_modal-form input[name="break_date"]').val('');
      $('#leave_modal-form textarea').val('');
      $('#leave_modal-form select').val('').change();
      $('input[name="repeat_by_year"]').prop('checked', false);      
      appValidateForm($('#leave_modal-form'),{leave_reason:'required',leave_type:'required', break_date:'required'});
    }

    function edit_day_off(invoker,id){
      "use strict";
      $('#leave_modal').modal('show');    
      $('.edit-title').removeClass('hide');
      $('.add-title').addClass('hide');
      $('input[name="id"]').val(id);
      $('textarea[name="leave_reason"]').val($(invoker).data('off_reason'));
      $('select[name="leave_type"]').val($(invoker).data('off_type'));
      $('select[name="leave_type"]').change();
      $('select[name="timekeeping"]').val($(invoker).data('timekeeping'));
      $('select[name="timekeeping"]').change();
      var list_id = [];
      var departmentid = $(invoker).data('department').toString();
      if(departmentid.search(',')){
        var list_dpm = departmentid.split(",");
        jQuery.each(list_dpm,function(key, value){
          list_id.push(value);
        });
      }
      else{
       list_id.push(departmentid);
     }
     $('select[name="department[]"]').val(list_id).change();
     $('select[name="position[]"]').val($(invoker).data('position')).change();
     $('input[name="break_date"]').val($(invoker).data('break_date'));
     if($(invoker).data('repeat_by_year') == 1){
      $('input[name="repeat_by_year"]').prop('checked', true);
    }
    else{
      $('input[name="repeat_by_year"]').prop('checked', false);      
    }
    appValidateForm($('#leave_modal_update-form'),{leave_reason:'required',leave_type:'required'});
  }
<?php } ?>

<?php if($group == 'manage_leave'){ ?>

  $(document).ready(function(){
    filter_hanson();
  })

  var allRoles = <?php echo json_encode($role); ?>;
  var allStaff = <?php echo json_encode($staff); ?>;

  $('select[name^=leave_filter_department]').on('change', function() {
      var selectedPosition = $(this).val();
      var filteredRoles;
      var filteredStaff;

      if (selectedPosition.length === 0) {
          filteredRoles = allRoles;
          filteredStaff = allStaff;   
      } else {
          filteredRoles = allRoles.filter(function(roles) {
              return selectedPosition.includes(roles.division.toString());
          });
          filteredStaff = allStaff.filter(function(staffs) {
            return selectedPosition.includes(staffs.job_position.toString());
          })
      }

      $('select[name^=leave_filter_roles]').empty();
      filteredRoles.forEach(function(role) {
          $('select[name^=leave_filter_roles]').append(new Option(role.name, role.roleid));
      });
      $('select[name^=leave_filter_roles]').selectpicker('refresh');

      $('select[name^=leave_filter_staff]').empty();
      filteredStaff.forEach(function(staff) {
          $('select[name^=leave_filter_staff]').append(new Option([staff.firstname + ' ' + staff.lastname], staff.staffid));
      });
      $('select[name^=leave_filter_staff]').selectpicker('refresh');
  });

  $('select[name^=leave_filter_roles').on('change', function() {
    var selectedRoles = $(this).val();
    var selectedDepartment = $('select[name^=leave_filter_department').val();
    var filteredStaff;
    console.log('selected roles', selectedRoles);
    
    if (selectedRoles.length === 0 && (selectedDepartment === null || selectedDepartment.length === 0)) {
        filteredStaff = allStaff;
    } else if (selectedRoles.length === 0) {
        filteredStaff = allStaff.filter(function(staff) {
            return selectedDepartment.includes(staff.job_position.toString());
        });
    } else if (selectedDepartment === null || selectedDepartment.length === 0) {
        filteredStaff = allStaff.filter(function(staff) {
          if (staff.role != null) {
            return selectedRoles.includes(staff.role.toString());
          }
        });
    } else {
        filteredStaff = allStaff.filter(function(staff) {
          if (staff.role != null) {
            return selectedDepartment.includes(staff.job_position.toString()) && 
                  selectedRoles.includes(staff.role.toString());
          }
        });
    }

    $('select[name^=leave_filter_staff]').empty();
    filteredStaff.forEach(function(staff) {
        $('select[name^=leave_filter_staff]').append(new Option([staff.firstname + ' ' + staff.lastname], staff.staffid));
    });
    $('select[name^=leave_filter_staff]').selectpicker('refresh');
  });

  function filter_hanson(){
    "use strict";
    var staffid = $('select[name="leave_filter_staff[]"]').val();
    var departmentid = $('select[name="leave_filter_department[]"]').val();
    var roleid = $('select[name="leave_filter_roles[]"]').val();
    var data = {};
    data.staffid = staffid;
    data.departmentid = departmentid;
    data.roleid = roleid;
    $.post(
      admin_url+'timesheets/get_leave_setting',
      data).done(function(response){
      response = JSON.parse(response);
      var tableManageLeave = $('#table-manage-leave').DataTable();
      tableManageLeave.clear();
      if (response.data.length > 0) {
        var num = 1;
        response.data.forEach(function(data) {
          tableManageLeave.row.add([
            num++,
            data.staffid,
            data.staff,
            data.department,
            data.role,
            data.maximum_leave_of_the_year,
            data.day_off,
            data.off_remain,
          ]);
        });
      }
      tableManageLeave.draw()
    });
  }
<?php } ?>

<?php 
  if($group == 'timekeeping_settings') { ?>
 $(document).ready(function () {
    function toogleDropdownTimeKeeping(selectedValue = '') {
        $("select[name^=timekeeping_manually_role]").prop('disabled', true).selectpicker('refresh');
        $("select[name^=timekeeping_task_role]").prop('disabled', true).selectpicker('refresh');
        $("select[name^=csv_clsx_role]").prop('disabled', true).selectpicker('refresh');
        
        if (selectedValue === "timekeeping_manually") {
            $("select[name^=timekeeping_manually_role]").prop('disabled', false).selectpicker('refresh');
        } else if (selectedValue === "timekeeping_task") {
            $("select[name^=timekeeping_task_role]").prop('disabled', false).selectpicker('refresh');
        } else if (selectedValue === "csv_clsx") {
            $("select[name^=csv_clsx_role]").prop('disabled', false).selectpicker('refresh');
        }
    }

    let selectedValue = $("input[name='timekeeping_form']:checked").val();
    toogleDropdownTimeKeeping(selectedValue);

    $("input[name='timekeeping_form']").change(function () {
        let selectedValue = $(this).val();
        toogleDropdownTimeKeeping(selectedValue);
    });
});

  <?php } ?>
</script>