<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
  <div class="content">
    <div class="row">
      <?php if($this->session->flashdata('debug')){ ?>
        <div class="col-lg-12">
          <div class="alert alert-warning">
            <?php echo $this->session->flashdata('debug'); ?>
          </div>
        </div>
      <?php } ?>
      <div class="col-md-12">
        <div class="panel_s">
          <div class="panel-body">
            <h4><i class="fa fa-fax"></i> <?php echo _l("All Shift Schedules"); ?></h4>
            <div class="clearfix"></div>

            <div class="clearfix">
              <?php if(is_admin()){ ?>
                <div class="row filter_by">
                <div class="col-md-2 leads-filter-column">
                  <?php echo render_input('month_timesheets', 'month', date('Y-m'), 'month'); ?>
                </div>
                <div class="col-md-3 leads-filter-column">
                  <?php echo render_select('department_timesheets', $departments, array('position_id', 'position_name'), 'department', '', array('id' => 'department_timesheets', 'class' => 'selectpicker', 'data-live-search' => 'true')); ?>
                </div>

                <div class="col-md-3 leads-filter-column">
                  <?php echo render_select('job_position_timesheets', $roles, array('roleid', 'name'), 'role', '', array('id' => 'job_position_timesheets', 'class' => 'selectpicker', 'data-live-search' => 'true')); ?>
                </div>

                <div class="col-md-3 leads-filter-column">
                  <?php echo render_select('staff_timesheets', $staffs, array('staffid', array('firstname', 'lastname')), 'staff', '', array('id' => 'staff_timesheets', 'class' => 'selectpicker', 'data-actions-box' => true, 'multiple' => false, 'data-live-search' => 'true')); ?>
                </div>

                <div class="col-md-1 mtop25">
                  <button type="button" class="btn btn-info timesheets_filter"><?php echo _l('filter'); ?></button>
                </div>

              </div>
              <?php } ?>
            </div>

            <div class="clearfix"></div>
            <div id="example"></div>

          </div>    
        </div>
      </div>
    </div>
    <div class="clearfix"></div>
  </div>
</div>

<?php echo form_close(); ?>
<div class="btn-bottom-pusher"></div>
</div>
</div>

<div id="new_version"></div>
<?php init_tail(); ?>
<?php require 'modules/timesheets/assets/js/shiftwork_js.php'; ?>

</body>
</html>
