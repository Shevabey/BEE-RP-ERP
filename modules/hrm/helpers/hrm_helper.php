<?php
defined('BASEPATH') or exit('No direct script access allowed');


/**
 * Check whether column exists in a table
 * Custom function because Codeigniter is caching the tables and this is causing issues in migrations
 * @param  string $column column name to check
 * @param  string $table table name to check
 * @return boolean
 */


function get_hrm_option($name)
{
	$CI = & get_instance();
	$options = [];
    $val  = '';
    $name = trim($name);
    

    if (!isset($options[$name])) {
        // is not auto loaded
        $CI->db->select('option_val');
        $CI->db->where('option_name', $name);
        $row = $CI->db->get(db_prefix() . 'hrm_option')->row();
        if ($row) {
            $val = $row->option_val;
        }
    } else {
        $val = $options[$name];
    }

    return hooks()->apply_filters('get_hrm_option', $val, $name);
}
function row_options_exist($name){
    $CI = & get_instance();
    $i = count($CI->db->query('Select * from '.db_prefix().'hrm_option where option_name = '.$name)->result_array());
    if($i == 0){
        return 0;
    }
    if($i > 0){
        return 1;
    }
}

function handle_hrm_attachments_array($staffid, $index_name = 'attachments')
{
    $uploaded_files = [];
    $path           = HRM_MODULE_UPLOAD_FOLDER.'/'.$staffid .'/';
    $CI             = &get_instance();
    if (isset($_FILES[$index_name]['name'])
        && ($_FILES[$index_name]['name'] != '' || is_array($_FILES[$index_name]['name']) && count($_FILES[$index_name]['name']) > 0)) {
        if (!is_array($_FILES[$index_name]['name'])) {
            $_FILES[$index_name]['name']     = [$_FILES[$index_name]['name']];
            $_FILES[$index_name]['type']     = [$_FILES[$index_name]['type']];
            $_FILES[$index_name]['tmp_name'] = [$_FILES[$index_name]['tmp_name']];
            $_FILES[$index_name]['error']    = [$_FILES[$index_name]['error']];
            $_FILES[$index_name]['size']     = [$_FILES[$index_name]['size']];
        }

        _file_attachments_index_fix($index_name);
        for ($i = 0; $i < count($_FILES[$index_name]['name']); $i++) {
            // Get the temp file path
            $tmpFilePath = $_FILES[$index_name]['tmp_name'][$i];

            // Make sure we have a filepath
            if (!empty($tmpFilePath) && $tmpFilePath != '') {
                if (_perfex_upload_error($_FILES[$index_name]['error'][$i])
                    || !_upload_extension_allowed($_FILES[$index_name]['name'][$i])) {
                    continue;
                }

                _maybe_create_upload_path($path);
                $filename    = unique_filename($path, $_FILES[$index_name]['name'][$i]);
                $newFilePath = $path . $filename;

                // Upload the file into the temp dir
                if (move_uploaded_file($tmpFilePath, $newFilePath)) {
                    array_push($uploaded_files, [
                    'file_name' => $filename,
                    'filetype'  => $_FILES[$index_name]['type'][$i],
                    ]);
                    if (is_image($newFilePath)) {
                        create_img_thumb($path, $filename);
                    }
                }
            }
        }
    }

    if (count($uploaded_files) > 0) {
        return $uploaded_files;
    }

    return false;
}
function render_hrm_yes_no_option($option_value, $label, $tooltip = '', $replace_yes_text = '', $replace_no_text = '', $replace_1 = '', $replace_0 = '')
{
    ob_start(); ?>
    <div class="form-group">
        <label for="<?php echo htmlspecialchars($option_value); ?>" class="control-label clearfix">
            <?php echo($tooltip != '' ? '<i class="fa fa-question-circle" data-toggle="tooltip" data-title="' . _l($tooltip, '', false) . '"></i> ': '') . _l($label, '', false); ?>
        </label>
        <div class="radio radio-primary radio-inline">
            <input type="radio" id="y_opt_1_<?php echo htmlspecialchars($label); ?>" name="hrm_setting[<?php echo htmlspecialchars($option_value); ?>]" value="<?php echo htmlspecialchars($replace_1) == '' ? 1 : $replace_1; ?>" <?php if (get_hrm_option($option_value) == ($replace_1 == '' ? '1' : $replace_1)) {
        echo 'checked';
    } ?>>
            <label for="y_opt_1_<?php echo htmlspecialchars($label); ?>">
                <?php echo htmlspecialchars($replace_yes_text) == '' ? _l('settings_yes') : $replace_yes_text; ?>
            </label>
        </div>
        <div class="radio radio-primary radio-inline">
                <input type="radio" id="y_opt_2_<?php echo htmlspecialchars($label); ?>" name="hrm_setting[<?php echo htmlspecialchars($option_value); ?>]" value="<?php echo htmlspecialchars($replace_0) == '' ? 0 : $replace_0; ?>" <?php if (get_hrm_option($option_value) == ($replace_0 == '' ? '0' : $replace_0)) {
        echo 'checked';
    } ?>>
                <label for="y_opt_2_<?php echo htmlspecialchars($label); ?>">
                    <?php echo htmlspecialchars($replace_no_text) == '' ? _l('settings_no') : $replace_no_text; ?>
                </label>
        </div>
    </div>
    <?php
    $settings = ob_get_contents();
    ob_end_clean();
    echo htmlspecialchars($settings);
}

