<?php
namespace App\Controllers\User;

use App\Controllers\BaseController;
use App\Models\ProductModel;
use App\Models\OrderModel;
use App\Models\UserModel;

class Checkout extends BaseController
{
    public function index()
    {
        $userId = session()->get('user_id');
        if (!$userId) return redirect()->to('/login');

        $userModel = new UserModel();
        $user = $userModel->find($userId);

        $cart = session()->get('cart') ?? [];

        return view('user/checkout', [
            'title' => 'Checkout',
            'cart'  => $cart,
            'user'  => $user
        ]);
    }

    public function place_order()
    {
        $userId = session()->get('user_id');
        if (!$userId) return redirect()->to('/login');

        $cart = session()->get('cart') ?? [];
        if (empty($cart)) return redirect()->back()->with('error', 'Cart is empty!');

        $email   = $this->request->getPost('email');
        $address = $this->request->getPost('address');
        $payment = $this->request->getPost('payment_method');

        // Handle optional transaction screenshot
        $file = $this->request->getFile('transaction_screenshot');
        $screenshotPath = null;
        if($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(WRITEPATH.'uploads', $newName);
            $screenshotPath = $newName;
        }

        $orderModel = new OrderModel();

        foreach ($cart as $item) {
            $orderModel->insert([
                'user_id'        => $userId,
                'product_id'     => $item['id'],
                'total_price'    => ($item['price'] ?? 0) * ($item['qty'] ?? 1),
                'status'         => 'pending',
                'email'          => $email,
                'address'        => $address,
                'payment_method' => $payment,
                'transaction_screenshot' => $screenshotPath,
                'created_at'     => date('Y-m-d H:i:s')
            ]);
        }

        session()->remove('cart');

        // Return to checkout page with success flash
        return redirect()->to('/user/checkout')->with('success', 'Payment successful! Your order has been placed.');
    }
}
