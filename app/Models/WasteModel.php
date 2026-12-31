<?php

namespace App\Models;

use CodeIgniter\Model;

class WasteModel extends Model
{
    protected $table = 'product_wastes';
    protected $primaryKey = 'id';
    protected $allowedFields = ['product_id', 'user_id', 'quantity', 'reason', 'unit_cost', 'loss_value', 'notes', 'waste_date'];
    protected $returnType = 'array';
    protected $useTimestamps = true;
}
