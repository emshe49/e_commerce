<?php

namespace App\Controllers\User;

use App\Controllers\BaseController;
use App\Models\ProductModel;
use App\Models\CategoryModel;

class Search extends BaseController
{
    public function index()
    {
        $q = $this->request->getGet('q');

        $productModel  = new ProductModel();
        $categoryModel = new CategoryModel();

        $products = $productModel
            ->like('name', $q)
            ->findAll();

        return view('user/search', [
            'title' => 'Search Results',
            'products' => $products,
            'query' => $q
        ]);
    }
}