function get_dpm_in_dayoff($id){
    $CI             = &get_instance();
    if($id != 0){
        $dpm = $CI->db->query('select name from '.db_prefix().'departments where departmentid = '.$id)->row();
        return $dpm->name;
    }else{
        return _l('all');
    }
}

function get_position_in_dayoff($id){
    $CI             = &get_instance();
    if($id != 0){
        $pss = $CI->db->query('select position_name from '.db_prefix().'job_position where position_id = '.$id)->row();
        return $pss->position_name;
    }else{
        return _l('all');
    }
}

function get_status_modules($module_name){
    $CI             = &get_instance();
    $CI->db->where('module_name',$module_name);
    $module = $CI->db->get(db_prefix().'modules')->row();
    
}

function get_time_rp($id,$type){
    $CI             = &get_instance();
    $CI->db->where('request_id',$id);
    $CI->db->where('name',$type);
    $time = $CI->db->get(db_prefix().'request_form')->row();
    if(isset($time->value))
    {
        return $time->value;
    }else{
        return '';
    }
    
}

function sort_array_by_char($arr_data, $char, $order = 'desc'){
    $arr_cal = array();
    for($i=0;$i<count($arr_data);$i++){
        $c = substr_count($arr_data[$i],$char);
        if(!isset($arr_cal[$c])){
        $arr_cal[$c]=array();
        }
        $arr_cal[$c][] = $arr_data[$i];
    }
    if($order == 'desc'){
        asort($arr_cal);
    } else {
        ksort($arr_cal);
    }
    $res = array();
    foreach($arr_cal as $key => $value){
    $res = array_merge($res, $value);
    }
    
    return $res;
}

