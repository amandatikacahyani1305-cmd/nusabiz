<?php

namespace App\Models;

use CodeIgniter\Model;

class TransactionModel extends Model
{
    protected $table = 'transactions';
    protected $primaryKey = 'id';
    protected $allowedFields = ['invoice_no', 'user_id', 'subtotal', 'discount', 'total', 'paid', 'change_amount', 'payment_method', 'created_at'];
    protected $returnType = 'array';
    protected $useTimestamps = false;
}
