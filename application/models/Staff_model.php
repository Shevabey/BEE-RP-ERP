<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Staff_model extends App_Model
{
    public function delete($id, $transfer_data_to)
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

        $this->db->where('staff_id', $id);
        $this->db->update('filters', [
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

        $this->db->where('addedfrom', $id);
        $this->db->update(db_prefix() . 'templates', [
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

        $this->db->where('assigned', $id);
        $this->db->update(db_prefix() . 'task_checklist_items', [
            'assigned' => $transfer_data_to,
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

        $this->db->where('responsible', $id);
        $this->db->update(db_prefix() . 'estimate_request_forms', [
            'responsible' => $transfer_data_to,
        ]);

        $this->db->where('assigned', $id);
        $this->db->update(db_prefix() . 'estimate_requests', [
            'assigned' => $transfer_data_to,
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
                if (is_array($staff) && in_array($id, $staff) && ($key = array_search($id, $staff)) !== false) {
                    unset($staff[$key]);
                    $staff = serialize(array_values($staff));
                    $this->db->where('id', $form['id']);
                    $this->db->update(db_prefix() . 'web_to_lead', [
                        'notify_ids' => $staff,
                    ]);
                }
            }
        }

        $this->db->where('notify_type', 'specific_staff');
        $estimate_requests = $this->db->get(db_prefix() . 'estimate_request_forms')->result_array();

        foreach ($estimate_requests as $form) {
            if (!empty($form['notify_ids'])) {
                $staff = unserialize($form['notify_ids']);
                if (is_array($staff) && in_array($id, $staff) && ($key = array_search($id, $staff)) !== false) {
                    unset($staff[$key]);
                    $staff = serialize(array_values($staff));
                    $this->db->where('id', $form['id']);
                    $this->db->update(db_prefix() . 'estimate_request_forms', [
                        'notify_ids' => $staff,
                    ]);
                }
            }
        }


        $this->db->where('id', 1);
        $leads_email_integration = $this->db->get(db_prefix() . 'leads_email_integration')->row();

        if ($leads_email_integration->notify_type == 'specific_staff') {
            if (!empty($leads_email_integration->notify_ids)) {
                $staff = unserialize($leads_email_integration->notify_ids);
                if (is_array($staff) && in_array($id, $staff) && ($key = array_search($id, $staff)) !== false) {
                    unset($staff[$key]);
                    $staff = serialize(array_values($staff));
                    $this->db->where('id', 1);
                    $this->db->update(db_prefix() . 'leads_email_integration', [
                        'notify_ids' => $staff,
                    ]);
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

    /**
     * Get staff member/s
     * @param  mixed $id Optional - staff id
     * @param  mixed $where where in query
     * @return mixed if id is passed return object else array
     */
    public function get($id = '', $where = [])
    {
        $select_str = '*,CONCAT(firstname,\' \',lastname) as full_name';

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
                $staff->ktp_attachment =  $this->get_staff_attachment('', $id,'staff_ktp');
                $staff->domicile_attachment =  $this->get_staff_attachment('', $id,'staff_domicile');
            }

            return $staff;
        }
        $this->db->order_by('firstname', 'asc');
        return $this->db->get(db_prefix() . 'staff')->result_array();
    }

    /**
     * Get staff permissions
     * @param  mixed $id staff id
     * @return array
     */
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

    /**
     * Add new staff member
     * @param array $data staff $_POST data
     */
    public function add($data)
    {
        if (isset($data['fakeusernameremembered'])) {
            unset($data['fakeusernameremembered']);
        }
        if (isset($data['fakepasswordremembered'])) {
            unset($data['fakepasswordremembered']);
        }

        // First check for all cases if the email exists.
        $data = hooks()->apply_filters('before_create_staff_member', $data);

        $this->db->where('email', $data['email']);
        $email = $this->db->get(db_prefix() . 'staff')->row();

        if ($email) {
            die('Email already exists');
        }

        $data['admin'] = 0;

        if (is_admin()) {
            if (isset($data['administrator'])) {
                $data['admin'] = 1;
                unset($data['administrator']);
            }
        }

        $send_welcome_email = true;
        $original_password  = $data['password'];
        if (!isset($data['send_welcome_email'])) {
            $send_welcome_email = false;
        } else {
            unset($data['send_welcome_email']);
        }

        $data['password']    = app_hash_password($data['password']);
        $data['datecreated'] = date('Y-m-d H:i:s');
        if (isset($data['departments'])) {
            $departments = $data['departments'];
            unset($data['departments']);
        }

        $permissions = [];
        if (isset($data['permissions'])) {
            $permissions = $data['permissions'];
            unset($data['permissions']);
        }

        if (isset($data['custom_fields'])) {
            $custom_fields = $data['custom_fields'];
            unset($data['custom_fields']);
        }

        if ($data['admin'] == 1) {
            $data['is_not_staff'] = 0;
        }

        $this->db->insert(db_prefix() . 'staff', $data);
        $staffid = $this->db->insert_id();
        if ($staffid) {
            $slug = $data['firstname'] . ' ' . $data['lastname'];

            if ($slug == ' ') {
                $slug = 'unknown-' . $staffid;
            }

            if ($send_welcome_email == true) {
                send_mail_template('staff_created', $data['email'], $staffid, $original_password);
            }

            $this->db->where('staffid', $staffid);
            $this->db->update(db_prefix() . 'staff', [
                'media_path_slug' => slug_it($slug),
            ]);

            if (isset($custom_fields)) {
                handle_custom_fields_post($staffid, $custom_fields);
            }
            if (isset($departments)) {
                foreach ($departments as $department) {
                    $this->db->insert(db_prefix() . 'staff_departments', [
                        'staffid'      => $staffid,
                        'departmentid' => $department,
                    ]);
                }
            }

            // Delete all staff permission if is admin we dont need permissions stored in database (in case admin check some permissions)
            $this->update_permissions($data['admin'] == 1 ? [] : $permissions, $staffid);

            log_activity('New Staff Member Added [ID: ' . $staffid . ', ' . $data['firstname'] . ' ' . $data['lastname'] . ']');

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
            hooks()->do_action('staff_member_created', $staffid);

            return $staffid;
        }

        return false;
    }

    /**
     * Update staff member info
     * @param  array $data staff data
     * @param  mixed $id   staff id
     * @return boolean
     */
    public function update($data, $id)
    {
        if (isset($data['fakeusernameremembered'])) {
            unset($data['fakeusernameremembered']);
        }
        if (isset($data['fakepasswordremembered'])) {
            unset($data['fakepasswordremembered']);
        }

        $data = hooks()->apply_filters('before_update_staff_member', $data, $id);

        if (is_admin()) {
            if (isset($data['administrator'])) {
                $data['admin'] = 1;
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
                $data['admin'] = 0;
            }
        }

        $affectedRows = 0;
        if (isset($data['departments'])) {
            $departments = $data['departments'];
            unset($data['departments']);
        }

        $permissions = [];
        if (isset($data['permissions'])) {
            $permissions = $data['permissions'];
            unset($data['permissions']);
        }

        if (isset($data['custom_fields'])) {
            $custom_fields = $data['custom_fields'];
            if (handle_custom_fields_post($id, $custom_fields)) {
                $affectedRows++;
            }
            unset($data['custom_fields']);
        }
        if (empty($data['password'])) {
            unset($data['password']);
        } else {
            $data['password']             = app_hash_password($data['password']);
            $data['last_password_change'] = date('Y-m-d H:i:s');
        }


        // if (isset($data['two_factor_auth_enabled'])) {
        //     $data['two_factor_auth_enabled'] = 1;
        // } else {
        //     $data['two_factor_auth_enabled'] = 0;
        // }

        if (isset($data['is_not_staff'])) {
            $data['is_not_staff'] = 1;
        } else {
            $data['is_not_staff'] = 0;
        }

        if (isset($data['admin']) && $data['admin'] == 1) {
            $data['is_not_staff'] = 0;
        }

        $this->load->model('departments_model');
        $staff_departments = $this->departments_model->get_staff_departments($id);
        if (sizeof($staff_departments) > 0) {
            if (!isset($data['departments'])) {
                $this->db->where('staffid', $id);
                $this->db->delete(db_prefix() . 'staff_departments');
            } else {
                foreach ($staff_departments as $staff_department) {
                    if (isset($departments)) {
                        if (!in_array($staff_department['departmentid'], $departments)) {
                            $this->db->where('staffid', $id);
                            $this->db->where('departmentid', $staff_department['departmentid']);
                            $this->db->delete(db_prefix() . 'staff_departments');
                            if ($this->db->affected_rows() > 0) {
                                $affectedRows++;
                            }
                        }
                    }
                }
            }
            if (isset($departments)) {
                foreach ($departments as $department) {
                    $this->db->where('staffid', $id);
                    $this->db->where('departmentid', $department);
                    $_exists = $this->db->get(db_prefix() . 'staff_departments')->row();
                    if (!$_exists) {
                        $this->db->insert(db_prefix() . 'staff_departments', [
                            'staffid'      => $id,
                            'departmentid' => $department,
                        ]);
                        if ($this->db->affected_rows() > 0) {
                            $affectedRows++;
                        }
                    }
                }
            }
        } else {
            if (isset($departments)) {
                foreach ($departments as $department) {
                    $this->db->insert(db_prefix() . 'staff_departments', [
                        'staffid'      => $id,
                        'departmentid' => $department,
                    ]);
                    if ($this->db->affected_rows() > 0) {
                        $affectedRows++;
                    }
                }
            }
        }


        $this->db->where('staffid', $id);
        $this->db->update(db_prefix() . 'staff', $data);

        if ($this->db->affected_rows() > 0) {
            $affectedRows++;
        }

        if ($this->update_permissions((isset($data['admin']) && $data['admin'] == 1 ? [] : $permissions), $id)) {
            $affectedRows++;
        }

        if ($affectedRows > 0) {
            hooks()->do_action('staff_member_updated', $id);
            log_activity('Staff Member Updated [ID: ' . $id . ', ' . $data['firstname'] . ' ' . $data['lastname'] . ']');

            return true;
        }

        return false;
    }

    public function update_permissions($permissions, $id)
    {
        $this->db->where('staff_id', $id);
        $this->db->delete('staff_permissions');

        $is_staff_member = is_staff_member($id);

        foreach ($permissions as $feature => $capabilities) {
            foreach ($capabilities as $capability) {

                // Maybe do this via hook.
                if ($feature == 'leads' && !$is_staff_member) {
                    continue;
                }

                $this->db->insert('staff_permissions', ['staff_id' => $id, 'feature' => $feature, 'capability' => $capability]);
            }
        }

        return true;
    }

    public function update_profile($data, $id)
    {
        $this->db->trans_start();
        $data = hooks()->apply_filters('before_staff_update_profile', $data, $id);

        if (empty($data['password'])) {
            unset($data['password']);
        } else {
            $data['password']             = app_hash_password($data['password']);
            $data['last_password_change'] = date('Y-m-d H:i:s');
        }

        unset($data['two_factor_auth_enabled']);
        unset($data['google_auth_secret']);

        // Fetch current record to avoid overwriting hidden attributes with defaults
        $current_data = $this->db->get_where(db_prefix() . 'staff', ['staffid' => $id])->row_array();
        $staff_data = [
            'firstname' => $data['firstname'] ?? $current_data['firstname'],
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

        if(isset($data['family_relation']) && is_array($data['family_relation'])) { 
            $existing_family_relations_data  = $this->staff_model->get_staff_families($id);
            $existing_family_relations_data_ids = array_column($existing_family_relations_data, 'family_relation_id');
            
            $family_count = count($data['family_relation']);
            for ($i = 0; $i < $family_count; $i++){
                $data_id = $data['family_relation_id'][$i] ?? null;

                if (empty($data['family_relation'][$i]) || empty($data['family_name'][$i])){
                    continue;
                }

                if ($data_id && in_array($data_id, $existing_family_relations_data_ids)){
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
            foreach($existing_family_relations_data_ids as $delete_id){
                $this->staff_model->delete_staff_families($delete_id, $id);
            }
        };

        if(isset($data['education_level']) && is_array($data['education_level'])) {
            $existing_formal_educations_data = $this->staff_model->get_staff_formal_educations($id);
            $existing_ids = array_column($existing_formal_educations_data, 'fe_id');

            $count = count($data['education_level']);
            for ($i = 0; $i < $count; $i++) {
                $data_id = $data['fe_id'][$i] ?? null;

                if (empty($data['education_level'][$i]) || empty($data['instance'][$i])) {
                    continue;
                }
                
                if($data_id && in_array($data_id, $existing_ids)){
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
            foreach($existing_ids as $delete_id){
                $this->staff_model->delete_staff_formal_education($delete_id, $id);
            }
        };

        if(isset($data['nfe_name']) && is_array($data['nfe_name'])) {
            $existing_data = $this->staff_model->get_staff_non_formal_educations($id);
            $existing_data_ids = array_column($existing_data, 'nfe_id');
           
            $count = count($data['nfe_name']);
            for ($i = 0; $i < $count; $i++) {
                $data_id = $data['nfe_id'][$i] ?? null;

                if (empty($data['nfe_name'][$i]) || empty($data['nfe_instance'][$i])) {
                    continue;
                }
                
                if($data_id && in_array($data_id, $existing_data_ids)){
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
            foreach($existing_data_ids as $delete_id){
                $this->staff_model->delete_staff_non_formal_education($delete_id, $id);
            }
        };

        if(isset($data['language_type']) && is_array($data['language_type'])) {
            $existing_data = $this->staff_model->get_staff_language_capacity($id);
            $existing_data_ids = array_column($existing_data, 'lc_id');
           
            $count = count($data['language_type']);
            for ($i = 0; $i < $count; $i++) {
                $data_id = $data['lc_id'][$i] ?? null;

                if (empty($data['language_type'][$i])) {
                    continue;
                }
                
                if($data_id && in_array($data_id, $existing_data_ids)){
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
            foreach($existing_data_ids as $delete_id){
                $this->staff_model->delete_staff_language_capacity($delete_id, $id);
            }
        };

        if(isset($data['skill_type']) && is_array($data['skill_type'])) {
            $existing_data = $this->staff_model->get_staff_skills($id);
            $existing_data_ids = array_column($existing_data, 'skill_id');
           
            $count = count($data['skill_type']);
            for ($i = 0; $i < $count; $i++) {
                $data_id = $data['skill_id'][$i] ?? null;

                if (empty($data['skill_type'][$i]) || empty($data['skill_name'][$i])) {
                    continue;
                }
                
                if($data_id && in_array($data_id, $existing_data_ids)){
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
            foreach($existing_data_ids as $delete_id){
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
        
        $this->db->where('staffid', $id);
        $this->db->update(db_prefix() . 'staff', $staff_data);
        $this->db->trans_complete();

        if ($this->db->trans_status() !== FALSE) {
            hooks()->do_action('staff_member_profile_updated', $id);
            log_activity(get_staff_full_name($id) . ' | Updated His/Her Profile');

            add_notification([
                'description' => 'staff_member_profile_updated',
                'touserid' => 1, 
                'additional_data' => serialize([$id]),
                'link' => 'hrm/member/' . $id, 
            ]);

            return true;
        }
        return false;
    }

    /**
     * Change staff passwordn
     * @param  mixed $data   password data
     * @param  mixed $userid staff id
     * @return mixed
     */
    public function change_password($data, $userid)
    {
        $data = hooks()->apply_filters('before_staff_change_password', $data, $userid);

        $member = $this->get($userid);
        // CHeck if member is active
        if ($member->active == 0) {
            return [
                [
                    'memberinactive' => true,
                ],
            ];
        }

        // Check new old password
        if (!app_hasher()->CheckPassword($data['oldpassword'], $member->password)) {
            return [
                [
                    'passwordnotmatch' => true,
                ],
            ];
        }

        $data['newpasswordr'] = app_hash_password($data['newpasswordr']);

        $this->db->where('staffid', $userid);
        $this->db->update(db_prefix() . 'staff', [
            'password'             => $data['newpasswordr'],
            'last_password_change' => date('Y-m-d H:i:s'),
        ]);
        if ($this->db->affected_rows() > 0) {
            log_activity('Staff Password Changed [' . $userid . ']');

            return true;
        }

        return false;
    }

    /**
     * Change staff status / active / inactive
     * @param  mixed $id     staff id
     * @param  mixed $status status(0/1)
     */
    public function change_staff_status($id, $status)
    {
        $status = hooks()->apply_filters('before_staff_status_change', $status, $id);

        $this->db->where('staffid', $id);
        $this->db->update(db_prefix() . 'staff', [
            'active' => $status,
        ]);

        log_activity('Staff Status Changed [StaffID: ' . $id . ' - Status(Active/Inactive): ' . $status . ']');
        hooks()->do_action('after_staff_status_change', $id);
    }

    public function get_logged_time_data($id = '', $filter_data = [])
    {
        if ($id == '') {
            $id = get_staff_user_id();
        }
        $result['timesheets'] = [];
        $result['total']      = [];
        $result['this_month'] = [];

        $first_day_this_month = date('Y-m-01'); // hard-coded '01' for first day
        $last_day_this_month  = date('Y-m-t 23:59:59');

        $result['last_month'] = [];
        $first_day_last_month = date('Y-m-01', strtotime('-1 MONTH')); // hard-coded '01' for first day
        $last_day_last_month  = date('Y-m-t 23:59:59', strtotime('-1 MONTH'));

        $result['this_week'] = [];
        $first_day_this_week = date('Y-m-d', strtotime('monday this week'));
        $last_day_this_week  = date('Y-m-d 23:59:59', strtotime('sunday this week'));

        $result['last_week'] = [];

        $first_day_last_week = date('Y-m-d', strtotime('monday last week'));
        $last_day_last_week  = date('Y-m-d 23:59:59', strtotime('sunday last week'));

        $this->db->select('task_id,start_time,end_time,staff_id,' . db_prefix() . 'taskstimers.hourly_rate,name,' . db_prefix() . 'taskstimers.id,rel_id,rel_type, billed');
        $this->db->where('staff_id', $id);
        $this->db->join(db_prefix() . 'tasks', db_prefix() . 'tasks.id = ' . db_prefix() . 'taskstimers.task_id', 'left');
        $timers           = $this->db->get(db_prefix() . 'taskstimers')->result_array();
        $_end_time_static = time();

        $filter_period = false;
        if (isset($filter_data['period-from']) && $filter_data['period-from'] != '' && isset($filter_data['period-to']) && $filter_data['period-to'] != '') {
            $filter_period = true;
            $from          = to_sql_date($filter_data['period-from']);
            $from          = date('Y-m-d', strtotime($from));
            $to            = to_sql_date($filter_data['period-to']);
            $to            = date('Y-m-d', strtotime($to));
        }

        foreach ($timers as $timer) {
            $start_date = date('Y-m-d', $timer['start_time']);

            $end_time    = $timer['end_time'];
            $notFinished = false;
            if ($timer['end_time'] == null) {
                $end_time    = $_end_time_static;
                $notFinished = true;
            }

            $total = $end_time - $timer['start_time'];

            $result['total'][]     = $total;
            $timer['total']        = $total;
            $timer['end_time']     = $end_time;
            $timer['not_finished'] = $notFinished;

            if ($start_date >= $first_day_this_month && $start_date <= $last_day_this_month) {
                $result['this_month'][] = $total;
                if (isset($filter_data['this_month']) && $filter_data['this_month'] != '') {
                    $result['timesheets'][$timer['id']] = $timer;
                }
            }
            if ($start_date >= $first_day_last_month && $start_date <= $last_day_last_month) {
                $result['last_month'][] = $total;
                if (isset($filter_data['last_month']) && $filter_data['last_month'] != '') {
                    $result['timesheets'][$timer['id']] = $timer;
                }
            }
            if ($start_date >= $first_day_this_week && $start_date <= $last_day_this_week) {
                $result['this_week'][] = $total;
                if (isset($filter_data['this_week']) && $filter_data['this_week'] != '') {
                    $result['timesheets'][$timer['id']] = $timer;
                }
            }
            if ($start_date >= $first_day_last_week && $start_date <= $last_day_last_week) {
                $result['last_week'][] = $total;
                if (isset($filter_data['last_week']) && $filter_data['last_week'] != '') {
                    $result['timesheets'][$timer['id']] = $timer;
                }
            }

            if ($filter_period == true) {
                if ($start_date >= $from && $start_date <= $to) {
                    $result['timesheets'][$timer['id']] = $timer;
                }
            }
        }
        $result['total']      = array_sum($result['total']);
        $result['this_month'] = array_sum($result['this_month']);
        $result['last_month'] = array_sum($result['last_month']);
        $result['this_week']  = array_sum($result['this_week']);
        $result['last_week']  = array_sum($result['last_week']);

        return $result;
    }
    // METHOD FOR MANAGING STAFF FAMILIES DATA
    public function get_staff_families($staffid){
        $this->db->where('staff_number', $staffid);
        return $this->db->get(db_prefix().'staff_families')->result_array();
    }
    public function add_staff_families($staffid, $relation, $name, $birthday = null, $education = null, $job = null)
    {
        $this->db->insert(db_prefix() . 'staff_families', [
            'staff_number' => $staffid,
            'family_relation'     => $relation,
            'family_name'         => $name,
            'family_birthday'     => $birthday,
            'family_education'    => $education,
            'family_job'          => $job,
        ]);
        
        return $this->db->insert_id();
    }
    public function update_staff_families($id, $staffid, $relation, $name, $birthday = null, $education = null, $job = null)
    {
        $this->db->where('staff_number', $staffid);
        $this->db->where('family_relation_id', $id);
        $this->db->update(db_prefix() . 'staff_families', [
            'family_relation'  => $relation,
            'family_name'      => $name,
            'family_birthday'  => $birthday,
            'family_education' => $education,
            'family_job'       => $job,
        ]);
    
        return $this->db->affected_rows() > 0;
    }
    public function delete_staff_families($id, $staffid)
    {
        $this->db->where('family_relation_id', $id);
        $this->db->where('staff_number', $staffid);
        $this->db->delete(db_prefix() . 'staff_families');
    
        return $this->db->affected_rows() > 0;
    }

    // METHOD FOR MANAGING STAF FORMAL EDUCATIONS DATA
    public function get_staff_formal_educations($staffid){
        $this->db->where('staff_number', $staffid);
        return $this->db->get(db_prefix().'staff_formal_educations')->result_array();
    }
    public function add_staff_formal_education($staffid, $education_level, $instance, $major = null, $start_date = null, $graduate = null, $gpa = null)
    {
        $this->db->insert(db_prefix() . 'staff_formal_educations', [
            'staff_number'     => $staffid,
            'education_level'  => $education_level,
            'instance'         => $instance,
            'major'            => $major,
            'start_date'       => $start_date,
            'graduate'         => $graduate,
            'gpa'              => $gpa,
        ]);

        return $this->db->insert_id();
    }
    public function update_staff_formal_education($id, $staffid, $education_level, $instance, $major = null, $start_date = null, $graduate = null, $gpa = null)
    {
        $this->db->where('staff_number', $staffid);
        $this->db->where('fe_id', $id);
        $this->db->update(db_prefix() . 'staff_formal_educations', [
            'education_level' => $education_level,
            'instance'        => $instance,
            'major'           => $major,
            'start_date'      => $start_date,
            'graduate'        => $graduate,
            'gpa'             => $gpa,
        ]);

        return $this->db->affected_rows() > 0;
    }
    public function delete_staff_formal_education($id, $staffid)
    {
        $this->db->where('fe_id', $id);
        $this->db->where('staff_number', $staffid);
        $this->db->delete(db_prefix() . 'staff_formal_educations');

        return $this->db->affected_rows() > 0;
    }

    // METHOD FOR MANAGING STAFF NON FORMAL EDUCATIONS DATA
    public function get_staff_non_formal_educations($staffid){
        $this->db->where('staff_number', $staffid);
        return $this->db->get(db_prefix().'staff_non_formal_educations')->result_array();
    }
    public function add_staff_non_formal_education($staffid, $name, $instance = null, $major=null, $event_date = null, $note = null)
    {
        $this->db->insert(db_prefix() . 'staff_non_formal_educations', [
            'staff_number' => $staffid,
            'nfe_name'         => $name,
            'nfe_instance'     => $instance,
            'nfe_major'        => $major,
            'nfe_event_date'   => $event_date,
            'nfe_note'         => $note,
        ]);

        return $this->db->insert_id();
    }
    public function update_staff_non_formal_education($id, $staffid, $name, $instance = null, $major = null, $event_date = null, $note = null)
    {
        $this->db->where('nfe_id', $id);
        $this->db->where('staff_number', $staffid);
        $this->db->update(db_prefix() . 'staff_non_formal_educations', [
            'nfe_name'       => $name,
            'nfe_instance'   => $instance,
            'nfe_major'      => $major,
            'nfe_event_date' => $event_date,
            'nfe_note'       => $note,
        ]);

        return $this->db->affected_rows() > 0;
    }
    public function delete_staff_non_formal_education($id, $staffid)
    {
        $this->db->where('nfe_id', $id);
        $this->db->where('staff_number', $staffid);
        $this->db->delete(db_prefix() . 'staff_non_formal_educations');

        return $this->db->affected_rows() > 0;
    }

    // METHOD FOR MANAGING STAFF LANGUAGE CAPACITY DATA
    public function get_staff_language_capacity($staffid){
        $this->db->where('staff_number', $staffid);
        return $this->db->get(db_prefix().'staff_language_capacity')->result_array();
    }
    public function add_staff_language_capacity($staffid, $language_type, $spoken_capability, $written_capability)
    {
        $this->db->insert(db_prefix() . 'staff_language_capacity', [
            'staff_number'       => $staffid,
            'language_type'      => $language_type,
            'spoken_capability'  => $spoken_capability,
            'written_capability' => $written_capability,
        ]);

        return $this->db->insert_id();
    }
    public function update_staff_language_capacity($id, $staffid, $language_type, $spoken_capability, $written_capability)
    {
        $this->db->where('lc_id', $id);
        $this->db->where('staff_number', $staffid);
        $this->db->update(db_prefix() . 'staff_language_capacity', [
            'language_type'      => $language_type,
            'spoken_capability'  => $spoken_capability,
            'written_capability' => $written_capability,
        ]);

        return $this->db->affected_rows() > 0;
    }
    public function delete_staff_language_capacity($id, $staffid)
    {
        $this->db->where('lc_id', $id);
        $this->db->where('staff_number', $staffid);
        $this->db->delete(db_prefix() . 'staff_language_capacity');

        return $this->db->affected_rows() > 0;
    }

    // METHOD FOR MANAGING STAFF SKILLS DATA
    public function get_staff_skills($staffid){
        $this->db->where('staff_number', $staffid);
        return $this->db->get(db_prefix().'skill')->result_array();
    }
    public function add_staff_skill($id, $type, $name, $desc){
        $this->db->insert(db_prefix().'skill',[
            'staff_number'  => $id,
            'skill_type'    => $type,
            'skill_name'    => $name,
            'skill_description' => $desc,
        ]);
    }
    public function update_staff_skill($id, $staff, $type,$name, $desc){
        $this->db->where('skill_id', $id);
        $this->db->where('staff_number', $staff);
        $this->db->update(db_prefix().'skill',[
            'skill_type'    => $type,
            'skill_name'    => $name,
            'skill_description' => $desc,
        ]);
        return $this->db->affected_rows()>0;
    }
    public function delete_staff_skill($id, $staff){
        $this->db->where('skill_id', $id);
        $this->db->where('staff_number', $staff);
        $this->db->delete(db_prefix() . 'skill');

        return $this->db->affected_rows() > 0;
    }

    // REFERENCES
    public function get_staff_referencies($staffid){
        $this->db->where('staff_number', $staffid);
        return $this->db->get(db_prefix().'staff_referencies')->result_array();
    }
    public function add_staff_reference($staffid, $name, $relation, $phone_number, $company, $position)
    {
        $this->db->insert(db_prefix() . 'staff_referencies', [
            'staff_number' => $staffid,
            'ref_name'         => $name,
            'ref_relation'     => $relation,
            'ref_phone_number' => $phone_number,
            'ref_company'      => $company,
            'ref_position'     => $position,
        ]);

        return $this->db->insert_id();
    }
    public function update_staff_reference($id, $staffid, $name, $relation, $phone_number, $company, $position)
    {
        $this->db->where('ref_id', $id);
        $this->db->where('staff_number', $staffid);
        $this->db->update(db_prefix() . 'staff_referencies', [
            'ref_name'         => $name,
            'ref_relation'     => $relation,
            'ref_phone_number' => $phone_number,
            'ref_company'      => $company,
            'ref_position'     => $position,
        ]);

        return $this->db->affected_rows() > 0;
    }
    public function delete_staff_reference($id, $staffid)
    {
        $this->db->where('ref_id', $id);
        $this->db->where('staff_number', $staffid);
        $this->db->delete(db_prefix() . 'staff_referencies');

        return $this->db->affected_rows() > 0;
    }

    // EMERGENCY CONTACTS
    public function get_staff_emergency_contacts($staffid){
        $this->db->where('staff_number', $staffid);
        return $this->db->get(db_prefix().'staff_emergency_contacts')->result_array();
    }
    public function add_staff_emergency_contact($staff_number, $name, $relation, $phone_number)
    {
        $this->db->insert(db_prefix() . 'staff_emergency_contacts', [
            'staff_number' => $staff_number,
            'ec_name'         => $name,
            'ec_relation'     => $relation,
            'ec_phone_number' => $phone_number,
        ]);

        return $this->db->insert_id();
    }
    public function update_staff_emergency_contact($id, $staff_number, $name, $relation, $phone_number)
    {
        $this->db->where('ec_id', $id);
        $this->db->where('staff_number', $staff_number);
        $this->db->update(db_prefix() . 'staff_emergency_contacts', [
            'ec_name'         => $name,
            'ec_relation'     => $relation,
            'ec_phone_number' => $phone_number,
        ]);

        return $this->db->affected_rows() > 0;
    }
    public function delete_staff_emergency_contact($id, $staff_number)
    {
        $this->db->where('ec_id', $id);
        $this->db->where('staff_number', $staff_number);
        $this->db->delete(db_prefix() . 'staff_emergency_contacts');

        return $this->db->affected_rows() > 0;
    }

    
    // WORKING EXPERIENCES
    public function get_staff_working_experience($staffid){
        $this->db->where('staff_number', $staffid);
        return $this->db->get(db_prefix().'staff_working_experience')->result_array();
    }
    public function add_staff_working_experience($staffid, $company_name, $company_field, $position, $start_date, $end_date, $salary)
    {
        $this->db->insert(db_prefix() . 'staff_working_experience', [
            'staff_number'   => $staffid,
            'company_name'   => $company_name,
            'company_field'  => $company_field,
            'position'       => $position,
            'start_date'     => $start_date,
            'end_date'       => $end_date,
            'salary'         => $salary,
        ]);

        return $this->db->insert_id();
    }
    public function update_staff_working_experience($id, $staffid, $company_name, $company_field, $position, $start_date, $end_date, $salary=null)
    {
        $this->db->where('we_id', $id);
        $this->db->where('staff_number', $staffid);
        $this->db->update(db_prefix() . 'staff_working_experience', [
            'company_name'   => $company_name,
            'company_field'  => $company_field,
            'position'       => $position,
            'start_date'     => $start_date,
            'end_date'       => $end_date,
            'salary'         => $salary,
        ]);

        return $this->db->affected_rows() > 0;
    }
    public function delete_staff_working_experience($id, $staffid)
    {
        $this->db->where('we_id', $id);
        $this->db->where('staff_number', $staffid);
        $this->db->delete(db_prefix() . 'staff_working_experience');

        return $this->db->affected_rows() > 0;
    }

    // PROJECT
    public function get_staff_project_division($staffid){
        $this->db->where('staff_number', $staffid);
        return $this->db->get(db_prefix().'staff_project_division')->result_array();
    }
    public function add_staff_project_division($staff_number, $role_id, $position_id, $position_start_date, $position_end_date, $as_project)
    {
        $this->db->insert(db_prefix() . 'staff_project_division', [
            'staff_number' => $staff_number,
            'role_id'      => $role_id,
            'position_id'  => $position_id,
            'position_start_date'  => $position_start_date,
            'position_end_date'  => $position_end_date,
            'as_project'   => $as_project,
        ]);

        return $this->db->insert_id();
    }
    public function update_staff_project_division($id, $staff_number, $role_id, $position_id, $position_start_date, $position_end_date, $as_project)
    {
        $this->db->where('staff_number', $staff_number);
        $this->db->where('project_id', $id);
        $this->db->update(db_prefix() . 'staff_project_division', [
            'role_id'      => $role_id,
            'position_id'  => $position_id,
            'position_start_date'  => $position_start_date,
            'position_end_date'  => $position_end_date,
            'as_project'   => $as_project,
        ]);

        return $this->db->affected_rows() > 0;
    }
    public function delete_staff_project_division($id, $staff_number)
    {
        $this->db->where('project_id', $id);
        $this->db->where('staff_number', $staff_number);
        $this->db->delete(db_prefix() . 'staff_project_division');

        return $this->db->affected_rows() > 0;
    }
    public function get_staff_attachment($attachmentId ='', $rel_id = '', $rel_type ='' ){
        if (is_numeric($attachmentId)) {
            $this->db->where('id', $attachmentId);
            $file = $this->db->get(db_prefix().'files')->row();
            if ($file && $rel_id) {
                if ($file->rel_id != $rel_id) {
                    return false;
                }
            }
            return $file;
        }
        if ( $rel_type !== ''){
            $this->db->where('rel_type', $rel_type);
        }
        $this->db->order_by('dateadded','desc');
        $this->db->where('rel_id', $rel_id);
        return $this->db->get(db_prefix().'files')->result_array();
    }

    // Delete Attachment Form Dir
    private function delete_file_and_directory($fileInputName, $rel_id) {
        $filePath = get_upload_path_by_type($fileInputName) . $rel_id;
        
        if (is_dir($filePath)) {
            return delete_dir($filePath);
        }

        return false;
    }

    // Delete Attachment From Dd\b
    private function delete_file_record_from_db($id) {
        $this->db->where('id', $id);
        $this->db->delete(db_prefix() . 'files');
        return $this->db->affected_rows() > 0;
    }

    // Main Method for deleting staff attachment
    public function delete_staff_attachment($fileInputName, $id, $rel_id) {
        if (!$this->delete_file_and_directory($fileInputName, $rel_id)) {
            return false;
        }
        if (!$this->delete_file_record_from_db($id)) {
            return false;
        }
        log_activity(get_staff_full_name(get_staff_user_id()) . ' deleted his/her ' . $fileInputName . ' attachment');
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
    public function get_staff_job_position($id)
    {
        $this->db->where('job_position', $id);

        return $this->db->get(db_prefix() . 'staff')->result_array();
    }    
    public function get_staff_projects($staffid)
    {
        $this->db->select('p.id, p.name');
        $this->db->from(db_prefix() . 'projects p');
        $this->db->join(db_prefix() . 'tasks t', 't.rel_id = p.id AND t.rel_type = "project"', 'inner');
        $this->db->join(db_prefix() . 'task_assigned ta', 'ta.taskid = t.id', 'inner');
        $this->db->where('ta.staffid', $staffid);
        $this->db->distinct();

        return $this->db->get()->result_array();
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

}
