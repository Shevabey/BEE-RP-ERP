<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<div class="row">
  <div class="col-md-3">
    <select name="approve_rel_type_filter[]" class="selectpicker" data-width="100%" id="approve_rel_type_filter" multiple data-none-selected-text="<?php echo _l('filter_by_type'); ?>"> 
      <option value="7"><?php echo _l('sick') ?></option>                  
      <option value="1"><?php echo _l('annual_leave') ?></option>                  
      <option value="8"><?php echo _l('special_leave') ?></option>                  
      <option value="9"><?php echo _l('major_leave') ?></option>                   
      <option value="2"><?php echo _l('late') ?></option>                  
      <option value="6"><?php echo _l('early') ?></option>                  
      <!-- <option value="3"><?php //echo _l('Go_out') ?></option>                   -->
      <option value="4"><?php echo _l('Go_on_bussiness') ?></option>                  
    </select>
  </div>
  <div class="col-md-3">
    <?php
    echo render_select(
        'need_approval_department_filter', 
        $departments,        
        ['position_id', 'position_name'],
        '', 
        '',
        ['multiple' => true, 'data-actions-box' => true, 'data-live-search' => true, 'data-none-selected-text' => _l('filter_by_department')]
    );
    ?>
  </div>        
</div>

<div class="clearfix"></div>
<br>
  <?php
    $table_data = array(
      _l('id'),
      '<span class="hide"> - </span><div class="checkbox mass_select_all_wrap"><input type="checkbox" id="mass_select_all" data-to-table="table_need_approval"><label></label></div>',
      _l('Subject'),
      _l('name'),
      _l('start_time'),
      _l('end_time'),
      _l('approver'),
      _l('Follower'),
      _l('reason'),
      _l('Type'),
      _l('status'),
      _l('date_created'),
      _l('options'),
    );
    render_datatable($table_data,'table_need_approval',
    array('customizable-table'),
    array(
      'id'=>'table-table_need_approval',
      'data-last-order-identifier'=>'table_need_approval',
      'data-default-order'=>get_table_last_order('table_need_approval'),
    )
    ); 
  ?>