<?php

defined('BASEPATH') or exit('No direct script access allowed');

class hrm_model extends App_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('staff_model');
    }

    /**
     * @param  integer (optional)
     * @return object
     * Get single goal
     */
    public function add_staff($data)
    {

        if (isset($data['fakeusernameremembered'])) {
            unset($data['fakeusernameremembered']);
        }
        if (isset($data['fakepasswordremembered'])) {
            unset($data['fakepasswordremembered']);
        }

        $staff_data = [
            // 'profile_image' => $data['profile_image'] ?? null,
            'firstname' => $data['firstname'] ?? null,
            'email' => $data['email'] ?? null,
            'password' => app_hash_password($data['password'] ?? 'P@ssw0rd'),
            'datecreated' => $data['datecreated'] ?? date('Y-m-d H:i:s'),
            'role' => null,
            'job_position' => null,
            'active' => $data['active'] ?? 1,
        ];

        // check for if the email exists.
        $this->db->where('email', $staff_data['email']);
        $email = $this->db->get(db_prefix() . 'staff')->row();
        if ($email) {
            die('Email already exists');
        }

        // $data['admin'] = 0;
        if (is_admin()) {
            if (isset($data['administrator'])) {
                $staff_data['admin'] = 1;
                unset($data['administrator']);
            }
        }

        $send_welcome_email = true;
        $original_password  = $staff_data['password'];
        if (!isset($data['send_welcome_email'])) {
            $send_welcome_email = false;
        } else {
            unset($data['send_welcome_email']);
        }

        // Setup for staff permission - not yet implemented
        $permissions = [];
        if (isset($data['permissions'])) {
            $permissions = $data['permissions'];
            unset($data['permissions']);
        }

        // not in tblstaff
        // if (isset($data['custom_fields'])) {
        //     $custom_fields = $data['custom_fields'];
        //     unset($data['custom_fields']);
        // }

        if ($staff_data['admin'] == 1) {
            $staff_data['is_not_staff'] = 0;
        }

        $this->db->insert(db_prefix() . 'staff', $staff_data);
        $staffid = $this->db->insert_id();
        if ($staffid) {

            if (!isset($staff_data['lastname'])) {
                $staff_data['lastname'] = '';
            }

            $slug = $staff_data['firstname'] . ' ' . $staff_data['lastname'];

            if ($slug == ' ') {
                $slug = 'unknown-' . $staffid;
            }

            // send welcome email if requested
            if ($send_welcome_email == true) {
                send_mail_template('staff_created', $data['email'], $staffid, $original_password);
            }

            // set media_path_slug
            $this->db->where('staffid', $staffid);
            $this->db->update(db_prefix() . 'staff', [
                'media_path_slug' => slug_it($slug),
            ]);
            $this->hrm_model->update_staff($data, $staffid);

            // Delete all staff permission if is admin we dont need permissions stored in database (in case admin check some permissions)
            $this->update_permissions($staff_data['admin'] == 1 ? [] : $permissions, $staffid);


            // Get all announcements and set it to read.
            $this->db->select('announcementid');
            $this->db->from(db_prefix() . 'announcements');
            $this->db->where('showtostaff', 1);
            $announcements = $this->db->get()->result_array();
            foreach ($announcements as $announcement) {
                $this->db->insert(db_prefix() . 'dismissed_announcements', [
                    'announcementid' => $announcement['announcementid'],
                    'staff'          => 1,
                    'userid'         => $staffid,
                ]);
            }

            // Log activity and trigger additional action
            log_activity('New Staff Member Added [ID: ' . $staffid . ', ' . $staff_data['firstname'] . ' ' . $staff_data['lastname'] . ']');
            hooks()->do_action('staff_member_created', $staffid);

            return $staffid;
        }

        return false;
    }

    public function update_staff($data, $id)
    {
        $this->db->trans_start();

        if (isset($data['DataTables_Table_0_length'])) {
            unset($data['DataTables_Table_0_length']);
        }
        if (isset($data['fakeusernameremembered'])) {
            unset($data['fakeusernameremembered']);
        }
        if (isset($data['fakepasswordremembered'])) {
            unset($data['fakepasswordremembered']);
        }
        if (isset($data['nationality'])) {
            unset($data['nationality']);
        }
        if (empty($data['password'])) {
            unset($data['password']);
        } else {
            $data['password']             = app_hash_password($data['password']);
            $data['last_password_change'] = date('Y-m-d H:i:s');
        }


        if (isset($data['two_factor_auth_enabled'])) {
            $data['two_factor_auth_enabled'] = 1;
        } else {
            $data['two_factor_auth_enabled'] = 0;
        }

        if (isset($data['is_not_staff'])) {
            $data['is_not_staff'] = 1;
        } else {
            $data['is_not_staff'] = 0;
        }

        if (isset($data['admin']) && $data['admin'] == 1) {
            $data['is_not_staff'] = 0;
        }
        if (is_admin()) {
            if (isset($data['administrator'])) {
                $staff_data['admin'] = 1;
                unset($data['administrator']);
            } else {
                if ($id != get_staff_user_id()) {
                    if ($id == 1) {
                        return [
                            'cant_remove_main_admin' => true,
                        ];
                    }
                } else {
                    return [
                        'cant_remove_yourself_from_admin' => true,
                    ];
                }
                $staff_data['admin'] = 0;
            }
        }

        $data['email_signature'] = nl2br_save_html($data['email_signature']);

        $permissions = [];
        if (isset($data['permissions'])) {
            $permissions = $data['permissions'];
            unset($data['permissions']);
        }

        // Fetch current record to avoid overwriting hidden attributes with defaults
        $current_data = $this->db->get_where(db_prefix() . 'staff', ['staffid' => $id])->row_array();

        // group staff data for tblstaff
        $staff_data = [
            'firstname' => $data['firstname'] ?? $current_data['firstname'],
            'lastname' => $data['lastname'] ?? $current_data['lastname'],
            'email' => $data['email'] ?? $current_data['email'],
            'facebook' => $data['facebook'] ?? $current_data['facebook'],
            'linkedin' => $data['linkedin'] ?? $current_data['linkedin'],
            'phonenumber' => $data['phonenumber'] ?? $current_data['phonenumber'],
            'skype' => $data['skype'] ?? $current_data['skype'],
            'password' => empty($data['password']) ? $current_data['password'] : app_hash_password($data['password']),
            'datecreated' => $data['datecreated'] ?? $current_data['datecreated'],
            'profile_image' => $data['profile_image'] ?? $current_data['profile_image'],
            'last_ip' => $data['last_ip'] ?? $current_data['last_ip'],
            'last_login' => $data['last_login'] ?? $current_data['last_login'],
            'last_activity' => $data['last_activity'] ?? $current_data['last_activity'],
            'last_password_change' => $data['last_password_change'] ?? $current_data['last_password_change'],
            'new_pass_key' => $data['new_pass_key'] ?? $current_data['new_pass_key'],
            'new_pass_key_requested' => $data['new_pass_key_requested'] ?? $current_data['new_pass_key_requested'],
            'admin' => $data['admin'] ?? $current_data['admin'],
            'role' => $current_data['role'],
            'active' => $data['active'] ?? $current_data['active'],
            'default_language' => $data['default_language'] ?? $current_data['default_language'],
            'direction' => $data['direction'] ?? $current_data['direction'],
            'media_path_slug' => $data['media_path_slug'] ?? $current_data['media_path_slug'],
            'is_not_staff' => $data['is_not_staff'] ?? $current_data['is_not_staff'],
            'hourly_rate' => $data['hourly_rate'] ?? $current_data['hourly_rate'],
            'two_factor_auth_enabled' => $data['two_factor_auth_enabled'] ?? $current_data['two_factor_auth_enabled'],
            'two_factor_auth_code' => $data['two_factor_auth_code'] ?? $current_data['two_factor_auth_code'],
            'two_factor_auth_code_requested' => $data['two_factor_auth_code_requested'] ?? $current_data['two_factor_auth_code_requested'],
            'email_signature' => nl2br_save_html($data['email_signature'] ?? $current_data['email_signature']),
            'birthday' => isset($data['birthday']) ? to_sql_date($data['birthday']) : $current_data['birthday'],
            'birthplace' => $data['birthplace'] ?? $current_data['birthplace'],
            'sex' => $data['sex'] ?? $current_data['sex'],
            'marital_status' => $data['marital_status'] ?? $current_data['marital_status'],
            'nation' => $data['nation'] ?? $current_data['nation'],
            'religion' => $data['religion'] ?? $current_data['religion'],
            'identification' => $data['identification'] ?? $current_data['identification'],
            'days_for_identity' => isset($data['days_for_identity']) ? to_sql_date($data['days_for_identity']) : $current_data['days_for_identity'],
            'home_town' => $data['home_town'] ?? $current_data['home_town'],
            'home_province' => $data['home_province'] ?? $current_data['home_province'],
            'home_regency' => $data['home_regency'] ?? $current_data['home_regency'],
            'home_distric' => $data['home_distric'] ?? $current_data['home_distric'],
            'home_village' => $data['home_village'] ?? $current_data['home_village'],
            'home_postal_code' => $data['home_postal_code'] ?? $current_data['home_postal_code'],
            'current_address_is_home_address' => $data['current_address_is_home_address'] ?? $current_data['current_address_is_home_address'],
            'resident' => $data['resident'] ?? $current_data['resident'],
            'current_address' => $data['current_address'] ?? $current_data['current_address'],
            'current_province' => $data['current_province'] ?? $current_data['current_province'],
            'current_regency' => $data['current_regency'] ?? $current_data['current_regency'],
            'current_distric' => $data['current_distric'] ?? $current_data['current_distric'],
            'current_village' => $data['current_village'] ?? $current_data['current_village'],
            'current_postal_code' => $data['current_postal_code'] ?? $current_data['current_postal_code'],
            'telephone' => $data['telephone'] ?? $current_data['telephone'],
            'current_home_status' => $data['current_home_status'] ?? $current_data['current_home_status'],
            'literacy' => $data['literacy'] ?? $current_data['literacy'],
            'orther_infor' => $data['orther_infor'] ?? $current_data['orther_infor'],
            'job_position' => $current_data['job_position'],
            'workplace' => $data['workplace'] ?? $current_data['workplace'],
            'place_of_issue' => $data['place_of_issue'] ?? $current_data['place_of_issue'],
            'account_number' => $data['account_number'] ?? $current_data['account_number'],
            'name_account' => $data['name_account'] ?? $current_data['name_account'],
            'issue_bank' => $data['issue_bank'] ?? $current_data['issue_bank'],
            'records_received' => $data['records_received'] ?? $current_data['records_received'],
            'Personal_tax_code' => $data['Personal_tax_code'] ?? $current_data['Personal_tax_code'],
            'google_auth_secret' => $data['google_auth_secret'] ?? $current_data['google_auth_secret'],
            'team_manage' => $data['team_manage'] ?? $current_data['team_manage'],
            'staff_identifi' => $data['staff_identifi'] ?? $current_data['staff_identifi'],
            'no_kk' => $data['no_kk'] ?? $current_data['no_kk'],
            'status_work' => $data['status_work'] ?? $current_data['status_work'],
            'date_update' => date('Y-m-d'),
        ];

        $staff_data = hooks()->apply_filters('before_update_staff_member', $staff_data, $id);

        if (isset($data['family_relation']) && is_array($data['family_relation'])) {
            $existing_family_relations_data  = $this->staff_model->get_staff_families($id);
            $existing_family_relations_data_ids = array_column($existing_family_relations_data, 'family_relation_id');

            $family_count = count($data['family_relation']);
            for ($i = 0; $i < $family_count; $i++) {
                $data_id = $data['family_relation_id'][$i] ?? null;

                if (empty($data['family_relation'][$i]) || empty($data['family_name'][$i])) {
                    continue;
                }

                if ($data_id && in_array($data_id, $existing_family_relations_data_ids)) {
                    $this->staff_model->update_staff_families(
                        $data_id,
                        $id,
                        $data['family_relation'][$i] ?? $existing_family_relations_data['family_relation'][$i],
                        $data['family_name'][$i] ?? $existing_family_relations_data['family_name'][$i],
                        !empty($data['family_birthday'][$i]) ? to_sql_date($data['family_birthday'][$i]) : $existing_family_relations_data['family_birthday'][$i],
                        $data['family_education'][$i] ?? $existing_family_relations_data['family_education'][$i],
                        $data['family_job'][$i] ?? $existing_family_relations_data['family_job'][$i],
                    );
                    $existing_family_relations_data_ids = array_diff($existing_family_relations_data_ids, [$data_id]);
                    continue;
                } else {
                    $this->staff_model->add_staff_families(
                        $id,
                        $data['family_relation'][$i],
                        $data['family_name'][$i],
                        !empty($data['family_birthday'][$i]) ? to_sql_date($data['family_birthday'][$i]) : null,
                        $data['family_education'][$i] ?? null,
                        $data['family_job'][$i] ?? null
                    );
                    continue;
                }
            }
            foreach ($existing_family_relations_data_ids as $delete_id) {
                $this->staff_model->delete_staff_families($delete_id, $id);
            }
        };

        if (isset($data['education_level']) && is_array($data['education_level'])) {
            $existing_formal_educations_data = $this->staff_model->get_staff_formal_educations($id);
            $existing_ids = array_column($existing_formal_educations_data, 'fe_id');

            $count = count($data['education_level']);
            for ($i = 0; $i < $count; $i++) {
                $data_id = $data['fe_id'][$i] ?? null;

                if (empty($data['education_level'][$i]) || empty($data['instance'][$i])) {
                    continue;
                }

                if ($data_id && in_array($data_id, $existing_ids)) {
                    $this->staff_model->update_staff_formal_education(
                        $data_id,
                        $id,
                        $data['education_level'][$i] ?? $existing_formal_educations_data['education_level'][$i],
                        $data['instance'][$i] ?? $existing_formal_educations_data['instance'][$i],
                        $data['major'][$i] ?? $existing_formal_educations_data['major'][$i],
                        !empty($data['fe_start_date'][$i]) ? to_sql_date($data['fe_start_date'][$i]) : $existing_formal_educations_data['start_date'][$i],
                        !empty($data['graduate'][$i]) ? to_sql_date($data['graduate'][$i]) : $existing_formal_educations_data['graduate'][$i],
                        $data['gpa'][$i] ?? $existing_formal_educations_data['gpa'][$i],
                    );
                    $existing_ids = array_diff($existing_ids, [$data_id]);
                    continue;
                } else {
                    $this->staff_model->add_staff_formal_education(
                        $id,
                        $data['education_level'][$i],
                        $data['instance'][$i],
                        $data['major'][$i],
                        !empty($data['fe_start_date'][$i]) ? to_sql_date($data['fe_start_date'][$i]) : null,
                        !empty($data['graduate'][$i]) ? to_sql_date($data['graduate'][$i]) : null,
                        $data['gpa'][$i] ?? null,
                    );
                    continue;
                }
            }
            foreach ($existing_ids as $delete_id) {
                $this->staff_model->delete_staff_formal_education($delete_id, $id);
            }
        };

        if (isset($data['nfe_name']) && is_array($data['nfe_name'])) {
            $existing_data = $this->staff_model->get_staff_non_formal_educations($id);
            $existing_data_ids = array_column($existing_data, 'nfe_id');

            $count = count($data['nfe_name']);
            for ($i = 0; $i < $count; $i++) {
                $data_id = $data['nfe_id'][$i] ?? null;

                if (empty($data['nfe_name'][$i]) || empty($data['nfe_instance'][$i])) {
                    continue;
                }

                if ($data_id && in_array($data_id, $existing_data_ids)) {
                    $this->staff_model->update_staff_non_formal_education(
                        $data_id,
                        $id,
                        $data['nfe_name'][$i] ?? $existing_data['nfe_name'][$i],
                        $data['nfe_instance'][$i] ?? $existing_data['nfe_instance'][$i],
                        $data['nfe_major'][$i] ?? $existing_data['nfe_major'][$i],
                        !empty($data['nfe_event_date'][$i]) ? to_sql_date($data['nfe_event_date'][$i]) : $existing_data['nfe_event_date'][$i],
                        $data['nfe_note'][$i] ?? $existing_data['nfe_note'][$i],
                    );
                    $existing_data_ids = array_diff($existing_data_ids, [$data_id]);
                    continue;
                } else {
                    $this->staff_model->add_staff_non_formal_education(
                        $id,
                        $data['nfe_name'][$i],
                        $data['nfe_instance'][$i] ?? null,
                        $data['nfe_major'][$i] ?? null,
                        !empty($data['nfe_event_date'][$i]) ? to_sql_date($data['nfe_event_date'][$i]) : null,
                        $data['nfe_note'][$i] ?? null,
                    );
                    continue;
                }
            }
            foreach ($existing_data_ids as $delete_id) {
                $this->staff_model->delete_staff_non_formal_education($delete_id, $id);
            }
        };

        if (isset($data['language_type']) && is_array($data['language_type'])) {
            $existing_data = $this->staff_model->get_staff_language_capacity($id);
            $existing_data_ids = array_column($existing_data, 'lc_id');

            $count = count($data['language_type']);
            for ($i = 0; $i < $count; $i++) {
                $data_id = $data['lc_id'][$i] ?? null;

                if (empty($data['language_type'][$i])) {
                    continue;
                }

                if ($data_id && in_array($data_id, $existing_data_ids)) {
                    $this->staff_model->update_staff_language_capacity(
                        $data_id,
                        $id,
                        $data['language_type'][$i] ?? $existing_data['language_type'][$i],
                        $data['spoken_capability'][$i] ?? $existing_data['spoken_capability'][$i],
                        $data['written_capability'][$i] ?? $existing_data['written_capability'][$i],
                    );
                    $existing_data_ids = array_diff($existing_data_ids, [$data_id]);
                    continue;
                } else {
                    $this->staff_model->add_staff_language_capacity(
                        $id,
                        $data['language_type'][$i],
                        $data['spoken_capability'][$i] ?? 'passive',
                        $data['written_capability'][$i] ?? 'passive',
                    );
                    continue;
                }
            }
            foreach ($existing_data_ids as $delete_id) {
                $this->staff_model->delete_staff_language_capacity($delete_id, $id);
            }
        };

        if (isset($data['skill_type']) && is_array($data['skill_type'])) {
            $existing_data = $this->staff_model->get_staff_skills($id);
            $existing_data_ids = array_column($existing_data, 'skill_id');

            $count = count($data['skill_type']);
            for ($i = 0; $i < $count; $i++) {
                $data_id = $data['skill_id'][$i] ?? null;

                if (empty($data['skill_type'][$i]) || empty($data['skill_name'][$i])) {
                    continue;
                }

                if ($data_id && in_array($data_id, $existing_data_ids)) {
                    $this->staff_model->update_staff_skill(
                        $data_id,
                        $id,
                        $data['skill_type'][$i] ?? $existing_data['skill_type'][$i],
                        $data['skill_name'][$i] ?? $existing_data['skill_name'][$i],
                        $data['skill_description'][$i] ?? $existing_data['skill_description'][$i],
                    );
                    $existing_data_ids = array_diff($existing_data_ids, [$data_id]);
                    continue;
                } else {
                    $this->staff_model->add_staff_skill(
                        $id,
                        $data['skill_type'][$i] ?? null,
                        $data['skill_name'][$i] ?? null,
                        $data['skill_description'][$i] ?? null,
                    );
                    continue;
                }
            }
            foreach ($existing_data_ids as $delete_id) {
                $this->staff_model->delete_staff_skill($delete_id, $id);
            }
        };

        if (isset($data['company_name']) && is_array($data['company_name'])) {
            $existing_data = $this->staff_model->get_staff_working_experience($id);
            $existing_data_ids = array_column($existing_data, 'we_id');

            $count = count($data['company_name']);
            for ($i = 0; $i < $count; $i++) {
                $data_id = $data['we_id'][$i] ?? null;

                if (empty($data['company_name'][$i]) || empty($data['position'][$i])) {
                    continue;
                }

                if ($data_id && in_array($data_id, $existing_data_ids)) {
                    $this->staff_model->update_staff_working_experience(
                        $data_id,
                        $id,
                        $data['company_name'][$i] ?? $existing_data['company_name'][$i],
                        $data['company_field'][$i] ?? $existing_data['company_field'][$i],
                        $data['position'][$i] ?? $existing_data['position'][$i],
                        !empty($data['start_date'][$i]) ? to_sql_date($data['start_date'][$i]) : $existing_data['start_date'][$i],
                        !empty($data['end_date'][$i]) ? to_sql_date($data['end_date'][$i]) : $existing_data['end_date'][$i],
                    );
                    $existing_data_ids = array_diff($existing_data_ids, [$data_id]);
                    continue;
                } else {
                    $this->staff_model->add_staff_working_experience(
                        $id,
                        $data['company_name'][$i],
                        $data['company_field'][$i] ?? null,
                        $data['position'][$i] ?? null,
                        !empty($data['start_date'][$i]) ? to_sql_date($data['start_date'][$i]) : null,
                        !empty($data['end_date'][$i]) ? to_sql_date($data['end_date'][$i]) : null,
                        $data['salary'][$i] ?? null,
                    );
                    continue;
                }
            }
            foreach ($existing_data_ids as $delete_id) {
                $this->staff_model->delete_staff_working_experience($delete_id, $id);
            }
        };

        if (isset($data['ref_name']) && is_array($data['ref_name'])) {
            $existing_data = $this->staff_model->get_staff_referencies($id);
            $existing_data_ids = array_column($existing_data, 'ref_id');

            $count = count($data['ref_name']);
            for ($i = 0; $i < $count; $i++) {
                $data_id = $data['ref_id'][$i] ?? null;

                if (empty($data['ref_name'][$i])) {
                    continue;
                }

                if ($data['ref_relation'][$i] === 'other') {
                    $data['ref_relation'][$i] = $data['ref_other_relation'][$i];
                }

                if ($data_id && in_array($data_id, $existing_data_ids)) {
                    $this->staff_model->update_staff_reference(
                        $data_id,
                        $id,
                        $data['ref_name'][$i] ?? $existing_data['ref_name'][$i],
                        $data['ref_relation'][$i] ?? $existing_data['ref_relation'][$i],
                        $data['ref_phone_number'][$i] ?? $existing_data['ref_phone_number'][$i],
                        $data['ref_company'][$i] ?? $existing_data['ref_company'][$i],
                        $data['ref_position'][$i] ?? $existing_data['ref_position'][$i],
                    );
                    $existing_data_ids = array_diff($existing_data_ids, [$data_id]);
                    continue;
                } else {
                    $this->staff_model->add_staff_reference(
                        $id,
                        $data['ref_name'][$i],
                        $data['ref_relation'][$i] ?? null,
                        $data['ref_phone_number'][$i] ?? null,
                        $data['ref_company'][$i] ?? null,
                        $data['ref_position'][$i] ?? null,
                    );
                    continue;
                }
            }
            foreach ($existing_data_ids as $delete_id) {
                $this->staff_model->delete_staff_reference($delete_id, $id);
            }
        };

        if (isset($data['ec_name']) && is_array($data['ec_name'])) {
            $existing_data = $this->staff_model->get_staff_emergency_contacts($id);
            $existing_data_ids = array_column($existing_data, 'ec_id');

            $count = count($data['ec_name']);
            for ($i = 0; $i < $count; $i++) {
                $data_id = $data['ec_id'][$i] ?? null;

                if (empty($data['ec_name'][$i]) || empty($data['ec_phone_number'][$i])) {
                    continue;
                }

                if ($data_id && in_array($data_id, $existing_data_ids)) {
                    $this->staff_model->update_staff_emergency_contact(
                        $data_id,
                        $id,
                        $data['ec_name'][$i] ?? $existing_data['ec_name'][$i],
                        $data['ec_relation'][$i] ?? $existing_data['ec_relation'][$i],
                        $data['ec_phone_number'][$i] ?? $existing_data['ec_phone_number'][$i],
                    );
                    $existing_data_ids = array_diff($existing_data_ids, [$data_id]);
                    continue;
                } else {
                    $this->staff_model->add_staff_emergency_contact(
                        $id,
                        $data['ec_name'][$i],
                        $data['ec_relation'][$i] ?? null,
                        $data['ec_phone_number'][$i] ?? null,
                    );
                    continue;
                }
            }
            foreach ($existing_data_ids as $delete_id) {
                $this->staff_model->delete_staff_emergency_contact($delete_id, $id);
            }
        };

        if (isset($data['role_id']) && is_array($data['role_id'])) {
            $existing_project_data  = $this->staff_model->get_staff_project_division($id);
            $existing_project_data_ids = array_column($existing_project_data, 'project_id');

            $last_job_position = null;
            $last_role = null;
            $latest_start_date = null;

            $count = count($data['role_id']);
            for ($i = 0; $i < $count; $i++) {
                $data_id = $data['project_id'][$i] ?? null;

                if (empty($data['role_id'][$i]) || empty($data['position_id'][$i])) {
                    continue;
                }

                $start_date = !empty($data['position_start_date'][$i]) ? to_sql_date($data['position_start_date'][$i]) : $existing_project_data['position_start_date'][$i];

                if ($data_id && in_array($data_id, $existing_project_data_ids)) {
                    $this->staff_model->update_staff_project_division(
                        $data_id,
                        $id,
                        $data['role_id'][$i] ?? $existing_project_data['role_id'][$i],
                        $data['position_id'][$i] ?? $existing_project_data['position_id'][$i],
                        $start_date,
                        !empty($data['position_end_date'][$i]) ? to_sql_date($data['position_end_date'][$i]) : $existing_project_data['position_end_date'][$i],
                        $data['as_project'][$i] ?? $existing_project_data['as_project'][$i],
                    );
                    $existing_project_data_ids = array_diff($existing_project_data_ids, [$data_id]);
                } else {
                    $this->staff_model->add_staff_project_division(
                        $id,
                        $data['role_id'][$i],
                        $data['position_id'][$i],
                        $start_date,
                        !empty($data['position_end_date'][$i]) ? to_sql_date($data['position_end_date'][$i]) : $existing_project_data['position_end_date'][$i],
                        $data['as_project'][$i] ?? 'no'
                    );
                }

                // Check if this end date is the latest
                if ($start_date !== null && ($latest_start_date === null || $start_date > $latest_start_date)) {
                    $latest_start_date = $start_date;
                    $last_job_position = $data['position_id'][$i];
                    $last_role = $data['role_id'][$i];
                }
            }
            foreach ($existing_project_data_ids as $delete_id) {
                $this->staff_model->delete_staff_project_division($delete_id, $id);
            }
            if ($last_job_position !== null) {
                $staff_data['job_position'] = $last_job_position;
            }
            if ($last_role !== null) {
                $staff_data['role'] = $last_role;
            }
        };

        $this->db->where('staffid', $id);
        $this->db->update(db_prefix() . 'staff', $staff_data);
        $affectedRows = $this->db->affected_rows() > 0 ? 1 : 0;

        if ($this->db->affected_rows() > 0) {
            $affectedRows++;
        }

        if ($this->update_permissions((isset($staff_data['admin']) && $staff_data['admin'] == 1 ? [] : $permissions), $id)) {
            $affectedRows++;
        }

        $this->db->trans_complete();

        if ($affectedRows > 0 || $this->db->trans_status() !== FALSE) {
            hooks()->do_action('staff_member_updated', $id);
            log_activity('Staff Member Updated [ID: ' . $id . ']');

            return true;
        }

        return false;
    }

    public function delete_staff($id, $transfer_data_to)
    {
        if (!is_numeric($transfer_data_to)) {
            return false;
        }

        if ($id == $transfer_data_to) {
            return false;
        }

        hooks()->do_action('before_delete_staff_member', [
            'id'               => $id,
            'transfer_data_to' => $transfer_data_to,
        ]);

        $name           = get_staff_full_name($id);
        $transferred_to = get_staff_full_name($transfer_data_to);

        $this->db->where('addedfrom', $id);
        $this->db->update(db_prefix() . 'estimates', [
            'addedfrom' => $transfer_data_to,
        ]);

        $this->db->where('sale_agent', $id);
        $this->db->update(db_prefix() . 'estimates', [
            'sale_agent' => $transfer_data_to,
        ]);

        $this->db->where('addedfrom', $id);
        $this->db->update(db_prefix() . 'invoices', [
            'addedfrom' => $transfer_data_to,
        ]);

        $this->db->where('sale_agent', $id);
        $this->db->update(db_prefix() . 'invoices', [
            'sale_agent' => $transfer_data_to,
        ]);

        $this->db->where('addedfrom', $id);
        $this->db->update(db_prefix() . 'expenses', [
            'addedfrom' => $transfer_data_to,
        ]);

        $this->db->where('addedfrom', $id);
        $this->db->update(db_prefix() . 'notes', [
            'addedfrom' => $transfer_data_to,
        ]);

        $this->db->where('userid', $id);
        $this->db->update(db_prefix() . 'newsfeed_post_comments', [
            'userid' => $transfer_data_to,
        ]);

        $this->db->where('creator', $id);
        $this->db->update(db_prefix() . 'newsfeed_posts', [
            'creator' => $transfer_data_to,
        ]);

        $this->db->where('staff_id', $id);
        $this->db->update(db_prefix() . 'projectdiscussions', [
            'staff_id' => $transfer_data_to,
        ]);

        $this->db->where('addedfrom', $id);
        $this->db->update(db_prefix() . 'projects', [
            'addedfrom' => $transfer_data_to,
        ]);

        $this->db->where('addedfrom', $id);
        $this->db->update(db_prefix() . 'creditnotes', [
            'addedfrom' => $transfer_data_to,
        ]);

        $this->db->where('staff_id', $id);
        $this->db->update(db_prefix() . 'credits', [
            'staff_id' => $transfer_data_to,
        ]);

        $this->db->where('staffid', $id);
        $this->db->update(db_prefix() . 'project_files', [
            'staffid' => $transfer_data_to,
        ]);

        $this->db->where('staffid', $id);
        $this->db->update(db_prefix() . 'proposal_comments', [
            'staffid' => $transfer_data_to,
        ]);

        $this->db->where('addedfrom', $id);
        $this->db->update(db_prefix() . 'proposals', [
            'addedfrom' => $transfer_data_to,
        ]);

        $this->db->where('staffid', $id);
        $this->db->update(db_prefix() . 'task_comments', [
            'staffid' => $transfer_data_to,
        ]);

        $this->db->where('addedfrom', $id);
        $this->db->where('is_added_from_contact', 0);
        $this->db->update(db_prefix() . 'tasks', [
            'addedfrom' => $transfer_data_to,
        ]);

        $this->db->where('staffid', $id);
        $this->db->update(db_prefix() . 'files', [
            'staffid' => $transfer_data_to,
        ]);

        $this->db->where('renewed_by_staff_id', $id);
        $this->db->update(db_prefix() . 'contract_renewals', [
            'renewed_by_staff_id' => $transfer_data_to,
        ]);

        $this->db->where('addedfrom', $id);
        $this->db->update(db_prefix() . 'task_checklist_items', [
            'addedfrom' => $transfer_data_to,
        ]);

        $this->db->where('finished_from', $id);
        $this->db->update(db_prefix() . 'task_checklist_items', [
            'finished_from' => $transfer_data_to,
        ]);

        $this->db->where('admin', $id);
        $this->db->update(db_prefix() . 'ticket_replies', [
            'admin' => $transfer_data_to,
        ]);

        $this->db->where('admin', $id);
        $this->db->update(db_prefix() . 'tickets', [
            'admin' => $transfer_data_to,
        ]);

        $this->db->where('addedfrom', $id);
        $this->db->update(db_prefix() . 'leads', [
            'addedfrom' => $transfer_data_to,
        ]);

        $this->db->where('assigned', $id);
        $this->db->update(db_prefix() . 'leads', [
            'assigned' => $transfer_data_to,
        ]);

        $this->db->where('staff_id', $id);
        $this->db->update(db_prefix() . 'taskstimers', [
            'staff_id' => $transfer_data_to,
        ]);

        $this->db->where('addedfrom', $id);
        $this->db->update(db_prefix() . 'contracts', [
            'addedfrom' => $transfer_data_to,
        ]);

        $this->db->where('assigned_from', $id);
        $this->db->where('is_assigned_from_contact', 0);
        $this->db->update(db_prefix() . 'task_assigned', [
            'assigned_from' => $transfer_data_to,
        ]);

        $this->db->where('responsible', $id);
        $this->db->update(db_prefix() . 'leads_email_integration', [
            'responsible' => $transfer_data_to,
        ]);

        $this->db->where('responsible', $id);
        $this->db->update(db_prefix() . 'web_to_lead', [
            'responsible' => $transfer_data_to,
        ]);

        $this->db->where('created_from', $id);
        $this->db->update(db_prefix() . 'subscriptions', [
            'created_from' => $transfer_data_to,
        ]);

        $this->db->where('notify_type', 'specific_staff');
        $web_to_lead = $this->db->get(db_prefix() . 'web_to_lead')->result_array();

        foreach ($web_to_lead as $form) {
            if (!empty($form['notify_ids'])) {
                $staff = unserialize($form['notify_ids']);
                if (is_array($staff)) {
                    if (in_array($id, $staff)) {
                        if (($key = array_search($id, $staff)) !== false) {
                            unset($staff[$key]);
                            $staff = serialize(array_values($staff));
                            $this->db->where('id', $form['id']);
                            $this->db->update(db_prefix() . 'web_to_lead', [
                                'notify_ids' => $staff,
                            ]);
                        }
                    }
                }
            }
        }

        $this->db->where('id', 1);
        $leads_email_integration = $this->db->get(db_prefix() . 'leads_email_integration')->row();

        if ($leads_email_integration->notify_type == 'specific_staff') {
            if (!empty($leads_email_integration->notify_ids)) {
                $staff = unserialize($leads_email_integration->notify_ids);
                if (is_array($staff)) {
                    if (in_array($id, $staff)) {
                        if (($key = array_search($id, $staff)) !== false) {
                            unset($staff[$key]);
                            $staff = serialize(array_values($staff));
                            $this->db->where('id', 1);
                            $this->db->update(db_prefix() . 'leads_email_integration', [
                                'notify_ids' => $staff,
                            ]);
                        }
                    }
                }
            }
        }

        $this->db->where('assigned', $id);
        $this->db->update(db_prefix() . 'tickets', [
            'assigned' => 0,
        ]);

        $this->db->where('staff', 1);
        $this->db->where('userid', $id);
        $this->db->delete(db_prefix() . 'dismissed_announcements');

        $this->db->where('userid', $id);
        $this->db->delete(db_prefix() . 'newsfeed_comment_likes');

        $this->db->where('userid', $id);
        $this->db->delete(db_prefix() . 'newsfeed_post_likes');

        $this->db->where('staff_id', $id);
        $this->db->delete(db_prefix() . 'customer_admins');

        $this->db->where('fieldto', 'staff');
        $this->db->where('relid', $id);
        $this->db->delete(db_prefix() . 'customfieldsvalues');

        $this->db->where('userid', $id);
        $this->db->delete(db_prefix() . 'events');

        $this->db->where('touserid', $id);
        $this->db->delete(db_prefix() . 'notifications');

        $this->db->where('staff_id', $id);
        $this->db->delete(db_prefix() . 'user_meta');

        $this->db->where('staff_id', $id);
        $this->db->delete(db_prefix() . 'project_members');

        $this->db->where('staff_id', $id);
        $this->db->delete(db_prefix() . 'project_notes');

        $this->db->where('creator', $id);
        $this->db->or_where('staff', $id);
        $this->db->delete(db_prefix() . 'reminders');

        $this->db->where('staffid', $id);
        $this->db->delete(db_prefix() . 'staff_departments');

        $this->db->where('staffid', $id);
        $this->db->delete(db_prefix() . 'todos');

        $this->db->where('staff', 1);
        $this->db->where('user_id', $id);
        $this->db->delete(db_prefix() . 'user_auto_login');

        $this->db->where('staff_id', $id);
        $this->db->delete(db_prefix() . 'staff_permissions');

        $this->db->where('staffid', $id);
        $this->db->delete(db_prefix() . 'task_assigned');

        $this->db->where('staffid', $id);
        $this->db->delete(db_prefix() . 'task_followers');

        $this->db->where('staff_id', $id);
        $this->db->delete(db_prefix() . 'pinned_projects');

        $this->db->where('staffid', $id);
        $this->db->delete(db_prefix() . 'staff');
        log_activity('Staff Member Deleted [Name: ' . $name . ', Data Transferred To: ' . $transferred_to . ']');

        hooks()->do_action('staff_member_deleted', [
            'id'               => $id,
            'transfer_data_to' => $transfer_data_to,
        ]);

        return true;
    }
    public function get_staff($id = '', $where = [])
    {
        $select_str = '*,CONCAT(firstname," ",lastname) as full_name';

        // Used to prevent multiple queries on logged in staff to check the total unread notifications in core/AdminController.php
        if (is_staff_logged_in() && $id != '' && $id == get_staff_user_id()) {
            $select_str .= ',(SELECT COUNT(*) FROM ' . db_prefix() . 'notifications WHERE touserid=' . get_staff_user_id() . ' and isread=0) as total_unread_notifications, (SELECT COUNT(*) FROM ' . db_prefix() . 'todos WHERE finished=0 AND staffid=' . get_staff_user_id() . ') as total_unfinished_todos';
        }

        $this->db->select($select_str);
        $this->db->where($where);

        if (is_numeric($id)) {
            $this->db->where('staffid', $id);
            $staff = $this->db->get(db_prefix() . 'staff')->row();

            if ($staff) {
                $staff->permissions = $this->get_staff_permissions($id);
            }

            return $staff;
        }
        $this->db->order_by('firstname', 'desc');

        return $this->db->get(db_prefix() . 'staff')->result_array();
    }
    public function get_staff_permissions($id)
    {
        // Fix for version 2.3.1 tables upgrade
        if (defined('DOING_DATABASE_UPGRADE')) {
            return [];
        }

        $permissions = $this->app_object_cache->get('staff-' . $id . '-permissions');

        if (!$permissions && !is_array($permissions)) {
            $this->db->where('staff_id', $id);
            $permissions = $this->db->get('staff_permissions')->result_array();

            $this->app_object_cache->add('staff-' . $id . '-permissions', $permissions);
        }

        return $permissions;
    }
    public function get_department_name($departmentid)
    {
        return $this->db->query('select tbldepartments.name from tbldepartments where departmentid = ' . $departmentid)->result_array();
    }
    public function update_permissions($permissions, $id)
    {
        $this->db->where('staff_id', $id);
        $this->db->delete(db_prefix() .'staff_permissions');

        $is_staff_member = is_staff_member($id);

        foreach ($permissions as $feature => $capabilities) {
            foreach ($capabilities as $capability) {

                // Maybe do this via hook.
                if ($feature == 'leads' && !$is_staff_member) {
                    continue;
                }

                $this->db->insert(db_prefix() .'staff_permissions', ['staff_id' => $id, 'feature' => $feature, 'capability' => $capability]);
            }
        }

        return true;
    }
    public function get_job_position($id = false)
    {

        if (is_numeric($id)) {
            $this->db->where('position_id', $id);

            return $this->db->get(db_prefix() . 'job_position')->row();
        }

        if ($id == false) {
            return $this->db->query('select * from tbljob_position ORDER BY position_name ASC')->result_array();
        }
    }

    public function get_job_position_arrayid()
    {
        $position = $this->db->query('select * from tbljob_position')->result_array();
        $position_arrray = [];
        foreach ($position as $value) {
            array_push($position_arrray, $value['position_id']);
        }
        return $position_arrray;
    }
    public function add_job_position($data)
    {
        $this->db->insert(db_prefix() . 'job_position', $data);
        $insert_id = $this->db->insert_id();
        return $insert_id;
    }
    public function update_job_position($data, $id)
    {
        $this->db->where('position_id', $id);
        $this->db->update(db_prefix() . 'job_position', $data);
        if ($this->db->affected_rows() > 0) {
            return true;
        }
        return false;
    }
    public function delete_job_position($id)
    {
        $this->db->where('position_id', $id);
        $this->db->delete(db_prefix() . 'job_position');
        if ($this->db->affected_rows() > 0) {
            return true;
        }

        return false;
    }
    public function get_workplace($id = false)
    {
        if (is_numeric($id)) {
            $this->db->where('id', $id);
            return $this->db->get(db_prefix() . 'hr_workplace')->row();
        }
        if ($id == false) {
            return  $this->db->get(db_prefix() . 'hr_workplace')->result_array();
        }
    }
    public function get_workplace_array_id()
    {
        $workplace = $this->db->query('select * from tblhr_workplace')->result_array();
        $workpalce_array = [];
        foreach ($workplace as $value) {
            array_push($workpalce_array, $value['id']);
        }
        return $workpalce_array;
    }
    public function add_workplace($data)
    {
        $this->db->insert(db_prefix() . 'hr_workplace', $data);
        $insert_id = $this->db->insert_id();

        if ($insert_id) {
            return $insert_id;
        }
        return false;
    }
    public function update_workplace($data, $id)
    {
        $this->db->where('id', $id);
        $this->db->update(db_prefix() . 'hr_workplace', $data);

        if ($this->db->affected_rows() > 0) {
            return true;
        }
        return false;
    }
    public function delete_workplace($id)
    {
        $this->db->where('id', $id);
        $this->db->delete(db_prefix() . 'hr_workplace');

        if ($this->db->affected_rows() > 0) {
            return true;
        }

        return false;
    }
    public function get_contracttype_by_id($id)
    {
        return $this->db->query('select * from tblstaff_contracttype where id_contracttype = ' . $id)->result_array();
    }
    // Pastikan nama kolom sesuai dengan struktur tabel
    public function get_contracttype()
    {
        return $this->db->query('select * from tblstaff_contracttype')->result_array();
    }
    public function get_employmentcontract()
    {
        return $this->db->query('select * from tbl_employmentcontract')->result_array();
    }
    public function get_typeofworker()
    {
        return $this->db->query('select * from tbl_typeofworker')->result_array();
    }
    public function get_contractprovider()
    {
        return $this->db->query('select * from tbl_contractprovider')->result_array();
    }

    public function add_contract_type($data)
    {
        $this->db->insert(db_prefix() . 'staff_contracttype', $data);
        $insert_id = $this->db->insert_id();
        return $insert_id;
    }
    public function update_contract_type($data, $id)
    {
        $this->db->where('id_contracttype', $id);
        $this->db->update(db_prefix() . 'staff_contracttype', $data);
        if ($this->db->affected_rows() > 0) {
            return true;
        }
        return false;
    }
    public function delete_contract_type($id)
    {
        $this->db->where('id_contracttype', $id);
        $this->db->delete(db_prefix() . 'staff_contracttype');
        if ($this->db->affected_rows() > 0) {
            return true;
        }

        return false;
    }
    public function get_allowance_type($id = false)
    {
        if (is_numeric($id)) {
            $this->db->where('id', $id);

            return $this->db->get(db_prefix() . 'allowance_type')->row();
        }

        if ($id == false) {
            return  $this->db->get(db_prefix() . 'allowance_type')->result_array();
        }
    }
    public function add_allowance_type($data)
    {
        $this->db->insert(db_prefix() . 'allowance_type', $data);
        $insert_id = $this->db->insert_id();
        return $insert_id;
    }
    public function update_allowance_type($data, $id)
    {
        $this->db->where('type_id', $id);
        $this->db->update(db_prefix() . 'allowance_type', $data);
        if ($this->db->affected_rows() > 0) {
            return true;
        }
        return false;
    }
    public function delete_allowance_type($id)
    {
        $this->db->where('type_id', $id);
        $this->db->delete(db_prefix() . 'allowance_type');
        if ($this->db->affected_rows() > 0) {
            return true;
        }

        return false;
    }
    public function get_salary_form($id = false)
    {
        if (is_numeric($id)) {
            $this->db->where('id', $id);

            return $this->db->get(db_prefix() . 'salary_form')->row();
        }

        if ($id == false) {
            return $this->db->query('select * from tblsalary_form')->result_array();
        }
    }
    public function add_salary_form($data)
    {
        $this->db->insert(db_prefix() . 'salary_form', $data);
        $insert_id = $this->db->insert_id();
        return $insert_id;
    }
    public function update_salary_form($data, $id)
    {
        $this->db->where('form_id', $id);
        $this->db->update(db_prefix() . 'salary_form', $data);
        if ($this->db->affected_rows() > 0) {
            return true;
        }
        return false;
    }
    public function delete_salary_form($id)
    {
        $this->db->where('form_id', $id);
        $this->db->delete(db_prefix() . 'salary_form');
        if ($this->db->affected_rows() > 0) {
            return true;
        }

        return false;
    }
    // public function get_contract($id){
    //     return $this->db->query('select * from tblstaff_contract where id_contract = '.$id)->result_array();
    // }
    // public function get_contract($id)
    // {
    //     $this->db->select('tblstaff_contract.*, tw.tipe_pekerja, cp.workprovidername')
    //         ->from('tblstaff_contract')
    //         ->join('tbl_typeofworker tw', 'tw.id = tblstaff_contract.type_worker_id', 'left')
    //         ->join('tbl_contractprovider cp', 'cp.id = tblstaff_contract.provider_id', 'left')
    //         ->where('tblstaff_contract.id_contract', $id);

    //     return $this->db->get()->result_array();
    // }
    public function get_contract($id)
    {
        $this->db->select('tblstaff_contract.*, tw.tipe_pekerja, cp.workprovidername, s.staff_identifi as staff_identifi')
            ->from('tblstaff_contract')
            ->join('tbl_typeofworker tw', 'tw.id = tblstaff_contract.type_worker_id', 'left')
            ->join('tbl_contractprovider cp', 'cp.id = tblstaff_contract.provider_id', 'left')
            ->join('tblstaff s', 's.staffid = tblstaff_contract.staff', 'left');

        if (is_numeric($id)) {
            $this->db->where('tblstaff_contract.id_contract', $id);
        }

        $result = $this->db->get()->result_array();
        return $result;
    }
    public function get_contract_detail($id)
    {
        return $this->db->query('select * from tblstaff_contract_detail where staff_contract_id = ' . $id)->result_array();
    }

    public function add_contract($data)
    {

        $data['sign_day']    = to_sql_date($data['sign_day']);

        // $since_dates, $allowance_type, $contract_expense, and $salary_form are not used anymore, delete at will

        $contract_status_id = '';
        $type_worker_id = '';
        $provider_id = '';

        if (isset($data['since_date'])) {
            $since_dates = $data['since_date'];
            unset($data['since_date']);
        }

        if (isset($data['start_valid'])) {
            $start_valids = $data['start_valid'];
            unset($data['start_valid']);
        }

        if (isset($data['end_valid'])) {
            $end_valids = $data['end_valid'];
            unset($data['end_valid']);
        }

        if (isset($data['contract_status'])) {
            $contract_statuses = $data['contract_status'];
            $contract_status_id = $contract_statuses[0];
            unset($data['contract_status']);
        }

        if (isset($data['contract_note'])) {
            $contract_note = $data['contract_note'];
            unset($data['contract_note']);
        }

        if (isset($data['salary_form'])) {
            $salary_forms = $data['salary_form'];
            unset($data['salary_form']);
        }
        if (isset($data['contract_expense'])) {
            $contract_expenses = $data['contract_expense'];
            unset($data['contract_expense']);
        }

        if (isset($data['allowance_type'])) {
            $allowance_type = $data['allowance_type'];
            unset($data['allowance_type']);
        }

        if (isset($data['allowance_expense'])) {
            $allowance_expense = $data['allowance_expense'];
            unset($data['allowance_expense']);
        }

        if (isset($data['job_position'])) {
            $job_position = $data['job_position'];
            unset($data['job_position']);
        }

        if (isset($data['type_worker_id'])) {
            $type_worker_ids = $data['type_worker_id'];
            $type_worker_id = $type_worker_ids[0];
            unset($data['type_worker_id']);
        }
        if (isset($data['employment_status_id'])) {
            $employment_status_ids = $data['employment_status_id'];
            unset($data['employment_status_id']);
        }

        if (isset($data['provider_id'])) {
            $provider_ids = $data['provider_id'];
            $provider_id = $provider_ids[0];
            unset($data['provider_id']);
        }
        $selected_staff_id = '';

        if (isset($data['staff'])) {
            $selected_staff_id = $data['staff'];
        }


        // $query = $this->db->get(db_prefix() . 'staff');
        // $result = $query->row();
        // $padded_staff_id = str_pad($selected_staff_id, 5, '0', STR_PAD_LEFT);

        // $staff_identifi = $contract_status_id . $type_worker_id . $provider_id . $padded_staff_id;

        // Update staff table with new staff_identifi
        // $this->db->where('staffid', $selected_staff_id);
        // $this->db->update(db_prefix() . 'staff', ['staff_identifi' => $staff_identifi]);
        
        if (!empty($start_valids)) {
            $latest_index = array_search(max(array_map('to_sql_date', $start_valids)), array_map('to_sql_date', $start_valids));

            $current_type_worker = isset($type_worker_ids[$latest_index]) ? $type_worker_ids[$latest_index] : null;
            $current_provider = isset($provider_ids[$latest_index]) ? $provider_ids[$latest_index] : null;
            $current_employment_status = isset($employment_status_ids[$latest_index]) ? $employment_status_ids[$latest_index] : null;
            $employment_contract = isset($contract_statuses[$latest_index]) ? $contract_statuses[$latest_index] : null;
    
            // Create staff_identifi for this record
            $padded_staff_id = str_pad($selected_staff_id, 5, '0', STR_PAD_LEFT);
            $staff_identifi = $employment_contract . $current_type_worker . $current_provider . $padded_staff_id;

            $latest_start_valid = to_sql_date($start_valids[$latest_index]);
            $corresponding_end_valid = isset($end_valids[$latest_index]) ? to_sql_date($end_valids[$latest_index]) : null;
            $corresponding_contract_status = isset($contract_statuses[$latest_index]) ? $contract_statuses[$latest_index] : null;

            $data['start_valid'] = $latest_start_valid;
            $data['end_valid'] = $corresponding_end_valid;
            $data['contract_status'] = $corresponding_contract_status;
            
            $this->db->where('staffid', $selected_staff_id);
            $this->db->update(db_prefix() . 'staff', ['staff_identifi' => $staff_identifi]);
                        //SKEMA JATAH CUTI 2 : PER KONTRAK
            // $total_current_data = count($start_valids);
            // $this->db->where('id_contract', $id);
            // $total_existing_data = $this->db->count_all_results(db_prefix() . 'contract_dates');

            // $start_contract = new DateTime($latest_start_valid);
            // $end_contract = new DateTime($corresponding_end_valid);
            // $contract_year = date('Y', strtotime($corresponding_end_valid));
            // $duration = $start_contract->diff($end_contract);
            // $max_days_off = $duration->m;

            // $this->db->where('staffid', $selected_staff_id);
            // $data_staff_leave = $this->db->get(db_prefix().'timesheets_day_off')->row();
            // if($data_staff_leave){
            //     $data_update = [
            //         'total' => $max_days_off,
            //         'year'  => $contract_year,
            //     ];
            //     if($total_current_data == $total_existing_data){
            //         $data_update['remain'] = $max_days_off - $data_staff_leave->days_off; 
            //     } else {
            //         $data_update['remain'] = $max_days_off;
            //         $data_update['days_off'] = 0;
            //     }
            //     $this->db->where('staffid', $selected_staff_id);
            //     $this->db->update(db_prefix().'timesheets_day_off',$data_update);
            // } else {
            //     $data_update = [
            //         'staffid'   => $selected_staff_id,
            //         'year'      => $contract_year,
            //         'total'     => $max_days_off,
            //         'remain'    => $max_days_off,
            //         'days_off'  => 0
            //     ];
            //     $this->db->insert(db_prefix().'timesheets_day_off',$data_update);
            // }            

            // SKEMA JATAH CUTI 1 : AKUMULASI
            $total_leave_days = 0;
            foreach ($start_valids as $index => $start_value){
                $start_contract = new DateTime(to_sql_date($start_value));
                $end_contract = new DateTime(to_sql_date($end_valids[$index]));
                $duration = $start_contract->diff($end_contract);
                $total_months = ($duration->y * 12) + $duration->m;
                $total_leave_days += $total_months;
            }

            $contract_year = date('Y', strtotime($corresponding_end_valid));

            $this->db->where('staffid', $selected_staff_id);
            $data_staff_leave = $this->db->get(db_prefix().'timesheets_day_off')->row();
            if($data_staff_leave) {
                $data_update = [
                    'total'     => $total_leave_days,
                    'year'      => $contract_year,
                    'days_off'  => $data_staff_leave->days_off,
                    'remain'    => $total_leave_days - $data_staff_leave->days_off
                ];
                $this->db->where('staffid', $selected_staff_id);
                $this->db->update(db_prefix().'timesheets_day_off', $data_update);
            } else {
                $data_update =[
                    'staffid'   => $selected_staff_id,
                    'year'      => $contract_year,
                    'total'     => $total_leave_days,
                    'remain'    => $total_leave_days,
                    'days_off'  => 0
                ];
                $this->db->insert(db_prefix().'timesheets_day_off', $data_update);
            }
        }

        $contract_onboards = [];
        if (isset($data['contract_onboards'])) {
            $contract_onboards = $data['contract_onboards'];
            unset($data['contract_onboards']);
        }


        $this->db->insert(db_prefix() . 'staff_contract', $data);
        $insert_id = $this->db->insert_id();

        if ($insert_id) {

            // $since_dates, $allowance_type, $contract_expense, and $salary_form are not used anymore, delete at will
            foreach ($since_dates as $key => $value) {
                $row = [];

                $row['staff_contract_id'] = $insert_id;
                $row['since_date'] = to_sql_date($value);

                $expenses = [];
                foreach ($salary_forms[$key] as $k => $value) {
                    $note = [];
                    $note['type'] = $value;
                    $note['value'] = $contract_expenses[$key][$k];
                    $expenses[] = $note;
                }

                $allowance = [];
                foreach ($allowance_type[$key] as $h => $value) {
                    $note = [];
                    $note['type'] = $value;
                    $note['value'] = $allowance_expense[$key][$h];
                    $allowance[] = $note;
                }


                $row['contract_note'] = $contract_note[$key];
                $row['contract_salary_expense'] = json_encode($expenses);
                $row['contract_allowance_expense'] = json_encode($allowance);
                $this->db->insert(db_prefix() . 'staff_contract_detail', $row);
            }

            foreach ($start_valids as $key => $start_value) {
                $current_type_worker = isset($type_worker_ids[$key]) ? $type_worker_ids[$key] : null;
                $current_provider = isset($provider_ids[$key]) ? $provider_ids[$key] : null;
                $current_employment_status = isset($employment_status_ids[$key]) ? $employment_status_ids[$key] : null;
                $employment_contract = isset($contract_statuses[$key]) ? $contract_statuses[$key] : null;

                // Create staff_identifi for this record
                $padded_staff_id = str_pad($selected_staff_id, 5, '0', STR_PAD_LEFT);
                $staff_identifi = $employment_contract . $current_type_worker . $current_provider . $padded_staff_id;

                $row = [
                    'id_contract' => $insert_id,
                    'start_valid' => to_sql_date($start_value),
                    'end_valid' => isset($end_valids[$key]) ? to_sql_date($end_valids[$key]) : null,
                    'contract_status' => isset($contract_statuses[$key]) ? $contract_statuses[$key] : null,
                    'type_worker_id' => isset($type_worker_ids[$key]) ? $type_worker_ids[$key] : null,
                    'employment_status_id' => isset($employment_status_ids[$key]) ? $employment_status_ids[$key] : null,
                    'provider_id' => isset($provider_ids[$key]) ? $provider_ids[$key] : null,
                    'staff_identifi' => $staff_identifi
                ];
                // var_dump($row);
                $this->db->insert(db_prefix() . 'contract_dates', $row);
            }

            $this->update_contract_onboard($contract_onboards, $insert_id);
        }

        return $insert_id;
    }
    public function update_contract($data, $id)
    {
        // $since_dates, $allowance_type, $contract_expense, and $salary_form are not used anymore, delete at will

        if (isset($data['staff_iden'])) {
            unset($data['staff_iden']);
        }

        // Ambil nilai dari form atau set default jika tidak ada
        $contract_status_id = isset($data['contract_status']) ? $data['contract_status'] : '';
        $type_worker_id = isset($data['type_worker_id']) ? $data['type_worker_id'] : '';
        $provider_id = isset($data['provider_id']) ? $data['provider_id'] : '';
        $selected_staff_id = '';

        if (isset($data['staff'])) {
            $selected_staff_id = $data['staff'];
        }

        $data['sign_day']    = to_sql_date($data['sign_day']);

        if (isset($data['since_date'])) {
            $since_dates = $data['since_date'];
            unset($data['since_date']);
        }
        if (isset($data['contract_note'])) {
            $contract_note = $data['contract_note'];
            unset($data['contract_note']);
        }
        if (isset($data['salary_form'])) {
            $salary_forms = $data['salary_form'];
            unset($data['salary_form']);
        }
        if (isset($data['contract_expense'])) {
            $contract_expenses = $data['contract_expense'];
            unset($data['contract_expense']);
        }
        if (isset($data['allowance_type'])) {
            $allowance_type = $data['allowance_type'];
            unset($data['allowance_type']);
        }

        if (isset($data['allowance_expense'])) {
            $allowance_expense = $data['allowance_expense'];
            unset($data['allowance_expense']);
        }

        if (isset($data['job_position'])) {
            $job_position = $data['job_position'];
            unset($data['job_position']);
        }

        if (isset($data['start_valid'])) {
            $start_valids = $data['start_valid'];
            unset($data['start_valid']);
        }

        if (isset($data['end_valid'])) {
            $end_valids = $data['end_valid'];
            unset($data['end_valid']);
        }

        if (isset($data['contract_status'])) {
            $contract_statuses = $data['contract_status'];
            unset($data['contract_status']);
        }
        if (isset($data['type_worker_id'])) {
            $type_worker_ids = $data['type_worker_id'];
            unset($data['type_worker_id']);
        }

        if (isset($data['employment_status_id'])) {
            $employment_status_ids = $data['employment_status_id'];
            unset($data['employment_status_id']);
        }

        if (isset($data['provider_id'])) {
            $provider_ids = $data['provider_id'];
            unset($data['provider_id']);
        }

        if (!empty($start_valids)) {
            $latest_index = array_search(max(array_map('to_sql_date', $start_valids)), array_map('to_sql_date', $start_valids));
            $latest_start_valid = to_sql_date($start_valids[$latest_index]);
            $corresponding_end_valid = isset($end_valids[$latest_index]) ? to_sql_date($end_valids[$latest_index]) : null;
            $corresponding_contract_status = isset($contract_statuses[$latest_index]) ? $contract_statuses[$latest_index] : null;

            $current_type_worker = isset($type_worker_ids[$latest_index]) ? $type_worker_ids[$latest_index] : null;
            $current_provider = isset($provider_ids[$latest_index]) ? $provider_ids[$latest_index] : null;
            $current_employment_status = isset($employment_status_ids[$latest_index]) ? $employment_status_ids[$latest_index] : null;
            $employment_contract = isset($contract_statuses[$latest_index]) ? $contract_statuses[$latest_index] : null;

            $padded_staff_id = str_pad($selected_staff_id, 5, '0', STR_PAD_LEFT);
            $staff_identifi = $employment_contract . $current_type_worker . $current_provider . $padded_staff_id;

            $data['start_valid'] = $latest_start_valid;
            $data['end_valid'] = $corresponding_end_valid;
            $data['contract_status'] = $corresponding_contract_status;
            $this->db->where('staffid', $selected_staff_id);
            $this->db->update(db_prefix() . 'staff', ['staff_identifi' => $staff_identifi]);

            //SKEMA JATAH CUTI 2 : PER KONTRAK
            // $total_current_data = count($start_valids);
            // $this->db->where('id_contract', $id);
            // $total_existing_data = $this->db->count_all_results(db_prefix() . 'contract_dates');

            // $start_contract = new DateTime($latest_start_valid);
            // $end_contract = new DateTime($corresponding_end_valid);
            // $contract_year = date('Y', strtotime($corresponding_end_valid));
            // $duration = $start_contract->diff($end_contract);
            // $max_days_off = $duration->m;

            // $this->db->where('staffid', $selected_staff_id);
            // $data_staff_leave = $this->db->get(db_prefix().'timesheets_day_off')->row();
            // if($data_staff_leave){
            //     $data_update = [
            //         'total' => $max_days_off,
            //         'year'  => $contract_year,
            //     ];
            //     if($total_current_data == $total_existing_data){
            //         $data_update['remain'] = $max_days_off - $data_staff_leave->days_off; 
            //     } else {
            //         $data_update['remain'] = $max_days_off;
            //         $data_update['days_off'] = 0;
            //     }
            //     $this->db->where('staffid', $selected_staff_id);
            //     $this->db->update(db_prefix().'timesheets_day_off',$data_update);
            // } else {
            //     $data_update = [
            //         'staffid'   => $selected_staff_id,
            //         'year'      => $contract_year,
            //         'total'     => $max_days_off,
            //         'remain'    => $max_days_off,
            //         'days_off'  => 0
            //     ];
            //     $this->db->insert(db_prefix().'timesheets_day_off',$data_update);
            // }            

            // SKEMA JATAH CUTI 1 : AKUMULASI
            $total_leave_days = 0;
            foreach ($start_valids as $index => $start_value){
                $start_contract = new DateTime(to_sql_date($start_value));
                $end_contract = new DateTime(to_sql_date($end_valids[$index]));
                $duration = $start_contract->diff($end_contract);
                $total_months = ($duration->y * 12) + $duration->m;
                $total_leave_days += $total_months;
            }

            $contract_year = date('Y', strtotime($corresponding_end_valid));

            $this->db->where('staffid', $selected_staff_id);
            $data_staff_leave = $this->db->get(db_prefix().'timesheets_day_off')->row();
            if($data_staff_leave) {
                $data_update = [
                    'total'     => $total_leave_days,
                    'year'      => $contract_year,
                    'days_off'  => $data_staff_leave->days_off,
                    'remain'    => $total_leave_days - $data_staff_leave->days_off
                ];
                $this->db->where('staffid', $selected_staff_id);
                $this->db->update(db_prefix().'timesheets_day_off', $data_update);
            } else {
                $data_update =[
                    'staffid'   => $selected_staff_id,
                    'year'      => $contract_year,
                    'total'     => $total_leave_days,
                    'remain'    => $total_leave_days,
                    'days_off'  => 0
                ];
                $this->db->insert(db_prefix().'timesheets_day_off', $data_update);
            }
        }

        $contract_onboards = [];
        if (isset($data['contract_onboards'])) {
            $contract_onboards = $data['contract_onboards'];
            unset($data['contract_onboards']);
        }


        $this->db->where('id_contract', $id);
        $this->db->update(db_prefix() . 'staff_contract', $data);

        $contract_detail_id = $this->db->query('select cd.contract_detail_id from ' . db_prefix() . 'staff_contract_detail as cd where cd.staff_contract_id = ' . $id)->result_array();
        $contract_dates_id = $this->db->query('select c.id from ' . db_prefix() . 'contract_dates as c where c.id_contract = ' . $id)->result_array();

        // $since_dates, $allowance_type, $contract_expense, and $salary_form are not used anymore, delete at will
        foreach ($since_dates as $key => $value) {

            if ($key > count($contract_detail_id)) {
                $row_insert = [];
                $row_insert['staff_contract_id'] = $id;
                $row_insert['since_date'] = to_sql_date($value);
                $expenses = [];
                foreach ($salary_forms[$key] as $k => $value) {
                    $note_insert = [];
                    $note_insert['type'] = $value;
                    $note_insert['value'] = $contract_expenses[$key][$k];
                    $expenses[] = $note_insert;
                }

                $allowance = [];
                foreach ($allowance_type[$key] as $h => $value) {
                    $note_insert = [];
                    $note_insert['type'] = $value;
                    $note_insert['value'] = $allowance_expense[$key][$h];
                    $allowance[] = $note_insert;
                }


                $row_insert['contract_note'] = $contract_note[$key];
                $row_insert['contract_salary_expense'] = json_encode($expenses);
                $row_insert['contract_allowance_expense'] = json_encode($allowance);
                $this->db->insert(db_prefix() . 'staff_contract_detail', $row_insert);
            } else {

                $row = [];
                $row['since_date'] = to_sql_date($value);
                $expenses = [];
                foreach ($salary_forms[$key] as $k => $value) {
                    $note = [];
                    $note['type'] = $value;
                    $note['value'] = $contract_expenses[$key][$k];
                    $expenses[] = $note;
                }

                $allowance = [];
                foreach ($allowance_type[$key] as $h => $value) {
                    $note = [];
                    $note['type'] = $value;
                    $note['value'] = $allowance_expense[$key][$h];
                    $allowance[] = $note;
                }
                $row['staff_contract_id'] = $id;
                $row['contract_note'] = $contract_note[$key];
                $row['contract_salary_expense'] = json_encode($expenses);
                $row['contract_allowance_expense'] = json_encode($allowance);

                $this->db->where('contract_detail_id', $contract_detail_id[$key - 1]['contract_detail_id']);
                $this->db->update(db_prefix() . 'staff_contract_detail', $row);
            }
            $count_contract_dt = count($contract_detail_id);
            if (count($since_dates) < $count_contract_dt) {
                foreach ($contract_detail_id as $key_contract_dt => $contract_dt_value) {
                    if (($key_contract_dt + 1) > count($since_dates)) {
                        $this->db->where('contract_detail_id', $contract_dt_value['contract_detail_id']);
                        $this->db->delete(db_prefix() . 'staff_contract_detail');
                    }
                }
            }
        }

        foreach ($start_valids as $key => $start_value) {
            if ($key >= count($contract_dates_id)) {

                $current_type_worker = isset($type_worker_ids[$key]) ? $type_worker_ids[$key] : null;
                $current_provider = isset($provider_ids[$key]) ? $provider_ids[$key] : null;
                $current_employment_status = isset($employment_status_ids[$key]) ? $employment_status_ids[$key] : null;
                $employment_contract = isset($contract_statuses[$key]) ? $contract_statuses[$key] : null;

                // Create staff_identifi for this record
                $padded_staff_id = str_pad($selected_staff_id, 5, '0', STR_PAD_LEFT);
                $staff_identifi = $employment_contract . $current_type_worker . $current_provider . $padded_staff_id;

                // Insert new row
                $row_insert = [];
                $row_insert['id_contract'] = $id;
                $row_insert['start_valid'] = to_sql_date($start_value);
                $row_insert['end_valid'] = isset($end_valids[$key]) ? to_sql_date($end_valids[$key]) : null;
                $row_insert['contract_status'] = isset($contract_statuses[$key]) ? $contract_statuses[$key] : null;
                $row_insert['type_worker_id'] = isset($type_worker_ids[$key]) ? $type_worker_ids[$key] : null;
                $row_insert['employment_status_id'] = isset($employment_status_ids[$key]) ? $employment_status_ids[$key] : null;
                $row_insert['provider_id'] = isset($provider_ids[$key]) ? $provider_ids[$key] : null;
                $row_insert['staff_identifi'] = $staff_identifi;
                var_dump($row_insert);
                $this->db->insert(db_prefix() . 'contract_dates', $row_insert);
            } else {

                $current_type_worker = isset($type_worker_ids[$key]) ? $type_worker_ids[$key] : null;
                $current_provider = isset($provider_ids[$key]) ? $provider_ids[$key] : null;
                $current_employment_status = isset($employment_status_ids[$key]) ? $employment_status_ids[$key] : null;
                $employment_contract = isset($contract_statuses[$key]) ? $contract_statuses[$key] : null;

                // Create staff_identifi for this record
                $padded_staff_id = str_pad($selected_staff_id, 5, '0', STR_PAD_LEFT);
                $staff_identifi = $employment_contract . $current_type_worker . $current_provider . $padded_staff_id;

                // Update existing row
                $row = [];
                $row['id_contract'] = $id;
                $row['start_valid'] = to_sql_date($start_value);
                $row['end_valid'] = isset($end_valids[$key]) ? to_sql_date($end_valids[$key]) : null;
                $row['contract_status'] = isset($contract_statuses[$key]) ? $contract_statuses[$key] : null;
                $row['type_worker_id'] = isset($type_worker_ids[$key]) ? $type_worker_ids[$key] : null;
                $row['employment_status_id'] = isset($employment_status_ids[$key]) ? $employment_status_ids[$key] : null;
                $row['provider_id'] = isset($provider_ids[$key]) ? $provider_ids[$key] : null;
                $row['staff_identifi'] = $staff_identifi;

                var_dump($row);
                $this->db->where('id', $contract_dates_id[$key]['id']);
                $this->db->update(db_prefix() . 'contract_dates', $row);
            }
        }

        // Track which IDs were updated
        $updated_ids = [];
        foreach ($start_valids as $key => $start_value) {
            if ($key < count($contract_dates_id)) {
                $updated_ids[] = $contract_dates_id[$key]['id'];
            }
        }

        // Delete all records that weren't updated
        foreach ($contract_dates_id as $date) {
            if (!in_array($date['id'], $updated_ids)) {
                $this->db->where('id', $date['id']);
                $this->db->delete(db_prefix() . 'contract_dates');
            }
        }

        if ($this->db->affected_rows() > 0) {
            return true;
        }

        return false;
    }

    public function delete_contract($id)
    {
        // Start by deleting attachments
        $attachments = $this->db->where('rel_id', $id)
            ->where('rel_type', 'hrm_contract_file')
            ->get(db_prefix() . 'files')
            ->result();

        foreach ($attachments as $attachment) {
            $this->delete_hrm_contract_attachment($attachment->id);
        }

        // Delete contract records from 'staff_contract', 'staff_contract_detail', and 'contract_dates'
        $this->db->where('id_contract', $id);
        $this->db->delete(db_prefix() . 'staff_contract');

        $this->db->where('staff_contract_id', $id);
        $this->db->delete(db_prefix() . 'staff_contract_detail');

        $this->db->where('id_contract', $id);
        $this->db->delete(db_prefix() . 'contract_dates');

        $this->db->where('id_contract', $id);
        $this->db->delete(db_prefix() . 'contract_onboard');

        // Check if any rows were affected (for at least one of the deletions)
        if ($this->db->affected_rows() > 0) {
            // Attempt to delete the contract's folder if it exists
            $contract_folder = HRM_MODULE_UPLOAD_FOLDER . '/contracts/' . $id;
            if (is_dir($contract_folder)) {
                $other_attachments = list_files($contract_folder);
                if (count($other_attachments) == 0) {
                    delete_dir($contract_folder);
                }
            }

            return true;
        }

        return false;
    }

    public function get_duration()
    {
        return $this->db->query('SELECT duration, unit FROM tblstaff_contracttype group by duration, unit')->result_array();
    }
    public function contract_form($data)
    {
        //hrm_contract_form
        $save = json_decode(get_hrm_option('hrm_contract_form'));
        $save[] = $data;
        $val = '';
        foreach ($save as $s) {
            if ($val == '') {
                $val .= '["' . $s . '"';
            } else {
                $val .= ', "' . $s . '"';
            }
        }
        if ($val != '') {
            $val .= ']';
        }
        $this->db->where('option_name', 'hrm_contract_form');
        $this->db->update(db_prefix() . 'hrm_option', [
            'option_val' => $val,
        ]);
    }

    public function get_records_received($id)
    {
        return $this->db->query('select tblstaff.records_received from tblstaff where staffid = ' . $id)->row();
    }

    public function add_attachment_to_database($rel_id, $rel_type, $attachment, $external = false)
    {
        $data['dateadded'] = date('Y-m-d H:i:s');
        $data['rel_id']    = $rel_id;
        if (!isset($attachment[0]['staffid'])) {
            $data['staffid'] = get_staff_user_id();
        } else {
            $data['staffid'] = $attachment[0]['staffid'];
        }

        if (isset($attachment[0]['task_comment_id'])) {
            $data['task_comment_id'] = $attachment[0]['task_comment_id'];
        }

        $data['rel_type'] = $rel_type;

        if (isset($attachment[0]['contact_id'])) {
            $data['contact_id']          = $attachment[0]['contact_id'];
            $data['visible_to_customer'] = 1;
            if (isset($data['staffid'])) {
                unset($data['staffid']);
            }
        }

        $data['attachment_key'] = app_generate_hash();

        if ($external == false) {
            $data['file_name'] = $attachment[0]['file_name'];
            $data['filetype']  = $attachment[0]['filetype'];
        } else {
            $path_parts            = pathinfo($attachment[0]['name']);
            $data['file_name']     = $attachment[0]['name'];
            $data['external_link'] = $attachment[0]['link'];
            $data['filetype']      = !isset($attachment[0]['mime']) ? get_mime_by_extension('.' . $path_parts['extension']) : $attachment[0]['mime'];
            $data['external']      = $external;
            if (isset($attachment[0]['thumbnailLink'])) {
                $data['thumbnail_link'] = $attachment[0]['thumbnailLink'];
            }
        }
        $this->db->insert(db_prefix() . 'files', $data);
        $insert_id = $this->db->insert_id();


        return $insert_id;
    }

    public function get_hrm_attachments($staffid)
    {


        $this->db->order_by('dateadded', 'desc');
        $this->db->where('rel_id', $staffid);
        $this->db->where('rel_type', 'hrm_staff_file');

        return $this->db->get(db_prefix() . 'files')->result_array();
    }

    public function get_hrm_attachments_delete($id)
    {

        if (is_numeric($id)) {
            $this->db->where('id', $id);

            return $this->db->get(db_prefix() . 'files')->row();
        }
    }

    //function get file for hrm staff
    public function get_file($id, $rel_id = false)
    {
        if (is_client_logged_in()) {
            $this->db->where('visible_to_customer', 1);
        }
        $this->db->where('id', $id);
        $file = $this->db->get('tblfiles')->row();

        if ($file && $rel_id) {
            if ($file->rel_id != $rel_id) {
                return false;
            }
        }

        return $file;
    }

    //delete staff attchement
    public function delete_hrm_staff_attachment($attachment_id)
    {
        $deleted    = false;
        $attachment = $this->get_hrm_attachments_delete($attachment_id);
        if ($attachment) {
            if (empty($attachment->external)) {
                unlink(HRM_MODULE_UPLOAD_FOLDER . '/' . $attachment->rel_id . '/' . $attachment->file_name);
            }
            $this->db->where('id', $attachment->id);
            $this->db->delete(db_prefix() . 'files');
            if ($this->db->affected_rows() > 0) {
                $deleted = true;
                log_activity('Contract Attachment Deleted [ContractID: ' . $attachment->rel_id . ']');
            }

            if (is_dir(HRM_MODULE_UPLOAD_FOLDER . '/' . $attachment->rel_id)) {

                $other_attachments = list_files(HRM_MODULE_UPLOAD_FOLDER . '/' . $attachment->rel_id);
                if (count($other_attachments) == 0) {
                    // okey only index.html so we can delete the folder also
                    delete_dir(HRM_MODULE_UPLOAD_FOLDER . '/' . $attachment->rel_id);
                }
            }
        }

        return $deleted;
    }


    public function get_position_by_division($divId)
    {
        if (is_numeric($divId)) {
            $this->db->where('division', $divId);
            return $this->db->get(db_prefix() . 'roles')->result_array();
        }

        if ($divId == false) {
            return $this->db->query('select * from tblroles ORDER BY name ASC')->result_array();
        }
    }

    public function get_staff_role($staff_id)
    {

        return $this->db->query('select r.name
            from ' . db_prefix() . 'staff as s 
                left join ' . db_prefix() . 'roles as r on r.roleid = s.role
            where s.staffid =' . $staff_id)->row();
    }
    public function update_insurance_conditions($data)
    {
        $affectedRows = 0;
        if (isset($data['hrm_setting']['sign_a_labor_contract'])) {
            $data['hrm_setting']['sign_a_labor_contract'] = 1;
        } else {
            $data['hrm_setting']['sign_a_labor_contract'] = 0;
        }

        if (isset($data['hrm_setting']['maternity_leave_to_return_to_work'])) {
            $data['hrm_setting']['maternity_leave_to_return_to_work'] = 1;
        } else {
            $data['hrm_setting']['maternity_leave_to_return_to_work'] = 0;
        }

        if (isset($data['hrm_setting']['unpaid_leave_to_return_to_work'])) {
            $data['hrm_setting']['unpaid_leave_to_return_to_work'] = 1;
        } else {
            $data['hrm_setting']['unpaid_leave_to_return_to_work'] = 0;
        }

        if (isset($data['hrm_setting']['increase_the_premium'])) {
            $data['hrm_setting']['increase_the_premium'] = 1;
        } else {
            $data['hrm_setting']['increase_the_premium'] = 0;
        }

        if (isset($data['hrm_setting']['contract_paid_for_unemployment'])) {
            $data['hrm_setting']['contract_paid_for_unemployment'] = 1;
        } else {
            $data['hrm_setting']['contract_paid_for_unemployment'] = 0;
        }

        if (isset($data['hrm_setting']['maternity_leave_regime'])) {
            $data['hrm_setting']['maternity_leave_regime'] = 1;
        } else {
            $data['hrm_setting']['maternity_leave_regime'] = 0;
        }

        if (isset($data['hrm_setting']['reduced_premiums'])) {
            $data['hrm_setting']['reduced_premiums'] = 1;
        } else {
            $data['hrm_setting']['reduced_premiums'] = 0;
        }
        foreach ($data['hrm_setting'] as $name => $val) {
            $this->db->where('option_name', $name);
            $this->db->update(db_prefix() . 'hrm_option', [
                'option_val' => $val,
            ]);
            if ($this->db->affected_rows() > 0) {
                $affectedRows++;
            }
        }
        return $affectedRows;
    }
    public function get_insurance_type()
    {
        return $this->db->get(db_prefix() . 'insurance_type')->result_array();
    }
    public function add_insurance_type($data)
    {
        $data['from_month'] = to_sql_date($data['from_month']);
        $this->db->insert(db_prefix() . 'insurance_type', $data);
        $insert_id = $this->db->insert_id();
        return $insert_id;
    }
    public function update_insurance_type($data, $id)
    {
        $this->db->where('id', $id);
        $this->db->update(db_prefix() . 'insurance_type', $data);
        if ($this->db->affected_rows() > 0) {
            return true;
        } else {
            return false;
        }
    }
    public function delete_insurance_type($id)
    {
        $this->db->where('id', $id);
        $this->db->delete(db_prefix() . 'insurance_type');
        if ($this->db->affected_rows() > 0) {
            return true;
        }
        return false;
    }
    public function add_insurance($data)
    {
        if (isset($data['from_month'])) {
            $from_months = $data['from_month'];
            unset($data['from_month']);
        }
        if (isset($data['formality'])) {
            $formalitys = $data['formality'];
            unset($data['formality']);
        }
        if (isset($data['reason'])) {
            $reasons = $data['reason'];
            unset($data['reason']);
        }
        if (isset($data['premium_rates'])) {
            $premium_rates = $data['premium_rates'];
            unset($data['premium_rates']);
        }
        if (isset($data['id_history'])) {
            $id_historis = $data['id_history'];
            unset($data['id_history']);
        }
        $this->db->insert(db_prefix() . 'staff_insurance', $data);
        $insert_id = $this->db->insert_id();
        if (isset($insert_id)) {
        }

        return $insert_id;
    }

    public function update_insurance($data, $id)
    {

        if (isset($data['from_month'])) {
            $from_months = $data['from_month'];
            unset($data['from_month']);
        }
        if (isset($data['formality'])) {
            $formalitys = $data['formality'];
            unset($data['formality']);
        }
        if (isset($data['reason'])) {
            $reasons = $data['reason'];
            unset($data['reason']);
        }
        if (isset($data['premium_rates'])) {
            $premium_rates = $data['premium_rates'];
            unset($data['premium_rates']);
        }
        if (isset($data['id_history'])) {
            $id_historis = $data['id_history'];
            unset($data['id_history']);
        }

        $this->db->where('insurance_id', $id);
        $this->db->update(db_prefix() . 'staff_insurance', $data);



        if ($this->db->affected_rows() > 0) {
            return true;
        }
        return false;
    }

    public function get_month()
    {
        $date = getdate();
        $date_1 = mktime(0, 0, 0, ($date['mon'] - 5), 1, $date['year']);
        $date_2 = mktime(0, 0, 0, ($date['mon'] - 4), 1, $date['year']);
        $date_3 = mktime(0, 0, 0, ($date['mon'] - 3), 1, $date['year']);
        $date_4 = mktime(0, 0, 0, ($date['mon'] - 2), 1, $date['year']);
        $date_5 = mktime(0, 0, 0, ($date['mon'] - 1), 1, $date['year']);
        $date_6 = mktime(0, 0, 0, $date['mon'], 1, $date['year']);
        $date_7 = mktime(0, 0, 0, ($date['mon'] + 1), 1, $date['year']);
        $date_8 = mktime(0, 0, 0, ($date['mon'] + 2), 1, $date['year']);
        $date_9 = mktime(0, 0, 0, ($date['mon'] + 3), 1, $date['year']);
        $date_10 = mktime(0, 0, 0, ($date['mon'] + 4), 1, $date['year']);
        $date_11 = mktime(0, 0, 0, ($date['mon'] + 5), 1, $date['year']);
        $date_12 = mktime(0, 0, 0, ($date['mon'] + 6), 1, $date['year']);
        $month = [
            '1' => ['id' => date('Y-m-d', $date_1), 'name' => date('m/Y', $date_1)],
            '2' => ['id' => date('Y-m-d', $date_2), 'name' => date('m/Y', $date_2)],
            '3' => ['id' => date('Y-m-d', $date_3), 'name' => date('m/Y', $date_3)],
            '4' => ['id' => date('Y-m-d', $date_4), 'name' => date('m/Y', $date_4)],
            '5' => ['id' => date('Y-m-d', $date_5), 'name' => date('m/Y', $date_5)],
            '6' => ['id' => date('Y-m-d', $date_6), 'name' => date('m/Y', $date_6)],
            '7' => ['id' => date('Y-m-d', $date_7), 'name' => date('m/Y', $date_7)],
            '8' => ['id' => date('Y-m-d', $date_8), 'name' => date('m/Y', $date_8)],
            '9' => ['id' => date('Y-m-d', $date_9), 'name' => date('m/Y', $date_9)],
            '10' => ['id' => date('Y-m-d', $date_10), 'name' => date('m/Y', $date_10)],
            '11' => ['id' => date('Y-m-d', $date_11), 'name' => date('m/Y', $date_11)],
            '12' => ['id' => date('Y-m-d', $date_12), 'name' => date('m/Y', $date_12)],
        ];

        return $month;
    }

    public function get_insurance($id)
    {
        return $this->db->query('select * from ' . db_prefix() . 'staff_insurance where insurance_id = ' . $id)->result_array();
    }

    public function get_insurance_detail($id)
    {
        return $this->db->query('select * from ' . db_prefix() . 'staff_insurance where staff_id = ' . $id)->result_array();
    }

    public function get_insurance_history($id)
    {
        return $this->db->query('select * from ' . db_prefix() . 'staff_insurance_history where insurance_id = ' . $id)->result_array();
    }
    public function get_insurance_form_staffid($id)
    {
        return $this->db->query('select * from ' . db_prefix() . 'staff_insurance where staff_id = ' . $id)->result_array();
    }

    public function get_insurance_history_from_staffid($id)
    {
        return $this->db->query('select * from ' . db_prefix() . 'staff_insurance_history where staff_id = ' . $id)->result_array();
    }
    public function get_province()
    {
        return $this->db->get(db_prefix() . 'province_city')->result_array();
    }
    public function get_regency($province_id = null)
    {
        if ($province_id) {
            $this->db->where('province_id', $province_id);
        }
        return $this->db->get(db_prefix() . 'regency')->result_array();
    }

    public function get_distric($regency_id = null)
    {
        if ($regency_id) {
            $this->db->where('regency_id', $regency_id);
        }
        return $this->db->get(db_prefix() . 'distric')->result_array();
    }

    public function get_village($district_id = null)
    {
        if ($district_id) {
            $this->db->where('district_id', $district_id);
        }
        return $this->db->get(db_prefix() . 'village')->result_array();
    }

    public function payment_company($month, $premium)
    {
        $insurancetypes =   $this->db->query(' select * from ' . db_prefix() . 'insurance_type as t  where t.from_month <= "' . $month . '"  order by t.from_month desc limit 1')->result_array();
        $social_company         = 0;
        $labor_accident_company = 0;
        $health_company         = 0;
        $unemployment_company   = 0;

        if (count($insurancetypes) != 0) {
            foreach ($insurancetypes as $key => $insurancetype) {
                $social_company         = (float)($insurancetype["social_company"]);
                $labor_accident_company = (float)($insurancetype["labor_accident_company"]);
                $health_company         = (float)($insurancetype["health_company"]);
                $unemployment_company   = (float)($insurancetype["unemployment_company"]);
            }
        } else {
            $social_company         = 0;
            $labor_accident_company = 0;
            $health_company         = 0;
            $unemployment_company   = 0;
        }
        $premium                = (float)($premium);
        return (($premium * $social_company) + ($premium * $labor_accident_company) + ($premium * $health_company) + ($premium * $unemployment_company)) / 100;
    }
    public function payment_worker($month, $premium)
    {
        $insurancetypes =   $this->db->query(' select * from ' . db_prefix() . 'insurance_type as t  where t.from_month <= "' . $month . '"  order by t.from_month desc limit 1')->result_array();
        $social_staff           = 0;
        $labor_accident_staff   = 0;
        $health_staff           = 0;
        $unemployment_staff     = 0;
        if (count($insurancetypes) != 0) {
            foreach ($insurancetypes as $key => $insurancetype) {
                $social_staff           = (float)($insurancetype["social_staff"]);
                $labor_accident_staff   = (float)($insurancetype["labor_accident_staff"]);
                $health_staff           = (float)($insurancetype["health_staff"]);
                $unemployment_staff     = (float)($insurancetype["unemployment_staff"]);
            }
        } else {
            $social_staff           = 0;
            $labor_accident_staff   = 0;
            $health_staff           = 0;
            $unemployment_staff     = 0;
        }
        $premium                = (float)($premium);
        return (($premium * $social_staff) + ($premium * $labor_accident_staff) + ($premium * $health_staff) + ($premium * $unemployment_staff)) / 100;
    }
    public function set_leave($data)
    {
        $affectedRows = 0;
        foreach ($data['hrm_setting'] as $name => $val) {
            if ($name == 'hrm_leave_position' || $name == 'hrm_leave_contract_type' || $name == 'contract_type_borrow') {
                $this->db->where('option_name', $name);
                $this->db->update(db_prefix() . 'hrm_option', [
                    'option_val' => implode(', ', $val),
                ]);
                if ($this->db->affected_rows() > 0) {
                    $affectedRows++;
                }
            } else {
                $this->db->where('option_name', $name);
                $this->db->update(db_prefix() . 'hrm_option', [
                    'option_val' => $val,
                ]);
                if ($this->db->affected_rows() > 0) {
                    $affectedRows++;
                }
            }
        }
        return $affectedRows;
    }
    public function add_day_off($data)
    {
        $insert_success = 0;
        foreach ($data['break_date'] as $key => $val) {
            $this->db->insert(db_prefix() . 'day_off', [
                'off_reason' => $data['leave_reason'],
                'off_type' => $data['leave_type'],
                'break_date' => to_sql_date($val),
                'timekeeping' => $data['timekeeping'][$key],
                'department' => $data['department'][$key],
                'position' => $data['position'][$key],
                'add_from' => get_staff_user_id(),
            ]);
            $insert_id = $this->db->insert_id();
            if ($insert_id) {
                $insert_success++;
            }
        }
        return $insert_success;
    }
    public function update_day_off($data, $id)
    {
        $this->db->where('id', $id);
        $this->db->update(db_prefix() . 'day_off', [
            'off_reason' => $data['leave_reason'],
            'off_type' => $data['leave_type'],
            'break_date' => to_sql_date($data['break_date']),
            'timekeeping' => $data['timekeeping'],
            'department' => $data['department'],
            'position' => $data['position'],
            'add_from' => get_staff_user_id(),
        ]);
        if ($this->db->affected_rows() > 0) {
            return true;
        }
        return false;
    }
    public function get_break_dates($type = '')
    {
        if ($type != '') {
            $this->db->where('off_type', $type);
            return $this->db->get(db_prefix() . 'day_off')->result_array();
        } else {
            return $this->db->get(db_prefix() . 'day_off')->result_array();
        }
    }
    public function delete_day_off($id)
    {
        $this->db->where('id', $id);
        $this->db->delete(db_prefix() . 'day_off');
        if ($this->db->affected_rows() > 0) {
            return true;
        }
        return false;
    }

    public function add_payroll_type($data)
    {

        if (isset($data['financial'])) {
            $financials = $data['financial'];
            unset($data['financial']);
        }
        if (isset($data['inputTitleColumn'])) {
            $inputTitleColumns = $data['inputTitleColumn'];
            unset($data['inputTitleColumn']);
        }
        $data['department_id'] = json_encode(($data['department_id']));
        $data['role_id'] = json_encode(($data['role_id']));
        $data['position_id'] = json_encode(($data['position_id']));



        $templates = [];

        $data['template'] = json_encode($templates);

        $this->db->insert(db_prefix() . 'payroll_type', $data);
        $insert_id = $this->db->insert_id();

        return $insert_id;
    }

    public function get_payroll_type($id = false)
    {

        if (is_numeric($id)) {
            $this->db->where('id', $id);

            return $this->db->get(db_prefix() . 'payroll_type')->row();
        }

        if ($id == false) {
            return $departments = $this->db->get(db_prefix() . 'payroll_type')->result_array();
        }
    }

    public function delete_payroll_type($id)
    {
        $this->db->where('id', $id);
        $this->db->delete(db_prefix() . 'payroll_type');
        if ($this->db->affected_rows() > 0) {
            return true;
        }

        return false;
    }

    public function update_payroll_type($data, $id)
    {
        if (isset($data['financial'])) {
            $financials = $data['financial'];
            unset($data['financial']);
        }
        if (isset($data['inputTitleColumn'])) {
            $inputTitleColumns = $data['inputTitleColumn'];
            unset($data['inputTitleColumn']);
        }

        $data['department_id'] = json_encode(($data['department_id']));
        $data['role_id'] = json_encode(($data['role_id']));
        $data['position_id'] = json_encode(($data['position_id']));


        $templates = [];

        $data['template'] = json_encode($templates);

        $this->db->where('id', $id);
        $this->db->update(db_prefix() . 'payroll_type', $data);
        if ($this->db->affected_rows() > 0) {
            return true;
        }
        return false;
    }
    public function get_requisition($type)
    {
        return $this->db->query('SELECT rq.id, rq.name, rq.addedfrom, rq.date_create, rq.approval_deadline, rq.status 
        FROM ' . db_prefix() . 'request rq
        LEFT JOIN ' . db_prefix() . 'request_type rqt ON rqt.id = rq.request_type_id
        where rqt.related_to = ' . $type)->result_array();
    }
    public function add_work_shift($data)
    {
        $data['from_date'] = to_sql_date($data['from_date']);
        $data['to_date'] = to_sql_date($data['to_date']);
        $data['date_create'] = date('Y-m-d');
        $data['add_from'] = get_staff_user_id();

        $this->db->insert(db_prefix() . 'work_shift', $data);
        $insert_id = $this->db->insert_id();
        if ($insert_id) {
            return $insert_id;
        }
    }
    public function update_work_shift($data, $id)
    {
        $data['from_date'] = to_sql_date($data['from_date']);
        $data['to_date'] = to_sql_date($data['to_date']);
        $data['date_create'] = date('Y-m-d');
        $data['add_from'] = get_staff_user_id();

        $this->db->where('id', $id);
        $this->db->update(db_prefix() . 'work_shift', $data);
        if ($this->db->affected_rows() > 0) {
            return true;
        }
        return false;
    }
    public function get_data_edit_shift($work_shift)
    {
        $this->db->where('id', $work_shift);
        $shift = $this->db->get(db_prefix() . 'work_shift')->row();
        $data['shifts_detail'] = $shift->shifts_detail;
        if (isset($data['shifts_detail'])) {
            $data['shifts_detail'] = explode(',', $data['shifts_detail']);
            $shifts_detail_col = ['detail', 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday_even', 'saturday_odd', 'sunday'];
            $row = [];
            $shifts_detail = [];
            for ($i = 0; $i < count($data['shifts_detail']); $i++) {
                $row[] = $data['shifts_detail'][$i];
                if ((($i + 1) % 9) == 0) {
                    $shifts_detail[] = array_combine($shifts_detail_col, $row);
                    $row = [];
                }
            }
            unset($data['shifts_detail']);
        }
        return $shifts_detail;
    }
    public function get_shifts($id = '')
    {
        if ($id != '') {
            $this->db->where('id', $id);
            return $this->db->get(db_prefix() . 'work_shift')->row();
        } else {
            return $this->db->get(db_prefix() . 'work_shift')->result_array();
        }
    }
    public function delete_shift($id)
    {
        $this->db->where('id', $id);
        $this->db->delete(db_prefix() . 'work_shift');
        if ($this->db->affected_rows() > 0) {
            return true;
        }
        return false;
    }

    public function add_payroll_table($data)
    {

        $get_payroletype = $this->db->query('select * from ' . db_prefix() . 'payroll_type as pt where pt.id =' . $data['payroll_type'])->row();

        //get array staff form dp, role, position

        $sql = "SELECT staffid, staff_identifi, email, firstname, phonenumber, sex, birthday, name_account, account_number, issue_bank FROM " . db_prefix() . 'staff WHERE 1 = 1';

        if ($get_payroletype->department_id != 'null') {
            $searchVal = array('[', ']', '"');
            $replaceVal = array('(', ')', '');
            $department_array = str_replace($searchVal, $replaceVal, $get_payroletype->department_id);
        }
        if ($get_payroletype->position_id != 'null') {
            $searchVal = array('[', ']', '"');
            $replaceVal = array('(', ')', '');
            $position_array = str_replace($searchVal, $replaceVal, $get_payroletype->position_id);
        }
        if ($get_payroletype->role_id != 'null') {
            $searchVal = array('[', ']', '"');
            $replaceVal = array('(', ')', '');
            $role_array = str_replace($searchVal, $replaceVal, $get_payroletype->role_id);
        }

        if (isset($get_payroletype->department_id) && $get_payroletype->department_id != 'null' && $get_payroletype->department_id != '0') {
            $sql .= ' AND staffid in ( select staffid from tblstaff_departments where departmentid in ' . $department_array . ' )';
        }
        if (isset($get_payroletype->role_id) && $get_payroletype->role_id != 'null' && $get_payroletype->role_id != '0') {
            $sql .= ' AND role in ' . $role_array . '';
        }
        if (isset($get_payroletype->position_id) && $get_payroletype->position_id != 'null' && $get_payroletype->position_id != '0') {
            $sql .= ' AND job_position in ( select position_id from tbljob_position where position_id in ' . $position_array . ' )';
        }

        $CI = &get_instance();
        $staff_array = $this->db->query($sql)->result_array();
        $date = DateTime::createFromFormat('Y-m-d', $data['payroll_month']);
        $data['payroll_month'] = $date->format('Y-m-d');
        $data_object = [];
        $template = json_decode($get_payroletype->template, true);
        $column_key = [];
        $column_value = [];
        $column_calculation = [];
        $c = 0;

        foreach ($template as $kk => $value) {
            foreach ($value as $key => $v) {
                if ($key == 'column_value') {
                    $column_value[] = $v;
                }
                if ($key == 'column_title') {
                    $column_title[] = $v;
                }
                if ($key == 'column_key') {
                    $column_key[] = strtolower($v);
                }
                if ($key == 'calculation') {
                    $column_calculation[$column_value[$c % count($column_value)]] = strtolower($v);
                }
            }
            $c++;
        }
        $column_key = sort_array_by_char($column_key, '_');
        foreach ($staff_array as $st_value) {
            $data_object[] = $this->get_data_staff_payroll($st_value['staffid'], $column_key, $column_calculation, $data['payroll_month']);
        }
        //get payroll template

        $data['template_data'] = json_encode($data_object);

        $this->db->insert(db_prefix() . 'payroll_table', $data);
        $insert_id = $this->db->insert_id();

        return $insert_id;
    }

    public function check_leftjoin_query($column, $select_qr)
    {
        $contract = [];
        $contract = ['contract_name', 'contract_type', 'official_company_date', 'business_salary'];
        // $contract = ['contract_code','contract_name','contract_type','official_company_date','business_salary'];
        if (in_array($column, $contract)) {
            foreach ($contract as $c) {
                if (strpos($select_qr, $c) !== false) {
                    return false;
                }
            }
            return true;
        }
        return true;
    }

    public function get_data_staff_payroll($staffid, $column_key, $column_calculation, $month)
    {

        $this->load->model('goals/goals_model');
        //aray select tbl staff
        $arr_select_tblstaff = array();

        $arr_select_tblstaff['hr_code'] = 'tblstaff.staff_identifi as hr_code';
        $arr_select_tblstaff['firstname'] = 'tblstaff.firstname as firstname';
        $arr_select_tblstaff['sex'] = 'tblstaff.sex as sex';
        $arr_select_tblstaff['email'] = 'tblstaff.email as email';
        $arr_select_tblstaff['birthday'] = 'tblstaff.birthday as birthday';
        $arr_select_tblstaff['phonenumber'] = 'tblstaff.phonenumber as phonenumber';
        $arr_select_tblstaff['issue_bank'] = 'tblstaff.issue_bank as issue_bank';
        $arr_select_tblstaff['name_account'] = 'tblstaff.name_account as name_account';
        $arr_select_tblstaff['account_number'] = 'tblstaff.account_number as account_number';
        $arr_select_tblstaff['month'] = 'month("' . date('Y-m-d') . '") as month';
        $arr_select_tblstaff['year'] = 'year("' . date('Y-m-d') . '") as year';
        $arr_select_tblstaff['date_total'] = 'day("' . date("Y-m-t", strtotime(date('Y-m-d'))) . '") as date_total';
        $arr_select_tblstaff['sunday_total'] = $this->total_day_in_month('sunday') . ' as sunday_total';
        $arr_select_tblstaff['saturday_total'] = $this->total_day_in_month('saturday') . ' as saturday_total';
        $arr_select_tblstaff['saturday_total_odd'] = $this->total_day_in_month('saturday_odd') . ' as saturday_total_odd';
        $arr_select_tblstaff['saturday_total_even'] = $this->total_day_in_month('saturday_even') . ' as saturday_total_even';
        $arr_select_tblstaff['company_name'] = '"' . get_option('companyname') . '"' . ' as company_name';

        $arr_leftjoin_select_tblstaff_contract = array();
        $sql_leftjoin_tblstaff_contract = ' LEFT JOIN tblstaff_contract on tblstaff.staffid = tblstaff_contract.staff';

        $arr_leftjoin_select = array();
        $arr_leftjoin_on = array();

        $arr_leftjoin_select['job_position'] = ' tbljob_position.position_name as job_position';
        $arr_leftjoin_on['job_position'] = ' LEFT JOIN tbljob_position on tbljob_position.position_id = tblstaff.job_position';

        $arr_leftjoin_select['name'] = ' tbldepartments.name as name';
        $arr_leftjoin_on['name'] = ' LEFT JOIN tblstaff_departments on tblstaff_departments.staffid = tblstaff.staffid LEFT JOIN tbldepartments ON tbldepartments.departmentid = tblstaff_departments.departmentid ';

        $arr_leftjoin_select['work_place'] = ' tblworkplace.workplace_name as work_place';
        $arr_leftjoin_on['work_place'] = ' LEFT JOIN tblworkplace on tblstaff.workplace = tblworkplace.workplace_id';

        // $arr_leftjoin_select_tblstaff_contract['contract_code'] = ' tblstaff_contract.contract_code as contract_code';

        $arr_leftjoin_select_tblstaff_contract['contract_name'] = ' tblstaff_contract.name_contract as contract_name';


        $arr_leftjoin_select['contract_type'] = ' tblstaff_contracttype.name_contracttype as contract_type';
        $arr_leftjoin_on['contract_type'] = ' LEFT JOIN tblstaff_contracttype on tblstaff_contract.name_contract = tblstaff_contracttype.id_contracttype';

        $arr_leftjoin_select_tblstaff_contract['official_company_date'] = ' tblstaff_contract.contract_form as official_company_date';

        $arr_leftjoin_select['business_salary'] = ' tblstaffcontract_detail.contract_salary_expense as business_salary';
        $arr_leftjoin_on['business_salary'] = ' LEFT JOIN tblstaffcontract_detail on tblstaffcontract_detail.staff_contract_id = tblstaff_contract.id_contract';

        $arr_leftjoin_select2 = array();
        $arr_leftjoin_on2 = array();

        $arr_leftjoin_select2['work_number'] = ' COUNT(tblhrm_timesheet.value) as work_number';
        $arr_leftjoin_on2['work_number'] = ' LEFT JOIN tblhrm_timesheet on tblhrm_timesheet.staff_id = tblstaff.staffid and type = "W" and month(tblhrm_timesheet.date_work) = month("' . $month . '")';

        $arr_leftjoin_select2['number_work_late'] = ' COUNT(tblhrm_timesheet.value) as number_work_late';
        $arr_leftjoin_on2['number_work_late'] = ' LEFT JOIN tblhrm_timesheet on tblhrm_timesheet.staff_id = tblstaff.staffid and type = "L" and month(tblhrm_timesheet.date_work) = month("' . $month . '")';

        $arr_leftjoin_select2['number_leave_company_early'] = ' COUNT(tblhrm_timesheet.value) as number_leave_company_early';
        $arr_leftjoin_on2['number_leave_company_early'] = ' LEFT JOIN tblhrm_timesheet on tblhrm_timesheet.staff_id = tblstaff.staffid and type = "E" and month(tblhrm_timesheet.date_work) = month("' . $month . '")';

        $arr_leftjoin_select2['effort_work'] = ' COUNT(tblhrm_timesheet.value) as effort_work';
        $arr_leftjoin_on2['effort_work'] = ' LEFT JOIN tblhrm_timesheet on tblhrm_timesheet.staff_id = tblstaff.staffid and type = "W" and month(tblhrm_timesheet.date_work) = month("' . $month . '")';

        $arr_leftjoin_select2['total_work_time'] = ' SUM(tblhrm_timesheet.value) as total_work_time';
        $arr_leftjoin_on2['total_work_time'] = ' LEFT JOIN tblhrm_timesheet on tblhrm_timesheet.staff_id = tblstaff.staffid and type = "W" and month(tblhrm_timesheet.date_work) = month("' . $month . '")';

        $arr_leftjoin_select2['total_actual_working_hours'] = ' SUM(tblhrm_timesheet.value) as total_actual_working_hours';
        $arr_leftjoin_on2['total_actual_working_hours'] = ' LEFT JOIN tblhrm_timesheet on tblhrm_timesheet.staff_id = tblstaff.staffid and type = "W" and month(tblhrm_timesheet.date_work) = month("' . $month . '")';

        $arr_leftjoin_select2['number_minu_late'] = ' SUM(tblhrm_timesheet.value) as number_minu_late';
        $arr_leftjoin_on2['number_minu_late'] = ' LEFT JOIN tblhrm_timesheet on tblhrm_timesheet.staff_id = tblstaff.staffid and type = "L" and month(tblhrm_timesheet.date_work) = month("' . $month . '")';

        $arr_leftjoin_select2['number_minu_early'] = ' SUM(tblhrm_timesheet.value) as number_minu_early';
        $arr_leftjoin_on2['number_minu_early'] = ' LEFT JOIN tblhrm_timesheet on tblhrm_timesheet.staff_id = tblstaff.staffid and type = "E" and month(tblhrm_timesheet.date_work) = month("' . $month . '")';

        $arr_leftjoin_select2['number_effort_leave'] = ' SUM(tblhrm_timesheet.value) as number_effort_leave';
        $arr_leftjoin_on2['number_effort_leave'] = ' LEFT JOIN tblhrm_timesheet on tblhrm_timesheet.staff_id = tblstaff.staffid and type = "P" and month(tblhrm_timesheet.date_work) = month("' . $month . '")';

        $arr_leftjoin_select2['number_effort_no_leave'] = ' SUM(tblhrm_timesheet.value) as number_effort_no_leave';
        $arr_leftjoin_on2['number_effort_no_leave'] = ' LEFT JOIN tblhrm_timesheet on tblhrm_timesheet.staff_id = tblstaff.staffid and type = "A" and month(tblhrm_timesheet.date_work) = month("' . $month . '")';

        $arr_leftjoin_select2['business_sales'] = ' SUM(tblinvoices.total) as business_sales';
        $arr_leftjoin_on2['business_sales'] = ' LEFT JOIN tblinvoices on tblinvoices.sale_agent = tblstaff.staffid and (month(tblinvoices.date) <= month("' . $month . '") and tblinvoices.duedate >= "' . $month . '")';

        $arr_leftjoin_select2['actual_sales_turnover'] = ' SUM(tblinvoicepaymentrecords.amount) as actual_sales_turnover';
        $arr_leftjoin_on2['actual_sales_turnover'] = ' LEFT JOIN tblinvoices on tblinvoices.sale_agent = tblstaff.staffid and (month(tblinvoices.date) <= month("' . $month . '") and tblinvoices.duedate >= "' . $month . '") LEFT JOIN tblinvoicepaymentrecords on tblinvoicepaymentrecords.invoiceid = tblinvoices.id';

        $arr_leftjoin_select2['business_contract_number'] = ' COUNT(tblcontracts.id) as business_contract_number';
        $arr_leftjoin_on2['business_contract_number'] = ' LEFT JOIN tblcustomer_admins on tblcustomer_admins.staff_id = tblstaff.staffid LEFT JOIN tblclients on tblclients.userid = tblcustomer_admins.customer_id LEFT JOIN tblcontracts on tblcontracts.client = tblclients.userid and ( month(tblcontracts.datestart) <= month("' . $month . '") and tblcontracts.dateend >= "' . $month . '" )';

        $arr_leftjoin_select2['business_order_number'] = ' COUNT(tblinvoices.total) as business_order_number';
        $arr_leftjoin_on2['business_order_number'] = ' LEFT JOIN tblinvoices on tblinvoices.sale_agent = tblstaff.staffid and (month(tblinvoices.date) <= month("' . $month . '") and tblinvoices.duedate >= "' . $month . '")';

        $arr_salary_position = array();
        $arr_salary_position['salary_l'] = 'SELECT contract_salary_expense, staff_contract_id, since_date FROM tblstaff_contract_detail WHERE since_date=(SELECT MAX(since_date) FROM tblstaff_contract_detail WHERE staff_contract_id = (SELECT id_contract FROM tblstaff_contract WHERE end_valid = (SELECT MAX(end_valid) FROM tblstaff_contract where staff = ' . $staffid . ') and staff = ' . $staffid . '));';

        $arr_salary_allowance = array();
        $arr_salary_allowance['salary_alowance'] = 'SELECT contract_allowance_expense, staff_contract_id, since_date FROM tblstaff_contract_detail WHERE since_date=(SELECT MAX(since_date) FROM tblstaff_contract_detail WHERE staff_contract_id = (SELECT id_contract FROM tblstaff_contract WHERE end_valid = (SELECT MAX(end_valid) FROM tblstaff_contract where staff = ' . $staffid . ') and staff = ' . $staffid . '));';

        $arr_effort_ceremony = array();
        $arr_effort_ceremony['effort_ceremony'] = 'SELECT COUNT(id) as effort_ceremony  FROM tblday_off where month(break_date) = month("' . $month . '") AND off_type = "holiday"';

        $arr_monthly_KPI_points = array();
        $arr_monthly_KPI_points['monthly_KPI_points'] = 'SELECT tblgoals.id from  tblgoals where tblgoals.staff_id = "' . $staffid . '" and (month(tblgoals.start_date) <= month("' . $month . '") and tblgoals.end_date >= "' . $month . '")';

        $arr_date_entered_company = array();
        $arr_date_entered_company['date_entered_company'] = 'SELECT MIN(start_valid) as date_entered_company FROM tblstaff_contract where staff = ' . $staffid;
        if (isset($column_key['hr_code'])) {
            $init_select = ' SELECT  ';
        } else {
            $init_select = ' SELECT tblstaff.staff_identifi as hr_code, ';
        }
        $query_1_select = $init_select;
        $query_1_from = ' FROM tblstaff';
        $query_1_join = '';
        $query_1_where = ' AND tblstaff.staffid = ' . $staffid;

        $salary_position = '';
        $salary_alowance = '';
        $effort_ceremony = '';
        $monthly_KPI_points = '';
        $date_entered_company = '';

        $query_2_select = $init_select;
        $query_2_join = '';
        $res1 = array();
        $res2 = array();

        $arr_constants = array();
        $arr_constants['individual_deduction_level'] = 'individual_deduction_level';
        $arr_constants['tax_exemption_level'] = 'tax_exemption_level';
        $arr_constants['hours_date'] = 'hours_date';
        $arr_constants['hours_week'] = 'hours_week';
        $arr_constants['work_time_by_round'] = 'work_time_by_round';
        $arr_constants['total_work_time_by_round'] = 'total_work_time_by_round';
        $arr_constants['effort_by_round'] = 'effort_by_round';
        $arr_constants['business_commission'] = 'business_commission';
        $arr_constants['hours_salary'] = 'hours_salary';
        $arr_constants['salary_day'] = 'salary_day';
        $arr_constants['number_of_dependents'] = 'number_of_dependents';

        for ($i = 0; $i < count($column_key); $i++) {
            $column = $column_key[$i];
            $comma = ',';
            if (isset($arr_select_tblstaff[$column])) {
                $query_1_select .= $arr_select_tblstaff[$column] . $comma;
            }
            if (isset($arr_leftjoin_select[$column])) {
                $query_1_select .= $arr_leftjoin_select[$column] . $comma;
                $query_1_join .= $arr_leftjoin_on[$column];
            }
            if (isset($arr_leftjoin_select_tblstaff_contract[$column])) {
                if ($this->check_leftjoin_query($column, $query_1_select)) {
                    $query_1_join .= $sql_leftjoin_tblstaff_contract;
                }
                $query_1_select .= $arr_leftjoin_select_tblstaff_contract[$column] . $comma;
            }

            if (isset($arr_leftjoin_select2[$column])) {

                $query_2_select = ' SELECT ' . $arr_leftjoin_select2[$column] . $comma;
                $query_2_join = $arr_leftjoin_on2[$column];
                if (strpos($query_2_select, ',') !== false) {
                    $query_2_select = substr($query_2_select, 0, -1);
                }
                $query_2 = $query_2_select . $query_1_from . $query_2_join . ' where 1 = 1' . $query_1_where . ';';

                if (strlen($query_2_select) > strlen($init_select)) {
                    $res2[$column] = (float)$this->db->query($query_2)->row()->$column;
                }
            }

            if (isset($arr_salary_position[$column])) {
                $salary_position = $arr_salary_position[$column];
            }

            if (isset($arr_salary_allowance[$column])) {
                $salary_alowance = $arr_salary_allowance[$column];
            }

            if (isset($arr_effort_ceremony[$column])) {
                $effort_ceremony = $arr_effort_ceremony[$column];
            }

            if (isset($arr_monthly_KPI_points[$column])) {
                $monthly_KPI_points = $arr_monthly_KPI_points[$column];
            }

            if (isset($arr_date_entered_company[$column])) {
                $date_entered_company = $arr_date_entered_company[$column];
            }

            if (isset($arr_constants[$column])) {
                $res2[$column] = $column_calculation[$column];
            }
        }

        if (strpos($query_1_select, ',') !== false) {
            $query_1_select = substr($query_1_select, 0, -1);
        }

        $query_1 = $query_1_select . $query_1_from . $query_1_join . ' where 1 = 1' . $query_1_where . ';';

        if (strlen($query_1_select) > strlen($init_select)) {
            $res1 = $this->db->query($query_1)->result_array();
        }

        if ($salary_position != '') {
            $js = $this->db->query($salary_position)->row();
            $rs_salary_position = [];
            $rs_salary_position['salary_l'] = 0;
            if (isset($js)) {
                $res_salary_position = json_decode($js->contract_salary_expense);
                if ($res_salary_position != '') {
                    foreach ($res_salary_position as $salary) {
                        $rs_salary_position['salary_l'] += $salary->value;
                    }
                }
            }
            array_push($res1, $rs_salary_position);
        }

        if ($salary_alowance != '') {
            $js = $this->db->query($salary_alowance)->row();
            $rs_salary_alowance = [];
            $rs_salary_alowance['salary_alowance'] = 0;
            if (isset($js)) {
                $res_salary_alowance = json_decode($js->contract_allowance_expense);
                if ($res_salary_alowance) {
                    foreach ($res_salary_alowance as $salary) {
                        $rs_salary_alowance['salary_alowance'] += $salary->value;
                    }
                }
            }
            array_push($res1, $rs_salary_alowance);
        }

        if ($effort_ceremony != '') {
            $res_effort_ceremony = [];
            $res_effort_ceremony['effort_ceremony'] = $this->db->query($effort_ceremony)->row()->effort_ceremony;

            array_push($res1, $res_effort_ceremony);
        }

        if ($monthly_KPI_points != '') {
            $res_monthly_KPI_points = [];
            $res_monthly_KPI_points['monthly_KPI_points'] = $this->db->query($monthly_KPI_points)->result_array();
            $rs_monthly_KPI_points = [];
            $avg = 0;
            $mark = 0;
            foreach ($res_monthly_KPI_points['monthly_KPI_points'] as $mkp) {
                $mark += $this->goals_model->calculate_goal_achievement($mkp['id'])['percent'];
                $avg++;
            }
            $rs_monthly_KPI_points['monthly_KPI_points'] = number_format($mark / $avg, 2);
            array_push($res1, $rs_monthly_KPI_points);
        }

        if ($date_entered_company != '') {
            $res_date_entered_company = [];
            $res_date_entered_company['date_entered_company'] = $this->db->query($date_entered_company)->row()->date_entered_company;

            array_push($res1, $res_date_entered_company);
        }

        array_push($res1, $res2);

        $data_return = [];
        foreach ($res1 as $rt) {
            if (is_array($rt) > 0) {
                $data_return = array_merge($data_return, $rt);
            }
        }

        $arr_formula = array();
        $arr_formula['salary_insurance_'] = 'salary_insurance_';
        $arr_formula['salary_allowance_tax'] = 'salary_allowance_tax';
        $arr_formula['salary_allowance_no_taxable'] = 'salary_allowance_no_taxable';
        $arr_formula['penalty_timekeeping'] = 'penalty_timekeeping';
        $arr_formula['effort_work_late'] = 'effort_work_late';
        $arr_formula['effort_work_early'] = 'effort_work_early';
        $arr_formula['effort_leave_without_reason'] = 'effort_leave_without_reason';
        $arr_formula['total_money'] = 'total_money';
        $arr_formula['salary_transferred_company_account'] = 'salary_transferred_company_account';
        $arr_formula['salary_transferred_personal_account'] = 'salary_transferred_personal_account';
        $arr_formula['salary_paid'] = 'salary_paid';
        $arr_formula['unpaid_wages'] = 'unpaid_wages';
        $arr_formula['total_income'] = 'total_income';
        $arr_formula['income_taxes'] = 'income_taxes';
        $arr_formula['personal_income_tax'] = 'personal_income_tax';
        $arr_formula['formula'] = 'formula';

        foreach ($arr_formula as $key => $value) {

            if (in_array($key, $column_key)) {
                $str_fomular = $column_calculation[$key];
                for ($i = 0; $i < count($column_key); $i++) {
                    $value = $column_key[$i];
                    if (isset($data_return[$value])) {
                        $str_fomular = str_replace($value, $data_return[$value], $str_fomular);
                    } elseif (isset($arr_constants[$value])) {
                        $str_fomular = str_replace($value, $column_calculation[$value], $str_fomular);
                    }
                }

                $data_return[$key] = eval('return ' . $str_fomular . ';');
            }
        }
        return $data_return;
    }
    public function total_day_in_month($type)
    {
        $month      = date('m');
        $month_year = date('Y');
        $resultsun = 0;
        $result_satur = 0;
        $result_sat_even = 0;
        $result_sat_odd = 0;
        for ($d = 1; $d <= 31; $d++) {
            $time = mktime(12, 0, 0, $month, $d, $month_year);
            if (date('N', $time) == 7) {
                $resultsun++;
            } elseif (date('N', $time) == 6 && (date('d', $time) % 2) == 1) {
                $result_sat_odd++;
            } elseif (date('N', $time) == 6 && (date('d', $time) % 2) == 0) {
                $result_sat_even++;
            }

            if (date('N', $time) == 6) {
                $result_satur++;
            }
        }
        if ($type == 'sunday') {
            return $resultsun;
        } elseif ($type == 'saturday_odd') {
            return $result_sat_odd;
        } elseif ($type == 'saturday_even') {
            return $result_sat_even;
        } elseif ($type == 'saturday') {
            return $result_satur;
        }
    }


    public function get_payroll_table($id = false)
    {

        if (is_numeric($id)) {
            $this->db->where('id', $id);

            return $this->db->get(db_prefix() . 'payroll_table')->row();
        }

        if ($id == false) {
            return  $this->db->get(db_prefix() . 'payroll_table')->result_array();
        }
    }

    public function evalmath($equation)
    {
        $result = 0;
        // sanitize imput
        $equation = preg_replace("/[^a-z0-9+\-.*\/()%]/", "", $equation);
        // convert alphabet to $variabel 
        $equation = preg_replace("/([a-z])+/i", "\$$0", $equation);
        // convert percentages to decimal
        $equation = preg_replace("/([+-])([0-9]{1})(%)/", "*(1\$1.0\$2)", $equation);
        $equation = preg_replace("/([+-])([0-9]+)(%)/", "*(1\$1.\$2)", $equation);
        $equation = preg_replace("/([0-9]{1})(%)/", ".0\$1", $equation);
        $equation = preg_replace("/([0-9]+)(%)/", ".\$1", $equation);
        if ($equation != "") {
            $result = @eval("return " . $equation . ";");
        }
        if ($result == null) {
            throw new Exception("Unable to calculate equation");
        }
        return $result;
    }

    public function add_update_timesheet($data)
    {
        $results = 0;
        foreach ($data as $row) {
            foreach ($row as $key => $val) {
                if ($key != 'staff_id' && $key != 'hr_code' && $key != 'staff_name') {
                    $ts = explode('-', $val);
                    foreach ($ts as $ex) {
                        $value = explode(':', $ex);
                        $this->db->where('staff_id', $row['staff_id']);
                        $this->db->where('date_work', $key);
                        $this->db->where('type', $value[0]);
                        $isset = $this->db->get(db_prefix() . 'hrm_timesheet')->row();

                        if (isset($isset)) {
                            $this->db->where('staff_id', $row['staff_id']);
                            $this->db->where('date_work', $key);
                            $this->db->where('type', $value[0]);
                            $this->db->update(db_prefix() . 'hrm_timesheet', [
                                'value' => $value[1],
                                'add_from' => get_staff_user_id(),
                                'type' => $value[0],
                            ]);
                            if ($this->db->affected_rows() > 0) {
                                $results++;
                            }
                        } else {
                            if ($val != '') {
                                $this->db->insert(db_prefix() . 'hrm_timesheet', [
                                    'staff_id' => $row['staff_id'],
                                    'date_work' => $key,
                                    'value' => $value[1],
                                    'add_from' => get_staff_user_id(),
                                    'type' => $value[0],
                                ]);
                                $insert_id = $this->db->insert_id();
                                if ($insert_id) {
                                    $results++;
                                }
                            }
                        }
                    }
                }
            }
        }

        return $results;
    }

    public function get_hrm_ts_by_month($month)
    {
        return $this->db->query('select * from ' . db_prefix() . 'hrm_timesheet where month(date_work) = ' . $month)->result_array();
    }
    public function get_ts_by_date_and_staff($date, $staff)
    {
        $this->db->where('date_work', $date);
        $this->db->where('staff_id', $staff);
        return $this->db->get(db_prefix() . 'hrm_timesheet')->result_array();
    }
    public function get_hrm_dashboard_data()
    {
        $data_hrm = [];
        $staff = $this->staff_model->get();
        $total_staff = count($staff);
        $staff_inactivity = $this->db->query('SELECT * FROM tblstaff WHERE status_work = "inactivity" AND MONTH(date_update) = ' . date('m') . ' AND YEAR(date_update) = ' . date('Y'))->result_array();
        $total_contract = $this->db->query('SELECT * FROM tblstaff_contract')->result_array();
        $data_hrm['total_staff'] = $total_staff;
        $data_hrm['earliest_start_valid'] = $this->db->query('SELECT MIN(start_valid) AS earliest_start_valid FROM tblstaff_contract')->row_array()['earliest_start_valid'];
        $data_hrm['latest_end_valid'] = $this->db->query('SELECT MAX(end_valid) AS latest_end_valid FROM tblstaff_contract')->row_array()['latest_end_valid'];
        $data_hrm['contract_types'] = $this->db->query('SELECT `id_contracttype`,`name_contracttype` FROM tblstaff_contracttype')->result_array();
        $data_hrm['staff_role'] = $this->roles_model->get();
        $data_hrm['positions'] = $this->hrm_model->get_job_position();
        $data_hrm['total_contract'] = count($total_contract);
        $data_hrm['staff_inactivity'] = count($staff_inactivity);
        return $data_hrm;
    }

    public function staff_chart_by_age()
    {
        $staffs = $this->staff_model->get();

        $chart = [];
        $status_1 = ['name' => _l('18-24'), 'color' => '#777', 'y' => 0, 'z' => 100];
        $status_2 = ['name' => _l('25-29'), 'color' => '#fc2d42', 'y' => 0, 'z' => 100];
        $status_3 = ['name' => _l('30-39'), 'color' => '#03a9f4', 'y' => 0, 'z' => 100];
        $status_4 = ['name' => _l('40-60'), 'color' => '#ff6f00', 'y' => 0, 'z' => 100];

        foreach ($staffs as $staff) {

            $diff = date_diff(date_create(), date_create($staff['birthday']));
            $age = $diff->format('%Y');

            if ($age >= 18 && $age <= 24) {
                $status_1['y'] += 1;
            } elseif ($age >= 25 && $age <= 29) {
                $status_2['y'] += 1;
            } elseif ($age >= 30 && $age <= 39) {
                $status_3['y'] += 1;
            } elseif ($age >= 40 && $age <= 60) {
                $status_4['y'] += 1;
            }
        }
        if ($status_1['y'] > 0) {
            array_push($chart, $status_1);
        }
        if ($status_2['y'] > 0) {
            array_push($chart, $status_2);
        }
        if ($status_3['y'] > 0) {
            array_push($chart, $status_3);
        }
        if ($status_4['y'] > 0) {
            array_push($chart, $status_4);
        }

        return $chart;
    }

    public function contract_type_chart()
    {
        $contracts = $this->db->query('SELECT * FROM tblstaff_contract')->result_array();
        $statuses = $this->get_contracttype();
        $color_data = [
            '#00FF7F',
            '#0cffe95c',
            '#80da22',
            '#f37b15',
            '#da1818',
            '#176cea',
            '#5be4f0',
            '#57c4d8',
            '#a4d17a',
            '#225b8',
            '#be608b',
            '#96b00c',
            '#088baf',
            '#63b598',
            '#ce7d78',
            '#ea9e70',
            '#a48a9e',
            '#c6e1e8',
            '#648177',
            '#0d5ac1',
            '#d2737d',
            '#c0a43c',
            '#f2510e',
            '#651be6',
            '#79806e',
            '#61da5e',
            '#cd2f00'
        ];


        $_data                         = [];
        //percent
        $total_value = 0;
        $has_permission = has_permission('projects', '', 'view');
        $sql            = '';

        foreach ($statuses as $status) {
            $sql .= ' SELECT COUNT(*) as total';
            $sql .= ' FROM ' . db_prefix() . 'staff_contract';
            $sql .= ' WHERE name_contract=' . $status['id_contracttype'];
            $sql .= ' UNION ALL ';
            $sql = trim($sql);
        }

        $result = [];
        if ($sql != '') {
            // Remove the last UNION ALL
            $sql    = substr($sql, 0, -10);
            $result = $this->db->query($sql)->result();
        }
        foreach ($statuses as $key => $status) {
            $total_value += (int)$result[$key]->total;
        }

        foreach ($statuses as $key => $status) {
            array_push(
                $_data,
                [
                    'name' => $status['name_contracttype'],
                    'y'    => (int)$result[$key]->total,
                    'z'    => (number_format(((int)$result[$key]->total / $total_value), 4, '.', "")) * 100,
                    'color' => $color_data[$key]
                ]
            );
        }
        return $_data;
    }
    public function get_department_tree()
    {
        $department =  $this->db->query('select  departmentid as id, parent_id as pid, name
            from    (select departmentid, parent_id, d.name as name
        from ' . db_prefix() . 'departments as d         
        order by d.parent_id, d.departmentid) departments_sorted,
        (select @pv := "0") initialisation
        where   find_in_set(parent_id, @pv)
                and     length(@pv := concat(@pv, ",", departmentid))')->result_array();

        $dep_tree = array();
        foreach ($department as $dep) {
            if ($dep['pid'] == 0) {
                $node = array();
                $node['id'] = $dep['id'];
                $node['title'] = $dep['name'];
                $node['subs'] = $this->get_child_node($dep['id'], $department);

                $dep_tree[] = $node;
            } else {
                break;
            }
        }
        return $dep_tree;
    }

    /**
     * Get child node of department tree
     * @param  $id      current department id
     * @param  $arr_dep department array
     * @return current department tree
     */
    private function get_child_node($id, $arr_dep)
    {
        $dep_tree = array();
        foreach ($arr_dep as $dep) {
            if ($dep['pid'] == $id) {
                $node = array();
                $node['id'] = $dep['id'];
                $node['title'] = $dep['name'];
                $node['subs'] = $this->get_child_node($dep['id'], $arr_dep);
                if (count($node['subs']) == 0) {
                    unset($node['subs']);
                }
                $dep_tree[] = $node;
            }
        }
        return $dep_tree;
    }

    public function delete_payroll_table($id)
    {
        $this->db->where('id', $id);
        $this->db->delete(db_prefix() . 'payroll_table');
        if ($this->db->affected_rows() > 0) {
            return true;
        }
        return false;
    }

    public function update_payroll_table_status($id, $data)
    {
        $this->db->where('id', $id);
        $this->db->update(db_prefix() . 'payroll_table', $data);
        if ($this->db->affected_rows() > 0) {
            return true;
        }
        return false;
    }

    public function get_paysplip_bystafff($id)
    {
        $arr_data = [];
        $paysplip_header = [];
        $paysplip_month = [];
        $staff = $this->get_staff($id);
        if (isset($staff)) {
            $hr_code = $staff->staff_identifi;
        }
        $this->db->where('status', 1);
        $js = $this->db->get(db_prefix() . 'payroll_table')->result_array();
        foreach ($js as $js_value) {
            if (isset($js_value)) {
                $res_template = json_decode($js_value['template_data'], true);
                if ($res_template) {
                    foreach ($res_template as  $re_value) {
                        $arr_temp = [];

                        foreach ($re_value as $key => $value) {
                            $arr_temp[$key] = $value;

                            $paysplip_header[] = $re_value;
                            $paysplip_month[] = $js_value['payroll_month'];
                        }
                    }
                }
            }
        }
        $arr_data[] = $paysplip_month;
        $arr_data[] = $paysplip_header;
        return $arr_data;
    }

    public function column_type($header_key, $get_column = '')
    {

        $column_value_CT = [
            'salary_insurance_',
            'salary_allowance_tax',
            'salary_allowance_no_taxable',
            'individual_deduction_level',
            'tax_exemption_level',
            'hours_date',
            'hours_week',
            'work_time_by_round',
            'total_work_time_by_round',
            'effort_by_round',
            'penalty_timekeeping',
            'effort_work_late',
            'effort_work_early',
            'effort_leave_without_reason',
            'business_commission',
            'salary_day',
            'hours_salary',
            'total_money',
            'salary_transferred_company_account',
            'salary_transferred_personal_account',
            'salary_paid',
            'unpaid_wages',
            'number_of_dependents',
            'total_income',
            'income_taxes',
            'personal_income_tax',
            'formula',
            'constant',
            'salary_l',
            'salary_alowance',
        ];
        $column_value_L = [
            'work_number',
            'date_entered_company',
            //   'contract_code',
            'month',
            'date_total',
            'sunday_total',
            'saturday_total',
            'saturday_total_odd',
            'saturday_total_even',
            'total_work_time',
            'effort_ceremony',
            'number_work_late',
            'number_leave_company_early',
            'number_minu_late',
            'number_minu_early',
            'number_effort_leave',
            'number_effort_no_leave',
            'effort_work',
            'total_actual_working_hours',
            'business_sales',
            'actual_sales_turnover',
            'Business_contract_number',
            'business_order_number'
        ];


        if (is_numeric($get_column)) {
            return array_merge($column_value_CT, $column_value_L);
        } else {
            $column = [];
            foreach ($header_key as $key) {
                if (in_array($key, $column_value_CT)) {
                    $column[] = ['data' => $key, 'type' => 'numeric', 'numericFormat' => ['pattern' => '0,0']];
                } else {
                    $column[] = ['data' => $key, 'type' => 'text'];
                }
            }

            return $column;
        }
    }

    // ===== NEW MODELS FOR CONTRACT =====
    public function get_contract_by_staff_id($staff_id)
    {
        if (empty($staff_id) || !is_numeric($staff_id)) {
            return null;
        }
        // Query to fetch the contract associated with the given staff ID
        $this->db->where('staff', $staff_id);
        $query = $this->db->get('tblstaff_contract');

        return $query->row();
    }

    public function get_hrm_contract_attachments($contractid)
    {
        $this->db->order_by('dateadded', 'desc');
        $this->db->where('rel_id', $contractid);
        $this->db->where('rel_type', 'hrm_contract_file');

        return $this->db->get(db_prefix() . 'files')->result_array();
    }
    //delete staff attchement
    public function delete_hrm_contract_attachment($attachment_id)
    {
        $deleted    = false;
        $attachment = $this->get_hrm_attachments_delete($attachment_id);
        if ($attachment) {
            if (empty($attachment->external)) {
                unlink(HRM_MODULE_UPLOAD_FOLDER . '/contracts/' . $attachment->rel_id . '/' . $attachment->file_name);
            }
            $this->db->where('id', $attachment->id);
            $this->db->delete(db_prefix() . 'files');
            if ($this->db->affected_rows() > 0) {
                $deleted = true;
                log_activity('Contract Attachment Deleted [ContractID: ' . $attachment->rel_id . ']');
            }

            if (is_dir(HRM_MODULE_UPLOAD_FOLDER . '/contracts/' . $attachment->rel_id)) {

                $other_attachments = list_files(HRM_MODULE_UPLOAD_FOLDER . '/contracts/' . $attachment->rel_id);
                if (count($other_attachments) == 0) {
                    // okey only index.html so we can delete the folder also
                    delete_dir(HRM_MODULE_UPLOAD_FOLDER . '/contracts/' . $attachment->rel_id);
                }
            }
        }

        return $deleted;
    }

    public function add_contract_attachment_to_database($contractid, $rel_type, $attachment, $external = false)
    {
        $data['dateadded'] = date('Y-m-d H:i:s');
        $data['rel_id']    = $contractid;

        if (isset($attachment[0]['task_comment_id'])) {
            $data['task_comment_id'] = $attachment[0]['task_comment_id'];
        }

        if (!isset($attachment[0]['staffid'])) {
            $data['staffid'] = get_staff_user_id();
        } else {
            $data['staffid'] = $attachment[0]['staffid'];
        }

        if (!isset($attachment[0]['contractid'])) {
            $data['contractid'] = $data['rel_id'];
        } else {
            $data['contractid'] = $attachment[0]['contractid'];
        }

        $data['rel_type'] = $rel_type;

        if (isset($attachment[0]['contact_id'])) {
            $data['contact_id']          = $attachment[0]['contact_id'];
            $data['visible_to_customer'] = 1;
            if (isset($data['staffid'])) {
                unset($data['staffid']);
            }
        }

        $data['attachment_key'] = app_generate_hash();

        if ($external == false) {
            $data['file_name'] = $attachment[0]['file_name'];
            $data['filetype']  = $attachment[0]['filetype'];
        } else {
            $path_parts            = pathinfo($attachment[0]['name']);
            $data['file_name']     = $attachment[0]['name'];
            $data['external_link'] = $attachment[0]['link'];
            $data['filetype']      = !isset($attachment[0]['mime']) ? get_mime_by_extension('.' . $path_parts['extension']) : $attachment[0]['mime'];
            $data['external']      = $external;
            if (isset($attachment[0]['thumbnailLink'])) {
                $data['thumbnail_link'] = $attachment[0]['thumbnailLink'];
            }
        }
        $this->db->insert(db_prefix() . 'files', $data);
        $insert_id = $this->db->insert_id();


        return $insert_id;
    }

    // Di model:
    // public function get_contract_dates($id)
    // {
    //     if (!is_numeric($id)) {
    //         return [];
    //     }

    //     $this->db->select('
    //     cd.*,
    //     tw.tipe_pekerja,
    //     ec.nameofcontract,
    //     cp.workprovidername,
    //      cd.staff_identifi as contract_staff_identifi, 
    // ');
    //     $this->db->from(db_prefix() . 'contract_dates cd');
    //     $this->db->join('tbl_typeofworker tw', 'tw.id = cd.type_worker_id', 'left');
    //     $this->db->join('tbl_employmentcontract ec', 'ec.id = cd.employment_status_id', 'left');
    //     $this->db->join('tbl_contractprovider cp', 'cp.id = cd.provider_id', 'left');
    //     $this->db->where('cd.id_contract', $id);
    //     $this->db->order_by('cd.start_valid', 'ASC');

    //     $result = $this->db->get()->result_array();

    //     // Debug
    //     error_log("Contract dates query: " . $this->db->last_query());
    //     error_log("Result: " . print_r($result, true));

    //     // Process results untuk menghindari NULL values
    //     foreach ($result as &$row) {
    //         $row['tipe_pekerja'] = $row['tipe_pekerja'] ?? 'N/A';
    //         $row['nameofcontract'] = $row['nameofcontract'] ?? 'N/A';
    //         $row['workprovidername'] = $row['workprovidername'] ?? 'N/A';
    //         $row['staff_identifi'] = $row['contract_staff_identifi'];
    //         // staff_identifi sudah ada di cd.* dari tblcontract_dates
    //     }

    //     return $result;
    // }

    public function get_contract_dates($id)
    {
        if (is_numeric($id)) {
            $this->db->select('cd.*, tw.tipe_pekerja, ec.nameofcontract, cp.workprovidername,cd.staff_identifi as contract_staff_identifi,');
            $this->db->from(db_prefix() . 'contract_dates cd');
            $this->db->join('tbl_typeofworker tw', 'tw.id = cd.type_worker_id', 'left');
            $this->db->join('tbl_employmentcontract ec', 'ec.id = cd.employment_status_id', 'left'); // Updated this line
            $this->db->join('tbl_contractprovider cp', 'cp.id = cd.provider_id', 'left');
            $this->db->where('cd.id_contract', $id);

            $result = $this->db->get()->result_array();

            // Debug
            error_log("Contract dates query: " . $this->db->last_query());
            error_log("Result: " . print_r($result, true));

            return $result;
            foreach ($result as &$row) {
                        $row['tipe_pekerja'] = $row['tipe_pekerja'] ?? 'N/A';
                        $row['nameofcontract'] = $row['nameofcontract'] ?? 'N/A';
                        $row['workprovidername'] = $row['workprovidername'] ?? 'N/A';
                        $row['staff_identifi'] = $row['contract_staff_identifi'];
                        // staff_identifi sudah ada di cd.* dari tblcontract_dates
                    }
        }
        return [];
    }
//     public function get_contract_dates($id)
// {
//     if (is_numeric($id)) {
//         $this->db->select('cd.id, cd.id_contract, cd.start_valid, cd.end_valid, 
//                           cd.provider_id, cd.type_worker_id, cd.employment_status_id, 
//                           cd.contract_status, cd.staff_identifi, 
//                           tw.tipe_pekerja, ec.nameofcontract', false);
//         $this->db->from(db_prefix() . 'contract_dates cd');
//         $this->db->join('tbl_typeofworker tw', 'tw.id = cd.type_worker_id', 'left');
//         $this->db->join('tbl_employmentcontract ec', 'ec.id = cd.employment_status_id', 'left');
//         $this->db->where('cd.id_contract', $id);

//         $result = $this->db->get()->result_array();
//         return $result;
//     }
//     return [];
// }

    public function add_contract_dates($data)
    {
        $this->db->insert(db_prefix() . 'contract_dates', $data);
        $insert_id = $this->db->insert_id();
        return $insert_id;
    }
    public function update_contract_dates($data, $id)
    {
        $this->db->where('id', $id);
        $this->db->update(db_prefix() . 'contract_dates', $data);
        if ($this->db->affected_rows() > 0) {
            return true;
        }
        return false;
    }
    public function delete_contract_dates($id)
    {
        $this->db->where('id', $id);
        $this->db->delete(db_prefix() . 'contract_dates');
        if ($this->db->affected_rows() > 0) {
            return true;
        }

        return false;
    }

    public function get_contract_staff_name($id = false)
    {
        $this->db->select('staff');
        $this->db->from(db_prefix() . 'staff_contract');
        $this->db->where('id_contract', $id);
        $staff_contract = $this->db->get()->row_array();

        if (!$staff_contract) {
            return null;
        }

        $staff = $staff_contract['staff'];

        $this->db->select('firstname, lastname');
        $this->db->from(db_prefix() . 'staff');
        $this->db->where('staffid', $staff);
        $staffid = $this->db->get()->row_array();

        return $staffid ?: null;
    }

    public function get_contract_status($id = false)
    {
        $this->db->select('contract_status');
        $this->db->from(db_prefix() . 'staff_contract');
        $this->db->where('id_contract', $id);

        $status = $this->db->get()->row();

        return $status ? $status->contract_status : null;
    }

    public function get_contract_id_by_staff($id = false)
    {
        $this->db->select('id_contract');
        $this->db->from(db_prefix() . 'staff_contract');
        $this->db->where('staff', $id);

        $contract_id = $this->db->get()->row();

        return $contract_id ? $contract_id->id_contract : null;
    }

    // For new contracts
    public function add_contract_onboard($data, $id)
    {
        // If no onboarding data, return true
        if (!isset($data['contract_onboards'])) {
            return true;
        }

        $insert_data = [];

        // Process each onboarding item
        foreach ($data['contract_onboards'] as $key => $status) {
            $insert_data[] = [
                'id_contract' => $id,
                'items' => $key,
                'status' => $status
            ];
        }

        if (!empty($insert_data)) {
            return $this->db->insert_batch(db_prefix() . 'contract_onboard', $insert_data);
        }

        return true;
    }

    // For updating existing contracts
    public function update_contract_onboard($data, $id)
    {
        // Delete existing items for this contract first
        $this->db->where('id_contract', $id);
        $this->db->delete(db_prefix() . 'contract_onboard');

        // If no onboarding data after deletion, return true
        if (!isset($data['contract_onboards'])) {
            return true;
        }

        $insert_data = [];

        // Process each onboarding item
        foreach ($data['contract_onboards'] as $key => $status) {
            $insert_data[] = [
                'id_contract' => $id,
                'items' => $key,
                'status' => $status
            ];
        }

        if (!empty($insert_data)) {
            return $this->db->insert_batch(db_prefix() . 'contract_onboard', $insert_data);
        }

        return true;
    }

    public function get_contract_onboards($id)
    {
        $this->db->where('id_contract', $id);
        $result = $this->db->get(db_prefix() . 'contract_onboard')->result_array();

        // Convert to associative array with items as keys and status as values
        $onboards = [];
        foreach ($result as $row) {
            $onboards[$row['items']] = $row['status'];
        }
        return $onboards;
    }

    public function get_available_onboarding_items()
    {
        return [
            'id_card' => [
                'name' => 'ID Card',
                'status' => ['completed']
            ],
            'building_access' => [
                'name' => 'Kartu Akses Gedung',
                'status' => ['completed']
            ],
            'parking_access' => [
                'name' => 'Kartu Fasilitas Parkir',
                'status' => ['completed']
            ],
            'network_access' => [
                'name' => 'Akses Jaringan',
                'status' => ['completed']
            ],
            'email_access' => [
                'name' => 'Akses Email',
                'status' => ['completed']
            ],
            'database_access' => [
                'name' => 'Akses Database dan Sistem',
                'status' => ['completed']
            ],
            'application_access' => [
                'name' => 'Akses Aplikasi (Jika Ada)',
                'status' => ['completed']
            ],
            'source_code_access' => [
                'name' => 'Akses Source Code',
                'status' => ['completed']
            ],
            'work_tools' => [
                'name' => 'Tools Kerja',
                'status' => ['completed']
            ],
            'it_equipment' => [
                'name' => 'Perangkat IT Lainnya',
                'status' => ['completed']
            ],
            'computer_equipment' => [
                'name' => 'Komputer/Laptop/Notebook dan Perlengkapannya',
                'status' => ['completed']
            ]
        ];
    }

    //for insurance
    public function get_insurance_staff_name($staff_id = false)
    {
        if (!$staff_id) {
            return null;
        }

        $this->db->select('firstname, lastname');
        $this->db->from(db_prefix() . 'staff');
        $this->db->where('staffid', $staff_id);
        $staff = $this->db->get()->row_array();

        return $staff ?: null;
    }

    public function get_staff_without_contracts()
    {
        $this->db->select('staff.*');
        $this->db->from(db_prefix() . 'staff staff');
        $this->db->where('staff.active', 1);
        // exclude superadmin
        $this->db->where('staff.staffid !=', 1);
        // Left join to check for existing contracts
        $this->db->join(
            db_prefix() . 'staff_contract contract',
            'staff.staffid = contract.staff',
            'left'
        );
        // Only get staff with no contracts
        $this->db->where('contract.id_contract IS NULL');

        $query = $this->db->get();
        return $query->result_array();
    }

    // additional method for dashboard
    public function getFilterableDashboardData($filters = [])
    {
        $latest_data['total_active_staff'] = $this->hrm_model->countActiveStaff($filters);
        $latest_data['new_staff_of_the_month'] = $this->hrm_model->countNewStaffInMonth($filters);
        $latest_data['total_staff_with_insurances'] = $this->hrm_model->countStaffInsurance($filters);
        $latest_data['expiring_contracts'] = $this->hrm_model->getExpiringContracts($filters);
        $latest_data['overdue_contracts'] = $this->hrm_model->getOverdueContracts($filters);
        $latest_data['staff_per_division'] = $this->hrm_model->getStaffPerDivision($filters);
        $latest_data['birthday_staff'] = $this->hrm_model->getBirthdayStaff($filters) ?: [];
        $latest_data['total_staff_head_non_head'] = $this->hrm_model->getStaffHeadAndNonHeadCounts($filters);
        $latest_data['total_staff_by_contract_provider'] = $this->hrm_model->getStaffContractProvider($filters);
        $latest_data['total_staff_project_non_project'] = $this->hrm_model->getStaffProjectAndNonProject($filters);
        $latest_data['total_staff_fixed_permanent'] = $this->hrm_model->getStaffFixedAndPermanentContract($filters);
        $latest_data['total_staff_by_contract_status'] = $this->hrm_model->getContractStatusCounts($filters);
        $latest_data['total_staff_by_employment_status'] = $this->hrm_model->getEmploymentStatusCounts($filters);

        $staff_report_response = $this->hrm_model->get_staff_report($filters);
        $staff_report_mapped = $this->hrm_model->getStaffReportData($staff_report_response);
        $latest_data['staff_reports'] = $this->hrm_model->getStaffReportHtml($staff_report_mapped);

        // consider to refactor : move to the related method (SRP)
        foreach ($latest_data['overdue_contracts']['items'] as &$overdue_contract) {
            $overdue_contract['name_contract'] = htmlspecialchars($overdue_contract['name_contract']);
            $overdue_contract['staff'] = get_staff_full_name($overdue_contract['staff']);
            $overdue_contract['start_valid'] = _d($overdue_contract['start_valid']);
            $overdue_contract['end_valid'] = _d($overdue_contract['end_valid']);
            $overdue_contract['contract_status'] = _l($overdue_contract['contract_status']);
        }

        // consider to refactor : move to the related method (SRP)
        foreach ($latest_data['expiring_contracts']['items'] as &$expire_contract) {
            $expire_contract['name_contract'] = htmlspecialchars($expire_contract['name_contract']);
            $expire_contract['staff'] = get_staff_full_name($expire_contract['staff']);
            $expire_contract['start_valid'] = _d($expire_contract['start_valid']);
            $expire_contract['end_valid'] = _d($expire_contract['end_valid']);
            $expire_contract['contract_status'] = _l($expire_contract['contract_status']);
        }

        // consider to refactor : move to the related method (SRP)
        foreach ($latest_data['staff_per_division'] as &$division) {
            $division['total_staff'] = htmlspecialchars($division['total_staff']);
        }


        return $latest_data;
    }

    // ACTIVE STAFF -done
    public function countActiveStaff($filters = [])
    {
        // Membersihkan filter kosong
        $filters = array_filter($filters);

        // Start building the query
        $this->db->select('COUNT(*) AS total_active_staff');
        $this->db->from('tblstaff s');
        $this->db->join('tblstaff_contract sc', 's.staffid = sc.staff', 'left');

        // exclude superadmin
        $this->db->where('s.staffid !=', '1');

        // month and year filtering based on contract started date
        if (!empty($filters['month']) && !empty($filters['year'])) {
            $endDate = date('Y-m-d', strtotime($filters['year'] . '-' . $filters['month'] . '-' . date('d')));
            $this->db->where('sc.end_valid >=', $endDate);
        } else {
            $this->db->where('s.active', 1);
        }

        // job_position(divisi) filtering
        if (!empty($filters['job_position'])) {
            $this->db->where_in('s.job_position', $filters['job_position']);
        }

        // role (posisi/jabatan) filtering
        if (!empty($filters['role'])) {
            $this->db->where_in('s.role', $filters['role']);
        }

        // contract status filtering
        if (!empty($filters['contract_status'])) {
            $this->db->where_in('sc.contract_status', $filters['contract_status']);
        }

        $query = $this->db->get();
        return $query->row()->total_active_staff;
    }

    // NEW STAFF OF THE MONTHS  -done
    public function countNewStaffInMonth($filters = [])
    {
        // Clean empty filters
        $filters = array_filter($filters);

        // Start building the query
        $this->db->select('COUNT(DISTINCT sc.staff) AS new_staff_count');
        $this->db->from('tblstaff_contract sc');
        $this->db->join('(
            SELECT id_contract, MIN(start_valid) AS earliest_start_valid
            FROM tblcontract_dates
            GROUP BY id_contract
        ) cd', 'sc.id_contract = cd.id_contract', 'left');

        // Month and year filtering based on the earliest start date
        if (!empty($filters['month']) && !empty($filters['year'])) {
            $this->db->where('MONTH(cd.earliest_start_valid)', $filters['month']);
            $this->db->where('YEAR(cd.earliest_start_valid)', $filters['year']);
        } else {
            // If no filters are provided, default to the current month and year
            $this->db->where('MONTH(cd.earliest_start_valid)', date('m'));
            $this->db->where('YEAR(cd.earliest_start_valid)', date('Y'));
        }

        // Job position filtering
        if (!empty($filters['job_position'])) {
            $this->db->join('tblstaff s', 's.staffid = sc.staff', 'left');
            $this->db->where_in('s.job_position', $filters['job_position']);
        }

        // Role filtering
        if (!empty($filters['role'])) {
            $this->db->join('tblstaff s', 's.staffid = sc.staff', 'left');
            $this->db->where_in('s.role', $filters['role']);
        }

        // Contract status filtering
        if (!empty($filters['contract_status'])) {
            $this->db->where_in('sc.contract_status', $filters['contract_status']);
        }

        // Execute the query
        $query = $this->db->get();

        // Return the count of new staff
        return $query->row()->new_staff_count;
    }

    // STAFF INSURANCE -done
    public function countStaffInsurance($filters = [])
    {
        // Clean empty filters
        $filters = array_filter($filters);

        // Start building the query
        $this->db->select('COUNT(*) AS total_staff_insurance');
        $this->db->from('tblstaff_insurance si');
        $this->db->join('tblstaff s', 'si.staff_id = s.staffid', 'left');
        $this->db->join('tblstaff_contract sc', 's.staffid = sc.staff', 'left');
        // $this->db->where('s.active', 1);

        // job_position(divisi) filtering
        if (!empty($filters['job_position'])) {
            $this->db->where_in('s.job_position', $filters['job_position']);
        }

        // role (posisi/jabatan) filtering
        if (!empty($filters['role'])) {
            $this->db->where_in('s.role', $filters['role']);
        }

        if (!empty($filters['active'])) {
            $this->db->where_in('s.active', $filters['active']);
        }

        // contract status filtering
        if (!empty($filters['contract_status'])) {
            $this->db->where_in('sc.contract_status', $filters['contract_status']);
        }

        $query = $this->db->get();
        return $query->row()->total_staff_insurance;
    }

    // EXPIRING CONTRACT -done
    public function getExpiringContracts($filters = [])
    {
        $filters = array_filter($filters);

        $this->db->select('sc.*, sct.name_contracttype');
        $this->db->from('tblstaff_contract sc');
        $this->db->join('tblstaff_contracttype sct', 'sc.contract_status = sct.id_contracttype', 'left');
        $this->db->join('tblstaff s', 's.staffid = sc.staff', 'left');

        // month and year filtering based on contract end date
        if (!empty($filters['month']) && !empty($filters['year'])) {
            $startDate = date('Y-m-d', strtotime($filters['year'] . '-' . $filters['month'] . '-' . date('d')));
            $endDate = date('Y-m-t', strtotime('+2 month', strtotime($startDate)));
            $this->db->where('sc.end_valid >=', $startDate);
            $this->db->where('sc.end_valid <=', $endDate);
        } else {
            // Filtering for contracts expiring within the next two months
            $this->db->where('sc.end_valid <=', date('Y-m-d', strtotime('+2 month', strtotime(date('Y-m-d')))));
            $this->db->where('sc.end_valid >=', date('Y-m-d'));
        }

        // job_position (divisi) filtering
        if (!empty($filters['job_position'])) {
            $this->db->where_in('s.job_position', $filters['job_position']);
        }

        // role (posisi/jabatan) filtering
        if (!empty($filters['role'])) {
            $this->db->where_in('s.role', $filters['role']);
        }

        if (!empty($filters['active'])) {
            $this->db->where_in('s.active', $filters['active']);
        }

        // contract status filtering
        if (!empty($filters['contract_status'])) {
            $this->db->where_in('sc.contract_status', $filters['contract_status']);
        }

        $expiring_contracts = $this->db->get()->result_array();
        $total_expiring_contracts = count($expiring_contracts);

        return [
            'total' => $total_expiring_contracts,
            'items' => $expiring_contracts
        ];
    }

    // OVERDUE CONTRACT -done
    public function getOverdueContracts($filters = [])
    {
        $filters = array_filter($filters);

        $this->db->select('sc.*, sct.name_contracttype');
        $this->db->from('tblstaff_contract sc');
        $this->db->join('tblstaff_contracttype sct', 'sc.contract_status = sct.id_contracttype', 'left');
        $this->db->join('tblstaff s', 's.staffid = sc.staff', 'left');

        // month and year filtering based on contract end date
        if (!empty($filters['month']) && !empty($filters['year'])) {
            $startDate = date('Y-m-d', strtotime($filters['year'] . '-' . $filters['month'] . '-' . date('d')));
            $this->db->where('sc.end_valid <', $startDate);
        } else {
            // Filtering for overdue contracts
            $this->db->where('sc.end_valid <', date('Y-m-d'));
        }

        // job_position (divisi) filtering
        if (!empty($filters['job_position'])) {
            $this->db->where_in('s.job_position', $filters['job_position']);
        }

        // role (posisi/jabatan) filtering
        if (!empty($filters['role'])) {
            $this->db->where_in('s.role', $filters['role']);
        }

        // active status filtering
        if (!empty($filters['active'])) {
            $this->db->where_in('s.active', $filters['active']);
        }

        // contract status filtering
        if (!empty($filters['contract_status'])) {
            $this->db->where_in('sc.contract_status', $filters['contract_status']);
        }

        $overdue_contracts = $this->db->get()->result_array();
        $total_overdue_contracts = count($overdue_contracts);

        return [
            'total' => $total_overdue_contracts,
            'items' => $overdue_contracts
        ];
    }

    // -- STAFF REPORT -- please implement
    public function get_staff_report($filters = [])
    {
        $sql = $this->build_staff_report_query($filters);
        $query = $this->db->query($sql);
        return $query->result_array();
    }

    private function build_staff_report_query($filters = [])
    {
        // Start building the query
        $query = "
            SELECT 
                s.staffid, s.job_position, s.role, s.active, jp.position_name, rl.name, c.contract_status,
                CASE 
                    WHEN s.sex IS NULL OR s.sex = '' THEN 0 
                    ELSE 1 
                END AS personal_data,
                COALESCE((SELECT 1 FROM tblstaff_families WHERE staff_number = s.staffid GROUP BY staff_number), 0) AS has_family_data,
                COALESCE((SELECT 1 FROM tblstaff_formal_educations WHERE staff_number = s.staffid GROUP BY staff_number), 0) AS has_formal_education_data,
                COALESCE((SELECT 1 FROM tblstaff_non_formal_educations WHERE staff_number = s.staffid GROUP BY staff_number), 0) AS has_non_formal_education_data,
                COALESCE((SELECT 1 FROM tblstaff_language_capacity WHERE staff_number = s.staffid GROUP BY staff_number), 0) AS has_language_capacity_data,
                COALESCE((SELECT 1 FROM tblskill WHERE staff_number = s.staffid GROUP BY staff_number), 0) AS has_skill_data,
                COALESCE((SELECT 1 FROM tblstaff_working_experience WHERE staff_number = s.staffid GROUP BY staff_number), 0) AS has_working_experience_data,
                COALESCE((SELECT 1 FROM tblstaff_referencies WHERE staff_number = s.staffid GROUP BY staff_number), 0) AS has_referencies_data,
                COALESCE((SELECT 1 FROM tblstaff_emergency_contacts WHERE staff_number = s.staffid GROUP BY staff_number), 0) AS has_emergency_contacts_data,
                COALESCE((SELECT 1 FROM tblstaff_project_division WHERE staff_number = s.staffid GROUP BY staff_number), 0) AS has_project_division_data,
                COALESCE((SELECT contract_status FROM tblstaff_contract WHERE staff = s.staffid LIMIT 1), 'No Contract') AS contract_status,
                CASE 
                    WHEN i.insurance_id IS NOT NULL THEN 1 
                    ELSE 0 
                END AS has_insurance_data,
                CASE 
                    WHEN i.bpjs_kesehatan <> '' THEN 1 
                    ELSE 0 
                END AS has_bpjs_health,
                CASE 
                    WHEN i.bpjs_ketenagakerjaan <> '' THEN 1 
                    ELSE 0 
                END AS has_bpjs_employment,
                CASE 
                    WHEN i.private_insurance <> '' THEN 1 
                    ELSE 0 
                END AS has_private_insurance,
                CASE 
                    WHEN i.jaminan_pensiun <> '' THEN 1 
                    ELSE 0 
                END AS has_jaminan_pensiun
            FROM 
                tblstaff s
            LEFT JOIN tbljob_position jp ON s.job_position = jp.position_id 
            LEFT JOIN tblroles rl ON s.role = rl.roleid 
            LEFT JOIN tblstaff_insurance i ON s.staffid = i.staff_id
            LEFT JOIN tblstaff_contract c ON s.staffid = c.staff
        ";

        // Apply filters dynamically
        $whereClauses = [];
        if (!empty($filters['job_position'])) {
            $positions = implode(',', array_map('intval', $filters['job_position']));
            $whereClauses[] = "s.job_position IN ($positions)";
        }
        if (!empty($filters['role'])) {
            $roles = implode(',', array_map('intval', $filters['role']));
            $whereClauses[] = "s.role IN ($roles)";
        }
        if (!empty($filters['active'])) {
            $activeStatuses = implode(',', array_map('intval', $filters['active']));
            $whereClauses[] = "s.active IN ($activeStatuses)";
        }
        if (!empty($filters['contract_status'])) {
            $contractStatuses = implode("','", array_map('addslashes', $filters['contract_status']));
            $whereClauses[] = "c.contract_status IN ('$contractStatuses')";
        }

        // Append WHERE clause to the query if filters exist
        if (!empty($whereClauses)) {
            $query .= " WHERE " . implode(' AND ', $whereClauses);
        }

        return $query;
    }

    function getStaffReportData($data)
    {
        $staffReports = [];
        foreach ($data as $staff) {
            $personalData = [
                'is_personal_data_complete' => $staff['personal_data'],
                'has_family_data' => $staff['has_family_data'],
                'has_formal_education_data' => $staff['has_formal_education_data'],
                'has_non_formal_education_data' => $staff['has_non_formal_education_data'],
                'has_language_capacity' => $staff['has_language_capacity_data'],
                'has_skill_data' => $staff['has_skill_data'],
                'has_working_experience_data' => $staff['has_working_experience_data'],
                'has_referencies_data' => $staff['has_referencies_data'],
                'has_emergency_contacs_data' => $staff['has_emergency_contacts_data'],
                'has_project_divission_data' => $staff['has_project_division_data']
            ];

            $allDataPresent = array_reduce($personalData, function ($carry, $item) {
                return $carry && ($item == 1);
            }, true);

            $insuranceData = [
                'bpjs_kesehatan' => $staff['has_bpjs_health'],
                'bpjs_ketenagakerjaan' => $staff['has_bpjs_employment'],
                'private_insurance' => $staff['has_private_insurance'],
                'jaminan_pensiun' => $staff['has_jaminan_pensiun']
            ];

            if ($staff['contract_status'] !== 'No Contract') {
                $staff['contract_status'] =
                    $this->db->select('name_contracttype')->from('tblstaff_contracttype')->where('id_contracttype', $staff['contract_status'])->get()->row()->name_contracttype;
            }


            $noDataPresent = array_reduce($insuranceData, function ($carry, $item) {
                return $carry && ($item == 0);
            }, true);

            $staffReports[] = [
                'staffid' => $staff['staffid'],
                'name' => get_staff_full_name($staff['staffid']),
                'role' => $staff['name'],
                'position_name' => $staff['position_name'],
                'personal_data' => $personalData,
                'all_data_present' => $allDataPresent,
                'insurance_data' => $insuranceData,
                'no_data_present' => $noDataPresent,
                'contract_status' => $staff['contract_status']
            ];
        }

        return $staffReports;
    }

    // Fungsi untuk menghasilkan HTML staff report
    function getStaffReportHtml($staffReports)
    {
        $returnData = [];
        $no = 1;
        foreach ($staffReports as $staff) {
            $labels = [];
            
            // Skip staffid 1 (superadmin)
            if ($staff['staffid'] == 1) {
                continue;
            }

            // Identity
            $nameWithProfile = '<div class="staff-info-container">';
            $nameWithProfile .= '<a href="' . admin_url('hrm/member/' . $staff['staffid']) . '">' . staff_profile_image($staff['staffid'], ['staff-profile-image-small']) . '</a>';
            $nameWithProfile .= '<div class="staff-sub-info-container">';
            $nameWithProfile .= '<a href="' . admin_url('hrm/member/' . $staff['staffid']) . '">' . $staff['name'] . '</a>';
            $nameWithProfile .= '<p>' . $staff['role'] . ' | ' . $staff['position_name'] . '</p>';
            $nameWithProfile .= '</div>';
            $nameWithProfile .= '</div>';
            
            // Personal Data Labels
            if ($staff['all_data_present']) {
                $labels[] = '<span class="label label-success" style="font-size: 12px;">All Data Complete</span>';
            } else {
                foreach ($staff['personal_data'] as $key => $data) {
                    if ($data == 0) {
                        $labels[] = '<span class="label label-danger" style="margin-left: 5px; margin-bottom:5px; font-size: 12px;">' . _l($key) . '</span>';
                    }
                }
            }
            
            // Status Kontrak
            $contractStatus = '<span style="font-size: 12px;" class="label ' . ($staff['contract_status'] !== 'No Contract' ? 'label-success' : 'label-danger') . '">' . _l($staff['contract_status']) . '</span>';
            
            // Insurance Status
            $insuranceStatus = '';
            if ($staff['no_data_present']) {
                $insuranceStatus = '<span class="label label-danger" style="font-size: 12px;">No Insurance</span>';
            } else {
                foreach ($staff['insurance_data'] as $key => $data) {
                    if ($data == 1) {
                        $insuranceStatus .= '<span class="label label-success" style="margin-left: 5px; margin-bottom:5px; font-size: 12px;">' . _l($key) . '</span>';
                    }
                }
            };
            
            $returnData [] = [
                'no' => $no++,
                'nameWithProfile' => $nameWithProfile,
                'labels' => implode(' ', $labels),
                'contractStatus' => $contractStatus,
                'insuranceStatus' => $insuranceStatus
            ];
        }
        return $returnData;
    }


    // STAFF PER DIVISI -- done
    public function getStaffPerDivision($filters = [])
    {
        $filters = array_filter($filters);

        // Start building the query
        $this->db->select('jp.position_name, jp.position_id, COUNT(ts.staffid) AS total_staff');
        $this->db->from('tbljob_position jp');
        $this->db->join('tblstaff ts', 'ts.job_position = jp.position_id', 'left');

        // Apply filters if they exist
        if (!empty($filters['job_position'])) {
            $this->db->where_in('jp.position_id', $filters['job_position']);
        }

        if (isset($filters['active'])) {
            $this->db->where_in('ts.active', $filters['active']);
        }

        // Group and order the results
        $this->db->group_by('jp.position_id, jp.position_name');
        $this->db->order_by('total_staff', 'DESC');

        // Execute the query and return results
        return $this->db->get()->result_array();
    }

    // STAFF BIRTHDAY -- done
    public function getBirthdayStaff($filters = [])
    {
        $filters = array_filter($filters);

        $this->db->select('*')->from('tblstaff s');

        // month and year filtering based on birthday end date
        if (!empty($filters['month'])) {
            $this->db->where('MONTH(s.birthday)', $filters['month']);
        } else {
            // Default to current month if no filters are provided
            $this->db->where('MONTH(s.birthday)', date('m'));
        }

        // job_position (divisi) filtering
        if (!empty($filters['job_position'])) {
            $this->db->where_in('s.job_position', $filters['job_position']);
        }

        // role (posisi/jabatan) filtering
        if (!empty($filters['role'])) {
            $this->db->where_in('s.role', $filters['role']);
        }

        // active status filtering
        if (!empty($filters['active'])) {
            $this->db->where_in('s.active', $filters['active']);
        }

        $this->db->order_by('s.birthday', 'ASC');
        $birthday_staff = $this->db->get()->result_array();

        // Prepare the response data
        $data = [];
        foreach ($birthday_staff as $index => $staff) {
            $data[] = [
                'no' => $index + 1,
                'profile_image' => staff_profile_image($staff['staffid'], ['staff-profile-image-small']),
                'name' => get_staff_full_name($staff['staffid']),
                'email' => htmlspecialchars($staff['email']),
                'departments' => $this->hrm_model->get_job_position($staff['job_position']),
                'birthday' => _d($staff['birthday']),
                'sex' => _l($staff['sex']),
                'staffid' => $staff['staffid']
            ];
        }

        return $data;
    }

    // STAFF HEADCOUNT AND NON HEADCOUNT -done
    public function getStaffHeadAndNonHeadCounts($filters = [])
    {
        $this->db->select('
            SUM(CASE WHEN sc.type_worker_id = 1 THEN 1 ELSE 0 END) AS total_headcount_staff,
            SUM(CASE WHEN sc.type_worker_id IN (2, 3, 4, 5) THEN 1 ELSE 0 END) AS total_non_headcount_staff
        ', false);

        $this->db->from('tblstaff s');
        $this->db->join('(
            SELECT staff, MAX(start_valid) AS latest_start_date
            FROM tblstaff_contract
            GROUP BY staff
        ) AS latest_sc', 's.staffid = latest_sc.staff', 'left');

        $this->db->join('tblstaff_contract sc', 'latest_sc.staff = sc.staff AND latest_sc.latest_start_date = sc.start_valid', 'left');

        // APPLY FILTER
        if (!empty($filters['month']) && !empty($filters['year'])) {
            $startDate = date('Y-m-d', strtotime($filters['year'] . '-' . $filters['month'] . '-01'));
            $endDate = date('Y-m-t', strtotime($filters['year'] . '-' . $filters['month'] . '-01'));

            $this->db->where('sc.start_valid <=', $endDate);
            $this->db->where('sc.end_valid >=', $startDate);
        }

        if (!empty($filters['job_position'])) {
            $this->db->where_in('s.job_position', $filters['job_position']);
        }

        if (!empty($filters['role'])) {
            $this->db->where_in('s.role', $filters['role']);
        }

        if (!empty($filters['contract_status'])) {
            $this->db->where_in('sc.contract_status', $filters['contract_status']);
        }

        // Active status filtering
        if (!empty($filters['active'])) {
            $this->db->where_in('s.active', $filters['active']);
        }

        // No GROUP BY needed since we are only aggregating
        $query = $this->db->get();
        return $query->row_array();
    }

    // STAFF CONTRACT PROVIDER
    public function getStaffContractProvider($filters = [])
    {
        $this->db->select('
            SUM(CASE WHEN sc.provider_id = 1 THEN 1 ELSE 0 END) AS total_bit_staff,
            SUM(CASE WHEN sc.provider_id = 2 THEN 1 ELSE 0 END) AS total_vendor_staff
        ', false);

        $this->db->from('tblstaff s');
        $this->db->join('(
            SELECT staff, MAX(start_valid) AS latest_start_date
            FROM tblstaff_contract
            GROUP BY staff
        ) AS latest_sc', 's.staffid = latest_sc.staff', 'left');

        $this->db->join('tblstaff_contract sc', 'latest_sc.staff = sc.staff AND latest_sc.latest_start_date = sc.start_valid', 'left');

        // APPLY FILTER
        if (!empty($filters['month']) && !empty($filters['year'])) {
            $startDate = date('Y-m-d', strtotime($filters['year'] . '-' . $filters['month'] . '-01'));
            $endDate = date('Y-m-t', strtotime($filters['year'] . '-' . $filters['month'] . '-01'));

            $this->db->where('sc.start_valid <=', $endDate);
            $this->db->where('sc.end_valid >=', $startDate);
        }

        if (!empty($filters['job_position'])) {
            $this->db->where_in('s.job_position', $filters['job_position']);
        }

        if (!empty($filters['role'])) {
            $this->db->where_in('s.role', $filters['role']);
        }

        if (!empty($filters['contract_status'])) {
            $this->db->where_in('sc.contract_status', $filters['contract_status']);
        }

        // Active status filtering
        if (!empty($filters['active'])) {
            $this->db->where_in('s.active', $filters['active']);
        }

        // No GROUP BY needed since we are only aggregating
        $query = $this->db->get();
        return $query->row_array();
    }

    // STAFF PROJECT AND NON PROJECT
    public function getStaffProjectAndNonProject($filters = [])
    {
        $this->db->select('
            SUM(CASE WHEN sc.type_worker_id IN (1, 4) THEN 1 ELSE 0 END) AS total_non_project_staff,
            SUM(CASE WHEN sc.type_worker_id IN (2, 3, 5) THEN 1 ELSE 0 END) AS total_project_staff
        ', false);

        $this->db->from('tblstaff s');
        $this->db->join('(
            SELECT staff, MAX(start_valid) AS latest_start_date
            FROM tblstaff_contract
            GROUP BY staff
        ) AS latest_sc', 's.staffid = latest_sc.staff', 'left');

        $this->db->join('tblstaff_contract sc', 'latest_sc.staff = sc.staff AND latest_sc.latest_start_date = sc.start_valid', 'left');

        // APPLY FILTER
        if (!empty($filters['month']) && !empty($filters['year'])) {
            $startDate = date('Y-m-d', strtotime($filters['year'] . '-' . $filters['month'] . '-01'));
            $endDate = date('Y-m-t', strtotime($filters['year'] . '-' . $filters['month'] . '-01'));

            $this->db->where('sc.start_valid <=', $endDate);
            $this->db->where('sc.end_valid >=', $startDate);
        }

        if (!empty($filters['job_position'])) {
            $this->db->where_in('s.job_position', $filters['job_position']);
        }

        if (!empty($filters['role'])) {
            $this->db->where_in('s.role', $filters['role']);
        }

        if (!empty($filters['contract_status'])) {
            $this->db->where_in('sc.contract_status', $filters['contract_status']);
        }

        // Active status filtering
        if (!empty($filters['active'])) {
            $this->db->where_in('s.active', $filters['active']);
        }

        // No GROUP BY needed since we are only aggregating
        $query = $this->db->get();
        return $query->row_array();
    }

    // STAFF FIXED AND PERMANENT CONTRACT
    public function getStaffFixedAndPermanentContract($filters = [])
    {
        $this->db->select('
            SUM(CASE WHEN sc.type_worker_id IN (1, 5) THEN 1 ELSE 0 END) AS total_permanent_contract_staff,
            SUM(CASE WHEN sc.type_worker_id IN (2, 3, 4) THEN 1 ELSE 0 END) AS total_fixed_contract_staff
        ', false);

        $this->db->from('tblstaff s');
        $this->db->join('(
            SELECT staff, MAX(start_valid) AS latest_start_date
            FROM tblstaff_contract
            GROUP BY staff
        ) AS latest_sc', 's.staffid = latest_sc.staff', 'left');

        $this->db->join('tblstaff_contract sc', 'latest_sc.staff = sc.staff AND latest_sc.latest_start_date = sc.start_valid', 'left');

        // APPLY FILTER
        if (!empty($filters['month']) && !empty($filters['year'])) {
            $startDate = date('Y-m-d', strtotime($filters['year'] . '-' . $filters['month'] . '-01'));
            $endDate = date('Y-m-t', strtotime($filters['year'] . '-' . $filters['month'] . '-01'));

            $this->db->where('sc.start_valid <=', $endDate);
            $this->db->where('sc.end_valid >=', $startDate);
        }

        if (!empty($filters['job_position'])) {
            $this->db->where_in('s.job_position', $filters['job_position']);
        }

        if (!empty($filters['role'])) {
            $this->db->where_in('s.role', $filters['role']);
        }

        if (!empty($filters['contract_status'])) {
            $this->db->where_in('sc.contract_status', $filters['contract_status']);
        }

        // Active status filtering
        if (!empty($filters['active'])) {
            $this->db->where_in('s.active', $filters['active']);
        }

        // No GROUP BY needed since we are only aggregating
        $query = $this->db->get();
        return $query->row_array();
    }
    
    // STAFF CONTRACT STATUS 
    public function getContractStatusCounts($filters = [])
    {
        $this->db->select("
            tct.name_contracttype AS contract_name,
            COUNT(CASE WHEN sc.contract_status = tct.id_contracttype THEN 1 ELSE NULL END) AS total_contracts
        ", false);

        $this->db->from('tblstaff_contract sc');
        $this->db->join('tblstaff_contracttype tct', 'sc.contract_status = tct.id_contracttype', 'left');
        $this->db->join('tblstaff s', 'sc.staff = s.staffid', 'left');
        $this->db->group_by('tct.id_contracttype');
        $this->db->order_by('tct.id_contracttype');


        // Filter by month and year
        if (!empty($filters['month']) && !empty($filters['year'])) {
            $startDate = date('Y-m-d', strtotime($filters['year'] . '-' . $filters['month'] . '-01'));
            $endDate = date('Y-m-t', strtotime($filters['year'] . '-' . $filters['month'] . '-01'));

            $this->db->where('sc.start_valid <=', $endDate);
            $this->db->where('sc.end_valid >=', $startDate);
        }

        // Apply other filters
        if (!empty($filters['job_position'])) {
            $this->db->where_in('s.job_position', $filters['job_position']);
        }

        if (!empty($filters['role'])) {
            $this->db->where_in('s.role', $filters['role']);
        }

        if (isset($filters['active'])) {
            $this->db->where_in('s.active', $filters['active']);
        }

        $query = $this->db->get()->result_array();
        return $query;
    }

    // STAFF EMPLOYMENT STATUS 
    public function getEmploymentStatusCounts($filters = [])
    {
        $this->db->select("
            tec.nameofcontract AS employment_status,
            COUNT(CASE WHEN sc.employment_status_id = tec.id THEN 1 ELSE NULL END) AS total_contracts
        ", false);

        $this->db->from('tblstaff_contract sc');
        $this->db->join('tbl_employmentcontract tec', 'sc.employment_status_id = tec.id', 'left');
        $this->db->join('tblstaff s', 'sc.staff = s.staffid', 'left');
        $this->db->group_by('tec.id');
        $this->db->order_by('tec.id');


        // Filter by month and year
        if (!empty($filters['month']) && !empty($filters['year'])) {
            $startDate = date('Y-m-d', strtotime($filters['year'] . '-' . $filters['month'] . '-01'));
            $endDate = date('Y-m-t', strtotime($filters['year'] . '-' . $filters['month'] . '-01'));

            $this->db->where('sc.start_valid <=', $endDate);
            $this->db->where('sc.end_valid >=', $startDate);
        }

        // Apply other filters
        if (!empty($filters['job_position'])) {
            $this->db->where_in('s.job_position', $filters['job_position']);
        }

        if (!empty($filters['role'])) {
            $this->db->where_in('s.role', $filters['role']);
        }

        if (isset($filters['active'])) {
            $this->db->where_in('s.active', $filters['active']);
        }

        $query = $this->db->get()->result_array();
        return $query;
    }


    public function directly_delete_staff_data($id)
    {
        // Check if the ID is numeric
        if (!is_numeric($id)) {
            return false;
        }

        // Pre-deletion hook
        hooks()->do_action('before_delete_staff_member', [
            'id' => $id,
        ]);

        // Get the full name of the staff member being deleted for logging
        $name = get_staff_full_name($id);
        // $staff_identifi = $this->db->select('staff_identifi')
        //     ->from(db_prefix() . 'staff')
        //     ->where('staffid', $id)
        //     ->get()
        //     ->row_array()['staff_identifi'];

        $staff_contract_id = $this->db->select('id_contract')
            ->from(db_prefix() . 'staff_contract')
            ->where('staff', $id)
            ->get()->row_array()['id_contract'];

        // Delete associated data from various tables

        $tables = [
            'staff_families',
            'staff_formal_educations',
            'staff_non_formal_educations',
            'staff_language_capacity',
            'skill',
            'staff_referencies',
            'staff_emergency_contacts',
            'staff_working_experience',
            'staff_project_division',
        ];

        foreach ($tables as $table) {
            $this->db->where('staff_number', $id);
            $this->db->delete(db_prefix() . $table);
        }

        $this->db->where('staff_id', $id);
        $this->db->delete(db_prefix() . 'staff_insurance');

        $this->db->where('staff', $id);
        $this->db->delete(db_prefix() . 'staff_contract');

        $contract_related_tables = ['contract_dates', 'contract_onboard'];
        foreach ($contract_related_tables as $table) {
            $this->db->where('id_contract', $staff_contract_id);
            $this->db->delete(db_prefix() . $table);
        }

        $this->db->where('addedfrom', $id);
        $this->db->delete(db_prefix() . 'estimates');

        $this->db->where('sale_agent', $id);
        $this->db->delete(db_prefix() . 'estimates');

        $this->db->where('addedfrom', $id);
        $this->db->delete(db_prefix() . 'invoices');

        $this->db->where('sale_agent', $id);
        $this->db->delete(db_prefix() . 'invoices');

        $this->db->where('addedfrom', $id);
        $this->db->delete(db_prefix() . 'expenses');

        $this->db->where('addedfrom', $id);
        $this->db->delete(db_prefix() . 'notes');

        $this->db->where('userid', $id);
        $this->db->delete(db_prefix() . 'newsfeed_post_comments');

        $this->db->where('creator', $id);
        $this->db->delete(db_prefix() . 'newsfeed_posts');

        $this->db->where('staff_id', $id);
        $this->db->delete(db_prefix() . 'projectdiscussions');

        $this->db->where('addedfrom', $id);
        $this->db->delete(db_prefix() . 'projects');

        $this->db->where('addedfrom', $id);
        $this->db->delete(db_prefix() . 'creditnotes');

        $this->db->where('staff_id', $id);
        $this->db->delete(db_prefix() . 'credits');

        $this->db->where('staffid', $id);
        $this->db->delete(db_prefix() . 'project_files');

        $this->db->where('staffid', $id);
        $this->db->delete(db_prefix() . 'proposal_comments');

        $this->db->where('addedfrom', $id);
        $this->db->delete(db_prefix() . 'proposals');

        $this->db->where('staffid', $id);
        $this->db->delete(db_prefix() . 'task_comments');

        $this->db->where('addedfrom', $id);
        $this->db->where('is_added_from_contact', 0);
        $this->db->delete(db_prefix() . 'tasks');

        $this->db->where('staffid', $id);
        $this->db->delete(db_prefix() . 'files');

        $this->db->where('renewed_by_staff_id', $id);
        $this->db->delete(db_prefix() . 'contract_renewals');

        $this->db->where('addedfrom', $id);
        $this->db->delete(db_prefix() . 'task_checklist_items');

        $this->db->where('finished_from', $id);
        $this->db->delete(db_prefix() . 'task_checklist_items');

        $this->db->where('admin', $id);
        $this->db->delete(db_prefix() . 'ticket_replies');

        $this->db->where('admin', $id);
        $this->db->delete(db_prefix() . 'tickets');

        $this->db->where('addedfrom', $id);
        $this->db->delete(db_prefix() . 'leads');

        $this->db->where('assigned', $id);
        $this->db->delete(db_prefix() . 'leads');

        $this->db->where('staff_id', $id);
        $this->db->delete(db_prefix() . 'taskstimers');

        $this->db->where('addedfrom', $id);
        $this->db->delete(db_prefix() . 'contracts');

        $this->db->where('assigned_from', $id);
        $this->db->where('is_assigned_from_contact', 0);
        $this->db->delete(db_prefix() . 'task_assigned');

        $this->db->where('responsible', $id);
        $this->db->delete(db_prefix() . 'leads_email_integration');

        $this->db->where('responsible', $id);
        $this->db->delete(db_prefix() . 'web_to_lead');

        $this->db->where('created_from', $id);
        $this->db->delete(db_prefix() . 'subscriptions');

        $this->db->where('notify_type', 'specific_staff');
        $web_to_lead = $this->db->get(db_prefix() . 'web_to_lead')->result_array();

        foreach ($web_to_lead as $form) {
            if (!empty($form['notify_ids'])) {
                $staff = unserialize($form['notify_ids']);
                if (is_array($staff) && in_array($id, $staff)) {
                    if (($key = array_search($id, $staff)) !== false) {
                        unset($staff[$key]);
                        $staff = serialize(array_values($staff));
                        $this->db->where('id', $form['id']);
                        $this->db->update(db_prefix() . 'web_to_lead', [
                            'notify_ids' => $staff,
                        ]);
                    }
                }
            }
        }

        $this->db->where('id', 1);
        $leads_email_integration = $this->db->get(db_prefix() . 'leads_email_integration')->row();

        if ($leads_email_integration->notify_type == 'specific_staff') {
            if (!empty($leads_email_integration->notify_ids)) {
                $staff = unserialize($leads_email_integration->notify_ids);
                if (is_array($staff) && in_array($id, $staff)) {
                    if (($key = array_search($id, $staff)) !== false) {
                        unset($staff[$key]);
                        $staff = serialize(array_values($staff));
                        $this->db->where('id', 1);
                        $this->db->update(db_prefix() . 'leads_email_integration', [
                            'notify_ids' => $staff,
                        ]);
                    }
                }
            }
        }

        $this->db->where('staff_id', $id);
        $this->db->delete(db_prefix() . 'staff_permissions');

        // Final cleanup: delete the staff member
        $this->db->where('staffid', $id);
        $this->db->delete(db_prefix() . 'staff');

        // Log the deletion activity
        log_activity('Staff Member Deleted [Name: ' . $name . ']');

        // Post-deletion hook
        hooks()->do_action('staff_member_deleted', [
            'id' => $id,
        ]);

        return true;
    }

    public function get_staff_log_data()
    {
        $query = $this->db->query("SELECT * FROM tblactivity_log WHERE `description` LIKE '%Updated His/Her Profile%' ORDER BY `date` DESC")->result_array();
        return $query;
    }

    public function get_workprovider()
    {
        return $this->db->query('select * from tbl_contractprovider')->result_array();
    }

    public function add_workprovider($data)
    {
        $this->db->insert(db_prefix() . '_contractprovider', $data);
        $insert_id = $this->db->insert_id();
        return $insert_id;
    }
    public function update_work_provider($data, $id)
    {
        $this->db->where('id', $id);
        $this->db->update(db_prefix() . '_contractprovider', $data);
        if ($this->db->affected_rows() > 0) {
            return true;
        }
        return false;
    }
    public function delete_work_provider($id)
    {
        $this->db->where('id', $id);
        $this->db->delete(db_prefix() . '_contractprovider');
        if ($this->db->affected_rows() > 0) {
            return true;
        }

        return false;
    }

    public function get_employementcontract()
    {
        return $this->db->query('select * from tbl_employmentcontract')->result_array();
    }

    public function add_employement_contract($data)
    {
        $this->db->insert(db_prefix() . '_employmentcontract', $data);
        $insert_id = $this->db->insert_id();
        return $insert_id;
    }
    public function update_employement_contract($data, $id)
    {
        $this->db->where('id', $id);
        $this->db->update(db_prefix() . '_employmentcontract', $data);
        if ($this->db->affected_rows() > 0) {
            return true;
        }
        return false;
    }
    public function delete_employement_contract($id)
    {
        $this->db->where('id', $id);
        $this->db->delete(db_prefix() . '_employmentcontract');
        if ($this->db->affected_rows() > 0) {
            return true;
        }

        return false;
    }

    public function add_type_of_worker($data){
        $this->db->insert(db_prefix() . '_typeofworker', $data);
        $insert_id = $this->db->insert_id();
        return $insert_id;
    }
    public function update_type_of_worker($data, $id)
    {   
        $this->db->where('id', $id);
        $this->db->update(db_prefix() . '_typeofworker', $data);
        if ($this->db->affected_rows() > 0) {
            return true;
        }
        return false;
    }
    public function delete_type_of_worker($id){
        $this->db->where('id', $id);
        $this->db->delete(db_prefix() . '_typeofworker');
        if ($this->db->affected_rows() > 0) {
            return true;
        }

        return false;
    }

    public function get_staff_id_from_firstname($firstname = '')
    {
        if (empty($firstname)) {
            return null;
        }

        $this->db->select('staffid');
        $this->db->from(db_prefix() . 'staff');
        $this->db->where('firstname', $firstname);
        $staff = $this->db->get()->row_array();

        return $staff ? $staff['staffid'] : null;
    }

    public function get_contracttype_id_by_name($name)
    {
        if (empty($name)) {
            return null;
        }

        $this->db->select('id_contracttype');
        $this->db->from(db_prefix() . 'staff_contracttype');
        $this->db->where('name_contracttype', $name);
        
        $result = $this->db->get()->row_array();

        return $result ? $result['id_contracttype'] : null; 
    }

    public function get_employmentcontract_id_by_name($name)
    {
        if (empty($name)) {
            return null;
        }

        $this->db->select('id');
        $this->db->from(db_prefix() . '_employmentcontract');
        $this->db->where('nameofcontract', $name);
        
        $result = $this->db->get()->row_array();

        return $result ? $result['id'] : null;
    }

    public function get_typeofworker_id_by_name($name)
    {
        if (empty($name)) {
            return null;
        }

        $this->db->select('id');
        $this->db->from(db_prefix() . '_typeofworker');
        $this->db->where('tipe_pekerja', $name);
        
        $result = $this->db->get()->row_array();

        return $result ? $result['id'] : null;
    }

    public function get_contractprovider_id_by_name($name)
    {
        if (empty($name)) {
            return null;
        }

        $this->db->select('id');
        $this->db->from(db_prefix() . '_contractprovider');
        $this->db->where('workprovidername', $name);
        
        $result = $this->db->get()->row_array();

        return $result ? $result['id'] : null;
    }

    public function import_xlsx_contract($data){
        $data['staff'] = $this->staff_model->get();

        $data['sign_day'] = str_replace('/', '-', $data['sign_day']);
        $data['sign_day'] = date("Y-m-d", strtotime($data['sign_day']));

        $data['start_valid'] = str_replace('/', '-', $data['start_valid']);
        $data['start_valid'] = date("Y-m-d", strtotime($data['start_valid']));

        $data['end_valid'] = str_replace('/', '-', $data['end_valid']);
        $data['end_valid'] = date("Y-m-d", strtotime($data['end_valid']));

        $this->db->insert(db_prefix() . 'staff_contract', $data);

        $insert_id = $this->db->insert_id();

        if ($insert_id) {
            return $insert_id;
        }

        return false;
    }

    public function insert_batch_contracts($data_insert) {
        $batch_contracts = [];
        $batch_contract_dates = [];
        $batch_staff_updates = [];

        foreach ($data_insert as $contract) {

            $contract['sign_day'] = date("Y-m-d", strtotime(str_replace('/', '-', $contract['sign_day'])));
            $contract['start_valid'] = date("Y-m-d", strtotime(str_replace('/', '-', $contract['start_valid'])));
            $contract['end_valid'] = date("Y-m-d", strtotime(str_replace('/', '-', $contract['end_valid'])));

            $batch_contracts[] = [
                'staff_delegate'       => $contract['staff_delegate'],
                'sign_day'             => $contract['sign_day'],
                'staff'                => $contract['staff'],
                'name_contract'        => $contract['contract_id'],
                'start_valid'          => $contract['start_valid'],
                'end_valid'            => $contract['end_valid'],
                'employment_status_id' => $contract['employment_status_id'],
                'contract_status'      => $contract['contract_status'],
                'type_worker_id'       => $contract['type_worker_id'],
                'provider_id'          => $contract['provider_id'],
            ];
        }

        $this->db->insert_batch(db_prefix().'staff_contract', $batch_contracts);

        $start_id = $this->db->insert_id(); // Get the first inserted id
        $num_rows = count($batch_contracts);

        // prepare contract dates with newly inserted contract ids
        $contract_ids = range($start_id, $start_id + $num_rows - 1);

        foreach ($data_insert as $index => $contract) {

            $contract['start_valid'] = date("Y-m-d", strtotime(str_replace('/', '-', $contract['start_valid'])));
            $contract['end_valid'] = date("Y-m-d", strtotime(str_replace('/', '-', $contract['end_valid'])));

            $selected_staff_id = $contract['staff'];
            $employment_contract = $contract['employment_status_id'];
            $current_type_worker = $contract['type_worker_id'];
            $current_provider = $contract['provider_id'];

            // Generate staff_identifi
            $padded_staff_id = str_pad($selected_staff_id, 5, '0', STR_PAD_LEFT);
            $staff_identifi = $employment_contract . $current_type_worker . $current_provider . $padded_staff_id;

            $batch_contract_dates[] = [
                'id_contract'         => $contract_ids[$index], // Use auto-incremented id
                'start_valid'         => $contract['start_valid'],
                'end_valid'           => $contract['end_valid'],
                'employment_status_id'=> $employment_contract,
                'contract_status'     => $contract['contract_status'],
                'type_worker_id'      => $current_type_worker,
                'provider_id'         => $current_provider,
                'staff_identifi'      => $staff_identifi,
            ];

            $batch_staff_updates[] = [
                'staffid'        => $selected_staff_id,
                'staff_identifi' => $staff_identifi,
            ];
        }

        $this->db->insert_batch(db_prefix().'contract_dates', $batch_contract_dates);

        $this->db->update_batch(db_prefix().'staff', $batch_staff_updates, 'staffid');

        return true;
    }




}
