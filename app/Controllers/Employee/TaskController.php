<?php

namespace App\Controllers\Employee;

use App\Controllers\BaseController;
use App\Models\TaskModel;

class TaskController extends BaseController
{
    public function index()
    {
        $taskModel = new TaskModel();
        $data['tasks'] = $taskModel->where('employee_id', session()->get('employee_id'))->findAll();
        return view('employee/tasks/index', $data);
    }

    public function create()
    {
        return view('employee/tasks/create');
    }

    public function store()
    {
        $taskModel = new TaskModel();
        $taskModel->save([
            'employee_id' => session()->get('employee_id'),
            'title'       => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'status'      => 'pending',
            'due_date'    => $this->request->getPost('due_date'),
        ]);
        return redirect()->to('/employee/tasks')->with('success', 'Task created successfully.');
    }

    public function edit($id)
    {
        $taskModel = new TaskModel();
        $data['task'] = $taskModel->find($id);
        return view('employee/tasks/edit', $data);
    }

    public function update($id)
    {
        $taskModel = new TaskModel();
        $taskModel->update($id, [
            'title'       => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'status'      => $this->request->getPost('status'),
            'due_date'    => $this->request->getPost('due_date'),
        ]);
        return redirect()->to('/employee/tasks')->with('success', 'Task updated successfully.');
    }

    public function delete($id)
    {
        $taskModel = new TaskModel();
        $taskModel->delete($id);
        return redirect()->to('/employee/tasks')->with('success', 'Task deleted successfully.');
    }

    public function markComplete($id)
    {
        $taskModel = new TaskModel();
        $taskModel->update($id, ['status' => 'completed']);
        return redirect()->to('/employee/tasks')->with('success', 'Task marked as completed.');
    }
}
