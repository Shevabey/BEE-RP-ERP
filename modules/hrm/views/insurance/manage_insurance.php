<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>

<?= link_tag('modules/hrm/assets/css/insurance.css'); ?>

<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="panel_s">
                    <div class="panel-body">
                        <!-- add edit and modify insurance -->
                        <?php if(has_permission('hrm_insurance','','create')){ ?>
                        <div class="_buttons">
                            <a href="<?= admin_url('hrm/insurance'); ?>" class="btn btn-info mright5 pull-left display-block"><?= _l('add_edit_modfy_insurance'); ?></a>
                        </div>
                        <div class="clearfix"></div>
                        <br>
                        <?php } ?>

                        <div class="row filter_by">
                            <!-- staff filter -->
                           <?php  $pro = $this->hrm_model->get_staff();?>
                           <div  class="col-md-3 leads-filter-column pull-left">
                                  <select 
                                    name="staff[]" 
                                    id="staff" 
                                    data-live-search="true" 
                                    class="selectpicker"
                                    multiple="true" 
                                    data-actions-box="true" 
                                    data-width="100%" 
                                    data-none-selected-text="<?= _l('hrm_filter_by_staff'); ?>">
                                    <?php foreach($pro as $s) { ?>
                                      <option value="<?= htmlspecialchars($s['staffid']); ?>"><?= htmlspecialchars($s['firstname']); ?></option>
                                      <?php } ?>
                                  </select>
                            </div> 
                            
                            <!-- division filter -->
                            <div class="col-md-3 pull-left">
                                <?php 
                                echo render_select('staff_position',
                                $positions,
                                array('position_id','position_name'),'', '', 
                                array('multiple' => true, 'data-actions-box' => true, 'data-none-selected-text' => _l('hrm_filter_by_division')), 
                                array(), '', '', false); ?>
                            </div>
                            
                        </div>
                        <br>

                        <!-- insurance table -->
                        <div class="row">
                           <div class="col-md-12" id="small-table">
                              <div class="panel_s">
                                 <div class="panel-body">
                                <div class="clearfix"></div>

                                 <!-- if hrmcontract id found in url -->
                                 <div class="tab-content">
                                 <!-- start -->
                                <div role="tabpanel" class="tab-pane active" id="tab_list_insurance">
                                   
                                    <?php
                                    $table_data = array(
                                        _l('hrm_hr_code'),
                                        _l('hrm_full_name'),
                                        _l('hrm_job_position'),
                                        _l('hrm_role'),
                                        _l('bpjs_kesehatan'),                                                           
                                        _l('bpjs_ketenagakerjaan'),
                                        _l('detail'),
                                        );
                                    render_datatable($table_data,'table_insurance');
                                    ?>

                                </div>
                                <div role="tabpanel" class="tab-pane" id="tab_statistic">
                                    
                                </div>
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
<?php init_tail(); ?>

<!-- modal to display -->
<div class="modal fade" id="insurance_detail_modal" tabindex="-1" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header">
                <h4 class="modal-title tw-text-xl tw-font-semibold">
                    <?= _l('insurance_detail'); ?>
                </h4>
                <button type="button" class="close tw-text-gray-500 tw-hover:text-gray-800" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <!-- Modal Body -->
            <div class="tw-px-4">
                <table class="table table-hover">
                    <tbody id="insurance_detail_body">
                    </tbody>
                </table>
            </div>
            <!-- Modal Footer -->
            <div class="modal-footer tw-mt-6">
                <button type="button" class="btn tw-btn-outline-secondary" data-dismiss="modal">
                    <?= _l('close'); ?>
                </button>
            </div>
        </div>
    </div>
</div>

<script>

function show_insurance_detail(id) {
    $.ajax({
        url: admin_url + 'hrm/get_insurance_detail_display/' + id,
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                $('#insurance_detail_body').html(response.html);
                $('#insurance_detail_modal').modal('show');
            } else {
                alert(response.message || "No insurance data found");
            }
        },
        error: function(xhr, status, error) {
            console.error('AJAX Error:', error);
            alert("Error fetching insurance details: " + error);
        }
    });
}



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


    var tree_dep = $('#hrm_derpartment_tree').comboTree({
              source : <?php echo ''.$dep_tree; ?>
            });
            
    var ContractsServerParams = {
        "staff_position" : "[name='staff_position']",
        "hrm_deparment": "input[name='hrm_deparment']",
        "hrm_staff"    : "select[name='staff[]']",
        "hrm_from_month"    : "select[name='from_month[]']",
     };

    table_insurance = $('table.table-table_insurance');
    initDataTable(table_insurance,admin_url + 'hrm/table_insurance', undefined, undefined, ContractsServerParams);

    //staff position
    $.each(ContractsServerParams, function() {
        $('#staff_position').on('change', function() {
            table_insurance.DataTable().ajax.reload(
                function(json) {
                    console.log(json);
                }
            )
                .columns.adjust()
                .responsive.recalc();
        });
    });

    $('#hrm_derpartment_tree').on('change', function() {
                $('#hrm_deparment').val(tree_dep.getSelectedItemsId());
                table_insurance.DataTable().ajax.reload()
                    .columns.adjust()
                    .responsive.recalc();
      });
    $('#staff').on('change', function() {
                table_insurance.DataTable().ajax.reload().columns.adjust().responsive.recalc();
      });
    $('#from_month').on('change', function() {
                table_insurance.DataTable().ajax.reload().columns.adjust().responsive.recalc();
      });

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
