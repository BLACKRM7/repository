<?php
namespace App\Modules\Product\Repositories;

interface ProductRepositoryInterface
{
    public function getAll();
    public function show(int $id);
    public function create(array $data);
}