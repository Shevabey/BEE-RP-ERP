<table class="table table-bordered">
    <?php if (isset($insurance_staff_firstname) && isset($insurance_staff_lastname)) { ?>
    <h3><?= $insurance_staff_firstname . ' ' . $insurance_staff_lastname; ?></h3>
    <?php } ?>
    <br>
    <thead>
        <tr>
            <th><?= _l('bpjs_kesehatan'); ?></th>
            <th><?= _l('bpjs_ketenagakerjaan'); ?></th>
            <th><?= _l('private_insurance'); ?></th>
            <th><?= _l('jaminan_pensiun'); ?></th>
        </tr>
    </thead>
    <tbody id="insurance_detail_body">
        <?php if (!empty($insurance_display)): ?>
            <?php foreach ($insurance_display as $insurance): ?>
                <tr>
                    <td><?= html_escape($insurance['bpjs_kesehatan']); ?></td>
                    <td><?= html_escape($insurance['bpjs_ketenagakerjaan']); ?></td>
                    <td><?= html_escape($insurance['private_insurance']); ?></td>
                    <td><?= html_escape($insurance['jaminan_pensiun']); ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="8"><?= _l('no_insurance_detail'); ?></td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>