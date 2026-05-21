<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>

<?php echo link_tag('assets\css\profile.css'); ?>
<style>
    .dz-image img {
        vertical-align: middle;
        border-radius: 10px;
        margin: 15px;
    }
    .dz-details, .dz-details:hover {
        background: #ffffff;
        opacity: 1;
        color: #b1b1b1;
        height: fit-content;
        font-size: 12px;
        width: fit-content;
        display: contents;
    }

    .dz-success-mark,
    .dz-error-mark {
        display: none; /* remove unnecessary dropzone icons */
    }

    
    .modal-dialog {
        max-width: 50%; /* Adjust modal width */
        width: auto;
        max-height: 70%;
    }

    .modal-content {
        max-height: 90vh;
        overflow: auto; 
    }

    .project_file_area {
        max-width: 100%;
        height: auto;
        display: block;
        margin: 0 auto;
    }
    .dashed-divider {
        border-width: 1px;
        border-style: dashed;
        border-color: #B2B2B2;
    }
    .password-toggle{
        position: absolute; 
        right: 5px; 
        top: 6.5px; 
        background: none; 
        border: none; 
        cursor: pointer;
    }
 
    #icon-red {
        color: #ff0000;
    }

</style>

<div id="wrapper">
    <div class="content">
        <div class="row">
            <!-- PERSONAL DATA -->
            <div class="col-md-9">
                <h4 class="tw-mt-0 tw-font-semibold tw-text-lg tw-text-neutral-700">
                    <?php echo e($title); ?>
                    <?php echo form_hidden('staffId', get_staff_user_id()); ?>
                </h4>
                <?php echo form_open_multipart($this->uri->uri_string(), ['id' => 'staff_profile_table', 'autocomplete' => 'off',]); ?>
                <div class="panel_s">
                    <div id="ic_file_data"></div>
                    <!-- PERSONAL INFORMATION -->
                    <div class="hrm-form-section-container">
                        <div class="section-toggle-button">
                            <h4><strong> <?php echo _l('hrm-form-section-1-title'); ?></strong></h4>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" class="toggle-icon">
                                <path d="M9 18l6-6-6-6" />
                            </svg>
                        </div>
                        <div class="section-toggle-content">
                            <div class="tw-p-4 tw-border-r-4 tw-mb-7 tw-w-full">
                                <div class="tw-flex tw-flex-col tw-py-4">
                                <h4 class="no-margin tw-text-xl tw-font-semibold tw-mb-4"><?= _l('informasi_pribadi_head')?></h4>
                                <p class="tw-text-md"><?= _l('informasi_pribadi_desc')?></p>
                                </div>
                                
                                <div class="tw-p-4 tw-border-r-4 tw-mb-7 tw-w-full">
                                    <?php if ($current_user->profile_image == null) { ?>
                                    <div class="form-group">
                                        <label for="profile_image" class="profile-image"><?php echo _l('hrm_staff_edit_profile_image'); ?></label>
                                        <?php echo render_profile_image_input(); ?>
                                    </div>
                                    <?php } ?>

                                    <!-- PROFILE IMAGE -->
                                    <?php if ($current_user->profile_image != null) { ?>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-md-9">
                                                <?php echo staff_profile_image($current_user->staffid, array('img', 'img-responsive', 'staff-profile-image-thumb'), 'thumb', ); ?>
                                                </div>
                                                <div class="col-md-3 text-right">
                                                <a href="<?php echo admin_url('staff/remove_staff_profile_image'); ?>"><i class="fa fa-remove"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    <?php } ?>
                                    <!-- ROW -->
                                    <div class="row">
                                        <!-- EMAIL -->
                                        <div class="col-md-6">
                                            <?php $value = (isset($member) ? $member->email : ''); ?>
                                            <div class="form-group" app-field-wrapper="email">
                                                <label for="email" class="control-label">Email Pribadi</label>
                                                <input disabled type="email" id="email" name="email" class="form-control" autocomplete="off" placeholder="<?php echo _l('ph_email_pribadi') ?>" value="<?php echo htmlspecialchars($value); ?>" 
                                                <?php if (!is_admin() && !hrm_permissions('hrm', '', 'edit')) { 'disabled';}  ?>>
                                            </div>
                                        </div>
                                        <!-- NAME -->
                                        <?php $value = (isset($member) ? $member->firstname : ''); ?>
                                        <?php $attrs = (isset($member) ? array() : array('autofocus' => true)); ?>
                                        <div class="col-md-6">
                                            <?php echo render_input('firstname', 'hrm_full_name', $value, 'text', ['placeholder' => _l('ph_nama_lengkap')]); ?>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <!-- PHONENUMBER -->
                                        <div class="col-md-6">
                                            <?php $value = (isset($member) ? $member->phonenumber : ''); ?>
                                            <?php echo render_input('phonenumber', 'staff_add_edit_current_mobile_phone_number', $value, 'number', ['id' => 'current_mobile_phone_number', 'placeholder' => _l('ph_telepon_selular')],); ?>
                                        </div>
                                        <!-- SEX -->
                                        <div class="col-md-6">
                                            <?php
                                            echo render_select(
                                                'sex',
                                                [
                                                ['id' => 'male', 'name' => _l('hrm_male')],
                                                ['id' => 'female', 'name' => _l('hrm_female')]
                                            ],
                                            ['id', 'name'],
                                            'hrm_sex',
                                            isset($member) ? $member->sex : '',
                                            ['data-width' => '100%', 'data-none-selected-text' => _l('ph_jenis_kelamin')],
                                            ['class' => 'col-md-6'],
                                            '',
                                            '',
                                            true
                                        );
                                        ?>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <!-- BIRTH PLACE -->
                                        <div class="col-md-6">
                                            <?php
                                            $birthplace = (isset($member) ? $member->birthplace : '');
                                            echo render_input('birthplace', 'hrm_birthplace', $birthplace, 'text', ['placeholder' => _l('ph_tempat_lahir')]); ?>
                                        </div>
                                        <!-- BIRTH DAY -->
                                        <div class="col-md-6">
                                            <?php
                                            $birthday = (isset($member) ? $member->birthday : '');
                                            echo render_date_input('birthday', 'hrm_birthday', _d($birthday), ['placeholder' => _l('ph_tanggal')]); ?>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <!-- HR_CODE -->
                                        <div class="col-md-6">
                                            <?php
                                            $hr_codes = (isset($member) ? $member->staff_identifi : '');
                                            echo render_input('staff_identifi', 'hrm_hr_code', $hr_codes,'text',['maxlength' => '8' ,'disabled' => true, 'placeholder' => _l('ph_pn')])
                                            ?>
                                        </div>
                                        <!-- NO KK -->
                                        <div class="col-md-6">
                                            <?php
                                            $no_kk = (isset($member) ? $member->no_kk : '');
                                            echo render_input('no_kk', 'no_kk', $no_kk, 'number',['placeholder' => _l('ph_no_kk')] ); ?>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <!-- NPWP -->
                                        <div class="col-md-6">
                                            <?php
                                            $Personal_tax_code = (isset($member) ? $member->Personal_tax_code : '');
                                            if ($Personal_tax_code) {
                                                $ptc_attrs['disabled'] = true;
                                            }
                                            $ptc_attrs['placeholder'] = _l('ph_npwp');
                                            echo render_input('Personal_tax_code', 'Personal_tax_code', $Personal_tax_code, 'number', $ptc_attrs ); ?>
                                        </div>
                                        <!-- NO REKENING -->
                                        <div class="col-md-6">
                                            <?php
                                            $account_number = (isset($member) ? $member->account_number : '');
                                            if ($account_number) {
                                                $acn_attrs['disabled'] = true;
                                            }
                                            $acn_attrs['placeholder'] = _l('ph_no_rekening');
                                            echo render_input('account_number', 'hrm_account_number', $account_number, 'number', $acn_attrs); ?>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <!-- RELIGION -->
                                        <div class="col-md-6">
                                            <?php
                                            $religion = (isset($member) ? $member->religion : '');
                                            echo render_select(
                                                'religion',
                                                [
                                                    ['id' => 'islam', 'name' => _l('hrm_islam')],
                                                    ['id' => 'kristen_protestan', 'name' => _l('hrm_kristen_protestan')],
                                                    ['id' => 'kristen_katolik', 'name' => _l('hrm_kristen_katolik')],
                                                    ['id' => 'hindu', 'name' => _l('hrm_hindu')],
                                                    ['id' => 'buddha', 'name' => _l('hrm_buddha')],
                                                ['id' => 'konghucu', 'name' => _l('hrm_konghucu')]
                                                ],
                                                ['id', 'name'],
                                                'hrm_religion',
                                                $religion,
                                                ['data-width' => '100%', 'data-none-selected-text' => _l('ph_agama')],
                                                ['class' => 'col-md-6'],
                                                '',
                                                '',
                                                true
                                            ); 
                                            ?>
                                        </div>
                                        <!-- MARITAL STATUS -->
                                        <div class="col-md-6">
                                            <?php
                                            echo render_select(
                                                'marital_status',
                                                [
                                                ['id' => 'single', 'name' => _l('hrm_single')],
                                                ['id' => 'married', 'name' => _l('hrm_married')],
                                                ['id' => 'duda_cerai_mati', 'name' => _l('hrm_duda_cerai_mati')],
                                                ['id' => 'duda_cerai_hidup', 'name' => _l('hrm_duda_cerai_hidup')],
                                                ['id' => 'janda_cerai_mati', 'name' => _l('hrm_janda_cerai_mati')],
                                                ['id' => 'janda_cerai_hidup', 'name' => _l('hrm_janda_cerai_hidup')]
                                                ],
                                                ['id', 'name'],
                                                'hrm_marital_status',
                                                isset($member) ? $member->marital_status : '',
                                                ['data-width' => '100%', 'data-none-selected-text' => _l('ph_status_pernikahan')],
                                                ['class' => 'col-md-4'],
                                                '',
                                                '',
                                                true
                                            );
                                            ?>
                                        </div>
                                    </div>
                                </div>
                                
                                
                                <div class="tw-flex tw-flex-col tw-py-4">
                                <h4 class="no-margin tw-text-xl tw-font-semibold tw-mb-4"><?= _l('informasi_pribadi_id_address_head')?></h4>
                                <p class="tw-text-md"><?= _l('informasi_pribadi_id_address_desc')?></p>
                                </div>
                                <div class="tw-p-4 tw-border-r-4 tw-mb-7 tw-w-full">
                                <!-- HOME ADDRESS -->
                                <?php
                                    $home_province = isset($member) ? $member->home_province : '';
                                    $home_regency =  isset($member) ? $member->home_regency : '';
                                    $home_distric = isset($member) ? $member->home_distric : '';
                                    $home_village = isset($member) ? $member->home_village : '';
                                    
                                ?>
                                <div class="row">
                                    <div class="col-md-6">
                                        <?php
                                            echo render_select('home_province', $provincies ,['id', 'province_name'],'hrm_home_province', $home_province, ['data-width' => '100%', 'data-none-selected-text' => _l('ph_provinsi')]);
                                            ?>
                                    </div>
                                    <div class="col-md-6">
                                        <div id="existing_home_regency_data" existing-home-regency="<?php echo $home_regency; ?>" style="display:none;"></div>
                                        <?php
                                            echo render_select('home_regency',[],['id', 'name'],'hrm_home_regency', $home_regency , ['data-width' => '100%', 'data-none-selected-text' => _l('ph_kabupaten_kota')]);
                                            ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div id="existing_home_district_data" existing-home-district="<?php echo $home_distric; ?>" style="display:none;"></div>
                                        <?php
                                            echo render_select('home_distric',[],['id', 'name'],'hrm_home_distric', $home_distric, ['data-width' => '100%', 'data-none-selected-text' => _l('ph_kecamatan')]);
                                        ?>
                                    </div>
                                    <div class="col-md-6">
                                    <div id="existing_home_village_data" existing-home-village="<?php echo $home_village; ?>" style="display:none;"></div>
                                        <?php
                                            echo render_select('home_village',[],['id', 'name'],'hrm_home_village', $home_village, ['data-width' => '100%', 'data-none-selected-text' => _l('ph_kelurahan')]);
                                        ?>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <?php
                                            // echo render_select('home_postal_code',[],['id', 'name'],'hrm_home_postal_code', isset($member) ? $member->home_postal_code : '', ['data-width' => '100%']);
                                            echo render_input('home_postal_code','hrm_home_postal_code', isset($member) ? $member->home_postal_code : '', 'number', ['data-width' => '100%','maxlength' => '5', 'placeholder' => _l('ph_kode_pos')]);
                                        ?>
                                    </div>
                                    <div class="col-md-6">
                                        <?php
                                        $home_town = (isset($member) ? $member->home_town : '');
                                        echo render_input('home_town', 'home_address', $home_town, 'text', ['id' => 'home_address', 'placeholder' => _l('ph_alamat_rumah')]); ?>
                                    </div>
                                </div>

                                <!-- Ktp Attachment -->
                                <div class="row">
                                    <?php 
                                    $ktpAttachment = (isset($member) ? $member->ktp_attachment : '');
                                    ?>
                                    <div id="ic_pv_file" class="<?php echo $ktpAttachment ? 'col-md-12' : 'hide'; ?>">
                                        <?php
                                        if ($ktpAttachment) {
                                            foreach($ktpAttachment as $item){
                                                echo render_attachment_item($item, STAFF_KTP_ATTACHMENTS_PATH);
                                            }
                                        }
                                        ?>
                                    </div>
                                    
                                    <div id="dropzoneDragAreaKtp" class="dropzoneDragArea dz-default dz-message <?php echo $ktpAttachment ? 'hide' : ''; ?>">
                                        <span style="pointer-events: none;"><?php echo _l('ph_lampiran_ktp'); ?></span>
                                    </div>
                                </div>

                                <!-- CHECKBOX IS HOME TOWN AND CURRENT ADDRESS ARE SAME ? -->
                                <div class="row">
                                    <?php { ?>
                                        <div class="tw-py-4">
                                            <div class="tw-flex tw-justify-between">                                       
                                            <div class="tw-flex tw-flex-col">
                                                <h4 class="no-margin tw-text-xl tw-font-semibold tw-mb-4"><?= _l('informasi_pribadi_domicile_address_head')?></h4>
                                                <p class="tw-text-md "><?= _l('informasi_pribadi_domicile_address_desc')?></p>
                                            </div>
                                            <div class="checkbox checkbox-primary tw-flex tw-gap-4 tw-items-center tw-justify-end  ">
                                                <div class="tw-flex">
                                                    <label class="toggle-container">
                                                        <input class="toggle-input" type="checkbox" value="1" name="current_address_is_home_address" id="current_address_is_home_address" 
                                                        <?php if (isset($member) && $member->current_address_is_home_address == 1) {echo ' checked';} ?>>
                                                        <div class="toggle-switch"></div>
                                                    </label>
                                                </div>
                                                <div class="tw-flex tw-flex-col">
                                                    <label for="current_address_is_home_address" style="font-style: italic;">
                                                        <?php echo _l('set_current_address_is_home_address'); ?>
                                                    </label>
                                                </div>
                                            </div>
                                            </div>
                                        </div>
                                    <?php } ?>
                                </div>

                                <!-- CURRENT ADRESS -->
                                    <?php
                                        $current_province = isset($member) ? $member->current_province : '';
                                        $current_regency =  isset($member) ? $member->current_regency : '';
                                        $current_distric = isset($member) ? $member->current_distric : '';
                                        $current_village = isset($member) ? $member->current_village : '';
                                        
                                    ?>
                                <div class="row">
                                    <div class="col-md-6">
                                        <?php
                                            echo render_select('current_province',$provincies,['id', 'province_name'],'hrm_current_province', $current_province, ['data-width' => '100%', 'data-none-selected-text' => _l('ph_provinsi')]);
                                        ?>
                                    </div>
                                    <div class="col-md-6">
                                    <div id="existing_current_regency_data" existing-current-regency="<?php echo $current_regency; ?>" style="display:none;"></div>
                                        <?php
                                            echo render_select('current_regency',[],['id', 'name'],'hrm_current_regency',$current_regency, ['data-width' => '100%', 'data-none-selected-text' => _l('ph_kabupaten_kota')]);
                                        ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                    <div id="existing_current_district_data" existing-current-district="<?php echo $current_distric; ?>" style="display:none;"></div>
                                        <?php
                                            echo render_select('current_distric',[],['id', 'name'],'hrm_current_distric',$current_distric, ['data-width' => '100%', 'data-none-selected-text' => _l('ph_kecamatan')]);
                                        ?>
                                    </div>
                                    <div class="col-md-6">
                                    <div id="existing_current_village_data" existing-current-village="<?php echo $current_village; ?>" style="display:none;"></div>
                                        <?php
                                            echo render_select('current_village',[],['id', 'name'],'hrm_current_village', $current_village, ['data-width' => '100%', 'data-none-selected-text' => _l('ph_kelurahan')]);
                                        ?>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <?php
                                            // echo render_select('current_postal_code',[],['id', 'name'],'hrm_current_postal_code', isset($member) ? $member->current_postal_code : '', ['data-width' => '100%']);
                                            echo render_input('current_postal_code','hrm_current_postal_code', isset($member) ? $member->current_postal_code : '', 'number', ['data-width' => '100%','maxlength' => '5', 'placeholder' => _l('ph_kode_pos')]);
                                        ?>
                                    </div>
                                    <div class="col-md-6">
                                        <?php
                                        $current_address = (isset($member) ? $member->current_address : '');
                                        echo render_input('current_address', 'hrm_current_address', $current_address, 'text', ['id' => 'current_address', 'placeholder' => _l('ph_alamat_tinggal')]); ?>
                                    </div>
                                    <div class="col-md-6">
                                        <?php
                                        echo render_select(
                                            'current_home_status',
                                            [
                                            ['id' => 'own', 'name' => _l('own')],
                                            ['id' => 'parents', 'name' => _l('parents')],
                                            ['id' => 'contract_board', 'name' => _l('contract_board')]
                                            ],
                                            ['id', 'name'],
                                            'current_home_status',
                                            isset($member) ? $member->current_home_status : '',
                                            ['data-width' => '100%', 'data-none-selected-text' => _l('ph_status_rumah')],
                                            ['class' => 'col-md-4'],
                                            ['id' => 'current_home_status'],
                                        );
                                        ?>
                                    </div>
                                    <div class="col-md-6">
                                        <?php $value = (isset($member) ? $member->telephone : ''); ?>
                                        <?php echo render_input('telephone', 'staff_add_edit_current_telephone_number', $value, 'number', ['id' => 'current_telephone_number', 'placeholder' => _l('ph_telepon_rumah')]); ?>
                                    </div>
                                </div>

                                <!--Domicile  Attachment -->
                                <!-- <div class="row">
                                    <?php 
                                    $DomAttachments = (isset($member) ? $member->domicile_attachment : '');
                                    ?>
                                    <div id="domicile_pv_file" class="<?php echo $DomAttachments ? 'col-md-12' : 'hide'; ?>">
                                        <?php
                                        if ($DomAttachments) {
                                            foreach($DomAttachments as $item){
                                                echo render_attachment_item($item, STAFF_DOMICILE_ATTACHMENTS_PATH);
                                            }
                                        }
                                        ?>
                                    </div>
                                    
                                    <div id="dropzoneDragAreaDomicile" class="dropzoneDragArea dz-default dz-message <?php echo $DomAttachments ? 'hide' : ''; ?>">
                                        <span style="pointer-events: none;"><?php echo 'Lampiran Alamat Domisili'; ?></span>
                                    </div>
                                </div> -->
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- FAMILY RELATIONS -->
                    <div class="family-section">
                        <div class="section-toggle-button">
                            <h4><strong> <?php echo _l('hrm-form-section-2-title'); ?></strong></h4>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" class="toggle-icon">
                                <path d="M9 18l6-6-6-6" />
                            </svg>
                        </div>
                        <div class="section-toggle-content">
                            <div class="tw-p-4 tw-border-r-4 tw-mb-7 tw-w-full">
                                <div class="tw-flex tw-flex-col tw-py-4">
                                    <h4 class="no-margin tw-text-xl tw-font-semibold tw-mb-4"><?= _l('silsilah_head')?></h4>
                                    <p class="tw-text-md"><?= _l('silsilah_desc')?></p>
                                 </div>
                                <div id="family-relations-container">
                                <?php
                                if (isset($families_data) && count($families_data) != 0) {
                                    foreach ($families_data as $famIndex => $family) {
                                        render_family_row($famIndex, $family);
                                    }
                                } else {
                                    render_family_row(0);
                                }
                                ?>
                                </div>
                                <button type="button" style="width: 100%;" class="btn btn-info" id="append_family_row_input"><?php echo _l('hrm-form-section-2-label-button'); ?></button>
                            </div>
                        </div>
                    </div>
                    <div id="family-row-template" style="display: none;">
                        <?php render_family_row('__INDEX__'); ?>
                    </div>

                    <!-- EDUCATIONAL BACKGROUND -->
                    <div class="formal-education-section">
                        <div class="section-toggle-button">
                            <h4><strong> <?php echo _l('hrm-form-section-3-title'); ?></strong></h4>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" class="toggle-icon">
                                <path d="M9 18l6-6-6-6" />
                            </svg>
                        </div>
                        <div class="section-toggle-content">
                            <div class="tw-p-4 tw-border-r-4 tw-mb-3 tw-w-full">
                                <div class="tw-flex tw-flex-col tw-py-4">
                                    <h4 class="no-margin tw-text-xl tw-font-semibold tw-mb-4"><?= _l('pendidikan_formal_head')?></h4>
                                    <p class="tw-text-md"><?= _l('pendidikan_formal_desc')?></p>
                                </div>
                                <div id="formal-education-container">
                                <?php
                                if (isset($formal_educations_data) && !empty($formal_educations_data)) {
                                    foreach ($formal_educations_data as $index => $formal_education) {
                                        render_formal_education_row($index, $formal_education);
                                    }
                                } else {
                                    render_formal_education_row(0);
                                }
                                ?>
                                </div>
                                <button type="button" style="width: 100%;" class="btn btn-info" id="append_formal_education_row"><?php echo _l('hrm-form-section-3-1-label-button'); ?></button>
                            </div>
                            <div id="formal-education-template" style="display:none">
                                <?php render_formal_education_row('__INDEX__'); ?>
                            </div>
                            
                            <div class="non-formal-education-section">
                                <div class="tw-flex tw-flex-col tw-py-4">
                                    <h4 class="no-margin tw-text-xl tw-font-semibold tw-mb-4"><?= _l('pendidikan_nonformal_head')?></h4>
                                    <p class="tw-text-md"><?= _l('pendidikan_nonformal_desc')?></p>
                                </div>
                                <div id="non-formal-education-container">
                                <?php
                                if (isset($non_formal_educations_data) && !empty($non_formal_educations_data)) {
                                    foreach ($non_formal_educations_data as $index => $non_formal_education) {
                                        render_non_formal_education_row($index, $non_formal_education);
                                    }
                                } else {
                                    render_non_formal_education_row(0);
                                }
                                ?>
                                </div>
                                <button type="button" style="width: 100%;" class="btn btn-info" id="append_non_formal_education_row"><?php echo _l('hrm-form-section-3-2-label-button'); ?></button>
                            </div>
                            <div id="non-formal-education-template" style="display:none">
                                <?php render_non_formal_education_row('__INDEX__'); ?>
                            </div>
                            
                            <div class="language-competence-section">
                                <div class="tw-flex tw-flex-col tw-py-4">
                                    <h4 class="no-margin tw-text-xl tw-font-semibold tw-mb-4"><?= _l('kemampuan_berbahasa_head')?></h4>
                                    <p class="tw-text-md"><?= _l('kemampuan_berbahasa_desc')?></p>
                                </div>
                                <div id="language-competence-container">
                                <?php
                                if (isset($language_data) && !empty($language_data)) {
                                    foreach ($language_data as $index => $language_competence) {
                                        render_language_competence_row($index, $language_competence);
                                    }
                                } else {
                                    render_language_competence_row(0);
                                }
                                ?>
                                </div>
                                <button type="button" style="width: 100%;" class="btn btn-info" id="append_language_competency_row"><?php echo _l('hrm-form-section-3-3-label-button'); ?></button>
                            </div>
                            <div id="language-competence-template" style="display:none">
                                <?php render_language_competence_row('__INDEX__'); ?>
                            </div>
                            
                            <div class="skill-section">
                                <div class="tw-flex tw-flex-col tw-py-4">
                                    <h4 class="no-margin tw-text-xl tw-font-semibold tw-mb-4"><?= _l('keterampilan_head')?></h4>
                                    <p class="tw-text-md"><?= _l('keterampilan_desc')?></p>
                                </div>
                                <div id="skill-container">
                                <?php
                                if (isset($skills) && !empty($skills)) {
                                    foreach ($skills as $index => $skill) {
                                        render_skill_row($index, $skill);
                                    }
                                } else {
                                    render_skill_row(0);
                                }
                                ?>
                                </div>
                                <button type="button" style="width: 100%;" class="btn btn-info" id="append_skill_row"><?php echo _l('hrm-form-section-3-4-label-button'); ?></button>
                            </div>
                            <div id="skill-template" style="display:none">
                                <?php render_skill_row('__INDEX__'); ?>
                            </div>
                        </div>
                    </div>

                    <!-- WORKING EXPERIENCE -->
                    <div class="working-experience-section">
                        <div class="section-toggle-button">
                            <h4><strong> <?php echo _l('hrm-form-section-4-title'); ?></strong></h4>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" class="toggle-icon">
                                <path d="M9 18l6-6-6-6" />
                            </svg>
                        </div>
                        <div class="section-toggle-content">
                            <div class="tw-p-4 tw-border-r-4 tw-mb-7 tw-w-full">
                                <div class="tw-flex tw-flex-col tw-py-4">
                                <h4 class="no-margin tw-text-xl tw-font-semibold tw-mb-4"><?= _l('riwayat_pekerjaan_head')?></h4>
                                <p class="tw-text-md"><?= _l('riwayat_pekerjaan_desc')?></p>
                                </div>
                                <div id="working-experience-container">
                                <?php
                                if (isset($working_experiences_data) && !empty($working_experiences_data)) {
                                    foreach ($working_experiences_data as $index => $experience) {
                                        render_work_experience_row($index, $experience);
                                    }
                                } else {
                                    render_work_experience_row(0);
                                }
                                ?>
                                </div>
                                <button type="button" class="btn btn-info btn-block" id="append_work_experience_row">
                                <?php echo _l('hrm-form-section-4-label-button'); ?>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div id="work-experience-template" class="hidden">
                        <?php render_work_experience_row('__INDEX__'); ?>
                    </div>

                    <!-- REFERENCE -->
                    <div class="references-section">
                        <div class="section-toggle-button">
                            <h4><strong> <?php echo _l('hrm-form-section-5-title'); ?></strong></h4>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" class="toggle-icon">
                                <path d="M9 18l6-6-6-6" />
                            </svg>
                        </div>
                        <div class="section-toggle-content">
                            <!-- Professional References -->
                            <div class="professional-references-section">
                                <div class="tw-flex tw-flex-col tw-py-4">
                                <h4 class="no-margin tw-text-xl tw-font-semibold tw-mb-4"><?= _l('kerabat_kolega_head')?></h4>
                                <p class="tw-text-md"><?= _l('kerabat_kolega_desc')?></p>
                                </div>
                                <div id="professional-references-container">
                                <?php
                                if (isset($referencies_data) && !empty($referencies_data)) {
                                    foreach ($referencies_data as $index => $reference) {
                                        render_professional_reference_row($index, $reference);
                                    }
                                } else {
                                    render_professional_reference_row(0);
                                }
                                ?>
                                </div>
                                <button type="button" class="btn btn-info btn-block" id="append_professional_reference_row">
                                <?php echo _l('hrm-form-section-5-1-label-button'); ?>
                                </button>
                                <div id="professional-reference-template" class="hidden">
                                <?php render_professional_reference_row('__INDEX__'); ?>
                                </div>
                            </div>

                            <!-- Emergency Contacts -->
                            <div class="emergency-contacts-section">
                                <div class="tw-flex tw-flex-col tw-py-4">
                                <h4 class="no-margin tw-text-xl tw-font-semibold tw-mb-4"><?= _l('kontak_mendesak_darurat_head')?></h4>
                                <p class="tw-text-md"><?= _l('kontak_mendesak_darurat_desc')?></p>
                                </div>
                                <div id="emergency-contacts-container">
                                <?php
                                if (isset($emergency_contacts_data) && !empty($emergency_contacts_data)) {
                                    foreach ($emergency_contacts_data as $index => $contact) {
                                        render_emergency_contact_row($index, $contact);
                                    }
                                } else {
                                    render_emergency_contact_row(0);
                                }
                                ?>
                                </div>
                                <button type="button" class="btn btn-info btn-block" id="append_emergency_contact_row">
                                <?php echo _l('hrm-form-section-5-2-label-button'); ?>
                                </button>
                                <div id="emergency-contact-template" class="hidden">
                                <?php render_emergency_contact_row('__INDEX__'); ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- WORK PLACE -->
                    <div class="workplace-section tw-p-4 tw-border-r-4 tw-mb-7 tw-w-full">
                        <div class="section-toggle-button">
                            <h4><strong> VI. Lokasi Kerja</strong></h4>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" class="toggle-icon">
                                <path d="M9 18l6-6-6-6" />
                            </svg>
                        </div>
                        <div class="section-toggle-content">
                            <div class="workplace-section">
                                <div class="tw-flex tw-flex-col tw-py-4">
                                <h4 class="no-margin tw-text-xl tw-font-semibold tw-mb-4"><?= _l('lokasi_kerja_head') ?></h4>
                                <p class="tw-text-md"><?= _l('lokasi_kerja_desc') ?></p>
                                </div>
                                <div id="workplace-container">
                                <?php
                                    echo render_select('workplace', $workplaces ,['id', 'name', 'workplace_address' , 'data-latitude'=>'latitude', 'data-longitude'=>'longitude', 'data-embed-link'=>'workplace_embed_src' ],'', $member->workplace, ['data-width' => '40%', 'data-none-selected-text' => _l('ph_lokasi_kerja')]);
                                ?>
                                <div id="map-container">
                                    <iframe id="map" src="https://www.google.com/maps?q=0,0&hl=en&z=14&output=embed" width="100%" height="450" class="no-border" allowfullscreen="" loading="lazy"></iframe>
                                </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="panel-footer text-right">
                        <button type="submit" class="btn btn-primary"><?php echo _l('submit'); ?></button>
                    </div>
                </div>
                <?php echo form_close(); ?>
            </div>

            <div class="col-md-3">
                <!-- CHANGE PASSWORD -->
                <h4 class="tw-mt-0 tw-font-semibold tw-text-lg tw-text-neutral-700">
                    <?php echo _l('staff_edit_profile_change_your_password'); ?>
                </h4>
                <?php echo form_open('admin/staff/change_password_profile', ['id' => 'staff_password_change_form']); ?>
                <div class="panel_s">
                    <div class="panel-body">
                        <div class="form-group">
                            <label for="oldpassword" class="control-label">
                                <?php echo _l('staff_edit_profile_change_old_password'); ?>
                            </label>
                            <div class="password-input-wrapper" style="position: relative;">
                                <input type="password" class="form-control password-field" name="oldpassword" id="oldpassword">
                                <button type="button" class="password-toggle" onclick="togglePasswordVisibility(this)" aria-label="Toggle password visibility">
                                    <i class="fa fa-eye" aria-hidden="true"></i>
                                </button>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="newpassword" class="control-label">
                                <?php echo _l('staff_edit_profile_change_new_password'); ?>
                            </label>
                            <div class="password-input-wrapper" style="position: relative;">
                                <input type="password" class="form-control password-field" id="newpassword" name="newpassword">
                                <button type="button" class="password-toggle" onclick="togglePasswordVisibility(this)" aria-label="Toggle password visibility">
                                    <i class="fa fa-eye" aria-hidden="true"></i>
                                </button>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="newpasswordr" class="control-label">
                                <?php echo _l('staff_edit_profile_change_repeat_new_password'); ?>
                            </label>
                            <div class="password-input-wrapper" style="position: relative;">
                                <input type="password" class="form-control password-field" id="newpasswordr" name="newpasswordr">
                                <button type="button" class="password-toggle" onclick="togglePasswordVisibility(this)" aria-label="Toggle password visibility">
                                    <i class="fa fa-eye" aria-hidden="true"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="panel-footer">
                        <div class="tw-flex tw-justify-between">
                            <span>
                                <?php if ($member->last_password_change != null) { ?>
                                <?php echo _l('staff_add_edit_password_last_changed'); ?>:
                                <span class="text-has-action" data-toggle="tooltip"
                                    data-title="<?php echo e(_dt($member->last_password_change)); ?>">
                                    <?php echo e(time_ago($member->last_password_change)); ?>
                                </span>
                                <?php } ?>
                            </span>
                            <button type="submit" class="btn btn-primary"><?php echo _l('submit'); ?></button>
                        </div>
                    </div>
                </div>
                <?php echo form_close(); ?>

                <!-- 2 FA -->
                <!-- 2fa feature is temporarily hidden as per requirement. Remove 'display: none;' to show it again. -->
                <h4 style="display: none;"
                    class="tw-font-semibold tw-text-lg tw-text-neutral-700 mtop30">
                    <?php echo _l('staff_two_factor_authentication'); ?>
                </h4>
                <?php echo form_open('admin/staff/update_two_factor', ['id' => 'two_factor_auth_form']); ?>
                <div style="display:none;"
                     class="panel_s">
                    <div class="panel-body">
                        <div class="radio radio-primary">
                            <input type="radio" id="two_factor_auth_disabled" name="two_factor_auth" value="off"
                                class="custom-control-input"
                                <?php echo ($current_user->two_factor_auth_enabled == 0) ? 'checked' : '' ?>>
                            <label class="custom-control-label"
                                for="two_factor_auth_disabled"><?php echo _l('two_factor_authentication_disabed'); ?></label>
                        </div>
                        <?php if (is_email_template_active('two-factor-authentication')) { ?>
                        <div class="radio radio-primary">
                            <input type="radio" id="two_factor_auth_enabled" name="two_factor_auth" value="email"
                                class="custom-control-input"
                                <?php echo ($current_user->two_factor_auth_enabled == 1) ? 'checked' : '' ?>>
                            <label for="two_factor_auth_enabled">
                                <i class="fa-regular fa-circle-question" data-placement="right" data-toggle="tooltip"
                                    data-title="<?php echo _l('two_factor_authentication_info'); ?>"></i>
                                <?php echo _l('enable_two_factor_authentication'); ?>
                            </label>
                        </div>
                        <?php } ?>
                        <div class="radio radio-primary">
                            <input type="radio" id="google_two_factor_auth_enabled" name="two_factor_auth"
                                value="google" class="custom-control-input"
                                <?php echo ($current_user->two_factor_auth_enabled == 2) ? 'checked' : '' ?>>
                            <label class="custom-control-label"
                                for="google_two_factor_auth_enabled"><?php echo _l('enable_google_two_factor_authentication'); ?></label>
                        </div>
                        <div id="qr_image" class=" mtop30 card">
                        </div>
                    </div>
                    <div class="panel-footer text-right">
                        <button id="submit_2fa" type="submit" class="btn btn-primary">
                            <?php echo _l('submit'); ?>
                        </button>
                    </div>
                </div>
                <?php echo form_close(); ?>
            </div>
        </div>
    </div>
    <?php init_tail(); ?>

