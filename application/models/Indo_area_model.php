<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Indo_area_model extends App_Model
{

    public function __construct()
    {
        parent::__construct();
    }

    public function get_province(){
        return $this->db->get(db_prefix().'province_city')->result_array();
    }
    public function get_regency($province_id = null)
    {
        if ($province_id) {
            $this->db->where('province_id', $province_id);
        }
        return $this->db->get(db_prefix().'regency')->result_array();
    }
    
    public function get_distric($regency_id = null)
    {
        if ($regency_id) {
            $this->db->where('regency_id', $regency_id);
        }
        return $this->db->get(db_prefix().'distric')->result_array();
    }
    
    public function get_village($district_id = null)
    {
        if ($district_id) {
            $this->db->where('district_id', $district_id);
        }
        return $this->db->get(db_prefix().'village')->result_array();
    }

    // ajax request
    public function get_regencies()
    {
        if ($this->input->is_ajax_request()) {
            $province_id = $this->input->post('province_id');
            $regencies = $this->hrm_model->get_regency($province_id);
            echo json_encode($regencies);
        }
    }

    public function get_districts()
    {
        if ($this->input->is_ajax_request()) {
            $regency_id = $this->input->post('regency_id');
            $districts = $this->hrm_model->get_distric($regency_id);
            echo json_encode($districts);
        }
    }

    public function get_villages()
    {
        if ($this->input->is_ajax_request()) {
            $district_id = $this->input->post('district_id');
            $villages = $this->hrm_model->get_village($district_id);
            echo json_encode($villages);
        }
    }
}