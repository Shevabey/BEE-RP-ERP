<script>
   (function($) {
    "use strict";

      appValidateForm($('#import_form'),{file_csv:{required:true,extension: "xlsx"},source:'required',status:'required'});
      // function 

      $( "#download_file_sample" ).append( `
      <a href="${site_url}modules/hrm/uploads/file_sample/Sample_import_contract_file_en.xlsx">
        <div class="download-sample__btn">
          <svg class="download-sample__icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
              <polyline points="7 10 12 15 17 10"/>
              <line x1="12" y1="15" x2="12" y2="3"/>
          </svg>
          Download Sample
        </div>
      </a>
      ` );

  })(jQuery);

function uploadfilecsv(){
  "use strict";

    if(($("#file_csv").val() != '') && ($("#file_csv").val().split('.').pop() == 'xlsx')){
    var formData = new FormData();
    formData.append("file_csv", $('#file_csv')[0].files[0]);
    formData.append("csrf_token_name", $('input[name="csrf_token_name"]').val());
    formData.append("leads_import", $('input[name="leads_import"]').val());

    //show box loading
    var html = '';
      html += '<div class="Box">';
      html += '<span>';
      html += '<span></span>';
      html += '</span>';
      html += '</div>';
      $('#box-loading').html(html);
      $('button[id="uploadfile"]').attr( "disabled", "disabled" );

    $.ajax({ 
      url: admin_url + 'hrm/import_file_xlsx_contract', 
      method: 'post', 
      data: formData, 
      contentType: false, 
      processData: false
      
    }).done(function(response) {
      response = JSON.parse(response);

      //hide boxloading
      console.log("Box loading should appear now");
      $('#box-loading').html('');
      $('button[id="uploadfile"]').removeAttr('disabled');

      $("#file_csv").val(null);
      $("#file_csv").change();
       $(".panel-body").find("#file_upload_response").html();

      if($(".panel-body").find("#file_upload_response").html() != ''){
        $(".panel-body").find("#file_upload_response").empty();
      };


        $( "#file_upload_response" ).append( "<p><?php echo _l("_Result") ?></p><p><?php echo _l('import_line_number') ?> :"+response.total_rows+" </p>" );
   

     
        $( "#file_upload_response" ).append( "<p><?php echo _l('import_line_number_success') ?> :"+response.total_row_success+" </p>" );



        $( "#file_upload_response" ).append( "<p><?php echo _l('import_line_number_failed') ?> :"+response.total_row_false+" </p>" );


      if((response.total_row_false > 0) || (response.total_rows_data_error > 0))
      {
        $( "#file_upload_response" ).append( `
        <div class="result-btn__container">
          <a href="${site_url + response.filename}" class="result-btn-error"  ><?php echo _l('download_file_error') ?></a>
        </div>
        ` );
      }
      if(response.total_rows < 1){
        alert_float('warning', response.message);
      }
    });
    return false;
    }else if($("#file_csv").val() != ''){
      alert_float('warning', "<?php echo _l('_please_select_a_file') ?>");
    }
}
</script>