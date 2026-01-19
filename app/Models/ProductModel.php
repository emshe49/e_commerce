<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table = 'products';
    protected $primaryKey = 'id';
    protected $allowedFields = ['category_id', 'name', 'price', 'stock', 'image'];
    // protected $useTimestamps = true;

    public function getProductsWithCategory()
    {
        return $this->select('products.*, categories.name as category')
                    ->join('categories', 'categories.id = products.category_id')
                    ->orderBy('products.id', 'DESC')
                    ->findAll();
    }
}
