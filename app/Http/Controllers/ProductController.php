<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Http\Resources\ProductResource;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::paginate(5);
        return ProductResource::collection($products);
    }

    public function store(Request $request)
    {
         $request->validate([
            'sku'      => 'required|unique:products,sku',
            'name'     => 'required',
            'brand'    => 'required',
            'price'    => 'required|integer',
            'stock'    => 'required|integer',
            'category' => 'required',
        ]);

        $product = Product::create($request->all());
        return response()->json($product, 201);
    }

    public function show($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json(['message' => 'Data Tidak Ada'], 404);
        }

        return new ProductResource($product);
    }

    public function update(Request $request, $id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json(['message' => 'Data Tidak Ada'], 404);
        }

        $product->update($request->all());
        return response()->json($product, 200);
    }

    public function destroy($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json(['message' => 'Data Tidak Ada'], 404);
        }

        $product->delete();
        return response()->json(['message' => 'Data Berhasil Dihapus'], 200);
    }
}