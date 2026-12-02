<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Assignment_types extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('homework_model');
        if (!moduleIsEnabled('homework')) {
            access_denied();
        }
        $this->ensureTable();
    }

    public function index()
    {
        if (!get_permission('assignment_type', 'is_view')) {
            access_denied();
        }

        if ($this->input->post('save')) {
            if (!get_permission('assignment_type', 'is_add')) {
                access_denied();
            }
            $this->form_validation->set_rules('name', translate('assignment_type'), 'trim|required|callback_unique_type');
            if ($this->form_validation->run() !== false) {
                $this->db->insert('homework_types', array(
                    'name' => trim($this->input->post('name')),
                    'created_at' => date('Y-m-d H:i:s'),
                ));
                set_alert('success', translate('information_has_been_saved_successfully'));
                redirect(current_url());
            }
        }

        $this->data['type_list'] = $this->db->order_by('name', 'asc')->get('homework_types')->result_array();
        $this->data['title'] = translate('assignment_type');
        $this->data['sub_page'] = 'assignment_types/index';
        $this->data['main_menu'] = 'homework';
        $this->load->view('layout/index', $this->data);
    }

    public function edit()
    {
        if (!get_permission('assignment_type', 'is_edit')) {
            ajax_access_denied();
        }

        $this->form_validation->set_rules('name', translate('assignment_type'), 'trim|required|callback_unique_type');
        if ($this->form_validation->run() !== false) {
            $typeID = $this->input->post('type_id');
            $type = $this->db->where('id', $typeID)->get('homework_types')->row();
            $name = trim($this->input->post('name'));
            $this->db->where('id', $typeID)->update('homework_types', array(
                'name' => $name,
                'updated_at' => date('Y-m-d H:i:s'),
            ));
            if ($type && $type->name !== $name) {
                $this->db->where('assignment_type', $type->name)->update('homework', array('assignment_type' => $name));
            }
            set_alert('success', translate('information_has_been_updated_successfully'));
            echo json_encode(array('status' => 'success', 'url' => base_url('assignment_types')));
            return;
        }

        echo json_encode(array('status' => 'fail', 'error' => $this->form_validation->error_array()));
    }

    public function delete($id = '')
    {
        if (!get_permission('assignment_type', 'is_delete')) {
            access_denied();
        }

        $type = $this->db->where('id', $id)->get('homework_types')->row();
        if (!$type) {
            return;
        }
        if ($this->db->where('assignment_type', $type->name)->count_all_results('homework') > 0) {
            set_alert('error', 'This assignment type is already in use.');
            return;
        }
        $this->db->where('id', $id)->delete('homework_types');
    }

    public function unique_type($name)
    {
        $typeID = $this->input->post('type_id');
        if (!empty($typeID)) {
            $this->db->where_not_in('id', $typeID);
        }
        $exists = $this->db->where('name', trim($name))->count_all_results('homework_types') > 0;
        if ($exists) {
            $this->form_validation->set_message('unique_type', 'This assignment type already exists.');
        }
        return !$exists;
    }

    private function ensureTable()
    {
        $this->load->dbforge();
        if (!$this->db->table_exists('homework_types')) {
            $this->dbforge->add_field(array(
                'id' => array('type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true),
                'name' => array('type' => 'VARCHAR', 'constraint' => 100),
                'created_at' => array('type' => 'DATETIME', 'null' => true),
                'updated_at' => array('type' => 'DATETIME', 'null' => true),
            ));
            $this->dbforge->add_key('id', true);
            $this->dbforge->create_table('homework_types', true);
        }
        if ($this->db->count_all('homework_types') === 0) {
            $now = date('Y-m-d H:i:s');
            $this->db->insert_batch('homework_types', array(
                array('name' => 'Assignment', 'created_at' => $now),
                array('name' => 'Quiz', 'created_at' => $now),
                array('name' => 'Presentation', 'created_at' => $now),
            ));
        }
    }
}
