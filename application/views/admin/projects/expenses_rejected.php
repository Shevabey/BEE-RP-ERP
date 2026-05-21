<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<div class="col-md-12" id="small-table">
    <div class="panel_s">
        <div class="panel-body">
            <div class="clearfix"></div>
            <div class="panel-table-full">
                <?php
                $this->load->view('admin/expenses/table_html', [
                    // 'withBulkActions' => true,
                    'class' => 'my-project-expenses',
                    'table_id' => 'project_expenses'
                ]);
                ?>
            </div>
        </div>
    </div>
</div>