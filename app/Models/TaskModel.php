<?php

namespace App\Models;

use CodeIgniter\Model;

class TaskModel extends Model
{
    protected $table = 'tasks';
    protected $primaryKey = 'id';
    protected $allowedFields = ['employee_id', 'title', 'description', 'status', 'due_date'];

    // Optional: auto timestamps
    protected $useTimestamps = false;
}
