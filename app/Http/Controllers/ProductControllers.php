<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Modules\Product\Handlers\CreateProductHandler;

class ProductControllers extends Controller
{
    public function store(Request $request, CreateProductHandler $handler)
    {
        $result = $handler->handle($request->all());

        if ($result['status'] == 'error') {
            return response()->json($result, 500);
        }

        return response()->json($result, 201);
    }
}
