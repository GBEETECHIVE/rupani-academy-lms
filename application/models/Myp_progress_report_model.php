<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Myp_progress_report_model extends MY_Model
{
    private function applyBranchScope($branchID)
    {
        if (!empty($branchID)) {
            $this->db->where('c.branch_id', (int) $branchID);
        }
    }

    private function applyTeacherScope($teacherID)
    {
        if (!empty($teacherID)) {
            $this->db->where('ta.teacher_id', (int) $teacherID);
            $this->db->where('ta.session_id', get_session_id());
        }
    }

    public function getClasses($branchID = '', $teacherID = null, $studentID = null)
    {
        $this->db->distinct();
        $this->db->select('c.id, c.name');
        $this->db->from('class as c');
        $this->db->join('sections_allocation as sa', 'sa.class_id = c.id', 'inner');
        if (!empty($teacherID)) {
            $this->db->join(
                'teacher_allocation as ta',
                'ta.class_id = c.id AND ta.section_id = sa.section_id AND ta.branch_id = c.branch_id',
                'inner'
            );
            $this->applyTeacherScope($teacherID);
        }
        if (!empty($studentID)) {
            $this->db->join(
                'enroll as e',
                'e.class_id = c.id AND e.branch_id = c.branch_id AND e.session_id = ' . (int) get_session_id(),
                'inner',
                false
            );
            $this->db->where('e.student_id', (int) $studentID);
        }
        $this->applyBranchScope($branchID);
        $this->db->order_by('c.name', 'ASC');
        return $this->db->get()->result_array();
    }

    public function getSections($classID, $branchID = '', $teacherID = null, $studentID = null)
    {
        $this->db->distinct();
        $this->db->select('s.id, s.name');
        $this->db->from('sections_allocation as sa');
        $this->db->join('class as c', 'c.id = sa.class_id', 'inner');
        $this->db->join('section as s', 's.id = sa.section_id', 'inner');
        if (!empty($teacherID)) {
            $this->db->join(
                'teacher_allocation as ta',
                'ta.class_id = sa.class_id AND ta.section_id = sa.section_id AND ta.branch_id = c.branch_id',
                'inner'
            );
            $this->applyTeacherScope($teacherID);
        }
        if (!empty($studentID)) {
            $this->db->join(
                'enroll as e',
                'e.class_id = sa.class_id AND e.section_id = sa.section_id AND e.branch_id = c.branch_id AND e.session_id = ' . (int) get_session_id(),
                'inner',
                false
            );
            $this->db->where('e.student_id', (int) $studentID);
        }
        $this->db->where('sa.class_id', (int) $classID);
        $this->applyBranchScope($branchID);
        $this->db->order_by('s.name', 'ASC');
        return $this->db->get()->result_array();
    }

    public function getStudents($classID, $sectionID, $branchID = '', $teacherID = null, $studentID = null)
    {
        $this->db->distinct();
        $this->db->select("s.id, s.first_name, s.last_name, s.register_no, CONCAT_WS(' ', s.first_name, s.last_name) as fullname", false);
        $this->db->from('enroll as e');
        $this->db->join('student as s', 's.id = e.student_id', 'inner');
        $this->db->join('class as c', 'c.id = e.class_id AND c.branch_id = e.branch_id', 'inner');
        if (!empty($teacherID)) {
            $this->db->join(
                'teacher_allocation as ta',
                'ta.class_id = e.class_id AND ta.section_id = e.section_id AND ta.branch_id = e.branch_id',
                'inner'
            );
            $this->applyTeacherScope($teacherID);
        }
        $this->db->where('e.class_id', (int) $classID);
        $this->db->where('e.section_id', (int) $sectionID);
        $this->db->where('e.session_id', get_session_id());
        if (!empty($studentID)) {
            $this->db->where('e.student_id', (int) $studentID);
        }
        $this->applyBranchScope($branchID);
        $this->db->order_by('s.first_name', 'ASC');
        $this->db->order_by('s.last_name', 'ASC');
        return $this->db->get()->result_array();
    }

    public function getStudentDetails($studentID, $classID, $sectionID, $branchID = '', $teacherID = null)
    {
        $this->db->select(
            'e.id as enroll_id, e.student_id, e.class_id, e.section_id, e.branch_id, e.roll, ' .
            's.first_name, s.last_name, s.register_no, s.birthday, s.admission_date, ' .
            'c.name as class_name, se.name as section_name, b.school_name'
        );
        $this->db->from('enroll as e');
        $this->db->join('student as s', 's.id = e.student_id', 'inner');
        $this->db->join('class as c', 'c.id = e.class_id AND c.branch_id = e.branch_id', 'inner');
        $this->db->join('section as se', 'se.id = e.section_id', 'inner');
        $this->db->join('branch as b', 'b.id = e.branch_id', 'left');
        if (!empty($teacherID)) {
            $this->db->join(
                'teacher_allocation as ta',
                'ta.class_id = e.class_id AND ta.section_id = e.section_id AND ta.branch_id = e.branch_id',
                'inner'
            );
            $this->applyTeacherScope($teacherID);
        }
        $this->db->where('e.student_id', (int) $studentID);
        $this->db->where('e.class_id', (int) $classID);
        $this->db->where('e.section_id', (int) $sectionID);
        $this->db->where('e.session_id', get_session_id());
        $this->applyBranchScope($branchID);
        $student = $this->db->get()->row_array();
        if (empty($student)) {
            return array();
        }

        $attendance = $this->db->select(
            "COUNT(DISTINCT CASE WHEN status != 'H' THEN DATE(date) END) as working_days, " .
            "SUM(CASE WHEN status = 'P' THEN 1 ELSE 0 END) as present, " .
            "SUM(CASE WHEN status = 'A' THEN 1 ELSE 0 END) as absent, " .
            "SUM(CASE WHEN status = 'L' THEN 1 ELSE 0 END) as late, " .
            "SUM(CASE WHEN status = 'HD' THEN 1 ELSE 0 END) as half_day",
            false
        )->where('enroll_id', (int) $student['enroll_id'])
            ->get('student_attendance')
            ->row_array();

        $leave = $this->db->select_sum('leave_days')
            ->where('user_id', (int) $studentID)
            ->where('role_id', 7)
            ->where('session_id', get_session_id())
            ->where('status', 2)
            ->get('leave_application')
            ->row_array();

        $teachers = $this->db->select('staff.name')
            ->from('teacher_allocation as ta')
            ->join('staff', 'staff.id = ta.teacher_id', 'inner')
            ->where('ta.class_id', (int) $classID)
            ->where('ta.section_id', (int) $sectionID)
            ->where('ta.branch_id', (int) $student['branch_id'])
            ->where('ta.session_id', get_session_id())
            ->order_by('ta.id', 'ASC')
            ->get()
            ->result_array();

        $teacherNames = array();
        foreach ($teachers as $teacher) {
            if (!empty($teacher['name']) && !in_array($teacher['name'], $teacherNames, true)) {
                $teacherNames[] = $teacher['name'];
            }
        }

        return array_merge($student, array(
            'fullname' => trim($student['first_name'] . ' ' . $student['last_name']),
            'teacher_name' => implode(', ', $teacherNames),
            'attendance' => array(
                'days' => (int) $attendance['working_days'],
                'present' => (int) $attendance['present'],
                'absent' => (int) $attendance['absent'],
                'late' => (int) $attendance['late'],
                'half_day' => (int) $attendance['half_day'],
                'leave' => (int) $leave['leave_days'],
            ),
        ));
    }
}
