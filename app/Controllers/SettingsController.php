<?php

namespace App\Controllers;

use App\Models\AdminModel;
use App\Models\SystemSettingsModel;
use CodeIgniter\Controller;

class SettingsController extends BaseController
{
    public function index()
    {
        return view('settings/index');
    }

    public function profile()
    {
        $adminModel = new AdminModel();
        $admin = $adminModel->find(1); // Example: single admin

        if ($this->request->getMethod() === 'post') {
            $data = [
                'name'  => $this->request->getPost('name'),
                'email' => $this->request->getPost('email'),
            ];

            if ($file = $this->request->getFile('profile_image')) {
                if ($file->isValid() && !$file->hasMoved()) {
                    $newName = $file->getRandomName();
                    $file->move('uploads/profile', $newName);
                    $data['profile_image'] = $newName;
                }
            }

            $adminModel->update(1, $data);
            return redirect()->to('/settings/profile')->with('success', 'Profile updated successfully');
        }

        return view('settings/profile', ['admin' => $admin]);
    }

    public function changePassword()
    {
        $adminModel = new AdminModel();
        $admin = $adminModel->find(1);

        if ($this->request->getMethod() === 'post') {
            $oldPassword = $this->request->getPost('old_password');
            $newPassword = $this->request->getPost('new_password');

            if (!password_verify($oldPassword, $admin['password'])) {
                return redirect()->back()->with('error', 'Old password is incorrect');
            }

            $adminModel->update(1, [
                'password' => password_hash($newPassword, PASSWORD_DEFAULT)
            ]);

            return redirect()->to('/settings/change-password')->with('success', 'Password changed successfully');
        }

        return view('settings/change_password');
    }

    public function system()
    {
        $settingsModel = new SystemSettingsModel();
        $settings = $settingsModel->first();

        if ($this->request->getMethod() === 'post') {
            $data = [
                'company_name'    => $this->request->getPost('company_name'),
                'company_email'   => $this->request->getPost('company_email'),
                'company_phone'   => $this->request->getPost('company_phone'),
                'company_address' => $this->request->getPost('company_address'),
                'theme'           => $this->request->getPost('theme'),
            ];

            if ($file = $this->request->getFile('logo')) {
                if ($file->isValid() && !$file->hasMoved()) {
                    $newName = $file->getRandomName();
                    $file->move('uploads/logo', $newName);
                    $data['logo'] = $newName;
                }
            }

            $settingsModel->update(1, $data);
            return redirect()->to('/settings/system')->with('success', 'System settings updated');
        }

        return view('settings/system', ['settings' => $settings]);
    }
}
