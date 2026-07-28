<?php

namespace App\Modules\Product\Services;

use App\Modules\Product\Repositories\ProductRepositoryInterface;

class ProductService
{
    protected ProductRepositoryInterface $repository;

    public function __construct(ProductRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function processNewProduct(array $data)
    {
        $data['name'] = strtoupper($data['name']);
        $data['sku'] = 'DJV-' . time(). '-'. rand(100, 999);
        
        return $this->repository->create($data);    
    }
}
