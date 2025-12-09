<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table = 'products';
    protected $primaryKey = 'id';
    protected $allowedFields = ['name', 'description', 'price', 'image', 'category'];
    protected $useTimestamps = true;

    public function getProducts($limit = false)
    {
        if ($limit) {
            return $this->limit($limit)->findAll();
        }
        return $this->findAll();
    }

    public function getProduct($id)
    {
        return $this->find($id);
    }

    public function getProductsByCategory($category)
    {
        return $this->where('category', $category)->findAll();
    }

    public function getFeaturedProducts()
    {
        return $this->limit(4)->findAll();
    }

    public function getCategories()
    {
        return $this->distinct()->select('category')->findAll();
    }
}