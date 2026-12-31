<?php

namespace App\Controllers;

use App\Services\BusinessService;
use Config\Database;

class Dashboard extends BaseController
{
    public function index()
    {
        $service = new BusinessService();
        $db = Database::connect();
        $recent = $db->table('transactions t')
            ->select('t.*, u.name AS cashier')
            ->join('users u', 'u.id=t.user_id')
            ->orderBy('t.id', 'DESC')->limit(7)->get()->getResultArray();

        return view('dashboard/index', [
            'title' => 'Dashboard',
            'summary' => $service->dashboardSummary(),
            'insights' => $service->insights(),
            'recent' => $recent,
        ]);
    }
}
