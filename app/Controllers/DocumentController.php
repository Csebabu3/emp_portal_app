<?php

namespace App\Controllers;

use App\Models\DocumentModel;
use CodeIgniter\Controller;

class DocumentController extends Controller
{
    public function index()
    {
        $model = new DocumentModel();
        $data['documents'] = $model->orderBy('id', 'DESC')->findAll();
        return view('documents/index', $data);
    }

    public function upload()
    {
        helper(['form', 'url']);

        if ($this->request->getMethod() === 'post') {
            $file = $this->request->getFile('document');

            if ($file->isValid() && !$file->hasMoved()) {
                $newName = $file->getRandomName();
                $file->move(FCPATH . 'uploads/documents', $newName);

                $model = new DocumentModel();
                $model->insert([
                    'employee_id' => $this->request->getPost('employee_id'),
                    'title' => $this->request->getPost('title'),
                    'file_path' => 'uploads/documents/' . $newName
                ]);

                return redirect()->to('/documents');
            }
        }

        return view('documents/upload');
    }
}
