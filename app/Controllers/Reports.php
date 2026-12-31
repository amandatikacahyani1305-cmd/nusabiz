<?php

namespace App\Controllers;

use Config\Database;

class Reports extends BaseController
{
    public function index()
    {
        $start = $this->request->getGet('start') ?: date('Y-m-01');
        $end = $this->request->getGet('end') ?: date('Y-m-d');
        $db = Database::connect();

        $rows = $db->query(
            'SELECT t.*, u.name AS cashier FROM transactions t JOIN users u ON u.id=t.user_id
             WHERE DATE(t.created_at) BETWEEN ? AND ? ORDER BY t.created_at DESC',
            [$start, $end]
        )->getResultArray();

        $summary = $db->query(
            'SELECT COALESCE(SUM(total),0) AS sales, COUNT(*) AS trx FROM transactions
             WHERE DATE(created_at) BETWEEN ? AND ?',
            [$start, $end]
        )->getRowArray();

        $gross = $db->query(
            'SELECT COALESCE(SUM(ti.quantity*(ti.unit_price-ti.unit_cost)),0) AS gross
             FROM transaction_items ti JOIN transactions t ON t.id=ti.transaction_id
             WHERE DATE(t.created_at) BETWEEN ? AND ?',
            [$start, $end]
        )->getRowArray();

        $expenses = $db->table('expenses')->selectSum('amount', 'total')
            ->where('expense_date >=', $start)->where('expense_date <=', $end)->get()->getRowArray();

        return view('reports/index', [
            'title' => 'Laporan',
            'rows' => $rows,
            'start' => $start,
            'end' => $end,
            'summary' => $summary,
            'gross' => (int) ($gross['gross'] ?? 0),
            'expenses' => (int) ($expenses['total'] ?? 0),
        ]);
    }
}
