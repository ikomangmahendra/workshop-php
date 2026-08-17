<?php

namespace App\Controllers;

use App\Core\View;

class HomeController
{
    public function index(): void
    {
        echo View::render('home/index');
    }

    public function about(): void
    {
        echo View::render('home/about');
    }
}
