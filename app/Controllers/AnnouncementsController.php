<?php

namespace App\Controllers;

class AnnouncementsController extends BaseController
{
    public function index()
    {
        return view('announcements/index'); // Looks for app/Views/announcements.php
    }
}
