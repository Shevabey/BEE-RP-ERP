<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<div class="row">
  <div class="col-md-12 mtop15">
    <?php 
      if(has_permission('leave_management', '', 'create') || is_admin()) {
      ?>
        <a href="#" onclick="new_requisition(); return false;" class="btn mright5 btn-info pull-left display-block" data-toggle="sidebar-right" data-target=".requisition_m"  >
          <?php echo _l('Create_requisition'); ?>
        </a>
    <?php } ?>
    <div class="clearfix"></div>
    <br>         
  </div>
</div>

<div class="row">
  <div class="col-md-3">
    <select name="chose" class="selectpicker" data-width="100%" id="chose" data-none-selected-text="<?php echo _l('filter_by'); ?>"> 
      <option value="all"><?php echo _l('all') ?></option>
      <?php
        if (is_admin() || has_permission('leave_management', '', 'view')) { ?>                  
          <option value="my_approve"><?php echo _l('my_approve') ?></option>
      <?php } ?>                  
    </select>
  </div>
  <div class="col-md-3">
    <select name="status_filter[]" class="selectpicker" data-width="100%" id="status_filter" multiple data-none-selected-text="<?php echo _l('filter_by_status'); ?>"> 
      <option value="0"><?php echo _l('Create') ?></option>                  
      <option value="1"><?php echo _l('approved') ?></option>   
      <option value="2"><?php echo _l('Reject') ?></option>                  
    </select>
  </div>
  <div class="col-md-3">
    <select name="rel_type_filter[]" class="selectpicker" data-width="100%" id="rel_type_filter" multiple data-none-selected-text="<?php echo _l('filter_by_type'); ?>"> 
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
  if (has_permission('leave_management','','view') || is_admin()) {
  echo render_select(
      'department_filter', 
      $departments,        
      ['position_id', 'position_name'],
      '', 
      '',
      ['multiple' => true, 'data-actions-box' => true, 'data-live-search' => true, 'data-none-selected-text' => _l('filter_by_department')]
  );
  }
  ?>
</div>

<div class="clearfix"></div>
<br>         

<div class="modal bulk_actions fade" id="table_registration_leave_bulk_actions" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title"><?php echo _l('bulk_actions'); ?></h4>
      </div>
      <div class="modal-body">
        <?php if(is_admin()){ ?>
        <div class="checkbox checkbox-danger">
          <input type="checkbox" name="mass_delete" id="mass_delete">
          <label for="mass_delete"><?php echo _l('mass_delete'); ?></label>
        </div>
        <?php } ?>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo _l('close'); ?></button>
        <?php if(is_admin()){ ?>
          <a href="#" class="btn btn-info" onclick="staff_delete_bulk_action(this); return false;"><?php echo _l('confirm'); ?></a>
        <?php } ?>
      </div>
    </div>
  </div>
</div>

<?php if (is_admin()){ ?>
  <a href="#"  onclick="staff_bulk_actions(); return false;" data-toggle="modal" data-table=".table-table_registration_leave" data-target="#leads_bulk_actions" class=" hide bulk-actions-btn table-btn"><?php echo _l('bulk_actions'); ?></a>
<?php }?>

