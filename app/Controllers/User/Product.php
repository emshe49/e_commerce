<?php
namespace App\Controllers\User;

use App\Controllers\BaseController;
use App\Models\ProductModel;

class Product extends BaseController
{
    public function index()
    {
        $model = new ProductModel();

        return view('user/all_products', [
            'title'    => 'All Products',
            'products' => $model->orderBy('id','DESC')->findAll()
        ]);
    }

    public function view($id)
    {
        $model = new ProductModel();
        $product = $model->find($id);

        if(!$product){
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('user/product_detail', [
            'title'   => $product['name'],
            'product' => $product
        ]);
    }
}
