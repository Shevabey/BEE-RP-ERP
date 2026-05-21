<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<?php
$id = '';
$period = date('Y-m');
if (isset($timesheet)) {
    $id = $timesheet->id;
    $department = $timesheet->department;
    $role = $timesheet->role;
    $staff = $timesheet->staff;
    $period = $timesheet->period;
}
?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="panel_s">
                <div class="panel-body">
                    <div class="clearfix"></div>
                    <hr class="hr-panel-heading" />
                    <div class="clearfix"></div>


                    <div id="timesheet_setting">
                        <?php echo form_open(admin_url('timesheets/timesheet'), array('id' => 'timesheet_f-form')); ?>
                        <h4 class="modal-title">
                            <?php echo html_entity_decode($title); ?>
                        </h4>
                        <hr>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="col-md-12">
                                    <small>Shift + Mouse scroll to scroll horizontally</small>
                                </div>
                                <div class="col-md-12" id="example">
                                </div>
                                <?php
                                echo render_input('department', '', $department, 'hidden');
                                echo render_input('role', '', $role, 'hidden');
                                echo render_input('staff', '', $staff, 'hidden');
                                echo render_input('period', '', $period, 'hidden');
                                ?>

                                <?php echo form_hidden('timesheets_detail'); ?>

                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-12">
                                <button class="btn btn-info pull-right save_detail_timesheet"><?php echo _l('submit'); ?></button>
                            </div>
                        </div>
                        <input type="hidden" name="id" value="<?php echo html_entity_decode($id); ?>">
                        <?php echo form_close(); ?>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
<?php init_tail(); ?>
<?php require 'modules/timesheets/assets/js/add_timesheet_js.php'; ?>
</body>

</html>