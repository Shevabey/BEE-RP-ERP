<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<div class="tw-mb-2 sm:tw-mb-4">
    <div class="_buttons">

        <a href="#" data-toggle="modal" data-target="#new_project_expense" class="btn btn-primary">
            <i class="fa-regular fa-plus tw-mr-1"></i>
            <?php echo _l('new_expense'); ?>
        </a>


        <a href="#" onclick="slideToggle('#stats-top'); return false;"
            class="pull-right btn btn-default mleft5 btn-with-tooltip" data-toggle="tooltip"
            title="<?php echo _l('view_stats_tooltip'); ?>"><i class="fa fa-bar-chart"></i></a>
        <a href="#" class="btn btn-default pull-right btn-with-tooltip toggle-small-view hidden-xs"
            onclick="toggle_small_view('.table-expenses','#expense'); return false;" data-toggle="tooltip"
            title="<?php echo _l('invoices_toggle_table_tooltip'); ?>"><i class="fa fa-angle-double-left"></i></a>
        <div id="stats-top" class="hide">
            <hr />
            <div id="expenses_total"></div>
        </div>
    </div>
</div>
<div class="col-md-12" id="small-table">
    <div class="panel_s">
        <div class="panel-body">
            <div class="clearfix"></div>
            <div class="panel-table-full">
                <?php
                $this->load->view('admin/expenses/table_html', [
                    // 'withBulkActions' => false,
                    'class' => 'my-project-expenses',
                    'table_id' => 'project_expenses'
                ]);
                ?>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="new_project_expense" tabindex="-1" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <?php echo form_open(admin_url('projects/add_expense'), ['id' => 'project-expense-form', 'class' => 'dropzone dropzone-manual']); ?>
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                        aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><?php echo e(_l('add_new', _l('expense_lowercase'))); ?></h4>
            </div>
            <div class="modal-body">
                <div id="dropzoneDragArea" class="dz-default dz-message">
                    <span><?php echo _l('expense_add_edit_attach_receipt'); ?></span>
                </div>
                <div class="dropzone-previews"></div>
                <?php echo form_hidden('project_id', $project->id); ?>
                <?php echo render_input('expense_name', 'expense_name'); ?>
                <?php echo render_textarea('note', 'expense_add_edit_note', '', ['rows' => 4]); ?>
                <?php echo render_select('category', $expense_categories, ['id', 'name'], 'expense_category'); ?>
                <?php echo render_date_input('date', 'expense_add_edit_date', _d(date('Y-m-d'))); ?>
                <?php echo render_input('amount', 'expense_add_edit_amount', '', 'number'); ?>
                <div class="row mbot15">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label" for="tax"><?php echo _l('tax_1'); ?></label>
                            <select class="selectpicker display-block" data-width="100%" name="tax"
                                data-none-selected-text="<?php echo _l('dropdown_non_selected_tex'); ?>">
                                <option value=""><?php echo _l('no_tax'); ?></option>
                                <?php foreach ($taxes as $tax) { ?>
                                    <option value="<?php echo $tax['id']; ?>" data-subtext="<?php echo $tax['name']; ?>">
                                        <?php echo $tax['taxrate']; ?>%
                                    </option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label" for="tax2"><?php echo _l('tax_2'); ?></label>
                            <select class="selectpicker display-block" data-width="100%" name="tax2"
                                data-none-selected-text="<?php echo _l('dropdown_non_selected_tex'); ?>" disabled>
                                <option value=""><?php echo _l('no_tax'); ?></option>
                                <?php foreach ($taxes as $tax) { ?>
                                    <option value="<?php echo $tax['id']; ?>" data-subtext="<?php echo $tax['name']; ?>">
                                        <?php echo $tax['taxrate']; ?>%
                                    </option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                </div>
                <?php echo render_select('currency', $currencies, ['id', ['name', 'symbol']], 'expense_currency', $currency->id); ?>
                <div class="checkbox checkbox-primary">
                    <input type="checkbox" id="billable" name="billable">
                    <label for="billable"><?php echo _l('expense_add_edit_billable'); ?></label>
                </div>
                <div class="form-group select-placeholder">
                                <label class="control-label" for="approved_by">Approved By</label>
                                <select class="selectpicker display-block" data-width="100%" name="approved_by"
                                    data-none-selected-text="<?php echo _l('dropdown_non_selected_tex'); ?>">
                                    <?php foreach ($user_division as $division) { ?>
                                        <option value="<?php echo e($division['staffid']); ?>"><?php echo e($division['firstname'] . ' ' . $division['lastname'] . ' - ' . $division['division_name']); ?></option>
                                    <?php } ?>
                                </select>
                            </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo _l('close'); ?></button>
                <!-- <button type="submit" onclick="return confirm('Are you sure you want to submit this expense with approval from ' + document.querySelector('select[name=\'approved_by\']').options[document.querySelector('select[name=\'approved_by\']').selectedIndex].text + '?')" class="btn btn-primary"><?php echo _l('submit'); ?></button> -->
                <button type="submit" onclick="return confirm('This expense request will be sent to ' + document.querySelector('select[name=\'approved_by\']').options[document.querySelector('select[name=\'approved_by\']').selectedIndex].text + ' for approval.\n\nDo you want to proceed?')" class="btn btn-primary"><?php echo _l('submit'); ?></button>


            </div>
            <?php echo form_close(); ?>
        </div>
    </div>
</div>
<!-- <div class="col-md-12">
    <div class="tw-mb-2 sm:tw-mb-4">
        <div class="_buttons">
            <?php if (staff_can('create', 'expenses') && $current_segment == 'requested') { ?>
                <a href="<?php echo admin_url('expenses/expense'); ?>" class="btn btn-primary">
                    <i class="fa-regular fa-plus tw-mr-1"></i>
                    <?php echo _l('new_expense'); ?>
                </a>
                <a href="<?php echo admin_url('expenses/import'); ?>" class="btn btn-primary mleft5">
                    <i class="fa-solid fa-upload tw-mr-1"></i>
                    <?php echo _l('import_expenses'); ?>
                </a>
            <?php } ?>

            <a href="#" onclick="slideToggle('#stats-top'); return false;"
                class="pull-right btn btn-default mleft5 btn-with-tooltip" data-toggle="tooltip"
                title="<?php echo _l('view_stats_tooltip'); ?>"><i class="fa fa-bar-chart"></i></a>
            <a href="#" class="btn btn-default pull-right btn-with-tooltip toggle-small-view hidden-xs"
                onclick="toggle_small_view('.table-expenses','#expense'); return false;" data-toggle="tooltip"
                title="<?php echo _l('invoices_toggle_table_tooltip'); ?>"><i class="fa fa-angle-double-left"></i></a>
            <div id="stats-top" class="hide">
                <hr />
                <div id="expenses_total"></div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12" id="small-table">
            <div class="panel_s">
                <div class="panel-body">
                    <div class="clearfix"></div>
                    <?php
                    $this->load->view('admin/expenses/table_html', [
                        // 'withBulkActions' => true,
                        'class' => 'project-expenses',
                        'table_id' => 'project_expenses'
                    ]);
                    ?>
                </div>
            </div>
        </div>
    </div>
</div> -->