<!-- render function for rendering multiple input elements -->
<?php 
    // RENDER FOR FAMILY ROW HTML ELEMENTS
    function render_family_row($index, $family = null)
    {
        $id = isset($family) ? $family['family_relation_id'] : null;
        $relation = isset($family) ? $family['family_relation'] : '';
        $name = isset($family) ? $family['family_name'] : '';
        $birthday = isset($family) ? _d($family['family_birthday']) : '';
        $education = isset($family) ? $family['family_education'] : '';
        $job = isset($family) ? $family['family_job'] : '';
    ?>
        <div class="family-input-row" data-row-index="<?php echo $index; ?>">
            <?php if ($index > 0) { ?>
                <hr class="dashed-divider" />
            <?php } ?>
            <input type="hidden" name="family_relation_id[<?php echo $index; ?>]" value="<?php echo $id; ?>">
            <div class="col-md-6">
                <?php
                echo render_select('family_relation[' . $index . ']',
                    [
                        ['id' => 'spouse', 'name' => _l('hrm_dropdown_spouse')],
                        ['id' => 'children', 'name' => _l('hrm_dropdown_children')],
                        ['id' => 'father', 'name' => _l('hrm_dropdown_father')],
                        ['id' => 'mother', 'name' => _l('hrm_dropdown_mother')],
                        ['id' => 'sibling', 'name' => _l('hrm_dropdown_sibling')]
                    ],
                    ['id', 'name'],
                    'family-relation',
                    $relation,
                    [
                        'data-width' => '100%',
                        'style' => 'position: relative; z-index: 1000;',
                        'data-none-selected-text' => _l('ph_hubungan')
                    ],
                    ['class' => 'col-md-4'],
                    '',
                    '',
                    true
                );
                ?>
            </div>
            <div class="col-md-6">
                <?php echo render_input('family_name[' . $index . ']', 'hrm_family_name', $name, 'text', ['placeholder'=>_l('ph_nama_lengkap')]); ?>
            </div>
            <div class="col-md-4">
                <?php echo render_date_input('family_birthday[' . $index . ']', 'hrm_family_birthday', $birthday,['placeholder'=>_l('ph_tanggal')]); ?>
            </div>
            <div class="col-md-4">
                <?php echo render_input('family_education[' . $index . ']', 'hrm_family_education', $education, 'text', ['placeholder' => _l('ph_pendidikan')]); ?>
            </div>
            <div class="col-md-4">
                <?php echo render_input('family_job[' . $index . ']', 'hrm_family_job', $job, 'text', ['placeholder'=>_l('ph_pekerjaan')]); ?>
            </div>
            <?php if ($index > 0) { ?>
                <div class="col-md-12 tw-flex tw-justify-end">
                <button type="button" class="btn remove-last-family-row tw-mb-3 tw-flex tw-items-center tw-justify-center tw-p-0 tw-h-10 tw-w-10">
                    <i class="fa-solid fa-trash-can fa-lg" id="icon-red"></i>
                </button>
                </div>
            <?php } ?>
        </div>
    <?php }

    // RENDER FORMAL EDUCATION ROW HTML ELEMENTS
    function render_formal_education_row($index, $formal_education = null)
    {
        $id = isset($formal_education) ? $formal_education['fe_id'] : null;
        $level = isset($formal_education) ? $formal_education['education_level'] : '';
        $instance = isset($formal_education) ? $formal_education['instance'] : '';
        $major = isset($formal_education) ? $formal_education['major'] : '';
        $started = isset($formal_education) ? _d($formal_education['start_date']) : '';
        $graduated = isset($formal_education) ? _d($formal_education['graduate']) : '';
        $gpk = isset($formal_education) ? $formal_education['gpa'] : '';
        $attachment = (isset($formal_education) && isset($member)) ? $member->formal_edu_attach : '';
    ?>
    <div class="formal-education-row" data-row-index="<?php echo $index; ?>">
        <?php if ($index > 0) { ?>
            <hr class="dashed-divider" />
        <?php } ?>
        
        <input type="hidden" name="fe_id[<?php echo $index; ?>]" value="<?php echo $id; ?>">
        <div class="col-md-6">
            <?php
            echo render_select(
                'education_level[' . $index . ']',
                [
                ['id' => 'highschool', 'name' => _l('hrm_dropdown_highschool')],
                ['id' => 'diploma', 'name' => _l('hrm_dropdown_diploma')],
                ['id' => 'bachelor', 'name' => _l('hrm_dropdown_bachelor')],
                ['id' => 'master', 'name' => _l('hrm_dropdown_master')],
                ['id' => 'doctoral', 'name' => _l('hrm_dropdown_doctoral')]
                ],
                ['id', 'name'],
                'hrm_education_level',
                $level,
                ['data-width' => '100%', 'class' => 'education-level', 'data-none-selected-text' => _l('ph_tingkat_pendidikan') ],
                ['class' => 'col-md-6'],
                '',
                '',
                true
            );
            ?>
        </div>

        <div class="col-md-6">
            <?php echo render_input('instance[' . $index . ']', 'hrm_education_instance', $instance, 'text', ['placeholder'=>_l('ph_sekolah')]); ?>
        </div>

        <div class="col-md-6">
            <?php echo render_input('major[' . $index . ']', 'hrm_education_major', $major, 'text', ['placeholder'=>_l('ph_jurusan')]); ?>
        </div>

        <div class="col-md-6">
            <?php echo render_date_input('fe_start_date[' . $index . ']', 'hrm_education_started', _d($started),['placeholder'=>_l('ph_tanggal')]); ?>
        </div>

        <div class="col-md-6">
            <?php echo render_date_input('graduate[' . $index . ']', 'hrm_education_graduated', _d($graduated), ['placeholder'=>_l('ph_tanggal')]); ?>
        </div>

        <div class="col-md-6">
            <?php echo render_input('gpa[' . $index . ']', 'hrm_education_gpk', $gpk, 'number', ['placeholder'=>_l('ph_nilai_ipk')]); ?>
        </div>    

        <!-- attachment input -->
        <!-- <div class="col-md-4">
            <?php if ($attachment) {

            } else {
                echo render_input(
                    'formal_edu_attach['.$index.']',
                    'hrm_formal_edu_attach',                
                    '',                
                    'file',            
                    [
                        'extension' => str_replace('.', '', get_option('ticket_attachments_file_extensions')),
                        'filesize' => file_upload_max_size(),
                        'accept' => get_ticket_form_accepted_mimes(),
                        'class' => 'form-control',
                    ]
                );
            } ?>
        </div> -->
        <!-- <div class="col-md-12" style="margin-bottom: 12px;">
            <?php if ($attachment): ?>
            <?php else: ?>
                <div class="form-group" app-field-wrapper="formal_edu_attach[<?php echo $index; ?>]">
                    <label for="formal_edu_attach_<?php echo $index; ?>" class="control-label">Lampiran Ijazah</label>
                    <div class="input-group">
                        <span class="input-group-btn">
                            <button class="btn add_more_attachments_file p8" type="button" onclick="document.getElementById('formal_edu_attach_<?php echo $index; ?>').click();">Choose Files</button>
                        </span>
                        <input type="text" id="formal_edu_attach_file_name_<?php echo $index; ?>" class="form-control" placeholder="No file chosen" disabled style="cursor:default;color: #475569;background-color: #fff;">
                        <input id="formal_edu_attach_<?php echo $index; ?>" 
                            name="formal_edu_attach[<?php echo $index; ?>]" 
                            type="file" 
                            extension="<?php echo str_replace('.', '', get_option('ticket_attachments_file_extensions')); ?>" 
                            filesize="<?php echo file_upload_max_size(); ?>" 
                            accept="<?php echo get_ticket_form_accepted_mimes(); ?>" 
                            class="form-control" 
                            style="display:none;" 
                            onchange="updateFileName(<?php echo $index; ?>)">
                        <div class="clearfix"></div>
                    </div>
                </div>
            <?php endif; ?>
        </div> -->
        <?php if ($index > 0) { ?>
            <div class="col-md-12 tw-flex tw-justify-end">
                <button type="button" class="btn remove-formal-education-row tw-mb-3 tw-flex tw-items-center tw-justify-center tw-p-0 tw-h-10 tw-w-10">
                <i class="fa-solid fa-trash-can fa-lg" style="color: #ff0000;"></i>
                </button>
            </div>
        <?php } ?>
    </div>
    <?php }

    // RENDER NON FORMAL EDUCATION ROW HTML ELEMENTS
    function render_non_formal_education_row($index, $non_formal_education = null)
    {
        $id = isset($non_formal_education) ? $non_formal_education['nfe_id'] : null;
        $name = isset($non_formal_education) ? $non_formal_education['nfe_name'] : '';
        $instance = isset($non_formal_education) ? $non_formal_education['nfe_instance'] : '';
        $major = isset($non_formal_education) ? $non_formal_education['nfe_major'] : '';
        $date = isset($non_formal_education) ? _d($non_formal_education['nfe_event_date']) : '';
        $info = isset($non_formal_education) ? $non_formal_education['nfe_note'] : '';
        $attachment = (isset($non_formal_education) && isset($member)) ? $member->non_formal_edu_attach : '';
    ?>
    <div class="non-formal-education-row" data-row-index="<?php echo $index; ?>">
        <?php if ($index > 0) { ?>
            <hr class="dashed-divider" />
        <?php } ?>
        <input type="hidden" name="nfe_id[<?php echo $index; ?>]" value="<?php echo $id; ?>">
        <div class="col-md-6">
            <?php echo render_input('nfe_name[' . $index . ']', 'hrm_education_non_formal_name', $name, 'text', ['placeholder' => _l('ph_nama_kursus')]); ?>
        </div>

        <div class="col-md-6">
            <?php echo render_input('nfe_instance[' . $index . ']', 'hrm_education_non_formal_instance', $instance, 'text', ['placeholder' => _l('ph_penyelenggara')]); ?>
        </div>

        <div class="col-md-4">
            <?php echo render_input('nfe_major[' . $index . ']', 'hrm_education_non_formal_major', $major, 'text',['placeholder' => _l('ph_bidang')]); ?>
        </div>

        <div class="col-md-3">
            <?php echo render_date_input('nfe_event_date[' . $index . ']', 'hrm_education_non_formal_date', _d($date), ['placeholder' => _l('ph_tanggal')]); ?>
        </div>

        <div class="col-md-5">
            <?php echo render_input('nfe_note[' . $index . ']', 'hrm_education_non_formal_infor', $info, 'text', ['placeholder' => _l('ph_keterangan')]); ?>
        </div>
        <!-- <div class="col-md-4">
            <?php if ($attachment) {

            } else {
                echo render_input(
                    'non_formal_edu_attach['.$index.']',
                    'hrm_non_formal_edu_attach',                
                    '',                
                    'file',            
                    [
                        'extension' => str_replace('.', '', get_option('ticket_attachments_file_extensions')),
                        'filesize' => file_upload_max_size(),
                        'accept' => get_ticket_form_accepted_mimes(),
                        'class' => 'form-control',
                    ]
                );
            } ?>
        </div> -->

        <!-- attachment input -->
        <!-- <div class="col-md-12" style="margin-bottom: 12px;">
            <?php if ($attachment): ?>
            <?php else: ?>
                <div class="form-group" app-field-wrapper="non_formal_edu_attach[<?php echo $index; ?>]">
                    <label for="non_formal_edu_attach_<?php echo $index; ?>" class="control-label">Lampiran Sertifikat</label>
                    <div class="input-group">
                        <span class="input-group-btn">
                            <button class="btn add_more_attachments_file p8" type="button" onclick="document.getElementById('non_formal_edu_attach_<?php echo $index; ?>').click();">Choose Files</button>
                        </span>
                        <input type="text" id="non_formal_edu_attach_file_name_<?php echo $index; ?>" class="form-control" placeholder="No file chosen" disabled style="cursor:default;color: #475569;background-color: #fff;">
                        <input id="non_formal_edu_attach_<?php echo $index; ?>" 
                                name="non_formal_edu_attach[<?php echo $index; ?>]" 
                                type="file" 
                                extension="<?php echo str_replace('.', '', get_option('ticket_attachments_file_extensions')); ?>" 
                                filesize="<?php echo file_upload_max_size(); ?>" 
                                accept="<?php echo get_ticket_form_accepted_mimes(); ?>" 
                                class="form-control" 
                                style="display:none;" 
                                onchange="updateNonFormalFileName(<?php echo $index; ?>)">
                        <div class="clearfix"></div>
                    </div>
                </div>
            <?php endif; ?>
        </div> -->

        <?php if ($index > 0) { ?>
            <div class="col-md-12 tw-flex tw-justify-end">
                <button type="button" class="btn remove-non-formal-education-row tw-mb-3 tw-flex tw-items-center tw-justify-center tw-p-0 tw-h-10 tw-w-10">
                <i class="fa-solid fa-trash-can fa-lg" style="color: #ff0000;"></i>
                </button>
            </div>
        <?php } ?>
    </div>
    <?php }

    // RENDER LANGUAGE COMPETENCE ROW HTML ELEMENTS
    function render_language_competence_row($index, $language_competence = null)
    {
    $id = isset($language_competence) ? $language_competence['lc_id'] : null;
    $competency = isset($language_competence) ? $language_competence['language_type'] : '';
    $spoken = isset($language_competence) ? $language_competence['spoken_capability'] : '';
    $written = isset($language_competence) ? $language_competence['written_capability'] : '';
    ?>
    <div class="language-competence-row" data-row-index="<?php echo $index; ?>">
        <?php if ($index > 0) { ?>
            <hr class="dashed-divider" />
        <?php } ?>
        <input type="hidden" name="lc_id[<?php echo $index; ?>]" value="<?php echo $id; ?>">
        <div class="col-md-4">
            <?php echo render_input('language_type[' . $index . ']', 'hrm_language_competency', $competency, 'text', ['placeholder' => _l('ph_bahasa_asing')]); ?>
        </div>

        <div class="col-md-4">
            <?php
            echo render_select(
                'spoken_capability[' . $index . ']',
                [
                ['id' => 'active', 'name' => _l('hrm_dropdown_language_competency_active')],
                ['id' => 'passive', 'name' => _l('hrm_dropdown_language_competency_passive')]
                ],
                ['id', 'name'],
                'hrm_language_spoken_competency',
                $spoken,
                ['data-width' => '100%', 'class' => 'language-spoken', 'data-none-selected-text' => _l('ph_kemampuan_lisan')],
                ['class' => 'col-md-4'],
                '',
                '',
                true
            );
            ?>
        </div>
        <div class="col-md-4">
            <?php
            echo render_select(
                'written_capability[' . $index . ']',
                [
                ['id' => 'active', 'name' => _l('hrm_dropdown_language_competency_active')],
                ['id' => 'passive', 'name' => _l('hrm_dropdown_language_competency_passive')]
                ],
                ['id', 'name'],
                'hrm_language_written_competency',
                $written,
                ['data-width' => '100%', 'class' => 'language-written', 'data-none-selected-text' => _l('ph_kemampuan_tulis')],
                ['class' => 'col-md-4'],
                '',
                '',
                true
            );
            ?>
        </div>
        <?php if ($index > 0) { ?>
            <div class="col-md-12 tw-flex tw-justify-end">
                <button type="button" class="btn remove-language-competence-row tw-mb-3 tw-flex tw-items-center tw-justify-center tw-p-0 tw-h-10 tw-w-10">
                <i class="fa-solid fa-trash-can fa-lg" id="icon-red"></i>
                </button>
            </div>
        <?php } ?>
    </div>
    <?php }

    // RENDER SKILL ROW HTML ELEMENTS
    function render_skill_row($index, $skill = null)
    {
    $id = isset($skill) ? $skill['skill_id'] : null;
    $skill_type = isset($skill) ? $skill['skill_type'] : '';
    $skill_name = isset($skill) ? $skill['skill_name'] : '';
    $skill_description = isset($skill) ? $skill['skill_description'] : '';
    ?>
    <div class="skill-row" data-row-index="<?php echo $index; ?>">
        <?php if ($index > 0) { ?>
            <hr class="dashed-divider" />
        <?php } ?>
        <input type="hidden" name="skill_id[<?php echo $index; ?>]" value="<?php echo $id; ?>">
        <div class="col-md-3">
            <?php
            echo render_select(
                'skill_type[' . $index . ']',
                [
                ['id' => 'interpersonal', 'name' => _l('hrm_dropdown_skill_interpersonal')],
                ['id' => 'technical', 'name' => _l('hrm_dropdown_skill_technical')]
                ],
                ['id', 'name'],
                'hrm_skill_type',
                $skill_type,
                ['data-width' => '100%', 'class' => 'language-spoken', 'data-none-selected-text' => _l('ph_tipe_keterampilan')],
                ['class' => 'col-md-3'],
                '',
                '',
                true
            );
            ?>
        </div>   

        <div class="col-md-4">
            <?php echo render_input('skill_name[' . $index . ']', 'hrm_skill_name', $skill_name, 'text',['placeholder' => _l('ph_nama_keterampilan')]); ?>
        </div>

        <div class="col-md-5">
            <?php echo render_input('skill_description[' . $index . ']', 'hrm_skill_description', $skill_description, 'text',['placeholder' => _l('ph_deskripsi_keterampilan')]); ?>
        </div>

        <?php if ($index > 0) { ?>
            <div class="col-md-12 tw-flex tw-justify-end">
                <button type="button" class="btn remove-skill-row tw-mb-3 tw-flex tw-items-center tw-justify-center tw-p-0 tw-h-10 tw-w-10">
                <i class="fa-solid fa-trash-can fa-lg" id="icon-red"></i>
                </button>
            </div>
        <?php } ?>
    </div>
    <?php }

    // RENDER WORKING EXPERIENCE ROW HTML ELEMENTS
    function render_work_experience_row($index, $working_experiences_data = null)
    {
    $id = isset($working_experiences_data) ? $working_experiences_data['we_id'] : null;
    $company_name = isset($working_experiences_data) ? $working_experiences_data['company_name'] : '';
    $company_field = isset($working_experiences_data) ? $working_experiences_data['company_field'] : '';
    $position = isset($working_experiences_data) ? $working_experiences_data['position'] : '';
    $start_date = isset($working_experiences_data) ? _d($working_experiences_data['start_date']) : '';
    $end_date = isset($working_experiences_data) ? _d($working_experiences_data['end_date']) : '';
    $salary = isset($working_experiences_data) ? $working_experiences_data['salary'] : '';
    ?>
    <div class="work-experience-row" data-row-index="<?php echo $index; ?>">
        <?php if ($index > 0) { ?>
            <hr class="dashed-divider" />
        <?php } ?>
        
        <input type="hidden" name="we_id[<?php echo $index; ?>]" value="<?php echo $id; ?>">
        <div class="col-md-4">
            <?php echo render_input('company_name[' . $index . ']', 'hrm_past_working_company_name', $company_name, 'text', ['placeholder' => _l('ph_nama_perusahaan')]); ?>
        </div>

        <div class="col-md-4">
            <?php echo render_input('company_field[' . $index . ']', 'hrm_past_working_company_field', $company_field, 'text',['placeholder' => _l('ph_bidang_usaha')]); ?>
        </div>

        <div class="col-md-4">
            <?php echo render_input('position[' . $index . ']', 'hrm_past_working_position', $position, 'text', ['placeholder' => _l('ph_jabatan')]); ?>
        </div>

        <div class="col-md-6">
            <?php echo render_date_input('start_date[' . $index . ']', 'hrm_past_working_start_date', _d($start_date), ['placeholder' => _l('ph_tanggal')]); ?>
        </div>

        <div class="col-md-6">
            <?php echo render_date_input('end_date[' . $index . ']', 'hrm_past_working_end_date', _d($end_date), ['placeholder' => _l('ph_tanggal')]); ?>
        </div>

        <!-- <div class="col-md-6">
            <?php echo render_input('salary[' . $index . ']', 'hrm_past_working_sallary', $salary, 'text'); ?>
        </div> -->

        <?php if ($index > 0) { ?>
            <div class="col-md-12 tw-flex tw-justify-end">
                <button type="button" class="btn remove-work-experience-row tw-mb-3 tw-flex tw-items-center tw-justify-center tw-p-0 tw-h-10 tw-w-10">
                <i class="fa-solid fa-trash-can fa-lg" id="icon-red"></i>
                </button>
            </div>
        <?php } ?>
    </div>
    <?php }

    // RENDER REFERENCE ROW HTML ELEMENTS
    function render_professional_reference_row($index, $reference = null)
    {
    $id = isset($reference) ? $reference['ref_id'] : null;
    $name = isset($reference) ? $reference['ref_name'] : '';
    $relation = isset($reference) ? $reference['ref_relation'] : '';
    $_relation = '';

    $defined_relations = ['bri', 'dapen', 'bit_worker', 'direksi'];
    if (!in_array($relation, $defined_relations) && $relation != '') {
        $_relation = $relation;
        $relation = 'other';
    }

    $phone = isset($reference) ? $reference['ref_phone_number'] : '';
    $company = isset($reference) ? $reference['ref_company'] : '';
    $position = isset($reference) ? $reference['ref_position'] : '';
    ?>
    <div class="professional-reference-row" data-row-index="<?php echo $index; ?>">
    <?php if ($index > 0) { ?>
        <hr class="dashed-divider" />
    <?php } ?>
    
    <input type="hidden" name="ref_id[<?php echo $index; ?>]" value="<?php echo $id; ?>">
    <div class="col-md-6">
        <?php echo render_input('ref_name[' . $index . ']', 'hrm_reference_name', $name, 'text', ['placeholder' => _l('ph_nama_referensi')]); ?>
    </div>

    <div class="col-md-6 padding-none">
        <div class="col-md-12" id="ref_relation_container_<?php echo $index; ?>">
            <?php
            echo render_select(
                'ref_relation[' . $index . ']',
                [
                ['id' => 'bri', 'name' => _l('bri')],
                ['id' => 'dapen', 'name' => _l('dapen')],
                ['id' => 'bit_worker', 'name' => _l('bit_worker')],
                ['id' => 'direksi', 'name' => _l('direksi')],
                ['id' => 'other', 'name' => _l('other_ref_relation')]
                ],
                ['id', 'name'],
                'hrm_reference_relation',
                $relation,
                ['onchange' => "toggleOtherRelationInput(this, $index)",
                'onload' => "toggleOtherRelationInput(this, $index)",
                'data-none-selected-text' => _l('ph_hubungan_kerja')
                ],
                ['class' => 'col-md-6'],
                '',
                '',
                true
            );
            ?>
        </div>

        <div class="col-md-6" id="ref_other_relation_container_<?php echo $index; ?>" style="display: <?php echo ($relation == 'other') ? 'block' : 'none'; ?>;">
            <?php echo render_input('ref_other_relation[' . $index . ']', 'hrm_reference_other_relation', $_relation, 'text', ['placeholder' => _l('ph_hubungan_kerja_lain')]); ?>
        </div>
    </div>

    <div class="col-md-4">
        <?php echo render_input('ref_phone_number[' . $index . ']', 'hrm_reference_phone_number', $phone, 'number',['placeholder' => _l('ph_telepon_selular')]); ?>
    </div>

    <div class="col-md-4">
        <?php echo render_input('ref_company[' . $index . ']', 'hrm_reference_company', $company, 'text',['placeholder' => _l('ph_nama_perusahaan')]); ?>
    </div>

    <div class="col-md-4">
        <?php echo render_input('ref_position[' . $index . ']', 'hrm_reference_position', $position, 'text',['placeholder' => _l('ph_jabatan')]); ?>
    </div>

    <?php if ($index > 0) { ?>
        <div class="col-md-12 tw-flex tw-justify-end">
            <button type="button" class="btn remove-professional-reference-row tw-mb-3 tw-flex tw-items-center tw-justify-center tw-p-0 tw-h-10 tw-w-10">
                <i class="fa-solid fa-trash-can fa-lg" id="icon-red"></i>
            </button>
        </div>
    <?php } ?>
    </div>
    <?php }

    // RENDER EMERGENCY CONTACT ROW ELEMENTS
    function render_emergency_contact_row($index, $contact = null)
    {
    $id = isset($contact) ? $contact['ec_id'] : null;
    $name = isset($contact) ? $contact['ec_name'] : '';
    $relation = isset($contact) ? $contact['ec_relation'] : '';
    $phone = isset($contact) ? $contact['ec_phone_number'] : '';
    ?>
    <div class="emergency-contact-row" data-row-index="<?php echo $index; ?>">
        <?php if ($index > 0) { ?>
            <hr class="dashed-divider" />
        <?php } ?>
        
        <input type="hidden" name="ec_id[<?php echo $index; ?>]" value="<?php echo $id; ?>">
        <div class="col-md-4">
            <?php echo render_input('ec_name[' . $index . ']', 'hrm_emergency_contact_name', $name, 'text',['placeholder' => _l('ph_nama_lengkap')]); ?>
        </div>

        <div class="col-md-4">
            <?php echo render_input('ec_relation[' . $index . ']', 'hrm_emergency_contact_relation', $relation, 'text', ['placeholder' => _l('ph_hubungan_darurat')]); ?>
        </div>

        <div class="col-md-4">
            <?php echo render_input('ec_phone_number[' . $index . ']', 'hrm_emergency_contact_phone_number', $phone, 'number', ['placeholder' => _l('ph_telepon_selular')]); ?>
        </div>

        <?php if ($index > 0) { ?>
            <div class="col-md-12 tw-flex tw-justify-end">
                <button type="button" class="btn remove-emergency-contact-row tw-mb-3 tw-flex tw-items-center tw-justify-center tw-p-0 tw-h-10 tw-w-10">
                <i class="fa-solid fa-trash-can fa-lg" id="icon-red"></i>
                </button>
            </div>
        <?php } ?>
    </div>
    <?php }

