<?php

namespace App\Controllers;
use App\Models\EmployeeModel;
use CodeIgniter\Controller;

class EmployeeController extends BaseController
{
    public function index()
    {
        $employeeModel = new EmployeeModel();
        $data['employees'] = $employeeModel->findAll();
        return view('employees/index', $data);
    }

    public function create()
    {
        $employeeModel = new EmployeeModel();

        $employeeModel->save([
            'name'       => $this->request->getPost('name'),
            'email'      => $this->request->getPost('email'),
            'department' => $this->request->getPost('department'),
            'role'       => $this->request->getPost('role'),
        ]);

        return redirect()->to('/employees')->with('success', 'Employee added successfully!');
    }

    public function update($id)
    {
        $employeeModel = new EmployeeModel();

        $employeeModel->update($id, [
            'name'       => $this->request->getPost('name'),
            'email'      => $this->request->getPost('email'),
            'department' => $this->request->getPost('department'),
            'role'       => $this->request->getPost('role'),
        ]);

        return redirect()->to('/employees')->with('success', 'Employee updated successfully!');
    }

    public function delete($id)
    {
        $employeeModel = new EmployeeModel();
        $employeeModel->delete($id);

        return redirect()->to('/employees')->with('success', 'Employee deleted successfully!');
    }
}
