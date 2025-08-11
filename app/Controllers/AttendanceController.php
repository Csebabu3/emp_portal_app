<?php
namespace App\Controllers;

use App\Models\AttendanceModel;
use CodeIgniter\Controller;

class AttendanceController extends Controller
{
    public function index()
    {
        $model = new AttendanceModel();
        $data['attendance'] = $model->findAll();
        return view('attendance/index', $data);
    }

    public function create()
    {
        return view('attendance/create');
    }

    public function store()
    {
        $model = new AttendanceModel();
        $data = [
            'employee_id' => $this->request->getPost('employee_id'),
            'date'        => $this->request->getPost('date'),
            'status'      => $this->request->getPost('status'),
            'check_in'    => $this->request->getPost('check_in'),
            'check_out'   => $this->request->getPost('check_out'),
        ];
        $model->insert($data);
        return redirect()->to('/attendance');
    }

    public function report()
    {
        $model = new AttendanceModel();
        $data['attendance'] = $model->orderBy('date', 'DESC')->findAll();
        return view('attendance/report', $data);
    }
}