?>

    
<script>
    // let dropzoneKtp, dropzoneDomicile;
    let dropzoneKtp = null;
    let dropzoneDomicile = null;
    
    const staffId = document.querySelector('input[name="staffId"]').value;

    let validationRules =  {
        email: 'required',
        firstname: {
            required: true,
            lettersOnly: true
        },
        sex:'required',
        birthplace:'required',
        birthday:'required',
        staff_identifi: {
            required: true,
            remote: {
            url: site_url + "admin/hrm/hr_code_exists",
            type: 'post',
            data: {
                staff_identifi: function() {
                    return $('input[name="staff_identifi"]').val();
                },
                memberid: function() {
                    return $('input[name="memberid"]').val();
                }
            }
            }
        },
        no_kk:'required',
        Personal_tax_code:'required',
        account_number:'required',
        religion:'required',
        marital_status:'required',
        home_town:'required',
        home_province:'required',
        home_regency:'required',
        home_distric:'required',
        home_village:'required',
        home_postal_code:'required',
        current_address:'required',
        current_province:'required',
        current_regency:'required',
        current_distric:'required',
        current_village:'required',
        current_postal_code:'required',
        phonenumber:'required',
        current_home_status:'required',
        workplace:'required',
    };

    function displayFileName(type) {
        var input = document.getElementById("profile_image");
        var display = document.getElementById("profile_image_file_name");
        var fileNames = Array.from(input.files).map(file => file.name).join(", ");
        display.value = fileNames || "No file chosen";
    }
    
    $(function() {
        var qr_loaded = 0;
        var is_g2fa_enabled = "<?php echo $current_user->two_factor_auth_enabled ?>"
        $('input[type=radio][name="two_factor_auth"]').change(function() {
            if (this.value == 'google') {
                if (is_g2fa_enabled == 2) {
                    return;
                }

                if (qr_loaded == 0) {
                    $('#qr_image').load(admin_url + 'authentication/get_qr', {}, function(response,
                        status) {
                        qr_loaded = 1;
                        $('#qr_image').show();
                    });
                } else {
                    $('#qr_image').show();
                }
                $('#submit_2fa').prop("disabled", true);
            } else {
                $('#qr_image').hide();
                $('#submit_2fa').prop("disabled", false);
            }
        });

        $.validator.addMethod("lettersOnly", function (value, element) {
            return this.optional(element) || /^[a-zA-Z '.-]+$/.test(value);
        }, "Mohon hanya gunakan huruf, apostrof ('), titik (.), dan strip (-)");

        appValidateForm($('#staff_password_change_form'), {
            oldpassword: 'required',
            newpassword: 'required',
            newpasswordr: {
                equalTo: "#newpassword"
            }
        });
        appValidateForm($('#two_factor_auth_form'), {
            two_factor_auth: 'required'
        });
    });

    $(function() {
        'use strict';
        async function loadOptions(url, paramName, paramValue, $select, existingData ='') {
            const pageWrapper = document.getElementById('wrapper');
            const isReadonly = pageWrapper.getAttribute('data-readonly') === 'true';
            return new Promise((resolve, reject) => {
                $.ajax({
                    url: url,
                    method: 'POST',
                    data: { [paramName]: paramValue },
                    dataType: 'json',
                    success: function(response) {
                        $select.empty().append('<option value=""></option>');
                        response.forEach(item => {
                            $select.append(`<option value="${item.id}" ${item.id === existingData ? 'selected' : ''}>${item.name}</option>`);
                        });
                        if(!isReadonly){
                            $select.prop('disabled', false).selectpicker('refresh');
                        }
                        resolve(response);
                    },
                    error: function(xhr, status, error) {
                        reject(error);
                    }
                });
            });
        }

        function initializeDropdowns(prefix) {

            let existingRegencyData = $(`#existing_${prefix}_regency_data`).attr(`existing-${prefix}-regency`);
            let existingDistrictData = $(`#existing_${prefix}_district_data`).attr(`existing-${prefix}-district`);
            let existingVillageData = $(`#existing_${prefix}_village_data`).attr(`existing-${prefix}-village`);

            const $provinceSelect = $(`#${prefix}_province`);
            const $regencySelect = $(`#${prefix}_regency`);
            const $districtSelect = $(`#${prefix}_distric`);
            const $villageSelect = $(`#${prefix}_village`);

            // Disable dependent dropdowns initially
            $regencySelect.prop('disabled', true).selectpicker('refresh');
            $districtSelect.prop('disabled', true).selectpicker('refresh');
            $villageSelect.prop('disabled', true).selectpicker('refresh');

            const existingProvinceId = $provinceSelect.val();
            if (existingProvinceId) {
                loadOptions(admin_url + 'hrm/get_regencies', 'province_id', existingProvinceId, $regencySelect, existingRegencyData)
                    .then(() => {
                        $regencySelect.trigger('change');
                    });
            }

            $provinceSelect.on('change', async function() {
                const provinceId = $(this).val();
                $regencySelect.empty().prop('disabled', true).selectpicker('refresh');
                $districtSelect.empty().prop('disabled', true).selectpicker('refresh');
                $villageSelect.empty().prop('disabled', true).selectpicker('refresh');
                if (provinceId) {
                    try {
                        await loadOptions(
                            admin_url + 'hrm/get_regencies', 
                            'province_id', 
                            provinceId, 
                            $regencySelect,
                        );
                    } catch (error) {
                        console.error('Error loading regencies:', error);
                    }
                }
            });

            $regencySelect.on('change', async function() {
                const regencyId = $(this).val();

                $districtSelect.empty().prop('disabled', true ).selectpicker('refresh');
                $villageSelect.empty().prop('disabled', true).selectpicker('refresh');

                if (regencyId) {
                    try {
                        await loadOptions(
                            admin_url + 'hrm/get_districts', 
                            'regency_id', 
                            regencyId, 
                            $districtSelect,
                            existingDistrictData
                        )
                        .then(() => {
                            $districtSelect.trigger('change');
                        });
                    } catch (error) {
                        console.error('Error loading districts:', error);
                    }
                }
            });

            $districtSelect.on('change', async function() {
                const districtId = $(this).val();

                $villageSelect.empty().prop('disabled', true).selectpicker('refresh');

                if (districtId) {
                    try {
                        await loadOptions(
                            admin_url + 'hrm/get_villages', 
                            'district_id', 
                            districtId, 
                            $villageSelect,
                            existingVillageData
                        ).then(() => {
                            $villageSelect.trigger('change');
                        });
                    } catch (error) {
                        console.error('Error loading villages:', error);
                    }
                }
            });
        }

        initializeDropdowns('home');
        initializeDropdowns('current');

        async function copyHomeToCurrent() {
            try {
                // Get home address values
                const homeProvince = $('#home_province').val();
                const homeRegency = $('#home_regency').val();
                const homeDistrict = $('#home_distric').val();
                const homeVillage = $('#home_village').val();

            // Set province with enhanced logging
            $('#current_province').val(homeProvince);
            $('#current_province').selectpicker('refresh');
            
            // Force trigger change with delay
            await new Promise(resolve => setTimeout(resolve, 100));
            $('#current_province').trigger('change');

            // Promisified load with timeout and error handling
            const loadDropdownOptions = (selector, expectedValue) => {
                return new Promise((resolve, reject) => {
                    const maxAttempts = 5;
                    let attempts = 0;

                    const checkOptions = () => {
                        attempts++;
                        const $select = $(selector);
                        const options = $select.find('option');
                        
                        if (options.length > 1) {
                            $select.val(expectedValue)
                                    .selectpicker('refresh')
                                    .trigger('change');
                            resolve();
                        } else if (attempts < maxAttempts) {
                            setTimeout(checkOptions, 300);
                        } else {
                            console.error(`Failed to load options for ${selector}`);
                            reject(new Error(`No options loaded for ${selector}`));
                        }
                    };

                    checkOptions();
                });
            };

            // Sequential loading with enhanced error handling
            await loadDropdownOptions('#current_regency', homeRegency);
            await loadDropdownOptions('#current_distric', homeDistrict);
            await loadDropdownOptions('#current_village', homeVillage);

            // Copy additional details
            $('#current_postal_code').val($('#home_postal_code').val());
            $('#current_address').val($('#home_town').val());

            } catch (error) {
                console.error('Error during copying home to current:', error);
                alert('An error occurred while copying the address. Please try again.');
            }
        }

        function clearCurrentFields() {
            $('#current_regency, #current_distric, #current_village').val('').prop('disabled', true);
            $('#current_province').val('');
            $('#current_postal_code').val('');
            $('#current_address').val('');
            $('.selectpicker').selectpicker('refresh');
        }

        // Checkbox event handler
        $('#current_address_is_home_address').on('change', function() {
            if (this.checked) {
                copyHomeToCurrent();
            } else {
                clearCurrentFields();
            }
        });

        const FamilyRelations = {
            rowIndex: $('#family-relations-container .family-input-row').length,

            init: function() {
                this.bindEvents();
                this.initializeExistingRows();
                this.setupValidationFamily();
            },

            bindEvents: function() {
                $('#append_family_row_input').on('click', () => this.addNewRow());
                $('#family-relations-container').on('click', '.remove-last-family-row', (e) => this.removeRow(e));
            },

            initializeExistingRows: function() {
                $('#family-relations-container .family-input-row').each((index, row) => {
                    this.initializeRowComponents($(row));
                });
            },

            addNewRow: function() {
                const template = $('#family-row-template').html();
                const newRow = template.replace(/__INDEX__/g, this.rowIndex);
                const $newRow = $(newRow);

                $newRow.find('input').val('');
                $newRow.find('button.btn.dropdown-toggle.bs-placeholder.btn-default').remove();
                $('#family-relations-container').append($newRow);

                this.initializeRowComponents($newRow);
                this.updateRowIndices();
                this.rowIndex++;
            },

            removeRow: function(event) {
                $(event.currentTarget).closest('#family-relations-container .family-input-row').remove();
                this.updateRowIndices();
                this.rowIndex--;
            },

            initializeRowComponents: function($row) {
                const $datePicker = $row.find('input[name^="family_birthday"]');
                if ($datePicker.length) {
                    init_datepicker($datePicker);
                }
                const $select = $row.find('.selectpicker');
                if ($select.length) {
                    $select.selectpicker('refresh');
                }
            },

            updateRowIndices: function() {
                Object.keys(validationRules).forEach(key => {
                    if (key.startsWith('family_')){
                        delete validationRules[key];
                    }
                });

                $('#family-relations-container .family-input-row').each((index, row) => {
                    const $row = $(row);
                    $row.attr('data-row-index', index);

                    ['family_relation_id',
                    'family_relation',
                    'family_name', 
                    'family_birthday', 
                    'family_education', 
                    'family_job'
                    ].forEach(field => {
                        $row.find(`[name^="${field}["]`)
                            .attr('name', `${field}[${index}]`)
                            .attr('id', `${field}_${index}`);
                        
                        $row.find(`[for^="${field}"]`)
                            .attr('for', `${field}[${index}]`);

                        $row.find(`[app-field-wrapper^="${field}"]`)
                            .attr('app-field-wrapper', `${field}[${index}]`);
                        
                        if (field === 'family_relation') {
                            $row.find(`[data-id^="${field}"]`)
                                .attr('data-id', `${field}[${index}]` )
                        }
                    });
                    
                    $row.find('.selectpicker').selectpicker('refresh');
                });
                this.setupValidationFamily();
            },

            setupValidationFamily: function() {
                $('#family-relations-container .family-input-row').each((index) => {
                    ['relation','name', 'birthday', 'education', 'job'].forEach(field => {
                        validationRules[`family_${field}[${index}]`]  = 'required';
                    });
                });
                console.log("Family Validation Rules:", validationRules); 
                appValidateForm($('#staff_profile_table'), validationRules);    
            },
        };

        const FormalEducations = {
            rowIndex: $('#formal-education-container .formal-education-row').length,

            init: function() {
                this.bindEvents();
                this.initializeExistingRows();
                this.setupValidationFormalEdu();
            },

            bindEvents: function() {
                $('#append_formal_education_row').on('click', () => this.addNewRow());
                $('#formal-education-container').on('click', '.remove-formal-education-row', (e) => this.removeRow(e));
            },

            initializeExistingRows: function() {
                $('#formal-education-container .formal-education-row').each((index, row) => {
                this.initializeRowComponents($(row));
                });
            },

            addNewRow: function() {
                const template = $('#formal-education-template').html();
                const newRow = template.replace(/__INDEX__/g, this.rowIndex);
                const $newRow = $(newRow);

                $newRow.find('input').val('');
                $newRow.find('button.btn.dropdown-toggle.bs-placeholder.btn-default').remove();
                $('#formal-education-container').append($newRow);

                this.initializeRowComponents($newRow);
                this.updateRowIndices();

                this.rowIndex++;
            },

            removeRow: function(event) {
                $(event.currentTarget).closest('#formal-education-container .formal-education-row').remove();
                this.updateRowIndices();
                this.rowIndex--;
            },

            initializeRowComponents: function($row) {
                const $select = $row.find('.selectpicker');
                if ($select.length) {
                $select.selectpicker('refresh');
                }

                const $datePickerA = $row.find('input[name^="fe_start_date"]');
                if ($datePickerA.length) {
                    init_datepicker($datePickerA);
                }

                const $datePickerB = $row.find('input[name^="graduate"]');
                if ($datePickerB.length) {
                    init_datepicker($datePickerB);
                }
            },

            updateRowIndices: function() {
                Object.keys(validationRules).forEach(key => {
                    if (key.startsWith('education_level') || 
                        key.startsWith('instance') ||
                        key.startsWith('major') ||
                        key.startsWith('fe_') ||
                        key.startsWith('graduate') ||
                        key.startsWith('gpa')
                    ) {
                        delete validationRules[key];
                    }
                })
                $('#formal-education-container .formal-education-row').each((index, row) => {
                const $row = $(row);
                $row.attr('data-row-index', index);

                ['fe_id',
                    'education_level',
                    'instance', 
                    'major', 
                    'fe_start_date', 
                    'graduate',
                    'gpa',
                    'formal_edu_attach',
                    ].forEach(field => {
                        $row.find(`[name^="${field}["]`)
                            .attr('name', `${field}[${index}]`)
                            .attr('id', `${field}_${index}`);
                        
                        $row.find(`[for^="${field}"]`)
                            .attr('for', `${field}[${index}]`);

                        $row.find(`[app-field-wrapper^="${field}"]`)
                            .attr('app-field-wrapper', `${field}[${index}]`);
                        
                        if (field === 'education_level') {
                            $row.find(`[data-id^="${field}"]`)
                                .attr('data-id', `${field}[${index}]` )
                        }
                    });
                    $row.find('.selectpicker').selectpicker('refresh');
                });
                this.setupValidationFormalEdu();
            },

            setupValidationFormalEdu: function () {
                $('#formal-education-container .formal-education-row').each((index) => {
                    ['education_level','instance', 'major', 'fe_start_date', 'graduate', 'gpa', ].forEach(field => {
                        validationRules[`${field}[${index}]`] = 'required';
                    });
                });
                console.log("Formal Education Rules", validationRules);
                appValidateForm($('#staff_profile_table'), validationRules);    
            }

        };

        const NonFormalEducations = {
            rowIndex: $('#non-formal-education-container .non-formal-education-row').length,

            init: function() {
                this.bindEvents();
                this.initializeExistingRows();
            },

            bindEvents: function() {
                $('#append_non_formal_education_row').on('click', () => this.addNewRow());
                $('#non-formal-education-container').on('click', '.remove-non-formal-education-row', (e) => this.removeRow(e));
            },

            initializeExistingRows: function() {
                $('#non-formal-education-container .non-formal-education-row').each((index, row) => {
                this.initializeRowComponents($(row));
                });
            },

            addNewRow: function() {
                const template = $('#non-formal-education-template').html();
                const newRow = template.replace(/__INDEX__/g, this.rowIndex);
                const $newRow = $(newRow);

                $newRow.find('input').val('');
                $('#non-formal-education-container').append($newRow);

                this.initializeRowComponents($newRow);
                this.updateRowIndices();

                this.rowIndex++;
            },

            removeRow: function(event) {
                $(event.currentTarget).closest('#non-formal-education-container .non-formal-education-row').remove();
                this.updateRowIndices();
                this.rowIndex--;
            },

            initializeRowComponents: function($row) {
                const $datePicker = $row.find('input[name^="nfe_event_date"]');
                if ($datePicker.length) {
                init_datepicker($datePicker);
                }
            },

            updateRowIndices: function() {
                $('#non-formal-education-container .non-formal-education-row').each((index, row) => {
                    const $row = $(row);
                    $row.attr('data-row-index', index);

                    ['id', 'name', 'instance', 'major', 'event_date', 'note', 'non_formal_edu_attach'].forEach(field => {
                        $row.find(`[name^="nfe_${field}"]`)
                            .attr('name', `nfe_${field}[${index}]`)
                            .attr('id', `nfe_${field}_${index}`);
                            
                        $row.find(`[for^="nfe_${field}"]`)
                            .attr('for', `nfe_${field}[${index}]`);

                        $row.find(`[app-field-wrapper^="nfe_${field}"]`)
                            .attr('app-field-wrapper', `nfe_${field}[${index}]`);
                    });
                });
            }
        };

        const LanguageCompetencies = {
            rowIndex:  $('#language-competence-container .language-competence-row').length,

            init: function() {
                this.bindEvents();
                this.initializeExistingRows();
                this.setupValidationLanguage();
            },

            bindEvents: function() {
                $('#append_language_competency_row').on('click', () => this.addNewRow());
                $('#language-competence-container').on('click', '.remove-language-competence-row', (e) => this.removeRow(e));
            },

            initializeExistingRows: function() {
                $('#language-competence-container .language-competence-row').each((index, row) => {
                this.initializeRowComponents($(row));
                });
            },

            addNewRow: function() {
                const template = $('#language-competence-template').html();
                const newRow = template.replace(/__INDEX__/g, this.rowIndex);
                const $newRow = $(newRow);

                $newRow.find('input').val('');
                $newRow.find('button.btn.dropdown-toggle.bs-placeholder.btn-default').remove();
                $('#language-competence-container').append($newRow);

                this.initializeRowComponents($newRow);
                this.updateRowIndices();
                this.rowIndex++;
            },

            removeRow: function(event) {
                $(event.currentTarget).closest('#language-competence-container .language-competence-row').remove();
                this.updateRowIndices();
                this.rowIndex--;
            },

            initializeRowComponents: function($row) {
                const $selects = $row.find('.selectpicker');
                if ($selects.length) {
                    $selects.selectpicker('refresh');
                }
            },

            updateRowIndices: function() {
                Object.keys(validationRules).forEach( key => {
                    if (key.startsWith('language_type') || 
                        key.startsWith('spoken_capability') || 
                        key.startsWith('written_capability')
                    ) {
                        delete validationRules[key];
                    }
                });

                $('#language-competence-container .language-competence-row').each((index, row) => {
                    const $row = $(row);
                    $row.attr('data-row-index', index);

                    ['lc_id', 'language_type','spoken_capability','written_capability'].forEach( field =>{
                        $row.find(`[name^="${field}["]`)
                            .attr('name', `${field}[${index}]`)
                            .attr('id', `${field}[${index}]`);
                        
                        $row.find(`[for^="${field}"]`)
                            .attr('for', `${field}[${index}]`);

                        $row.find(`[app-field-wrapper^="${field}"]`)
                            .attr('app-field-wrapper', `${field}[${index}]`);
                        
                        if (field === 'spoken_capability' || field === 'written_capability') {
                            $row.find(`[data-id^="${field}"]`)
                                .attr('data-id', `${field}[${index}]` )
                        }        
                    });
                    $row.find('.selectpicker').selectpicker('refresh');
                });
                this.setupValidationLanguage();
            },

            setupValidationLanguage: function () {
                $('#language-competence-container .language-competence-row').each((index) => {
                    ['language_type','spoken_capability','written_capability'].forEach( field =>{
                        validationRules[`${field}[${index}]`] = 'required';
                    });
                });
                console.log("Language Competency Rules", validationRules);
                appValidateForm($('#staff_profile_table'), validationRules);    
            }
        };

        const Skills = {
            rowIndex:  $('#skill-container .skill-row').length,

            init: function() {
                this.bindEvents();
                this.initializeExistingRows();
                this.setupValidationSkill();
            },

            bindEvents: function() {
                $('#append_skill_row').on('click', () => this.addNewRow());
                $('#skill-container').on('click', '.remove-skill-row', (e) => this.removeRow(e));
            },

            initializeExistingRows: function() {
                $('#skill-container .skill-row').each((index, row) => {
                this.initializeRowComponents($(row));
                });
            },

            addNewRow: function() {
                const template = $('#skill-template').html();
                const newRow = template.replace(/__INDEX__/g, this.rowIndex);
                const $newRow = $(newRow);

                $newRow.find('input').val('');
                $newRow.find('button.btn.dropdown-toggle.bs-placeholder.btn-default').remove();
                $('#skill-container').append($newRow);

                this.initializeRowComponents($newRow);
                this.updateRowIndices();

                this.rowIndex++;
            },

            removeRow: function(event) {
                $(event.currentTarget).closest('#skill-container .skill-row').remove();
                this.updateRowIndices();
                this.rowIndex --;
            },

            initializeRowComponents: function($row) {
                const $selects = $row.find('.selectpicker');
                if ($selects.length) {
                    $selects.selectpicker('refresh');
                }
            },

            updateRowIndices: function() {
                Object.keys(validationRules).forEach( key => {
                    if (key.startsWith('skill_')) {
                        delete validationRules[key];
                    };
                });

                $('#skill-container .skill-row').each((index, row) => {
                    const $row = $(row);
                    $row.attr('data-row-index', index);
                    
                    ['id', 'type','name','description'].forEach(field => {
                        $row.find(`[name^="skill_${field}["]`)
                            .attr('name', `skill_${field}[${index}]`)
                            .attr('id', `skill_${field}[${index}]`);
                            
                        $row.find(`[for^="skill_${field}"]`)
                            .attr('for', `skill_${field}[${index}]`);

                        $row.find(`[app-field-wrapper^="skill_${field}"]`)
                            .attr('app-field-wrapper', `skill_${field}[${index}]`);
                            
                        if (field === 'type') {
                            $row.find(`[data-id^="skill_${field}"]`)
                                .attr('data-id', `skill_${field}[${index}]` )
                        } 
                    });
                    $row.find('.selectpicker').selectpicker('refresh');
                });
                this.setupValidationSkill();
            },

            setupValidationSkill: function() {
                $('#skill-container .skill-row').each((index) => {
                    ['type','name','description'].forEach(field => {
                        validationRules[`skill_${field}[${index}]`] = 'required';
                    });
                });
                console.log("Skill Rules", validationRules);
                appValidateForm($('#staff_profile_table'), validationRules);    
            }
        };

        const WorkingExperience = {
            rowIndex: $('#working-experience-container .work-experience-row').length,

            init: function() {
            this.bindEvents();
            this.initializeExistingRows();
            this.setupValidationWorkingExperience();
            },

            bindEvents: function() {
            $('#append_work_experience_row').on('click', () => this.addNewRow());
            $('#working-experience-container').on('click', '.remove-work-experience-row', (e) => this.removeRow(e));
            },

            initializeExistingRows: function() {
            $('#working-experience-container .work-experience-row').each((index, row) => {
                this.initializeRowComponents($(row));
            });
            },

            addNewRow: function() {
            const template = $('#work-experience-template').html();
            const newRow = template.replace(/__INDEX__/g, this.rowIndex);
            const $newRow = $(newRow);

            $newRow.find('input').val('');

            $('#working-experience-container').append($newRow);

            this.initializeRowComponents($newRow);
            this.updateRowIndices();

            this.rowIndex++;
            },

            removeRow: function(event) {
            const $row = $(event.currentTarget).closest('#working-experience-container .work-experience-row').remove();
            this.updateRowIndices();
            this.rowIndex--;
            },

            initializeRowComponents: function($row) {
            const $datePickersA = $row.find('input[name^="start_date"]');
            if($datePickersA.length){
                init_datepicker($datePickersA);
            }
            const $datePickersB = $row.find('input[name^="end_date"]');
            if($datePickersA.length){
                init_datepicker($datePickersB);
            }
            
            },
            updateRowIndices: function() {
                Object.keys(validationRules).forEach(key => {
                    if(key.startsWith('company_name[') || 
                        key.startsWith('company_field[') ||
                        key.startsWith('position[') || 
                        key.startsWith('start_date[') || 
                        key.startsWith('end_date[')
                    ){
                        delete validationRules[key];
                    };
                });

                $('#working-experience-container .work-experience-row').each((index, row) => {
                    const $row = $(row);
                    $row.attr('data-row-index', index);

                    ['we_id','company_name', 'company_field', 'position', 'start_date', 'end_date', 'salary'].forEach(field => {
                        $row.find(`[name^="${field}["]`)
                            .attr('name', `${field}[${index}]`)
                            .attr('id', `${field}[${index}]`);
                        
                        $row.find(`[for^="${field}["]`)
                            .attr('for', `${field}[${index}]`);

                        $row.find(`[app-field-wrapper^="${field}"]`)
                            .attr('app-field-wrapper', `${field}[${index}]`);
                    });
                });
                this.setupValidationWorkingExperience();
            },

            setupValidationWorkingExperience: function () {
                $('#working-experience-container .work-experience-row').each((index) => {
                    ['company_name', 'company_field', 'position', 'start_date', 'end_date'].forEach(field => {
                        validationRules[`${field}[${index}]`] = 'required';
                    });
                });
                console.log("Work Experience Rules", validationRules);
                appValidateForm($('#staff_profile_table'), validationRules);    
            },
        };

        const ProfessionalReferences = {
            rowIndex: $('#professional-references-container .professional-reference-row').length,

            init: function() {
            this.bindEvents();
            this.initializeExistingRows();
            },

            bindEvents: function() {
            $('#append_professional_reference_row').on('click', () => this.addNewRow());
            $('#professional-references-container').on('click', '.remove-professional-reference-row', (e) => this.removeRow(e));
            },

            initializeExistingRows: function() {
            $('#professional-references-container .professional-reference-row').each((index, row) => {
                this.initializeRowComponents($(row));
            });
            },

            initializeRowComponents: function($row) {
            const $selects = $row.find('.selectpicker');
            if ($selects.length) {
                    $selects.selectpicker('refresh');
            }
            },

            addNewRow: function() {
            const template = $('#professional-reference-template').html();
            const newRow = template.replace(/__INDEX__/g, this.rowIndex);
            const $newRow = $(newRow);

            $newRow.find('input').val('');
            $newRow.find('button.btn.dropdown-toggle.btn-default').remove();
            $('#professional-references-container').append($newRow);
            
            this.initializeRowComponents($newRow);
            this.updateRowIndices();

            this.rowIndex++;
            },

            removeRow: function(event) {
            $(event.currentTarget).closest('#professional-references-container .professional-reference-row').remove();
            this.updateRowIndices();
            this.rowIndex--;
            },

            updateRowIndices: function() {
            $('#professional-references-container .professional-reference-row').each((index, row) => {
                const $row = $(row);
                $row.attr('data-row-index', index);

                $row.find(`[id^="ref_other_relation_container_"]`)
                .attr('id', `ref_other_relation_container_${index}`);

                $row.find(`[id^="ref_relation_container_"]`)
                .attr('id', `ref_relation_container_${index}`);

                ['id','name', 'relation', 'other_relation','phone_number', 'company', 'position'].forEach(field => {
                    $row.find(`[name^="ref_${field}["]`)
                        .attr('name', `ref_${field}[${index}]`)
                        .attr('id', `ref_${field}[${index}]`);

                    $row.find(`[for^="ref_${field}"]`)
                        .attr('for', `ref_${field}[${index}]`);

                    $row.find(`[app-field-wrapper^="ref_${field}"]`)
                        .attr('app-field-wrapper', `ref_${field}[${index}]`);
                        
                    if (field === 'relation') {
                        $row.find(`[data-id^="ref_${field}"]`)
                            .attr('data-id', `ref_${field}[${index}]` );

                        $row.find(`[name^="ref_${field}["]`)
                        .attr('onchange', `toggleOtherRelationInput(this,${index})`)
                        .attr('onload', `toggleOtherRelationInput(this,${index})`);
                        
                    }
                });
            });
            }
        };

        const EmergencyContacts = {
            rowIndex: $('#emergency-contacts-container .emergency-contact-row').length,

            init: function() {
                this.bindEvents();
                this.setupValidation();
            },

            bindEvents: function() {
                $('#append_emergency_contact_row').on('click', () => this.addNewRow());
                $('#emergency-contacts-container').on('click', '.remove-emergency-contact-row', (e) => this.removeRow(e));
            },

            addNewRow: function() {
                const template = $('#emergency-contact-template').html();
                const newRow = template.replace(/__INDEX__/g, this.rowIndex);
                const $newRow = $(newRow);

                $newRow.find('input').val('');

                $('#emergency-contacts-container').append($newRow);
                this.updateRowIndices();

                this.rowIndex++;
            },

            removeRow: function(event) {
                $(event.currentTarget).closest('#emergency-contacts-container .emergency-contact-row').remove();
                this.updateRowIndices();
                this.rowIndex--;
            },

            updateRowIndices: function() {
                Object.keys(validationRules).forEach(key => {
                    if (key.startsWith('ec_')) {
                        delete validationRules[key];
                    }
                });

                $('#emergency-contacts-container .emergency-contact-row').each((index, row) => {
                    const $row = $(row);
                    $row.attr('data-row-index', index);

                    ['id', 'name', 'relation', 'phone_number'].forEach(field => {
                        $row.find(`[name^="ec_${field}"]`)
                            .attr('name', `ec_${field}[${index}]`)
                            .attr('id', `ec_${field}[${index}]`);

                        $row.find(`[for^="ec_${field}"]`)
                            .attr('for', `ec_${field}[${index}]`);

                        $row.find(`[app-field-wrapper^="ec_${field}"]`)
                            .attr('app-field-wrapper', `ec_${field}[${index}]`);
                    });
                });

                this.setupValidation();
            },

            setupValidation: function() {
                $('#emergency-contacts-container .emergency-contact-row').each((index) => {
                    ['name','relation','phone_number'].forEach(field => {
                        validationRules[`ec_${field}[${index}]`] = 'required';
                    });
                });
                console.log("Validation Rules:", validationRules); 
                appValidateForm($('#staff_profile_table'), validationRules);
            }
        };
        FamilyRelations.init();
        FormalEducations.init();
        NonFormalEducations.init();
        LanguageCompetencies.init();
        Skills.init();
        WorkingExperience.init();
        ProfessionalReferences.init();
        EmergencyContacts.init();
    });

    document.addEventListener("DOMContentLoaded", () => {
        const toggleButtons = document.querySelectorAll(".section-toggle-button");
        
        toggleButtons.forEach(toggleButton => {
            const toggleContent = toggleButton.nextElementSibling;
            const toggleIcon = toggleButton.querySelector(".toggle-icon");

            toggleButton.addEventListener("click", (event) => {
                event.preventDefault();
                toggleContent.classList.toggle("open");
                toggleIcon.style.transform = toggleContent.classList.contains("open") 
                ? "rotate(90deg)" 
                : "rotate(0deg)";
                
                if (toggleContent.classList.contains("open")) {
                // Expand to full height
                toggleContent.style.maxHeight = `${toggleContent.scrollHeight}px`;
                } else {
                // Collapse
                toggleContent.style.maxHeight = '0px';
                }
            });
        });

        // Generic function to handle all dynamic row additions and dropzone changes
        function handleDynamicContentChanges() {
            // Find all open toggle content sections
            const openToggleContents = document.querySelectorAll('.section-toggle-content.open');
            
            openToggleContents.forEach(toggleContent => {
                // Recalculate and set max-height for open sections
                toggleContent.style.maxHeight = `${toggleContent.scrollHeight}px`;
            });
        }

        // Watch for additions of any elements and dropzone changes
        const dynamicContainers = document.querySelectorAll('.section-toggle-content');

        dynamicContainers.forEach(container => {
        const observer = new MutationObserver((mutations) => {
            mutations.forEach((mutation) => {
                // Check if the mutation involves dropzone-related classes
                if (mutation.target.classList?.contains('dropzoneDragArea') || 
                    mutation.target.closest('.dropzoneDragArea')) {
                // Add a small delay to ensure the dropzone preview is fully rendered
                setTimeout(handleDynamicContentChanges, 100);
                } else {
                handleDynamicContentChanges();
                }
            });
        });
        
        observer.observe(container, {
            childList: true,      // Watch for added or removed children
            subtree: true,        // Watch all descendants
            attributes: true,     // Watch for attribute changes
            attributeFilter: ['class'], // Only watch class changes
            characterData: true   // Watch for content changes
        });
        });

        // Initialize Dropzone with custom configuration
        Dropzone.options.dropzoneDragAreaKtp = {
            init: function() {
                this.on("addedfile", function(file) {
                    handleDynamicContentChanges();
                });
                this.on("removedfile", function(file) {
                    handleDynamicContentChanges();
                });
            }
        };

        Dropzone.options.dropzoneDragAreaDomicile = {
            init: function() {
                this.on("addedfile", function(file) {
                    handleDynamicContentChanges();
                });
                this.on("removedfile", function(file) {
                    handleDynamicContentChanges();
                });
            }
        };

        // Optional: Expose the handler globally if needed for manual triggering
        window.handleDynamicContentChanges = handleDynamicContentChanges;

        // Initialize select picker
        $('.selectpicker').selectpicker({
        container: 'body'
        });
        
        var selectElement = document.getElementById('ref_relation[<?php echo $index; ?>]');
        if (selectElement) {
            toggleOtherRelationInput(selectElement, <?php echo $index; ?>);
        }

        const workplaceSelect = document.getElementById('workplace');
        const mapContainer = document.getElementById('map-container');

        function updateMapCoordinates() {
                const selectedOption = workplaceSelect.options[workplaceSelect.selectedIndex];
                const latitude = selectedOption.getAttribute('data-latitude');
                const longitude = selectedOption.getAttribute('data-longitude');
                const mapEmbedLink = selectedOption.getAttribute('data-embed-link');

                if ((mapEmbedLink !=='') && (mapEmbedLink !==null)) {
                mapContainer.innerHTML = `<iframe id="map" src="${mapEmbedLink}" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>`
                } else if (latitude && longitude){
                mapContainer.innerHTML = `<iframe id="map" src="https://www.google.com/maps?q=${latitude},${longitude}&hl=en&z=14&output=embed" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>`
                }
        }
        
        workplaceSelect.addEventListener('change', updateMapCoordinates);

        if (workplaceSelect.value) {
            updateMapCoordinates();
        }
    });

    function toggleOtherRelationInput(selectElement, index) {
        var selectedValue = selectElement.value; // Get the selected value
        var relationContainer = document.getElementById('ref_relation_container_' + index);
        var otherRelationContainer = document.getElementById('ref_other_relation_container_' + index);
        var relationSelect = document.getElementById('ref_relation[' + index + ']');

        if (selectedValue === 'other') {
            relationContainer.classList.remove('col-md-12');
            relationContainer.classList.add('col-md-6');
            otherRelationContainer.style.display = 'block';
        } else {
            relationContainer.classList.remove('col-md-6');
            relationContainer.classList.add('col-md-12');
            otherRelationContainer.style.display = 'none';
        }
    }

    function createDropzoneInstance(selector, url, paramName ){
        const element = typeof selector === 'string' ? document.getElementById(selector) : selector;
        if (!element) {
            console.error(`Element with selector ${selector} not found.`);
            return null;
        }
        console.log(element)
        return new Dropzone(element,{
            url : url,
            paramName: paramName,
            autoProcessQueue: false,
            maxFiles: 1,
            thumbnailWidth: null,
            thumbnailHeight: 150,
            addRemoveLinks:true,
            init: function () {
                this.on("sending", function(file, xhr, formData) {
                    var csrfName = '<?= $this->security->get_csrf_token_name(); ?>'; 
                    var csrfHash = '<?= $this->security->get_csrf_hash(); ?>';
                    formData.append(csrfName, csrfHash);
                });
            },
        })
    }

    const dropzoneAreaKtp = document.getElementById("dropzoneDragAreaKtp");
    if(dropzoneAreaKtp){
        dropzoneKtp = createDropzoneInstance(
            dropzoneAreaKtp,
            admin_url + 'staff/add_staff_attachment/staff_ktp/' + staffId,
            'staff_ktp'
        );
    }

    const dropZoneAreDom = document.getElementById("dropzoneDragAreaDomicile");
    if(dropZoneAreDom){
        dropzoneDomicile = createDropzoneInstance(
            dropZoneAreDom,
            admin_url + 'staff/add_staff_attachment/staff_domicile/' + staffId,
            'staff_domicile'
        );
    }


    async function processAttachmentsUploads() {
        console.log('processAttachmentsUploads' + dropzoneKtp, dropzoneDomicile);
        try {
            const uploadPromises = [];

            // Fungsi untuk menangani upload dropzone
            const handleDropzoneUpload = (dropzone, name) => {
                return new Promise((resolve, reject) => {
                    if (dropzone.getQueuedFiles().length > 0) {
                        console.log(`Processing Dropzone ${name}`);
                        dropzone.processQueue();

                        dropzone.on('queuecomplete', function () {
                            if (dropzone.getRejectedFiles().length > 0) {
                                const failedFiles = dropzone.getRejectedFiles().map(file => file.name).join(', ');
                                console.error(`Failed to upload files for ${name}:`, failedFiles);
                                alert(`Failed to upload files for ${name}:, ${failedFiles}`);
                                reject(`Failed to upload files for ${name}: ${failedFiles}`);
                            } else {
                                console.log(`Dropzone ${name} completed successfully`);
                                resolve(true);
                            }
                        });
                        dropzone.on('success', function (file, response) {
                            console.log(`Upload ${name} success:`, response);
                        });
                        dropzone.on('error', function (file, errorMessage) {
                            console.error(`Error uploading ${name}:`, errorMessage);
                            alert(`Error uploading ${name}:`, errorMessage);
                            reject(`Error uploading ${name}: ${errorMessage}`);
                        });

                    } else {
                        console.log(`No files in queue for ${name}`);
                        resolve(false);
                    }
                });
            };

            // Tambahkan ke daftar promise
            if (dropzoneKtp) uploadPromises.push(handleDropzoneUpload(dropzoneKtp, "KTP Attachment"));
            if (dropzoneDomicile) uploadPromises.push(handleDropzoneUpload(dropzoneDomicile, "Domicile Attachment"));

            // Tunggu hingga semua upload selesai
            const results = await Promise.all(uploadPromises);

            // Cek hasil
            if (results.includes(true)) {
                console.log('All uploads processed. Submitting form.');
                alert_float('success', 'Attachments uploaded')
                checkAndSubmitForm();
            } else {
                console.log('No files uploaded. Submitting form directly.');
                checkAndSubmitForm();
            }
        } catch (error) {
            console.error('Error during uploads:', error);
            alert('An error occurred during uploads. Please try again.');
        } finally {
            console.log('End of dropzone process');
        }
    }


    // Fungsi untuk mengirimkan form
    function checkAndSubmitForm() {
        const form = document.getElementById('staff_profile_table');
        if (form) {
        setTimeout(function() {
            form.submit();
        }, 1000);
    }
    }

    document.getElementById('staff_profile_table').addEventListener('submit', function(event) {
        event.preventDefault();
        if ($('#staff_profile_table').valid()) {
            processAttachmentsUploads();
        } else {
            alert_float('danger', 'Please fill in all required fields.');
        }
    });

    function preview_ic_btn(invoker){
        "use strict";
        var id = $(invoker).attr('id');
        var rel_id = $(invoker).attr('rel_id');
        // console.log("ID: " + id + ", REL_ID: " + rel_id);
        view_ic_file(id, rel_id);
    }

    function view_ic_file(id, rel_id) {
        "use strict";
        // console.log("Loading file with ID: " + id + " and REL_ID: " + rel_id);
        $('#ic_file_data').empty();
        $("#ic_file_data").load(admin_url + 'staff/view_staff_attachment/' + id + '/' + rel_id, function(response, status, xhr) {
            console.log(status)
            if (status == "error") {
                alert_float('danger', xhr.statusText);
            }
        });
    }

    function close_modal_preview(){
        "use strict";
        $('._project_file').modal('hide');
    }

    function delete_ic_attachment(fileInputName, id, rel_id) {
        "use strict";
        if (confirm_delete()) {
            requestGet('staff/delete_staff_attachment/' + fileInputName + '/' + id + '/' + rel_id).done(function(success) {
                if (success == 1) {
                    const isKtp = fileInputName === 'staff_ktp';
                    const attachmentContainer = isKtp ? $("#ic_pv_file") : $("#domicile_pv_file");
                    const dropzoneArea = isKtp ? $("#dropzoneDragAreaKtp") : $("#dropzoneDragAreaDomicile");
                    const attachment = attachmentContainer.find('[data-attachment-id="' + id + '"]');

                    attachment.remove();

                    // Check if there are no remaining attachments
                    if (attachmentContainer.find('.attachment-preview').length === 0) {
                        attachmentContainer.addClass('hide');
                        dropzoneArea.removeClass('hide');
                    }

                    alert_float('success', 'Attachment deleted successfully.');
                }
            }).fail(function(error) {
                alert_float('danger', error.statusText);
            });
        }
    }

    // When file is uploaded successfully - handles both KTP and domicile
    function handleFileUploadSuccess(fileType) {
        const isKtp = fileType === 'staff_ktp';
        const attachmentContainer = isKtp ? $("#ic_pv_file") : $("#domicile_pv_file");
        const dropzoneArea = isKtp ? $("#dropzoneDragAreaKtp") : $("#dropzoneDragAreaDomicile");
        
        attachmentContainer.removeClass('hide');
        dropzoneArea.addClass('hide');
    }

    function updateFileName(index) {
        const input = document.getElementById(`formal_edu_attach_${index}`);
        const textInput = document.getElementById(`formal_edu_attach_file_name_${index}`);
        textInput.value = input.files.length
            ? Array.from(input.files).map(file => file.name).join(", ")
            : "No file chosen";
    }

    // toggles overflow in section-toggle-content to allow visibility of child dropdowns when opened.
   function sectionOverflowToggle() {
      $(document).on('show.bs.dropdown', '.dropdown', function() {
         $(this).closest('.section-toggle-content').addClass('section-toggle-overflow-visible');
      }).on('hide.bs.dropdown', '.dropdown', function() {
         $(this).closest('.section-toggle-content').removeClass('section-toggle-overflow-visible');
      });
   }

   $(document).ready(function() {
      sectionOverflowToggle();
   });

   function togglePasswordVisibility(button) {
        var wrapper = button.closest(".password-input-wrapper");
        var input = wrapper.querySelector(".password-field");
        var icon = button.querySelector("i");

        if (input.type === "password") {
            input.type = "text";
            icon.classList.remove("fa-eye");
            icon.classList.add("fa-eye-slash");
        } else {
            input.type = "password";
            icon.classList.remove("fa-eye-slash");
            icon.classList.add("fa-eye");
        }
    }

</script>
</body>

</html>
