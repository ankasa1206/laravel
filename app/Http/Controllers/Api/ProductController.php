<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
public function index(Request $request)
{
    $query = Product::query()
        ->when($request->search, function ($query, $search) {
            return $query->where('nama_barang', 'like', "%{$search}%");
        })
        ->latest();

    if ($request->has('all')) {
        $products = $query->get();
    } else {
        $products = $query->paginate(10);
    }

    $resource = $request->has('all') ? $products : $products->getCollection();

    $transformed = $resource->map(function ($item) {
        return [
            'id'    => $item->id,
            'name'  => $item->nama_barang,
            'stock' => (int) $item->stok,
            'price' => (int) $item->harga_jual,
        ];
    });

    if ($request->has('all')) {
        return response()->json($transformed);
    }

    $products->setCollection($transformed);
    return response()->json($products);
}

public function store(Request $request)
{
    $request->validate([
        'name'  => 'required|string',
        'stock' => 'required|integer|min:0',
        'price' => 'required|integer|min:0',
    ]);

  
    $product = Product::where('nama_barang', $request->name)->first();

    if ($product) {
        $product->increment('stok', $request->stock);
        
        $product->update(['harga_jual' => $request->price]);

        return response()->json([
            'message' => 'Stok barang berhasil ditambahkan!',
            'data'    => $product
        ]);
    }

    $newProduct = Product::create([
        'nama_barang' => $request->name,
        'stok'        => $request->stock,
        'harga_jual'  => $request->price,
    ]);

    return response()->json([
        'message' => 'Barang baru berhasil disimpan!',
        'data'    => $newProduct
    ], 201);
}
    public function destroy($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json(['message' => 'Produk tidak ditemukan!'], 404);
        }

        $product->delete();

        return response()->json(['message' => 'Produk berhasil dihapus!']);
    }
}