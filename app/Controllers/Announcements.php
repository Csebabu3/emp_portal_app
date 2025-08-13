<?php

namespace App\Controllers;

use App\Models\AnnouncementModel;

class Announcements extends BaseController
{
    public function index()
    {
        $model = new AnnouncementModel();
        $data['announcements'] = $model->orderBy('created_at', 'DESC')->findAll();
        return view('announcements/indexs', $data);
    }

    public function urgent()
    {
        $model = new AnnouncementModel();
        $data['announcements'] = $model->where('is_urgent', 1)
                                         ->orderBy('created_at', 'DESC')
                                         ->findAll();
        return view('announcements/urgent', $data);
    }

    public function view($id)
    {
        $model = new AnnouncementModel();
        $data['announcement'] = $model->find($id);

        if (!$data['announcement']) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Announcement not found');
        }

        return view('announcements/view', $data);
    }
}
