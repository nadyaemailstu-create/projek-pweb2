<?php

namespace App\Controllers;

class pages extends BaseController
{
    public function index()
    {
        echo view('layout/header');
        echo view(name: 'layout/home');
        echo view(name: 'layout/footer');
    }
}
