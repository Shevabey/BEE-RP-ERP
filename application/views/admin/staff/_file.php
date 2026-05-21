<div class="modal fade _project_file modal_index" tabindex="-1" role="dialog" data-toggle="modal">
    <?php
        // Ensure the file exists before proceeding
        if (!$file) {
            die("Error: File not found or invalid ID/REL_ID combination.");
        }

        // Determine the directory based on file relationship type
        $dir = '';
        switch ($file->rel_type) {
            case 'staff_ktp':
                $dir = STAFF_KTP_ATTACHMENTS_PATH;
                break;
            case 'staff_domicile':
                $dir = STAFF_DOMICILE_ATTACHMENTS_PATH;
                break;
            default:
                die("Error: Unsupported file type.");
        }

        // Construct the file system path
        $filesystemPath = $dir . $file->rel_id . '/' . $file->file_name;

        // Check if the file exists on the server
        if (!file_exists($filesystemPath)) {
            die("Error: File does not exist at path: " . $filesystemPath);
        }

        // $path = encode_file_path($filesystemPath);
        $path = $filesystemPath;
    ?>  
    <div class="modal-dialog full-screen-modal dialog_withd" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" onclick="close_modal_preview(); return false;">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title"><?php echo html_entity_decode($file->file_name); ?></h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12 border-right project_file_area">
                        <?php if (!empty($file->external) && $file->external == 'dropbox') { ?>
                            <a href="<?php echo html_entity_decode($file->external_link); ?>" target="_blank" class="btn btn-info mbot20">
                                <i class="fa fa-dropbox" aria-hidden="true"></i> <?php echo _l('open_in_dropbox'); ?>
                            </a><br />
                        <?php } ?>

                        <?php if (is_image($filesystemPath)) { ?>
                            <img src="<?php echo base_url($path); ?>" class="img img-responsive img_style">
                        <?php } elseif (!empty($file->external) && !empty($file->thumbnail_link)) { ?>
                            <img src="<?php echo optimize_dropbox_thumbnail($file->thumbnail_link); ?>" class="img img-responsive">
                        <?php } elseif (strpos($file->file_name, '.pdf') !== false) { ?>
                            <iframe src="<?php echo base_url($path); ?>" height="100%" width="100%" frameborder="0"></iframe>
                        <?php } elseif (strpos($file->file_name, '.xls') !== false || strpos($file->file_name, '.xlsx') !== false) { ?>
                            <iframe src="https://view.officeapps.live.com/op/embed.aspx?src=<?php echo base_url($path); ?>" width="100%" height="100%" frameborder="0"></iframe>
                        <?php } elseif (strpos($file->file_name, '.doc') !== false || strpos($file->file_name, '.docx') !== false) { ?>
                            <iframe src="https://view.officeapps.live.com/op/embed.aspx?src=<?php echo base_url($path); ?>" width="100%" height="100%" frameborder="0"></iframe>
                        <?php } elseif (is_html5_video($filesystemPath)) { ?>
                            <video width="100%" height="100%" src="<?php echo site_url('download/preview_video?path=' . protected_file_url_by_path($path) . '&type=' . $file->filetype); ?>" controls>
                                Your browser does not support the video tag.
                            </video>
                        <?php } elseif (is_markdown_file($filesystemPath) && $previewMarkdown = markdown_parse_preview($filesystemPath)) {
                            echo html_entity_decode($previewMarkdown);
                        } else { ?>
                            <p class="text-muted"><?php echo _l('no_preview_available_for_file'); ?></p>
                        <?php } ?>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" onclick="close_modal_preview(); return false;"><?php echo _l('close'); ?></button>
            </div>
        </div>
    </div>
</div>
<script>
(function($) {
  "use strict";
   console.log(<?php echo json_encode($file); ?>);
   var discussion_id = '<?php echo html_entity_decode($file->id); ?>';
   var discussion_user_profile_image_url = '<?php echo html_entity_decode($discussion_user_profile_image_url); ?>';
   var current_user_is_admin = '<?php echo is_admin(); ?>';
   $('body').on('shown.bs.modal', '._project_file', function() {
     var content_height = ($('body').find('._project_file .modal-content').height() - 165);
     if($('iframe').length > 0){
       $('iframe').css('height',content_height);
     }
     if(!is_mobile()){
      $('.project_file_area,.project_file_discusssions_area').css('height',content_height);
    }
   });
   $('body').find('._project_file').modal({show:true, backdrop:'static', keyboard:false});
})(jQuery);
</script>
