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
        $data['id'] = intval($data['id']);
        $data['name'] = strtoupper($data['name']);
        $data['sku'] = 'DJV-' . time(). '-'. rand(100, 999);
        
        return $this->repository->create($data);
    }

    public function getProduct(int $id)
    {
        return $this->repository->show($id);
    }
}
