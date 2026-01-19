<?php

namespace App\Controllers\User;

use App\Controllers\BaseController;
use App\Models\ProductModel;
use App\Models\CategoryModel;

class Home extends BaseController
{
    public function index()
    {
        $productModel  = new ProductModel();
        $categoryModel = new CategoryModel();

        // New products (last 1 hour)
        $newProducts = $productModel
            ->where('created_at >=', date('Y-m-d H:i:s', strtotime('-1 hour')))
            ->findAll();

        // Old products (after 1 hour)
        $allProducts = $productModel
            ->where('created_at <', date('Y-m-d H:i:s', strtotime('-1 hour')))
            ->findAll();

        // Home products (latest 6 for the home page)
        $homeProducts = $productModel
            ->orderBy('id', 'DESC')
            ->findAll(6);

        return view('user/home', [
            'title'       => 'Home',
            'categories'  => $categoryModel->findAll(), // ADMIN categories
            'newProducts' => $newProducts,
            'allProducts' => $allProducts,
            'homeProducts' => $homeProducts,
        ]);
    }
}
