<?php

namespace App\Models;

use CodeIgniter\Model;

class EmpLeaveModel extends Model
{
    protected $table = 'emp_leave';
    protected $primaryKey = 'id';
    protected $allowedFields = ['employee_id', 'leave_type', 'start_date', 'end_date', 'reason', 'status'];

    public function getLeavesByEmployee($employeeId)
    {
        return $this->where('employee_id', $employeeId)
                    ->orderBy('id', 'DESC')
                    ->findAll();
    }
}
