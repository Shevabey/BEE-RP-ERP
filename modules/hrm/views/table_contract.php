<?php

defined('BASEPATH') or exit('No direct script access allowed');

$base_currency = get_base_currency();

$aColumns = [
    db_prefix() . 'staff_contract.id_contract as id',
    // 'contract_code',
    'name_contract',
    'staff',
    'start_valid',
    'end_valid',
    // 'contract_status',
    'tblstaff_contracttype.name_contracttype as contract_status_name',
    ];

$sIndexColumn = 'id_contract';
$sTable       = db_prefix() . 'staff_contract';

$join = [
    'LEFT JOIN ' . db_prefix() . 'allowance_type ON ' . db_prefix() . 'allowance_type.type_id = ' . db_prefix() . 'staff_contract.allowance_type',
    'LEFT JOIN ' . db_prefix() . 'staff_contracttype ON ' . db_prefix() . 'staff_contracttype.id_contracttype = ' . db_prefix() . 'staff_contract.contract_status', // Join for contract_status
    'LEFT JOIN ' . db_prefix() . 'staff ON ' . db_prefix() . 'staff_contract.staff = ' . db_prefix() . 'staff.staffid',
    'LEFT JOIN ' . db_prefix() . 'salary_form ON ' . db_prefix() . 'staff_contract.salary_form = ' . db_prefix() . 'salary_form.form_id',
    'LEFT JOIN ' . db_prefix() . 'roles ON '.db_prefix().'roles.roleid = '.db_prefix().'staff.role',
];

$where  = [];

if($this->ci->input->post('memberid')){
    $where_staff = '';
    $staffs = $this->ci->input->post('memberid');
    if($staffs != '')
    {
        if($where_staff == ''){
            $where_staff .= ' where staff = "'.$staffs. '"';
        }else{
            $where_staff .= ' or staff = "' .$staffs.'"';
        }
    }
    if($where_staff != '')
    {
        array_push($where, $where_staff);
    }
}

$staff_id = $this->ci->input->post('hrm_staff');
if(isset($staff_id)){
    $where_staff = '';
        foreach ($staff_id as $staffid) {

            if($staffid != '')
            {
                if($where_staff == ''){
                    $where_staff .= ' ('.db_prefix().'staff.staffid in ('.$staffid.')';
                }else{
                    $where_staff .= ' or '.db_prefix().'staff.staffid in ('.$staffid.')';
                }
            }
        }
        if($where_staff != '')
        {
            $where_staff .= ')';
            if($where != ''){
                array_push($where, 'AND'. $where_staff);
            }else{
                array_push($where, $where_staff);
            }
            
        }
}
$contract_status = $this->ci->input->post('contract_status');
if(isset($contract_status)){
    $where_contract_status = '';
        foreach ($contract_status as $cs) {
            if ($cs != '') {
                $cs = $this->ci->db->escape($cs); // Properly escape the value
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

    if($this->ci->input->post('validity_start_date')){
        $start_date = to_sql_date($this->ci->input->post('validity_start_date'));
    }

    if($this->ci->input->post('validity_end_date')){
        $end_date = to_sql_date($this->ci->input->post('validity_end_date'));
    }

    if(isset($start_date) && isset($end_date)){
            array_push($where, 'AND ((start_valid >= "' . $start_date . '" and start_valid <= "' . $end_date . '") or if(end_valid > 0, (start_valid <= "' . $start_date . '" and end_valid >= "' . $end_date . '"), (start_valid <= "' . $start_date . '")))');
    }elseif(isset($start_date) && !isset($end_date)){
        array_push($where, 'AND if(end_valid > 0, (start_valid <= "' . $start_date . '" and end_valid >= "' . $start_date . '"), (start_valid <= "' . $start_date . '"))');
    }elseif(!isset($start_date) && isset($end_date)){
        array_push($where, 'AND if(end_valid > 0, (start_valid <= "' . $end_date . '" and end_valid >= "' . $end_date . '"), (start_valid <= "' . $end_date . '"))');
    }


$aColumns = hooks()->apply_filters('contracts_table_sql_columns', $aColumns);

// Fix for big queries. Some hosting have max_join_limit

$result = data_tables_init($aColumns, $sIndexColumn, $sTable, $join, $where, [db_prefix() . 'staff_contract.id_contract', 'name_contract', 'firstname','type_name', 'allowance_val', 'form_name', 'salary_val', 'duration', 'unit']);

$output  = $result['output'];
$rResult = $result['rResult'];
$itemCounter = 1;

foreach ($rResult as $aRow) {
    $row = [];
    $row[] = $itemCounter++;
    $subjectOutput = '<a href="' . admin_url('hrm/contract/' . $aRow['id']) . '">' . $aRow['name_contract'] . '</a>';
    $subjectOutput .= '<div class="row-options">';

    if (has_permission('hrm_contract', '', 'edit')) {
    $subjectOutput .= ' <a href="' . admin_url('hrm/contract/' . $aRow['id']) . '?mode=edit">' . _l('edit') . '</a>';
    }

    if (has_permission('hrm_contract', '', 'delete')) {
        $subjectOutput .= ' | <a href="' . admin_url('hrm/delete_contract/' . $aRow['id']) . '" class="text-danger _delete">' . _l('delete') . '</a>';
    }

    $subjectOutput .= '</div>';
    $row[] = $subjectOutput;

    $row[] = ' <a href="' . admin_url('hrm/member/' . $aRow['staff']) . '">' . $aRow['firstname'] . '</a>';

    if ($aRow['start_valid'] != '') {
        $startDateOutput = '<span class="label label-success">' .$aRow['start_valid'].'</span>';
    } else {
        $startDateOutput = _l('N/A');
    }
    
    $row[] = $startDateOutput;
    
    // $row[] = _d($aRow['start_valid']);

    // $row[] = _d($aRow['end_valid']);
    
    if ($aRow['end_valid'] == '') {
        $endDateOutput = _l('N/A');
    } else if ($aRow['end_valid'] < date('Y-m-d')) {
        $endDateOutput = '<span class="label label-danger">' .$aRow['end_valid'].'</span>';
    } else {
        $endDateOutput = '<span class="label label-success">' .$aRow['end_valid'].'</span>';
    }
    
    $row[] = $endDateOutput;

    // $row[] = _l($aRow['contract_status']);
    // $row[] = _l($aRow['contract_status_name']);
    $contractStatusOutput = _l($aRow['contract_status_name']);
    $contractStatusOutput .= '<div style="display:inline-block; margin-left: 1.5rem;">';
    $contractStatusOutput .= ' <button class="details-button gray" href="#" onclick="event.preventDefault(); show_contract_dates(' . $aRow['id'] . ')">' . 'Details' . '</button>';
    $contractStatusOutput .= '</div>';

    $row[] = $contractStatusOutput;


    // $actionButton = '
    // <div class="contract-detail-btn">
    //     <a href="#" onclick="event.preventDefault(); show_contract_dates(' . $aRow['id'] . ')">
    //         <button class="btn btn-info">
    //             <i class="fa-regular fa-eye"></i>
    //         </button>
    //     </a>
    // </div>';
    
    $row[] = $actionButton;
    
    $row[] = $aRow['form_name'].''.app_format_money($aRow['salary_val'], $base_currency->symbol);

    $row[] = $aRow['type_name'].''.app_format_money($aRow['allowance_val'], $base_currency->symbol);


    // Custom fields add values

    // Add the action button at the far right
    $row = hooks()->apply_filters('contracts_table_row_data', $row, $aRow);

    $output['aaData'][] = $row;
}
