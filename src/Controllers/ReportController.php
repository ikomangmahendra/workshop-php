<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\View;
use App\Database\Connection;
use App\Repositories\ReportRepository;

class ReportController
{
    private ReportRepository $reports;

    public function __construct()
    {
        $this->reports = new ReportRepository(Connection::get());
    }

    public function index(): void
    {
        if (!Auth::requireRole('admin')) {
            return;
        }

        echo View::render('reports/index', [
            'totals' => $this->reports->totals(),
            'salesByDay' => $this->reports->salesByDay(),
            'topProducts' => $this->reports->topProducts(),
        ]);
    }
}