function get_hrm_department_name_by_staffid($staff_id = ''){
    if($staff_id == ''){
        $staff_id = get_staff_user_id();        
    }
    $CI = & get_instance();
    $arr_dept = $CI->db->query('select d.name from tblstaff s 
        left join tblstaff_departments sd on s.staffid = sd.staffid
        left join tbldepartments d on sd.departmentid = d.departmentid
        where s.staffid = '.$staff_id)->result_array();
    if(count($arr_dept) > 0){
        return $arr_dept[0]['name'];
    }
    return '';
}

// ===== NEW CONTRACT ATTACHMENT =====
function handle_hrm_contract_attachments_array($contractid, $input_groups = 
['nda', 'kontrak-kerja', 'berita-acara', 'pakta-integritas', 'panduan-orientasi', 'formulir-lamaran', 'surat-tugas', 'cv', 'sk-promosi-perpindahan'])
{
    $uploaded_files = [];
    $path = HRM_MODULE_UPLOAD_FOLDER . '/' . 'contracts' . '/' . $contractid . '/';
    $CI   = &get_instance();

    foreach ($input_groups as $group) {
        if (!isset($_FILES['file']['name'][$group])) {
            continue;
        }

        foreach ($_FILES['file']['name'][$group] as $i => $fileName) {
            $tmpFilePath = $_FILES['file']['tmp_name'][$group][$i];
            if (!empty($tmpFilePath) && $tmpFilePath != '') {
                if (_perfex_upload_error($_FILES['file']['error'][$group][$i]) || !_upload_extension_allowed($fileName)) {
                    continue;
                }

                _maybe_create_upload_path($path);
                $uniqueFileName = unique_filename($path, $fileName);
                $newFilePath    = $path . $uniqueFileName;

                if (move_uploaded_file($tmpFilePath, $newFilePath)) {
                    $prefixedFileName = $group . '_' . $uniqueFileName;
                    rename($newFilePath, $path . $prefixedFileName);
                    array_push($uploaded_files, [
                        'file_name' => $prefixedFileName,
                        'filetype'  => $_FILES['file']['type'][$group][$i],
                    ]);

                    if (is_image($path . $prefixedFileName)) {
                        create_img_thumb($path, $prefixedFileName);
                    }
                }
            }
        }
    }

    if (count($uploaded_files) > 0) {
        return $uploaded_files;
    }

    return false;
}

function render_attachment($attachment)
{
    $href_url = !empty($attachment['external'])
        ? $attachment['external_link']
        : site_url('modules/hrm/uploads/contracts/' . $attachment['rel_id'] . '/' . $attachment['file_name']);

    echo '<div class="input-group contract-attachment-wrapper">';

    // Preview and Download Button
    echo '<span class="input-group-btn"> <a href="' . htmlspecialchars($href_url) . '"';
    echo '<button class="btn add_more_attachments_file" type="button" onclick="preview_file_staff(this); return false;" rel_id="' . htmlspecialchars($attachment['id']) . '" ';
    echo 'id="' . htmlspecialchars($attachment['id']) . '" data-toggle="tooltip" title="' . _l("preview_file") . '">';
    echo '<i style="color:white" class="fa fa-eye"></i></button></a>';
    echo '</span>';
    
    // File Name Display (read-only input field)
    echo '<input type="text" class="form-control" value="' . htmlspecialchars($attachment['file_name']) . '" disabled style="cursor:default;color:#475569;background-color:#fff;">';


    // Delete Button (if user has permission)
    if ($attachment['staffid'] == get_staff_user_id() || is_admin() || hrm_permissions('hrm', '', 'edit')
    ) {
        echo '<span class="input-group-btn add_more_attachments_file">';
        $type = explode('_', $attachment['file_name'])[0]; // Extract type from the file name
        echo '<button class="btn btn-danger remove_attachments_file" onclick="delete_contract_attachment
        (this, ' . htmlspecialchars($attachment['id']) . ', \'' . htmlspecialchars($type) . '\'); return false;"><i class="fa fa-times"></i></button>';
        echo '</span>';
    }

    echo '</div>';
}

// render the file input for missing attachments
function render_file_input($type)
{
    return '<div class="input-group">
                <span class="input-group-btn">
                    <button class="btn add_more_attachments_file p8" type="button" onclick="document.getElementById(\'file-input-' . htmlspecialchars($type) . '\').click();">Choose Files</button>
                </span>
                <input type="text" id="file-display-' . htmlspecialchars($type) . '" class="form-control" placeholder="No file chosen" disabled style="cursor:default;color: #475569;background-color: #fff;">
                <input id="file-input-' . htmlspecialchars($type) . '" type="file" extension="' . str_replace('.', '', get_option('allowed_files')) . '"
                filesize="' . file_upload_max_size() . '" class="form-control" name="file[' . htmlspecialchars($type) . '][]" style="display:none;" multiple 
                onchange="displayFileName(\'' . htmlspecialchars($type) . '\')">
                <div class="clearfix"></div>
            </div>
            <script>
                function displayFileName(type) {
                    var input = document.getElementById("file-input-" + type);
                    var display = document.getElementById("file-display-" + type);
                    var fileNames = Array.from(input.files).map(file => file.name).join(", ");
                    display.value = fileNames || "No file chosen";
                }
            </script>';
}

function render_profile_image_input()
{
    return '<div class="input-group">
                <span class="input-group-btn">
                    <button class="btn add_more_attachments_file p8" type="button" onclick="document.getElementById(\'profile_image\').click();">'._l('ph_pilih_foto_profil').'</button>
                </span>
                <input type="text" id="profile_image_file_name" class="form-control" placeholder="'._l('ph_foto_profil').'" disabled style="cursor:default;color: #475569;background-color: #fff;">
                <input id="profile_image" type="file" extension="' . str_replace('.', '', get_option('allowed_files')) . '"
                filesize="' . file_upload_max_size() . '" class="form-control" name="profile_image" style="display:none;" multiple 
                onchange="displayFileName()">
                <div class="clearfix"></div>
            </div>';
}


function render_attachment_placeholder($attachment)
{
    $href_url = !empty($attachment['external'])
        ? $attachment['external_link']
        : site_url('modules/hrm/uploads/contracts/' . $attachment['rel_id'] . '/' . $attachment['file_name']);

    echo '<div class="input-group contract-attachment-wrapper">';

    // Preview and Download Button
    echo '<span class="input-group-btn"> <a href="' . htmlspecialchars($href_url) . '"';
    echo '<button class="btn btn-success add_more_attachments_file" type="button" onclick="preview_file_staff(this); return false;" rel_id="' . htmlspecialchars($attachment['id']) . '" ';
    echo 'id="' . htmlspecialchars($attachment['id']) . '" data-toggle="tooltip" title="' . _l("preview_file") . '">';
    echo '<i style="color:white" class="fa fa-eye"></i></button></a>';
    echo '</span>';
    
    // File Name Display (read-only input field)
    echo '<input type="text" class="form-control" value="' . htmlspecialchars($attachment['file_name']) . '" disabled style="cursor:default;color:#475569;background-color:#fff;">';
    echo '</div>';
}

function render_file_placeholder($type)
{
    return '
            <div class="input-group col-xs-12">
                <input type="text" id="file-display-' . htmlspecialchars($type) . '" class="form-control" placeholder="File is not available" disabled style="cursor:default;color: #475569;background-color: #fff;">
                <div class="clearfix"></div>
            </div>
            ';
}

function get_available_onboarding_items()
{
    $CI = &get_instance();
    return $CI->hrm_model->get_available_onboarding_items();
}

function debug_to_console($data) {
    $output = $data;
    if (is_array($output))
        $output = implode(',', $output);

    echo "<script>console.log('Debug Objects: " . $output . "' );</script>";
}

function render_attachment_item(
    $attachment,
    $dir
) {
    $label ='';
    switch($attachment['rel_type']){
        case 'staff_ktp':
            $label = 'KTP';
            break;
        case 'staff_domicile':
            $label = 'Alamat Domisili';
            break;
        default:
            die("Error: Unsupported file type.");
    };

    $file_html = '';
    $file_html = '<label for="attachment-preview" class="control-label"> Lampiran '. $label .'</label> ';

    $href_url = base_url($dir . $attachment['rel_id'] . '/' . $attachment['file_name']);
    if (!empty($attachment['external'])) {
        $href_url = $attachment['external_link'];
    }

    $file_html .= '<div class="inline-block attachment-preview full-width" style="background: #f3f4f6;padding: 10px 0px;border-radius: 10px;display: flex;align-items: center;"  data-attachment-id="' . $attachment['id'] . '">';
    $file_html .= '<div class="col-md-10" style="padding-top: 5px;">';

    // Preview button
    /**
     * preview_ic_btn > buat nampilin pop-up. Sementara di-disable karena reason internal server error pas load filenya di modal
     * 
     * $file_html .= '<a name="preview-ic-btn" style="background: #ea580c; border: 0px;" onclick="preview_ic_btn(this); return false;" rel_id="' . $attachment['rel_id'] . '" id="' . $attachment['id'] . '" href="Javascript:void(0);" class="btn btn-success pull-left mright5" data-toggle="tooltip" title data-original-title="' . _l('preview_file') . '"><i class="fa fa-eye"></i></a>';
     * 
     * */
    // $file_html .= '<a name="preview-ic-btn" style="background: #ea580c; border: 0px;"  rel_id="' . $attachment['rel_id'] . '" id="' . $attachment['id'] . '"  href="' . htmlspecialchars($href_url) . '" class="btn btn-success pull-left mright5" data-toggle="tooltip" title data-original-title="' . _l('preview_file') . '"><i class="fa fa-eye"></i></a>';
    $file_html .= '<a name="preview-ic-btn" style="background: #ea580c; border: 0px;" onclick="preview_ic_btn(this); return false;" rel_id="' . $attachment['rel_id'] . '" id="' . $attachment['id'] . '" href="Javascript:void(0);" class="btn btn-success pull-left mright5" data-toggle="tooltip" title data-original-title="' . _l('preview_file') . '"><i class="fa fa-eye"></i></a>';

    // File icon and link
    $file_html .= '<div class="pull-left"><i class="' . get_mime_class($attachment['filetype']) . '"></i></div>';
    $file_html .= '<a href="' . $href_url . '" target="_blank" download>' . $attachment['file_name'] . '</a><br />';
    $file_html .= '<small class="text-muted">' . $attachment['filetype'] . '</small>';
    $file_html .= '</div>';

    // Delete button
    $file_html .= '<div class="col-md-2 text-right">';
    if ($attachment['staffid'] == get_staff_user_id() || is_admin()) {
        $file_html .= '<a href="#" class="text-danger" style="font-size: 12px; background: #ff0000; color: white; border-radius: 100%; padding: 2px 5px;" onclick="delete_ic_attachment(\'' . $attachment['rel_type'] . '\',' . $attachment['id'] . ',' .$attachment['rel_id'].'); return false;"><i class="fa fa-times"></i></a>';
    }
    $file_html .= '</div></div>';

    return html_entity_decode($file_html);
}


function encode_file_path($path) {
    return str_replace(' ', '%20', $path);
}
