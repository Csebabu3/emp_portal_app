<?php
namespace App\Controllers;

use App\Models\LeaveModel;

class LeaveController extends BaseController
{
    public function index()
    {
        $leaveModel = new LeaveModel();
        $data['leaves'] = $leaveModel->orderBy('created_at', 'DESC')->findAll();
        return view('leave/index', $data);
    }

    public function create()
    {
        return view('leave/create');
    }

    public function store()
    {
        $leaveModel = new LeaveModel();

        $data = [
            'employee_name' => $this->request->getPost('employee_name'),
            'leave_type'    => $this->request->getPost('leave_type'),
            'start_date'    => $this->request->getPost('start_date'),
            'end_date'      => $this->request->getPost('end_date'),
            'reason'        => $this->request->getPost('reason'),
            'status'        => 'Pending',
            'created_at'    => date('Y-m-d H:i:s')
        ];

        $leaveModel->insert($data);
        return redirect()->to('/leave')->with('success', 'Leave request submitted successfully.');
    }

    public function approve($id)
    {
        $leaveModel = new LeaveModel();
        $leaveModel->update($id, ['status' => 'Approved']);
        return redirect()->to('/leave')->with('success', 'Leave approved.');
    }

    public function reject($id)
    {
        $leaveModel = new LeaveModel();
        $leaveModel->update($id, ['status' => 'Rejected']);
        return redirect()->to('/leave')->with('success', 'Leave rejected.');
    }
}
