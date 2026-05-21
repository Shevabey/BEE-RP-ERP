<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<div class="row">
  <div class="col-md-4">
      <?php 
        echo render_select(
          'leave_filter_department[]', 
          $department, 
          ['position_id', 'position_name'],
          '', 
          '',
          ['multiple' => true, 'data-actions-box' => true, 'data-width' => '100%', 'data-none-selected-text' => _l('ph_filter_by_division'), 'id' => 'leave_filter_department', 'onchange' => 'filter_hanson();'],); 
      ?>
  </div>
  <div class="col-md-4">
      <?php
        echo render_select(
          'leave_filter_roles[]', 
          $role, 
          ['roleid', 'name'],
          '', 
          '',
          ['multiple' => true, 'data-actions-box' => true, 'data-width' => '100%', 'data-none-selected-text' => _l('ph_filter_by_role'), 'id' => 'leave_filter_roles', 'onchange' => 'filter_hanson();'],); 
      ?>
  </div>
  <div class="col-md-4">
    <?php 
        echo render_select(
          'leave_filter_staff[]', 
          $staff, 
          ['staffid', ['firstname', 'lastname'], ' '],
          '', 
          '',
          ['multiple' => true, 'data-actions-box' => true, 'data-width' => '100%', 'data-none-selected-text' => _l('ph_filter_by_staff'), 'id' => 'leave_filter_department', 'onchange' => 'filter_hanson();'],); 
      ?>
  </div>
  <div class="clearfix"></div>
  <br>
  <br>
  <div class="clearfix"></div>
<div class="col-md-12">
  <table id="table-manage-leave" class="table dt-table scroll-responsive">
  <thead>
      <th><?php echo _l(''); ?></th>
      <th><?php echo _l('staffid'); ?></th>
      <th><?php echo _l('staff_name'); ?></th>
      <th><?php echo _l('division'); ?></th>
      <th><?php echo _l('role'); ?></th>
      <th><?php echo _l('number_of_max_leave'); ?></th>
      <th><?php echo _l('number_of_days_off'); ?></th>
      <th><?php echo _l('number_of_leave_days_allowed'); ?></th>
  </thead>
  </table>
  </div>
</div>



