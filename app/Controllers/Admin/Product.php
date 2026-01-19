<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProductModel;
use App\Models\CategoryModel;

class Product extends BaseController
{
    // PRODUCT LIST
    public function index()
    {
        $productModel = new ProductModel();
       //show me page admin/products
        return view('admin/products', [
            'title'    => 'Products',
            'products' => $productModel->getProductsWithCategory()
        ]);
    }

    // SHOW ADD FORM
    public function create()
    {
        $categoryModel = new CategoryModel();

        return view('admin/product_form', [
            'title'      => 'Add Product',
            'categories' => $categoryModel->findAll()
        ]);
    }

    // STORE PRODUCT
    public function store()
    {
        $productModel = new ProductModel();

        $image = $this->request->getFile('image');
        $newName = null;

        if ($image && $image->isValid() && !$image->hasMoved()) {
            $newName = $image->getRandomName();
            $image->move(FCPATH . 'uploads', $newName);
        }

        $productModel->save([
            'category_id' => $this->request->getPost('category_id'),
            'name'        => $this->request->getPost('name'),
            'price'       => $this->request->getPost('price'),
            'stock'       => $this->request->getPost('stock'),
            'image'       => $newName
        ]);
        // when i click add product redirect back to product list
        return redirect()->to(site_url('admin/product'))
            ->with('success', 'Product added successfully');
    }

    // EDIT FORM
    public function edit($id)
    {
        $productModel  = new ProductModel();
        $categoryModel = new CategoryModel();

        return view('admin/product_form', [
            'title'      => 'Edit Product',
            'product'    => $productModel->find($id),
            'categories' => $categoryModel->findAll()
        ]);
    }

    // UPDATE PRODUCT
    public function update($id)
    {
        $productModel = new ProductModel();
        $product = $productModel->find($id);

        $image = $this->request->getFile('image');
        $newName = $product['image'];

        if ($image && $image->isValid() && !$image->hasMoved()) {
            if ($product['image'] && file_exists(FCPATH . 'uploads/' . $product['image'])) {
                unlink(FCPATH . 'uploads/' . $product['image']);
            }

            $newName = $image->getRandomName();
            $image->move(FCPATH . 'uploads', $newName);
        }

        $productModel->update($id, [
            'category_id' => $this->request->getPost('category_id'),
            'name'        => $this->request->getPost('name'),
            'price'       => $this->request->getPost('price'),
            'stock'       => $this->request->getPost('stock'),
            'image'       => $newName
        ]);

        return redirect()->to(site_url('admin/product'))
            ->with('success', 'Product updated successfully');
    }

    // DELETE PRODUCT
    public function delete($id)
    {
        $productModel = new ProductModel();
        $product = $productModel->find($id);

        if ($product['image'] && file_exists(FCPATH . 'uploads/' . $product['image'])) {
            unlink(FCPATH . 'uploads/' . $product['image']);
        }

        $productModel->delete($id);

        return redirect()->to(site_url('admin/product'))
            ->with('success', 'Product deleted successfully');
    }
}
