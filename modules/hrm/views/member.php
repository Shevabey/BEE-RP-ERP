<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php
$readonly = !((isset($_GET['mode']) && $_GET['mode'] === 'edit') || (isset($_GET['mode']) && $_GET['mode'] === 'create')); 
init_head(); 
?>

<?php echo link_tag('modules/hrm/assets/css/member.css'); ?>

<?php const indexRowdivisi = 0; ?>
<div id="wrapper" data-readonly="<?php echo $readonly ? 'true' : 'false'; ?>">
   <div class="content">
      <div class="row">
         <?php if (isset($member)) { ?>
            <div class="col-md-12">
               <div class="panel_s">
                  <div class="panel-body no-padding-bottom">
                     <?php $this->load->view('admin/staff/stats'); ?>
                  </div>
               </div>
            </div>
            <div class="member">
               <?php echo form_hidden('isedit'); ?>
               <?php echo form_hidden('memberid', $member->staffid); ?>
            </div>
         <?php } ?>
         <?php if (isset($member)) { ?>
            <div class="col-md-12">
               <?php if (total_rows(db_prefix() . 'departments', array('email' => $member->email)) > 0) { ?>
                  <div class="alert alert-danger">
                     <?= _l('staff_email_conflict') ?>
                  </div>
               <?php } ?>
               <div class="panel_s">
                  <div class="panel-body">

                     <h4 class="no-margin"><?php echo htmlspecialchars($member->firstname) . ' ' . htmlspecialchars($member->lastname); ?>
                        <?php if ($member->last_activity && $member->staffid != get_staff_user_id()) { ?>
                           <small> - <?php echo _l('last_active'); ?>:
                              <span class="text-has-action" data-toggle="tooltip" data-title="<?php echo _dt($member->last_activity); ?>">
                                 <?php echo time_ago($member->last_activity); ?>
                              </span>
                           </small>
                        <?php } ?>
                     </h4>
                  </div>
               </div>
            </div>
         <?php } ?>

         <?php echo form_open_multipart($this->uri->uri_string(), array('class' => 'staff-form', 'autocomplete' => 'on')); ?>
         <div class="col-md-<?php if (!isset($member)) { echo '10 col-md-offset-1';} else {echo '12'; } ?>" id="small-table">
            <div class="panel_s">
               <div class="panel-body">
                  <!-- TAB LIST -->
                  <ul class="tw-text-center tw-mb-6 tw-border-b tw-rounded-lg tw-flex tw-w-full tw-justify-between tw-p-2 tw-gap-2"" role="tablist">
                  
                     <?php if((isset($_GET['mode']) && ($_GET['mode'] === 'edit'))) { ?>

                        <li role="presentation" class="active tw-flex-1">
                           <a id="profile_tab" href="#tab_staff_profile" aria-controls="tab_staff_profile" role="tab" data-toggle="tab" class="tw-inline-block tw-py-2 tw-px-4 tw-font-semibold tw-w-full">
                              <?php echo _l('staff_profile_string'); ?>
                           </a>
                        </li>

                        <li role="presentation" class="tw-flex-1">
                           <a href="#staff_permissions" aria-controls="staff_permissions" role="tab" data-toggle="tab" class="tw-inline-block tw-py-2 tw-px-4 tw-font-semibold tw-w-full tab-permission">
                              <?php echo _l('staff_add_edit_permissions'); ?>
                           </a>
                        </li>

                     <?php } else if (isset($member)) { ?>
                        <li role="presentation" class="active tw-flex-1">
                           <a id="profile_tab" href="#tab_staff_profile" aria-controls="tab_staff_profile" role="tab" data-toggle="tab" class="tw-inline-block tw-py-2 tw-px-4 tw-font-semibold tw-w-full">
                              <span class="glyphicon glyphicon-user"></span>&nbsp;<?php echo _l('staff_profile_string'); ?>
                           </a>
                        </li>
                        <?php if (is_admin()) { ?>
                           <li role="presentation" class="tw-flex-1">
                              <a href="#staff_permissions" aria-controls="staff_permissions" role="tab" data-toggle="tab" class="tw-inline-block tw-py-2 tw-px-4 tw-font-semibold tw-w-full tab-permission">
                                 <span class="glyphicon glyphicon-lock"></span>&nbsp;<?php echo _l('staff_add_edit_permissions'); ?>
                              </a>
                           </li>
                        <?php } ?>

                        <li role="presentation" class="tw-flex-1">
                           <a href="#staff_contract" aria-controls="staff_contract" role="tab" data-toggle="tab" class="tw-inline-block tw-py-2 tw-px-4 tw-font-semibold tw-w-full">
                              <span class="glyphicon glyphicon-file"></span>&nbsp;<?php echo _l('staff_contract'); ?>
                           </a>
                        </li>
                        <li role="presentation" class="tw-flex-1">
                           <a href="#insurrance" aria-controls="insurrance" role="tab" data-toggle="tab" class="tw-inline-block tw-py-2 tw-px-4 tw-font-semibold tw-w-full">
                              <i class="fa fa-medkit hrm-fontsize15"></i>&nbsp;<?php echo _l('insurrance'); ?>
                           </a>
                        </li>
                        
                        <li role="presentation" class="tw-flex-1">
                           <a href="#attachments" aria-controls="attachments" role="tab" data-toggle="tab" class="tw-inline-block tw-py-2 tw-px-4 tw-font-semibold tw-w-full">
                              <span class="fa fa-link"></span>&nbsp;<?php echo _l('attachments'); ?>
                           </a>
                        </li>
                        
                        <li role="presentation" class="tw-flex-1">
                           <a href="#tab_onboarding" aria-controls="tab_onboarding" role="tab" data-toggle="tab" class="tw-inline-block tw-py-2 tw-px-4 tw-font-semibold tw-w-full">
                              <span class="glyphicon glyphicon-ok-circle"></span>&nbsp;<?php echo _l('onboarding'); ?>
                           </a>
                        </li>
                        
                     <?php } else { ?>

                        <li role="presentation" class="active tw-flex-1">
                           <a id="profile_tab" href="#tab_staff_profile" aria-controls="tab_staff_profile" role="tab" data-toggle="tab" class="tw-inline-block tw-py-2 tw-px-4 tw-font-semibold tw-w-full">
                              <?php echo _l('staff_profile_string'); ?>
                           </a>
                        </li>

                        <li role="presentation" class="tw-flex-1">
                           <a href="#staff_permissions" aria-controls="staff_permissions" role="tab" data-toggle="tab" class="tw-inline-block tw-py-2 tw-px-4 tw-font-semibold tw-w-full tab-permission">
                              <?php echo _l('staff_add_edit_permissions'); ?>
                           </a>
                        </li>
                     <?php } ?>
                  </ul>
                  
                  <!-- TAB CONTENT -->
                  <div class="tab-content">
                     <div role="tabpanel" class="tab-pane active" id="tab_staff_profile">
                        <?php if (total_rows(db_prefix() . 'emailtemplates', array('slug' => 'two-factor-authentication', 'active' => 0)) == 0) { ?>
                        <?php 
                        $hasMember = isset($member);
                        $mode = $_GET['mode'] ?? '';

                        if ($hasMember) {
                           if ($_GET['mode'] === 'edit') {
                              $headerText = _l('edit_staff');
                              $description = 'Edit and manage staff details';
                           } else {
                              $headerText = 'View Staff';
                              $description = 'Browse and manage staff details';
                           }
                        } else {
                           $headerText = _l('new_staff');
                           $description = 'Create and manage staff details';                          
                        }
                        ?>
                        <div class="panel-body tw-px-6 tw-mx-auto tw-max-w-5xl">
                           <div class="tw-flex tw-items-center tw-justify-between">
                              <h4 class="no-margin tw-text-2xl tw-font-semibold">
                                    <?php echo $headerText; ?>
                              </h4>
                           </div>
                           <p class="tw-text-sm">
                              <?php echo $description; ?>
                           </p>
                        </div>

                        <div class="toggle-section">
                           <div class="checkbox checkbox-primary tw-flex tw-justify-between">
                              <div class="tw-flex tw-flex-col">
                                 <label for="two_factor_auth_enabled">
                                    <i class="fa fa-question-circle" data-toggle="tooltip" data-title="<?php echo _l('two_factor_authentication_info'); ?>"></i>
                                    <?php echo _l('enable_two_factor_authentication'); ?>
                                 </label>
                                 <p class="tw-text-xs tw-font-extralight tw-text-neutral-500"><?= _l('email_verification_toggle') ?></p>
                              </div>
                              <div class="tw-flex tw-items-center">
                                 <label class="toggle-container">
                                    <input  type="checkbox" value="1" name="two_factor_auth_enabled" id="two_factor_auth_enabled"<?php if (isset($member) && $member->two_factor_auth_enabled == 1) {echo ' checked';} ?>
                                    class="toggle-input">
                                    <div class="toggle-switch"></div>
                                 </label>
                              </div>
                           </div>
                           <?php } ?>
                        
   
                           <?php if (is_admin() || hrm_permissions('hrm', '', 'edit')) { ?>
                              <div class="is-not-staff<?php if (isset($member) && $member->admin == 1) {echo ' hide'; } ?>">
                                 <div class="checkbox checkbox-primary tw-flex tw-justify-between">
                                    <?php
                                    $checked = '';
                                    if (isset($member)) {
                                       if ($member->is_not_staff == 1) {
                                          $checked = ' checked';
                                       }
                                    }
                                    ?>
                                    <div class="tw-flex tw-flex-col">
                                       <label for="is_not_staff"><?php echo _l('is_not_staff_member'); ?></label>
                                       <p class="tw-text-xs tw-font-extralight tw-text-neutral-500"><?= _l('staff_status_toggle') ?></p>
                                    </div>
                                    <div class="tw-flex tw-items-center">
                                       <label class="toggle-container">
                                          <input type="checkbox" value="1" name="is_not_staff" id="is_not_staff" <?php echo htmlspecialchars($checked); ?> class="toggle-input">
                                          <div class="toggle-switch"></div>
                                       </label>
                                    </div>
                                 </div>
                              </div>
                           <?php } ?>
                        </div>

                        <!-- FORM SECTION BEGIN -->
                        <!-- defaut empty values -->
                        <input  type="text" class="fake-autofill-field" name="fakeusernameremembered" value='' tabindex="-1"/>
                        <input  type="password" class="fake-autofill-field" name="fakepasswordremembered" value='' tabindex="-1"/>
                        <!-- <input  type="password" class="fake-autofill-field" name="password" value='' tabindex="-1"/> -->

                        <div class="hrm-form-section-container">
                           <div id="ic_file_data"></div>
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
                                    <?php if ((isset($member) && $member->profile_image == NULL) || !isset($member)) { ?>
                                    <div class="form-group">
                                       <label for="profile_image" class="profile-image"><?php echo _l('hrm_staff_edit_profile_image'); ?></label>
                                       <?php echo render_profile_image_input(); ?>
                                    </div>
                                    <?php } ?>

                                    <!-- PROFILE IMAGE -->
                                    <?php if (isset($member) && $member->profile_image != NULL) { ?>
                                       <div class="form-group">
                                          <div class="row">
                                             <div class="col-md-9">
                                                <?php echo staff_profile_image($member->staffid, array('img', 'img-responsive', 'staff-profile-image-thumb'), 'thumb'); ?>
                                             </div>
                                             <div class="col-md-3 text-right">
                                                <a href="<?php echo admin_url('staff/remove_staff_profile_image/' . $member->staffid); ?>"><i class="fa fa-remove"></i></a>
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
                                             <label for="email" class="control-label"><?= _l('informasi_pribadi_email')?></label>
                                             <input type="email" id="email" name="email" class="form-control" autocomplete="off" placeholder="<?php echo _l('ph_email_pribadi') ?>" value="<?php echo htmlspecialchars($value); ?>" 
                                             <?php if (!is_admin() && !hrm_permissions('hrm', '', 'edit')) { 'disabled';}  ?>>
                                          </div>
                                       </div>
                                       <!-- NAME -->
                                       <?php $value = (isset($member) ? $member->firstname : ''); ?>
                                       <?php $attrs = (isset($member) ? array() : array('autofocus' => true)); ?>
                                       <div class="col-md-6">
                                          <?php echo render_input('firstname', 'hrm_full_name', $value, 'text',['placeholder' => _l('ph_nama_lengkap')]); ?>
                                       </div>
                                    </div>
                                    <div class="row">
                                       <!-- PHONENUMBER -->
                                       <div class="col-md-6">
                                          <?php $value = (isset($member) ? $member->phonenumber : ''); ?>
                                          <?php echo render_input('phonenumber', 'staff_add_edit_current_mobile_phone_number', $value, 'text', ['id' => 'current_mobile_phone_number', 'placeholder' => _l('ph_telepon_selular')],); ?>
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
                                          echo render_input('birthplace', 'hrm_birthplace', $birthplace, 'text', ['placeholder'=>_l('ph_tempat_lahir')]); ?>
                                       </div>
                                       <!-- BIRTH DAY -->
                                       <div class="col-md-6">
                                          <?php
                                          $birthday = (isset($member) ? $member->birthday : '');
                                          echo render_date_input('birthday', 'hrm_birthday', _d($birthday),['placeholder' => _l('ph_tanggal')]); ?>
                                       </div>
                                    </div>
                                    <div class="row">
                                       <!-- HR_CODE -->
                                       <div class="col-md-6">
                                          <?php
                                          $hr_codes = (isset($member) ? $member->staff_identifi : '');
                                          echo render_input('staff_identifi', 'hrm_hr_code', $hr_codes,'text',['maxlength' => '8', 'disabled'=>true,'placeholder'=>_l('ph_pn')])
                                          ?>
                                       </div>
                                       <!-- NO KK -->
                                       <div class="col-md-6">
                                          <?php
                                          $no_kk = (isset($member) ? $member->no_kk : '');
                                          echo render_input('no_kk', 'no_kk', $no_kk, 'text',['placeholder'=>_l('ph_no_kk')] ); ?>
                                       </div>
                                    </div>
         
                                    <div class="row">
                                       <!-- NPWP -->
                                       <div class="col-md-6">
                                          <?php
                                          $Personal_tax_code = (isset($member) ? $member->Personal_tax_code : '');
                                          echo render_input('Personal_tax_code', 'Personal_tax_code', $Personal_tax_code, 'text',['placeholder' => _l('ph_npwp')]); ?>
                                       </div>
                                       <!-- NO REKENING -->
                                       <div class="col-md-6">
                                          <?php
                                          $account_number = (isset($member) ? $member->account_number : '');
                                          echo render_input('account_number', 'hrm_account_number', $account_number, 'text', ['placeholder' =>_l('ph_no_rekening')]); ?>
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
                                             ['data-width' => '100%','data-none-selected-text' => _l('ph_status_pernikahan')],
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
                                          $home_attachment = isset($member) ? $member->ktp_attachment : '';
                                          
                                       ?>
                                    <div class="row">
                                       <div class="col-md-6">
                                          <?php
                                             echo render_select('home_province', $provincies ,['id', 'province_name'],'hrm_home_province', $home_province, ['data-width' => '100%', 'data-none-selected-text' => _l('ph_provinsi')]);
                                          ?>
                                       </div>
                                       <div class="col-md-6">
                                          <div id="existing_home_regency_data" existing-home-regency="<?php echo $home_regency; ?>" class="hidden"></div>
                                          <?php
                                             echo render_select('home_regency',[],['id', 'name'],'hrm_home_regency', $home_regency , ['data-width' => '100%', 'data-none-selected-text' => _l('ph_kabupaten_kota')]);
                                          ?>
                                       </div>
                                    </div>
                                    <div class="row">
                                       <div class="col-md-6">
                                          <div id="existing_home_district_data" existing-home-district="<?php echo $home_distric; ?>" class="hidden"></div>
                                          <?php
                                                echo render_select('home_distric',[],['id', 'name'],'hrm_home_distric', $home_distric, ['data-width' => '100%', 'data-none-selected-text' => _l('ph_kecamatan')]);
                                          ?>
                                       </div>
                                       <div class="col-md-6">
                                       <div id="existing_home_village_data" existing-home-village="<?php echo $home_village; ?>" class="hidden"></div>
                                          <?php
                                                echo render_select('home_village',[],['id', 'name'],'hrm_home_village', $home_village, ['data-width' => '100%', 'data-none-selected-text' => _l('ph_kelurahan')]);
                                          ?>
                                       </div>
                                    </div>
         
                                    <div class="row">
                                       <div class="col-md-6">
                                          <?php
                                                // echo render_select('home_postal_code',[],['id', 'name'],'hrm_home_postal_code', isset($member) ? $member->home_postal_code : '', ['data-width' => '100%']);
                                                echo render_input('home_postal_code','hrm_home_postal_code', isset($member) ? $member->home_postal_code : '', 'text', ['data-width' => '100%','maxlength' => '5', 'placeholder'=> _l('ph_kode_pos')]);
                                          ?>
                                       </div>
                                       <div class="col-md-6">
                                          <?php
                                          $home_town = (isset($member) ? $member->home_town : '');
                                          echo render_input('home_town', 'home_address', $home_town, 'text', ['id' => 'home_address', 'placeholder' => _l('ph_alamat_rumah')]); ?>
                                       </div>
                                    </div>
                                    <?php 
                                       if ($home_attachment) { 
                                          ?>
                                          <div class="row mbot10">
                                             <div class="col-md-12">
                                                <?php foreach($home_attachment as $attachment) {
                                                   echo render_attachment_item($attachment, STAFF_KTP_ATTACHMENTS_PATH);
                                                } ?>
                                             </div>
                                          </div>
                                       <?php }
                                    ?>
                                    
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
                                                      <label for="current_address_is_home_address" class="font-italic">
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
                                          $current_address_attachment = isset($member) ? $member->domicile_attachment : '';
                                       ?>
                                    <div class="row">
                                       <div class="col-md-6">
                                          <?php
                                             echo render_select('current_province',$provincies,['id', 'province_name'],'hrm_current_province', $current_province, ['data-width' => '100%', 'data-none-selected-text' => _l('ph_provinsi')]);
                                          ?>
                                       </div>
                                       <div class="col-md-6">
                                       <div id="existing_current_regency_data" existing-current-regency="<?php echo $current_regency; ?>" class="hidden"></div>
                                          <?php
                                             echo render_select('current_regency',[],['id', 'name'],'hrm_current_regency',$current_regency, ['data-width' => '100%', 'data-none-selected-text' => _l('ph_kabupaten_kota')]);
                                          ?>
                                       </div>
                                    </div>
                                    <div class="row">
                                       <div class="col-md-6">
                                       <div id="existing_current_district_data" existing-current-district="<?php echo $current_distric; ?>" class="hidden"></div>
                                          <?php
                                                echo render_select('current_distric',[],['id', 'name'],'hrm_current_distric',$current_distric, ['data-width' => '100%', 'data-none-selected-text' => _l('ph_kecamatan')]);
                                          ?>
                                       </div>
                                       <div class="col-md-6">
                                       <div id="existing_current_village_data" existing-current-village="<?php echo $current_village; ?>" class="hidden"></div>
                                          <?php
                                                echo render_select('current_village',[],['id', 'name'],'hrm_current_village', $current_village, ['data-width' => '100%', 'data-none-selected-text' => _l('ph_kelurahan')]);
                                          ?>
                                       </div>
                                    </div>
         
                                    <div class="row tw-mb-4">
                                       <div class="col-md-6">
                                          <?php
                                                // echo render_select('current_postal_code',[],['id', 'name'],'hrm_current_postal_code', isset($member) ? $member->current_postal_code : '', ['data-width' => '100%']);
                                                echo render_input('current_postal_code','hrm_current_postal_code', isset($member) ? $member->current_postal_code : '', 'text', ['data-width' => '100%','maxlength' => '5', 'placeholder' => _l('ph_kode_pos')]);
                                          ?>
                                       </div>
                                       <div class="col-md-6">
                                          <?php
                                          $current_address = (isset($member) ? $member->current_address : '');
                                          echo render_input('current_address', 'hrm_current_address', $current_address, 'text', ['id' => 'current_address', 'placeholder'=>_l('ph_alamat_tinggal')]); ?>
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
                                          <?php echo render_input('telephone', 'staff_add_edit_current_telephone_number', $value, 'text', ['id' => 'current_telephone_number','placeholder'=>_l('ph_telepon_rumah')]); ?>
                                       </div>
                                       <?php 
                                          if ($current_address_attachment) { 
                                             ?>
                                                <div class="col-md-12">
                                                   <?php foreach($current_address_attachment as $attachment) {
                                                      echo render_attachment_item($attachment, STAFF_DOMICILE_ATTACHMENTS_PATH);
                                                   } ?>
                                                </div>
                                          <?php }
                                       ?>
                                    </div>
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
                                 <button type="button" class="btn btn-info" id="append_family_row_input"><?php echo _l('hrm-form-section-2-label-button'); ?></button>
                              </div>
                           </div>
                        </div>
                        <div id="family-row-template" class="hidden">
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
                                 <button type="button" class="btn btn-info" id="append_formal_education_row"><?php echo _l('hrm-form-section-3-1-label-button'); ?></button>
                              </div>
                              <div id="formal-education-template" class="hidden">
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
                                 <button type="button" class="btn btn-info" id="append_non_formal_education_row"><?php echo _l('hrm-form-section-3-2-label-button'); ?></button>
                              </div>
                              <div id="non-formal-education-template" class="hidden">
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
                                 <button type="button" class="btn btn-info" id="append_language_competency_row"><?php echo _l('hrm-form-section-3-3-label-button'); ?></button>
                              </div>
                              <div id="language-competence-template" class="hidden">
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
                                 <button type="button" class="btn btn-info" id="append_skill_row"><?php echo _l('hrm-form-section-3-4-label-button'); ?></button>
                              </div>
                              <div id="skill-template" class="hidden">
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

                        <!-- ROLE HISTORY -->
                        <div class="projects-section tw-p-4 tw-border-r-4 tw-mb-7 tw-w-full">
                           <div class="section-toggle-button">
                              <h4><strong> <?php echo _l('hrm-form-section-6-title'); ?></strong></h4>
                              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" class="toggle-icon">
                                 <path d="M9 18l6-6-6-6" />
                              </svg>
                           </div>
                           <div class="section-toggle-content">
                              <div class="projects-section">
                                 <div class="tw-flex tw-flex-col tw-py-4">
                                    <h4 class="no-margin tw-text-xl tw-font-semibold tw-mb-4"><?= _l('riwayat_jabatan_head')?></h4>
                                    <p class="tw-text-md"><?= _l('riwayat_jabatan_desc')?></p>
                                 </div>
                                 <div id="project_container" data-positions='<?php echo json_encode($positions);?>'>
                                    <?php
                                    if (isset($staff_at_projects) && !empty($staff_at_projects)) {
                                       foreach ($staff_at_projects as $index => $project) {
                                          render_project_row($index, $positions, $roles, $project,);
                                       }
                                    } else {
                                       render_project_row(0, $positions, $roles);
                                    }
                                    ?>
                                 </div>
                                 <button type="button" class="btn btn-info btn-block" id="append_project_row">
                                    <?php echo _l('hrm-form-section-6-label-button'); ?>
                                 </button>
                                 <div id="project_template" class="hidden">
                                    <?php render_project_row('__INDEX__', $positions, $roles); ?>
                                 </div>
                              </div>
                           </div>
                        </div>
                        
                        <!-- WORK PLACE -->
                        <div class="workplace-section tw-p-4 tw-border-r-4 tw-mb-7 tw-w-full">
                           <div class="section-toggle-button">
                              <h4><strong> <?php echo _l('hrm-form-section-7-title'); ?></strong></h4>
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
                                       echo render_select('workplace', $workplaces ,['id', 'name', 'workplace_address' , 'data-latitude'=>'latitude', 'data-longitude'=>'longitude', 'data-embed-link'=>'workplace_embed_src' ],'', $member->workplace, ['data-width' => '25%', 'data-none-selected-text' => _l('ph_lokasi_kerja')]);
                                    ?>
                                    <div id="map-container">
                                       <iframe id="map" src="https://www.google.com/maps?q=0,0&hl=en&z=14&output=embed" width="100%" height="450" class="no-border" allowfullscreen="" loading="lazy"></iframe>
                                    </div>
                                 </div>
                              </div>
                           </div>
                        </div>
                     <?php if (!isset($member) || (isset($_GET['mode']) && ($_GET['mode'] === 'edit'))) { ?>
                        <div class="text-right btn-toolbar-container-out">
                           <br>
                           <a href="#staff_permissions" aria-controls="staff_permissions" class="btn btn-info go-to-tab"><?= _l('go_to_permissions') ?></a>
                        </div><br>
                     <?php } ?>
                     </div>   

                     <div role="tabpanel" class="tab-pane" id="staff_permissions">
                        <?php
                        hooks()->do_action('staff_render_permissions');
                        ?>

                        <div class="panel-body tw-px-6 tw-mx-auto tw-max-w-5xl">
                           <div class="tw-flex tw-items-center tw-justify-between">
                                 <h4 class="no-margin tw-text-2xl tw-font-semibold">
                                    <?= _l('role_permissions_head') ?>
                                 </h4>
                           </div>
                           <p class="tw-text-sm">
                                 <?= _l('role_permissions_desc') ?>
                           </p>
                        </div>

                        <br/>

                        <div class="tw-p-4 tw-border-r-4 tw-mb-7 tw-w-full">
                           <?php echo render_select('role', $staff_role, array('roleid', 'name'), 'staff_add_edit_role','', ['disabled'=>true] ); ?>
                           <br />
                           <p class="bold"><?php echo _l('staff_add_edit_permissions'); ?></p>
                           <div id="permissions-container">
                              <?php
                                 // $permissionsData = [
                                 //    'funcData' => ['staff_id' => isset($member) ? $member->staffid : null],
                                 // ];
                                 // if (isset($member)) {
                                 //    $permissionsData['member'] = $member;
                                 // }
                                 // $this->load->view('admin/staff/permissions', $permissionsData);
                              ?>
                           </div>
                           <?php if(!isset($member) && total_rows(db_prefix().'emailtemplates',array('slug'=>'new-staff-created','active'=>0)) === 0){ ?>
                              <div class="checkbox checkbox-primary">
                                 <input type="checkbox" name="send_welcome_email" id="send_welcome_email" checked>
                                 <label for="send_welcome_email"><?php echo _l('staff_send_welcome_email'); ?></label>
                              </div>
                           <?php } ?>
                           <?php if (
                                       (is_admin() || has_permission('staff', '', 'create')) && isset($_GET['mode']) && $_GET['mode'] === 'create' ||
                                       (is_admin() || has_permission('staff', '', 'edit')) && isset($_GET['mode']) && $_GET['mode'] === 'edit'
                                    ) { ?>
                                 <div class="text-right btn-toolbar-container-out tw-mt-4">
                                    <button id="submit_button" type="submit" class="btn btn-info"><?php echo _l('submit'); ?></button>
                                 </div>
                           <?php } ?>
                        </div>
                        <?php echo form_close(); ?>
                     </div>

                     <?php if (isset($member)) { ?>
                     <div role="tabpanel" class="tab-pane" id="staff_contract">
                        <div class="panel-body tw-px-6 tw-mx-auto tw-max-w-5xl">
                           <div class="tw-flex tw-items-center tw-justify-between">
                                 <h4 class="no-margin tw-text-2xl tw-font-semibold">
                                    <?= _l('staff_contract_head') ?>
                                 </h4>
                           </div>
                           <p class="tw-text-sm">
                                 <?= _l('staff_contract_desc') ?>
                           </p>
                        </div>
                        <br>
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
                     <?php } ?>

                     <div role="tabpanel" class="tab-pane" id="insurrance">
                        <div class="panel-body tw-px-6 tw-mx-auto tw-max-w-5xl tw-mb-4">
                           <div class="tw-flex tw-items-center tw-justify-between">
                              <h4 class="no-margin tw-text-2xl tw-font-semibold">
                                    <?= _l('staff_insurance_head') ?>
                              </h4>
                           </div>
                           <p class="tw-text-sm">
                              <?= _l('staff_insurance_desc') ?>
                           </p>
                        </div>
                        
                        <div class="insurance-grid">
                              <div class="insurance-card bpjs-kesehatan">
                                 <div class="insurance-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.42 4.58a5.4 5.4 0 0 0-7.65 0l-.77.78-.77-.78a5.4 5.4 0 0 0-7.65 0C1.46 6.7 1.33 10.28 4 13l8 8 8-8c2.67-2.72 2.54-6.3.42-8.42z"></path></svg>
                                 </div>
                                 <div class="insurance-content">
                                    <h3 class="insurance-type"><?php echo _l('bpjs_kesehatan') ?></h3>
                                    <span class="insurance-number"><?php echo htmlspecialchars(isset($insurances[0]) ? $insurances[0]['bpjs_kesehatan'] : ''); ?></span>
                                 </div>
                              </div>
                              
                              <div class="insurance-card bpjs-ketenagakerjaan">
                                 <div class="insurance-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 7h-4V4c0-1.1-.9-2-2-2h-4c-1.1 0-2 .9-2 2v3H4c-1.1 0-2 .9-2 2v11c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V9c0-1.1-.9-2-2-2zM9 4h6v3H9V4zm11 16H4V9h16v11z"></path><path d="M12 11h4v4h-4z"></path></svg>
                                 </div>
                                 <div class="insurance-content">
                                    <h3 class="insurance-type"><?php echo _l('bpjs_ketenagakerjaan') ?></h3>
                                    <span class="insurance-number"><?php echo htmlspecialchars(isset($insurances[0]) ? $insurances[0]['bpjs_ketenagakerjaan'] : ''); ?></span>
                                 </div>
                              </div>
                              
                              <div class="insurance-card jaminan-pensiun">
                                 <div class="insurance-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 2h8a2 2 0 0 1 2 2v2h2a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V8c0-1.1.9-2 2-2h2V4c0-1.1.9-2 2-2zm0 2v2h8V4H8zm-4 4v12h16V8h-2v2H6V8H4z"></path><path d="M12 12v6"></path><path d="M15 15h-6"></path></svg>
                                 </div>
                                 <div class="insurance-content">
                                    <h3 class="insurance-type"><?php echo _l('jaminan_pensiun') ?></h3>
                                    <span class="insurance-number"><?php echo htmlspecialchars(isset($insurances[0]) ? $insurances[0]['jaminan_pensiun'] : ''); ?></span>
                                 </div>
                              </div>
                              
                              <div class="insurance-card private-insurance">
                                 <div class="insurance-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                                 </div>
                                 <div class="insurance-content">
                                    <h3 class="insurance-type"><?php echo _l('private_insurance') ?></h3>
                                    <span class="insurance-number"><?php echo htmlspecialchars(isset($insurances[0]) ? $insurances[0]['private_insurance'] : ''); ?></span>
                                 </div>
                              </div>
                        </div>
                     </div>

                     <div role="tabpanel" class="tab-pane" id="timekeeping">
                        <?php echo _l('timekeeping') ?>
                     </div>

                     <div role="tabpanel" class="tab-pane" id="attachments">
                        <!-- contract_file embed -->
                        <div class="panel-body tw-px-6 tw-mx-auto tw-max-w-5xl">
                           <div class="tw-flex tw-items-center tw-justify-between">
                                 <h4 class="no-margin tw-text-2xl tw-font-semibold">
                                    <?= _l('staff_contract_attachment_head') ?>
                                 </h4>
                           </div>
                           <p class="tw-text-sm">
                              <?= _l('staff_contract_attachment_desc') ?>
                           </p>
                        </div>
                        <br>
                        <div class="col-md-12">
                           <div class="row tw-mb-4">
                              <div class="col-md-6">
                                 <label for="attachment" class="control-label"><?php echo _l('nda'); ?></label>
                                 <?php
                                 $nda = isset($hrm_contract) ? array_filter($hrm_contract, fn($doc) => isset($doc['file_name']) && strpos($doc['file_name'], 'nda_') === 0) : [];
                                 if (!empty($nda)) {
                                    foreach ($nda as $attachment) {
                                    render_attachment_placeholder($attachment);
                                    }
                                 } else {
                                 echo render_file_placeholder('nda');
                                 } ?>
                              </div>
                              <div class="col-md-6">
                                 <label for="attachment" class="control-label"><?php echo _l('kontrak_kerja'); ?></label>
                                 <?php
                                 $kontrak_kerja = isset($hrm_contract) ? array_filter($hrm_contract, fn($doc) => isset($doc['file_name']) && strpos($doc['file_name'], 'kontrak-kerja_') === 0) : [];
                                 if (!empty($kontrak_kerja)) {
                                    foreach ($kontrak_kerja as $attachment) {
                                    render_attachment_placeholder($attachment);
                                    }
                                 } else {
                                 echo render_file_placeholder('kontrak-kerja');
                                 } ?>
                              </div>
                           </div>
                           <div class="row tw-mb-4">
                              <div class="col-md-6">
                                 <label for="attachment" class="control-label"><?php echo _l('berita_acara'); ?></label>
                                 <?php
                                 $berita_acara = isset($hrm_contract) ? array_filter($hrm_contract, fn($doc) => isset($doc['file_name']) && strpos($doc['file_name'], 'berita-acara_') === 0) : [];
                                 if (!empty($berita_acara)) {
                                    foreach ($berita_acara as $attachment) {
                                    render_attachment_placeholder($attachment);
                                    }
                                 }  else {
                                 echo render_file_placeholder('berita-acara');
                                 } ?>
                              </div>
                              <div class="col-md-6">
                                 <label for="attachment" class="control-label"><?php echo _l('pakta_integritas'); ?></label>
                                 <?php
                                 $pakta_integritas = isset($hrm_contract) ? array_filter($hrm_contract, fn($doc) => isset($doc['file_name']) && strpos($doc['file_name'], 'pakta-integritas_') === 0) : [];
                                 if (!empty($pakta_integritas)) {
                                    foreach ($pakta_integritas as $attachment) {
                                    render_attachment_placeholder($attachment);
                                    }
                                 }  else {
                                 echo render_file_placeholder('pakta-integritas');
                                 } ?>
                              </div>
                           </div>
                           <div class="row tw-mb-4">
                              <div class="col-md-6">
                                 <label for="attachment" class="control-label"><?php echo _l('panduan_orientasi'); ?></label>
                                 <?php
                                 $panduan_orientasi = isset($hrm_contract) ? array_filter($hrm_contract, fn($doc) => isset($doc['file_name']) && strpos($doc['file_name'], 'panduan-orientasi_') === 0) : [];
                                 if (!empty($panduan_orientasi)) {
                                    foreach ($panduan_orientasi as $attachment) {
                                    render_attachment_placeholder($attachment);
                                    }
                                 }  else {
                                 echo render_file_placeholder('panduan-orientasi');
                                 } ?>
                              </div>
                              <div class="col-md-6">
                                 <label for="attachment" class="control-label"><?php echo _l('formulir_lamaran'); ?></label>
                                 <?php
                                 $formulir_lamaran = isset($hrm_contract) ? array_filter($hrm_contract, fn($doc) => isset($doc['file_name']) && strpos($doc['file_name'], 'formulir-lamaran_') === 0) : [];
                                 if (!empty($formulir_lamaran)) {
                                    foreach ($formulir_lamaran as $attachment) {
                                    render_attachment_placeholder($attachment);
                                    }
                                 }  else {
                                 echo render_file_placeholder('formulir-lamaran');
                                 } ?>
                              </div>
                           </div>
                           <div class="row tw-mb-4">
                              <div class="col-md-6">
                                 <label for="attachment" class="control-label"><?php echo _l('surat_tugas'); ?></label>
                                 <?php
                                 $surat_tugas = isset($hrm_contract) ? array_filter($hrm_contract, fn($doc) => isset($doc['file_name']) && strpos($doc['file_name'], 'surat-tugas_') === 0) : [];
                                 if (!empty($surat_tugas)) {
                                    foreach ($surat_tugas as $attachment) {
                                    render_attachment_placeholder($attachment);
                                    }
                                 }  else {
                                 echo render_file_placeholder('surat-tugas');
                                 } ?>
                              </div>
                              <div class="col-md-6">
                                 <label for="attachment" class="control-label"><?php echo _l('cv'); ?></label>
                                 <?php
                                 $cv = isset($hrm_contract) ? array_filter($hrm_contract, fn($doc) => isset($doc['file_name']) && strpos($doc['file_name'], 'cv_') === 0) : [];
                                 if (!empty($cv)) {
                                    foreach ($cv as $attachment) {
                                    render_attachment_placeholder($attachment);
                                    }
                                 }  else {
                                 echo render_file_placeholder('cv');
                                 } ?>
                              </div>
                           </div>
                           <div class="row tw-mb-4">
                              <div class="col-md-6">
                                 <label for="attachment" class="control-label"><?php echo _l('sk_promosi_perpindahan'); ?></label>
                                 <?php
                                 $sk_promosi_perpindahan = isset($hrm_contract) ? array_filter($hrm_contract, fn($doc) => isset($doc['file_name']) && strpos($doc['file_name'], 'sk-promosi-perpindahan_') === 0) : [];
                                 if (!empty($sk_promosi_perpindahan)) {
                                    foreach ($sk_promosi_perpindahan as $attachment) {
                                    render_attachment_placeholder($attachment);
                                    }
                                 }  else {
                                 echo render_file_placeholder('sk-promosi-perpindahan');
                                 } ?>
                              </div>
                           </div>
                        </div>
                     </div>  
                     
                     <div role="tabpanel" class="tab-pane" id="tab_onboarding">
                        <div class="panel-body tw-px-6 tw-mx-auto tw-max-w-5xl">
                           <div class="tw-flex tw-items-center tw-justify-between">
                                 <h4 class="no-margin tw-text-2xl tw-font-semibold">
                                    <?= _l('staff_onboarding_head') ?>      
                                 </h4>
                           </div>
                           <p class="tw-text-sm">
                              <?= _l('staff_onboarding_desc') ?>
                           </p>
                        </div>
                        <br>
                        <div class="panel panel-default">
                              <div class="panel-body">
                                 <div class="progress">
                                    <div 
                                       class="progress-bar" 
                                       role="progressbar" 
                                       aria-valuemin="0" 
                                       aria-valuemax="100"
                                       id="onboarding-progress"
                                    >
                                       <span class="sr-only">0% <?= _l('onboard_complete') ?></span>
                                    </div>
                                 </div>
                                 <span 
                                    class="label label-info" 
                                    id="progress-label">
                                    0% <?= _l('onboard_complete') ?>
                                 </span>
                              </div>
                              <div class="table-responsive">
                                 <table class="table table-bordered roles no-margin">
                                    <thead>
                                          <tr>
                                          <th style="display:flex;justify-content:center;font-weight:bold"><?= _l('onboard_items') ?></th>
                                             <th style="text-align:center;font-weight:bold"><?= _l('onboard_status') ?></th>
                                          </tr>
                                    </thead>
                                    <tbody>
                                          <?php
                                          $onboarding_items = get_available_onboarding_items();
                                          foreach ($onboarding_items as $key => $item) {
                                             // Check if this item exists in contract_onboards and has status "completed"
                                             $checked = '';
                                             if (isset($contract_onboards) && 
                                                isset($contract_onboards[$key]) && 
                                                $contract_onboards[$key] === 'completed') {
                                                $checked = ' checked ';
                                             }
                                          ?>
                                          <tr data-name="<?= e($key) ?>">
                                             <td class="tw-relative">
                                                <label 
                                                for="onboard_<?= e($key) ?>"
                                                class="tw-w-full tw-block override-checkbox-label"
                                                >
                                                <b><?= e($item['name']) ?></b>
                                                </label>
                                             </td>
                                             <td>
                                                <div class="tw-ml-2 tw-text-center">
                                                      <div class="checkbox last:tw-mb-0">
                                                         <input 
                                                            type="hidden" 
                                                            name="contract_onboards[<?= e($key) ?>]" 
                                                            value="pending"
                                                         >
                                                         <input 
                                                            type="checkbox"
                                                            <?= $checked ?>
                                                            class="onboarding-status"
                                                            id="onboard_<?= e($key) ?>"
                                                            name="contract_onboards[<?= e($key) ?>]"
                                                            value="completed"
                                                         >
                                                         <label 
                                                            for="onboard_<?= e($key) ?>" 
                                                            class="tw-w-full override-checkbox-label"
                                                         >
                                                         </label>
                                                      </div>
                                                </div>
                                             </td>
                                          </tr>
                                          <?php } ?>
                                    </tbody>
                                 </table>
                              </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
   <div class="btn-bottom-pusher"></div>
</div>
<?php init_tail(); ?>


<!-- modal to display -->
<div class="modal fade" id="contract_dates_modal" tabindex="-1" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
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



<!-- render function || CONSIDER TO MOVE ALL CODE BELOW INTO ANOTHER FILE -->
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
         <?php echo render_input('gpa[' . $index . ']', 'hrm_education_gpk', $gpk, 'text', ['placeholder'=>_l('ph_nilai_ipk')]); ?>
      </div>

      <?php if ($index > 0) { ?>
         <div class="col-md-12 tw-flex tw-justify-end">
            <button type="button" class="btn remove-formal-education-row tw-mb-3 tw-flex tw-items-center tw-justify-center tw-p-0 tw-h-10 tw-w-10">
               <i class="fa-solid fa-trash-can fa-lg" id="icon-red"></i>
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

      <div class="col-md-4">
         <?php echo render_date_input('nfe_event_date[' . $index . ']', 'hrm_education_non_formal_date', _d($date), ['placeholder' => _l('ph_tanggal')]); ?>
      </div>

      <div class="col-md-4">
         <?php echo render_input('nfe_note[' . $index . ']', 'hrm_education_non_formal_infor', $info, 'text', ['placeholder' => _l('ph_keterangan')]); ?>
      </div>

      <?php if ($index > 0) { ?>
         <div class="col-md-12 tw-flex tw-justify-end">
            <button type="button" class="btn remove-non-formal-education-row tw-mb-3 tw-flex tw-items-center tw-justify-center tw-p-0 tw-h-10 tw-w-10">
               <i class="fa-solid fa-trash-can fa-lg" id="icon-red"></i>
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
      <?php echo render_input('ref_phone_number[' . $index . ']', 'hrm_reference_phone_number', $phone, 'text',['placeholder' => _l('ph_telepon_selular')]); ?>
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
         <?php echo render_input('ec_phone_number[' . $index . ']', 'hrm_emergency_contact_phone_number', $phone, 'text', ['placeholder' => _l('ph_telepon_selular')]); ?>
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

// RENDER PROJECT ROW HTML ELEMENTS
function render_project_row($index, $positions, $roles,  $project = null)
{
   $id                     = isset($project) ? $project['project_id'] : null;
   $position               = isset($project) ? $project['position_id'] : '';
   $role                   = isset($project) ? $project['role_id'] : '';
   $position_start_date    = isset($project) ? $project['position_start_date'] : '';
   $position_end_date      = isset($project) ? $project['position_end_date'] : '';
   $as_project             = isset($project) ? $project['as_project'] : '';
?>
   <div class="project-row" data-row-index="<?php echo $index; ?>">
      <?php if ($index > 0) { ?>
         <hr class="dashed-divider" />
      <?php } ?>
      <input type="hidden" name="project_id[<?php echo $index; ?>]" value="<?php echo $id; ?>">
      <div class="row">
         <div class="col-md-6">
            <?php
            echo render_select(
               'position_id[' . $index . ']',
               $positions,
               ['position_id', 'position_name'],
               'hrm_project_position',
               $position,
               ['data-width' => '100%', 'class' => 'project-position', 'data-none-selected-text' => _l('ph_divisi')],
               [],
               '',
               '',
               true
            );
            ?>
         </div>
         <div class="col-md-6">
         <div id="existingRoleData_<?php echo $index; ?>" existing-role="<?php echo $role; ?>" class="hidden"></div>
            <?php
            echo render_select(
               'role_id[' . $index . ']',
               $roles,
               ['roleid', 'name'],
               'hrm_project_role',
               $role,
               ['data-width' => '100%', 'class' => 'project-role', 'data-none-selected-text' => _l('ph_jabatan_select'), ],
            );
            ?>
         </div>
      </div>
      <div class="row">
         <div class="col-md-6">
            <?php echo render_date_input('position_start_date[' . $index . ']', 'hrm_staff_position_start_date', _d($position_start_date), ['placeholder' => _l('ph_tanggal')] ); ?>
         </div>
         <div class="col-md-6">
            <?php echo render_date_input('position_end_date[' . $index . ']', 'hrm_staff_position_end_date', _d($position_end_date), ['placeholder' => _l('ph_tanggal')]); ?>
         </div>
         <!-- <div class="col-md-4"> Tipe Pekerja removed per requirement
            <?php
            echo render_select(
               'as_project[' . $index . ']',
               [
                  ['id' => 'no', 'name' => _l('hrm_dropdown_as_non_project')],
                  ['id' => 'yes', 'name' => _l('hrm_dropdown_as_project')],
                  ['id' => 'outsourcing_internal', 'name' => _l('hrm_dropdown_as_outsourcing_internal')],
                  ['id' => 'outsourcing_external', 'name' => _l('hrm_dropdown_as_outsourcing_external')],
               ],
               ['id', 'name'],
               'hrm_as_project',
               $as_project,
               ['data-width' => '100%', 'class' => 'as-project', 'data-none-selected-text' => _l('ph_tipe_pekerja')],
               ['class' => 'col-md-3']
            );
            ?>
         </div> -->
      </div>
      <?php if ($index > 0) { ?>
         <div class="col-md-12 tw-flex tw-justify-end">
            <button type="button" class="btn remove-project-row tw-mb-3 tw-flex tw-items-center tw-justify-center tw-p-0 tw-h-10 tw-w-10 ">
               <i class="fa-solid fa-trash-can fa-lg" id="icon-red"></i>
            </button>
         </div>
      <?php } ?>
   </div>
<?php }
?>

<script>
   //unable all checkbox
   $("#checkbox_record *").prop('disabled', true);
   $("#add_records_received").hide();
   $("#cacel_records_received").hide();

   
   document.addEventListener('DOMContentLoaded', function() {
      const pageWrapper = document.getElementById('wrapper');
      const isReadonly = pageWrapper.getAttribute('data-readonly') === 'true';

      if (isReadonly) {
         pageWrapper.querySelectorAll('input, textarea, button, select').forEach(function(element) {
               element.setAttribute('readonly', 'readonly');
               element.setAttribute('disabled', 'disabled');
         });
      }

      var selectElement = document.getElementById('ref_relation[<?php echo $index; ?>]');
      if (selectElement) {
         toggleOtherRelationInput(selectElement, <?php echo $index; ?>);
      }
   });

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

   let validationRules = {
         firstname: 'required',
         // sex:'required',
         // birthplace:'required',
         // birthday:'required',
         // staff_identifi: {
         //    required: true,
         //    remote: {
         //       url: site_url + "admin/hrm/hr_code_exists",
         //       type: 'post',
         //       data: {
         //          staff_identifi: function() {
         //             return $('input[name="staff_identifi"]').val();
         //          },
         //          memberid: function() {
         //             return $('input[name="memberid"]').val();
         //          }
         //       }
         //    }
         // },
         // no_kk:'required',
         // Personal_tax_code:'required',
         // account_number:'required',
         email: {
            required: true,
            email: true,
            remote: {
               url: site_url + "admin/misc/staff_email_exists",
               type: 'post',
               data: {
                  email: function() {
                     return $('input[name="email"]').val();
                  },
                  memberid: function() {
                     return $('input[name="memberid"]').val();
                  }
               }
            }
         },
         // religion:'required',
         // marital_status:'required',
         // home_town:'required',
         // home_province:'required',
         // home_regency:'required',
         // home_distric:'required',
         // home_village:'required',
         // home_postal_code:'required',
         // current_address:'required',
         // current_province:'required',
         // current_regency:'required',
         // current_distric:'required',
         // current_village:'required',
         // current_postal_code:'required',
         // phonenumber:'required',
         // current_home_status:'required',

         // lastname: 'required',
         // username: 'required',
         // password: {
         //    required: {
         //       depends: function(element) {
         //          return ($('input[name="isedit"]').length == 0) ? true : false
         //       }
         //    }
         // },
      }
   
   $(function() {
      var ContractsServerParams = {
         "memberid": "[name='memberid']",
         "hrm_deparment": "input[name='hrm_deparment']",
         "hrm_staff": "select[name='staff[]']",
         "validity_start_date": "input[name='validity_start_date']",
         "validity_end_date": "input[name='validity_end_date']",
      };

      $.each($('._hidden_inputs._filters input'), function() {
         ContractsServerParams[$(this).attr('name')] = '[name="' + $(this).attr('name') + '"]';
      });

      table_contract = $('table.table-table_contract');
      initDataTable(table_contract, admin_url + 'hrm/table_contract', undefined, undefined, ContractsServerParams, <?php echo hooks()->apply_filters('contracts_table_default_order', json_encode(array(5, 'asc'))); ?>);
      
      // display permission based on selected role
      $('select[name="role"]').on('change', function() {
         var roleid = $(this).val();
         var staffId = <?php echo isset($member) ? $member->staffid : 0; ?>;
            // init_roles_permissions(roleid, true);
         $.ajax({
            url: site_url + 'hrm/updatePermissionsData',
            method: 'POST',
            data: {
               staffid: staffId,
               roleid: roleid,
            },
            success: function(responseData) {
               data = JSON.parse(responseData);
                  $('#permissions-container').html(data);
            },
            error: function(xhr, status, error) {
               console.log(xhr.responseText);
               console.error('Error:', error);
            }
         })
      });

      $('input[name="administrator"]').on('change', function() {
         var checked = $(this).prop('checked');
         var isNotStaffMember = $('.is-not-staff');
         if (checked == true) {
            isNotStaffMember.addClass('hide');
            $('.roles').find('input').prop('disabled', true).prop('checked', false);
         } else {
            isNotStaffMember.removeClass('hide');
            isNotStaffMember.find('input').prop('checked', false);
            $('.roles').find('.capability').not('[data-not-applicable="true"]').prop('disabled', false)
         }
      });

      $('#is_not_staff').on('change', function() {
         var checked = $(this).prop('checked');
         var row_permission_leads = $('tr[data-name="leads"]');
         if (checked == true) {
            row_permission_leads.addClass('hide');
            row_permission_leads.find('input').prop('checked', false);
         } else {
            row_permission_leads.removeClass('hide');
         }
      });

      // init_roles_permissions();
      
      

      appValidateForm($('.staff-form'), validationRules);
   });

   $("#update_records_received").on('click', function() {
      $("#add_records_received").show();
      $("#cacel_records_received").show();
      $("#update_records_received").hide();
      $("#checkbox_record *").prop('disabled', false);
   })

   $("#cacel_records_received").on('click', function() {
      location.reload();

   })

   $('#add_records_received').on('click', function() {
      if ($('#records_received').change()) {
         var formData = new FormData();
         formData.append("csrf_token_name", $('input[name="csrf_token_name"]').val());
         formData.append("staffid", $('input[name="memberid"]').val());
         var data = [];
         var data_record = {};
         $("input[name ='records_received']").each(function() {
            if (this.checked == true) {
               var datakey = $(this).val();
               var value = $(this).val();
               data.push({
                  datakey,
                  value
               });

            } else {
               var datakey = $(this).val();
               var value = '';
               data.push({
                  datakey,
                  value
               });

            }
            JSONString = JSON.stringify(data);
            formData.append("dt_record", JSONString);
         });

         $.ajax({
            url: admin_url + 'hrm/records_received',
            method: 'post',
            data: formData,
            contentType: false,
            processData: false

         }).done(function(response) {
            response = JSON.parse(response);
            if (response.message == 'Add records received success') {
               alert_float('success', response.message);
            } else {
               alert_float('warning', response.message);
            }
            $("#add_records_received").hide();
            $("#cacel_records_received").hide();
            $("#update_records_received").show();
            $("#checkbox_record *").prop('disabled', true);

         });
      }
   });

   if (typeof(hrmAttachmentDropzone) != 'undefined') {
      hrmAttachmentDropzone.destroy();
      hrmAttachmentDropzone = null;
   }
   Dropzone.autoDiscover = false;
   if ($('#hrm_attachment').length) {
      hrmAttachmentDropzone = new Dropzone("#hrm_attachment", appCreateDropzoneOptions({
         uploadMultiple: true,
         parallelUploads: 20,
         maxFiles: 20,
         paramName: 'file',
         sending: function(file, xhr, formData) {
            formData.append("staffid", $('input[name="memberid"]').val());
         },
         success: function(files, response) {
            response = JSON.parse(response);
            alert_float('success', response.message);
            var html = '';
            var data = response.data;
            if (data) {
               $("#attachment_file").empty();
               $("#attachment_file").append(data);

            }
            if (this.getUploadingFiles().length === 0 && this.getQueuedFiles().length === 0) {}
         }
      }));
   }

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
         }
      };

      const FormalEducations = {
         rowIndex: $('#formal-education-container .formal-education-row').length,

         init: function() {
            this.bindEvents();
            this.initializeExistingRows();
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
         }
      };

      const Skills = {
         rowIndex:  $('#skill-container .skill-row').length,

         init: function() {
            this.bindEvents();
            this.initializeExistingRows();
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
         }
      };

      const WorkingExperience = {
         rowIndex: $('#working-experience-container .work-experience-row').length,

         init: function() {
            this.bindEvents();
            this.initializeExistingRows();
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
         }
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
            $('#emergency-contacts-container .emergency-contact-row').each((index, row) => {
               const $row = $(row);
               $row.attr('data-row-index', index);

               ['id','name', 'relation', 'phone_number'].forEach(field => {
                  $row.find(`[name^="ec_${field}"]`)
                     .attr('name', `ec_${field}[${index}]`)
                     .attr('id', `ec_${field}[${index}]`);

                  $row.find(`[for^="ec_${field}"]`)
                     .attr('for', `ec_${field}[${index}]`);

                  $row.find(`[app-field-wrapper^="ec_${field}"]`)
                     .attr('app-field-wrapper', `ec_${field}[${index}]`);
               });
            });
         }
      };

      const Projects = {
         rowIndex: $('#project_container .project-row').length,
         
         init: function() {
               this.bindEvents();
               this.initializeExistingRows();
               this.setupValidation();
         },
         
         bindEvents: function() {
               $('#append_project_row').on('click', () => this.addNewRow());
               $('#project_container').on('click', '.remove-project-row', (e) => this.removeRow(e));
         },

         initializeExistingRows: function() {
               $('#project_container .project-row').each((index, row) => {
                  this.initializeRowComponents($(row), index);
               });
         },
         
         addNewRow: function() {
               const template = $('#project_template').html();
               const newRow = template.replace(/__INDEX__/g, this.rowIndex);
               const $newRow = $(newRow);
               
               $newRow.find('input').val('');
               $newRow.find('button.btn.dropdown-toggle.bs-placeholder.btn-default').remove();
               $('#project_container').append($newRow);
               this.initializeRowComponents($newRow, this.rowIndex);
               this.updateRowIndices();
               
               this.rowIndex++;
         },
         
         removeRow: function(event) {
            $(event.currentTarget).closest('#project_container .project-row').remove();
            this.updateRowIndices();
            this.rowIndex--;
         },
         
         initializeRowComponents: function($row, $index) {
            const $selects = $row.find('.selectpicker');
            if ($selects.length) {
                  $selects.selectpicker('refresh');
            }
            const $datePickersA = $row.find('input[name^="position_start_date"]');
            if($datePickersA.length){
               init_datepicker($datePickersA);
            }
            const $datePickersB = $row.find('input[name^="position_end_date"]');
            if($datePickersA.length){
               init_datepicker($datePickersB);
            }
            
            const $roleSelect = $row.find(`select[name^="role_id[${$index}]"]`).attr('disabled', true).selectpicker('refresh');
            const $positionSelect = $row.find(`select[name^="position_id[${$index}]"]`);
            const existingPositionId = $positionSelect.val();

            let existingRole = $row.find(`[id^="existingRoleData_${$index}"]`).attr('existing-role');

            $positionSelect.on('change', (event) => {
               const $positionId = $(event.currentTarget).val();
               if ($positionId) {   
                  $roleSelect.prop('disabled', false).selectpicker('refresh');
                  this.loadRolesByPosition($positionId, $roleSelect);
               } else {
                  $roleSelect.prop('disabled', true).val('').selectpicker('refresh');
               }
            });
            
            const pageWrapper = document.getElementById('wrapper');
            const isReadonly = pageWrapper.getAttribute('data-readonly') === 'true';
            if (existingPositionId ) {
               this.loadRolesByPosition(existingPositionId, $roleSelect, existingRole);
               if(!isReadonly){
                  $roleSelect.prop('disabled', false).selectpicker('refresh');
               }
            }
         },

         loadRolesByPosition: function(positionId, $roleSelect, selectedRoleId = '') {
            $.ajax({
                  url: admin_url + 'hrm/get_roles_by_position', 
                  method: 'POST',
                  data: { division: positionId },
                  dataType: 'json',
                  success: (response) => {
                     $roleSelect.empty().append('<option value=""></option>');
                     response.forEach(role => {
                        $roleSelect.append(`<option value="${role.roleid}" ${role.roleid === selectedRoleId ? 'selected' : ''}>${role.name}</option>`);
                     });
                     $roleSelect.selectpicker('refresh');
                  },
                  error: function() {
                     console.error('Failed to load roles for position: ' + positionId);
                  }
            });
         },
               
         updateRowIndices: function() {
            Object.keys(validationRules).forEach(key => {
               if (key.startsWith('position_id[') || key.startsWith('role_id[') || key.startsWith('position_start_date[')) {
                  delete validationRules[key];
               }
            })

            $('#project_container .project-row').each((index, row) => {
               const $row = $(row);
               $row.attr('data-row-index', index);
               
               $row.find('[name^="project_id"]').attr('name',`project_id[${index}]`);
               $row.find('[id^="existingRoleData_"]').attr('id', `existingRoleData_${index}`);

               ['position_id' , 'role_id', 'as_project', 'position_start_date', 'position_end_date'].forEach(field => {
                  $row.find(`[name^="${field}"]`)
                     .attr('name', `${field}[${index}]`)
                     .attr('id', `${field}[${index}]`);

                  $row.find(`[app-field-wrapper^="${field}"]`)
                     .attr('app-field-wrapper', `${field}[${index}]`);
                  
                  $row.find(`[for^="${field}"]`)
                     .attr('for', `${field}[${index}]`);
                  
                  if (field === 'position_id' || field === 'role_id' || field === 'as_project'){
                     $row.find(`[data-id^="${field}"]`)
                        .attr('data-id', `${field}[${index}]` )
                  }
               });
               
               $row.find('.selectpicker').selectpicker('refresh');
            });

            this.setupValidation();
         },

         setupValidation: function() {
            $('#project_container .project-row').each((index) => {
                  validationRules[`position_id[${index}]`] = 'required';
                  validationRules[`role_id[${index}]`] = 'required';
                  validationRules[`position_start_date[${index}]`] = 'required';
            });

            console.log("Validation Rules:", validationRules); 
            appValidateForm($('.staff-form'), validationRules);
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
      Projects.init();
   });

   function delete_contract_attachment(wrapper, id) {
      "use strict";
      if (confirm_delete()) {
         $.get(admin_url + 'hrm/delete_hrm_staff_attachment/' + id, function(response) {
            if (response.success == true) {
               $(wrapper).parents('.contract-attachment-wrapper').remove();
               var totalAttachmentsIndicator = $('.attachments-indicator');
               var totalAttachments = totalAttachmentsIndicator.text().trim();
               if (totalAttachments == 1) {
                  totalAttachmentsIndicator.remove();
               } else {
                  totalAttachmentsIndicator.text(totalAttachments - 1);
               }
            } else {
               alert_float('danger', response.message);
            }
         }, 'json');
      }
      return false;
   }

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

   // onboarding progress bar 
   $(document).ready(function() {
      function updateProgress() {
         var total = $('input[type="checkbox"].onboarding-status').length;
         var checked = $('input[type="checkbox"].onboarding-status:checked').length;
         var percentage = Math.round((checked / total) * 100);
         $('.progress-bar').css('width', percentage + '%').attr('aria-valuenow', percentage);
         $('#progress-label').text(percentage + '% Complete');
      }

      $('input[type="checkbox"].onboarding-status').on('change', updateProgress);

      updateProgress();
   });

   function displayFileName(type) {
      var input = document.getElementById("profile_image");
      var display = document.getElementById("profile_image_file_name");
      var fileNames = Array.from(input.files).map(file => file.name).join(", ");
      display.value = fileNames || "No file chosen";
   }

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

      // Generic function to handle all dynamic row additions
      function handleDynamicRowAdditions() {
         // Find all open toggle content sections
         const openToggleContents = document.querySelectorAll('.section-toggle-content.open');
         
         openToggleContents.forEach(toggleContent => {
            // Recalculate and set max-height for open sections
            toggleContent.style.maxHeight = `${toggleContent.scrollHeight}px`;
         });
      }

      // Watch for additions of any elements ending with "-row"
      const dynamicRowContainers = document.querySelectorAll('[class ="section-toggle-content"]');
      
      dynamicRowContainers.forEach(container => {
         const observer = new MutationObserver(handleDynamicRowAdditions);
         
         observer.observe(container, {
            childList: true,  // Watch for added or removed children
            siblingList: true,
            subtree: true     // Watch all descendants
         });
      });

      // Optional: Expose the handler globally if needed for manual triggering
      window.handleDynamicRowAdditions = handleDynamicRowAdditions;

      $('.selectpicker').selectpicker({
         container: 'body', // This helps with z-index issues
      });
   });

   function validateFormFields() {
      let isValid = true;

      for (let field in validationRules) {
         let input = document.querySelector(`[name="${field}"]`);
         let parent = input.closest(".section-toggle-content");
         if (!input) continue; // input null error handle
     
         if (!$('.staff-form').valid()) { 
               parent.classList.add("section-error");
               isValid = false;
         } else {
               input.removeAttribute("aria-invalid");
         }
      }

      document.querySelectorAll(".section-toggle-content").forEach((section) => {
         let hasErrors = section.querySelector(".has-error");
         if (!hasErrors) {
               section.classList.remove("section-error");
         }
      });

      return isValid;
   }
   
   document.addEventListener('DOMContentLoaded', function() {
      const profileTab = document.getElementById('profile_tab');
      const goToTabButton = document.querySelector('.go-to-tab');
      // gototab animation
      if (goToTabButton) {
         goToTabButton.addEventListener('click', async function(e) {
            e.preventDefault();

            let isValid = validateFormFields();

            if (!isValid) {
                  alert_float('danger', 'Please fill in all required fields.');
                  return;
            }

            switchTab(this);
         });
      }

      async function switchTab(button) {
         const latestRoleId = await fetchLatestRole();
         updateRoleSelection(latestRoleId);

         const targetId = button.getAttribute('href');
         const targetElement = document.querySelector(targetId);

         const offset = targetElement.offsetTop;

         await new Promise((resolve) => {
            window.scrollTo({
                  top: offset,
                  behavior: 'smooth'
            });

            const checkScrollComplete = () => {
                  const tolerance = 5; // 5px
                  if (Math.abs(window.scrollY - offset) <= tolerance) {
                     resolve();
                  } else {
                     requestAnimationFrame(checkScrollComplete);
                  }
            };

            requestAnimationFrame(checkScrollComplete);
         });

         await new Promise((resolve) => setTimeout(resolve, 500));

         const currentActiveTab = document.querySelector('[role="presentation"].active');
         if (currentActiveTab) {
            const currentActiveLink = currentActiveTab.querySelector('a');
            currentActiveTab.classList.remove('active');
            currentActiveLink.setAttribute('aria-expanded', 'false');
         }

         const targetTab = Array.from(document.querySelectorAll('[role="presentation"]')).find(tab => {
            const anchor = tab.querySelector('a');
            return anchor && anchor.getAttribute('href') === targetId;
         });

         if (targetTab) {
            const targetLink = targetTab.querySelector('a');
            targetTab.classList.add('active');
            targetLink.setAttribute('aria-expanded', 'true');
         }

         $(button).tab('show');
      }
   });

   document.addEventListener('DOMContentLoaded', () => {
      const permissionTabs = document.querySelectorAll('.tab-permission');

      if (permissionTabs) {
         permissionTabs.forEach((tab) => {
               tab.addEventListener('click', async function (e) {
                  e.preventDefault();
                  e.stopPropagation();
                  let isValid = validateFormFields();
                  if (!isValid) {
                     alert_float('danger', 'Please fill in all required fields.');
                     return;
                  }
        
                  const latestRoleId = await fetchLatestRole();
                  // console.log(latestRoleId)
                  if (latestRoleId) {
                     updateRoleSelection(latestRoleId);
                  }

                  const targetId = this.getAttribute('href');
                  const targetTab = document.querySelector(targetId);

                  if (targetTab) {
                     const tabEvent = new Event('click', { bubbles: true });
                     targetTab.dispatchEvent(tabEvent);
                  }

                  $(this).tab('show');
               });
         });
      }
   });

   async function fetchLatestRole() {
      const projectRows = document.querySelectorAll('.project-row');

      let latestRoleId = null;
      let latestDate = null;

      projectRows.forEach(row => {
         const roleSelect = row.querySelector('select[name^="role_id"]');
         const startDateInput = row.querySelector('input[name^="position_start_date"]');

         
         if (roleSelect && startDateInput) {
               const roleId = roleSelect.value; 
               const startDate = startDateInput.value;

               if (startDate && (!latestDate || new Date(startDate) > new Date(latestDate))) {
                  latestDate = startDate;
                  latestRoleId = roleId;
               }
         }
      });

      return latestRoleId;
   }


   function updateRoleSelection(roleId){
      const roleSelect = $('select[name="role"]');
      if (roleSelect) {
         roleSelect.selectpicker('refresh');
         roleSelect.val(roleId);
         roleSelect.trigger('change');
      }
   }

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

   //remove search bar and export from contract table
   $(document).ready(function() {
      const searchBar = $('#DataTables_Table_0_filter');
      const tableListLength = $('#DataTables_Table_0_length');
      
      if (searchBar.length && tableListLength.length) {
         searchBar.closest('.col-md-5').hide();
         tableListLength.closest('.col-md-7').hide();
      }
   });
   
   //inform the user that the required form is not filled yet
   document.addEventListener('DOMContentLoaded', function() {
      const profileTab = document.getElementById('profile_tab');
      const submitButton = document.getElementById('submit_button');
      let isProcessing  = false;

      function hasRedBorder() {
         const computedStyle = window.getComputedStyle(profileTab);
         return parseFloat(computedStyle.borderBottomWidth) > 0; // check if profile tab has a border-bottom-width
      }

      function validateFormSection() {
         for (let field in validationRules) {
               let input = document.querySelector(`[name="${field}"]`);
               let parent = input.closest(".section-toggle-content");

               if (!$('.staff-form').valid() && hasRedBorder()) {
                  parent.classList.add("section-error");
               } else {
                  parent.classList.remove("section-error");
               }
         }
      }

      const observer = new MutationObserver(() => {
         if (hasRedBorder()) {
               validateFormSection();
         } else {
               observer.disconnect();
         }
      });

      function startValidationSectionObserver() {
         observer.observe(profileTab, { attributes: true, attributeFilter: ["style"] });
      }
      
      submitButton.onclick = (e) => {
         if (isProcessing ) {
            e.preventDefault(); // Prevent multiple submissions
            return;
         }

         isProcessing = true;

         startValidationSectionObserver()

         setTimeout(() => {
            if (profileTab.classList.contains('tab-validated')) {
               alert_float('danger', 'Please fill in all required fields.');
               isProcessing = false;
               e.preventDefault();
               return;
            }

            submitButton.disabled = true;
            submitButton.innerText = 'Submitting...';
            isProcessing = false;
         }, 100); // Small delay to let validation complete
      }
   });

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

   // ensure "View Own" and "View Global" cannot be selected at the same time
   $(document).on("change", ".capability[data-can-view]", function () {
      var relatedViewOwn = $(this).closest("td").find("[data-can-view-own]");
      var viewDivision = $(this).closest("td").find("#leave_management_view_division");

      if ($(this).is(":checked")) {
         relatedViewOwn.prop("disabled", true).prop("checked", false);
         viewDivision.prop("disabled", true).prop("checked", false);
      } else {
         viewDivision.prop("disabled", false);
         relatedViewOwn.prop("disabled", false);
      }
   });

   $(document).on("change", ".capability[data-can-view-own]", function () {
      var relatedView = $(this).closest("td").find("[data-can-view]");
      var viewDivision = $(this).closest("td").find("#leave_management_view_division");

      if ($(this).is(":checked")) {
         relatedView.prop("disabled", true).prop("checked", false);
         viewDivision.prop("disabled", true).prop("checked", false);
      } else {
         viewDivision.prop("disabled", false);
         relatedView.prop("disabled", false);
      }
   });

   // also include "View Division" from leave_management
   $(document).on("change", "#leave_management_view_division", function () {
      var relatedView = $(this).closest("td").find("[data-can-view]");
      var relatedViewOwn = $(this).closest("td").find("[data-can-view-own]");

      if ($(this).is(":checked")) {
         relatedView.prop("disabled", true).prop("checked", false);
         relatedViewOwn.prop("disabled", true).prop("checked", false);
      } else {
         relatedView.prop("disabled", false);
         relatedViewOwn.prop("disabled", false);
      }
   });

   // checkbox disabled state handle for leave_management views permission
   function updateLeaveManagementCheckboxStates() {
      var viewDivision = document.getElementById("leave_management_view_division");
      var relatedView = document.getElementById("leave_management_view");
      var relatedViewOwn = document.getElementById("leave_management_view_own");

      if (viewDivision && relatedView && relatedViewOwn) {
         let checkboxes = [viewDivision, relatedView, relatedViewOwn]

         checkboxes.forEach(checkbox => {
            if (checkbox.checked) {
               checkboxes.forEach(other => {
                  if (other !== checkbox) {
                     console.log(other)
                     other.disabled = true;
                     other.checked = false;
                  }
               });
            }
         });
      }
   };

   const observer = new MutationObserver(function(mutationsList) {
      for (let mutation of mutationsList) {
         if (mutation.type === "childList") {
               if (document.querySelector("tr[data-name='leave_management']")) {
                  updateLeaveManagementCheckboxStates();
                  observer.disconnect();
               }
         }
      }
   });

   observer.observe(document.body, { childList: true, subtree: true});
   updateLeaveManagementCheckboxStates();

   // run validation in ?mode=edit page
   document.addEventListener('DOMContentLoaded', () => {
      const urlParams = new URLSearchParams(window.location.search);
      const mode = urlParams.get('mode');

      if (mode === 'edit') {
         setTimeout(() => {
            let isValid = validateFormFields();
            if (!isValid) {
               alert_float('danger', 'Please fill in all required fields.');
               return;
            }
         }, 1000)
      }
   });
   </script>
   </body>

   </html>