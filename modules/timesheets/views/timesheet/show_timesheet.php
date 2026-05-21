
<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
	<div class="content">
		<div class="row">
			<div class="col-md-12">
				<div class="panel_s">
					<div class="panel-body">
						<div class="row">
							<div class="col-md-12">
								
								<h4><?php echo html_entity_decode($title); ?></h4>
								<hr>
								<div class="clearfix"></div>
								<div>
									<div class="clearfix"></div>
									<br>
									<div class="clearfix"></div>
									<table class="table table-timesheet-detail scroll-responsive">
										<thead>
                                        <tr>
                                            <th colspan="4"></th>
                                            <th colspan="2">Jam Kerja</th>
                                            <th colspan="2">Overtime</th>
                                            <th></th>
                                        </tr>
                                        <tr>
                                            <th>No</th>
                                            <th>Lokasi</th>
                                            <th>Hari/Tanggal</th>
                                            <th>Shift</th>
                                            <th>Mulai</th>
                                            <th>Selesai</th>
                                            <th>Mulai</th>
                                            <th>Selesai</th>
                                            <th>Keterangan</th>
                                        </tr>
										</thead>
										<tbody></tbody>
										<tfoot>
											<td></td>
											<td></td>
											<td></td>
											<td></td>	
											<td></td>        
											<td></td>        
											<td></td>        
											<td></td>        
										</tfoot>
									</table>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<?php init_tail(); ?>

</body>
</html>

