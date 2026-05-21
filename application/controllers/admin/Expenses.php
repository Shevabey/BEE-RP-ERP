<?php

use app\services\utilities\Arr;

defined('BASEPATH') or exit('No direct script access allowed');

class Expenses extends AdminController
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('expenses_model');
    }

    public function index()
    {
        $this->list_expenses();
        redirect(admin_url('expenses'));
    }

    private function list_expenses($id = '')
    {
        close_setup_menu();

        $this->tes = current_url();

        if (staff_cant('view', 'expenses') && staff_cant('view_own', 'expenses')) {
            access_denied('expenses');
        }

        $this->load->model('payment_modes_model');
        $data['payment_modes'] = $this->payment_modes_model->get('', [], true);
        $data['expenseid'] = $id;
        $data['categories'] = $this->expenses_model->get_category();
        $data['years'] = $this->expenses_model->get_expenses_years();
        $data['table'] = App_table::find('expenses');
        $data['title'] = _l('expenses');
        $data['table_url'] = admin_url('expenses/requested_expense_table');

        $current_segment = $this->uri->segment(3); // Get the third segment of the URL (after admin/expenses/)
        $data['current_segment'] = $current_segment;

        if ($current_segment == 'approved') {
            $data['table_url'] = admin_url('expenses/approved_expense_table');
        } else if ($current_segment == 'rejected') {
            $data['table_url'] = admin_url('expenses/rejected_expense_table');
        }

        $this->load->view('admin/expenses/manage', $data);
    }

    public function requested_expense_table($clientid = '')
    {
        if (staff_cant('view', 'expenses') && staff_cant('view_own', 'expenses')) {
            ajax_access_denied();
        }

        log_message('error', 'tes');

        $this->load->model('payment_modes_model');
        $data['payment_modes'] = $this->payment_modes_model->get('', [], true);

        App_table::find('expenses')->output([
            'approve_status' => 0,
            'clientid' => $clientid,
            'data' => $data,
        ]);
    }

    public function approved_expense_table($clientid = '')
    {
        if (staff_cant('view', 'expenses') && staff_cant('view_own', 'expenses')) {
            ajax_access_denied();
        }

        log_message('error', 'tes2');
        $this->load->model('payment_modes_model');
        $data['payment_modes'] = $this->payment_modes_model->get('', [], true);

        App_table::find('expenses')->output([
            'approve_status' => 1,
            'clientid' => $clientid,
            'data' => $data,
        ]);
    }

    public function rejected_expense_table($clientid = '')
    {
        if (staff_cant('view', 'expenses') && staff_cant('view_own', 'expenses')) {
            ajax_access_denied();
        }

        $this->load->model('payment_modes_model');
        $data['payment_modes'] = $this->payment_modes_model->get('', [], true);

        App_table::find('expenses')->output([
            'approve_status' => 2,
            'clientid' => $clientid,
            'data' => $data,
        ]);
    }

    public function table($clientid = '')
    {
        if (staff_cant('view', 'expenses') && staff_cant('view_own', 'expenses')) {
            ajax_access_denied();
        }

        $this->load->model('payment_modes_model');
        $data['payment_modes'] = $this->payment_modes_model->get('', [], true);

        $approve_status = 0;
        $current_segment = $this->uri->segment(3); // Get the third segment of the URL (after admin/expenses/)
        $data['current_segment'] = $current_segment;

        switch ($current_segment) {
            case 'requested':
                $approve_status = 0;
                break;
            case 'approved':
                $approve_status = 1;
                break;
            case 'rejected':
                $approve_status = 2;
                break;
        }

        App_table::find('expenses')->output([
            'approve_status' => $approve_status,
            'clientid' => $clientid,
            'data' => $data,
        ]);
    }

    public function expense($id = '')
    {
        if ($this->input->post()) {
            if ($id == '') {
                if (staff_cant('create', 'expenses')) {
                    set_alert('danger', _l('access_denied'));
                    echo json_encode([
                        'url' => admin_url('expenses/expense'),
                    ]);
                    die;
                }
                $id = $this->expenses_model->add($this->input->post());
                if ($id) {
                    set_alert('success', _l('added_successfully', _l('expense')));

                    add_notification([
                        'description' => 'expense_approval_request',
                        'touserid' => $this->input->post('approved_by'),
                        'additional_data' => serialize([$id]),
                        'link' => 'expenses/requested/' . $id,
                    ]);

                    echo json_encode([
                        'url' => admin_url('expenses/requested/' . $id),
                        'expenseid' => $id,
                    ]);
                    die;
                }
                echo json_encode([
                    'url' => admin_url('expenses/expense'),
                ]);
                die;
            }
            if (staff_cant('edit', 'expenses')) {
                set_alert('danger', _l('access_denied'));
                echo json_encode([
                    'url' => admin_url('expenses/expense/' . $id),
                ]);
                die;
            }
            $success = $this->expenses_model->update($this->input->post(), $id);
            if ($success) {
                set_alert('success', _l('updated_successfully', _l('expense')));
            }

            $expense_status = $this->session->userdata('expense_status');

            echo json_encode([
                'url' => admin_url('expenses/' . $expense_status . '/' . $id),
                'expenseid' => $id,
            ]);
            die;
        }
        if ($id == '') {
            $title = _l('add_new', _l('expense'));
        } else {
            $data['expense'] = $this->expenses_model->get($id);

            if (!$data['expense'] || (staff_cant('view', 'expenses') && $data['expense']->addedfrom != get_staff_user_id())) {
                blank_page(_l('expense_not_found'));
            }

            $title = _l('edit', _l('expense'));
        }

        if ($this->input->get('customer_id')) {
            $data['customer_id'] = $this->input->get('customer_id');
        }

        $this->load->model('taxes_model');
        $this->load->model('payment_modes_model');
        $this->load->model('currencies_model');

        $data['taxes'] = $this->taxes_model->get();
        $data['categories'] = $this->expenses_model->get_category();
        $data['payment_modes'] = $this->payment_modes_model->get('', [
            'invoices_only !=' => 1,
        ]);
        $data['bodyclass'] = 'expense';
        $data['currencies'] = $this->currencies_model->get();
        $data['title'] = $title;
        $user_id = get_staff_user_id();
        $role = $this->expenses_model->get_role_from_user_id($user_id);
        $data['user_division'] = $this->expenses_model->get_division_roles_by_staff_role($role);

        $this->load->view('admin/expenses/expense', $data);
    }

    public function import()
    {
        if (staff_cant('create', 'expenses')) {
            access_denied('Items Import');
        }

        $this->load->library('import/import_expenses', [], 'import');

        $this->import->setDatabaseFields($this->db->list_fields(db_prefix() . 'expenses'))
            ->setCustomFields(get_custom_fields('expenses'));

        if ($this->input->post('download_sample') === 'true') {
            $this->import->downloadSample();
        }

        if (
            $this->input->post()
            && isset($_FILES['file_csv']['name']) && $_FILES['file_csv']['name'] != ''
        ) {
            $this->import->setSimulation($this->input->post('simulate'))
                ->setTemporaryFileLocation($_FILES['file_csv']['tmp_name'])
                ->setFilename($_FILES['file_csv']['name'])
                ->perform();

            $data['total_rows_post'] = $this->import->totalRows();

            if (!$this->import->isSimulation()) {
                set_alert('success', _l('import_total_imported', $this->import->totalImported()));
            }
        }

        $data['title'] = _l('import');
        $this->load->view('admin/expenses/import', $data);
    }

    public function bulk_action()
    {
        hooks()->do_action('before_do_bulk_action_for_expenses');
        $total_deleted = 0;
        $total_updated = 0;

        if ($this->input->post()) {
            $ids = $this->input->post('ids');
            $amount = $this->input->post('amount');
            $date = $this->input->post('date');
            $category = $this->input->post('category');
            $paymentmode = $this->input->post('paymentmode');

            if (is_array($ids)) {
                foreach ($ids as $id) {
                    if ($this->input->post('mass_delete')) {
                        if (staff_can('delete', 'expenses')) {
                            if ($this->expenses_model->delete($id)) {
                                $total_deleted++;
                            }
                        }
                    } else {
                        if (staff_can('edit', 'expenses')) {
                            $this->db->where('id', $id);
                            $this->db->update('expenses', array_filter([
                                'paymentmode' => $paymentmode ?: null,
                                'category' => $category ?: null,
                                'date' => $date ? to_sql_date($date) : null,
                                'amount' => $amount ?: null,
                            ]));

                            if ($this->db->affected_rows() > 0) {
                                $total_updated++;
                            }
                        }
                    }
                }
            }

            if ($total_updated > 0) {
                set_alert('success', _l('updated_successfully', _l('expenses')));
            } elseif ($this->input->post('mass_delete')) {
                set_alert('success', _l('total_expenses_deleted', $total_deleted));
            }
        }
    }

    public function get_expenses_total()
    {
        if ($this->input->post()) {
            $data['totals'] = $this->expenses_model->get_expenses_total($this->input->post());

            if ($data['totals']['currency_switcher'] == true) {
                $this->load->model('currencies_model');
                $data['currencies'] = $this->currencies_model->get();
            }

            $data['expenses_years'] = $this->expenses_model->get_expenses_years();

            if (count($data['expenses_years']) >= 1 && $data['expenses_years'][0]['year'] != date('Y')) {
                array_unshift($data['expenses_years'], ['year' => date('Y')]);
            }

            $data['expenses_years'] = Arr::uniqueByKey($data['expenses_years'], 'year');

            $data['_currency'] = $data['totals']['currencyid'];
            $this->load->view('admin/expenses/expenses_total_template', $data);
        }
    }

    // Not used at this time
    public function pdf($id)
    {
        $expense = $this->expenses_model->get($id);

        if (staff_cant('view', 'expenses') && $expense->addedfrom != get_staff_user_id()) {
            access_denied();
        }

        $pdf = app_pdf('expense', LIBSPATH . 'pdf/Expense_pdf', $expense);
        // Output PDF to user
        $pdf->output('#' . slug_it($expense->category_name) . '_' . _d($expense->date) . '.pdf', 'I');
    }

    public function delete($id)
    {
        if (staff_cant('delete', 'expenses')) {
            access_denied('expenses');
        }
        if (!$id) {
            $expense_status = $this->session->userdata('expense_status');
            redirect(admin_url('expenses/' . $expense_status));
        }
        $response = $this->expenses_model->delete($id);
        if ($response === true) {
            set_alert('success', _l('deleted', _l('expense')));
        } else {
            if (is_array($response) && $response['invoiced'] == true) {
                set_alert('warning', _l('expense_invoice_delete_not_allowed'));
            } else {
                set_alert('warning', _l('problem_deleting', _l('expense_lowercase')));
            }
        }

        $expense_status = $this->session->userdata('expense_status');
        redirect(admin_url('expenses/' . $expense_status));
    }

    public function copy($id)
    {
        if (staff_cant('create', 'expenses')) {
            access_denied('expenses');
        }
        $new_expense_id = $this->expenses_model->copy($id);
        if ($new_expense_id) {
            set_alert('success', _l('expense_copy_success'));
            redirect(admin_url('expenses/expense/' . $new_expense_id));
        } else {
            set_alert('warning', _l('expense_copy_fail'));
        }

        $expense_status = $this->session->userdata('expense_status');
        redirect(admin_url('expenses/' . $expense_status . '/' . $id));
    }

    public function convert_to_invoice($id)
    {
        if (staff_cant('create', 'invoices')) {
            access_denied('Convert Expense to Invoice');
        }
        if (!$id) {
            $expense_status = $this->session->userdata('expense_status');
            redirect(admin_url('expenses/' . $expense_status));
        }
        $draft_invoice = false;
        if ($this->input->get('save_as_draft')) {
            $draft_invoice = true;
        }

        $params = [];
        if ($this->input->get('include_note') == 'true') {
            $params['include_note'] = true;
        }

        if ($this->input->get('include_name') == 'true') {
            $params['include_name'] = true;
        }

        $invoiceid = $this->expenses_model->convert_to_invoice($id, $draft_invoice, $params);
        if ($invoiceid) {
            set_alert('success', _l('expense_converted_to_invoice'));
            redirect(admin_url('invoices/invoice/' . $invoiceid));
        } else {
            set_alert('warning', _l('expense_converted_to_invoice_fail'));
        }

        $expense_status = $this->session->userdata('expense_status');
        redirect(admin_url('expenses/' . $expense_status));
    }

    public function get_expense_data_ajax($id)
    {
        if (staff_cant('view', 'expenses') && staff_cant('view_own', 'expenses')) {
            echo _l('access_denied');
            die;
        }

        $status = $this->input->get('status');

        switch ($status) {
            case 'approved':
                $approve_status = 1;
                break;
            case 'rejected':
                $approve_status = 2;
                break;
            case 'requested':
            default:
                $approve_status = 0;
                break;
        }

        $data['approve_status'] = $approve_status;

        $expense = $this->expenses_model->get($id, ['approve_status' => $approve_status]);

        if (!$expense || (staff_cant('view', 'expenses') && $expense->addedfrom != get_staff_user_id())) {
            echo _l('expense_not_found');
            die;
        }

        $data['expense'] = $expense;
        if ($expense->billable == 1) {
            if ($expense->invoiceid !== null) {
                $this->load->model('invoices_model');
                $data['invoice'] = $this->invoices_model->get($expense->invoiceid);
            }
        }

        $data['child_expenses'] = $this->expenses_model->get_child_expenses($id);
        $data['members'] = $this->staff_model->get('', ['active' => 1]);
        $data['userId'] = get_staff_user_id();
        $this->load->view('admin/expenses/expense_preview_template', $data);
    }

    public function get_customer_change_data($customer_id = '')
    {
        echo json_encode([
            'customer_has_projects' => customer_has_projects($customer_id),
            'client_currency' => $this->clients_model->get_customer_default_currency($customer_id),
        ]);
    }

    public function categories()
    {
        if (!is_admin()) {
            access_denied('expenses');
        }
        if ($this->input->is_ajax_request()) {
            $this->app->get_table_data('expenses_categories');
        }
        $data['title'] = _l('expense_categories');
        $this->load->view('admin/expenses/manage_categories', $data);
    }

    public function category()
    {
        if (!is_admin() && get_option('staff_members_create_inline_expense_categories') == '0') {
            access_denied('expenses');
        }
        if ($this->input->post()) {
            if (!$this->input->post('id')) {
                $id = $this->expenses_model->add_category($this->input->post());
                echo json_encode([
                    'success' => $id ? true : false,
                    'message' => $id ? _l('added_successfully', _l('expense_category')) : '',
                    'id' => $id,
                    'name' => $this->input->post('name'),
                ]);
            } else {
                $data = $this->input->post();
                $id = $data['id'];
                unset($data['id']);
                $success = $this->expenses_model->update_category($data, $id);
                $message = _l('updated_successfully', _l('expense_category'));
                echo json_encode(['success' => $success, 'message' => $message]);
            }
        }
    }

    public function delete_category($id)
    {
        if (!is_admin()) {
            access_denied('expenses');
        }
        if (!$id) {
            redirect(admin_url('expenses/categories'));
        }
        $response = $this->expenses_model->delete_category($id);
        if (is_array($response) && isset($response['referenced'])) {
            set_alert('warning', _l('is_referenced', _l('expense_category_lowercase')));
        } elseif ($response == true) {
            set_alert('success', _l('deleted', _l('expense_category')));
        } else {
            set_alert('warning', _l('problem_deleting', _l('expense_category_lowercase')));
        }
        redirect(admin_url('expenses/categories'));
    }

    public function add_expense_attachment($id)
    {
        handle_expense_attachments($id);

        $expense_status = $this->session->userdata('expense_status');
        echo json_encode([
            'url' => admin_url('expenses/' . $expense_status . '/' . $id),
        ]);
    }

    public function delete_expense_attachment($id, $preview = '')
    {
        $this->db->where('rel_id', $id);
        $this->db->where('rel_type', 'expense');
        $file = $this->db->get(db_prefix() . 'files')->row();

        if ($file->staffid == get_staff_user_id() || is_admin()) {
            $success = $this->expenses_model->delete_expense_attachment($id);
            if ($success) {
                set_alert('success', _l('deleted', _l('expense_receipt')));
            } else {
                set_alert('warning', _l('problem_deleting', _l('expense_receipt_lowercase')));
            }
            if ($preview == '') {
                redirect(admin_url('expenses/expense/' . $id));
            } else {
                $expense_status = $this->session->userdata('expense_status');

                redirect(admin_url('expenses/' . $expense_status . '/' . $id));
            }
        } else {
            access_denied('expenses');
        }
    }

    public function accept_expense_approval($expense_id)
    {
        try {
            $this->db->trans_start();

            $current_date_time = date('Y-m-d H:i:s');
            $this->db->where('id', $expense_id);
            $this->db->update(db_prefix() . 'expenses', [
                'approved_date' => $current_date_time,
                'approve_status' => 1,
                'approve_note' => $this->input->post('approve_note')
            ]);

            $this->update_expense_notifications($expense_id, 'approved');

            // Get the creator's user ID from notifications table
            $this->db->where('description', 'expense_approval_request');
            $this->db->where('additional_data IS NOT NULL');
            // Add subquery to check expense_id in additional_data
            $this->db->where("CAST(additional_data AS CHAR) LIKE '%:{$expense_id};%'");
            $notification = $this->db->get(db_prefix() . 'notifications')->row();

            if ($notification) {
                $additional_data = unserialize($notification->additional_data);
                if (isset($additional_data[0]) && $additional_data[0] == $expense_id) {
                    // Send notification back to creator
                    add_notification([
                        'description' => 'expense_approval_approved',
                        'touserid' => $notification->fromuserid,
                        'additional_data' => serialize([$expense_id]),
                        'link' => 'expenses/approved/' . $expense_id,
                    ]);
                }
            }

            $this->db->trans_complete();
        } catch (Exception $e) {
            log_message('error', 'Expense approval failed: ' . $e->getMessage());
        }

        redirect(admin_url('expenses/requested'));
    }

    public function reject_expense_approval($expense_id)
    {
        try {
            $this->db->trans_start();

            $current_date_time = date('Y-m-d H:i:s');
            $this->db->where('id', $expense_id);
            $this->db->update(db_prefix() . 'expenses', [
                'approved_date' => $current_date_time,
                'approve_status' => 2,
                'approve_note' => $this->input->post('approve_note')
            ]);

            $this->update_expense_notifications($expense_id, 'rejected');

            // Get the creator's user ID from notifications table
            $this->db->where('description', 'expense_approval_request');
            $this->db->where('additional_data IS NOT NULL');
            // Add subquery to check expense_id in additional_data
            $this->db->where("CAST(additional_data AS CHAR) LIKE '%:{$expense_id};%'");
            $notification = $this->db->get(db_prefix() . 'notifications')->row();

            if ($notification) {
                $additional_data = unserialize($notification->additional_data);
                if (isset($additional_data[0]) && $additional_data[0] == $expense_id) {
                    // Send notification back to creator
                    add_notification([
                        'description' => 'expense_approval_rejected',
                        'touserid' => $notification->fromuserid,
                        'additional_data' => serialize([$expense_id]),
                        'link' => 'expenses/rejected/' . $expense_id,
                    ]);
                }
            }

            $this->db->trans_complete();
        } catch (Exception $e) {
            log_message('error', 'Expense rejection failed: ' . $e->getMessage());
        }

        redirect(admin_url('expenses/requested'));
    }

    private function update_expense_notifications($expense_id, $status)
    {
        $this->db->where('additional_data IS NOT NULL');
        $this->db->where('description', 'expense_approval_request');
        $notifications = $this->db->get(db_prefix() . 'notifications')->result_array();

        foreach ($notifications as $notification) {
            $additional_data = unserialize($notification['additional_data']);
            if (isset($additional_data[0]) && $additional_data[0] == $expense_id) {
                $link = 'expenses/' . $status . '/' . $expense_id;
                $this->db->where('id', $notification['id']);
                $this->db->update(db_prefix() . 'notifications', ['link' => $link]);
            }
        }
    }

    public function requested($id = '')
    {
        $this->session->set_userdata('expense_status', 'requested');
        $this->list_expenses($id);
    }

    public function approved($id = '')
    {
        $this->session->set_userdata('expense_status', 'approved');
        $this->list_expenses($id);
    }

    public function rejected($id = '')
    {
        $this->session->set_userdata('expense_status', 'rejected');
        $this->list_expenses($id);
    }
}