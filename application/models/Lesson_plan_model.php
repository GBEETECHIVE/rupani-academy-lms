<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Lesson_plan_model extends CI_Model
{
    private $table = 'lesson_plans';

    public function getOwnPlans($teacherID, $branchID, $sessionID)
    {
        return $this->db
            ->select('lesson_plans.*, class.name AS class_name, COALESCE(subject.name, lesson_plans.subject_name) AS subject_name')
            ->from($this->table)
            ->join('class', 'class.id = lesson_plans.class_id', 'left')
            ->join('subject', 'subject.id = lesson_plans.subject_id', 'left')
            ->where('lesson_plans.teacher_id', $teacherID)
            ->where('lesson_plans.branch_id', $branchID)
            ->where('lesson_plans.session_id', $sessionID)
            ->order_by('lesson_plans.created_at', 'desc')
            ->get()
            ->result();
    }

    public function getOwnPlan($id, $teacherID, $branchID, $sessionID)
    {
        return $this->db
            ->where('id', $id)
            ->where('teacher_id', $teacherID)
            ->where('branch_id', $branchID)
            ->where('session_id', $sessionID)
            ->get($this->table)
            ->row();
    }

    public function isClassInBranch($classID, $branchID)
    {
        return $this->db
            ->where('id', $classID)
            ->where('branch_id', $branchID)
            ->count_all_results('class') > 0;
    }

    public function getClassOptions($branchID)
    {
        $options = array('' => translate('select'));
        $classes = $this->db
            ->select('id, name')
            ->where('branch_id', $branchID)
            ->order_by('name', 'asc')
            ->get('class')
            ->result_array();
        foreach ($classes as $class) {
            $options[$class['id']] = $class['name'];
        }
        return $options;
    }

    public function getSubjectsForClass($classID, $branchID, $sessionID)
    {
        $this->db->select('subject_assign.subject_id AS id, subject.name');
        $this->db->from('subject_assign');
        $this->db->join('subject', 'subject.id = subject_assign.subject_id', 'inner');
        $this->db->where('subject_assign.class_id', $classID);
        $this->db->where('subject_assign.branch_id', $branchID);
        $this->db->where('subject_assign.session_id', $sessionID);

        return $this->db
            ->group_by(array('subject_assign.subject_id', 'subject.name'))
            ->order_by('subject.name', 'asc')
            ->get()
            ->result_array();
    }

    public function createPlan($data)
    {
        return $this->db->insert($this->table, $data) ? $this->db->insert_id() : false;
    }

    public function updatePlan($id, $teacherID, $branchID, $sessionID, $data)
    {
        $this->db->where('id', $id)
            ->where('teacher_id', $teacherID)
            ->where('branch_id', $branchID)
            ->where('session_id', $sessionID);
        return $this->db->update($this->table, $data);
    }

    public function deletePlan($id, $teacherID, $branchID, $sessionID)
    {
        $this->db->where('id', $id)
            ->where('teacher_id', $teacherID)
            ->where('branch_id', $branchID)
            ->where('session_id', $sessionID);
        return $this->db->delete($this->table);
    }
}
