<?php
namespace App\Modules\Product\Handlers;

use App\Modules\Product\Services\ProductService;
use Exception;

class CreateProductHandler
{
    protected ProductService $service;

    public function __construct(ProductService $service)
    {
        $this->service = $service;
    }

    public function handle(array $requestData)
    {
        try {
            $product = $this->service->processNewProduct($requestData);

            return[
                'status' => 'success',
                'data' => $product,
                'message' => 'Produk Kopi berhasil ditambahkan'
            ];
        } catch (Exception $e) {
            return [
                'status' => 'error',
                'message' => 'Gagal Menambah Produk' . $e->getMessage()
            ];
        }
    }
}