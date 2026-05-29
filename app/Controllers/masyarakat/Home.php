<?php

namespace App\Controllers\masyarakat;

use App\Controllers\BaseController;

class Home extends BaseController
{
    public function index()
    {
        return view('masyarakat/home');
    }
}