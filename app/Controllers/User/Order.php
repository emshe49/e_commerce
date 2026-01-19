<?php
namespace App\Controllers\User;

use App\Controllers\BaseController;
use App\Models\OrderModel;
use App\Models\ProductModel;

class Order extends BaseController
{
    public function place()
    {
        $cart = session()->get('cart') ?? [];
        if(empty($cart)) return redirect()->back()->with('error', 'Cart is empty');

        $orderModel = new OrderModel();
        $productModel = new ProductModel();

        foreach($cart as $item){
            $product = $productModel->find($item['id']);

            $qty = $item['qty'] ?? 1;
            $price = $item['price'] ?? 0;

            // Handle uploaded screenshot if exists
            $screenshotPath = null;
            $file = $this->request->getFile('screenshot');
            if($file && $file->isValid()){
                $screenshotPath = $file->store('uploads/order_screenshots');
            }

            $orderModel->insert([
                'user_email'   => session()->get('email'),  // store email directly
                'product_id'   => $item['id'],
                'product_name' => $product['name'] ?? 'Product',
                'quantity'     => $qty,
                'total_price'  => $price * $qty,
                'payment_proof'=> $screenshotPath,
                'status'       => 'pending',
                'created_at'   => date('Y-m-d H:i:s')
            ]);
        }

        session()->remove('cart');

        // Return JSON response for real-time popup
        if($this->request->isAJAX()){
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Payment successful! Your order has been placed.'
            ]);
        }

        return redirect()->to('/user/home')->with('success','Order placed successfully!');
    }
}
