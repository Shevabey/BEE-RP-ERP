<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

    <div class="row">
        <!-- filter : DIVISI -->
        <div class="col-md-4 pull-left">
            <?php 
            echo render_select('major_leave_staff_position',
            $department,
            array('position_id','position_name'),'', '', 
            array('multiple' => true, 'data-actions-box' => true, 'data-none-selected-text' => _l('hrm_filter_by_division')), 
            array(), '', '', false); ?>
        </div>
        <!-- filter : JABATAN -->
        <div class="col-md-4 pull-left">
            <?php 
            echo render_select('major_leave_staff_role',
            $role,
            array('roleid','name'),'', '', array('multiple' => true, 'data-actions-box' => true, 'data-none-selected-text' => _l('hrm_filter_by_role')), 
            array(), '', '', false); ?>
        </div>
        <!-- filter : STAFF -->
        <div class="col-md-4">
            <?php 
                echo render_select(
                'major_leave_staff', 
                $staff, 
                ['staffid',['firstname', 'lastname']],
                '', 
                '',
                ['multiple' => true, 'data-actions-box' => true, 'data-width' => '100%', 'data-none-selected-text' => _l('ph_filter_by_staff'), 'id' => 'leave_filter_department',],); 
            ?>
        </div>
    </div>
    <div class="clearfix"></div>
    <br>
    <div class="clearfix"></div>
        <table id="table-major-leave" class="table dt-table scroll-responsive">
        <thead>
            <th><?php echo _l(''); ?></th>
            <th><?php echo _l('staffid'); ?></th>
            <th><?php echo _l('staff_name'); ?></th>
            <th><?php echo _l('division'); ?></th>
            <th><?php echo _l('role'); ?></th>
            <th><?php echo _l('number_of_max_leave'); ?></th>
            <th><?php echo _l('number_of_leave_days_allowed'); ?></th>
        </thead>
        </table>
    
<?php init_tail(); ?>

<script>
    $(document).ready(function(){
        "use strict";
        // FILTER INIT
        function applyDataMajorLeaveFilters(){
            console.log('filter triggered');
            var staff = $('#major_leave_staff').val();
            var job_position = $('#major_leave_staff_position').val();
            var role = $('#major_leave_staff_role').val();

            $.ajax({
                url: admin_url + 'timesheets/getEligibleMajorLeaveStaffData',
                type: 'POST',
                data: {
                    job_position: job_position,
                    role: role,
                    staff: staff,
                },
                dataType: 'json',
                success: function(response){
                    console.log(response)
                    var table = $('#table-major-leave').DataTable();
                    table.clear();
                    if (response.eligible_major_leave_staff.length > 0) {
                        var no_major_leave = 1;
                        response.eligible_major_leave_staff.forEach(function(staff) {
                            table.row.add([
                                no_major_leave++,
                                staff.staffid,
                                staff.firstname,
                                staff.division,
                                staff.role,
                                60,
                                staff.max_leave,
                            ]);
                        });
                    }
                    table.draw();
                },
                error: function(xhr, status, error) {
                console.error("AJAX error:", error);
                console.error("Response text:", xhr.responseText);
                }
            });
        };

        var allRoles = <?php echo json_encode($role); ?>;
        var allStaff = <?php echo json_encode($staff); ?>;

        $('#major_leave_staff_position').on('change', function() {
            applyDataMajorLeaveFilters();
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

            $('#major_leave_staff_role').empty();
            filteredRoles.forEach(function(staff_role) {
                $('#major_leave_staff_role').append(new Option(staff_role.name, staff_role.roleid));
            });
            $('#major_leave_staff_role').selectpicker('refresh');

            $('#major_leave_staff').empty();
            filteredStaff.forEach(function(staff) {
                $('#major_leave_staff').append(new Option([staff.firstname + ' ' + staff.lastname], staff.staffid));
            });
            $('#major_leave_staff').selectpicker('refresh');
        });

        $('#major_leave_staff_role').on('change', function() {
            applyDataMajorLeaveFilters();
            var selectedRoles = $(this).val();
            var selectedDepartment = $('#major_leave_staff_position').val();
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

            $('#major_leave_staff').empty();
            filteredStaff.forEach(function(staff) {
                $('#major_leave_staff').append(new Option([staff.firstname + ' ' + staff.lastname], staff.staffid));
            });
            $('#major_leave_staff').selectpicker('refresh');
        });
        $('#major_leave_staff').on('change', function(){
            applyDataMajorLeaveFilters();
        });

        applyDataMajorLeaveFilters();
    })
</script>
</body>
</html>
