<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;

/**
 * Category Controller
 * Handles CRUD operations for product categories in admin panel
 */
class Category extends BaseController
{
    // Category model instance
    protected $categoryModel;

    /**
     * Constructor
     * Loads the CategoryModel
     */
    public function __construct()
    {
        $this->categoryModel = new CategoryModel();
    }

    /**
     * Show all categories
     */
    public function index()
    {
        // Fetch all categories from database
        $data['categories'] = $this->categoryModel->findAll();

        // Page title
        $data['title'] = 'Manage Categories';

        // Load categories listing view
        return view('admin/categories', $data);
    }
    
    /**
     * Show add category form
     */
    public function create()
    {
        // Page title
        $data['title'] = 'Add Category';

        // Load category form view
        return view('admin/category_form', $data);
    }

    /**
     * Store new category in database
     */
    public function store()
    {
        // Insert category name into database
        $this->categoryModel->insert([
            'name' => $this->request->getPost('name'),
        ]);

        // Redirect back with success message
        return redirect()->to('/admin/category')->with('success', 'Category added successfully.');
    }

    /**
     * Show edit category form
     */
    //id come from url and passed automatically to method
    public function edit($id)
    {
        // Page title
        $data['title'] = 'Edit Category';

        // Get category by ID
        $data['category'] = $this->categoryModel->find($id);

        // Load category form view
        return view('admin/category_form', $data);
    }

    /**
     * Update category data
     */
    public function update($id)
    {
        // Update category name by ID
        $this->categoryModel->update($id, [
            'name' => $this->request->getPost('name'),
        ]);

        // Redirect back with success message
        return redirect()->to('/admin/category')->with('success', 'Category updated successfully.');
    }

    /**
     * Delete category
     */
    public function delete($id)
    {
        // Delete category by ID
        $this->categoryModel->delete($id);

        // Redirect back with success message
        return redirect()->to('/admin/category')->with('success', 'Category deleted successfully.');
    }
}
