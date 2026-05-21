<?php

defined('BASEPATH') or exit('No direct script access allowed');


$aColumns = [
    db_prefix().'staff_insurance.staff_id',
    'insurance_book_num',
    'health_insurance_num',
    'city_code',
    'registration_medical',

    'bpjs_ketenagakerjaan',
    'bpjs_kesehatan',
    ];
$sIndexColumn = 'insurance_id';
$sTable       = db_prefix().'staff_insurance';
$join = ['LEFT JOIN '.db_prefix().'staff ON '.db_prefix().'staff.staffid = '.db_prefix().'staff_insurance.staff_id',
        'LEFT JOIN '.db_prefix().'job_position ON '.db_prefix().'job_position.position_id = '.db_prefix().'staff.job_position',
        'LEFT JOIN '.db_prefix().'roles ON '.db_prefix().'roles.roleid = '.db_prefix().'staff.role',
        'LEFT JOIN '.db_prefix().'staff_insurance_history ON '.db_prefix().'staff_insurance_history.insurance_id = '.db_prefix().'staff_insurance.insurance_id'];
$where = [];

$department_id = $this->ci->input->post('hrm_deparment');

if(isset($department_id) && strlen($department_id) > 0){

    $where[] = ' AND departmentid IN (select 
        departmentid 
        from    (select * from '.db_prefix().'departments
        order by '.db_prefix().'departments.parent_id, '.db_prefix().'departments.departmentid) departments_sorted,
        (select @pv := '.$department_id.') initialisation
        where   find_in_set(parent_id, @pv)
        and     length(@pv := concat(@pv, ",", departmentid)) OR departmentid = '.$department_id.')';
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

if($this->ci->input->post('staff_position')){
    $staff_by_position = '';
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

$from_month = $this->ci->input->post('hrm_from_month');

if(isset($from_month)){
    $where_month = '';
        foreach ($from_month as $month) {
            if($month != '')
            {
                $month = to_sql_date($month);

                if($where_month == ''){
                    $where_month .= ' ('.db_prefix().'staff_insurance_history.from_month in ("'.$month.'")';
                }else{
                    $where_month .= ' or '.db_prefix().'staff_insurance_history.from_month in ("'.$month.'")';
                }
            }
        }
        if($where_month != '')
        {
            $where_month .= ')';
            if($where != ''){
                array_push($where, 'AND'. $where_month);
            }else{
                array_push($where, $where_month);
            }
            
        }
}


$result  = data_tables_init($aColumns, $sIndexColumn, $sTable, $join, $where, ['staff_identifi','firstname','lastname','position_name','name','from_month','premium_rates']);

$output  = $result['output'];
$rResult = $result['rResult'];
function get_payment_company($premium, $social_company, $labor_accident_company, $health_company, $unemployment_company ){
    return (($premium * $social_company)+ ($premium * $labor_accident_company)+($premium * $health_company)+($premium * $unemployment_company))/100;
}

function get_payment_worker($premium, $social_staff, $labor_accident_staff, $health_staff, $unemployment_staff ){
    return (($premium * $social_staff)+ ($premium * $labor_accident_staff)+($premium * $health_staff)+($premium * $unemployment_staff))/100;
}

foreach ($rResult as $aRow) {

    // $insurancetypes =   $this->ci->db->query(' select * from '.db_prefix().'insurance_type as t  where t.from_month <= "'.$aRow['from_month'].'"  order by t.from_month desc limit 1')->result_array();
    // if(count($insurancetypes) != 0){
    //     foreach ($insurancetypes as $key => $insurancetype) {
    //     $social_company         = (float)($insurancetype["social_company"]);
    //     $labor_accident_company = (float)($insurancetype["labor_accident_company"]);
    //     $health_company         = (float)($insurancetype["health_company"]);
    //     $unemployment_company   = (float)($insurancetype["unemployment_company"]);

    //     $social_staff           = (float)($insurancetype["social_staff"]);
    //     $labor_accident_staff   = (float)($insurancetype["labor_accident_staff"]);
    //     $health_staff           = (float)($insurancetype["health_staff"]);
    //     $unemployment_staff     = (float)($insurancetype["unemployment_staff"]);
    //     }
    // }else{
    //     $social_company         = 0;
    //     $labor_accident_company = 0;
    //     $health_company         = 0;
    //     $unemployment_company   = 0;

    //     $social_staff           = 0;
    //     $labor_accident_staff   = 0;
    //     $health_staff           = 0;
    //     $unemployment_staff     = 0;
    // }

    $premium                = (float)($aRow['premium_rates']);

    $row = [];
    $row[] = $aRow['staff_identifi']; 
    if (has_permission('hrm_insurance', '', 'edit') || has_permission('hrm_insurance', '', 'create')) {
        $row[] = '<a href="' . admin_url('hrm/insurance') . '"> ' . staff_profile_image($aRow[db_prefix().'staff_insurance.staff_id'], [
                    'staff-profile-image-small',
                    ]) . '</a><a href="'. admin_url('hrm/insurance') .'"> ' . $aRow['firstname'] . ' ' . $aRow['lastname'] . '</a>'; 
    } else {
        $row[] = $aRow['firstname'] . ' ' . $aRow['lastname'];
    }
    $row[] = $aRow['position_name'];
    $row[] = $aRow['name'];

    $row[] = $aRow['bpjs_kesehatan'];
    $row[] = $aRow['bpjs_ketenagakerjaan'];

        $actionButton = '
    <div style="text-align: center; vertical-align: middle;">
        <a href="#" onclick="event.preventDefault(); show_insurance_detail(' . $aRow[db_prefix().'staff_insurance.staff_id']. ')">
            <button class="btn btn-info">
                <i style="color: white;" class="fa-regular fa-eye"></i>
            </button>
        </a>
    </div>';
    
    $row[] = $actionButton;
    // $row[] = date("d-m-Y", strtotime($aRow['from_month']));                                                                        
    // $row[] = app_format_money((int)($aRow['premium_rates']),'');

    // $row[] = app_format_money(get_payment_company($premium, $social_company,  $labor_accident_company, $health_company, $unemployment_company  ),'');
    // $row[] = app_format_money(get_payment_worker($premium, $social_staff,  $labor_accident_staff, $health_staff, $unemployment_staff  ),'');


    $output['aaData'][] = $row;
}
