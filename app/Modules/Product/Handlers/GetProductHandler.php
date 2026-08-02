<?php
namespace App\Modules\Product\Handlers;

use App\Http\Controllers\Controller;
use App\Modules\Product\Services\ProductService;

class GetProductHandler extends Controller
{
    protected ProductService $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    public function __invoke(int $id)
    {
        $product = $this->productService->getProduct($id);

        return response()->json([
            'status' => true,
            'data' => $product
        ], 200);
    }
}