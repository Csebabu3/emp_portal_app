<?php

namespace App\Controllers;

class AnnouncementsController extends BaseController
{
    public function index(): string
    {
        return view('announcements/creates');
    }
    
}
