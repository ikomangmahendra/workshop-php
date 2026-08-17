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

    // TODO: index(): void - guard with Auth::requireRole('admin'), render reports/index
}
