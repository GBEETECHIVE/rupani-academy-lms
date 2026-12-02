<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Lesson_plan extends Admin_Controller
{
    private $uploadPath;

    public function __construct()
    {
        parent::__construct();
        $roleName = strtolower((string) loggedin_role_name());
        if (!is_teacher_loggedin() && strpos($roleName, 'teacher') === false) {
            access_denied();
        }

        $this->load->helper('download');
        $this->load->model('lesson_plan_model');
        $this->load->dbforge();
        $this->createTableIfMissing();

        $this->uploadPath = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . 'lesson_plain' . DIRECTORY_SEPARATOR;
    }

    public function index()
    {
        $this->data['plans'] = $this->lesson_plan_model->getOwnPlans(
            get_loggedin_user_id(),
            get_loggedin_branch_id(),
            get_session_id()
        );
        $this->data['title'] = 'Lesson Plan';
        $this->data['sub_page'] = 'lesson_plan/index';
        $this->data['main_menu'] = 'lesson_plan';
        $this->load->view('layout/index', $this->data);
    }

    public function add()
    {
        if ($_POST) {
            $classID = (int) $this->input->post('class_id');
            if (!$this->lesson_plan_model->isClassInBranch($classID, get_loggedin_branch_id())) {
                set_alert('error', 'Select a valid class.');
                redirect(base_url('lesson_plan/add'));
            }
            $subjectID = (int) $this->input->post('subject_id');
            $subjectName = $this->getAllowedSubjectName($classID, $subjectID);
            if ($subjectName === false) {
                set_alert('error', 'Select a subject assigned to the selected class.');
                redirect(base_url('lesson_plan/add'));
            }
            if (empty($_FILES['lesson_file']['name'])) {
                set_alert('error', 'Please select a lesson plan file to upload.');
                redirect(base_url('lesson_plan/add'));
            }

            $uploaded = $this->uploadLessonPlan();
            if ($uploaded === false) {
                set_alert('error', $this->upload->display_errors('', ''));
                redirect(base_url('lesson_plan/add'));
            }

            $inserted = $this->lesson_plan_model->createPlan(array(
                'teacher_id' => get_loggedin_user_id(),
                'branch_id' => get_loggedin_branch_id(),
                'session_id' => get_session_id(),
                'class_id' => $classID,
                'subject_id' => $subjectID,
                'subject_name' => $subjectName,
                'file_name' => $uploaded['file_name'],
                'original_name' => $this->getOriginalFileName(),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ));
            if ($inserted === false) {
                $this->deleteStoredFile($uploaded['file_name']);
                log_message('error', 'Could not save lesson plan: ' . $this->db->error()['message']);
                set_alert('error', 'The lesson plan could not be saved. Please try again.');
                redirect(base_url('lesson_plan/add'));
            }

            set_alert('success', 'Lesson plan uploaded successfully.');
            redirect(base_url('lesson_plan'));
        }

        $this->renderForm(null);
    }

    public function edit($id = 0)
    {
        $plan = $this->lesson_plan_model->getOwnPlan(
            (int) $id,
            get_loggedin_user_id(),
            get_loggedin_branch_id(),
            get_session_id()
        );
        if (!$plan) {
            show_404();
        }

        if ($_POST) {
            $classID = (int) $this->input->post('class_id');
            if (!$this->lesson_plan_model->isClassInBranch($classID, get_loggedin_branch_id())) {
                set_alert('error', 'Select a valid class.');
                redirect(base_url('lesson_plan/edit/' . (int) $id));
            }
            $subjectID = (int) $this->input->post('subject_id');
            $subjectName = $this->getAllowedSubjectName($classID, $subjectID);
            if ($subjectName === false) {
                set_alert('error', 'Select a subject assigned to the selected class.');
                redirect(base_url('lesson_plan/edit/' . (int) $id));
            }

            $uploaded = null;
            if (!empty($_FILES['lesson_file']['name'])) {
                $uploaded = $this->uploadLessonPlan();
                if ($uploaded === false) {
                    set_alert('error', $this->upload->display_errors('', ''));
                    redirect(base_url('lesson_plan/edit/' . (int) $id));
                }
            }

            $update = array(
                'class_id' => $classID,
                'subject_id' => $subjectID,
                'subject_name' => $subjectName,
                'updated_at' => date('Y-m-d H:i:s'),
            );
            if ($uploaded !== null) {
                $update['file_name'] = $uploaded['file_name'];
                $update['original_name'] = $this->getOriginalFileName();
            }

            if (!$this->lesson_plan_model->updatePlan(
                (int) $id,
                get_loggedin_user_id(),
                get_loggedin_branch_id(),
                get_session_id(),
                $update
            )) {
                if ($uploaded !== null) {
                    $this->deleteStoredFile($uploaded['file_name']);
                }
                log_message('error', 'Could not update lesson plan: ' . $this->db->error()['message']);
                set_alert('error', 'The lesson plan could not be updated. Please try again.');
                redirect(base_url('lesson_plan/edit/' . (int) $id));
            }

            if ($uploaded !== null) {
                $this->deleteStoredFile($plan->file_name);
            }
            set_alert('success', 'Lesson plan updated successfully.');
            redirect(base_url('lesson_plan'));
        }

        $this->renderForm($plan);
    }

    public function delete($id = 0)
    {
        if (strtoupper($this->input->method()) !== 'POST') {
            show_404();
        }

        $plan = $this->lesson_plan_model->getOwnPlan(
            (int) $id,
            get_loggedin_user_id(),
            get_loggedin_branch_id(),
            get_session_id()
        );
        if (!$plan) {
            show_404();
        }

        if (!$this->lesson_plan_model->deletePlan(
            (int) $id,
            get_loggedin_user_id(),
            get_loggedin_branch_id(),
            get_session_id()
        )) {
            log_message('error', 'Could not delete lesson plan: ' . $this->db->error()['message']);
            set_alert('error', 'The lesson plan could not be deleted. Please try again.');
            redirect(base_url('lesson_plan'));
        }

        $this->deleteStoredFile($plan->file_name);
        set_alert('success', 'Lesson plan deleted successfully.');
        redirect(base_url('lesson_plan'));
    }

    public function download($id = 0)
    {
        $plan = $this->lesson_plan_model->getOwnPlan(
            (int) $id,
            get_loggedin_user_id(),
            get_loggedin_branch_id(),
            get_session_id()
        );
        if (!$plan) {
            show_404();
        }

        $filePath = $this->uploadPath . basename($plan->file_name);
        if (!is_file($filePath) || !is_readable($filePath)) {
            show_404();
        }
        force_download($plan->original_name, file_get_contents($filePath));
    }

    public function view($id = 0)
    {
        $plan = $this->lesson_plan_model->getOwnPlan(
            (int) $id,
            get_loggedin_user_id(),
            get_loggedin_branch_id(),
            get_session_id()
        );
        if (!$plan) {
            show_404();
        }

        $this->data['plan'] = $plan;
        $this->data['can_preview'] = strtolower(pathinfo($plan->original_name, PATHINFO_EXTENSION)) === 'pdf';
        $this->data['title'] = 'View Lesson Plan';
        $this->data['sub_page'] = 'lesson_plan/view';
        $this->data['main_menu'] = 'lesson_plan';
        $this->load->view('layout/index', $this->data);
    }

    public function preview($id = 0)
    {
        $plan = $this->lesson_plan_model->getOwnPlan(
            (int) $id,
            get_loggedin_user_id(),
            get_loggedin_branch_id(),
            get_session_id()
        );
        if (!$plan || strtolower(pathinfo($plan->original_name, PATHINFO_EXTENSION)) !== 'pdf') {
            show_404();
        }

        $filePath = $this->uploadPath . basename($plan->file_name);
        if (!is_file($filePath) || !is_readable($filePath)) {
            show_404();
        }
        $fileData = file_get_contents($filePath);
        if ($fileData === false) {
            log_message('error', 'Could not read lesson plan preview file: ' . $filePath);
            show_error('The lesson plan file could not be read.');
        }

        $this->output
            ->set_content_type('application/pdf')
            ->set_header('Content-Disposition: inline; filename="lesson-plan.pdf"')
            ->set_output($fileData);
    }

    public function subjects($classID = 0)
    {
        $classID = (int) $classID;
        $subjects = array();
        if ($this->lesson_plan_model->isClassInBranch($classID, get_loggedin_branch_id())) {
            $subjects = $this->lesson_plan_model->getSubjectsForClass(
                $classID,
                get_loggedin_branch_id(),
                get_session_id()
            );
        }
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($subjects));
    }

    private function renderForm($plan)
    {
        $this->data['plan'] = $plan;
        $this->data['classes'] = $this->lesson_plan_model->getClassOptions(get_loggedin_branch_id());
        $classID = (int) set_value('class_id', $plan ? $plan->class_id : 0);
        $this->data['subjects'] = $classID ? $this->lesson_plan_model->getSubjectsForClass(
            $classID,
            get_loggedin_branch_id(),
            get_session_id()
        ) : array();
        $this->data['title'] = $plan ? 'Edit Lesson Plan' : 'Add Lesson Plan';
        $this->data['sub_page'] = 'lesson_plan/form';
        $this->data['main_menu'] = 'lesson_plan';
        $this->data['headerelements'] = array(
            'css' => array('vendor/bootstrap-fileupload/bootstrap-fileupload.min.css'),
            'js' => array('vendor/bootstrap-fileupload/bootstrap-fileupload.min.js'),
        );
        $this->load->view('layout/index', $this->data);
    }

    private function getAllowedSubjectName($classID, $subjectID)
    {
        $subjects = $this->lesson_plan_model->getSubjectsForClass(
            $classID,
            get_loggedin_branch_id(),
            get_session_id()
        );
        foreach ($subjects as $subject) {
            if ((int) $subject['id'] === $subjectID) {
                return $subject['name'];
            }
        }
        return false;
    }

    private function uploadLessonPlan()
    {
        if (!is_dir($this->uploadPath) && !mkdir($this->uploadPath, 0755, true) && !is_dir($this->uploadPath)) {
            log_message('error', 'Could not create lesson plan upload directory: ' . $this->uploadPath);
            set_alert('error', 'The upload folder is not available. Please contact the administrator.');
            redirect(base_url('lesson_plan'));
        }

        $this->load->library('upload');
        $this->upload->initialize(array(
            'upload_path' => $this->uploadPath,
            'allowed_types' => 'pdf|doc|docx|ppt|pptx',
            'max_size' => 10240,
            'encrypt_name' => true,
            'remove_spaces' => true,
        ));
        if (!$this->upload->do_upload('lesson_file')) {
            return false;
        }
        return $this->upload->data();
    }

    private function deleteStoredFile($fileName)
    {
        $filePath = $this->uploadPath . basename($fileName);
        if (is_file($filePath) && !unlink($filePath)) {
            log_message('error', 'Could not remove stored lesson plan file: ' . $filePath);
        }
    }

    private function getOriginalFileName()
    {
        $fileName = basename(str_replace('\\', '/', $_FILES['lesson_file']['name']));
        return preg_replace('/[\x00-\x1F\x7F]/', '', $fileName);
    }

    private function createTableIfMissing()
    {
        if ($this->db->table_exists('lesson_plans')) {
            if (!$this->db->field_exists('subject_name', 'lesson_plans')) {
                $this->dbforge->add_column('lesson_plans', array(
                    'subject_name' => array(
                        'type' => 'VARCHAR',
                        'constraint' => 150,
                        'default' => '',
                        'null' => false,
                        'after' => 'class_id',
                    ),
                ));
            }
            if (!$this->db->field_exists('subject_id', 'lesson_plans')) {
                $this->dbforge->add_column('lesson_plans', array(
                    'subject_id' => array(
                        'type' => 'INT',
                        'constraint' => 11,
                        'unsigned' => true,
                        'default' => 0,
                        'null' => false,
                        'after' => 'class_id',
                    ),
                ));
            }
            return;
        }

        $this->dbforge->add_field(array(
            'id' => array('type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true),
            'teacher_id' => array('type' => 'INT', 'constraint' => 11, 'unsigned' => true),
            'branch_id' => array('type' => 'INT', 'constraint' => 11, 'unsigned' => true),
            'session_id' => array('type' => 'INT', 'constraint' => 11, 'unsigned' => true),
            'class_id' => array('type' => 'INT', 'constraint' => 11, 'unsigned' => true),
            'subject_id' => array('type' => 'INT', 'constraint' => 11, 'unsigned' => true),
            'subject_name' => array('type' => 'VARCHAR', 'constraint' => 150),
            'file_name' => array('type' => 'VARCHAR', 'constraint' => 255),
            'original_name' => array('type' => 'VARCHAR', 'constraint' => 255),
            'created_at' => array('type' => 'DATETIME'),
            'updated_at' => array('type' => 'DATETIME'),
        ));
        $this->dbforge->add_key('id', true);
        $this->dbforge->add_key('teacher_id');
        $this->dbforge->add_key('branch_id');
        $this->dbforge->add_key('session_id');
        if (!$this->dbforge->create_table('lesson_plans', true)) {
            log_message('error', 'Could not create lesson_plans database table.');
            show_error('Lesson Plan storage could not be initialized.');
        }
    }
}
