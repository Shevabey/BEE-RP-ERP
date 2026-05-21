<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?= link_tag('modules/hrm/assets/css/setting.css'); ?>
<div>
<div class="_buttons">
    <a href="#" onclick="new_occupation(); return false;" class="btn btn-info pull-left display-block">
        <?= _l('new_occupation'); ?>
    </a>
</div>
<div class="clearfix"></div>
<hr class="hr-panel-heading" />
<div class="clearfix"></div>

<!-- contract type table -->
<table class="table dt-table">
 <thead>
    <th><?= _l('position_id'); ?></th>
    <th><?= _l('Occupation'); ?></th>
    <th><?= _l('options'); ?></th>
 </thead>
 <tbody>
    <?php foreach($occupation as $oc){ ?>
    <tr>
       <td><?= htmlspecialchars($oc['position_id']); ?></td>
       <td><?= htmlspecialchars($oc['position_name']); ?></td>
       <td class="btn-option">
       <a 
            href="#" 
            onclick="edit_occupation(this,<?= htmlspecialchars($oc['position_id']); ?>); return false"
            data-name="<?= htmlspecialchars($oc['position_name']);  ?>"  
           class="btn btn-default btn-icon">
            <i class="fa-solid fa-pen-to-square"></i>
        </a>
          <!-- delete contract type is removerd as requested -->
          <!-- <a href="<?= admin_url('hrm/delete_occupation/'.$oc['position_id']); ?>" class="btn btn-danger btn-icon _delete"><i class="fa fa-remove"></i></a> -->
       </td>
    </tr>
    <?php } ?>
 </tbody>
</table>

<!-- add contract type modal -->
<div class="modal fade" id="occupation" tabindex="-1" role="dialog">
    <div class="modal-dialog">
        <?= form_open(admin_url('hrm/occupation')); ?>
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">
                    <span class="edit-title"><?= _l('edit_occupation'); ?></span>
                    <span class="add-title"><?= _l('new_occupation'); ?></span>
                </h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                     <div id="additional_occupation"></div>   
                        <div class="form">     
                            <?= render_input('position_name', _l('position_name')); ?>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal"><?= _l('close'); ?></button>
                    <button type="submit" class="btn btn-info"><?= _l('submit'); ?></button>
                </div>
            </div>
            <?= form_close(); ?>
        </div>
    </div>
</div>

<script>
    // custom search style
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
