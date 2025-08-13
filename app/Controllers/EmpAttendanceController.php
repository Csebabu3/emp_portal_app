<?php

namespace App\Controllers;

use App\Models\EmpAttendanceModel;
use App\Models\EmpLeaveModel;
use CodeIgniter\Controller;

class EmpAttendanceController extends Controller
{
    public function attendance()
    {
        $attendanceModel = new EmpAttendanceModel();
        $employeeId = session()->get('employee_id');

        if (!$employeeId) {
            return redirect()->to('login')->with('error', 'Please log in to mark attendance');
        }

        $data['attendance'] = $attendanceModel
            ->where('employee_id', $employeeId)
            ->findAll();

        return view('employee/attendance', $data);
    }

    public function saveAttendance()
    {
        $employeeId = session()->get('employee_id');

        if (!$employeeId) {
            return redirect()->to('login')->with('error', 'You must be logged in as an employee.');
        }

        $attendanceModel = new EmpAttendanceModel();

        $data = [
            'employee_id' => $employeeId,
            'date'        => date('Y-m-d'),
            'status'      => $this->request->getPost('status'),
            'remarks'     => $this->request->getPost('remarks')
        ];

        if ($attendanceModel->save($data)) {
            return redirect()->to(site_url('employee/attendance'))
                             ->with('success', 'Attendance marked successfully');
        } else {
            return redirect()->back()->with('error', 'Failed to save attendance');
        }
    }

    public function leave()
    {
        $leaveModel = new EmpLeaveModel();
        $employeeId = session()->get('employee_id');

        if (!$employeeId) {
            return redirect()->to('login')->with('error', 'Please log in to apply for leave');
        }

        $data['leaves'] = $leaveModel
            ->where('employee_id', $employeeId)
            ->findAll();

        return view('employee/leave', $data);
    }

    public function applyLeave()
    {
        $employeeId = session()->get('employee_id');

        if (!$employeeId) {
            return redirect()->to('login')->with('error', 'You must be logged in as an employee.');
        }

        $leaveModel = new EmpLeaveModel();

        $data = [
            'employee_id' => $employeeId,
            'leave_type'  => $this->request->getPost('leave_type'),
            'start_date'  => $this->request->getPost('start_date'),
            'end_date'    => $this->request->getPost('end_date'),
            'reason'      => $this->request->getPost('reason'),
            'status'      => 'Pending'
        ];

        if ($leaveModel->save($data)) {
            return redirect()->to(site_url('employee/leave'))
                             ->with('success', 'Leave application submitted successfully');
        } else {
            return redirect()->back()->with('error', 'Failed to apply for leave');
        }
    }
}
