<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>

<?php echo link_tag('modules/hrm/assets/css/member.css'); ?>

<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="panel_s">
                    <div class="panel-body">
                        <?php if (is_admin() || has_permission('staff', '', 'create')) { ?>
                        <div class="_buttons">
                            <a href="<?php echo admin_url('hrm/member') .'?mode=create'; ?>" class="btn mright5 btn-info pull-left display-block hidden-xs"><?php echo _l('new_staff'); ?></a>
                            </a>
                            <div class="clearfix"></div>
                            <br>
                        </div>
                        <?php } ?>
                        <div class="row">
                            <!-- filter : DIVISI -->
                            <div class="col-md-3 pull-left">
                                <?php 
                                echo render_select('staff_position',
                                $positions,
                                array('position_id','position_name'),'', '', 
                                array('multiple' => true, 'data-actions-box' => true, 'data-none-selected-text' => _l('hrm_filter_by_division')), 
                                array(), '', '', false); ?>
                            </div>
                            <!-- filter : JABATAN -->
                            <div class="col-md-3 pull-left">
                                <?php 
                                echo render_select('staff_role',
                                $staff_role,
                                array('roleid','name'),'', '', array('multiple' => true, 'data-actions-box' => true, 'data-none-selected-text' => _l('hrm_filter_by_role')), 
                                array(), '', '', false); ?>
                            </div>
                            <!-- filter : STATUS AKTIF -->
                            <div class="col-md-2 pull-left">
                                <select 
                                    name="active_status[]" class="selectpicker"
                                    multiple="true" 
                                    id="active_status" 
                                    data-width="100%" 
                                    data-none-selected-text="<?php echo _l('hrm_filter_by_contract_activation'); ?>">                                    
                                    <option value="1"><?php echo _l('hrm_staff_filter_status_dropdown_active'); ?></option>
                                    <option value="0"><?php echo _l('hrm_staff_filter_status_dropdown_inactive'); ?></option>
                                </select>
                            </div>

                            <!-- filter : NON AKTIF-STATUS -->
                            <div class="col-md-2 pull-left">
                                <select name="status_work[]" class="selectpicker" multiple="true" id="status_work" data-width="100%" data-none-selected-text="<?php echo _l('hrm_staff_filter_status_inactive_reason'); ?>"> 
                                </select>
                            </div>

                            <!-- contract status filter -->
                            <?php $contract_types = $this->hrm_model->get_contracttype(); ?>
                            <div class="col-md-2 leads-filter-column pull-left">
                                <select name="contract_status[]" id="contract_status" 
                                        data-live-search="true" 
                                        class="selectpicker" 
                                        multiple="true" 
                                        data-width="100%" 
                                        data-none-selected-text="<?php echo _l('hrm_filter_by_contract_status'); ?>">
                                    <?php foreach ($contract_types as $type) { ?>
                                        <option value="<?php echo htmlspecialchars($type['name_contracttype']); ?>">
                                            <?php echo htmlspecialchars($type['name_contracttype']); ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div class="clearfix"></div>
                        <br>
                        <div class="clearfix"></div>
                        <?php
                        $table_data = array(
                            _l('hrm_staff_id'),
                            _l('hrm_hr_code'),
                            _l('hrm_full_name'),
                            _l('hrm_reference_phone_number'),
                            _l('staff_dt_email'),
                            _l('hrm_sex'),
                            _l('hrm_job_position'),
                            _l('hrm_role'),
                            _l('contract_status'),
                            _l('staff_start_valid'),
                            _l('staff_end_valid'),
                            _l('hrm_staff_dt_active'),
                            );
                        render_datatable($table_data,'table_staff');
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="delete_staff" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <?php echo form_open(admin_url('hrm/delete_staff',array('delete_staff_form'))); ?>
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><?php //echo _l('delete_staff'); ?></h4>
            </div>
            <div class="modal-body">
                <div class="delete_id">
                    <?php echo form_hidden('id'); ?>
                </div>
                <p style="font-weight: bold; font-size:20px; text-align:center; margin-bottom:20px">Are you sure you want to delete this staff member?</p>
                <p>This action will permanently erase all data related to this staff member, including:</p>
                <ul style="list-style-type: disc; margin-left: 20px;">
                    <li>Staff Personal Information</li>
                    <li>Staff Contract</li>
                    <li>Staff Insurance</li>
                    <li>Any associated records or documents</li>
                </ul>
                <span>This action cannot be undone.</span><span style="font-weight:600"> Please be aware of the actions you are taking! </span>
                <!-- <p><?php echo _l('delete_staff_info'); ?></p>
                <?php
                echo render_select('transfer_data_to',$staff_members,array('staffid',array('firstname','lastname')),'staff_member',get_staff_user_id(),array(),array(),'','',false);
                ?> -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo _l('close'); ?></button>
                <button type="submit" class="btn btn-danger _delete"><?php echo _l('confirm'); ?></button>
            </div>
        </div><!-- /.modal-content -->
        <?php echo form_close(); ?>
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
<?php init_tail(); ?>
<script>
    $(function(){
        // FILTER INIT
        var allRoles = <?php echo json_encode($staff_role); ?>;
        $('#staff_position').on('change', function() {
            var selectedPosition = $(this).val();
            var filteredRoles;

            if (selectedPosition.length === 0) {
                filteredRoles = allRoles;
            } else {
                filteredRoles = allRoles.filter(function(roles) {
                    return selectedPosition.includes(roles.division.toString());
                });
            }

            $('#staff_role').empty();
            filteredRoles.forEach(function(staff_role) {
                $('#staff_role').append(new Option(staff_role.name, staff_role.roleid));
            });
            $('#staff_role').selectpicker('refresh');
        });


    //combotree
        var tree_dep = $('#hrm_derpartment_tree').comboTree({
                source : <?php echo ''.$dep_tree; ?>
                });
        
    //combotree end
        var StaffServerParams = {
            "staff_position" : "[name='staff_position']",
            "staff_role": "[name='staff_role']",
            "active_status" : "[name='active_status[]']",
            "status_work": "[name='status_work[]']",
            "contract_status": "select[name='contract_status[]']",
        };
        table_staff = $('table.table-table_staff');
        initDataTable(table_staff,admin_url + 'hrm/table', undefined,undefined, StaffServerParams);
        
        //staff position
        $.each(StaffServerParams, function() {
            $('#staff_position').on('change', function() {
                table_staff.DataTable().ajax.reload().columns.adjust();
            });
        });
         
        //staff role
        $.each(StaffServerParams, function() {
            $('#staff_role').on('change', function() {
                table_staff.DataTable().ajax.reload(
                    function(json) {
                        console.log(json);
                    }
                )
                    .columns.adjust();
            });
        });


        //staff active status
        $.each(StaffServerParams, function() {
                $('#active_status').on('change', function() {
                    table_staff.DataTable().ajax.reload().columns.adjust();
                });
            });

        //staff contract status
        $.each(StaffServerParams, function() {
                $('#contract_status').on('change', function() {
                    table_staff.DataTable().ajax.reload().columns.adjust();
                });
            });

        //staff status work
        $.each(StaffServerParams, function() {
                $('#status_work').on('change', function() {
                    table_staff.DataTable().ajax.reload()
                        .columns.adjust();
                });
            });
        
        
        // non-active status filter show-or-hide
        $(document).ready(function() {
            const inactiveStatusOptions = [
                { value: 'pengunduran_diri', text: 'Pengunduran Diri' },
                { value: 'habis_kontrak', text: 'Habis Kontrak' },
                { value: 'phk', text: 'PHK' },
                { value: 'pensiun', text: 'Pensiun' }
            ];
            
            const $inactiveStatusWork = $('#status_work');
            inactiveStatusOptions.forEach(option => {
                $inactiveStatusWork.append(new Option(option.text, option.value));
            });
    
            $('.selectpicker').selectpicker({
                liveSearch: true
            });
    
            $('#active_status').on('change', function() {
                const selectedValues = $(this).val();
                const $statusWorkContainer = $('#status_work').closest('.col-md-2');
    
                if (selectedValues && selectedValues.includes("0")) {
                    $statusWorkContainer.show();
                    $('#status_work').selectpicker('refresh');
                } else {
                    $statusWorkContainer.hide();
                    $('#status_work').selectpicker('val', '');
                    $('#status_work').selectpicker('refresh');
                }
            });
    
            // Trigger initial state
            $('#active_status').trigger('change');
        });
    })

    function delete_staff_member(id){
	"use strict";
        $('#delete_staff').modal('show');
        $('#delete_staff .delete_id input').val(id);
        // $('#transfer_data_to').find('option').prop('disabled',false);
        // $('#transfer_data_to').find('option[value="'+id+'"]').prop('disabled',true);
        // $('#transfer_data_to').selectpicker('refresh');
    }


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
