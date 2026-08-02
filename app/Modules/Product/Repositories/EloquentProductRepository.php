<?php
namespace App\Modules\Product\Repositories;

use App\Models\Product;
use Override;

class EloquentProductRepository implements ProductRepositoryInterface
{
    // Polimorfisme terjadi di sini jika kita menukar Eloquent dengan sumber data lain
    public function getAll()
    {
        return Product::all();
    }

    #[Override]
    public function show(int $id)
    {
        return Product::find($id);
    }

    public function create(array $data)
    {
        return Product::create($data);
    }
}