<?php

namespace App\Models;
use CodeIgniter\Model;

class SalarySlipModel extends Model
{
    protected $table = 'employees_slip';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'employee_name', 'designation', 'basic_salary', 'hra', 
        'allowances', 'tax_deductions', 'net_salary', 'month', 'year'
    ];
}
