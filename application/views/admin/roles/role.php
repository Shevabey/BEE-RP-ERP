<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<style>
    input[disabled] {
        cursor: default !important;
    }
</style>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <!-- <div class="col-md-7"> -->
            <div class="col-md-<?php if (isset($role)) { echo '7';} else {echo '7 col-md-offset-2'; } ?>">
                <!-- TITLE AND TOP BUTTON ADD NEW ROLE WHEN OPENING A ROLE EXISTED -->
                <div class="tw-flex tw-justify-between tw-items-center tw-mb-2">
                    <h4 class="tw-my-0 tw-font-semibold tw-text-lg tw-text-neutral-700">
                        <?php echo e($title); ?>
                    </h4>
                    <?php if (isset($role)) { ?>
                        <a href="<?php echo admin_url('roles/role'); ?>"
                            class="btn btn-success btn-sm"><?php echo _l('new_role'); ?>
                        </a>
                    <?php } ?>
                </div>

                <!-- TABLE FOR SETTING PERMISSION -->
                <div class="panel_s">
                    <div class="panel-body">
                        <?php echo form_open($this->uri->uri_string()); ?>
                        <?php if (isset($role)) { ?>
                            <?php if (total_rows(db_prefix() . 'staff', ['role' => $role->roleid]) > 0) { ?>
                                <div class="alert alert-warning bold">
                                    <?php echo _l('change_role_permission_warning'); ?>
                                    <div class="checkbox">
                                        <input type="checkbox" name="update_staff_permissions" id="update_staff_permissions">
                                        <label
                                            for="update_staff_permissions"><?php echo _l('role_update_staff_permissions'); ?></label>
                                    </div>
                                </div>
                            <?php } ?>
                        <?php } ?>
                        <div class="row">
                            <div class="col-md-6">
                                <?php echo render_select(
                                    'division', 
                                    $positions, 
                                    ['position_id', 'position_name'],
                                    'role_add_edit_position', 
                                    isset($role) ? $role->division : '', 
                                    isset($role) ? [] : ['autofocus' => true, 'data-none-selected-text' => 'Select Division'],
                                    [],
                                    '',
                                    '', 
                                    true 
                                )?>
                            </div>
                            <div class="col-md-6">
                                <?php echo render_input('name', 'role_add_edit_name', isset($role) ? $role->name : '', 'text'); ?>
                            </div>
                        </div>
                        <?php
                            $permissionsData = [ 
                                'funcData' => ['role' => isset($role) ? $role : null ], 
                            ];
                            $this->load->view('admin/staff/permissions', $permissionsData);
                        ?>
                        <hr />
                        <button type="submit" class="btn btn-primary pull-right"><?php echo _l('submit'); ?></button>
                        <?php echo form_close(); ?>
                    </div>
                </div>
            </div>
            <?php if (isset($role_staff)) { ?>
            <div class="col-md-5">
                <h4 class="tw-mt-0 tw-font-semibold tw-text-lg tw-text-neutral-700">
                    <?php echo _l('staff_which_are_using_role'); ?>
                </h4>
                <div class="panel_s tw-mt-3">
                    <div class="panel-body">
                        <div class="table-responsive">
                            <table class="table dt-table">
                                <thead>
                                    <tr>
                                        <th><?php echo _l('staff_dt_name'); ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($role_staff as $staff) { ?>
                                    <tr>
                                        <td>
                                            <?php
                                                echo '<a href="' . admin_url('staff/profile/' . $staff['staffid']) . '">' . staff_profile_image($staff['staffid'], ['staff-profile-image-small',]) . '</a>';
                                                // echo ' <a href="' . admin_url('staff/member/' . $staff['staffid']) . '">' . e($staff['firstname'] . ' ' . $staff['lastname']) . '</a>';
                                                echo ' <a href="' . admin_url('hrm/member/' . $staff['staffid']) . '?mode=edit">' . e($staff['firstname'] . ' ' . $staff['lastname']) . '</a>';
                                                ;
                                            ?>
                                        </td>
                                    </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>
    <?php 
        init_tail();
        $disabledRoleInputMssg = _l('disabled_role_input_info') 
    ?>
    <script>
    $(function() {
        'use strict';

        appValidateForm($('form'), {
            name: 'required',
            division:'required'
        });

        const roleInput = $('#name');
        var disabledRoleInputMssg = "<?php echo $disabledRoleInputMssg; ?>"

        if(roleInput.val() === ''){
            roleInput.prop('disabled', true).prop('title', disabledRoleInputMssg);
        }

        function updateRoleInputState(){
            $('#division').on('change', function(){
                const val = $(this).val();
                if(val){
                    roleInput.val('').prop('disabled', false)
                } else {
                    roleInput.val('').prop('disabled', true).prop('title', disabledRoleInputMssg);
                }
            });
        }

        updateRoleInputState();
    });

    // ensure "View Own" and "View Global" cannot be selected at the same time
   $(document).on("change", ".capability[data-can-view]", function () {
      var relatedViewOwn = $(this).closest("td").find("[data-can-view-own]");
      var viewDivision = $(this).closest("td").find("#leave_management_view_division");

      if ($(this).is(":checked")) {
         relatedViewOwn.prop("disabled", true).prop("checked", false);
         viewDivision.prop("disabled", true).prop("checked", false);
      } else {
         viewDivision.prop("disabled", false);
         relatedViewOwn.prop("disabled", false);
      }
   });

   $(document).on("change", ".capability[data-can-view-own]", function () {
      var relatedView = $(this).closest("td").find("[data-can-view]");
      var viewDivision = $(this).closest("td").find("#leave_management_view_division");

      if ($(this).is(":checked")) {
         relatedView.prop("disabled", true).prop("checked", false);
         viewDivision.prop("disabled", true).prop("checked", false);
      } else {
         viewDivision.prop("disabled", false);
         relatedView.prop("disabled", false);
      }
   });

   // also include "View Division" from leave_management
   $(document).on("change", "#leave_management_view_division", function () {
      var relatedView = $(this).closest("td").find("[data-can-view]");
      var relatedViewOwn = $(this).closest("td").find("[data-can-view-own]");

      if ($(this).is(":checked")) {
         relatedView.prop("disabled", true).prop("checked", false);
         relatedViewOwn.prop("disabled", true).prop("checked", false);
      } else {
         relatedView.prop("disabled", false);
         relatedViewOwn.prop("disabled", false);
      }
   });

    </script>
    </body>

    </html>
