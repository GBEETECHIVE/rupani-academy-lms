<?php
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Parents_model extends MY_Model
{

    public function __construct()
    {
        parent::__construct();
    }

    // moderator parents all information
    public function save($data, $getBranch = array())
    {

   
        $selected_branch_id = isset($data['branch_id']) && $data['branch_id'] !== '' ? $data['branch_id'] : $this->application_model->get_branch_id();

        $inser_data1 = array(
            'branch_id' => $selected_branch_id,
            'name' => isset($data['name']) ? $data['name'] : '',
            'relation' => isset($data['relation']) ? $data['relation'] : '',
            'father_name' => isset($data['father_name']) ? $data['father_name'] : '',
            'mother_name' => isset($data['mother_name']) ? $data['mother_name'] : '',
            'occupation' => isset($data['occupation']) ? $data['occupation'] : '',
            'income' => isset($data['income']) ? $data['income'] : '',
            'education' => isset($data['education']) ? $data['education'] : '',
            'email' => isset($data['email']) ? $data['email'] : '',
            'mobileno' => isset($data['mobileno']) ? $data['mobileno'] : '',
            'address' => isset($data['address']) ? $data['address'] : '',
            'city' => isset($data['city']) ? $data['city'] : '',
            'state' => isset($data['state']) ? $data['state'] : '',
            // safer handling: uploadImage() returns default.png when no file is uploaded
            'photo' => $this->uploadImage('parent'),
            // avoid undefined index notices/possible fatal errors
            'facebook_url' => isset($data['facebook']) ? $data['facebook'] : '',
            'linkedin_url' => isset($data['linkedin']) ? $data['linkedin'] : '',
            'twitter_url' => isset($data['twitter']) ? $data['twitter'] : '',
        );


        $isInsert = empty($data['parent_id']);

        if ($isInsert) {
            // save parent information in the database
            $maxParentID = $this->db->select_max('id')->get('parent')->row();
            $nextParentID = (!empty($maxParentID->id) ? (int) $maxParentID->id : 0) + 1;
            $inser_data1['id'] = $nextParentID;
            $this->db->insert('parent', $inser_data1);
            $parent_id = $this->db->insert_id();
            if (empty($parent_id)) {
                $parent_id = $nextParentID;
            }

            // save parent login credential information in the database
            $grd_generate = isset($getBranch['grd_generate']) ? $getBranch['grd_generate'] : 0;
            if ((int)$grd_generate === 1) {
                $username = isset($getBranch['grd_username_prefix']) ? $getBranch['grd_username_prefix'] : '';
                $password = isset($getBranch['grd_default_password']) ? $getBranch['grd_default_password'] : '';
                $username = $username . $parent_id;
            } else {
                $username = isset($data['username']) ? $data['username'] : '';
                $password = isset($data['password']) ? $data['password'] : (isset($data['default_password']) ? $data['default_password'] : '');
            }

            $maxLoginCredentialID = $this->db->select_max('id')->get('login_credential')->row();
            $nextLoginCredentialID = (!empty($maxLoginCredentialID->id) ? (int) $maxLoginCredentialID->id : 0) + 1;

            $inser_data2 = array(
                'id' => $nextLoginCredentialID,
                'username' => $username,
                'role' => 6,
                'active' => 1,
                'user_id' => $parent_id,
                'password' => $this->app_lib->pass_hashed($password),
            );
            $this->db->insert('login_credential', $inser_data2);

            // send account activate email
            $emailData = array(
                'name' => $data['name'],
                'username' => $username,
                'password' => $password,
                'user_role' => 6,
                'email' => $data['email'],
            );
            $this->email_model->sentStaffRegisteredAccount($emailData);
            return $parent_id;
        } else {
            $this->db->where('id', $data['parent_id']);
            $this->db->update('parent', $inser_data1);

            // update login credential information in the database
            $this->db->where(array('role' => 6, 'user_id' => $data['parent_id']));
            $this->db->update('login_credential', array('username' => isset($data['username']) ? $data['username'] : ''));
        }

        if ($this->db->affected_rows() > 0) {
            return true;
        } else {
            return false;
        }
    }

    public function getSingleParent($id)
    {
        $this->db->select('parent.*,login_credential.role as role_id,login_credential.active,login_credential.username,login_credential.id as login_id, roles.name as role');
        $this->db->from('parent');
        $this->db->join('login_credential', 'login_credential.user_id = parent.id and login_credential.role = "6"', 'left');
        $this->db->join('roles', 'roles.id = login_credential.role', 'left');
        $this->db->where('parent.id', $id);
        if (!is_superadmin_loggedin()) {
            $this->db->where('parent.branch_id', get_loggedin_branch_id());
        }
        $query = $this->db->get();
        if ($query->num_rows() == 0) {
            show_404();
        }
        return $query->row_array();
    }

    public function childsResult($parent_id)
    {
        $this->db->select('s.id,s.photo, CONCAT_WS(" ",s.first_name, s.last_name) as fullname,c.name as class_name,se.name as section_name');
        $this->db->from('enroll as e');
        $this->db->join('student as s', 'e.student_id = s.id', 'inner');
        $this->db->join('login_credential as l', 'l.user_id = s.id and l.role = 7', 'inner');
        $this->db->join('class as c', 'e.class_id = c.id', 'left');
        $this->db->join('section as se', 'e.section_id=se.id', 'left');
        $this->db->where('s.parent_id', $parent_id);
        $this->db->where('l.active', 1);
        $this->db->where('e.session_id', get_session_id());
        return $this->db->get()->result_array();
    }

    // get parent all details
    public function getParentList($branchID = null, $active = 1)
    {
        $this->db->select('parent.*,login_credential.active as active');
        $this->db->from('parent');
        $this->db->join('login_credential', 'login_credential.user_id = parent.id and login_credential.role = "6"', 'left');

        if ($active !== '' && $active !== null) {
            $this->db->group_start();
            $this->db->where('login_credential.active', $active);
            $this->db->or_where('login_credential.id IS NULL');
            $this->db->group_end();
        }

        if (!empty($branchID)) {
            $this->db->where('parent.branch_id', $branchID);
        } elseif (!is_superadmin_loggedin()) {
            $this->db->where('parent.branch_id', get_loggedin_branch_id());
        }

        $this->db->order_by('parent.id', 'ASC');
        return $this->db->get()->result();
    }
}
