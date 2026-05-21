<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?= link_tag('modules/hrm/assets/css/setting.css'); ?>
<div>
	<div class="_buttons">
        <a href="#" onclick="new_workplace(); return false;" class="btn btn-info pull-left display-block">
        <?= _l('new_workplace'); ?>
        </a>
	</div>
	<div class="clearfix"></div>
	<br>

	<!-- workplace table -->
	<table class="table dt-table">
		<thead>
			<th><?= _l('workplace'); ?></th>
			<th><?= _l('workplace_address'); ?></th>
			<th><?= _l('workplace_embed_src'); ?></th>
			<th><?= _l('latitude_lable'); ?></th>
			<th><?= _l('longitude_lable'); ?></th>
			<th><?= _l('options'); ?></th>
		</thead>
		<tbody>
			<?php foreach($workplace as $w){ ?>
				<tr>
					<td><?= html_entity_decode($w['name']); ?></td>
					<td><?= html_entity_decode($w['workplace_address']); ?></td>
					<td>
						<?php if (($w['workplace_embed_src'] != '') || ($w['workplace_embed_src'] != null)){ ?>
							<a href="<?= html_entity_decode($w['workplace_embed_src']); ?>" target="_blank" title="<?= html_entity_decode($w['workplace_embed_src']); ?>">
								Link
							</a>
						<?php } else { ?>
							-
						<?php } ?>
					</td>
					<td><?= html_entity_decode($w['latitude']); ?></td>
					<td><?= html_entity_decode($w['longitude']); ?></td>
					<td class="btn-option">
						<a 
							href="#"
							onclick="edit_workplace(this,<?= html_entity_decode($w['id']); ?>); return false" 
							data-name="<?= html_entity_decode($w['name']); ?>" 
							data-workplace_address="<?= html_entity_decode($w['workplace_address']); ?>" 
							data-workplace_embed_src="<?= html_entity_decode($w['workplace_embed_src']); ?>" 
							data-latitude="<?= html_entity_decode($w['latitude']); ?>" 
							data-longitude="<?= html_entity_decode($w['longitude']); ?>" 
							class="btn btn-default btn-icon">
							<i class="fa-solid fa-pen-to-square"></i>
						</a>
						<!-- delete workplace removed as requested -->
						<!-- <a href="<?= admin_url('hrm/delete_workplace/'.$w['id']); ?>" class="btn btn-danger btn-icon _delete"><i class="fa fa-remove"></i></a> -->
					</td>
				</tr>
			<?php } ?>
		</tbody>
	</table>
	
	<!-- add new workplace modal -->
	<div class="modal" id="workplace" tabindex="-1" role="dialog">
		<div class="modal-dialog">
			<?= form_open(admin_url('hrm/workplace'), array('id' => 'add_workplace' )); ?>
			<div class="modal-content">
				<div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
					<h4 class="modal-title">
						<span class="edit-title"><?= _l('edit_workplace'); ?></span>
						<span class="add-title"><?= _l('new_workplace'); ?></span>
					</h4>
				</div>
				<div class="modal-body">
					<div class="row">
						<div class="col-md-12">
							<div id="additional_workplace"></div>   
							<div class="form">     
								<?= render_input('name','workplace'); ?>
							</div>
						</div>
						<div class="col-md-12">
							<?= render_textarea('workplace_address', 'workplace_address') ?>
						</div>
						<div class="col-md-12">
							<?= render_textarea('workplace_embed_src', 'workplace_embed_src') ?>
						</div>
						<div class="col-md-6">
							<?= render_input('latitude', 'latitude_lable', '', 'text') ?>
						</div>
						<div class="col-md-6">
							<?= render_input('longitude', 'longitude_lable', '', 'text') ?>
						</div>

					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-default" data-dismiss="modal"><?= _l('hr_close'); ?></button>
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