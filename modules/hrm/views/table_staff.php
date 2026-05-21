<?php

defined('BASEPATH') or exit('No direct script access allowed');

$has_permission_delete = has_permission('staff', '', 'delete');
$has_permission_edit   = has_permission('staff', '', 'edit');
$has_permission_create = has_permission('staff', '', 'create');

$aColumns = [
    db_prefix().'staff.staffid',
    'staff_identifi',
    'firstname',
    'phonenumber',
    'email',
    'sex',
    db_prefix().'job_position.position_name',
    db_prefix().'roles.name',
    'IFNULL('.db_prefix().'staff_contracttype.name_contracttype, "N/A")',
    _d(db_prefix().'staff_contract.start_valid'),
    _d(db_prefix().'staff_contract.end_valid'),
    'active',
    ];
$sIndexColumn = 'staffid';
$sTable       = db_prefix().'staff';
$join  = [
    'LEFT JOIN ' . db_prefix() . 'job_position ON ' . db_prefix() . 'staff.job_position = ' . db_prefix() . 'job_position.position_id',
    'LEFT JOIN ' . db_prefix() . 'roles ON ' . db_prefix() . 'staff.role = ' . db_prefix() . 'roles.roleid',
    'LEFT JOIN ' . db_prefix() . 'staff_contract ON ' . db_prefix() . 'staff.staffid = ' . db_prefix() . 'staff_contract.staff',
    'LEFT JOIN ' . db_prefix() . 'staff_contracttype ON ' . db_prefix() . 'staff_contract.contract_status = ' . db_prefix() . 'staff_contracttype.id_contracttype',
];

$where = hooks()->apply_filters('staff_table_sql_where', []);
$where = array();
$where[] = 'AND '.db_prefix().'staff.staffid != 1'; // exclude super admin

if($this->ci->input->post('status_work')){
    $where_status = '';
    $status = $this->ci->input->post('status_work');
        foreach ($status as $statues) {
            if($status != '')
            {
                if($where_status == ''){
                    $where_status .= ' status_work = "'.$statues. '"';
                }else{
                    $where_status .= ' or status_work = "' .$statues.'"';
                }
            }
        }
        if($where_status != '')
        {

            array_push($where, 'AND '. $where_status);
        }
}

if($this->ci->input->post('staff_role')){
    $where_role = '';
    $staff_role      = $this->ci->input->post('staff_role');
        foreach ($staff_role as $role_id) {
            if($role_id != '')
            {
                if($where_role == ''){
                    $where_role .= '( '.db_prefix().'roles.roleid = '.$role_id;
                }else{
                    $where_role .= ' or '.db_prefix().'roles.roleid = '.$role_id;
                }
            }
        }

        if($where_role != '')
        {
            $where_role .= ' )';
            if($where_role != ''){
                array_push($where, 'AND '. $where_role);
            }else{
                array_push($where, $where_role);
            }

        }
            
}

if($this->ci->input->post('staff_position')){
    $staff_by_positionition = '';
    $positions              = $this->ci->input->post('staff_position');
        foreach ($positions as $position_id) {
            if($position_id != '')
            {
                if($staff_by_position == ''){
                    $staff_by_position .= '( '.db_prefix().'job_position.position_id = '.$position_id;
                }else{
                    $staff_by_position .= ' or '.db_prefix().'job_position.position_id = '.$position_id;
                }
            }
        }

         if($staff_by_position != '')
        {
            $staff_by_position .= ' )';
            if($staff_by_position != ''){
                array_push($where, 'AND '. $staff_by_position);
            }else{
                array_push($where, $staff_by_position);
            }

        }
            
}

if($this->ci->input->post('active_status')){
    $staff_by_active_status        = '';
    $statuses        = $this->ci->input->post('active_status');
        foreach ($statuses as $status) {
            if($status != '')
            {
                if($staff_by_active_status == ''){
                    $staff_by_active_status .= '( '.db_prefix().'staff.active = '.$status;
                }else{
                    $staff_by_active_status .= ' or '.db_prefix().'staff.active = '.$status;
                }
            }
        }

         if($staff_by_active_status != '')
        {
            $staff_by_active_status .= ' )';
            if($staff_by_active_status != ''){
                array_push($where, 'AND '. $staff_by_active_status);
            }else{
                array_push($where, $staff_by_active_status);
            }

        }
            
}

$contract_status = $this->ci->input->post('contract_status');
if(isset($contract_status)){
    $where_contract_status = '';
        foreach ($contract_status as $cs) {
            if ($cs != '') {
                $cs = $this->ci->db->escape($cs);
                if ($where_contract_status == '') {
                    $where_contract_status .= ' ('.db_prefix().'staff_contracttype.name_contracttype IN ('.$cs;
                } else {
                    $where_contract_status .= ', '.$cs;
                }
            }
        }
        if ($where_contract_status != '') {
            $where_contract_status .= '))';
            if ($where != '') {
                array_push($where, 'AND '. $where_contract_status);
            } else {
                array_push($where, $where_contract_status);
            }
        }
}


$result = data_tables_init($aColumns, $sIndexColumn, $sTable, $join, $where, [
    'profile_image',
    'lastname',
    db_prefix().'staff.staffid',
    ]);

$output  = $result['output'];
$rResult = $result['rResult'];

