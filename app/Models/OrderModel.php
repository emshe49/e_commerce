<?php

namespace App\Models;
use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table = 'orders';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'user_id',
        'product_name',
        'quantity',
        'total_price',
        'status',
        'created_at'
    ];

    public function getOrdersWithUsers()
    {
        return $this->select('orders.*, users.name')
                    ->join('users', 'users.id = orders.user_id')
                    ->orderBy('orders.id', 'DESC')
                    ->findAll();
    }
}
