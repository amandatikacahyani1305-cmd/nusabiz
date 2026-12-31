<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table = 'products';
    protected $primaryKey = 'id';
    protected $allowedFields = ['sku', 'name', 'category', 'unit', 'cost_price', 'selling_price', 'stock', 'min_stock', 'is_active','image'];
    protected $returnType = 'array';
    protected $useTimestamps = true;


}
