<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<?php
$mode = $this->input->get('mode');
// set to readonly mode if the page is accessed without 'edit' or 'add' mode
$readonly = !in_array($mode, ['edit', 'add']);
// ensure certain form remain immutable in 'edit' mode
$immutable = ($mode === 'edit');
init_head();
?>

<?= link_tag('modules/hrm/assets/css/contract.css'); ?>

<style>
  /* Custom col-md-2.4 untuk 5 kolom sama rata */
  @media (min-width: 768px) {
    .col-md-2-4 {
      width: 15rem;
      float: left;
      position: relative;
      min-height: 1px;
      padding-right: 15px;
      padding-left: 15px;

    }
  }
</style>


<div id="wrapper" data-readonly="<?= $readonly ? 'true' : 'false'; ?>">
  <div class="content">
    <div class="row">
      <?php if (isset($contracts)) { ?>
        <div class="col-md-12">
          <div class="panel_s">
          </div>
        </div>
        <div class="member">
          <?= form_hidden('isedit'); ?>
          <?= form_hidden('contractid', $contracts[0]['id_contract']); ?>
        </div>
      <?php } ?>

      <?= form_open_multipart($this->uri->uri_string(), array('class' => 'staff-form', 'autocomplete' => 'off')); ?>

      <div class="col-md-12">
        <div class="panel_s tw-p-6 tw-border-b tw-border-gray-200">
          <div class="custom-shadow">
            <?php
            $has_contract = isset($contracts);
            $header_text = $has_contract ? _l('edit_contract') : _l('new_contract');
            $description = $has_contract ? _l('contract_edit_panel_desc') : _l('contract_add_panel_desc');
            ?>
            <div class="panel-body tw-px-6 tw-mx-auto tw-max-w-5xl">
              <div class="tw-flex tw-items-center tw-justify-between">
                <h4 class="no-margin tw-text-2xl tw-font-semibold">
                  <?= $header_text; ?>
                </h4>
              </div>
              <p class="tw-text-sm">
                <?= $description; ?>
              </p>
            </div>
            <div class="panel-body">
              <!-- Contract Tab -->
              <ul class="tw-text-center tw-mb-6 tw-border-b tw-rounded-lg tw-flex tw-w-full tw-justify-between tw-p-2 tw-gap-2" role="tablist">
                <!-- Signed Information Tab -->
                <li role="presentation" class="active tw-flex-1">
                  <a
                    class="tw-inline-block tw-py-2 tw-px-4 tw-font-semibold tw-w-full"
                    href="#tab_signed_information"
                    aria-controls="tab_signed_information"
                    role="tab"
                    data-toggle="tab">
                    <span class="glyphicon glyphicon-pencil"></span>&nbsp; <?= _l('signed_information') ?>
                  </a>
                </li>

                <!-- Public Information Tab -->
                <li role="presentation" class="tw-flex-1">
                  <a
                    class="tw-inline-block tw-py-2 tw-px-4 tw-font-semibold tw-w-full"
                    href="#tab_public_information"
                    aria-controls="tab_public_information"
                    role="tab"
                    data-toggle="tab">
                    <span class="glyphicon glyphicon-file"></span>&nbsp; <?= _l('public_information') ?>
                  </a>
                </li>

                <!-- Contract Documents Tab -->
                <li role="presentation" class="tw-flex-1">
                  <a
                    class="tw-inline-block tw-py-2 tw-px-4 tw-font-semibold tw-w-full"
                    href="#tab_contract_documents"
                    aria-controls="tab_contract_documents"
                    role="tab"
                    data-toggle="tab">
                    <span class="glyphicon glyphicon-book"></span>&nbsp; <?= _l('contract_document') ?>
                  </a>
                </li>

                <!-- Onboarding Tab -->
                <li role="presentation" class="tw-flex-1">
                  <a
                    class="tw-inline-block tw-py-2 tw-px-4 tw-font-semibold tw-w-full"
                    href="#tab_onboarding"
                    aria-controls="tab_onboarding"
                    role="tab"
                    data-toggle="tab">
                    <span class="glyphicon glyphicon-ok-circle"></span>&nbsp; <?= _l('onboarding') ?>
                  </a>
                </li>
              </ul>
              <div class="tab-content">
                <!-- Start Public Information Tab -->
                <div role="tabpanel" class="tab-pane" id="tab_public_information">
                  <div class="col-md-12">
                    <div class="row">
                      <?php
                      $value = (isset($contracts) ? $contracts[0]['name_contract'] : '');
                      $attrs = (isset($contracts) ? array() : array('autofocus' => true));
                      // only displays staff without contracts
                      $all_staff = $this->staff_model->get();
                      $staff_without_contracts = $this->hrm_model->get_staff_without_contracts();

                      // merge both lists, ensuring the selected staff is included
                      if (isset($contracts)) {
                        $selected_staff_id = $contracts[0]['staff'];
                        $selected_staff = array_filter($all_staff, function ($staff) use ($selected_staff_id) {
                          return $staff['staffid'] == $selected_staff_id;
                        });

                        // add the selected staff to the dropdown list if not already present
                        $available_staff = array_merge($staff_without_contracts, $selected_staff);
                      } else {
                        $available_staff = $staff_without_contracts;
                      }

                      // remove duplicates
                      $available_staff = array_unique($available_staff, SORT_REGULAR);
                      ?>

                      <!-- staff dropdown -->
                      <div class="col-md-6 form-group mt-2">
                        <label for="staff" class="control-label"><?= _l('staff'); ?></label>
                        <select
                          data-live-search="true"
                          data-actions-box="true"
                          name="staff"
                          class="selectpicker"
                          id="staff"
                          data-width="100%"
                          data-none-selected-text="<?= _l('dropdown_non_selected_tex'); ?>"
                          data-disabled="<?= $immutable ? 'true' : 'false'; ?>">
                          <option value=""></option>
                          <?php foreach ($available_staff as $s) { ?>
                            <option value="<?= htmlspecialchars($s['staffid']); ?>"
                              <?php if (isset($contracts) && $contracts[0]['staff'] == $s['staffid']) {
                                echo 'selected';
                              } ?>>
                              <?= htmlspecialchars($s['firstname']) . ' ' . htmlspecialchars($s['lastname']); ?>
                            </option>
                          <?php } ?>
                        </select>
                      </div>
                      <!-- Hidden Input for Staff ID -->
                      <?php
                      if ($mode === 'edit') {
                        echo '<input type="hidden" name="staff" value="' . (isset($contracts) ? htmlspecialchars($contracts[0]['staff']) : '') . '" />';
                      }
                      ?>


                      <!-- contract id (contract_name is the database attribute (default))-->
                      <div class="col-md-6">
                        <label for="name_contract" class="control-label"><?= _l('name_contract'); ?></label>
                        <input
                          id="name_contract"
                          type="number" class="form-control"
                          name="name_contract"
                          value="<?php if (isset($contracts)) {
                                    echo htmlspecialchars($contracts[0]['name_contract']);
                                  } ?>">
                      </div>
                    </div>

                    <!-- Start Dynamic Contract Date and Contract Status -->
                    <div id="contract-dates-container" class="contract_dates">
                      <?php if (isset($contract_dates) && count($contract_dates) != 0) { ?>
                        <?php foreach ($contract_dates as $keydetails => $value) { ?>
                          <div id="contract-date-<?= htmlspecialchars($keydetails); ?>" class="row contract_date">
                            <div class="col-md-6 mt-3">
                              <?php
                              $start_valid = isset($value['start_valid']) ? $value['start_valid'] : '';
                              echo render_date_input('start_valid[' . $keydetails . ']', 'start_valid', _d($start_valid));
                              ?>
                            </div>
                            <div class="col-md-6 mt-3">
                              <?php
                              $end_valid = isset($value['end_valid']) ? $value['end_valid'] : '';
                              echo render_date_input('end_valid[' . $keydetails . ']', 'end_valid', _d($end_valid));
                              ?>
                            </div>
                            <div class="col-md-2-4" style="margin-bottom:20px">
                              <label for="employment_status_id[<?php echo $keydetails; ?>]" class="control-label">
                                <?php echo _l('status_employee'); ?>
                              </label>
                              <select
                                data-live-search="true"
                                data-actions-box="true"
                                name="employment_status_id[<?php echo $keydetails; ?>]"
                                class="selectpicker"
                                id="employment_status_id[<?php echo $keydetails; ?>]"
                                data-width="100%"
                                data-none-selected-text="<?php echo _l('dropdown_non_selected_tex'); ?>">
                                <option value=""></option>
                                <?php foreach ($employment_status as $status): ?>
                                  <option value="<?php echo $status['id']; ?>"
                                    <?php if (isset($value['employment_status_id']) && $value['employment_status_id'] == $status['id'])
                                      echo 'selected'; ?>>
                                    <?php echo $status['nameofcontract']; ?>
                                  </option>
                                <?php endforeach; ?>
                              </select>
                            </div>
                            <div class="col-md-2-4 ">
                              <label for="contract_status[<?php echo $keydetails; ?>]" class="control-label">
                                <?php echo _l('employment_contract'); ?>
                              </label>
                              <select
                                data-live-search="true"
                                data-actions-box="true"
                                name="contract_status[<?php echo $keydetails; ?>]"
                                class="selectpicker"
                                id="contract_status[<?php echo $keydetails; ?>]"
                                data-width="100%"
                                data-none-selected-text="<?php echo _l('dropdown_non_selected_tex'); ?>">
                                <option value=""></option>
                                <?php foreach ($employment_contract as $employee): ?>
                                  <option value="<?php echo $employee['id_contracttype']; ?>"
                                    <?php if (isset($value['contract_status']) && $value['contract_status'] == $employee['id_contracttype'])
                                      echo 'selected'; ?>>
                                    <?php echo $employee['name_contracttype']; ?>
                                  </option>
                                <?php endforeach; ?>
                              </select>
                            </div>
                            <div class="col-md-2-4">
                              <label for="type_worker_id[<?php echo $keydetails; ?>]" class="control-label">
                                <?php echo _l('type_worker'); ?>
                              </label>
                              <select
                                data-live-search="true"
                                data-actions-box="true"
                                name="type_worker_id[<?php echo $keydetails; ?>]"
                                class="selectpicker"
                                id="type_worker_id[<?php echo $keydetails; ?>]"
                                data-width="100%"
                                data-none-selected-text="<?php echo _l('dropdown_non_selected_tex'); ?>">
                                <option value=""></option>
                                <?php foreach ($typeofworker as $workertype): ?>
                                  <option value="<?php echo $workertype['id']; ?>"
                                    <?php if (isset($value['type_worker_id']) && $value['type_worker_id'] == $workertype['id'])
                                      echo 'selected'; ?>>
                                    <?php echo $workertype['tipe_pekerja']; ?>
                                  </option>
                                <?php endforeach; ?>
                              </select>
                            </div>

                            <!-- Contract Provider -->
                            <div class="col-md-2-4">
                              <label for="provider_id[<?php echo $keydetails; ?>]" class="control-label">
                                <?php echo _l('contact_provider'); ?>
                              </label>
                              <select
                                data-live-search="true"
                                data-actions-box="true"
                                name="provider_id[<?php echo $keydetails; ?>]"
                                class="selectpicker"
                                id="provider_id[<?php echo $keydetails; ?>]"
                                data-width="100%"
                                data-none-selected-text="<?php echo _l('dropdown_non_selected_tex'); ?>">
                                <option value=""></option>
                                <?php foreach ($contractprovider as $providercontract): ?>
                                  <option value="<?php echo $providercontract['id']; ?>"
                                    <?php if (isset($value['provider_id']) && $value['provider_id'] == $providercontract['id'])
                                      echo 'selected'; ?>>
                                    <?php echo $providercontract['workprovidername']; ?>
                                  </option>
                                <?php endforeach; ?>
                              </select>
                            </div>
                            <div class="col-md-1" style="margin-top: 1.5rem;">
                              <button
                                data-role="contract-date"
                                class="btn <?php echo $keydetails == 0 ? 'btn add_more_contract_date' : 'btn remove_contract_date'; ?>"
                                type="button">
                                <i name="date_button" class="fa <?php echo $keydetails == 0 ? 'fa-plus' : 'fa-minus'; ?>"></i>
                              </button>
                            </div>
                            <div class="col-md-12 form-group staff-iden-field">
                              <label for="staff_iden[<?php echo $keydetails; ?>]" class="control-label">
                                <?php echo ('PN (Personal Number)'); ?>
                              </label>
                              <input type="text"
                                class="form-control"
                                id="staff_iden[<?php echo $keydetails; ?>]"
                                value="<?php echo isset($value['staff_identifi']) ? $value['staff_identifi'] : ''; ?>"
                                readonly
                                disabled>
                              <input type="hidden"
                                name="staff_iden[<?php echo $keydetails; ?>]"
                                value="<?php echo isset($value['staff_identifi']) ? $value['staff_identifi'] : ''; ?>">
                            </div>
                          </div>
                        <?php } ?>
                      <?php } else { ?>
                        <!-- default row if there are no contract dates -->
                        <div id="contract-date-0" class="row contract_date">
                          <?php $keydetails = null; ?>
                          <div class="col-md-6 mt-3">
                            <?php
                            $start_valid = '';
                            echo render_date_input('start_valid[' . $keydetails . ']', 'start_valid', _d($start_valid)); ?>
                          </div>
                          <div class="col-md-6 mt-3">
                            <?php
                            $end_valid = '';
                            echo render_date_input('end_valid[' . $keydetails . ']', 'end_valid', _d($end_valid)); ?>
                          </div>
                          <!-- Status Employee Select -->
                          <div class="col-md-2-4" style="margin-bottom:20px">
                            <label for="employment_status_id[<?php echo $keydetails; ?>]" class="control-label">
                              <?php echo _l('status_employee'); ?>
                            </label>
                            <select
                              data-live-search="true"
                              data-actions-box="true"
                              name="employment_status_id[<?php echo $keydetails; ?>]"
                              class="selectpicker"
                              id="employment_status_id[<?php echo $keydetails; ?>]"
                              data-width="100%"
                              data-none-selected-text="<?php echo _l('dropdown_non_selected_tex'); ?>">
                              <option value=""></option>
                              <?php foreach ($employment_status as $status): ?>
                                <option value="<?php echo $status['id']; ?>"
                                  <?php if (isset($value['employment_status_id']) && $value['employment_status_id'] == $status['id'])
                                    echo 'selected'; ?>>
                                  <?php echo $status['nameofcontract']; ?>
                                </option>
                              <?php endforeach; ?>
                            </select>
                          </div>

                          <!-- Employment Contract Select -->
                          <div class="col-md-2-4">
                            <label for="contract_status[<?php echo $keydetails; ?>]" class="control-label">
                              <?php echo _l('employment_contract'); ?>
                            </label>
                            <select
                              data-live-search="true"
                              data-actions-box="true"
                              name="contract_status[<?php echo $keydetails; ?>]"
                              class="selectpicker"
                              id="contract_status[<?php echo $keydetails; ?>]"
                              data-width="100%"
                              data-none-selected-text="<?php echo _l('dropdown_non_selected_tex'); ?>">
                              <option value=""></option>
                              <?php foreach ($employment_contract as $employee): ?>
                                <option value="<?php echo $employee['id_contracttype']; ?>"
                                  <?php if (isset($value['contract_status']) && $value['contract_status'] == $employee['id_contracttype'])
                                    echo 'selected'; ?>>
                                  <?php echo $employee['name_contracttype']; ?>
                                </option>
                              <?php endforeach; ?>
                            </select>
                          </div>

                          <!-- Type of Worker -->
                          <div class="col-md-2-4">
                            <label for="type_worker_id[<?php echo $keydetails; ?>]" class="control-label">
                              <?php echo _l('type_worker'); ?>
                            </label>
                            <select
                              data-live-search="true"
                              data-actions-box="true"
                              name="type_worker_id[<?php echo $keydetails; ?>]"
                              class="selectpicker"
                              id="type_worker_id[<?php echo $keydetails; ?>]"
                              data-width="100%"
                              data-none-selected-text="<?php echo _l('dropdown_non_selected_tex'); ?>">
                              <option value=""></option>
                              <?php foreach ($typeofworker as $workertype): ?>
                                <option value="<?php echo $workertype['id']; ?>"
                                  <?php if (isset($value['type_worker_id']) && $value['type_worker_id'] == $workertype['id'])
                                    echo 'selected'; ?>>
                                  <?php echo $workertype['tipe_pekerja']; ?>
                                </option>
                              <?php endforeach; ?>
                            </select>
                          </div>

                          <!-- Contract Provider -->
                          <div class="col-md-2-4">
                            <label for="provider_id[<?php echo $keydetails; ?>]" class="control-label">
                              <?php echo _l('contact_provider'); ?>
                            </label>
                            <select
                              data-live-search="true"
                              data-actions-box="true"
                              name="provider_id[<?php echo $keydetails; ?>]"
                              class="selectpicker"
                              id="provider_id[<?php echo $keydetails; ?>]"
                              data-width="100%"
                              data-none-selected-text="<?php echo _l('dropdown_non_selected_tex'); ?>">
                              <option value=""></option>
                              <?php foreach ($contractprovider as $providercontract): ?>
                                <option value="<?php echo $providercontract['id']; ?>"
                                  <?php if (isset($value['provider_id']) && $value['provider_id'] == $providercontract['id'])
                                    echo 'selected'; ?>>
                                  <?php echo $providercontract['workprovidername']; ?>
                                </option>
                              <?php endforeach; ?>
                            </select>
                          </div>
                          <div class="col-md-1" style="margin-top: 1.5rem;">
                            <button
                              data-role="contract-date"
                              class="btn add_more_contract_date"
                              type="button">
                              <i name="date_button" class="fa fa-plus tw-text-[#5034FF]"></i>
                            </button>
                          </div>
                        </div>
                      <?php } ?>
                    </div>
                    <div>
                      <?php if (isset($contract_dates) && count($contract_dates) != 0) { ?>
                        <?php foreach ($contract_dates as $keydetails => $value) { ?>
                          <!-- <div class="col-md-12 form-group" style="margin-left:-15px;width:102%">
                            <label for="contract_status[<?php echo $keydetails; ?>]" class="control-label">
                              <?php echo ('PN (Personal Number'); ?>
                            </label>
                            <select
                              data-live-search="true"
                              data-actions-box="true"
                              name="contract_status[<?php echo $keydetails; ?>]"
                              class="selectpicker"
                              id="contract_status[<?php echo $keydetails; ?>]"
                              data-width="100%"
                              data-none-selected-text="<?php echo _l('dropdown_non_selected_tex'); ?>">
                              <option value=""></option>
                              <?php foreach ($employment_contract as $employee): ?>
                                <option value="<?php echo $employee['id_contracttype']; ?>"
                                  <?php if (isset($value['contract_status']) && $value['contract_status'] == $employee['id_contracttype'])
                                    echo 'selected'; ?>>
                                  <?php echo $employee['name_contracttype']; ?>
                                </option>
                              <?php endforeach; ?>
                            </select>
                          </div> -->
                        <?php } ?>
                        <?php } else { ?><?php } ?>

                    </div>
                    <!-- End Dynamic Contract Date and Contract Status -->

                  </div>
                </div>
                <!-- End Public Information Tab -->

                <!-- Start Signed Information Tab -->
                <div role="tabpanel" class="tab-pane active" id="tab_signed_information">
                  <div class="row">

                    <!-- sign day  -->
                    <div class="col-md-6">
                      <?php
                      $sign_day = (isset($contracts) ? $contracts[0]['sign_day'] : '');
                      echo render_date_input('sign_day', 'sign_day', _d($sign_day)); ?>
                    </div>

                    <!-- staff delegate -->
                    <div class="col-md-6">
                      <label for="staff_delegate" class="control-label"><?= _l('staff_delegate'); ?></label>
                      <select
                        data-live-search="true"
                        data-actions-box="true"
                        name="staff_delegate"
                        class="selectpicker"
                        id="staff_delegate"
                        data-width="100%"
                        data-none-selected-text="<?= _l('dropdown_non_selected_tex'); ?>">
                        <option value=""></option>
                        <?php foreach ($staff as $s) { ?>
                          <option value="<?= htmlspecialchars($s['staffid']); ?>"
                            <?php if (isset($contracts) && $contracts[0]['staff_delegate'] == $s['staffid']) {
                              echo 'selected';
                            } ?>>
                            <?= htmlspecialchars($s['firstname']) . '' . htmlspecialchars($s['lastname']); ?>
                          </option>
                        <?php } ?>
                      </select>
                    </div>
                  </div>
                </div>
                <!-- End Signed Information Tab -->

                <!-- Start Contract Document -->
                <div role="tabpanel" class="tab-pane" id="tab_contract_documents">
                  <div class="row" id="attachments">
                    <div id="contract_attachments" class="col-md-12">

                      <!-- NDA Section -->
                      <div class="row tw-mb-4">
                        <div class="col-md-6">
                          <label for="attachment" class="control-label"><?= _l('nda'); ?></label>
                          <?php
                          $nda = isset($hrm_contract) ? array_filter(
                            $hrm_contract,
                            fn($doc) => isset($doc['file_name']) && strpos(
                              $doc['file_name'],
                              'nda_'
                            ) === 0
                          ) : [];

                          if (!empty($nda)) {
                            foreach ($nda as $attachment) {
                              render_attachment($attachment);
                            }
                          } else {
                            echo render_file_input('nda');
                          }
                          ?>
                        </div>

                        <!-- Kontrak Kerja Section -->
                        <div class="col-md-6">
                          <label for="attachment" class="control-label"><?= _l('kontrak_kerja'); ?></label>
                          <?php
                          $kontrak_kerja = isset($hrm_contract) ? array_filter(
                            $hrm_contract,
                            fn($doc) => isset($doc['file_name']) && strpos(
                              $doc['file_name'],
                              'kontrak-kerja_'
                            ) === 0
                          ) : [];

                          if (!empty($kontrak_kerja)) {
                            foreach ($kontrak_kerja as $attachment) {
                              render_attachment($attachment);
                            }
                          } else {
                            echo render_file_input('kontrak-kerja');
                          }
                          ?>
                        </div>
                      </div>

                      <div class="row tw-mb-4">
                        <!-- Berita Acara Section -->
                        <div class="col-md-6">
                          <label for="attachment" class="control-label"><?= _l('berita_acara'); ?></label>
                          <?php
                          $berita_acara = isset($hrm_contract) ? array_filter(
                            $hrm_contract,
                            fn($doc) => isset($doc['file_name']) && strpos(
                              $doc['file_name'],
                              'berita-acara_'
                            ) === 0
                          ) : [];

                          if (!empty($berita_acara)) {
                            foreach ($berita_acara as $attachment) {
                              render_attachment($attachment);
                            }
                          } else {
                            echo render_file_input('berita-acara');
                          }
                          ?>
                        </div>

                        <!-- Pakta Integritas Section -->
                        <div class="col-md-6">
                          <label for="attachment" class="control-label"><?= _l('pakta_integritas'); ?></label>
                          <?php
                          $pakta_integritas = isset($hrm_contract) ? array_filter(
                            $hrm_contract,
                            fn($doc) => isset($doc['file_name']) && strpos(
                              $doc['file_name'],
                              'pakta-integritas_'
                            ) === 0
                          ) : [];

                          if (!empty($pakta_integritas)) {
                            foreach ($pakta_integritas as $attachment) {
                              render_attachment($attachment);
                            }
                          } else {
                            echo render_file_input('pakta-integritas');
                          }
                          ?>
                        </div>
                      </div>

                      <div class="row tw-mb-4">
                        <!-- Panduan Orientasi Section -->
                        <div class="col-md-6">
                          <label for="attachment" class="control-label"><?= _l('panduan_orientasi'); ?></label>
                          <?php
                          $panduan_orientasi = isset($hrm_contract) ? array_filter(
                            $hrm_contract,
                            fn($doc) => isset($doc['file_name']) && strpos(
                              $doc['file_name'],
                              'panduan-orientasi_'
                            ) === 0
                          ) : [];

                          if (!empty($panduan_orientasi)) {
                            foreach ($panduan_orientasi as $attachment) {
                              render_attachment($attachment);
                            }
                          } else {
                            echo render_file_input('panduan-orientasi');
                          }
                          ?>
                        </div>

                        <!-- Formulir Lamaran Section -->
                        <div class="col-md-6">
                          <label for="attachment" class="control-label"><?= _l('formulir_lamaran'); ?></label>
                          <?php
                          $formulir_lamaran = isset($hrm_contract) ? array_filter(
                            $hrm_contract,
                            fn($doc) => isset($doc['file_name']) && strpos(
                              $doc['file_name'],
                              'formulir-lamaran_'
                            ) === 0
                          ) : [];

                          if (!empty($formulir_lamaran)) {
                            foreach ($formulir_lamaran as $attachment) {
                              render_attachment($attachment);
                            }
                          } else {
                            echo render_file_input('formulir-lamaran');
                          }
                          ?>
                        </div>
                      </div>

                      <div class="row tw-mb-4">
                        <!-- Surat Tugas Section -->
                        <div class="col-md-6">
                          <label for="attachment" class="control-label"><?= _l('surat_tugas'); ?></label>
                          <?php
                          $surat_tugas = isset($hrm_contract) ? array_filter(
                            $hrm_contract,
                            fn($doc) => isset($doc['file_name']) && strpos(
                              $doc['file_name'],
                              'surat-tugas_'
                            ) === 0
                          ) : [];

                          if (!empty($surat_tugas)) {
                            foreach ($surat_tugas as $attachment) {
                              render_attachment($attachment);
                            }
                          } else {
                            echo render_file_input('surat-tugas');
                          }
                          ?>
                        </div>

                        <!-- CV Section -->
                        <div class="col-md-6">
                          <label for="attachment" class="control-label"><?= _l('cv'); ?></label>
                          <?php
                          $cv = isset($hrm_contract) ? array_filter(
                            $hrm_contract,
                            fn($doc) => isset($doc['file_name']) && strpos(
                              $doc['file_name'],
                              'cv_'
                            ) === 0
                          ) : [];

                          if (!empty($cv)) {
                            foreach ($cv as $attachment) {
                              render_attachment($attachment);
                            }
                          } else {
                            echo render_file_input('cv');
                          }
                          ?>
                        </div>
                      </div>
                      <div class="row tw-mb-4">
                        <!-- SK Promosi Perpindahan Section -->
                        <div class="col-md-6">
                          <label for="attachment" class="control-label"><?= _l('sk_promosi_perpindahan'); ?></label>
                          <?php
                          $sk_promosi_perpindahan = isset($hrm_contract) ? array_filter(
                            $hrm_contract,
                            fn($doc) => isset($doc['file_name']) && strpos(
                              $doc['file_name'],
                              'sk-promosi-perpindahan_'
                            ) === 0
                          ) : [];

                          if (!empty($sk_promosi_perpindahan)) {
                            foreach ($sk_promosi_perpindahan as $attachment) {
                              render_attachment($attachment);
                            }
                          } else {
                            echo render_file_input('sk-promosi-perpindahan');
                          }
                          ?>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <!-- End Contract Document -->

                <!-- Start Onboarding Tab -->
                <div role="tabpanel" class="tab-pane" id="tab_onboarding">
                  <div class="panel panel-default">
                    <div class="panel-body">
                      <div class="progress">
                        <div
                          class="progress-bar"
                          role="progressbar"
                          aria-valuemin="0"
                          aria-valuemax="100"
                          id="onboarding-progress">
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
                          // check if this item exists in contract_onboards and has status "completed"
                          $onboarding_items = get_available_onboarding_items();
                          foreach ($onboarding_items as $key => $item) {
                            $checked = '';
                            if (
                              isset($contract_onboards) &&
                              isset($contract_onboards[$key]) &&
                              $contract_onboards[$key] === 'completed'
                            ) {
                              $checked = ' checked ';
                            }
                          ?>
                            <tr data-name="<?= e($key) ?>">
                              <td class="tw-relative">
                                <label
                                  for="onboard_<?= e($key) ?>"
                                  class="tw-w-full tw-block override-checkbox-label">
                                  <b><?= e($item['name']) ?></b>
                                </label>
                              </td>
                              <td>
                                <div class="tw-ml-2 tw-text-center">
                                  <div class="checkbox last:tw-mb-0">
                                    <input
                                      type="hidden"
                                      name="contract_onboards[<?= e($key) ?>]"
                                      value="pending">
                                    <input
                                      type="checkbox"
                                      <?= $checked ?>
                                      class="onboarding-status"
                                      id="onboard_<?= e($key) ?>"
                                      name="contract_onboards[<?= e($key) ?>]"
                                      value="completed">
                                    <label
                                      for="onboard_<?= e($key) ?>"
                                      class="tw-w-full override-checkbox-label">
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
                <!-- End Onboarding Tab -->
              </div>
            </div>

          </div>
          <!-- Contract Submit Button -->
          <div class="btn-bottom-toolbar text-right btn-toolbar-container-out">
            <button
              type="submit"
              class="btn btn-info tw-px-4 tw-py-2 tw-rounded-md">
              <?php echo _l('save_contract'); ?>
            </button>
          </div>
          <?php echo form_close(); ?>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="btn-bottom-pusher"></div>
</div>
<?php init_tail(); ?>

<script type='text/javascript' src="<?php echo base_url(); ?>modules/hrm/assets/js/contract.js" defer></script>

<!-- closing tags to match the semantic after rendered in browser -->
</body>

</html>