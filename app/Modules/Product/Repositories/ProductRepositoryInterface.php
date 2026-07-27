<?php
namespace App\Modules\Product\Repositories;

interface ProductRepositoryInterface
{
    public function getAll();
    public function create(array $data);
}