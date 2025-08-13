<?php
namespace App\Models;

use CodeIgniter\Model;

class EmployeesSlipModel extends Model
{
    protected $table = 'employees_slip';
    protected $primaryKey = 'id';
    protected $allowedFields = ['name', 'email', 'position', 'department'];
}