foreach ($rResult as $index => $aRow) {
    $row = [];
    for ($i = 0; $i < count($aColumns); $i++) {
        if (strpos($aColumns[$i], 'as') !== false && !isset($aRow[$aColumns[$i]])) {
            $_data = $aRow[strafter($aColumns[$i], 'as ')];
        } else {
            $_data = $aRow[$aColumns[$i]];
        }
        if($aColumns[$i] == db_prefix().'staff.staffid'){
            $_data = $index + 1;
        }
        elseif($aColumns[$i] == 'staff_identifi'){
            $_data = $aRow['staff_identifi'];
        }elseif($aColumns[$i] == 'birthday'){
            $_data = _d($aRow['birthday']);
        }elseif($aColumns[$i] == 'last_login'){
            $_data = _d($aRow['last_login']);
        }
       elseif($aColumns[$i] == 'sex'){
            $_data = _l($aRow['sex']);
        }elseif($aColumns[$i] == 'status_work'){
            $_data = _l($aRow['status_work']);
        }         
        elseif ($aColumns[$i] == 'active') {
            $checked = '';
            if ($aRow['active'] == 1) {
                $checked = 'checked';
            }

            $_data = '
            <div class="onoffswitch">
                <input type="checkbox" ' . (($aRow[db_prefix().'staff.staffid'] == get_staff_user_id() || (is_admin($aRow[db_prefix().'staff.staffid']) || !has_permission('hrm', '', 'edit')) 
                && !is_admin()) ? 'disabled' : '') . ' data-switch-url="' . admin_url() . 'staff/change_staff_status" name="onoffswitch" 
                class="onoffswitch-checkbox" id="c_' . $aRow[db_prefix().'staff.staffid'] . '" data-id="' . $aRow[db_prefix().'staff.staffid'] . '" ' . $checked . ' 
                onclick="if(confirm(this.checked ? \'Do you want to activate the staff contract for ' . $aRow['firstname'] . ' ' . $aRow['lastname'] . '?\' 
                : \'Do you want to deactivate the staff contract for ' . $aRow['firstname'] . ' ' . $aRow['lastname'] . '?\')) { return true; } 
                else { this.checked = !this.checked; return false; }">
                <label class="onoffswitch-label" for="c_' . $aRow[db_prefix().'staff.staffid'] . '"></label>
            </div>';

            // For exporting
            $_data .= '<span class="hide">' . ($checked == 'checked' ? _l('is_active_export') : _l('is_not_active_export')) . '</span>';
        } elseif ($aColumns[$i] == 'firstname') {
            $_data = '<a href="' . admin_url('hrm/member/' . $aRow[db_prefix().'staff.staffid']) . '">' . staff_profile_image($aRow[db_prefix().'staff.staffid'], [
                'staff-profile-image-small',
                ]) . '</a>';
            $_data .= ' <a href="' . admin_url('hrm/member/' . $aRow[db_prefix().'staff.staffid']) . '">' . $aRow['firstname'] . ' ' . $aRow['lastname'] . '</a>';
            
            $_data .= '<div class="row-options">';

            if (has_permission('hrm', '', 'edit')) {
                $_data .= '<a href="'.admin_url('hrm/member/' . $aRow[db_prefix().'staff.staffid']) .'?mode=edit' .'" class="text-danger">' . _l('edit') . '</a>';
            }

            if (has_permission('hrm', '', 'delete')) {
                if ($has_permission_delete && $output['iTotalRecords'] > 1 && $aRow[db_prefix().'staff.staffid'] != get_staff_user_id()) {
                    $_data .= ' | <a href="#" onclick="delete_staff_member(' . $aRow[db_prefix().'staff.staffid'] . '); return false;" class="text-danger">' . _l('delete') . '</a>';
                }
            }

            $_data .= '</div>';
        } elseif ($aColumns[$i] == 'email') {
            $_data = '<a href="mailto:' . $_data . '">' . $_data . '</a>';
        } elseif ($aColumns[$i] == db_prefix().'staff_departments.departmentid') {
            if($aRow[db_prefix().'staff_departments.departmentid'] != ''){
                $team = $this->ci->hrm_model->get_department_name($aRow[db_prefix().'staff_departments.departmentid']);

                $str = '';
                $j = 0;

                foreach ($team as $value) {
                    $j++;
                    $str .= '<span class="label label-tag tag-id-1"><span class="tag">'.$value['name'].'</span><span class="hide">, </span></span>&nbsp';

                    if($j%2 == 0){
                         $str .= '<br><br/>';
                    }
                   
                }
                $_data = $str;
            }
            else{
                $_data = '';
            }
        } elseif ($aColumns[$i] == db_prefix().'staff_contract.start_valid') {
            if ($aRow[db_prefix().'staff_contract.start_valid'] != '') {
                $_data = '<span class="label label-success">' .$aRow[db_prefix().'staff_contract.start_valid'].'</span>';
            } else {
                $_data = _l('N/A');
            }
        } else if ($aColumns[$i] == db_prefix().'staff_contract.end_valid') {
            if ($aRow[db_prefix().'staff_contract.end_valid'] == '') {
                $_data = _l('N/A');
            } else if ($aRow[db_prefix().'staff_contract.end_valid'] < date('Y-m-d')) {
                $_data = '<span class="label label-danger">' .$aRow[db_prefix().'staff_contract.end_valid'].'</span>';
            } else {
                $_data = '<span class="label label-success">' .$aRow[db_prefix().'staff_contract.end_valid'].'</span>';
            }
        }
        else {
            if (strpos($aColumns[$i], 'date_picker_') !== false) {
                $_data = (strpos($_data, ' ') !== false ? _dt($_data) : _d($_data));
            }
        }
        $row[] = $_data;
    }

    $row['DT_RowClass'] = 'has-row-options';
    $output['aaData'][] = $row;
}
