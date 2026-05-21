<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<div class="row mtop15">
  <div class="col-md-12">
    <?php 
    if(has_permission('additional_timesheets_management', '', 'create') || is_admin()) {
      ?>
      <a href="#" onclick="btn_additional_timesheets(); return false;" class="btn mright5 btn-info pull-left display-block" >
      <?php echo _l('add'); ?>
    </a>
  <?php } ?>
</div>
<div class="clearfix"></div>
<br>

<div class="row col-md-12">
  <div class="col-md-3">
    <select name="chose_ats" class="selectpicker" id="chose_ats" data-width="100%" data-none-selected-text="<?php echo _l('filter_by'); ?>"> 
      <option value="all"><?php echo _l('all') ?></option>                  
      <option value="my_approve"><?php echo _l('my_approve') ?></option>                  
    </select>
  </div>
  <div class="col-md-3">
    <select name="status_filter_ats[]" class="selectpicker" id="status_filter_ats" multiple data-width="100%" data-none-selected-text="<?php echo _l('filter_by_status'); ?>"> 
      <option value="0"><?php echo _l('status_0') ?></option>                  
      <option value="1"><?php echo _l('status_1') ?></option>   
      <option value="2"><?php echo _l('status_-1') ?></option>                  
    </select>
  </div>
  <div class="col-md-3">
    <select name="rel_type_filter_ats[]" class="selectpicker" id="rel_type_filter_ats" data-width="100%" multiple data-none-selected-text="<?php echo _l('filter_by_type'); ?>"> 
      <option value="W"><?php echo _l('W') ?></option>                  
      <option value="OT"><?php echo _l('OT') ?></option>                  
    </select>
  </div> 
  <div class="col-md-3 leads-filter-column pull-left">
    <?php
    echo render_select(
        'department_ats',
        $departments,   
        ['position_id', 'position_name'],
        '',
        '',
        ['multiple' => true, 'data-live-search' => true, 'data-actions-box'=>true, 'data-none-selected-text' => _l('filter_by_department')],
    );
    ?>
  </div>
</div>
<div class="clearfix"></div>
<div class="col-md-12">
  <?php
  $table_data = array(
    _l('creator'),
    _l('department'),
    _l('additional_day'),
    _l('timekeeping_type'),
    _l('timekeeping_value'),
    _l('approver'),
    _l('status'),       
    _l('options'),
  );
  render_datatable($table_data,'table_additional_timesheets');
  ?>
</div>

<div class="modal fade additional-timesheets-sidebar" id="additional_timesheets_modal" >
</div>

<div class="modal fade" id="additional_timesheets_modalss" tabindex="-1" role="dialog">
  <div class="modal-dialog">
    <?php echo form_open(admin_url('timesheets/send_additional_timesheets'),array('id'=>'edit_timesheets-form')); ?>
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4>
          <?php echo _l('additional_timesheets'); ?>
        </h4>
      </div>
      <div class="modal-body">
        <div class="col-md-12">
          <?php echo render_date_input('additional_day','additional_day'); ?>
          <?php echo render_input('time_in','time_in','', 'time'); ?>
          <?php echo render_input('time_out','time_out','', 'time'); ?>
          <?php echo render_input('timekeeping_value','timekeeping_value',''); ?>
          <?php echo render_textarea('reason','reason_'); ?>
        </div>
        <div class="clearfix"></div>
      </div>
      <div class="modal-footer">
        <button type="" class="btn btn-default" data-dismiss="modal"><?php echo _l('close'); ?></button>
        <button class="btn btn-info btn-additional-timesheets"><?php echo _l('submit'); ?></button>
      </div>
      <?php echo form_close(); ?>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div>
