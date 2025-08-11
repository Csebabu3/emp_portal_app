<?php

namespace App\Controllers;

use App\Models\PayrollModel;
use CodeIgniter\Controller;

class PayrollController extends Controller
{
    public function index()
    {
        $model = new PayrollModel();
        $data['payrolls'] = $model->orderBy('id', 'DESC')->findAll();
        return view('payroll/index', $data);
    }

    public function create()
    {
        helper(['form']);

        if ($this->request->getMethod() === 'post') {
            $basic = (float) $this->request->getPost('basic_salary');
            $allowances = (float) $this->request->getPost('allowances');
            $deductions = (float) $this->request->getPost('deductions');

            $model = new PayrollModel();
            $model->insert([
                'employee_id' => $this->request->getPost('employee_id'),
                'month_year' => $this->request->getPost('month_year'),
                'basic_salary' => $basic,
                'allowances' => $allowances,
                'deductions' => $deductions,
                'net_salary' => $basic + $allowances - $deductions
            ]);

            return redirect()->to('/payroll');
        }

        return view('payroll/create');
    }
}
