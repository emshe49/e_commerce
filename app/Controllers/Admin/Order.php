<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OrderModel;

class Order extends BaseController
{
    protected $orderModel;

    public function __construct()
    {
        $this->orderModel = new OrderModel();
    }

    public function index()
    {
        // Use model's builder to join users table
        $builder = $this->orderModel->builder();
        $builder->select('orders.*, users.email AS user_email');
        $builder->join('users', 'users.id = orders.user_id', 'left');

        $orders = $builder->get()->getResultArray();

        return view('admin/orders', [
            'orders' => $orders,
            'title'  => 'All Orders'
        ]);
    }
    

    public function view($id)
    {
        $order = $this->orderModel->find($id);
        if (!$order) return redirect()->back()->with('error','Order not found');

        return view('admin/order_view', [
            'title' => 'Order #'.$id,
            'order' => $order
        ]);
    }

    public function updateStatus($id)
    {
        $status = $this->request->getPost('status');
        $this->orderModel->update($id, ['status'=>$status]);
        return redirect()->back()->with('success','Order status updated');
    }
}
