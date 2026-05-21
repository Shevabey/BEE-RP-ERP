<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<div class="p_buttons">
    <?php if (staff_can('create', 'expenses')) { ?>
        <a href="#" data-toggle="modal" data-target="#new_project_expense" class="btn btn-primary">
            <i class="fa-regular fa-plus tw-mr-1"></i>
            <?php echo _l('new_expense'); ?>
        </a>
    <?php } ?>
    <div id="vueApp" class="tw-inline pull-right tw-ml-0 sm:tw-ml-1.5">
        <app-filters id="<?php echo $expenses_table->id(); ?>" view="<?php echo $expenses_table->viewName(); ?>"
            :saved-filters="<?php echo $expenses_table->filtersJs(); ?>"
            :available-rules="<?php echo $expenses_table->rulesJs(); ?>">
        </app-filters>
    </div>
</div>
<div class="clearfix"></div>
<div class="panel_s panel-table-full tw-mt-4">
    <div class="panel-body">
        <div class="project_expenses">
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
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo _l('close'); ?></button>
                <button type="submit" class="btn btn-primary"><?php echo _l('submit'); ?></button>
            </div>
            <?php echo form_close(); ?>
        </div>
    </div>
</div>