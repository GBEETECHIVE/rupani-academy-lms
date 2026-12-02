<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Role_model extends MY_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->ensureAssignmentTypePermission();
        $this->ensureMypProgressReportPermission();
    }

    private function ensureMypProgressReportPermission()
    {
        $module = $this->db->where('prefix', 'myp_progress_report')->get('permission_modules')->row();
        if (!$module) {
            $sorted = (int) $this->db->select_max('sorted')->get('permission_modules')->row()->sorted + 1;
            $this->db->insert('permission_modules', array(
                'name' => 'MYP Progress Report',
                'prefix' => 'myp_progress_report',
                'system' => 0,
                'sorted' => $sorted,
                'in_module' => 0,
            ));
            $moduleID = $this->db->insert_id();
        } else {
            $moduleID = $module->id;
        }

        $permission = $this->db->where('prefix', 'myp_progress_report')->get('permission')->row();
        $permissionData = array(
            'module_id' => $moduleID,
            'name' => 'MYP Progress Report',
            'prefix' => 'myp_progress_report',
            'show_view' => 1,
            'show_add' => 0,
            'show_edit' => 1,
            'show_delete' => 1,
        );
        if (!$permission) {
            $this->db->insert('permission', $permissionData);
        } elseif (
            (int) $permission->module_id !== (int) $moduleID ||
            (int) $permission->show_view !== 1 ||
            (int) $permission->show_edit !== 1 ||
            (int) $permission->show_delete !== 1 ||
            (int) $permission->show_add !== 0
        ) {
            $this->db->where('id', $permission->id)->update('permission', $permissionData);
        }
    }

    private function ensureAssignmentTypePermission()
    {
        $permission = $this->db->where('prefix', 'assignment_type')->get('permission')->row();
        if ($permission) {
            $this->ensureSuperadminAssignmentTypePermission($permission->id);
            return;
        }
        $module = $this->db->where('prefix', 'homework')->get('permission_modules')->row();
        if ($module) {
            $this->db->insert('permission', array(
                'module_id' => $module->id,
                'name' => 'Assignment Type',
                'prefix' => 'assignment_type',
                'show_view' => 1,
                'show_add' => 1,
                'show_edit' => 1,
                'show_delete' => 1,
            ));
            $this->ensureSuperadminAssignmentTypePermission($this->db->insert_id());
        }
    }

    private function ensureSuperadminAssignmentTypePermission($permissionID)
    {
        $exists = $this->db->where(array('role_id' => 1, 'permission_id' => $permissionID))
            ->count_all_results('staff_privileges');
        if (!$exists) {
            $this->db->insert('staff_privileges', array(
                'role_id' => 1,
                'permission_id' => $permissionID,
                'is_add' => 1,
                'is_edit' => 1,
                'is_view' => 1,
                'is_delete' => 1,
            ));
        }
    }

    function getRoleList()
    {
        $this->db->select('*');
        $this->db->where_not_in('id', array(6,7));
        $r = $this->db->get('roles')->result_array();
        return $r;  
    }

    function getModulesList()
    {
        $this->db->order_by('sorted', 'ASC');
        return $this->db->get('permission_modules')->result_array(); 
    }

    // role save and update function
    public function save_roles($data)
    {
        $insertData = array(
            'name' => $data['role'],
            'prefix' => strtolower(str_replace(' ', '', $data['role'])),
        );

        if (!isset($data['id']) && empty($data['id'])) {
            $insertData['is_system'] = 0;
            $this->db->insert('roles', $insertData);
        } else {
            $this->db->where('id', $data['id']);
            $this->db->update('roles', $insertData);
        }
    }

    // check permissions function
    public function check_permissions($module_id = '', $role_id = '')
    {
        $sql = "SELECT permission.*, staff_privileges.id as staff_privileges_id,staff_privileges.is_add,staff_privileges.is_edit,staff_privileges.is_view,staff_privileges.is_delete FROM permission LEFT JOIN staff_privileges ON staff_privileges.permission_id = permission.id and staff_privileges.role_id = " . $this->db->escape($role_id) . " WHERE permission.module_id = " . $this->db->escape($module_id) . " ORDER BY permission.id ASC";
        $query = $this->db->query($sql);
        return $query->result_array();
    }
}