<div class="col-md-12">
  <?php
    $table_data = array(
      _l('id'),
      '<span class="hide"> - </span><div class="checkbox mass_select_all_wrap"><input type="checkbox" id="mass_select_all" data-to-table="table_registration_leave"><label></label></div>',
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
    render_datatable($table_data,'table_registration_leave',
    array('customizable-table'),
    array(
      'id'=>'table-table_registration_leave',
      'data-last-order-identifier'=>'table_registration_leave',
      'data-default-order'=>get_table_last_order('table_registration_leave'),
    )); 
  ?>
</div>

<!-- The Modal -->
<!-- start -->
<div class="modal fade" id="requisition_m" tabindex="-1" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close buttonX" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title">
         <span class="edit-title"><?php echo _l('edit_requisition_m'); ?></span>
         <span class="add-title"><?php echo _l('new_requisition_m'); ?></span>
       </h4>
     </div>
     <?php echo form_open_multipart(admin_url('timesheets/add_requisition_ajax'),array('id'=>'requisition-form'));?>             
     <div class="modal-body">
      <div id="additional_contract_type"></div>                    
      <div class="form">

        <div class="row">
          <div class="col-md-12">
            <div id="additional_contract_type"></div>
            <div class="form" id="new_requisition">
              <input type="hidden" id="leaveApplicationId" name="leaveApplicationId">
              <div class="row">
                <div class="col-md-12">
                  <label for="subject" class="control-label"><?php echo _l('Subject'); ?></label>
                  <?php  echo render_input('subject') ?>
                </div>
              </div>
              <div class="row mtop10">
                <div class="col-md-12 pb-4" id="type">
                  <label for="rel_type" class="control-label"><?php echo _l('Type'); ?></label>
                  <select name="rel_type" class="selectpicker" id="rel_type" data-width="100%" data-none-selected-text="<?php echo _l('none_type'); ?>"> 
                    <option value="7"><?php echo _l('sick') ?></option>                  
                    <option value="1"><?php echo _l('annual_leave') ?></option>                  
                    <option value="8"><?php echo _l('special_leave') ?></option>
                    <?php  if ($isEliglibleForMajorLeave){ ?>                  
                      <option value="9"><?php echo _l('major_leave') ?></option>  
                    <?php } ?>                
                   <option value="2"><?php echo _l('late') ?></option>                  
                   <option value="6"><?php echo _l('early') ?></option>                  
                   <!-- <option value="3"><?php echo _l('Go_out') ?></option>                   -->
                   <option value="4"><?php echo _l('Go_on_bussiness') ?></option>                  
                 </select>
               </div>
               <div class="col-md-6 pb-4 hide" id="type_of_leave">
                <?php  
                  echo render_select(
                    'type_of_leave', 
                    $types_of_leave, 
                    ['id', 'type_of_leave','','data-max-allowed'=>'max_day_leave'],
                    _l('type_of_leave'), 
                    '',
                    ['data-width' => '100%', 'data-none-selected-text' => _l('none_type')],
                  ); 
                ?>
             </div>
             <div class="col-md-12 hide" id="div_according_to_the_plan">
              <div class="form-group">
                <div class="checkbox checkbox-primary">
                  <input type="checkbox" name="according_to_the_plan" id="according_to_the_plan" value="1">
                  <label for="according_to_the_plan"><?php echo _l('according_to_the_plan'); ?></label>
                </div>
              </div>
            </div> 

            <div class="col-md-12 hide" id="advance_payment_rq">
              <div class="panel panel-warning">
                <div class="panel-heading"><?php echo _l('advance_payment_request'); ?></div>
                <div class="panel-body">
                  <div id="list_jp">
                    <div class="new-kpi-al">

                      <div class="col-md-6">
                        <label for="used_to[0]" class="control-label"><?php echo _l('used_to') ?></label>
                      </div>
                      <div class="col-md-6">
                        <label for="amoun_of_money[0]" class="control-label"><?php echo _l('amoun_of_money') ?></label>
                      </div>

                      <div id ="new_kpi" class="row new_kpi_row">

                        <div class="col-md-6">
                          <input type="text" id="used_to[0]" name="used_to[0]" class="form-control" value="" aria-invalid="false">
                        </div>                                    
                        <div class="col-md-5">                                      
                          <input type="text" id="amoun_of_money[0]" name="amoun_of_money[0]" class="form-control"  value="" aria-invalid="false" data-type="currency">
                        </div>

                        <div class="col-md-1 button_add_kpi" name="button_add_kpi">
                          <button name="add" class="btn new_kpi btn-success" data-ticket="true" type="button"><i class="fa fa-plus"></i></button>
                        </div>                                    

                      </div>

                    </div>
                  </div>
                  <br><br>
                  <?php echo render_date_input('request_date','request_date',''); ?>
                  <?php echo render_textarea('advance_payment_reason','advance_payment_reason'); ?>
                </div>
              </div>
            </div>                                     
          </div>

          <div class="row mtop10 date_input">
            <div class="col-md-6 start_time">
              <?php echo render_date_input('start_time','From_Date',_d(date('Y-m-d'))) ?>
            </div>
            <div class="col-md-6 end_time">
              <?php echo render_date_input('end_time','To_Date',_d(date('Y-m-d'))) ?>
            </div>
          </div>

          <div class="row approx-fr mtop10 hide">
           <div class="col-md-12">
            <?php  
            $value_number_day = 0;                                   
            ?>
            <div class="form-group" app-field-wrapper="number_of_leaving_day">
              <label for="number_of_leaving_day" class="control-label"><?php echo _l('number_of_days'); ?></label>
              <input type="number" id="number_of_leaving_day" name="number_of_leaving_day" class="form-control" onchange="get_date(this)" step="1" min="0" value="<?php echo html_entity_decode($value_number_day); ?>" aria-invalid="false">
            </div>
          </div>

          <div class="col-md-12 mbot10 mleft5 hide" id="number_days_off_2">
            <!-- HAK CUTI : diambil dari kolom Maximum leave of the year (data->total) -->
            <label id="number_of_max_leave" class="control-label "></label><br>

            <!-- HAK CUTI SUDAH DIAMBIL : approved cuti / nilai days off (data->day_off) -->
            <label id="number_of_days_off" class="control-label "></label><br>
            
            <!-- SISA CUTI BELUM DI AMBIL : hak cuti tersisa - hak cuti sudah diambil (data->remain) -->
           <label id="number_of_leave_days_allowed" class="control-label"></label><br>
            
           <!-- SISA CUTI (DINAMIS) : sisa cuti belum diambil - number_of_leaving_day.value() -->
           <label id="calculated_reamining_leave" class="control-label "></label>
          </div>
        </div>
        <div class="row mtop10 datetime_input hide">
          <div class="col-md-6 start_time">
            <?php echo render_datetime_input('start_time_s','From_Date',_d(date('Y-m-d H:i:s'))) ?>
          </div>
          <div class="col-md-6 end_time">
            <?php echo render_datetime_input('end_time_s','To_Date',_d(date('Y-m-d H:i:s'))) ?>
          </div>
        </div>
        <div class="row mtop10">
          <div class="col-md-12 pb-4" id="leave_">
            <label for="followers_id" class="control-label"><?php echo _l('Follower'); ?></label>
            <select name="followers_id" id="followers_id" data-live-search="true" class="selectpicker"  data-actions-box="true" data-width="100%" data-none-selected-text="<?php echo _l('none'); ?>">
              <option value=""></option>
              <?php foreach($pro as $s) { ?>
                <option value="<?php echo html_entity_decode($s['staffid']); ?>"><?php echo html_entity_decode($s['firstname'].' '.$s['lastname']); ?></option>
              <?php } ?>
            </select>
          </div>

          <div class="col-md-12 pb-4" id="approver">
            
          </div>

          <div class="col-md-12 pb-4" id="leave_handover_recipients">
            <br>
            <label for="handover_recipients" class="control-label"><?php echo _l('handover_recipients'); ?></label>
            <select name="handover_recipients" id="handover_recipients" data-live-search="true" class="selectpicker"  data-actions-box="true" data-width="100%" data-none-selected-text="<?php echo _l('dropdown_non_selected_tex'); ?>">
              <option value=""></option>
              <?php foreach($pro as $s) { 
                    if ($s['job_position'] == $current_staff_div){ ?>
                  <option value="<?php echo html_entity_decode($s['staffid']); ?>"><?php echo html_entity_decode($s['firstname'].' '.$s['lastname']); ?></option>
                <?php }
              } ?>
            </select>
          </div>
        </div>


        <div class="row mtop10">
          <div class="col-md-12">
            <?php echo render_textarea('reason', 'reason_') ?>
          </div>
        </div>
        <div class="mtop10">
          <label for="file" class="control-label"><?php echo _l('requisition_files'); ?></label>
          <div id="file-upload-container" class="file-upload-container" style="position: relative; border: 1px solid #ddd; border-radius: 4px; padding: 10px; margin-bottom: 10px;">
            <input type="file" id="file" name="file" class="form-control" style="border: none; box-shadow: none; padding: 0;" 
            accept=".pdf, .jpg, .jpeg, .png" 
            onchange="validateFile(this)">
            <div id="file-error" class="text-danger" style="display: none; position: absolute; bottom: 2px; left: 10px; right: 10px;font-weight: bold;"></div>
          </div>
          <div id="contract_attachments" class="hide">
          </div>
        </div>
      </div>
    </div>
  </div>

</div>
</div>
<div class="modal-footer">
  <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo _l('close'); ?></button>
  <button type="submit" class="btn btn-info btn-submit"><?php echo _l('submit'); ?></button>
</div>
<?php echo form_close(); ?>                 
</div><!-- /.modal-content -->
</div><!-- /.modal-dialog -->
</div><!-- /.modal -->
<!-- end -->