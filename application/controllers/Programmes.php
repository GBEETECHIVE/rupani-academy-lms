<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * @package : Ramom school management system
 * @version : 5.0
 * @developed by : RamomCoder
 * @support : ramomcoder@yahoo.com
 * @author url : http://codecanyon.net/user/RamomCoder
 * @filename : Programmes.php
 * @copyright : Reserved RamomCoder Team
 */

class Programmes extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();
    }

    /* programme form validation rules */
    protected function programme_validation()
    {
        if (is_superadmin_loggedin()) {
            $this->form_validation->set_rules('branch_id', translate('institution'), 'required');
        }
        $this->form_validation->set_rules('name', translate('programme_name'), 'trim|required');
        $this->form_validation->set_rules('short_name', translate('short_name'), 'trim|required|callback_unique_short_name');
    }

    /* programme list and add user interface */
    public function index()
    {
        if (!get_permission('programmes', 'is_view')) {
            access_denied();
        }
        if ($_POST) {
            if (get_permission('programmes', 'is_add')) {
                $this->programme_validation();
                if ($this->form_validation->run() !== false) {
                    $arrayProgramme = array(
                        'name' => $this->input->post('name'),
                        'short_name' => $this->input->post('short_name'),
                        'branch_id' => $this->application_model->get_branch_id(),
                    );
                    $this->db->insert('programmes', $arrayProgramme);
                    set_alert('success', translate('information_has_been_saved_successfully'));
                    redirect(base_url('programmes'));
                }
            }
        }

        $this->data['programmelist'] = $this->app_lib->getTable('programmes');
        $this->data['title'] = translate('programmes');
        $this->data['sub_page'] = 'programmes/view';
        $this->data['main_menu'] = 'programmes';
        $this->load->view('layout/index', $this->data);
    }

    /* programme information update here */
    public function edit()
    {
        if (!get_permission('programmes', 'is_edit')) {
            ajax_access_denied();
        }
        if ($_POST) {
            $this->programme_validation();
            if ($this->form_validation->run() !== false) {
                $id = $this->input->post('programme_id');
                $arrayProgramme = array(
                    'name' => $this->input->post('name'),
                    'short_name' => $this->input->post('short_name'),
                    'branch_id' => $this->application_model->get_branch_id(),
                );
                $this->db->where('id', $id);
                $this->db->update('programmes', $arrayProgramme);
                set_alert('success', translate('information_has_been_updated_successfully'));
                $array = array('status' => 'success');
            } else {
                $error = $this->form_validation->error_array();
                $array = array('status' => 'fail', 'error' => $error);
            }
            echo json_encode($array);
        }
    }

    /* delete information */
    public function delete($id = '')
    {
        if (get_permission('programmes', 'is_delete')) {
            if (!is_superadmin_loggedin()) {
                $this->db->where('branch_id', get_loggedin_branch_id());
            }
            $this->db->where('id', $id);
            $this->db->delete('programmes');
        }
    }

    /* unique valid programme short name verification is done here */
    public function unique_short_name($name)
    {
        $programme_id = $this->input->post('programme_id');
        $branchID = $this->application_model->get_branch_id();
        if (!empty($programme_id)) {
            $this->db->where_not_in('id', $programme_id);
        }
        $this->db->where('branch_id', $branchID);
        $this->db->where('short_name', $name);
        $q = $this->db->get('programmes');
        if ($q->num_rows() > 0) {
            $this->form_validation->set_message("unique_short_name", translate('already_taken'));
            return false;
        } else {
            return true;
        }
    }
}

