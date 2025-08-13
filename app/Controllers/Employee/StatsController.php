<?php

namespace App\Controllers\Employee;

use App\Controllers\BaseController;
use App\Models\StatsModel;

class StatsController extends BaseController
{
    public function index()
    {
        $employeeId = session()->get('employee_id'); // from login session

        $model = new StatsModel();

        $data['attendance']   = $model->getAttendanceStats($employeeId);
        $data['leaveBalance'] = $model->getLeaveBalance($employeeId);
        $data['payroll']      = $model->getPayrollSummary($employeeId);
        $data['projectTask']  = $model->getProjectTaskCount($employeeId);

        return view('employee/stats', $data);
    }
}
