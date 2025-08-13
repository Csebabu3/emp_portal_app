<?php

namespace App\Models;

use CodeIgniter\Model;

class StatsModel extends Model
{
    protected $db;

    public function __construct()
    {
        parent::__construct();
        $this->db = \Config\Database::connect();
    }

    public function getAttendanceStats($employeeId)
    {
        $currentMonth = date('m');
        $currentYear = date('Y');

        $presentDays = $this->db->table('employee_attendance')
            ->where('employee_id', $employeeId)
            ->where('status', 'Present')
            ->where('MONTH(date)', $currentMonth)
            ->where('YEAR(date)', $currentYear)
            ->countAllResults();

        $totalDays = $this->db->table('employee_attendance')
            ->where('employee_id', $employeeId)
            ->where('MONTH(date)', $currentMonth)
            ->where('YEAR(date)', $currentYear)
            ->countAllResults();

        return ['present' => $presentDays, 'total' => $totalDays];
    }

    public function getLeaveBalance($employeeId)
    {
        return $this->db->table('employee_leave_balance')
            ->where('employee_id', $employeeId)
            ->get()
            ->getResultArray();
    }

    public function getPayrollSummary($employeeId)
    {
        return $this->db->table('employee_payroll')
            ->where('employee_id', $employeeId)
            ->orderBy('credited_date', 'DESC')
            ->get()
            ->getRowArray();
    }

    public function getProjectTaskCount($employeeId)
    {
        $projects = $this->db->table('employee_projects')
            ->where('employee_id', $employeeId)
            ->countAllResults();

        $tasks = $this->db->table('employee_tasks')
            ->where('employee_id', $employeeId)
            ->countAllResults();

        return ['projects' => $projects, 'tasks' => $tasks];
    }
}
