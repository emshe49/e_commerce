<?php
namespace App\Controllers\User;

use App\Controllers\BaseController;
use App\Models\ProductModel;

class Cart extends BaseController
{
    public function index()
    {
        return view('user/cart', [
            'title' => 'My Cart',
            'cart'  => session()->get('cart') ?? []
        ]);
    }

    public function add()
{
    $id = $this->request->getPost('product_id');
    $model = new ProductModel();
    $product = $model->find($id);

    if(!$product) return redirect()->back();

    $cart = session()->get('cart') ?? [];

    // Ensure qty exists for all cart items
    if(isset($cart[$id])){
        $cart[$id]['qty'] = isset($cart[$id]['qty']) ? $cart[$id]['qty'] + 1 : 1;
    } else {
        $cart[$id] = [
            'id'    => $product['id'],
            'name'  => $product['name'],
            'price' => $product['price'],
            'image' => $product['image'],
            'qty'   => 1   // <-- important
        ];
    }

    session()->set('cart', $cart);
    return redirect()->to('/user/cart');
}


    public function remove($id)
    {
        $cart = session()->get('cart');
        unset($cart[$id]);
        session()->set('cart', $cart);

        return redirect()->back();
    }
}
