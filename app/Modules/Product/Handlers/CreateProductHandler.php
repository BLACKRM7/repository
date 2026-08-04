<?php
namespace App\Modules\Product\Handlers;

use Illuminate\Http\Request;
use App\Modules\Product\Services\ProductService;
use Exception;

class CreateProductHandler
{
    protected ProductService $service;

    public function __construct(ProductService $service)
    {
        $this->service = $service;
    }

    public function handle(Request $request)
    {
        try {
            $product = $this->service->processNewProduct($request->all());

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