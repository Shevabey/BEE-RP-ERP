<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<?php
// Load the HRM model
$this->load->model('hrm/hrm_model');


echo link_tag('modules/hrm/assets/css/dashboard.css');
echo "<link rel='stylesheet' type='text/css' href='https://cdn.datatables.net/1.10.0/css/jquery.dataTables.css'>";
echo "<link rel='stylesheet' type='text/css' href='https://cdn.datatables.net/buttons/2.2.2/css/buttons.dataTables.min.css'>";


// Get dashboard data
$data_dash = $this->hrm_model->get_hrm_dashboard_data();
$data_filtered = $this->hrm_model->getFilterableDashboardData();

// Prepare chart data
$staff_chart_by_age = json_encode($this->hrm_model->staff_chart_by_age());
// $contract_type_chart = json_encode($this->hrm_model->contract_type_chart());
?>

<?php init_head(); ?>
<div id="wrapper">
  <div class="panel">

  </div>
  <div class="content-dashboard">
    <div class="clearfix"></div>
    <div class="col-md-12">
      <div class="panel_s">
        <div class="panel-body outer-panel-body">
          <div class="panel-body tw-px-6 tw-mx-auto tw-max-w-5xl tw-mb-8" style="background-color:#f3f4f6">
            <div class="tw-flex tw-items-center tw-justify-between">
              <h4 class="no-margin tw-text-2xl tw-font-semibold">
                HRM Dashboard
              </h4>
            </div>
            <p class="tw-text-sm">
              Centralize, optimize, and manage HR processes
            </p>
          </div>
          <div class="widget" id="widget-<?php echo basename(__FILE__, ".php"); ?>" data-name="<?php echo _l('hrm'); ?>">
            <!-- FILTERS -->
            <div class="row">
              <div class="col-md-12 pull-left">
                <!-- filter : MONTH N YEAR -->
                <div class="col-md-2 pull-left">
                  <?php
                  list($minYear, $minMonth, $minDate) = explode('-', $data_dash['earliest_start_valid']);
                  list($maxYear, $maxMonth, $maxDate) = explode('-', $data_dash['latest_end_valid']);
                  $min =  $minYear;
                  $max =  $maxYear;

                  $currentYearMonth = date('Y-m'); // load current month data
                  $default = ''; // load all data

                  echo render_input('month_filter', '', $default, 'month', ['min' => "$minYear-01", 'max' => "$maxYear-12"]);
                  ?>
                </div>
                <!-- filter : DIVISI -->
                <div class="col-md-3 pull-left">
                  <?php echo render_select(
                    'staff_position',
                    $data_dash['positions'],
                    array('position_id', 'position_name'),
                    '',
                    '',
                    array('multiple' => true, 'data-actions-box' => true, 'data-none-selected-text' => _l('hrm_filter_by_division')),
                    array(),
                    '',
                    '',
                    false
                  );
                  ?>
                </div>
                <!-- filter : JABATAN -->
                <div class="col-md-3 pull-left">
                  <?php echo
                  render_select(
                    'staff_role',
                    $data_dash['staff_role'],
                    array('roleid', 'name'),
                    '',
                    '',
                    array('multiple' => true, 'data-actions-box' => true, 'data-none-selected-text' => _l('hrm_filter_by_role')),
                    array(),
                    '',
                    '',
                    false
                  );
                  ?>
                </div>
                <!-- filter : STATUS AKTIF -->
                <div class="col-md-2 pull-left">
                  <?php
                  $active_status_options = [
                    ['active' => '1', 'name' => _l('hrm_staff_filter_status_dropdown_active')],
                    ['active' => '0', 'name' => _l('hrm_staff_filter_status_dropdown_inactive')],
                  ];
                  echo render_select(
                    'active_status',
                    $active_status_options,
                    ['active', 'name'],
                    '',
                    '',
                    ['multiple' => true, 'data-none-selected-text' => _l('hrm_filter_by_contract_activation'), 'data-width' => '100%'],
                    [],
                    '',
                    '',
                    false
                  );
                  ?>
                </div>

                <!-- filter : STATUS KONTRAK-->
                <div class="col-md-2 pull-left">
                  <?php
                  echo render_select(
                    'contract_status',
                    $data_dash['contract_types'],
                    ['id_contracttype', 'name_contracttype'],
                    '',
                    '',
                    ['multiple' => true, 'data-none-selected-text' => _l('hrm_filter_by_contract_status'), 'data-width' => '100%',],
                    [],
                    '',
                    '',
                    false
                  );
                  ?>
                </div>
              </div>
            </div>
            <hr class="hr-thin" style="background-color: #FF9100;">
            <div class="row">
              <div class="row-md-12">
                <div class="tw-flex tw-flex-row dashboard-overview">
                  <!-- TOTAL STAFF (ACTIVE) -->
                  <div class="quick-stats-invoices tw-flex-1">
                    <div class="top_stats_wrapper hrm-minheight85">
                      <a class="card-overview-label-container">
                        <p class="card-overview-label-text">
                          <i class="hidden-sm fa-solid fa-users"></i> <?php echo _l('total_staff'); ?>
                        </p>
                        <span id="total-active-staff"><?php echo htmlspecialchars($data_filtered['total_active_staff']); ?></span>
                      </a>
                    </div>
                  </div>

                  <!-- NEW STAFF IN MONTH -->
                  <div class="quick-stats-invoices tw-flex-1">
                    <div class="top_stats_wrapper hrm-minheight85">
                      <a class="card-overview-label-container">
                        <p class="card-overview-label-text">
                          <i class="hidden-sm fa-solid fa-user-plus"></i> <?php echo _l('new_staff_for_month'); ?>
                        </p>
                        <span id="new-staff-of-the-month"><?php echo htmlspecialchars($data_filtered['new_staff_of_the_month']); ?></span>
                      </a>
                    </div>
                  </div>

                  <!-- STAFF WITH INSURANCE -->
                  <div class="quick-stats-invoices tw-flex-1">
                    <div class="top_stats_wrapper hrm-minheight85">
                      <a class="card-overview-label-container">
                        <p class="card-overview-label-text">
                          <i class="hidden-sm fa-solid fa-user-shield"></i> <?php echo _l('total_staff_with_insurances'); ?>
                        </p>
                        <span id="staff-with-insurances"><?php echo htmlspecialchars($data_filtered['total_staff_with_insurances']); ?></span>
                      </a>
                    </div>
                  </div>

                  <!-- CONTRACTS TO EXPIRE -->
                  <div class="quick-stats-invoices tw-flex-1">
                    <div class="top_stats_wrapper hrm-minheight85">
                      <a class="card-overview-label-container">
                        <p class="card-overview-label-text">
                          <i class="hidden-sm fa-solid fa-file-circle-exclamation"></i> <?php echo _l('contract_is_about_to_expire'); ?>
                        </p>
                        <span id="total-expiring-contracts"><?php echo htmlspecialchars($data_filtered['expiring_contracts']['total']); ?></span>
                      </a>
                    </div>
                  </div>

                  <!-- CONTRACT OVERDUE -->
                  <div class="quick-stats-invoices tw-flex-1">
                    <div class="top_stats_wrapper hrm-minheight85">
                      <a class="card-overview-label-container">
                        <p class="card-overview-label-text">
                          <i class="hidden-sm fa-solid fa-file-circle-xmark"></i> <?php echo _l('overdue_contract'); ?>
                        </p>
                        <span id="total-overdue-contracts"><?php echo htmlspecialchars($data_filtered['overdue_contracts']['total']); ?></span>
                      </a>
                    </div>
                  </div>
                </div>
              </div>

              <!-- STAFF REPORT -->
              <div class="col-md-12 col-xs-12">
                <div class="panel_s mtop35">
                  <div class="panel-body">
                    <div class="panel-body tw-px-6 tw-mx-auto tw-max-w-5xl tw-mb-6" style="background-color:#f3f4f6">
                      <div class="tw-flex tw-flex-col tw-justify-start">
                        <h4 class="no-margin tw-text-xl tw-font-semibold"><?php echo _l('staff_report'); ?></h4>
                        <p class="tw-text-sm tw-mt-0">Track and Analyze Employee Data</p>
                      </div>
                    </div>
                    <div id="table-staff-reports-wrapper" class="dataTables_wrapper dt-bootstrap4" style="height:300px">
                      <table id="table-staff-reports" class="table table-table_staff_report dt-table scroll-responsive">
                        <thead>
                          <th class="middle"><?php echo _l('no.'); ?></th>
                          <th><?php echo _l('staff'); ?></th>
                          <th class="middle"><?php echo _l('incomplete_data'); ?></th>
                          <th class="middle"><?php echo _l('contract_status_2'); ?></th>
                          <th class="middle"><?php echo _l('insurrance'); ?></th>
                        </thead>
                      </table>
                    </div>
                  </div>
                </div>
              </div>

              <!-- TABLE CONTRACT EXPIRE -->
              <div class="col-md-6">
                <div class="panel_s">
                  <div class="panel-body">
                    <div class="panel-body tw-px-6 tw-mx-auto tw-max-w-5xl tw-mb-6" style="background-color:#f3f4f6">
                      <div class="tw-flex tw-flex-col tw-justify-start">
                        <h4 class="no-margin tw-text-xl tw-font-semibold"><?php echo _l('list_expire_contract'); ?></h4>
                        <p class="tw-text-sm tw-mt-0">Monitor contracts approaching expiry</p>
                      </div>
                    </div>
                    <div id="table-contract-expiring-wrapper" class="dataTables_wrapper dt-bootstrap4">
                      <table id="table-contract-expiring" class="table dt-table scroll-responsive">
                        <thead>
                          <th><?php echo _l('no.'); ?></th>
                          <th><?php echo _l('name_contract'); ?></th>
                          <th><?php echo _l('staff'); ?></th>
                          <th><?php echo _l('start_valid'); ?></th>
                          <th><?php echo _l('end_valid'); ?></th>
                          <th><?php echo _l('contract_status_2'); ?></th>
                        </thead>
                      </table>
                    </div>

                  </div>
                </div>
              </div>

              <!-- TABLE CONTRACT OVERDUE -->
              <div class="col-md-6">
                <div class="panel_s">
                  <div class="panel-body">
                    <div class="panel-body tw-px-6 tw-mx-auto tw-max-w-5xl tw-mb-6" style="background-color:#f3f4f6">
                      <div class="tw-flex tw-flex-col tw-justify-start">
                        <h4 class="no-margin tw-text-xl tw-font-semibold"><?php echo _l('list_overdue_contract'); ?></h4>
                        <p class="tw-text-sm tw-mt-0">Manage and extend expired contracts</p>
                      </div>
                    </div>
                    <div id="table-contract-overdue_wrapper" class="dataTables_wrapper dt-bootstrap4">
                      <table id="table-contract-overdue" class="table dt-table scroll-responsive">
                        <thead>
                          <th><?php echo _l('no.'); ?></th>
                          <th><?php echo _l('name_contract'); ?></th>
                          <th><?php echo _l('staff'); ?></th>
                          <th><?php echo _l('start_valid'); ?></th>
                          <th><?php echo _l('end_valid'); ?></th>
                          <th><?php echo _l('contract_status_2'); ?></th>
                        </thead>
                      </table>
                    </div>
                  </div>
                </div>
              </div>

              <!-- STAFF IN EACH DIVISION -->
              <div class="col-md-6 col-xs-12" style="min-height: 900px;">
                <div class="panel_s">
                  <div class="panel-body">
                    <div class="panel-body tw-px-6 tw-mx-auto tw-max-w-5xl tw-mb-6" style="background-color:#f3f4f6">
                      <div class="tw-flex tw-flex-col tw-justify-start">
                        <p class="no-margin tw-text-xl tw-font-semibold"><?php echo _l('total_staff_division'); ?></p>
                        <p class="tw-text-sm tw-mt-0">Overview of staff distribution across divisions</p>
                      </div>
                    </div>
                    <div id="table-staff-per-division-wrapper" class="dataTables_wrapper dt-bootstrap4">
                      <table id="table-staff-per-division">
                        <thead>
                          <th><?php echo _l('no.'); ?></th>
                          <th><?php echo _l('hrm_job_position'); ?></th>
                          <th style="text-align: center;"><?php echo _l('total_staff'); ?></th>
                        </thead>
                      </table>
                    </div>
                  </div>
                </div>
              </div>

              <!-- CONTRACT STATUS CHART -->
              <div class="col-md-6 col-xs-6" style="min-height: 900px;">
                <div class="panel_s">
                  <div class="panel-body">
                    <div class="panel-body tw-px-6 tw-mx-auto tw-max-w-5xl tw-mb-6" style="background-color:#f3f4f6">
                      <div class="tw-flex tw-flex-col tw-justify-start">
                        <h5 class="no-margin tw-text-lg tw-font-semibold"><?php echo _l('hr_chart_contract_status'); ?></h5>
                        <p class="tw-text-sm tw-mt-0">Track the total number of contract-based employees</p>
                      </div>
                    </div>
                    <div class="relative" id="contract_employment_status_chart"></div>
                    <div class id="table-contract-status-wrapper" class="dataTables_wrapper dt-bootstrap4">
                      <table id="table-contract-status" class="table">
                        <thead>
                          <th style="font-weight: bold"><?php echo 'Employment Status'; ?></th>
                          <th style="text-align: center; font-weight: bold;"><?php echo _l('staff'); ?></th>
                        </thead>
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>

              <!-- STAFF HEADCOUNT AND NON HEADCOUNT CHART -->
              <div class="col-md-3 col-xs-6">
                <div class="panel_s">
                  <div class="panel-body">
                    <div class="panel-body tw-px-6 tw-mx-auto tw-max-w-5xl tw-mb-6" style="background-color:#f3f4f6">
                      <div class="tw-flex tw-flex-col tw-justify-start">
                        <h5 class="no-margin tw-text-lg tw-font-semibold"><?= 'Staff Overview' ?></h5>
                        <p class="tw-text-sm tw-mt-0">Headcount and Non-headcount</p>
                      </div>
                    </div>
                    <div class="relative" id="staff_head_non_head_chart" style="height: 520;"></div>
                    <div class id="table-staff-head-non-head-count-wrapper" class="dataTables_wrapper dt-bootstrap4" style="height: 120px;">
                      <table id="table-staff-head-non-head-count" class="table">
                        <thead>
                          <tr>
                            <th style="font-weight: bold; text-align: center;"><?= 'Staff Type' ?></th>
                            <th style="text-align: center; font-weight: bold;"><?php echo _l('staff'); ?></th>
                          </tr>
                        </thead>
                      </table>
                    </div>
                  </div>
                </div>
              </div>

              <!-- STAFF BY CONTRACT PROVIDER CHART -->
              <div class="col-md-3 col-xs-6">
                <div class="panel_s">
                  <div class="panel-body">
                    <div class="panel-body tw-px-6 tw-mx-auto tw-max-w-5xl tw-mb-6" style="background-color:#f3f4f6">
                      <div class="tw-flex tw-flex-col tw-justify-start">
                        <h5 class="no-margin tw-text-lg tw-font-semibold"><?= 'Contract Provider' ?></h5>
                        <p class="tw-text-sm tw-mt-0">Bit and Vendor</p>
                      </div>
                    </div>
                    <div class="relative" id="staff_by_contract_provider_chart" style="height: 520;"></div>
                    <div class id="table-staff-by-contract-provider-wrapper" class="dataTables_wrapper dt-bootstrap4" style="height: 120px;">
                      <table id="table-staff-by-contract-provider" class="table">
                        <thead>
                          <tr>
                            <th style="font-weight: bold; text-align: center;"><?= 'Contract Provider' ?></th>
                            <th style="text-align: center; font-weight: bold;"><?php echo _l('staff'); ?></th>
                          </tr>
                        </thead>
                      </table>
                    </div>
                  </div>
                </div>
              </div>

              <!-- STAFF BY NON PROJECT AND PROJECT CHART -->
              <div class="col-md-3 col-xs-6">
                <div class="panel_s">
                  <div class="panel-body">
                    <div class="panel-body tw-px-6 tw-mx-auto tw-max-w-5xl tw-mb-6" style="background-color:#f3f4f6">
                      <div class="tw-flex tw-flex-col tw-justify-start">
                        <h5 class="no-margin tw-text-lg tw-font-semibold"><?= 'Project Staffing' ?></h5>
                        <p class="tw-text-sm tw-mt-0">Project and Non-project</p>
                      </div>
                    </div>
                    <div class="relative" id="staff_project_non_project_chart" style="height: 520;"></div>
                    <div class id="table-staff-project-non-project-wrapper" class="dataTables_wrapper dt-bootstrap4" style="height: 120px;">
                      <table id="table-staff-project-non-project" class="table">
                        <thead>
                          <tr>
                            <th style="font-weight: bold; text-align: center;"><?= 'Contract Type' ?></th>
                            <th style="text-align: center; font-weight: bold;"><?php echo _l('staff'); ?></th>
                          </tr>
                        </thead>
                      </table>
                    </div>
                  </div>
                </div>
              </div>

              <!-- STAFF BY FIXED AND PERMANENT CONTRACT CHART -->
              <div class="col-md-3 col-xs-6">
                <div class="panel_s">
                  <div class="panel-body">
                    <div class="panel-body tw-px-6 tw-mx-auto tw-max-w-5xl tw-mb-6" style="background-color:#f3f4f6">
                      <div class="tw-flex tw-flex-col tw-justify-start">
                        <h5 class="no-margin tw-text-lg tw-font-semibold"><?= 'Employment Types' ?></h5>
                        <p class="tw-text-sm tw-mt-0">Permanent (Tetap) and Fixed-term (Kontrak)</p>
                      </div>
                    </div>
                    <div class="relative" id="staff_fixed_permanent_chart" style="height: 520;"></div>
                    <div class id="table-staff-fixed-permanent-wrapper" class="dataTables_wrapper dt-bootstrap4" style="height: 120px;">
                      <table id="table-staff-fixed-permanent" class="table">
                        <thead>
                          <tr>
                            <th style="font-weight: bold; text-align: center;"><?= 'Employment Tipes' ?></th>
                            <th style="text-align: center; font-weight: bold;"><?php echo _l('staff'); ?></th>
                          </tr>
                        </thead>
                      </table>
                    </div>
                  </div>
                </div>
              </div>

              <!-- BIRTHDAY THIS MONTH -->
              <div class="col-md-6">
                <div class="panel_s">
                  <div class="panel-body">
                    <div class="panel-body tw-px-6 tw-mx-auto tw-max-w-5xl tw-mb-6" style="background-color:#f3f4f6">
                      <div class="tw-flex tw-flex-col tw-justify-start">
                        <h4 class="no-margin tw-text-xl tw-font-semibold">Birthday This Month</h4>
                        <p class="tw-text-sm tw-mt-0">Highlight employees birthdays this month</p>
                      </div>
                    </div>
                    <div id="table-birthday-staff-wrapper" class="dataTables_wrapper dt-bootstrap4">
                      <table id="table-birthday-staff" class="table dt-table scroll-responsive">
                        <thead>
                          <th><?php echo _l('no.'); ?></th>
                          <th><?php echo _l('staff'); ?></th>
                          <th><?php echo _l('staff_dt_email'); ?></th>
                          <th><?php echo _l('hrm_project_position'); ?></th>
                          <th><?php echo _l('birth_date'); ?></th>
                          <th><?php echo _l('Gender'); ?></th>
                        </thead>
                      </table>
                    </div>
                  </div>
                </div>
              </div>

              <!-- STAFF CHART BY FLUCTUATE -->
              <div class="col-md-6 col-xs-12">
                <div class="panel_s">
                  <div class="panel-body">
                    <div class="panel-body tw-px-6 tw-mx-auto tw-max-w-5xl tw-mb-6" style="background-color:#f3f4f6">
                      <div class="tw-flex tw-flex-col tw-justify-start">
                        <h4 class="no-margin tw-text-xl tw-font-semibold"><?php echo _l('hr_chart_seniority_fluctuations'); ?></h4>
                        <p class="tw-text-sm tw-mt-0">Analyze staff changes categorized by seniority levels</p>
                      </div>
                    </div>
                    <div id="staff_chart_by_fluctuate_according_to_seniority"></div>
                  </div>
                </div>
              </div>



            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php init_tail(); ?>
