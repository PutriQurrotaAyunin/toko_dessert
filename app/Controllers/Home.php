<?php

namespace App\Controllers;

use App\Models\ProductModel;

class Home extends BaseController
{
    protected $productModel;

    public function __construct()
    {
        $this->productModel = new ProductModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Sweet Delights - Toko Dessert Pink Lucu',
            'products' => $this->productModel->getProducts(),
            'featured' => $this->productModel->getFeaturedProducts()
        ];
        
        return view('home', $data);
    }

   public function products($category = null)
{
    $data = [
        'title' => 'Produk Kami - Sweet Delights',
        'products' => $category ? 
            $this->productModel->getProductsByCategory($category) : 
            $this->productModel->getProducts(),
        'categories' => $this->productModel->getCategories(),
        'category' => $category
    ];

    return view('products', $data);
}

    public function detail($id)
    {
        $product = $this->productModel->getProduct($id);
        
        if (!$product) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data = [
            'title' => $product['name'] . ' - Sweet Delights',
            'product' => $product
        ];
        
        return view('detail', $data);
    }
}