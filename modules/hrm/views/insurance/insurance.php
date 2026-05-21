<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>

<?php echo link_tag('modules/hrm/assets/css/insurance.css'); ?>

<div id="wrapper">
    <div class="content">
        <div class="row">
            <?php echo form_open_multipart($this->uri->uri_string(),array('class'=>'insurance-form','autocomplete'=>'off')); ?>
            <?php if(isset($insurances)){ ?>
                <input type="hidden" name="insurance_id" value="<?= htmlspecialchars($insurances[0]['insurance_id']); ?>">
                <?php } else { ?>
                <input type="hidden" name="insurance_id" value="">
                <?php } ?>
                    <div class="col-md-12">
                        <div class="panel_s tw-p-6 tw-border-b tw-border-gray-200">
                            <div class="custom-shadow">
                                <div class="panel-body tw-px-6 tw-mx-auto tw-max-w-5xl">
                                    <div class="tw-flex tw-items-center tw-justify-between">
                                        <h4 class="no-margin tw-text-2xl tw-font-semibold"><?= _l('insurance_information') ?>
                                        </h4>     
                                    </div>
                                    <p class="tw-text-sm"><?= _l('insurance_panel_desc') ?></p>
                                </div>
                                <div class="panel-body">
                                    <div class="row">
                                        <div class="col-md-12">  
                                            <div class="form" id="new_insurance">
                                                <div class="row">
                                                    <!-- staff dropdown -->
                                                    <div class="col-md-12">
                                                        <label for="staff_id" class="control-label"><?= _l('staff'); ?></label>
                                                        <select
                                                            data-live-search="true" 
                                                            data-actions-box="true"  
                                                            onchange="OnSelectStaff(this)" 
                                                            name="staff_id" 
                                                            class="selectpicker" 
                                                            id="staff_id" 
                                                            data-width="100%" 
                                                            data-none-selected-text="<?= _l('dropdown_non_selected_tex'); ?>"> 
                                                            <option value=""></option>                  
                                                            <?php foreach($staff as $s){ ?>
                                                            <option value="<?= htmlspecialchars($s['staffid']); ?>"  <?php if(isset($insurances) && $insurances[0]['staff_id'] == $s['staffid'] ){echo 'selected';} ?>> <?php echo htmlspecialchars($s['firstname']).''.htmlspecialchars($s['lastname']); ?></option>                  
                                                            <?php }?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <br>
                                                    <!-- bpjs kesehatan input -->
                                                    <div class="col-md-6">
                                                        <?php $bpjs_kesehatan = isset($insurances) ? $insurances[0]['bpjs_kesehatan'] : '' ?>  
                                                        <?php 
                                                        echo render_input('bpjs_kesehatan','bpjs_kesehatan', $bpjs_kesehatan, $type = 'number'); ?>
                                                    </div>

                                                    <!-- bpjs ketenagakerjaan input -->
                                                    <div class="col-md-6">
                                                        <?php $bpjs_ketenagakerjaan = isset($insurances) ? $insurances[0]['bpjs_ketenagakerjaan'] : '' ?>  
                                                        <?php 
                                                        echo render_input('bpjs_ketenagakerjaan','bpjs_ketenagakerjaan', $bpjs_ketenagakerjaan, $type = 'number'); ?>
                                                    </div>
                                                </div>
                                                <div class="row">

                                                    <!-- private insurance (asuransi privat) input -->
                                                    <div class="col-md-6">
                                                        <?php $private_insurance = isset($insurances) ? $insurances[0]['private_insurance'] : '' ?>
                                                        <?php 
                                                        echo render_input('private_insurance','private_insurance', $private_insurance, $type = 'number'); ?>
                                                    </div>

                                                    <!-- jaminan pensiun input -->
                                                    <div class="col-md-6">
                                                        <?php $jaminan_pensiun = isset($insurances) ? $insurances[0]['jaminan_pensiun'] : '' ?>
                                                        <?php 
                                                        echo render_input('jaminan_pensiun','jaminan_pensiun', $jaminan_pensiun, $type = 'number'); ?> 
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                        <br>
                                        <!-- submmit button -->
                                        <div class="tw-flex tw-justify-end">
                                            <button type="submit" class="btn btn-info"><?php echo _l('submit'); ?></button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?= form_close(); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php init_tail(); ?>
<script type='text/javascript' src="<?= base_url(); ?>modules/hrm/assets/js/insurance.js" defer></script>
</body>
</html>
