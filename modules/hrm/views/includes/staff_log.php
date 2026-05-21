<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php echo link_tag('modules/hrm/assets/css/setting.css'); ?>
<div>
	<div class="clearfix"></div>
	<br>
	<table class="table dt-table">
		<thead>
            <th class="middle">User</th>
            <th>Activity</th>
            <th class="middle">Time Stamp</th>
		</thead>
		<tbody>
        <?php 
            foreach($staff_log as $log) { ?>
            <tr>
                <td><?php echo ($log['staffid']); ?></td>
                <td><?php echo ($log['description']); ?></td>
                <td><?php echo ($log['date']); ?></td>
            </tr>
        <?php } ?>
		</tbody>
	</table>       
</div>

</body>
</html>