<?php

namespace App\Models;

use CodeIgniter\Model;

class EmpAttendanceModel extends Model
{
    protected $table = 'emp_attendance';
    protected $primaryKey = 'id';
    protected $allowedFields = ['employee_id', 'date', 'status', 'remarks'];

    public function getAttendanceByEmployee($employeeId)
    {
        return $this->where('employee_id', $employeeId)
                    ->orderBy('date', 'DESC')
                    ->findAll();
    }
}
