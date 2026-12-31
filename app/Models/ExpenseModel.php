<?php

namespace App\Models;

use CodeIgniter\Model;

class ExpenseModel extends Model
{
    protected $table = 'expenses';
    protected $primaryKey = 'id';
    protected $allowedFields = ['user_id', 'description', 'amount', 'expense_date'];
    protected $returnType = 'array';
    protected $useTimestamps = true;
}
