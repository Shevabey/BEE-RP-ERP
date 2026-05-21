<table class="table table-bordered">
    <?php if (isset($contract_staff_firstname) && isset($contract_staff_lastname)) { ?>
        <h3 class="tw-text-nowrap"><?php echo ucfirst($contract_staff_firstname . ' ' . $contract_staff_lastname); ?></h3>
    <?php }; ?>
    <!-- <?php if (isset($display_current_status)) { ?>
        <div class="contract-current-status">
            <p><strong><?php echo _l('recent_contract_status'); ?> :</strong>
            <p>
                <span id="current-contract-status-text" class="label label-default">
                    <?php echo strtoupper($display_current_status); ?>
                </span>
        </div>
    <?php };
    ?> -->
    <thead>
        <tr>
            <th><?php echo _l('start_valid'); ?></th>
            <th><?php echo _l('end_valid'); ?></th>
            <th><?php echo _l('status_employee'); ?></th>
            <th><?php echo _l('employment_contract'); ?></th>
            <th><?php echo _l('type_worker'); ?></th>
            <th><?php echo _l('contact_provider'); ?></th>
            <th><?php echo ('PN (Personal Number)'); ?></th>
        </tr>
    </thead>
    <tbody id="contract_dates_body">
        <?php if (!empty($contract_dates_display)): ?>
            <?php foreach ($contract_dates_display as $display): ?>
                <?php error_log("View staff_identifi: " . $display['staff_identifi']); ?>
                <tr>
                    <td><?php echo _d($display['start_valid']); ?></td>
                    <td><?php echo _d($display['end_valid']); ?></td>
                    <td><?php echo strtoupper($display['status_employee']); ?></td>
                    <td><?php echo strtoupper($display['contract_status_name']); ?></td>
                    <td><?php echo strtoupper($display['worker_type_name']); ?></td>
                    <td><?php echo strtoupper($display['provider_name']); ?></td>
                    <td><?php echo strtoupper($display['contract_staff_identifi']); ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="5"><?php echo _l('no_contract_dates'); ?></td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>