<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Myp_progress_report extends Admin_Controller
{
    private $studentContext;

    public function __construct()
    {
        parent::__construct();
        $this->load->model('myp_progress_report_model');
        if (is_student_loggedin() || is_parent_loggedin()) {
            $this->load->model('userrole_model');
            $this->studentContext = $this->userrole_model->getStudentDetails();
            if (empty($this->studentContext)) {
                access_denied();
            }
        } elseif (!get_permission('myp_progress_report', 'is_view')) {
            access_denied();
        }
    }

    public function index()
    {
        $this->create();
    }

    public function create()
    {
        $this->data['stu'] = $this->studentContext ?: array();
        $this->data['myp_classes'] = $this->myp_progress_report_model->getClasses(
            $this->getReportBranchID(),
            $this->getReportTeacherID(),
            $this->getReportStudentID()
        );
        $this->data['myp_endpoints'] = array(
            'sections' => base_url('myp_progress_report/get_sections'),
            'students' => base_url('myp_progress_report/get_students'),
            'student_details' => base_url('myp_progress_report/get_student_details'),
        );
        $this->data['myp_generate_report_url'] = base_url('myp_progress_report/generate_report');
        $this->data['title'] = 'MYP Progress Report';
        $this->data['main_menu'] = 'myp_progress_report';
        $this->data['sub_page'] = 'MYP_Progress_Report/myp_progress_report';
        $this->load->view('layout/index', $this->data);
    }

    public function generate_report()
    {
        $this->data['title'] = 'Generated MYP Progress Report';
        $this->data['main_menu'] = 'myp_progress_report';
        $this->data['sub_page'] = 'MYP_Progress_Report/generate_report';
        $this->data['myp_create_report_url'] = base_url('myp_progress_report/create');
        $this->load->view('layout/index', $this->data);
    }

    public function get_sections()
    {
        $classID = (int) $this->input->get('class_id');
        if ($classID < 1) {
            return $this->respondJson(array());
        }
        return $this->respondJson($this->myp_progress_report_model->getSections(
            $classID,
            $this->getReportBranchID(),
            $this->getReportTeacherID(),
            $this->getReportStudentID()
        ));
    }

    public function get_students()
    {
        $classID = (int) $this->input->get('class_id');
        $sectionID = (int) $this->input->get('section_id');
        if ($classID < 1 || $sectionID < 1) {
            return $this->respondJson(array());
        }
        return $this->respondJson($this->myp_progress_report_model->getStudents(
            $classID,
            $sectionID,
            $this->getReportBranchID(),
            $this->getReportTeacherID(),
            $this->getReportStudentID()
        ));
    }

    public function get_student_details()
    {
        $studentID = (int) $this->input->get('student_id');
        $classID = (int) $this->input->get('class_id');
        $sectionID = (int) $this->input->get('section_id');
        if ($studentID < 1 || $classID < 1 || $sectionID < 1) {
            return $this->respondJson(array('error' => 'Select a class, section, and student.'));
        }
        $details = $this->myp_progress_report_model->getStudentDetails(
            $studentID,
            $classID,
            $sectionID,
            $this->getReportBranchID(),
            $this->getReportTeacherID()
        );
        if (empty($details)) {
            return $this->respondJson(array('error' => 'The selected student is not enrolled in this class and section.'));
        }
        return $this->respondJson($details);
    }

    public function saved_reports()
    {
        $this->data['title'] = 'Saved MYP Progress Reports';
        $this->data['main_menu'] = 'myp_progress_report';
        $this->data['sub_page'] = 'MYP_Progress_Report/myp_saved_reports';
        $this->load->view('layout/index', $this->data);
    }

    private function getReportBranchID()
    {
        if (!empty($this->studentContext['branch_id'])) {
            return $this->studentContext['branch_id'];
        }
        return get_loggedin_branch_id();
    }

    private function getReportTeacherID()
    {
        return is_teacher_loggedin() ? get_loggedin_user_id() : null;
    }

    private function getReportStudentID()
    {
        return !empty($this->studentContext['student_id']) ? $this->studentContext['student_id'] : null;
    }

    private function respondJson($data, $status = 200)
    {
        $this->output
            ->set_status_header($status)
            ->set_content_type('application/json', 'utf-8')
            ->set_output(json_encode($data));
    }
}
