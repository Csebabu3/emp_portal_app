<?php

namespace App\Controllers;

class DashboardController extends BaseController
{
    public function admin()
    {
        return view('dashboard/admin');
    }

    public function employee()
    {
        return view('dashboard/employee');
    }
}
