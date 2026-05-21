<?php defined('BASEPATH') or exit('No direct script access allowed'); 
?>
<?php 
  $file_header = array();
$file_header[] = _l('sign_day');
$file_header[] = _l('staff_delegate');
$file_header[] = _l('staff');
$file_header[] = _l('name_contract');
$file_header[] = _l('start_valid');
$file_header[] = _l('end_valid');
$file_header[] = 'Employment Status';
$file_header[] = 'Employment Contract';
$file_header[] = 'Type of Worker';
$file_header[] = 'Contract Provider';

 ?>

<?php init_head(); ?>

<style>
  #box-loading{
    padding:0px;
    margin:0px;
    box-sizing:border-box;
    font-family:'Poppins', sans-serif;
    perspective:800px;
    justify-content:center;
    align-items:center;
    position: fixed;
    top: 50%;
    left: 50%;
    margin: 0;
    transform: translate(-50%,-50%);
    z-index: 888;
  }
  ::selection{
    background-color:#2d98da;
    color:#fff;
  }
  .Box{
    position:relative;
    width:80px;
    height:80px;
    background-color:none;
    border-radius:50%;
    border:5px solid transparent;
    border-top:5px solid #45aaf2;
    margin:2px;
    animation:Loading 2s linear infinite;
  }
  .Box span{
    position:absolute;
    width:100%;
    height:100%;
    top:0px;
    left:0px;
    border:5px solid transparent;
    border-top:5px solid #45aaf2;
    border-radius:50%;
    margin:2px;
    animation:Loading 2s linear infinite;
  }

  @keyframes Loading{
    0%{
      transform:rotate(0deg);
    }
    100%{
      transform:rotate(360deg);
    }
  }

  .import__header {
    display: flex; 
    justify-content: space-between;
  }
  .back-link__container {
    display: flex;
    gap: 2rem;
    justify-content: center;
    align-items: center;
  }
  .back-link {
    text-decoration: none;
    color: #475569;
  }
  .back-link:focus {
    color: #475569;
  }
  .title {
    font-size: 1.5rem;
    font-weight: 600;
    margin: 0;
    color: #475569;
  }
  .download-sample__btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 16px;
    border: 1px solid rgba(0, 0, 0, 0.1);
    border-radius: 8px;
    background-color: white;
    color: #1a1a1a;
    font-size: 14px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s ease;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
  }

  .download-sample__btn:hover {
    background-color: #f8f9fa;
    border-color: rgba(0, 0, 0, 0.15);
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
  }

  .download-sample__icon {
    width: 16px;
    height: 16px;
    stroke: currentColor;
  }
  .helper-text {
    font-size: 0.875rem;
    color: #64748b;
    line-height: 1; 
  }
  .import-btn__container {
    display: flex;
    justify-content: flex-end;
    margin-bottom: 1.5rem;
  }
  .import-btn {
    color: white;
    border: none;
    padding: 0.75rem 1.5rem;
    border-radius: 0.375rem;
    font-size: 0.875rem;
    cursor: pointer;
  }

  .contract {
    background: #f97316;
  }
  .result-btn-error {
    background: #909090;
    color: white;
    border: none;
    padding: 0.5rem 1rem;
    border-radius: 0.375rem;
    font-size: 0.875rem;
    cursor: pointer;
  }
  .result-btn-error:hover  {
    background: #676879;
    color: white;
  }
  .result-btn__container {
    margin-top: 1rem;
  }
  .import-btn.contract:hover {
    background: #ea580c;
  }
  .results__container {
    border: 1px solid #e2e8f0;
    border-radius: 0.5rem;
    padding: 1rem;
    background-color: #f8fafc;
    width: 100%;
    margin-bottom: 1rem;
  }

  #file_upload_response p {
    display: flex;
    justify-content: space-between;
    border-bottom: 1px solid #e2e8f0;
    padding: 0.5rem 0;
    margin: 0;
    font-size: 0.875rem;
    color: #64748b;
  }

  #file_upload_response p strong {
    font-weight: 700;
    color: #000;
  }
  .import-form {
    background: #fff;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    width: 100%;
    margin: auto;
    margin-top: 1rem;
  }
 .import-form input[type="file"] {
    width: 100%;
    border: 2px solid #0073ea;
    border-radius: 6px;
    cursor: pointer;
    text-align: center;
  }

  .import-form input[type="file"]::-webkit-file-upload-button {
      display: none;
  }

  .import-form input[type="file"]::file-selector-button {
      display: none;
  }
  .import-form input[type="file"]:hover {
    border-color: #005bb5;
  }
</style>

<div id="wrapper">
  <div class="content">
    <div class="row">
      <div class="col-md-12">
        <div class="panel_s">
          <div class="panel-body">
            <div class="import__header">
              <div class="back-link__container">
                  <a class="back-link" href="<?php echo admin_url('hrm/contracts'); ?>" class="display-block"><i class="fa-solid fa-arrow-left fa-xl" aria-hidden="true"></i></a>
                  <span class="title">
                  Import Contracts</span>
              </div>
              <div id ="download_file_sample">
              </div>
            </div>
            <div class="import-form">
              <?php echo form_open_multipart(admin_url('accounting/import_xlsx_contract'),array('id'=>'import_form')) ;?>
              <?php echo form_hidden('leads_import','true'); ?>
              <?php echo render_input('file_csv','choose_excel_file','','file'); ?>
                <div class="supported-formats">Supported formats: XLSX</div>
            </div>
            <?php if(!isset($simulate)) { ?>
            <div class="table-responsive no-dt">
              <table class="table table-hover table-bordered">
                <thead>
                  <tr>
                    <?php
                      $total_fields = 0;
                      
                      for($i=0;$i<count($file_header);$i++){
                          ?>
                          <th class="bold">
                          <?php if($i > 1 && $i < 6){ ?>
                            <span class="text-danger">*</span> 
                          <?php } ?>
                            <?php echo html_entity_decode($file_header[$i]) ?> </th>
                          <?php 
                          ?>
                          
                          <?php

                          $total_fields++;
                      }

                    ?>

                    </tr>
                  </thead>
                  <tbody>
                    <?php for($i = 0; $i<1;$i++){
                      echo '<tr>';
                      for($x = 0; $x<count($file_header);$x++){
                        echo '<td>- </td>';
                      }
                      echo '</tr>';
                    }
                    ?>
                  </tbody>
                </table>
              </div>
              <hr>
              <?php } ?>
            
              <div class="results__container">
                <div class="form-group" id="file_upload_response"></div>
              </div>
              <div class="import-btn__container">    
                <div class="form-group">
                  <button id="uploadfile" type="button" class="import-btn contract import" onclick="return uploadfilecsv();" ><?php echo 'Import Contracts'; ?></button>
                </div>
                <?php echo form_close(); ?>
              </div>
              <div class="helper-text">
                <p>* Required fields are marked with an asterisk.</p>
                <p>Format excel file (type: text) before entering value</p>
              </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- box loading -->
<div id="box-loading"></div>
<?php init_tail(); ?>

<?php require 'modules/hrm/assets/js/import_contract_js.php';?>
</body>
</html>
