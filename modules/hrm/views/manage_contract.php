<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>

<?php echo link_tag('modules/hrm/assets/css/contract.css'); ?>

<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="panel_s">
                    <div class="_filters _hidden_inputs hidden">
                    </div>
                    <div class="panel-body">
                        <!-- add new contract button -->
                        <?php if (has_permission('hrm_contract', '', 'create')) { { ?>
                                <div class="_buttons">
                                    <a href="<?php echo admin_url('hrm/contract' . '?mode=add'); ?>" class="btn btn-info pull-left display-block"><?php echo _l('new_contract'); ?></a>
                                </div>
                                <a  style="outline: none; box-shadow: none; margin-left: 1.5rem;" 
                                    href="<?php echo admin_url('hrm/import_xlsx_contract'); ?>" 
                                    class="btn btn-success" 
                                    title="Import Excel">
                                    <?php echo 'Import Excel'; ?>
                                </a>
                            <?php } ?>
                            <div class="clearfix"></div>
                            <br>
                        <?php } ?>

                        <div class="row">
                            <!-- staff filter -->
                            <?php $pro = $this->hrm_model->get_staff('', ['staffid !=' => 1]); ?>
                            <div class="col-md-3 leads-filter-column pull-left">
                                <select 
                                    name="staff[]" 
                                    id="staff" 
                                    data-live-search="true" 
                                    class="selectpicker" 
                                    multiple="true" 
                                    data-actions-box="true"
                                    data-width="100%" 
                                    data-none-selected-text="<?php echo _l('hrm_filter_by_staff'); ?>">
                                    <?php foreach ($pro as $s) { ?>
                                        <option value="<?php echo htmlspecialchars($s['staffid']); ?>"><?php echo htmlspecialchars($s['firstname']); ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                            <!-- contract status filter -->
                            <?php $contract_types = $this->hrm_model->get_contracttype(); ?>
                            <div class="col-md-3 leads-filter-column pull-left">
                                <select name="contract_status[]" id="contract_status" 
                                        data-live-search="true" 
                                        class="selectpicker" 
                                        multiple="true" 
                                        data-actions-box="true" 
                                        data-width="100%" 
                                        data-none-selected-text="<?php echo _l('hrm_filter_by_contract_status'); ?>">
                                    <?php foreach ($contract_types as $type) { ?>
                                        <option value="<?php echo htmlspecialchars($type['name_contracttype']); ?>">
                                            <?php echo htmlspecialchars($type['name_contracttype']); ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>
                            
                            <!-- start date filter -->
                            <div class="col-md-2 leads-filter-column pull-right">
                                <div class="form-group" app-field-wrapper="validity_end_date">
                                    <div class="input-group date">
                                        <input type="text" id="validity_end_date" name="validity_end_date" class="form-control datepicker" value="" autocomplete="off" placeholder="<?php echo _l('validity_end_date') ?>">
                                        <div class="input-group-addon">
                                            <i class="fa fa-calendar calendar-icon"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- end date filter -->
                            <div class="col-md-2 leads-filter-column pull-right">
                                <div class="form-group" app-field-wrapper="validity_start_date">
                                    <div class="input-group date">
                                        <input type="text" id="validity_start_date" name="validity_start_date" class="form-control datepicker" value="" autocomplete="off" placeholder="<?php echo _l('validity_start_date') ?>">
                                        <div class="input-group-addon">
                                            <i class="fa fa-calendar calendar-icon"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>


                        </div>
                        <br>

                        <!-- contract table -->
                        <div class="row">
                            <div class="col-md-12" id="small-table">
                                <div class="panel_s">
                                    <div class="panel-body">
                                        <div class="clearfix"></div>
                                        <?php echo form_hidden('hrmcontractid', $hrmcontractid); ?>
                                        <!-- if hrmcontract id found in url -->
                                        <?php
                                        $table_data = array(
                                            _l('no.'),
                                            _l('name_contract'),
                                            _l('staff'),
                                            _l('start_valid'),
                                            _l('end_valid'),
                                            _l('employment_contract'),
                                            // _l('detail'),
                                        );
                                        $custom_fields = get_custom_fields('staff', array('show_on_table' => 1));
                                        foreach ($custom_fields as $field) {
                                            array_push($table_data, $field['name']);
                                        }
                                        render_datatable($table_data, 'table_contract');
                                        ?>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-7 small-table-right-col">
                                <div id="hrm_contract" class="hide">
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- modal to display -->
<div class="modal fade" id="contract_dates_modal" tabindex="-1" role="dialog">
    <div class="modal-dialog" style="display: flex;justify-content:center">
        <div class="modal-content" style="width:50vw">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><?php echo _l('contract_dates_history'); ?></h4>
            </div>
            <div class="modal-body">
                <div id="contract_dates_body">
                    <!-- Contract dates will be loaded here via AJAX -->
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo _l('close'); ?></button>
            </div>
        </div>
    </div>
</div>


<?php init_tail(); ?>
<script>
    function show_contract_dates(id) {
        $.ajax({
            url: admin_url + 'hrm/get_contract_dates_display/' + id,
            type: 'GET',
            success: function(response) {
                var result = JSON.parse(response);
                // Populate the modal with the received HTML
                $('#contract_dates_body').html(result.html);
                $('#contract_dates_modal').modal('show');
            },
            error: function() {
                alert("Error fetching contract dates.");
            }
        });
    }

    var tree_dep = $('#hrm_derpartment_tree').comboTree({
        source: <?php echo '' . $dep_tree; ?>
    });

    var ContractsServerParams = {
        "hrm_deparment": "input[name='hrm_deparment']",
        "hrm_staff": "select[name='staff[]']",
        "contract_status": "select[name='contract_status[]']",
        "validity_start_date": "input[name='validity_start_date']",
        "validity_end_date": "input[name='validity_end_date']",
    };
    $.each($('._hidden_inputs._filters input'), function() {
        ContractsServerParams[$(this).attr('name')] = '[name="' + $(this).attr('name') + '"]';
    });

    table_contract = $('table.table-table_contract');
    initDataTable(table_contract, admin_url + 'hrm/table_contract', undefined, undefined, ContractsServerParams, <?php echo hooks()->apply_filters('contracts_table_default_order', json_encode(array(5, 'asc'))); ?>);

    //combotree department
    $('#hrm_derpartment_tree').on('change', function() {
        $('#hrm_deparment').val(tree_dep.getSelectedItemsId());
        table_contract.DataTable().ajax.reload()
            .columns.adjust()
            .responsive.recalc();
    });
    $('#staff').on('changed.bs.select', function() {
        table_contract.DataTable().ajax.reload().columns.adjust().responsive.recalc();
    });
    $('#contract_status').on('changed.bs.select', function() {
        table_contract.DataTable().ajax.reload().columns.adjust().responsive.recalc();
    });
    $('#validity_start_date').on('change', function() {
        table_contract.DataTable().ajax.reload().columns.adjust().responsive.recalc();
    });
    $('#validity_end_date').on('change', function() {
        table_contract.DataTable().ajax.reload().columns.adjust().responsive.recalc();
    });
    init_hrm_contract();
    //init table contract view
    function init_hrm_contract(id) {
        load_small_table_item(id, '#hrm_contract', 'hrmcontractid', 'hrm/get_hrm_contract_data_ajax', '.table-table_contract');
    }

    // search bar custom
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

    // Function to style a single search input
    function styleSearchInput(input) {
        if (processedInputs.has(input) || input.closest('.custom-search')) {
        return;
        }

        const label = input.closest('label');
        if (!label) return;

        // Create elements
        const wrapper = document.createElement('div');
        wrapper.className = 'custom-search';

        const iconSpan = document.createElement('span');
        iconSpan.className = 'search-icon';
        iconSpan.innerHTML = svgTemplate;
        
        // Add click handler
        iconSpan.addEventListener('click', () => input.focus());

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
        for (const mutation of mutations) {
        // Handle added nodes
        if (mutation.addedNodes.length) {
            mutation.addedNodes.forEach(node => {
            // Check if the node is an element and matches our selector
            if (node.nodeType === Node.ELEMENT_NODE) {
                if (node.matches('input[type="search"]')) {
                styleSearchInput(node);
                } else {
                // Check for search inputs within added subtree
                node.querySelectorAll('input[type="search"]').forEach(styleSearchInput);
                }
            }
            });
        }
        }
    });

    // Initial processing
    processExistingInputs();

    // Start observing
    observer.observe(document.body, {
        childList: true,
        subtree: true
    });
    })();
</script>
</body>

</html>