<script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>

<!-- DataTables and Buttons for Staff Report Export -->
<script src="https://cdn.datatables.net/buttons/2.3.6/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.print.min.js"></script>

<script src="https://code.highcharts.com/highcharts.js"></script>
<script src="https://code.highcharts.com/modules/exporting.js"></script>
<script src="https://code.highcharts.com/modules/export-data.js"></script>
<script src="https://code.highcharts.com/modules/offline-exporting.js"></script>
<script src="https://code.highcharts.com/modules/accessibility.js"></script>

<script>
  // var staffHeadNonHeadChart;
  var headCount = Number(<?php echo json_encode($data_filtered['total_staff_head_non_head']['total_headcount_staff'] ?: 0); ?>);
  var nonHeadCount = Number(<?php echo json_encode($data_filtered['total_staff_head_non_head']['total_non_headcount_staff'] ?: 0); ?>);
  var totalStaff = headCount + nonHeadCount;

  var bitProvider = Number(<?php echo json_encode($data_filtered['total_staff_by_contract_provider']['total_bit_staff'] ?: 0); ?>);
  var vendorProvider = Number(<?php echo json_encode($data_filtered['total_staff_by_contract_provider']['total_vendor_staff'] ?: 0); ?>);
  var totalProvider = bitProvider + vendorProvider;

  var nonProject = Number(<?php echo json_encode($data_filtered['total_staff_project_non_project']['total_non_project_staff'] ?: 0); ?>);
  var project = Number(<?php echo json_encode($data_filtered['total_staff_project_non_project']['total_project_staff'] ?: 0); ?>);
  var totalProjectNonProject = nonProject + project;

  var fixedContract = Number(<?php echo json_encode($data_filtered['total_staff_fixed_permanent']['total_fixed_contract_staff'] ?: 0); ?>);
  var permanentContract = Number(<?php echo json_encode($data_filtered['total_staff_fixed_permanent']['total_permanent_contract_staff'] ?: 0); ?>);
  var totalFixedPermanent = fixedContract + permanentContract;

  var contractNames = <?php echo json_encode(array_column($data_filtered['total_staff_by_contract_status'], 'contract_name')); ?>;
  var totalContracts = <?php echo json_encode(array_column($data_filtered['total_staff_by_contract_status'], 'total_contracts')); ?>;
  var numericTotalContracts = totalContracts.map(Number);
  
  var employmentStatusName = <?php echo json_encode(array_column($data_filtered['total_staff_by_employment_status'], 'employment_status')); ?>;
  var totalContractsFromEmploymentStatus = <?php echo json_encode(array_column($data_filtered['total_staff_by_employment_status'], 'total_contracts')); ?>;
  var numericTotalContractsFromEmploymentStatus = totalContractsFromEmploymentStatus.map(Number);

  staff_fixed_permanent_chart('staff_fixed_permanent_chart', fixedContract, permanentContract, totalFixedPermanent);

  function staff_fixed_permanent_chart(containerId, fixedContractStaff, permanentContractStaff, totalFixedPermanentStaff) {
    Highcharts.chart(containerId, {
      chart: {
        type: 'pie',
        custom: {},
        events: {
          render() {
            const chart = this,
              series = chart.series[0];
            let customLabel = chart.options.chart.custom.label;

            if (!customLabel) {
              customLabel = chart.options.chart.custom.label =
                chart.renderer.label(
                  'Total<br/>' +
                  `<strong>${totalFixedPermanentStaff}</strong>`
                )
                .css({
                  color: '#000',
                  textAnchor: 'middle'
                })
                .add();
            }

            const x = series.center[0] + chart.plotLeft,
              y = series.center[1] + chart.plotTop -
              (customLabel.attr('height') / 2);

            customLabel.attr({
              x,
              y
            });

            customLabel.css({
              fontSize: `20px`
            });
          }
        }
      },
      title: {
        text: 'Permanent (Tetap) & Fixed-term (Kontrak)',
      },
      subtitle: {
        text: `<strong>Total<br>${totalFixedPermanentStaff}</strong> `
      },
      tooltip: {
        pointFormat: '{series.name}: <b>{point.percentage:.0f}%</b>',
      },
      accessibility: {
        point: {
          valueSuffix: '%',
        },
      },
      plotOptions: {
        series: {
          allowPointSelect: true,
          cursor: 'pointer',
          borderRadius: 10,
          dataLabels: [{
            enabled: true,
            distance: -25,
            format: '{point.percentage:.0f}%',
            style: {
              fontSize: '0.75em'
            }
          }],
          showInLegend: true
        }
      },
      series: [{
        name: 'Staff',
        colorByPoint: true,
        innerSize: '60%',
        data: [{
            name: 'Tetap',
            y: permanentContractStaff,
            color: '#0F172A',
          },
          {
            name: 'Kontrak',
            y: fixedContractStaff,
            color: '#D84315',
          },
        ],
      }, ],
    });
  }

  staff_project_non_project_chart('staff_project_non_project_chart', nonProject, project, totalProjectNonProject);

  function staff_project_non_project_chart(containerId, nonProjectStaff, projectStaff, totalProjectNonProjectStaff) {
    Highcharts.chart(containerId, {
      chart: {
        type: 'pie',
        custom: {},
        events: {
          render() {
            const chart = this,
              series = chart.series[0];
            let customLabel = chart.options.chart.custom.label;

            if (!customLabel) {
              customLabel = chart.options.chart.custom.label =
                chart.renderer.label(
                  'Total<br/>' +
                  `<strong>${totalProjectNonProjectStaff}</strong>`
                )
                .css({
                  color: '#000',
                  textAnchor: 'middle'
                })
                .add();
            }

            const x = series.center[0] + chart.plotLeft,
              y = series.center[1] + chart.plotTop -
              (customLabel.attr('height') / 2);

            customLabel.attr({
              x,
              y
            });

            customLabel.css({
              fontSize: `20px`
            });
          }
        }
      },
      title: {
        text: 'Project & Non Project',
      },
      subtitle: {
        text: `<strong>Total<br>${totalProjectNonProjectStaff}</strong> `
      },
      tooltip: {
        pointFormat: '{series.name}: <b>{point.percentage:.0f}%</b>',
      },
      accessibility: {
        point: {
          valueSuffix: '%',
        },
      },
      plotOptions: {
        series: {
          allowPointSelect: true,
          cursor: 'pointer',
          borderRadius: 10,
          dataLabels: [{
            enabled: true,
            distance: -25,
            format: '{point.percentage:.0f}%',
            style: {
              fontSize: '0.75em'
            }
          }],
          showInLegend: true
        }
      },
      series: [{
        name: 'Staff',
        colorByPoint: true,
        innerSize: '60%',
        data: [{
            name: 'Non Project',
            y: nonProjectStaff,
            color: '#0F172A',
          },
          {
            name: 'Project',
            y: projectStaff,
            color: '#D84315',
          },
        ],
      }, ],
    });
  }

  staff_by_contract_provider_chart('staff_by_contract_provider_chart', bitProvider, vendorProvider, totalProvider);

  function staff_by_contract_provider_chart(containerId, bitProviderStaff, vendorProviderStaff, totalProviderStaff) {
    Highcharts.chart(containerId, {
      chart: {
        type: 'pie',
        custom: {},
        events: {
          render() {
            const chart = this,
              series = chart.series[0];
            let customLabel = chart.options.chart.custom.label;

            if (!customLabel) {
              customLabel = chart.options.chart.custom.label =
                chart.renderer.label(
                  'Total<br/>' +
                  `<strong>${totalProviderStaff}</strong>`
                )
                .css({
                  color: '#000',
                  textAnchor: 'middle'
                })
                .add();
            }

            const x = series.center[0] + chart.plotLeft,
              y = series.center[1] + chart.plotTop -
              (customLabel.attr('height') / 2);

            customLabel.attr({
              x,
              y
            });

            customLabel.css({
              fontSize: `20px`
            });
          }
        }
      },
      title: {
        text: 'Staff Contract Provider',
      },
      subtitle: {
        text: `<strong>Total<br>${totalProviderStaff}</strong> `
      },
      tooltip: {
        pointFormat: '{series.name}: <b>{point.percentage:.0f}%</b>',
      },
      accessibility: {
        point: {
          valueSuffix: '%',
        },
      },
      plotOptions: {
        series: {
          allowPointSelect: true,
          cursor: 'pointer',
          borderRadius: 10,
          dataLabels: [{
            enabled: true,
            distance: -25,
            format: '{point.percentage:.0f}%',
            style: {
              fontSize: '0.75em'
            }
          }],
          showInLegend: true
        }
      },
      series: [{
        name: 'Staff',
        colorByPoint: true,
        innerSize: '60%',
        data: [{
            name: 'BIT',
            y: bitProviderStaff,
            color: '#0F172A',
          },
          {
            name: 'Vendor',
            y: vendorProviderStaff,
            color: '#D84315',
          },
        ],
      }, ],
    });
  }

  staff_head_non_head_chart('staff_head_non_head_chart', headCount, nonHeadCount, totalStaff);

  function staff_head_non_head_chart(containerId, headcountStaff, nonHeadcountStaff, totalStaff) {
    Highcharts.chart(containerId, {
      chart: {
        type: 'pie',
        custom: {},
        events: {
          render() {
            const chart = this,
              series = chart.series[0];
            let customLabel = chart.options.chart.custom.label;

            if (!customLabel) {
              customLabel = chart.options.chart.custom.label =
                chart.renderer.label(
                  'Total<br/>' +
                  `<strong>${totalStaff}</strong>`
                )
                .css({
                  color: '#000',
                  textAnchor: 'middle'
                })
                .add();
            }

            const x = series.center[0] + chart.plotLeft,
              y = series.center[1] + chart.plotTop -
              (customLabel.attr('height') / 2);

            customLabel.attr({
              x,
              y
            });

            customLabel.css({
              fontSize: `20px`
            });
          }
        }
      },
      title: {
        text: 'Headcount & Non Headcount',
      },
      subtitle: {
        text: `<strong>Total<br>${totalStaff}</strong> `
      },
      tooltip: {
        pointFormat: '{series.name}: <b>{point.percentage:.0f}%</b>',
      },
      accessibility: {
        point: {
          valueSuffix: '%',
        },
      },
      plotOptions: {
        series: {
          allowPointSelect: true,
          cursor: 'pointer',
          borderRadius: 10,
          dataLabels: [{
            enabled: true,
            distance: -25,
            format: '{point.percentage:.0f}%',
            style: {
              fontSize: '0.75em'
            }
          }],
          showInLegend: true
        }
      },
      series: [{
        name: 'Staff',
        colorByPoint: true,
        innerSize: '60%',
        data: [{
            name: 'Headcount Staff',
            y: headcountStaff,
            color: '#0F172A',
          },
          {
            name: 'Non-Headcount Staff',
            y: nonHeadcountStaff,
            color: '#D84315',
          },
        ],
      }, ],
    });
  }


  contract_employment_status_chart('contract_employment_status_chart', employmentStatusName, numericTotalContractsFromEmploymentStatus)

  function contract_employment_status_chart(containerId, arrayStringContractEmploymentStatusNames, arrayNumberTotalContract) {
    Highcharts.chart(containerId, {
      chart: {
        type: 'column',
      },
      title: {
        text: 'Total Contract Staff',
      },
      xAxis: {
        categories: arrayStringContractEmploymentStatusNames,
        title: {
          text: 'Employment Status',
        },
      },
      yAxis: {
        min: 0,
        title: {
          text: 'Total Staff',
        },
      },
      tooltip: {
        pointFormat: '<b>{point.y}</b> staff',
      },
      series: [{
        name: 'Total Staff',
        data: arrayNumberTotalContract,
        color: '#C7253E',
      }, ],
    });
  }


  staff_chart_by_fluctuate_according_to_seniority('staff_chart_by_fluctuate_according_to_seniority', '', '');

  function staff_chart_by_fluctuate_according_to_seniority(id, value, title_c) {
    'use strict';

    var data = {};
    var sort_from = '0';
    var months_report = '';

    // Fetch data for the chart
    requestGetJSON('hr_profile/get_chart_senior_staff/' + sort_from + '/' + months_report).done(function(response) {
      // Set Highcharts options
      Highcharts.setOptions({
        chart: {
          style: {
            fontFamily: 'inherit !important',
            fill: 'black'
          }
        },
        colors: [
          '#119EFA', '#ef370dc7', '#15f34f', '#791db2d1',
          '#DDDF00', '#24CBE5', '#64E572', '#FF9655',
          '#FFF263', '#6AF9C4', '#50B432', '#0d91efc7', '#ED561B'
        ]
      });

      // Create the chart
      Highcharts.chart(id, {
        chart: {
          zoomType: 'xy'
        },
        title: {
          text: 'Ratio Of Changes In Staff By Seniority'
        },
        subtitle: {
          text: ''
        },
        credits: {
          enabled: false
        },
        xAxis: [{
          categories: [
            '<1 <?php echo _l('years'); ?>',
            '1-2 <?php echo _l('years'); ?>',
            '3-4 <?php echo _l('years'); ?>',
            '5-6 <?php echo _l('years'); ?>',
            '7-8 <?php echo _l('years'); ?>',
            '> 8 <?php echo _l('years'); ?>'
          ],
          crosshair: true
        }],
        yAxis: [{
            // Primary yAxis
            labels: {
              format: '{value} %',
              style: {
                color: '#FFC700'
              }
            },
            title: {
              text: '<?php echo _l('ratio'); ?>',
              style: {
                color: '#FFC700'
              }
            }
          },
          {
            // Secondary yAxis
            title: {
              text: '<?php echo _l('hr_number_of_employees'); ?>',
              style: {
                color: '#007F73'
              }
            },
            labels: {
              format: '{value} ',
              style: {
                color: '#007F73'
              }
            },
            opposite: true
          }
        ],
        tooltip: {
          shared: true
        },
        series: [{
            name: '<?php echo _l('hr_number_of_employees'); ?>',
            type: 'column',
            yAxis: 1,
            data: response.data,
            tooltip: {
              valueSuffix: ' <?php echo _l('people'); ?>'
            },
            color: '#007F73'
          },
          {
            name: '<?php echo _l('ratio'); ?>',
            type: 'spline',
            data: response.data_ratio,
            color: '#FFC700',
            tooltip: {
              valueSuffix: ' %'
            }
          }
        ]
      });
    });
  }

  $(document).ready(function() {

    $('#table-staff-per-division').dataTable().fnDestroy();
    $('#table-contract-overdue').dataTable().fnDestroy();
    $('#table-contract-expiring').dataTable().fnDestroy();
    $('#table-birthday-staff').dataTable().fnDestroy();
    $('#table-staff-reports').dataTable().fnDestroy();
    $('#table-contract-status').dataTable().fnDestroy();

    const tableStaff = $('#table-staff-per-division').dataTable({
      paging: false,
      scrollCollapse: false,
      scrollY: '525px',
      fixedHeader: true,
    });

    const tableContractOverdue = $('#table-contract-overdue').dataTable({
      paging: false,
      scrollCollapse: false,
      scrollY: '50vh',
      fixedHeader: true,
    });

    const tableContractExpiring = $('#table-contract-expiring').dataTable({
      paging: false,
      scrollCollapse: false,
      scrollY: '50vh',
      fixedHeader: true,
    });

    const tableBirthdayStaff = $('#table-birthday-staff').dataTable({
      paging: false,
      scrollCollapse: false,
      scrollY: '250px',
      fixedHeader: true,
    });

    const tableStaffReports = $('#table-staff-reports').dataTable({
      paging: false,
      scrollCollapse: false,
      scrollY: '500px',
      fixedHeader: true,
      dom: 'Bfrtip',
      buttons: ['csv', 'excel', 'pdf', 'print']
    });

    const tableContractStatus = $('#table-contract-status').dataTable({
      paging: false,
      scrollCollapse: false,
      fixedHeader: true,
      searching: false,
    });



    function applyFilters() {
      var month = $('#month_filter').val();
      var job_position = $('#staff_position').val();
      var role = $('#staff_role').val();
      var active = $('#active_status').val();
      var contract_status = $('#contract_status').val();

      $.ajax({
        url: admin_url + 'hrm/filterDashboardData',
        type: 'POST',
        data: {
          month: month,
          job_position: job_position,
          role: role,
          active: active,
          contract_status: contract_status
        },
        dataType: 'json',
        success: function(response) {
          console.log(response)
          $('#total-active-staff').text(response.total_active_staff);
          $('#new-staff-of-the-month').text(response.new_staff_of_the_month);
          $('#staff-with-insurances').text(response.total_staff_with_insurances);
          $('#total-overdue-contracts').text(response.overdue_contracts.total);
          $('#total-expiring-contracts').text(response.expiring_contracts.total);

          var $tableOverdue = $('#table-contract-overdue').DataTable();
          var $tableExpiring = $('#table-contract-expiring').DataTable();
          var $tableStaffDivision = $('#table-staff-per-division').DataTable();
          var $tableBirthdayStaff = $('#table-birthday-staff').DataTable();
          var $tableStaffReport = $('#table-staff-reports').DataTable();
          var $tableContractReport = $('#table-contract-status').DataTable();

          var $contractEmploymentStatusChart = $('#contract_employment_status_chart');
          var $staffHeadNonHeadChart = $('#staff_head_non_head_chart');
          var $staffContractProviderChart = $('#staff_by_contract_provider_chart');
          var $staffProjectNonProjectChart = $('#staff_project_non_project_chart');
          var $staffFixedPermanentChart = $('#staff_fixed_permanent_chart');

          $tableStaffReport.clear();
          response.staff_reports.forEach(function(staff_report) {
              $tableStaffReport.row.add([
                  staff_report.no,
                  staff_report.nameWithProfile,
                  staff_report.labels,
                  staff_report.contractStatus,
                  staff_report.insuranceStatus,
              ]);
          });
          $tableStaffReport.draw();

          $tableOverdue.clear(); // Clear existing data
          var no_overdue_contract = 1;
          response.overdue_contracts.items.forEach(function(overdue_contract) {
              $tableOverdue.row.add([
                  no_overdue_contract++,
                  '<a href="' + admin_url + 'hrm/contract/' + overdue_contract.id_contract + '">' + overdue_contract.name_contract + '</a>',
                  overdue_contract.staff,
                  overdue_contract.start_valid,
                  overdue_contract.end_valid,
                  overdue_contract.name_contracttype
              ]);
          });
          $tableOverdue.draw();

          $tableExpiring.clear(); // Clear existing data
          var no_expire_contract = 1;
          response.expiring_contracts.items.forEach(function(expire_contract) {
              $tableExpiring.row.add([
                  no_expire_contract++,
                  '<a href="' + admin_url + 'hrm/contract/' + expire_contract.id_contract + '">' + expire_contract.name_contract + '</a>',
                  expire_contract.staff,
                  expire_contract.start_valid,
                  expire_contract.end_valid,
                  expire_contract.name_contracttype
              ]);
          });
          $tableExpiring.draw();

          $tableStaffDivision.clear();
          var no_staff_division = 1;
          response.staff_per_division.forEach(function(staff_division) {
              $tableStaffDivision.row.add([
                  no_staff_division++,
                  staff_division.position_name,
                  '<div style="text-align: center;">' + staff_division.total_staff + '</div>'
              ]);
          });
          $tableStaffDivision.draw();

          $tableBirthdayStaff.clear();
          response.birthday_staff.forEach(function(birthday_staff) {
              $tableBirthdayStaff.row.add([
                  birthday_staff.no,
                  '<a href="' + admin_url + 'admin/hrm/member/' + birthday_staff.staffid + '">' + birthday_staff.profile_image + '</a><br>' +
                  '<a href="' + admin_url + 'hrm/member/' + birthday_staff.staffid + '">' + birthday_staff.name + '</a>',
                  birthday_staff.email,
                  birthday_staff.departments.position_name,
                  birthday_staff.birthday,
                  birthday_staff.sex
              ]);
          });
          $tableBirthdayStaff.draw();

          const arrayStringContractNames = response.total_staff_by_contract_status.map(item => item.contract_name);
          const arrayStringContractEmploymentStatusNames = response.total_staff_by_employment_status.map(item => item.employment_status);
          const arrayNumberTotalContract = response.total_staff_by_employment_status.map(item => parseInt(item.total_contracts, 10));
          $contractEmploymentStatusChart.innerHTML = contract_employment_status_chart('contract_employment_status_chart', arrayStringContractEmploymentStatusNames, arrayNumberTotalContract)

          $tableContractReport.clear();
          // response.total_staff_by_contract_status.forEach(function(contracts_report) {
          //     $tableContractReport.row.add([
          //         contracts_report.contract_name,
          //         contracts_report.total_contracts
          //     ]);
          // });
          response.total_staff_by_employment_status.forEach(function(contracts_report) {
              $tableContractReport.row.add([
                  contracts_report.employment_status,
                  contracts_report.total_contracts
              ]);
          });
          $tableContractReport.draw();

          const headCountStaff = parseInt(response.total_staff_head_non_head.total_headcount_staff, 10) || 0;
          const nonHeadCountStaff = parseInt(response.total_staff_head_non_head.total_non_headcount_staff, 10) || 0;
          const totalStaff = headCountStaff + nonHeadCountStaff;
          $staffHeadNonHeadChart.innerHTML = staff_head_non_head_chart('staff_head_non_head_chart', headCountStaff, nonHeadCountStaff, totalStaff);
          $('#table-staff-head-non-head-count tbody').remove(); // Ensure old <tbody> is removed
          $('#table-staff-head-non-head-count').append(`
              <tbody>
                  <tr>
                      <td style="text-align: center;"><?php echo _l('hr_head'); ?></td>
                      <td style="text-align: center;">${response.total_staff_head_non_head.total_headcount_staff || 0}</td>
                  </tr>
                  <tr>
                      <td style="text-align: center;"><?php echo _l('hr_nonhead'); ?></td>
                      <td style="text-align: center;">${response.total_staff_head_non_head.total_non_headcount_staff || 0}</td>
                  </tr>
              </tbody>
          `);
          
          const bitProviderStaff = parseInt(response.total_staff_by_contract_provider.total_bit_staff, 10) || 0;
          const vendorProviderStaff = parseInt(response.total_staff_by_contract_provider.total_vendor_staff, 10) || 0;
          const totalProviderStaff = bitProviderStaff + vendorProviderStaff;
          $staffContractProviderChart.innerHTML = staff_by_contract_provider_chart('staff_by_contract_provider_chart', bitProviderStaff, vendorProviderStaff, totalProviderStaff);
          $('#table-staff-by-contract-provider tbody').remove(); // Ensure old <tbody> is removed
          $('#table-staff-by-contract-provider').append(`
              <tbody>
                  <tr>
                      <td style="text-align: center;"><?= 'BIT' ?></td>
                      <td style="text-align: center;">${response.total_staff_by_contract_provider.total_bit_staff || 0}</td>
                  </tr>
                  <tr>
                      <td style="text-align: center;"><?= 'Vendor' ?></td>
                      <td style="text-align: center;">${response.total_staff_by_contract_provider.total_vendor_staff || 0}</td>
                  </tr>
              </tbody>
          `);
          
          const nonProjectStaff = parseInt(response.total_staff_project_non_project.total_non_project_staff, 10) || 0;
          const projectStaff = parseInt(response.total_staff_project_non_project.total_project_staff, 10) || 0;
          const totalProjectNonProjectStaff = nonProjectStaff + projectStaff;
          $staffProjectNonProjectChart.innerHTML = staff_project_non_project_chart('staff_project_non_project_chart', nonProjectStaff, projectStaff, totalProjectNonProjectStaff);
          $('#table-staff-project-non-project tbody').remove(); // Ensure old <tbody> is removed
          $('#table-staff-project-non-project').append(`
              <tbody>
                  <tr>
                      <td style="text-align: center;"><?= 'Non Project' ?></td>
                      <td style="text-align: center;">${response.total_staff_project_non_project.total_non_project_staff || 0}</td>
                  </tr>
                  <tr>
                      <td style="text-align: center;"><?= 'Project' ?></td>
                      <td style="text-align: center;">${response.total_staff_project_non_project.total_project_staff || 0}</td>
                  </tr>
              </tbody>
          `);
          
          const permanentContractStaff = parseInt(response.total_staff_fixed_permanent.total_permanent_contract_staff, 10) || 0;
          const fixedContractStaff = parseInt(response.total_staff_fixed_permanent.total_fixed_contract_staff, 10) || 0;
          const totalFixedPermanentStaff = permanentContractStaff + fixedContractStaff;
          $staffFixedPermanentChart.innerHTML = staff_fixed_permanent_chart('staff_fixed_permanent_chart', permanentContractStaff, fixedContractStaff, totalFixedPermanentStaff);
          $('#table-staff-fixed-permanent tbody').remove(); // Ensure old <tbody> is removed
          $('#table-staff-fixed-permanent').append(`
              <tbody>
                  <tr>
                      <td style="text-align: center;"><?= 'Tetap' ?></td>
                      <td style="text-align: center;">${response.total_staff_fixed_permanent.total_permanent_contract_staff || 0}</td>
                  </tr>
                  <tr>
                      <td style="text-align: center;"><?= 'Kontrak' ?></td>
                      <td style="text-align: center;">${response.total_staff_fixed_permanent.total_fixed_contract_staff || 0}</td>
                  </tr>
              </tbody>
          `);

        },
        error: function(xhr, status, error) {
          console.error("AJAX error:", error);
        }
      });
    }

    // console.log(month `| divisi : ${job_position} | role : ${role} | active : ${active} | contract status ${contract_status}`)
    $('#month_filter, #staff_position, #staff_role, #active_status, #contract_status').on('change', function() {
      applyFilters();
    });

    applyFilters();
  });

  // IIFE to avoid global scope pollution
  (() => {
    // Store processed inputs to avoid re-processing
    const processedInputs = new WeakSet();

    // Create SVG template once
    const svgTemplate = `
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <circle cx="11" cy="11" r="8"></circle>
        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
      </svg>`;

    // Function to check if an input should be styled
    function shouldStyleInput(input) {
      const label = input.closest('label');
      return label &&
        label.textContent.trim().includes('Search:') &&
        !processedInputs.has(input) &&
        !input.closest('.custom-search');
    }

    // Function to style a single search input
    function styleSearchInput(input) {
      if (!shouldStyleInput(input)) {
        return;
      }

      const label = input.closest('label');

      // Create elements
      const wrapper = document.createElement('div');
      wrapper.className = 'custom-search';

      const iconSpan = document.createElement('span');
      iconSpan.className = 'search-icon';
      iconSpan.innerHTML = svgTemplate;

      // Add click handler
      iconSpan.addEventListener('click', () => input.focus());

      // Add placeholder if it doesn't exist
      if (!input.placeholder) {
        input.placeholder = 'Search...';
      }

      // Build DOM structure
      wrapper.append(iconSpan, input);
      label.replaceWith(wrapper);

      // Mark as processed
      processedInputs.add(input);
    }

    // Process all existing search inputs
    function processExistingInputs() {
      document.querySelectorAll('input[type="search"]').forEach(styleSearchInput);
    }

    // Set up mutation observer for dynamically added inputs
    const observer = new MutationObserver(mutations => {
      let shouldProcess = false;

      for (const mutation of mutations) {
        // Quick check if mutation might contain relevant changes
        if (mutation.type === 'childList' &&
          (mutation.addedNodes.length || mutation.target.nodeType === Node.ELEMENT_NODE)) {
          shouldProcess = true;
          break;
        }
      }

      // Only process if we found relevant changes
      if (shouldProcess) {
        document.querySelectorAll('input[type="search"]').forEach(styleSearchInput);
      }
    });

    // Initial processing
    processExistingInputs();

    // Start observing
    observer.observe(document.body, {
      childList: true,
      subtree: true,
      characterData: true // Include this to catch text changes in labels
    });
  })();
</script>